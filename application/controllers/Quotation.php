<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Quotation extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}

public function index()
  {
  $data['title'] = 'Costing';
  
  $other = array(
    'order_by' => 'qutid',
    'join' => 'left',
        );
  $field = array(
    'quotation' => 'quotation.*',
    'products' => 'products.pName',
    'book_size' => 'book_size.bsName',
            );
  $join = array(
    'products' => 'products.pid = quotation.pid',
    'book_size' => 'book_size.bsid = quotation.bSize'
            );
  if($_SESSION['all_costing'] == 1)
    {
    $data['quotation'] = $this->pm->get_data('quotation',false,$field,$join,$other);
    }
  else
    {
    $where = array(
      'quotation.regby' => $_SESSION['uid']
            );
    $data['quotation'] = $this->pm->get_data('quotation',$where,$field,$join,$other);
    }
  
    //var_dump($data['purchase']); exit();
  $this->load->view('quotation/quotationlist',$data);
}

public function new_quotation() 
  {
  $data['title'] = 'Costing';

  $where = array(
    'status' => 'Active'
        );
  $data['product'] = $this->pm->get_data('products',$where);
  $data['bsize'] = $this->pm->get_data('book_size',$where);
  $data['service'] = $this->pm->get_data('service',$where);
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  
  $swhere = array(
    'status' => 'Active',
    'ptid' => 1
        );
  $data['rproduct'] = $this->pm->get_data('products',$swhere);

  $this->load->view('quotation/newQuotation',$data);
}

// public function get_service($id)
//   {
//   $where = array(
//     'sid' => $id
//         );

//   $productlist = $this->pm->get_data('service',$where);
//   $products = $this->pm->get_data('products',array('ptid'=> 1));

//   $str = "";
//   foreach($productlist as $value)
//     {
//     $id = $value['sid'];
    
//     $productOptions = '';
//         foreach ($products as $product) {
//             $productOptions .= "<option value='" . $product['pid'] . "'>" . $product['pName'] . "</option>";
//         }
    
//     $str .= "<tr>
//     <td>".$value['sName'].' ( '.$value['sCode'].' )'."<input type='hidden' name='service[]' value='".$id."' required ></td>
//     <td>
//         <select name='product[]' class='form-control select2' id='mat' required>
//             " . $productOptions . "
//         </select>
//         <input type='hidden' name='service[]' value='" . $id . "' required>
//     </td>
//     <td><input type='text' class='form-control' name='squantity[]' id='quantity_".$id."' onkeyup='getstotal(".$id.")'  value='0' required ></td>
//     <td><input type='text' class='form-control' name='ssprice[]' id='sprice_".$id."' onkeyup='getstotal(".$id.")' value='".$value['sprice']."' required ></td>
//     <td><input type='text' class='tsPrice form-control' name='stprice[]'  id='tprice_".$id."' value='0.00' required readonly ></td>
//     <td><span class='item_remove btn btn-danger' onclick='deleteProduct(this)' >x</span></td></tr>";
//     }
//   echo json_encode($str);
// }
public function get_service($id)
  {
  $where = array(
    'sid' => $id
        );

  $productlist = $this->pm->get_data('service',$where);
  
  $products = $this->pm->get_data('products',array('ptid'=> 1));
  $rproducts = '<option value="">Select One</option>';
  foreach ($products as $product){
    $rproducts .= "<option value='" . $product['pid'] . "'>" . $product['pName'] . "</option>";
    }
    
  $str = "";
  foreach($productlist as $value)
    {
    $id = $value['sid'];
    $str .= "<tr>
    <td>".$value['sName']."<input type='hidden' name='service[]' value='".$id."' required ></td>
    <td><div class='col-md-12'><select name='rproduct[]' class='form-control select2' id='rproduct' style='width:100%;' >".$rproducts."</select></div></td>
    <td><input type='text' class='form-control' name='pUnit[]' placeholder='Unit'  ></td>
    <td><input type='text' class='form-control' name='squantity[]' id='quantity_".$id."' onkeyup='getstotal(".$id.")'  value='1' required ></td>
    <td><input type='text' class='form-control' name='ssprice[]' id='sprice_".$id."' onkeyup='getstotal(".$id.")' value='".$value['sprice']."' required ></td>
    <td><input type='text' class='tsPrice form-control' name='stprice[]'  id='tprice_".$id."' value='".$value['sprice']."' required readonly ></td>
    <td><span class='item_remove btn btn-danger' onclick='deleteProduct(this)' ><i class='fa fa-trash'></i></span></td></tr>";
    }
  echo json_encode($str);
}

