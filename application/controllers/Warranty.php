<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Warranty extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}

// ========================
//  WARRANTY CLAIMS LIST
// ========================
public function index()
  {
  $data['title'] = 'Warranty Claims';
  
  $claims = $this->db->select('warranty_claims.*, products.pName, products.pCode, problem_types.problem_name')
                      ->from('warranty_claims')
                      ->join('products','products.pid = warranty_claims.pid','left')
                      ->join('problem_types','problem_types.pt_id = warranty_claims.pt_id','left')
                      ->where('warranty_claims.compid',$_SESSION['compid'])
                      ->order_by('warranty_claims.wc_id','DESC')
                      ->get()
                      ->result();
  $data['claims'] = $claims;
  
  $this->load->view('warranty/warranty_list',$data);
}

// ========================
//  CHECK WARRANTY PAGE
// ========================
public function check_warranty()
  {
  $data['title'] = 'Check Warranty';
  $data['result'] = null;
  $data['invoice_no'] = '';
  
  $this->load->view('warranty/check_warranty',$data);
}

// ========================
//  SEARCH WARRANTY BY INVOICE (AJAX)
// ========================
public function search_warranty()
  {
  $invoice = $this->input->post('invoice');
  
  if(!$invoice){
    echo json_encode(['success' => false, 'message' => 'Please enter an invoice number']);
    return;
  }
  
  // Find the sale by invoice
  $sale = $this->db->select('sales.*, sales.saDate as sale_date')
                    ->from('sales')
                    ->where('sales.invoice',$invoice)
                    ->get()
                    ->row();
  
  if(!$sale){
    echo json_encode(['success' => false, 'message' => 'Invoice not found']);
    return;
  }
  
  // Get sale products with warranty info
  $products = $this->db->select('sale_product.*, products.pName, products.pCode, products.warranty_period, products.pid as product_id, brands.brand_name')
                        ->from('sale_product')
                        ->join('products','products.pid = sale_product.pid','left')
                        ->join('brands','brands.brand_id = products.brand_id','left')
                        ->where('sale_product.said',$sale->said)
                        ->get()
                        ->result();
  
  // Get customer info
  $customer_name = 'N/A';
  $customer_mobile = '';
  if($sale->custType == 'L'){
    $cust = $this->db->select('cadetails, chMobile')
                      ->from('child_atype')
                      ->where('caid',$sale->custid)
                      ->get()->row();
    if($cust){
      $customer_name = $cust->cadetails;
      $customer_mobile = $cust->chMobile;
    }
  } else if($sale->custType == 'G'){
    $cust = $this->db->select('caType')
                      ->from('sub_atype')
                      ->where('satid',$sale->custid)
                      ->get()->row();
    if($cust){
      $customer_name = $cust->caType;
    }
  }
  
  // Calculate warranty status for each product
  $product_list = [];
  foreach($products as $p){
    $warranty_status = 'No Warranty';
    $warranty_expiry = null;
    
    if($p->warranty_period && $p->warranty_period != ''){
      // Parse warranty_period (e.g., "12 Months", "1 Years", "365 Days")
      $parts = explode(' ', $p->warranty_period);
      if(count($parts) >= 2){
        $val = (int)$parts[0];
        $unit = strtolower($parts[1]);
        
        $sale_date = $sale->sale_date;
        if(strpos($unit, 'day') !== false){
          $expiry = date('Y-m-d', strtotime($sale_date . " +$val days"));
        } else if(strpos($unit, 'month') !== false){
          $expiry = date('Y-m-d', strtotime($sale_date . " +$val months"));
        } else if(strpos($unit, 'year') !== false){
          $expiry = date('Y-m-d', strtotime($sale_date . " +$val years"));
        } else {
          $expiry = $sale_date;
        }
        
        $warranty_expiry = $expiry;
        if(strtotime($expiry) >= strtotime(date('Y-m-d'))){
          $warranty_status = 'Under Warranty';
        } else {
          $warranty_status = 'Warranty Expired';
        }
      }
    }
    
    $product_list[] = [
      'pid' => $p->product_id,
      'pName' => $p->pName,
      'pCode' => $p->pCode,
      'brand_name' => $p->brand_name ? $p->brand_name : '-',
      'warranty_period' => $p->warranty_period ? $p->warranty_period : 'None',
      'warranty_status' => $warranty_status,
      'warranty_expiry' => $warranty_expiry ? date('d-m-Y', strtotime($warranty_expiry)) : '-',
      'quantity' => $p->quantity,
      'sprice' => $p->sprice,
      'tprice' => $p->tprice
    ];
  }
  
  echo json_encode([
    'success' => true,
    'sale' => [
      'said' => $sale->said,
      'invoice' => $sale->invoice,
      'sale_date' => date('d-m-Y', strtotime($sale->sale_date)),
      'customer_name' => $customer_name,
      'customer_mobile' => $customer_mobile,
      'custid' => $sale->custid,
      'cust_type' => $sale->custType
    ],
    'products' => $product_list
  ]);
}

