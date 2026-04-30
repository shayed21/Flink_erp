<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class SalesQuotation extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model", "pm");
  $this->checkPermission();
  }

public function index()
  {
  $data['title'] = 'Sales Quotations';
  
  $this->db->select('sales_quotations.*, users.name');
  $this->db->from('sales_quotations');
  $this->db->join('users', 'users.uid = sales_quotations.regby', 'left');
  $this->db->where('sales_quotations.compid', $_SESSION['compid']);
  
  if ($_SESSION['all_sale'] != 1) {
    $this->db->where('sales_quotations.regby', $_SESSION['uid']);
  }
  
  $this->db->order_by('sqid', 'DESC');
  $query = $this->db->get();
  $data['quotations'] = $query->result_array();

  $this->load->view('sales_quotation/quotation_list', $data);
  }

public function new_quotation()
  {
  $data['title'] = 'New Quotation';
  $where = array(
    'ptid' => 2,
    'status' => 'Active'
  );
  $data['employee'] = $this->pm->get_data('employees', false);
  $data['subaccount'] = $this->pm->get_data('sub_atype', array('matid' => 4));
  $data['categories'] = $this->pm->get_data('categories', array('status' => 'Active'));
  $data['product'] = $this->pm->get_data('products', $where);
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['mainaccount'] = $this->pm->get_income_account_data();
  $data['mainsaccount'] = $this->pm->get_income_saccount_data();
  $data['maincaccount'] = $this->pm->get_income_caccount_data();
  $data['ptypeaccount'] = $this->pm->get_purchase_type_data();

  $this->load->view('sales_quotation/new_quotation', $data);
  }

public function generate_quotation_number()
  {
  $year = date('Y');
  
  $query = $this->db->select('quotation_no')
                ->from('sales_quotations')
                ->where('compid', $_SESSION['compid'])
                ->where("quotation_no LIKE 'QT-{$year}-%'")
                ->order_by('sqid', 'DESC')
                ->limit(1)
                ->get()
                ->row();
  
  if ($query) {
    $parts = explode('-', $query->quotation_no);
    $lastNum = intval(end($parts));
    $newNum = $lastNum + 1;
  } else {
    $newNum = 1;
  }
  
  return 'QT-' . $year . '-' . sprintf('%04d', $newNum);
  }

public function save_quotation()
  {
  $info = $this->input->post();
  
  $quotation_no = $this->generate_quotation_number();
  
  $validUntil = null;
  if (!empty($info['validUntil'])) {
    $validUntil = date('Y-m-d', strtotime($info['validUntil']));
  } else {
    $validUntil = date('Y-m-d', strtotime('+30 days'));
  }

  $quotation = array(
    'compid' => $_SESSION['compid'],
    'quotation_no' => $quotation_no,
    'sqDate' => date('Y-m-d', strtotime($info['date'])),
    'validUntil' => $validUntil,
    'custid' => substr($info['customer'], 1),
    'custType' => substr($info['customer'], 0, 1),
    'sLedger' => substr($info['sledger'], 1),
    'slType' => substr($info['sledger'], 0, 1),
    'sType' => substr($info['sType'], 1),
    'eid' => $info['empid'],
    'tAmount' => $info['tAmount'],
    'sdiscount' => $info['sdiscount'],
    'sdisAmount' => $info['sdisAmount'],
    'delivery' => $info['delivery'],
    'vat' => $info['vat'],
    'vAmount' => $info['vAmount'],
    'aAmount' => isset($info['ait']) ? $info['ait'] : 0,
    'note' => $info['note'],
    'terms' => isset($info['terms']) ? $info['terms'] : '',
    'scType' => $info['scType'],
    'status' => 'Draft',
    'regby' => $_SESSION['uid']
  );
  
  $result = $this->pm->insert_data('sales_quotations', $quotation);

  if ($result && isset($info['product'])) {
    $length = count($info['product']);
    for ($i = 0; $i < $length; $i++) {
      $sqpdata = array(
        'sqid' => $result,
        'pid' => $info['product'][$i],
        'quantity' => $info['quantity'][$i],
        'sUnit' => $info['sUnit'][$i],
        'pdiscount' => $info['pdiscount'][$i],
        'sprice' => $info['sprice'][$i],
        'tprice' => $info['tprice'][$i],
        'regby' => $_SESSION['uid']
      );
      $this->pm->insert_data('sales_quotation_products', $sqpdata);
    }
  }

  if ($result) {
    $sdata = array(
      'exception' => '<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Quotation created successfully!</h4>
        </div>'
    );
  } else {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed to create quotation!</h4>
        </div>'
    );
  }
  $this->session->set_userdata($sdata);
  redirect('SalesQuotation');
  }