public function save_quotation()
  {
  $info = $this->input->post();

  $query = $this->db->select('qutid')
                ->from('quotation')
                ->limit(1)
                ->order_by('qutid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->qutid+1;
    }
  else
    {
    $sn = 1;
    }

  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d",$sn);

  $cusid = 'Q-'.$cn.$pc;

  $quotation = array(
    'compid'    => $_SESSION['compid'],
    'qinvoice'  => $cusid,
    'qutDate'   => date('Y-m-d',strtotime($info['date'])),
    'custid'    => substr($info['customer'],1),
    'custType'  => substr($info['customer'],0,1),
    'pid'       => $info['product'],
    'bSize'     => $info['bSize'],
    'fSize'     => $info['fSize'],
    'bQuantity' => $info['bQuantity'],
    'tAmount'   => $info['tAmount'],
    'iMonth'    => $info['iMonth'],
    'invest'    => $info['invest'],
    'iAmount'   => $info['iAmount'],
    'oMonth'    => $info['oMonth'],
    'overhCost' => $info['overhCost'],
    'ocAmount'  => $info['ocAmount'],
    'rMonth'    => $info['rMonth'],
    'officeRent'=> $info['officeRent'],
    'rAmount'   => $info['rAmount'],
    'pMonth'    => $info['pMonth'],
    'profit'    => $info['profit'],
    'pAmount'   => $info['pAmount'],
    'nAmount'   => $info['nAmount'],
    'note'      => $info['note'],
    'regby'     => $_SESSION['uid']
        );
      //var_dump($quotation); exit();
  $result = $this->pm->insert_data('quotation',$quotation);
        //var_dump($purchase_id); exit();
  if($result)
    {
    $lnth = count($info['service']);
    
    for($j = 0; $j < $lnth; $j++)
      {
      $qsdata = array(
        'qutid'    => $result,
        'sid'      => $info['service'][$j],
        'pid'      => $info['rproduct'][$j],
        'pUnit'    => $info['pUnit'][$j],
        'sprice'   => $info['ssprice'][$j],
        'quantity' => $info['squantity'][$j],                 
        'tprice'   => $info['stprice'][$j],
        'regby'    => $_SESSION['uid']
            );
      //var_dump($purchase_product);            
      $this->pm->insert_data('quotation_service',$qsdata);
      }
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Costing added Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Quotation');
}

public function view_quotation($id)
  {
  $data['title'] = 'Costing';

  $where = array(
    'qutid' => $id
        );
  $field = array(
    'quotation' => 'quotation.*',
    'products' => 'products.pName,products.pCode',
    'book_size' => 'book_size.bsName',
        );
  $join = array(
    'products' => 'products.pid = quotation.pid',
    'book_size' => 'book_size.bsid = quotation.bSize'
        );
  $quotation = $this->pm->get_data('quotation',$where,$field,$join);
  $data['quotation'] = $quotation[0]; 
  
  $sfield = array(
    'quotation_service' => 'quotation_service.*',
    'service' => 'service.sName,service.sCode'
        );
  $sjoin = array(
    'service' => 'service.sid = quotation_service.sid'
        );
  $data['squotation'] = $this->pm->get_data('quotation_service',$where,$sfield,$sjoin);
  
  $data['company'] = $this->pm->company_details();
  
  $this->load->view('quotation/viewquotation',$data);
}

public function edit_quotation($id)
  {
  $data['title'] = 'Costing';

  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['product'] = $this->pm->get_data('products',false);
  $data['bsize'] = $this->pm->get_data('book_size',array('status' => 'Active'));
  $data['service'] = $this->pm->get_data('service',array('status' => 'Active'));
  
  $swhere = array(
    'status' => 'Active',
    'ptid' => 1
        );
  $data['rproduct'] = $this->pm->get_data('products',$swhere);

  $where = array(
    'qutid' => $id
        );
    //var_dump($where);
  $sfield = array(
    'quotation_service' => 'quotation_service.*',
    'service' => 'service.sName,service.sCode'
        );
  $sjoin = array(
    'service' => 'service.sid = quotation_service.sid'
        );
  $data['squotation'] = $this->pm->get_data('quotation_service',$where,$sfield,$sjoin);
    //var_dump($data['squotation']); exit();
  $quotation = $this->pm->get_data('quotation',$where);
  $data['quotation'] = $quotation[0];    
  
  $this->load->view('quotation/editquotation',$data);
}

public function update_Quotation()
  {
  $info = $this->input->post();

  $where = array(
    'qutid' => $info['qutid']
        );

  $quotation = array(
    'qutDate'   => date('Y-m-d',strtotime($info['date'])),
    'custid'    => substr($info['customer'],1),
    'custType'  => substr($info['customer'],0,1),
    'pid'       => $info['product'],
    'bSize'     => $info['bSize'],
    'fSize'     => $info['fSize'],
    'bQuantity' => $info['bQuantity'],
    'tAmount'   => $info['tAmount'],
    'iMonth'    => $info['iMonth'],
    'invest'    => $info['invest'],
    'iAmount'   => $info['iAmount'],
    'oMonth'    => $info['oMonth'],
    'overhCost' => $info['overhCost'],
    'ocAmount'  => $info['ocAmount'],
    'rMonth'    => $info['rMonth'],
    'officeRent'=> $info['officeRent'],
    'rAmount'   => $info['rAmount'],
    'pMonth'    => $info['pMonth'],
    'profit'    => $info['profit'],
    'pAmount'   => $info['pAmount'],
    'nAmount'   => $info['nAmount'],
    'note'      => $info['note'],
    'upby'      => $_SESSION['uid']
        );

  $result = $this->pm->update_data('quotation',$quotation,$where);

  $this->pm->delete_data('quotation_service',$where);
  
  $lnth = count($info['service']);
    
  for($j = 0; $j < $lnth; $j++)
    {
    $qsdata = array(
        'qutid'    => $info['qutid'],
        'sid'      => $info['service'][$j],
        'pid'      => $info['rproduct'][$j],
        'pUnit'    => $info['pUnit'][$j],
        'sprice'   => $info['ssprice'][$j],
        'quantity' => $info['squantity'][$j],                 
        'tprice'   => $info['stprice'][$j],
        'regby'    => $_SESSION['uid']
            );
      //var_dump($purchase_product);            
    $this->pm->insert_data('quotation_service',$qsdata);
    }
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Costing update Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Quotation');
}

public function delete_quotation($id)
  {
  $where = array(
    'qutid' => $id
        );

  $result = $this->pm->delete_data('quotation',$where);
  $result2 = $this->pm->delete_data('quotation_product',$where);
  $this->pm->delete_data('quotation_service',$where);
  
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Costing delete Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Quotation');
}

public function approve_quotation($id)
  {
  $where = array(
    'qutid' => $id
        );

  $quotation = array(
    'status' => 1,
    'upby'   => $_SESSION['uid']
        );

  $result = $this->pm->update_data('quotation',$quotation,$where);
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Costing Approve Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Quotation');
}

public function costing_reports()
  {
  $data['title'] = 'Costing Report';
  $data['products'] = $this->pm->get_data('products',array('ptid' => 2));
  $data['company'] = $this->pm->company_details();

  if(isset($_GET['search']))
    {
    $report = $_GET['reports'];
    
    if($report == 'dailyReports')
      {
      $sdate = date("Y-m-d", strtotime($_GET['sdate']));
      $edate = date("Y-m-d", strtotime($_GET['edate']));
      $data['sdate'] = $sdate;
      $data['edate'] = $edate;
      $data['report'] = $report;
      $product = $_GET['dproduct'];
      $status = $_GET['dstatus'];
      $data['product'] = $product;
      $data['status'] = $status;
        //var_dump($product); exit();
      $data['costing'] = $this->pm->get_dcosting_data($sdate,$edate,$product,$status);
      }
    else if($report == 'monthlyReports')
      {
      $month = $_GET['month'];
      $data['month'] = $month;
      $year = $_GET['year'];
      $data['year'] = $year;
            //var_dump($data['month']); exit();
      if($month == 01)
        {
        $name = 'January';
        }
      else if($month == 02)
        {
        $name = 'February';
        }
      else if($month == 03)
        {
        $name = 'March';
        }
      else if($month == 04)
        {
        $name = 'April';
        }
      else if($month == 05)
        {
        $name = 'May';
        }
      else if($month == 06)
        {
        $name = 'June';
        }
      else if($month == 07)
        {
        $name = 'July';
        }
      else if($month == 8)
        {
        $name = 'August';
        }
      else if($month == 9)
        {
        $name = 'September';
        }
      else if($month == 10)
        {
        $name = 'October';
        }
      else if($month == 11)
        {
        $name = 'November';
        }
      else
        {
        $name = 'December';
        }
      $data['name'] = $name;
      $data['report'] = $report;
      $product = $_GET['mproduct'];
      $status = $_GET['mstatus'];
      $data['product'] = $product;
      $data['status'] = $status;

      $data['costing'] = $this->pm->get_mcosting_data($month,$year,$product,$status);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      $product = $_GET['yproduct'];
      $status = $_GET['ystatus'];
      $data['product'] = $product;
      $data['status'] = $status;

      $data['costing'] = $this->pm->get_ycosting_data($year,$product,$status);
      }
    }
  else
    {
    $data['costing'] = $this->pm->get_costing_data();
    }

  $this->load->view('quotation/costing_report',$data);
}

/////////////////////////////////////////// Requisition /////////////////////////////////////

public function purchase_quotation()
  {
  $data['title'] = 'Requisition';
  
  $field = array(
    'pquotation' => 'pquotation.*',
    'users' => 'users.name'
        );
  $join = array(
    'users' => 'users.uid = pquotation.regby'
        );
  $other = array(
    'order_by' => 'pqid'
        );
  
  if($_SESSION['all_requisition'] == 1)
    {
    $where = array(
      'rType' => 1
            );
    $data['quotation'] = $this->pm->get_data('pquotation',$where,$field,$join,$other);
    }
  else
    {
    $where = array(
      'pquotation.regby' => $_SESSION['uid'],
      'rType' => 1
        );
        
    $data['quotation'] = $this->pm->get_data('pquotation',$where,$field,$join,$other);
    }

    //   $data['quotation'] = $this->pm->get_data('pquotation',$where,false,false,$other);
    //var_dump($data['purchase']); exit();
  $this->load->view('quotation/pquotation_list',$data);
}

public function new_purchase_quotation() 
  {
  $data['title'] = 'Requisition';

  $where = array(
    'status' => 'Active',
    'ptid' => 1
        );
  $data['product'] = $this->pm->get_data('products',$where);
  $data['employee'] = $this->pm->get_data('employees',false);
  $data['category'] = $this->pm->get_data('categories',array('status' => 'Active'));
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();

  $this->load->view('quotation/new_pquotation',$data);
}

public function get_requisition_rproduct()
  {
  $where = array(
    'catid'  => $_POST['cid'],
    'scatid' => $_POST['id'],
    'ptid'   => 1,
    'status' => 'Active'
            );
  $grup = $this->pm->get_data('products',$where);
  $someJSON = json_encode($grup);
  echo $someJSON;
}

public function get_Requisition_Product($id)
  {
  $where = array(
    'products.pid' => $id,
    'tquantity >' => 0,
    //'stock.compid' => $_SESSION['compid']
        );
  $other = array(
    'join' => 'left'
        );
  $field = array(
    'stock' => 'stock.tquantity',
    'products' => 'products.*'
        );
  $join = array(
    'products' => 'products.pid = stock.pid'
        );
  
  $productlist = $this->pm->get_data('stock',$where,$field,$join,$other);

  $str = "";
  foreach($productlist as $value)
    {
    $id = $value['pid'];
    $sqt = $this->db->select('SUM(tquantity) as tqnt')
                ->from('stock')
                ->where('pid',$id)
                ->get()
                ->row();
    if($sqt)
      {
      $tpq = $sqt->tqnt;
      }
    else
      {
      $tpq = 0;
      }
      
    $str .= "<tr>
    <td>".$value['pName'].' ( '.$value['pCode'].' )'."<input type='hidden' name='product[]' value='".$value['pid']."' required ></td>
    <td>".$tpq."</td>
    <td><input type='text' class='form-control' name='quantity[]' id='quantity_".$value['pid']."' onkeyup='getTotal(".$id.")'  value='0' required ></td>
    <td><span class='item_remove btn btn-danger' onclick='deleteProduct(this)' ><i class='fa fa-trash'></i></span></td></tr>";
    }
  echo json_encode($str);
}

public function save_purchase_quotation()
  {
  $info = $this->input->post();

  $query = $this->db->select('pqid')
                ->from('pquotation')
                ->limit(1)
                ->order_by('pqid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->pqid+1;
    }
  else
    {
    $sn = 1;
    }

  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d",$sn);

  $cusid = 'RR-'.$cn.$pc;

  $quotation = array(
    'compid'        => $_SESSION['compid'],
    'rType'         => 1,
    'pqCode'        => $cusid,
    'pqDate'        => date('Y-m-d',strtotime($info['date'])),
    'catid'         => $info['category'],
    'scatid'        => $info['scategory'],
    'tQuantity'     => array_sum($info['quantity']),
    'instructedBy'  => $info['instructedBy'],
    'instructedFor' => $info['instructedFor'],
    'note'          => $info['note'],
    'regby'         => $_SESSION['uid']
        );
      //var_dump($quotation); exit();
  $result = $this->pm->insert_data('pquotation',$quotation);
        //var_dump($purchase_id); exit();

  if($result)
    {
    $length = count($info['product']);
    
    for ($i = 0; $i < $length; $i++)
      {
      $qdata = array(
        'pqid'     => $result,
        'pid'      => $info['product'][$i],
        'quantity' => $info['quantity'][$i],
        'regby'    => $_SESSION['uid']
            );
      //var_dump($purchase_product);            
      $result2 = $this->pm->insert_data('pquotation_product',$qdata);
      }
    }
  if($result2)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Requisition added Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Requisition');
}

public function approve_req($id)
  {
  $data['title'] = 'Approve Requisition';
  
  $data['pqid'] = $id;
  
  $where = array(
    'pqid' => $id
        );
  $other = array(
    'join' => 'left'
        );
  $pfield = array(
    'pquotation_product' => 'pquotation_product.*',
    'products' => 'products.pName,products.pCode',
    'sma_units' => 'sma_units.untName'
        );
  $pjoin = array(
    'products' => 'products.pid = pquotation_product.pid',
    'sma_units' => 'sma_units.untid = products.untid'
        );

  $data['reqProduct'] = $this->pm->get_data('pquotation_product',$where,$pfield,$pjoin,$other);
  
  $field = array(
    'pquotation' => 'pquotation.*',
    'users' => 'users.name'
        );
  $join = array(
    'users' => 'users.uid = pquotation.regby'
        );
  $prints = $this->pm->get_data('pquotation',$where,$field,$join,$other);
  $data['prints'] = $prints[0];

  $this->load->view('quotation/approve_requisition',$data);
}

public function save_approve_req()
  {
  $info = $this->input->post();
  
  $sale = array(
    'status' => 'Approved',              
    'upby'   => $_SESSION['uid']
            );
  $where = array(
    'pqid' => $info['pqid']
        );
    //var_dump($sale); exit();
  $result = $this->pm->update_data('pquotation',$sale,$where);
  //$this->pm->delete_data('sale_product',$where);
  
  $length = count($info['product']);

  for($i = 0; $i < $length; $i++)
    {
    $spdata = array(
      'pqid'     => $info['pqid'],
      'pid'      => $info['product'][$i],                       
      'quantity' => $info['quantity'][$i],
      'regby'    => $_SESSION['uid']
            );

    $this->pm->insert_data('requisition_aproduct',$spdata);
    }
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Requisition Approved Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  if($info['rType'] == 1){
    redirect('Requisition');
  }else{
      redirect('fRequisition');
  }
}

public function view_purchase_quotation($id)
  {
  $data['title'] = 'Requisition';

  $where = array(
    'pqid' => $id
        );
  $pjoin = array(
    'products' => 'products.pid = pquotation_product.pid'
        );
  $data['pquotation'] = $this->pm->get_data('pquotation_product',$where,false,$pjoin);
  
  $field = array(
    'pquotation' => 'pquotation.*',
    'employees' => 'employees.empCode,employees.empName'
        );
  $join = array(
    'employees' => 'employees.empid = pquotation.instructedBy'
        );
  $quotation = $this->pm->get_data('pquotation',$where,$field,$join);
  $data['quotation'] = $quotation[0];    
  
  $data['company'] = $this->pm->company_details();
  
  $this->load->view('quotation/view_pquotation',$data);
}

public function edit_purchase_quotation($id)
  {
  $data['title'] = 'Requisition';
  $pwhere = array(
    'status' => 'Active',
    'ptid' => 1
        );
  $data['product'] = $this->pm->get_data('products',$pwhere);
  $data['employee'] = $this->pm->get_data('employees',false);
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['category'] = $this->pm->get_data('categories',array('status' => 'Active'));

  $where = array(
    'pqid' => $id
        );
  $field = array(
    'pquotation_product' => 'pquotation_product.*',
    'products' => 'products.pName,products.pCode'
        );
  $join = array(
    'products' => 'products.pid = pquotation_product.pid'
        );
  $data['pquotation'] = $this->pm->get_data('pquotation_product',$where,$field,$join);

  $quotation = $this->pm->get_data('pquotation',$where);
  $data['quotation'] = $quotation[0];    
  
  $this->load->view('quotation/edit_pquotation',$data);
}

public function update_purchase_quotation()
  {
  $info = $this->input->post();

  $where = array(
    'pqid' => $info['pqid']
        );

  $quotation = array(
    'compid'        => $_SESSION['compid'],
    'pqDate'        => date('Y-m-d',strtotime($info['date'])),
    'catid'         => $info['category'],
    'scatid'        => $info['scategory'],
    'tQuantity'     => array_sum($info['quantity']),
    'instructedBy'  => $info['instructedBy'],
    'instructedFor' => $info['instructedFor'],
    'note'          => $info['note'],
    'upby'          => $_SESSION['uid']
        );

  $result = $this->pm->update_data('pquotation',$quotation,$where);

  $this->pm->delete_data('pquotation_product',$where);
  
  $length = count($info['product']);
    
  for ($i = 0; $i < $length; $i++)
    {
    $qdata = array(
      'pqid'     => $info['pqid'],
      'pid'      => $info['product'][$i],
    //   'pprice'   => $info['sprice'][$i],
      'quantity' => $info['quantity'][$i],                 
    //   'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
            );
      //var_dump($purchase_product);            
    $result2 = $this->pm->insert_data('pquotation_product',$qdata);
    }
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Requisition updated Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Requisition');
}

public function delete_purchase_quotation($id)
  {
  $where = array(
    'pqid' => $id
        );

  $result = $this->pm->delete_data('pquotation',$where);
  $result2 = $this->pm->delete_data('pquotation_product',$where);
  
  if($result && $result2)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Requisition deleted Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Requisition');
}

//////////////////////////////////////// Delivery Raw Requisition ///////////////////////////////////

public function delivery_list()
  {
  $data['title'] = 'Delivery';

  $other = array(
    'order_by' => 'did',
    'join' => 'left'
        );
  $join = array(
    'users' => 'users.uid = delivery.empid'
        );
  $field = array(
    'delivery' => 'delivery.*',
    'users' => 'users.name,users.mobile'
        );    
  if($_SESSION['all_rmdelivery'] == 1)
    {
    $where = array(
      'reqType' => 1
        );
    $data['delivery'] = $this->pm->get_data('delivery',$where,$field,$join,$other);
    }
  else
    {
    $where = array(
      'delivery.regby' => $_SESSION['uid'],
      'reqType' => 1
            );
    $data['delivery'] = $this->pm->get_data('delivery',$where,$field,$join,$other);
    }
  

  $this->load->view('delivery/delivery_list',$data);
}

public function new_delivery()
  {
  $data['title'] = 'Delivery';
  $data['memo'] = $this->pm->get_sale_memo_data();

  $this->load->view('delivery/new_delivery',$data);
}

public function search_delivery()
  {
  $data['title'] = 'Delivery';
  
  $info = $this->input->post();

  $where = array(
    'pqCode' => $info['mNumber'],
    'pquotation.status' => 'Approved',
    'pquotation.rType' => 1
        );
  $other = array(
    'join' => 'left'
        );
  $join = array(
    'users' => 'users.uid = pquotation.regby'
        );
  $field = array(
    'pquotation' => 'pquotation.*',
    'users' => 'users.name'
        );

  $purchase = $this->pm->get_data('pquotation',$where,$field,$join,$other);
    //var_dump($purchase); exit();
  $data['pquotation'] = $purchase[0];

  $pwhere = array(
    'pqid' => $purchase[0]['pqid']
        );
  $pfield = array(
    'requisition_aproduct' => 'requisition_aproduct.*',
    'products' => 'products.pName,products.pCode',
    'sma_units' => 'sma_units.untName'
        );
  $pjoin = array(
    'products' => 'products.pid = requisition_aproduct.pid',
    'sma_units' => 'sma_units.untid = products.untid'
        );

  $data['sproduct'] = $this->pm->get_data('requisition_aproduct',$pwhere,$pfield,$pjoin,$other);

  $this->load->view('delivery/search_delivery',$data);
}

public function save_delivery()
  {
  $info = $this->input->post();

  $sale = array(
    'compid'   => $_SESSION['compid'],
    'reqType'  => 1,
    'dDate'    => date('Y-m-d', strtotime($info['date'])),
    'rInvoice' => $info['pqCode'],
    'empid'    => $info['employee'],
    // 'reference'=> $info['reference'],
    'notes'    => $info['note'],          
    'regby'    => $_SESSION['uid']
        );
    //var_dump($sale); exit();
  $result = $this->pm->insert_data('delivery',$sale);

  $length = count($info['product']);

  for($i = 0; $i < $length; $i++)
    {
    $spdata = array(
      'did'      => $result,
      'pid'      => $info['product'][$i],
      'quantity' => $info['quantity'][$i],
      'regby'    => $_SESSION['uid']
            );

    $this->pm->insert_data('delivery_product',$spdata);

    $swhere = array(
      'pid' => $info['product'][$i]
              );

    $stpd = $this->pm->get_data('stock',$swhere);
    $this->pm->delete_data('stock',$swhere);

    if($stpd)
      {
      $tqnt = $stpd[0]['tquantity']-$info['quantity'][$i];
      }
    else
      {
      $tqnt = '-'.$info['quantity'][$i];
      }

    $stock = array(
      'compid'    => $_SESSION['compid'],
      'pid'       => $info['product'][$i],
      'tquantity' => $tqnt,
      'regby'     => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock);  
    }
  
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Delivery Successfully !</h4></div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
      <h4><i class="icon fa fa-ban"></i> Failed !</h4></div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('delivery');
}

public function view_delivery($id)
  {
  $data['title'] = 'Delivery';

  $pwhere = array(
    'delivery_product.did' => $id
        );
  $other = array(
    'join' => 'left'
        );
  $pfield = array(
    'delivery_product' => 'delivery_product.*',
    'products' => 'products.pName,products.pCode',
    'delivery' => 'delivery.rInvoice',
    'sma_units' => 'sma_units.untName'
        );
  $pjoin = array(
    'products' => 'products.pid = delivery_product.pid',
    'sma_units' => 'sma_units.untid = products.untid',
    'delivery' => 'delivery.did = delivery_product.did'
        );

  $data['dproduct'] = $this->pm->get_data('delivery_product',$pwhere,$pfield,$pjoin,$other);
  $where = array(
    'did' => $id
        );
  $join = array(
    'users' => 'users.uid = delivery.empid'
        );
  $field = array(
    'delivery' => 'delivery.*',
    'users' => 'users.*'
        );

  $purchase = $this->pm->get_data('delivery',$where,$field,$join,$other);
  $data['prints'] = $purchase[0];
    //var_dump($cusid); exit();
  $data['company'] = $this->pm->company_details();
    
  $this->load->view('delivery/view_delivery',$data);
}

public function delete_delivery($id)
  {
  $where = array(
    'did' => $id
        );

  $result = $this->pm->delete_data('delivery',$where);
  $pproduct = $this->pm->get_data('delivery_product',$where);
  $this->pm->delete_data('delivery_product',$where);
  $this->pm->delete_data('delivery_pserial',$where);

  $lnth = count($pproduct);

  for($i = 0; $i < $lnth; $i++)
    {
    $swhere = array(
      'pid' => $pproduct[$i]['pid']
            );

    $spd = $this->pm->get_data('stock',$swhere);
    $this->pm->delete_data('stock',$swhere);
        
    if($spd)
      {
      if($pproduct)
        {
        $tqnt = ($spd[0]['tquantity']+$pproduct[$i]['quantity']);
        }
      else
        {
        $tqnt = $spd[0]['tquantity'];
        }
      }
    else
      {
      $tqnt = 0;
      }

    $stock = array(
      'compid'    => $_SESSION['compid'],
      'pid'       => $pproduct[$i]['pid'],
      'tquantity' => $tqnt,
      'regby'     => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock); 
    }
  
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Deliver delete Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('delivery');
}

//////////////////////////////////////// END Delivery Raw Requisition ///////////////////////////////////


public function requisition_list()
  {
  $data['title'] = 'Finish Goods Requisition';
  
  $field = array(
    'pquotation' => 'pquotation.*',
    'users' => 'users.name'
        );
  $join = array(
    'users' => 'users.uid = pquotation.regby'
        );
  $other = array(
    'order_by' => 'pqid'
        );
  
  if($_SESSION['all_fgrequisition'] == 1)
    {
    $where = array(
      'rType' => 2
            );
    $data['quotation'] = $this->pm->get_data('pquotation',$where,$field,$join,$other);
    }
  else
    {
    $where = array(
      'pquotation.regby' => $_SESSION['uid'],
      'rType' => 2
        );
    $data['quotation'] = $this->pm->get_data('pquotation',$where,$field,$join,$other);
    }
  //var_dump($data['purchase']); exit();
  $this->load->view('quotation/requisition_list',$data);
}

public function new_requisition() 
  {
  $data['title'] = 'Finish Goods Requisition';

  $where = array(
    'status' => 'Active',
    'ptid' => 2
        );
  $data['product'] = $this->pm->get_data('products',$where);
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['category'] = $this->pm->get_data('categories',array('status' => 'Active'));

  $this->load->view('quotation/new_requisition',$data);
}

public function get_requisition_fproduct()
  {
  $where = array(
    'catid'  => $_POST['cid'],
    'scatid' => $_POST['id'],
    'ptid'   => 2,
    'status' => 'Active'
            );
  $grup = $this->pm->get_data('products',$where);
  $someJSON = json_encode($grup);
  echo $someJSON;
}

public function save_requisition()
  {
  $info = $this->input->post();

  $query = $this->db->select('pqid')
                ->from('pquotation')
                ->limit(1)
                ->order_by('pqid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->pqid+1;
    }
  else
    {
    $sn = 1;
    }

  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d",$sn);

  $cusid = 'FR-'.$cn.$pc;

  $quotation = array(
    'compid'    => $_SESSION['compid'],
    'rType'     => 2,
    'pqCode'    => $cusid,
    'pqDate'    => date('Y-m-d',strtotime($info['date'])),
    'catid'     => $info['category'],
    'scatid'    => $info['scategory'],
    'tQuantity' => array_sum($info['quantity']),
    'note'      => $info['note'],
    'regby'     => $_SESSION['uid']
        );
      //var_dump($quotation); exit();
  $result = $this->pm->insert_data('pquotation',$quotation);
        //var_dump($purchase_id); exit();

  if($result)
    {
    $length = count($info['product']);
    
    for ($i = 0; $i < $length; $i++)
      {
      $qdata = array(
        'pqid'     => $result,
        'pid'      => $info['product'][$i],
        // 'pprice'   => $info['sprice'][$i],
        'quantity' => $info['quantity'][$i],                 
        // 'tprice'   => $info['tprice'][$i],
        'regby'    => $_SESSION['uid']
            );
      //var_dump($purchase_product);            
      $result2 = $this->pm->insert_data('pquotation_product',$qdata);
      }
    }
  if($result2)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Requisition added Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('fRequisition');
}

public function view_requisition($id)
  {
  $data['title'] = 'Finish Requisition';

  $where = array(
    'pqid' => $id
        );
  $pjoin = array(
    'products' => 'products.pid = pquotation_product.pid'
        );
  $data['pquotation'] = $this->pm->get_data('pquotation_product',$where,false,$pjoin);
  
  $quotation = $this->pm->get_data('pquotation',$where);
  $data['quotation'] = $quotation[0];    
  
  $data['company'] = $this->pm->company_details();
  
  $this->load->view('quotation/view_requisition',$data);
}

public function edit_requisition($id)
  {
  $data['title'] = 'Requisition';
  $pwhere = array(
    'status' => 'Active',
    'ptid' => 2
        );
  $data['product'] = $this->pm->get_data('products',$pwhere);
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['category'] = $this->pm->get_data('categories',array('status' => 'Active'));

  $where = array(
    'pqid' => $id
        );
  $field = array(
    'pquotation_product' => 'pquotation_product.*',
    'products' => 'products.pName,products.pCode'
        );
  $join = array(
    'products' => 'products.pid = pquotation_product.pid'
        );
  $data['pquotation'] = $this->pm->get_data('pquotation_product',$where,$field,$join);

  $quotation = $this->pm->get_data('pquotation',$where);
  $data['quotation'] = $quotation[0];    
  
  $this->load->view('quotation/edit_requisition',$data);
}

public function update_requisition()
  {
  $info = $this->input->post();

  $where = array(
    'pqid' => $info['pqid']
        );

  $quotation = array(
    'compid'    => $_SESSION['compid'],
    'pqDate'    => date('Y-m-d',strtotime($info['date'])),
    'catid'     => $info['category'],
    'scatid'    => $info['scategory'],
    'tQuantity' => array_sum($info['quantity']),
    'note'      => $info['note'],
    'upby'      => $_SESSION['uid']
        );

  $result = $this->pm->update_data('pquotation',$quotation,$where);

  $this->pm->delete_data('pquotation_product',$where);
  
  $length = count($info['product']);
    
  for ($i = 0; $i < $length; $i++)
    {
    $qdata = array(
      'pqid'     => $info['pqid'],
      'pid'      => $info['product'][$i],
    //   'pprice'   => $info['sprice'][$i],
      'quantity' => $info['quantity'][$i],                 
    //   'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
            );
      //var_dump($purchase_product);            
    $result2 = $this->pm->insert_data('pquotation_product',$qdata);
    }
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Requisition updated Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('fRequisition');
}

public function delete_requisition($id)
  {
  $where = array(
    'pqid' => $id
        );

  $result = $this->pm->delete_data('pquotation',$where);
  $result2 = $this->pm->delete_data('pquotation_product',$where);
  
  if($result && $result2)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Requisition deleted Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('fRequisition');
}

//////////////////////////////////////// Delivery Finish Requisition ///////////////////////////////////
public function fdelivery_list()
  {
  $data['title'] = 'Delivery';

  $other = array(
    'order_by' => 'did',
    'join' => 'left'
        );
  $join = array(
    'users' => 'users.uid = delivery.empid'
        );
  $field = array(
    'delivery' => 'delivery.*',
    'users' => 'users.name,users.mobile'
        );    
  if($_SESSION['all_fgdelivery'] == 1)
    {
    $where = array(
      'reqType' => 2
        );
    $data['delivery'] = $this->pm->get_data('delivery',$where,$field,$join,$other);
    }
  else
    {
    $where = array(
      'delivery.regby' => $_SESSION['uid'],
      'reqType' => 2
            );
    $data['delivery'] = $this->pm->get_data('delivery',$where,$field,$join,$other);
    }

  $this->load->view('delivery/fdelivery_list',$data);
}

public function new_fdelivery()
  {
  $data['title'] = 'Delivery';
  $data['memo'] = $this->pm->get_fsale_memo_data();

  $this->load->view('delivery/new_fdelivery',$data);
}

public function search_fdelivery()
  {
  $data['title'] = 'Finish Delivery';
  
  $info = $this->input->post();

  $where = array(
    'pqCode' => $info['mNumber'],
    'pquotation.status' => 'Approved',
    'pquotation.rType' => 2
        );
  $other = array(
    'join' => 'left'
        );
  $join = array(
    'users' => 'users.uid = pquotation.regby'
        );
  $field = array(
    'pquotation' => 'pquotation.*',
    'users' => 'users.name'
        );

  $purchase = $this->pm->get_data('pquotation',$where,$field,$join,$other);
    //var_dump($purchase); exit();
  $data['pquotation'] = $purchase[0];

  $pwhere = array(
    'pqid' => $purchase[0]['pqid']
        );
  $pfield = array(
    'requisition_aproduct' => 'requisition_aproduct.*',
    'products' => 'products.pName,products.pCode',
    'sma_units' => 'sma_units.untName'
        );
  $pjoin = array(
    'products' => 'products.pid = requisition_aproduct.pid',
    'sma_units' => 'sma_units.untid = products.untid'
        );

  $data['sproduct'] = $this->pm->get_data('requisition_aproduct',$pwhere,$pfield,$pjoin,$other);

  $this->load->view('delivery/search_fdelivery',$data);
}

public function save_fdelivery()
  {
  $info = $this->input->post();

  $sale = array(
    'compid' => $_SESSION['compid'],
    'reqType'     => 2,
    'dDate'    => date('Y-m-d', strtotime($info['date'])),
    'rInvoice' => $info['pqCode'],
    'empid'    => $info['employee'],
    // 'reference'=> $info['reference'],
    'notes'    => $info['note'],          
    'regby'    => $_SESSION['uid']
        );
    //var_dump($sale); exit();
  $result = $this->pm->insert_data('delivery',$sale);

  $length = count($info['product']);

  for($i = 0; $i < $length; $i++)
    {
    $spdata = array(
      'did'      => $result,
      'pid'      => $info['product'][$i],
      'quantity' => $info['quantity'][$i],
      'regby'    => $_SESSION['uid']
            );

    $this->pm->insert_data('delivery_product',$spdata);

    $swhere = array(
      'pid' => $info['product'][$i]
              );

    $stpd = $this->pm->get_data('stock',$swhere);
    $this->pm->delete_data('stock',$swhere);

    if($stpd)
      {
      $tqnt = $stpd[0]['tquantity']-$info['quantity'][$i];
      }
    else
      {
      $tqnt = '-'.$info['quantity'][$i];
      }

    $stock = array(
      'compid'    => $_SESSION['compid'],
      'pid'       => $info['product'][$i],
      'tquantity' => $tqnt,
      'regby'     => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock);  
    }
  
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Delivery Successfully !</h4></div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
      <h4><i class="icon fa fa-ban"></i> Failed !</h4></div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('finish_delivery');
}

public function view_fdelivery($id)
  {
  $data['title'] = 'Delivery';

  $pwhere = array(
    'delivery_product.did' => $id,
    'delivery.reqType' => 2
        );
  $other = array(
    'join' => 'left'
        );
  $pfield = array(
    'delivery_product' => 'delivery_product.*',
    'products' => 'products.pName,products.pCode',
    'delivery' => 'delivery.rInvoice, delivery.reqType',
    'sma_units' => 'sma_units.untName'
        );
  $pjoin = array(
    'products' => 'products.pid = delivery_product.pid',
    'sma_units' => 'sma_units.untid = products.untid',
    'delivery' => 'delivery.did = delivery_product.did'
        );

  $data['dproduct'] = $this->pm->get_data('delivery_product',$pwhere,$pfield,$pjoin,$other);
  $where = array(
    'did' => $id
        );
  $join = array(
    'users' => 'users.uid = delivery.empid'
        );
  $field = array(
    'delivery' => 'delivery.*',
    'users' => 'users.*'
        );

  $purchase = $this->pm->get_data('delivery',$where,$field,$join,$other);
  $data['prints'] = $purchase[0];
    //var_dump($cusid); exit();
  $data['company'] = $this->pm->company_details();
    
  $this->load->view('delivery/view_fdelivery',$data);
}

public function delete_fdelivery($id)
  {
  $where = array(
    'did' => $id
        );

  $result = $this->pm->delete_data('delivery',$where);
  $pproduct = $this->pm->get_data('delivery_product',$where);
  $this->pm->delete_data('delivery_product',$where);
  $this->pm->delete_data('delivery_pserial',$where);

  $lnth = count($pproduct);

  for($i = 0; $i < $lnth; $i++)
    {
    $swhere = array(
      'pid' => $pproduct[$i]['pid']
            );

    $spd = $this->pm->get_data('stock',$swhere);
    $this->pm->delete_data('stock',$swhere);
        
    if($spd)
      {
      if($pproduct)
        {
        $tqnt = ($spd[0]['tquantity']+$pproduct[$i]['quantity']);
        }
      else
        {
        $tqnt = $spd[0]['tquantity'];
        }
      }
    else
      {
      $tqnt = 0;
      }

    $stock = array(
      'compid'    => $_SESSION['compid'],
      'pid'       => $pproduct[$i]['pid'],
      'tquantity' => $tqnt,
      'regby'     => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock); 
    }
  
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Finish Delivery deleted Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('finish_delivery');
}
//////////////////////////////////////// END Delivery Finish Requisition ///////////////////////////////////

public function save_size()
  {
  $info = $this->input->post();

  $data = array(
    'compid'    => $_SESSION['compid'],
    'bsName'  => $info['bsName'],
    'regby'       => $_SESSION['uid']
        );

  $result = $this->pm->insert_data('book_size',$data);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Book Size added Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('newQuotation');
}

public function get_costing_bsizes()
    {
    $other = array(
        'order_by' => 'bsid'
            );
    $where = array(
        'compid' => $_SESSION['compid'],
        'status' => 'Active'
            );
    $section = $this->pm->get_data('book_size',$where,false,false,$other);
    $someJSON = json_encode($section);
    echo $someJSON;
}

//////////////////////////////////////// Start Quotation ///////////////////////////////////
public function sale_quotation_list()
  {
  $data['title'] = 'Quotation';
 
  $other = array(
    'order_by' => 'squid',
        );
  if($_SESSION['all_squotation'] == 1)
    {
    $data['quotation'] = $this->pm->get_data('squotation',false,false,false,$other);
    }
  else
    {
    $where = array(
      'squotation.regby' => $_SESSION['uid']
            );
    $data['quotation'] = $this->pm->get_data('squotation',$where,false,false,$other);
    }
  
    //var_dump($data['purchase']); exit();
  $this->load->view('quotation/sale_quotation_list',$data);
}

public function new_sale_quotation() 
  {
  $data['title'] = 'Quotation';

  $where = array(
    'status' => 'Active',
    'ptid' => 2
        );
  $data['product'] = $this->pm->get_data('products',$where);
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();

  $this->load->view('quotation/new_sale_quotation',$data);
}

public function get_quotation_product_details($id)
  {
  $where = array(
    'pid' => $id
        );

  $productlist = $this->pm->get_data('products',$where);
    
  $str = "";
  foreach($productlist as $value)
    {
    $id = $value['pid'];
    $str .= "<tr>
    <td>".$value['pName']."<input type='hidden' name='product[]' value='".$id."' required ></td>
    <td><input type='text' class='form-control' name='squantity[]' id='quantity_".$id."' onkeyup='getstotal(".$id.")'  value='1' required ></td>
    <td><input type='text' class='form-control' name='ssprice[]' id='sprice_".$id."' onkeyup='getstotal(".$id.")' value='".$value['sprice']."' required ></td>
    <td><input type='text' class='tsPrice form-control' name='stprice[]' id='tprice_".$id."' value='".$value['sprice']."' required readonly ></td>
    <td><span class='item_remove btn btn-danger' onclick='deleteProduct(this)' ><i class='fa fa-trash'></i></span></td></tr>";
    }
  echo json_encode($str);
}

public function save_sale_quotation()
  {
  $info = $this->input->post();

  $query = $this->db->select('squid')
                ->from('squotation')
                ->limit(1)
                ->order_by('squid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->squid+1;
    }
  else
    {
    $sn = 1;
    }

  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d",$sn);

  $cusid = 'Q-'.$cn.$pc;

  $quotation = array(
    'compid'   => $_SESSION['compid'],
    'sqCode'   => $cusid,
    'sqDate'   => date('Y-m-d',strtotime($info['date'])),
    'custid'   => substr($info['customer'],1),
    'custType' => substr($info['customer'],0,1),
    'tAmount'  => $info['tAmount'],
    'note'     => $info['note'],
    'regby'    => $_SESSION['uid']
        );
      //var_dump($quotation); exit();
  $result = $this->pm->insert_data('squotation',$quotation);
        //var_dump($purchase_id); exit();
  if($result)
    {
    $lnth = count($info['product']);
    
    for($j = 0; $j < $lnth; $j++)
      {
      $qsdata = array(
        'squid'    => $result,
        'pid'      => $info['product'][$j],
        'quantity' => $info['squantity'][$j],
        'sprice'   => $info['ssprice'][$j],                 
        'tprice'   => $info['stprice'][$j],
        'regby'    => $_SESSION['uid']
            );
      //var_dump($purchase_product);            
      $this->pm->insert_data('squotation_product',$qsdata);
      }
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Quotation added Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('SQuotation');
}

public function view_sale_quotation($id)
  {
  $data['title'] = 'Quotation';

  $where = array(
    'squid' => $id
        );
  $quotation = $this->pm->get_data('squotation',$where);
  $data['quotation'] = $quotation[0]; 
  
  $field = array(
    'squotation_product' => 'squotation_product.*',
    'products' => 'products.pName,products.pCode'
        );
  $join = array(
    'products' => 'products.pid = squotation_product.pid'
        );
  $data['squotation'] = $this->pm->get_data('squotation_product',$where,$field,$join);
  
  $data['company'] = $this->pm->company_details();
  
  $this->load->view('quotation/view_sale_quotation',$data);
}

public function edit_sale_quotation($id)
  {
  $data['title'] = 'Quotation';

  $where = array(
    'status' => 'Active',
    'ptid' => 2
        );
  $data['product'] = $this->pm->get_data('products',$where);
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  
  $qwhere = array(
    'squid' => $id
        );
    //var_dump($where);
  $field = array(
    'squotation_product' => 'squotation_product.*',
    'products' => 'products.pName,products.pCode'
        );
  $join = array(
    'products' => 'products.pid = squotation_product.pid'
        );
  $data['squotation'] = $this->pm->get_data('squotation_product',$qwhere,$field,$join);
    //var_dump($data['squotation']); exit();
  $quotation = $this->pm->get_data('squotation',$qwhere);
  $data['quotation'] = $quotation[0];    
  
  $this->load->view('quotation/edit_sale_quotation',$data);
}

public function update_sale_quotation()
  {
  $info = $this->input->post();

  $where = array(
    'squid' => $info['squid']
        );

  $quotation = array(
    'sqDate'   => date('Y-m-d',strtotime($info['date'])),
    'custid'   => substr($info['customer'],1),
    'custType' => substr($info['customer'],0,1),
    'tAmount'  => $info['tAmount'],
    'note'     => $info['note'],
    'upby'      => $_SESSION['uid']
        );

  $result = $this->pm->update_data('squotation',$quotation,$where);

  $this->pm->delete_data('squotation_product',$where);
  
  $lnth = count($info['product']);
    
  for($j = 0; $j < $lnth; $j++)
    {
    $qsdata = array(
      'squid'    => $info['squid'],
      'pid'      => $info['product'][$j],
      'quantity' => $info['squantity'][$j],
      'sprice'   => $info['ssprice'][$j],                 
      'tprice'   => $info['stprice'][$j],
      'regby'    => $_SESSION['uid']
            );
      //var_dump($purchase_product);            
    $this->pm->insert_data('squotation_product',$qsdata);
    }
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Quotation update Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('SQuotation');
}

public function delete_sale_quotation($id)
  {
  $where = array(
    'squid' => $id
        );

  $result = $this->pm->delete_data('squotation',$where);
  $this->pm->delete_data('squotation_product',$where);
  
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Quotation delete Successfully !</h4>
        </div>'
            ];  
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('SQuotation');
}


}