// ========================
//  NEW WARRANTY CLAIM PAGE
// ========================
public function new_claim()
  {
  $data['title'] = 'New Warranty Claim';
  
  $data['problem_types'] = $this->db->get_where('problem_types',['status'=>'Active'])->result();
  $data['products'] = $this->pm->get_data('products',['status'=>'Active']);
  
  $this->load->view('warranty/new_claim',$data);
}

// ========================
//  SAVE WARRANTY CLAIM
// ========================
public function save_claim()
  {
  $info = $this->input->post();
  
  // Generate claim number
  $query = $this->db->select('wc_id')
                ->from('warranty_claims')
                ->limit(1)
                ->order_by('wc_id','DESC')
                ->get()->row();
  $sn = $query ? $query->wc_id + 1 : 1;
  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $claim_no = 'WC-'.$cn.sprintf("%'05d",$sn);
  
  $claim = array(
    'compid'          => $_SESSION['compid'],
    'claim_no'        => $claim_no,
    'said'            => $info['said'],
    'invoice'         => $info['invoice'],
    'custid'          => $info['custid'],
    'cust_type'       => isset($info['cust_type']) ? $info['cust_type'] : 'L',
    'pid'             => $info['pid'],
    'quantity'        => isset($info['quantity']) ? $info['quantity'] : 1,
    'claim_date'      => date('Y-m-d'),
    'sale_date'       => date('Y-m-d', strtotime($info['sale_date'])),
    'warranty_expiry' => date('Y-m-d', strtotime($info['warranty_expiry'])),
    'pt_id'           => $info['pt_id'],
    'problem_desc'    => $info['problem_desc'],
    'status'          => 'Pending',
    'regby'           => $_SESSION['uid']
  );
  
  $result = $this->pm->insert_data('warranty_claims',$claim);
  
  if($result){
    $sdata = ['exception' => '<div class="alert alert-success alert-dismissible"><h4><i class="icon fa fa-check"></i> Warranty Claim '.$claim_no.' created successfully!</h4></div>'];
  } else {
    $sdata = ['exception' => '<div class="alert alert-danger alert-dismissible"><h4><i class="icon fa fa-ban"></i> Failed to create warranty claim!</h4></div>'];
  }
  $this->session->set_userdata($sdata);
  redirect('warrantyList');
}

// ========================
//  VIEW WARRANTY CLAIM
// ========================
public function view_claim($id)
  {
  $data['title'] = 'Warranty Claim Details';
  
  $data['claim'] = $this->db->select('warranty_claims.*, products.pName, products.pCode, products.warranty_period, problem_types.problem_name, brands.brand_name')
                              ->from('warranty_claims')
                              ->join('products','products.pid = warranty_claims.pid','left')
                              ->join('brands','brands.brand_id = products.brand_id','left')
                              ->join('problem_types','problem_types.pt_id = warranty_claims.pt_id','left')
                              ->where('warranty_claims.wc_id',$id)
                              ->get()->row();
  
  if(!$data['claim']){
    redirect('warrantyList');
    return;
  }
  
  // Get customer info
  $data['customer_name'] = 'N/A';
  $data['customer_mobile'] = '';
  if($data['claim']->cust_type == 'L'){
    $cust = $this->db->select('cadetails, chMobile, chAddress')
                      ->from('child_atype')
                      ->where('caid',$data['claim']->custid)
                      ->get()->row();
    if($cust){
      $data['customer_name'] = $cust->cadetails;
      $data['customer_mobile'] = $cust->chMobile;
    }
  } else if($data['claim']->cust_type == 'G'){
    $cust = $this->db->select('caType')
                      ->from('sub_atype')
                      ->where('satid',$data['claim']->custid)
                      ->get()->row();
    if($cust){
      $data['customer_name'] = $cust->caType;
    }
  }
  
  // Get replacement product info if exists
  $data['replacement_product'] = null;
  if($data['claim']->replacement_pid){
    $data['replacement_product'] = $this->db->get_where('products',['pid'=>$data['claim']->replacement_pid])->row();
  }
  
  $data['problem_types'] = $this->db->get_where('problem_types',['status'=>'Active'])->result();
  $data['products'] = $this->pm->get_data('products',['status'=>'Active']);
  
  $this->load->view('warranty/view_claim',$data);
}