public function view_quotation($id)
  {
  $data['title'] = 'Quotation Details';

  $where = array('sqid' => $id);
  $other = array('join' => 'left');
  $field = array(
    'sales_quotations' => 'sales_quotations.*',
    'users' => 'users.name'
  );
  $join = array(
    'users' => 'users.uid = sales_quotations.regby'
  );
  $prints = $this->pm->get_data('sales_quotations', $where, $field, $join, $other);
  $data['prints'] = $prints[0];

  $pfield = array(
    'sales_quotation_products' => 'sales_quotation_products.*',
    'products' => 'products.pName,products.pCode,products.ptid',
    'sma_units' => 'sma_units.untName',
    'brands' => 'brands.brand_name'
  );
  $pjoin = array(
    'products' => 'products.pid = sales_quotation_products.pid',
    'sma_units' => 'sma_units.untid = products.untid',
    'brands' => 'brands.brand_id = products.brand_id'
  );

  $data['quotationp'] = $this->pm->get_data('sales_quotation_products', $where, $pfield, $pjoin, $other);
  $data['company'] = $this->pm->company_details();
  
  $this->load->view('sales_quotation/view_quotation', $data);
  }

public function edit_quotation($id)
  {
  $data['title'] = 'Edit Quotation';

  $where = array('sqid' => $id);
  $quotation = $this->pm->get_data('sales_quotations', $where);
  
  if (!$quotation || in_array($quotation[0]['status'], ['Converted', 'Rejected'])) {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Cannot edit this quotation!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('SalesQuotation');
    return;
  }
  
  $data['quotation'] = $quotation[0];

  $other = array('join' => 'left');
  $pfield = array(
    'sales_quotation_products' => 'sales_quotation_products.*',
    'categories' => 'categories.catName,categories.catid',
    'products' => 'products.pName,products.pCode,products.catid,products.scatid'
  );
  $pjoin = array(
    'products' => 'products.pid = sales_quotation_products.pid',
    'categories' => 'categories.catid = products.catid'
  );

  $data['quotationp'] = $this->pm->get_data('sales_quotation_products', $where, $pfield, $pjoin, $other);
  
  $swhere = array(
    'ptid' => 2,
    'status' => 'Active'
  );
  $data['product'] = $this->pm->get_data('products', $swhere);
  $data['categories'] = $this->pm->get_data('categories', array('status' => 'Active'));
  $data['scategory'] = $this->pm->get_data('sub_category', array('status' => 'Active'));
  $data['subaccount'] = $this->pm->get_receiveable_account_data();
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['mainaccount'] = $this->pm->get_income_account_data();
  $data['mainsaccount'] = $this->pm->get_income_saccount_data();
  $data['maincaccount'] = $this->pm->get_income_caccount_data();
  $data['ptypeaccount'] = $this->pm->get_purchase_type_data();
  $data['employee'] = $this->pm->get_data('employees', false);

  $this->load->view('sales_quotation/edit_quotation', $data);
  }

public function update_quotation()
  {
  $info = $this->input->post();
  
  $where = array('sqid' => $info['sqid']);
  
  $existingQuotation = $this->pm->get_data('sales_quotations', $where);
  if (!$existingQuotation || in_array($existingQuotation[0]['status'], ['Converted', 'Rejected'])) {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Cannot update this quotation!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('SalesQuotation');
    return;
  }

  $validUntil = null;
  if (!empty($info['validUntil'])) {
    $validUntil = date('Y-m-d', strtotime($info['validUntil']));
  }

  $quotation = array(
    'sqDate' => date('Y-m-d', strtotime($info['date'])),
    'validUntil' => $validUntil,
    'custid' => substr($info['customer'], 1),
    'custType' => substr($info['customer'], 0, 1),
    'sLedger' => substr($info['sledger'], 1),
    'slType' => substr($info['sledger'], 0, 1),
    'sType' => substr($info['sType'], 1),
    'eid' => $info['empid'],
    'tAmount' => $info['tAmount'],
    'sdiscount' => $info['sdiscount'],
    'sdisAmount' => $info['sdisAmount'],
    'delivery' => $info['delivery'],
    'vat' => $info['vat'],
    'vAmount' => $info['vAmount'],
    'aAmount' => isset($info['ait']) ? $info['ait'] : 0,
    'note' => $info['note'],
    'terms' => isset($info['terms']) ? $info['terms'] : '',
    'scType' => $info['scType'],
    'upby' => $_SESSION['uid']
  );

  $result = $this->pm->update_data('sales_quotations', $quotation, $where);

  $this->pm->delete_data('sales_quotation_products', $where);

  if (isset($info['product'])) {
    $length = count($info['product']);
    for ($i = 0; $i < $length; $i++) {
      $sqpdata = array(
        'sqid' => $info['sqid'],
        'pid' => $info['product'][$i],
        'quantity' => $info['quantity'][$i],
        'sUnit' => $info['sUnit'][$i],
        'pdiscount' => $info['pdiscount'][$i],
        'sprice' => $info['sprice'][$i],
        'tprice' => $info['tprice'][$i],
        'regby' => $_SESSION['uid']
      );
      $this->pm->insert_data('sales_quotation_products', $sqpdata);
    }
  }

  if ($result) {
    $sdata = array(
      'exception' => '<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Quotation updated successfully!</h4>
        </div>'
    );
  } else {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed to update quotation!</h4>
        </div>'
    );
  }
  $this->session->set_userdata($sdata);
  redirect('SalesQuotation');
  }

public function update_status($id, $status)
  {
  $allowedStatuses = ['Draft', 'Sent', 'Accepted', 'Rejected', 'Expired'];
  
  if (!in_array($status, $allowedStatuses)) {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Invalid status!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('SalesQuotation');
    return;
  }
  
  $where = array('sqid' => $id);
  $existingQuotation = $this->pm->get_data('sales_quotations', $where);
  
  if (!$existingQuotation || $existingQuotation[0]['status'] == 'Converted') {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Cannot change status of this quotation!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('SalesQuotation');
    return;
  }

  $data = array(
    'status' => $status,
    'upby' => $_SESSION['uid']
  );

  $result = $this->pm->update_data('sales_quotations', $data, $where);

  if ($result) {
    $sdata = array(
      'exception' => '<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Status updated to ' . $status . '!</h4>
        </div>'
    );
  } else {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed to update status!</h4>
        </div>'
    );
  }
  $this->session->set_userdata($sdata);
  redirect('SalesQuotation');
  }