// ========================
//  APPROVE WARRANTY CLAIM
// ========================
public function approve_claim()
  {
  $info = $this->input->post();
  $wc_id = $info['wc_id'];
  
  $update = array(
    'status'        => 'Approved',
    'approved_by'   => $_SESSION['uid'],
    'approved_date' => date('Y-m-d'),
    'upby'          => $_SESSION['uid']
  );
  
  $where = array('wc_id' => $wc_id);
  $result = $this->pm->update_data('warranty_claims',$update,$where);
  
  if($result){
    $sdata = ['exception' => '<div class="alert alert-success alert-dismissible"><h4><i class="icon fa fa-check"></i> Warranty Claim Approved!</h4></div>'];
  } else {
    $sdata = ['exception' => '<div class="alert alert-danger alert-dismissible"><h4><i class="icon fa fa-ban"></i> Failed!</h4></div>'];
  }
  $this->session->set_userdata($sdata);
  redirect('viewWarranty/'.$wc_id);
}

// ========================
//  REJECT WARRANTY CLAIM
// ========================
public function reject_claim()
  {
  $info = $this->input->post();
  $wc_id = $info['wc_id'];
  
  $update = array(
    'status'          => 'Rejected',
    'resolution_note' => $info['resolution_note'],
    'approved_by'     => $_SESSION['uid'],
    'approved_date'   => date('Y-m-d'),
    'upby'            => $_SESSION['uid']
  );
  
  $where = array('wc_id' => $wc_id);
  $this->pm->update_data('warranty_claims',$update,$where);
  
  $sdata = ['exception' => '<div class="alert alert-warning alert-dismissible"><h4><i class="icon fa fa-info"></i> Warranty Claim Rejected!</h4></div>'];
  $this->session->set_userdata($sdata);
  redirect('viewWarranty/'.$wc_id);
}

// ========================
//  RESOLVE WARRANTY - FIX
// ========================
public function resolve_fix()
  {
  $info = $this->input->post();
  $wc_id = $info['wc_id'];
  
  $update = array(
    'status'          => 'Fixed',
    'resolution'      => 'Fix',
    'resolution_note' => $info['resolution_note'],
    'resolved_by'     => $_SESSION['uid'],
    'resolved_date'   => date('Y-m-d'),
    'upby'            => $_SESSION['uid']
  );
  
  $where = array('wc_id' => $wc_id);
  $this->pm->update_data('warranty_claims',$update,$where);
  
  // If linked to service order, optionally create one
  if(isset($info['create_service']) && $info['create_service'] == 1){
    $claim = $this->db->get_where('warranty_claims',['wc_id'=>$wc_id])->row();
    if($claim){
      // Generate service order number
      $sq = $this->db->select('so_id')->from('service_orders')->limit(1)->order_by('so_id','DESC')->get()->row();
      $sn = $sq ? $sq->so_id + 1 : 1;
      $cn = strtoupper(substr($_SESSION['compname'],0,3));
      $service_no = 'SRV-'.$cn.sprintf("%'05d",$sn);
      
      $customer_name = 'N/A';
      if($claim->cust_type == 'L'){
        $c = $this->db->select('cadetails')->from('child_atype')->where('caid',$claim->custid)->get()->row();
        if($c) $customer_name = $c->cadetails;
      }
      
      $service = array(
        'compid'         => $_SESSION['compid'],
        'service_no'     => $service_no,
        'customer_name'  => $customer_name,
        'pid'            => $claim->pid,
        'pt_id'          => $claim->pt_id,
        'problem_desc'   => $claim->problem_desc,
        'service_date'   => date('Y-m-d'),
        'status'         => 'Pending',
        'wc_id'          => $wc_id,
        'regby'          => $_SESSION['uid']
      );
      $this->pm->insert_data('service_orders',$service);
    }
  }
  
  $sdata = ['exception' => '<div class="alert alert-success alert-dismissible"><h4><i class="icon fa fa-check"></i> Warranty resolved as Fixed!</h4></div>'];
  $this->session->set_userdata($sdata);
  redirect('viewWarranty/'.$wc_id);
}