public function convert_to_sale($id)
  {
  $where = array('sqid' => $id);
  $quotation = $this->pm->get_data('sales_quotations', $where);
  
  if (!$quotation) {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Quotation not found!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('SalesQuotation');
    return;
  }
  
  $quotation = $quotation[0];
  
  if ($quotation['status'] == 'Converted') {
    $sdata = array(
      'exception' => '<div class="alert alert-warning alert-dismissible">
        <h4><i class="icon fa fa-warning"></i> This quotation has already been converted to sale!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('SalesQuotation');
    return;
  }
  
  if ($quotation['status'] == 'Rejected') {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Cannot convert a rejected quotation!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('SalesQuotation');
    return;
  }

  $query = $this->db->select('said')
                ->from('sales')
                ->limit(1)
                ->order_by('said', 'DESC')
                ->get()
                ->row();
  if ($query) {
    $sn = $query->said + 1;
  } else {
    $sn = 1;
  }
  $cn = strtoupper(substr($_SESSION['compname'], 0, 3));
  $pc = sprintf("%'05d", $sn);
  $invoice = 'INV-' . $cn . $pc;

  $sale = array(
    'compid' => $_SESSION['compid'],
    'invoice' => $invoice,
    'saDate' => date('Y-m-d'),
    'custid' => $quotation['custid'],
    'custType' => $quotation['custType'],
    'sLegder' => $quotation['sLedger'],
    'slType' => $quotation['slType'],
    'sType' => $quotation['sType'],
    'eid' => $quotation['eid'],
    'tAmount' => $quotation['tAmount'],
    'pAmount' => 0,
    'sdiscount' => $quotation['sdiscount'],
    'sdisAmount' => $quotation['sdisAmount'],
    'delivery' => $quotation['delivery'],
    'vat' => $quotation['vat'],
    'vAmount' => $quotation['vAmount'],
    'aAmount' => $quotation['aAmount'],
    'dAmount' => $quotation['tAmount'],
    'note' => $quotation['note'] . ' (Converted from Quotation: ' . $quotation['quotation_no'] . ')',
    'scType' => $quotation['scType'],
    'quotation_id' => $quotation['sqid'],
    'regby' => $_SESSION['uid']
  );
  
  $saleId = $this->pm->insert_data('sales', $sale);

  if ($saleId) {
    $products = $this->pm->get_data('sales_quotation_products', $where);
    
    foreach ($products as $product) {
      $spdata = array(
        'said' => $saleId,
        'pid' => $product['pid'],
        'quantity' => $product['quantity'],
        'sUnit' => $product['sUnit'],
        'pdiscount' => $product['pdiscount'],
        'sprice' => $product['sprice'],
        'tprice' => $product['tprice'],
        'regby' => $_SESSION['uid']
      );
      $this->pm->insert_data('sale_product', $spdata);

      $productInfo = $this->db->select('ptid')->from('products')->where('pid', $product['pid'])->get()->row();
      
      if ($productInfo && $productInfo->ptid == 2) {
        $swhere = array(
          'compid' => $_SESSION['compid'],
          'pid' => $product['pid']
        );

        $stpd = $this->pm->get_data('stock', $swhere);
        $this->pm->delete_data('stock', $swhere);

        if ($stpd) {
          $tquantity = $stpd[0]['tquantity'] - $product['quantity'];
          $dtqnt = $stpd[0]['dtquantity'];
        } else {
          $tquantity = '-' . $product['quantity'];
          $dtqnt = 0;
        }

        $stock = array(
          'compid' => $_SESSION['compid'],
          'pid' => $product['pid'],
          'tquantity' => $tquantity,
          'dtquantity' => $dtqnt,
          'regby' => $_SESSION['uid']
        );
        $this->pm->insert_data('stock', $stock);
      }
    }

    $updateQuotation = array(
      'status' => 'Converted',
      'converted_sale_id' => $saleId,
      'converted_at' => date('Y-m-d H:i:s'),
      'converted_by' => $_SESSION['uid'],
      'upby' => $_SESSION['uid']
    );
    $this->pm->update_data('sales_quotations', $updateQuotation, $where);

    $sdata = array(
      'exception' => '<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Quotation converted to Sale Invoice (' . $invoice . ') successfully!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('viewSale/' . $saleId);
  } else {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed to convert quotation to sale!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('SalesQuotation');
  }
  }

public function delete_quotation($id)
  {
  $where = array('sqid' => $id);
  
  $quotation = $this->pm->get_data('sales_quotations', $where);
  
  if (!$quotation || $quotation[0]['status'] == 'Converted') {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Cannot delete this quotation!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('SalesQuotation');
    return;
  }

  $result = $this->pm->delete_data('sales_quotations', $where);
  $this->pm->delete_data('sales_quotation_products', $where);

  if ($result) {
    $sdata = array(
      'exception' => '<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Quotation deleted successfully!</h4>
        </div>'
    );
  } else {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed to delete quotation!</h4>
        </div>'
    );
  }
  $this->session->set_userdata($sdata);
  redirect('SalesQuotation');
  }

public function get_quotation_product()
  {
  $where = array(
    'catid' => $_POST['cid'],
    'scatid' => $_POST['id'],
  );
  $grup = $this->pm->get_data('products', $where);
  $someJSON = json_encode($grup);
  echo $someJSON;
  }

public function get_product_details()
  {
  $id = $this->input->post('id');
  $sid = $this->input->post('sid');
  $stid = $this->input->post('stid');
  
  if ($id == 'all') {
    $where = array('scatid' => $sid);
  } else {
    $where = array('pid' => $id);
  }
  
  $other = array('join' => 'left');
  $field = array(
    'products' => 'products.*',
    'sma_units' => 'sma_units.untName'
  );
  $join = array(
    'sma_units' => 'sma_units.untid = products.untid'
  );
            
  $products = $this->pm->get_data('products', $where, $field, $join, $other);
  
  $str = '';
  foreach ($products as $value) {
    $pid = $value['pid'];
    $sqt = $this->db->select('SUM(tquantity) as tqt')
                ->from('stock')
                ->where('pid', $pid)
                ->get()
                ->row();
    if ($sqt) {
      $tpq = $sqt->tqt;
    } else {
      $tpq = 0;
    }
    if ($stid == 1) {
      $sprice = $value['rprice'];
    } else {
      $sprice = $value['sprice'];
    }
    $str .= "<tr>
      <td>" . $value['pName'] . ' ( ' . $value['pCode'] . ' )' . "<input type='hidden' name='product[]' value='" . $value['pid'] . "' required ></td>
      <td><input type='text' class='form-control' name='pdiscount[]' id='pdiscount_" . $value['pid'] . "' onkeyup='totalPrice(" . $value['pid'] . ")' value='0' required ></td>
      <td><input type='text' class='form-control' name='sUnit[]' value='" . $value['untName'] . "' ></td>
      <td><input type='text' class='form-control' name='quantity[]' id='quantity_" . $value['pid'] . "' onkeyup='totalPrice(" . $value['pid'] . ")' value='1' min='1' required ></td>
      <td><input type='text' class='form-control' name='sprice[]' id='sprice_" . $value['pid'] . "' onkeyup='totalPrice(" . $value['pid'] . ")' value='" . $sprice . "' required ></td>
      <td><input type='text' class='form-control tPrice' name='tprice[]' id='tprice_" . $value['pid'] . "' value='" . $sprice . "' required readonly ></td>
      <td><span class='item_remove btn btn-danger' onclick='deleteProduct(this)' ><i class='fa fa-trash'></i></span></td>
      </tr>";
  }
  echo json_encode($str);
  }

public function duplicate_quotation($id)
  {
  $where = array('sqid' => $id);
  $quotation = $this->pm->get_data('sales_quotations', $where);
  
  if (!$quotation) {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Quotation not found!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('SalesQuotation');
    return;
  }
  
  $quotation = $quotation[0];
  $quotation_no = $this->generate_quotation_number();

  $newQuotation = array(
    'compid' => $_SESSION['compid'],
    'quotation_no' => $quotation_no,
    'sqDate' => date('Y-m-d'),
    'validUntil' => date('Y-m-d', strtotime('+30 days')),
    'custid' => $quotation['custid'],
    'custType' => $quotation['custType'],
    'sLedger' => $quotation['sLedger'],
    'slType' => $quotation['slType'],
    'sType' => $quotation['sType'],
    'eid' => $quotation['eid'],
    'tAmount' => $quotation['tAmount'],
    'sdiscount' => $quotation['sdiscount'],
    'sdisAmount' => $quotation['sdisAmount'],
    'delivery' => $quotation['delivery'],
    'vat' => $quotation['vat'],
    'vAmount' => $quotation['vAmount'],
    'aAmount' => $quotation['aAmount'],
    'note' => $quotation['note'],
    'terms' => $quotation['terms'],
    'scType' => $quotation['scType'],
    'status' => 'Draft',
    'regby' => $_SESSION['uid']
  );
  
  $newId = $this->pm->insert_data('sales_quotations', $newQuotation);

  if ($newId) {
    $products = $this->pm->get_data('sales_quotation_products', $where);
    
    foreach ($products as $product) {
      $sqpdata = array(
        'sqid' => $newId,
        'pid' => $product['pid'],
        'quantity' => $product['quantity'],
        'sUnit' => $product['sUnit'],
        'pdiscount' => $product['pdiscount'],
        'sprice' => $product['sprice'],
        'tprice' => $product['tprice'],
        'regby' => $_SESSION['uid']
      );
      $this->pm->insert_data('sales_quotation_products', $sqpdata);
    }

    $sdata = array(
      'exception' => '<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Quotation duplicated successfully! New quotation: ' . $quotation_no . '</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('editSalesQuotation/' . $newId);
  } else {
    $sdata = array(
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed to duplicate quotation!</h4>
        </div>'
    );
    $this->session->set_userdata($sdata);
    redirect('SalesQuotation');
  }
  }

}