// ========================
//  RESOLVE WARRANTY - REPLACEMENT
// ========================
public function resolve_replacement()
  {
  $info = $this->input->post();
  $wc_id = $info['wc_id'];
  $replacement_pid = $info['replacement_pid'];
  $replacement_qty = isset($info['replacement_qty']) ? (int)$info['replacement_qty'] : 1;
  
  $update = array(
    'status'          => 'Replaced',
    'resolution'      => 'Replacement',
    'resolution_note' => $info['resolution_note'],
    'replacement_pid' => $replacement_pid,
    'replacement_qty' => $replacement_qty,
    'resolved_by'     => $_SESSION['uid'],
    'resolved_date'   => date('Y-m-d'),
    'upby'            => $_SESSION['uid']
  );
  
  $where = array('wc_id' => $wc_id);
  $this->pm->update_data('warranty_claims',$update,$where);
  
  // Deduct stock for the replacement product
  $this->deduct_stock($replacement_pid, $replacement_qty);
  
  $sdata = ['exception' => '<div class="alert alert-success alert-dismissible"><h4><i class="icon fa fa-check"></i> Warranty resolved with Replacement! Stock deducted.</h4></div>'];
  $this->session->set_userdata($sdata);
  redirect('viewWarranty/'.$wc_id);
}

// ========================
//  STOCK DEDUCTION HELPER
// ========================
private function deduct_stock($pid, $qty)
  {
  // Deduct from products showStockF (store stock)
  $product = $this->db->get_where('products',['pid'=>$pid])->row();
  if($product){
    $new_stock = $product->showStockF - $qty;
    if($new_stock < 0) $new_stock = 0;
    $this->db->update('products',['showStockF'=>$new_stock],['pid'=>$pid]);
    
    // Also insert a negative stock record
    $stock_data = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $pid,
      'tquantity'  => -$qty,
      'dtquantity' => 0,
      'regby'      => $_SESSION['uid']
    );
    $this->pm->insert_data('stock',$stock_data);
  }
}

// ========================
//  QUICK ADD PROBLEM TYPE (AJAX)
// ========================
public function quick_add_problem_type()
  {
  $name = $this->input->post('name');
  if($name){
    $data = [
      'compid' => $_SESSION['compid'],
      'problem_name' => $name,
      'regby' => $_SESSION['uid']
    ];
    $id = $this->pm->insert_data('problem_types',$data);
    echo json_encode(['success' => true, 'id' => $id, 'name' => $name]);
  } else {
    echo json_encode(['success' => false, 'message' => 'Problem type name required']);
  }
}

// ========================
//  DELETE WARRANTY CLAIM
// ========================
public function delete_claim($id)
  {
  $where = array('wc_id' => $id);
  $result = $this->pm->delete_data('warranty_claims',$where);
  
  if($result){
    $sdata = ['exception' => '<div class="alert alert-danger alert-dismissible"><h4><i class="icon fa fa-check"></i> Warranty Claim deleted!</h4></div>'];
  } else {
    $sdata = ['exception' => '<div class="alert alert-danger alert-dismissible"><h4><i class="icon fa fa-ban"></i> Failed!</h4></div>'];
  }
  $this->session->set_userdata($sdata);
  redirect('warrantyList');
}

}
