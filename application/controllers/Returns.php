<?php
if(!defined('BASEPATH')) 
  exit('No direct script access allowed');

class Returns extends CI_Controller {

public function __construct(){
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}

public function index()
  {
  $data['title'] = 'Sale Returns';
  
  $other = array(
    'order_by' => 'srid'
        );
  if($_SESSION['all_sreturn'] == 1)
    {
    $data['return'] = $this->pm->get_data('returns',false,false,false,$other);
    }
  else
    {
    $where = array(
      'returns.regby' => $_SESSION['uid']
            );
    $data['return'] = $this->pm->get_data('returns',$where,false,false,$other);
    }
  

  $this->load->view('return/returns',$data);
}

public function new_return()
  {
  $data['title'] = 'Sale Returns';
          
  $data['product'] = $this->pm->get_data('products',false);
  $data['subaccount'] = $this->pm->get_receiveable_account_data();
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['mainaccount'] = $this->pm->get_income_account_data();
  $data['mainsaccount'] = $this->pm->get_income_saccount_data();
  $data['maincaccount'] = $this->pm->get_income_caccount_data();

  $this->load->view('return/newReturn',$data);
}

public function returns_by_sales_invoice()
  {
  $data['title'] = 'Sale Returns';
  
  $data['product'] = $this->pm->get_data('products',false);
  $data['subaccount'] = $this->pm->get_receiveable_account_data();
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['mainaccount'] = $this->pm->get_income_account_data();
  $data['mainsaccount'] = $this->pm->get_income_saccount_data();
  $data['maincaccount'] = $this->pm->get_income_caccount_data();
  
  $id = $this->input->post('returnid');
  $swhere = array(
    'invoice' => $id
        );
  $sales = $this->pm->get_data('sales',$swhere);
  if($sales)
    {
    $data['returns'] = $sales[0];

    $where = array(
      'said' => $sales[0]['said']            
            );
    $other = array(
      'join' => 'left'
            );
    $field = array(
      'sale_product' => 'sale_product.*',
      'products' => 'products.pName,products.pCode'
         );
    $join = array(
      'products' => 'products.pid = sale_product.pid'
             );
    $data['rproduct'] = $this->pm->get_data('sale_product',$where,$field,$join,$other);

    $this->load->view('return/editReturn',$data);
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> This Invoice ID Can not exit !</h4>
        </div>'
            ];
    $this->session->set_userdata($sdata);
    redirect('newReturn');
    }
}

public function getDetails()
  {
  $id = $this->input->post('id');

  $where = array('pid' => $id);

  $products = $this->pm->get_data('products',$where);
  $str = '';
  foreach($products as $value){
    $id=$value['pid'];
    $str.="<tr>
    <td>".$value['pName']." ( ".$value['pCode']." )"."<input type='hidden' name='product[]' value='".$value['pid']."' required >
    </td>
    <td><input type='text' class='form-control' name='quantity[]' id='quantity_".$value['pid']."' onkeyup='totalPrice(".$id.")' value='0' required >
    </td>
    <td><input type='text' class='form-control' name='sprice[]' id='sprice_".$value['pid']."' onkeyup='totalPrice(".$id.")' value='".$value['sprice']."' required >
    </td>
    <td><input type='text' class='tPrice form-control' name='tprice[]' readonly id='tprice_".$value['pid']."' value='0' required >
    </td>
    <td><span class='btn btn-danger item_remove' onclick='deleteProduct(this)' >x</span></td>
    </tr>";
    }
  echo json_encode($str);
}

public function save_returns()
  {
  $info = $this->input->post();
  
  $query = $this->db->select('srid')
                ->from('returns')
                ->limit(1)
                ->order_by('srid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->srid+1;
    }
  else
    {
    $sn = 1;
    }

  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d", $sn);

  $cusid = 'SR-'.$cn.$pc;

  $data = array(
    'compid'   => $_SESSION['compid'],
    'srCode'   => $cusid,
    'srDate'   => date('Y-m-d',strtotime($info['date'])),
    'custid'   => substr($info['customer'],1),
    'custType' => substr($info['customer'],0,1),
    'sLegder'  => substr($info['sledger'],1),
    'slType'   => substr($info['sledger'],0,1),
    'invoice'  => $info['invoice'],
    'tAmount'  => $info['tAmount'],
    'pAmount'  => $info['tAmount']-$info['scAmount'],
    'scharge'  => $info['scharge'],      
    'scAmount' => $info['scAmount'],
    'note'     => $info['note'],          
    'regby'    => $_SESSION['uid']
            );
    //var_dump($sale); exit();
    
  $result = $this->pm->insert_data('returns',$data);
       
  $length = count($info['product']);

  for($i = 0;$i < $length;$i++)
    {
    $rpdata = array(
      'srid'     => $result,
      'pid'      => $info['product'][$i],
      'quantity' => $info['quantity'][$i],
      'sprice'   => $info['sprice'][$i],
      'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
            );

    $result2 = $this->pm->insert_data('returns_product',$rpdata);

    $swhere = array(
      'pid' => $info['product'][$i]
              );

    $stpd = $this->pm->get_data('stock',$swhere);
    $this->pm->delete_data('stock',$swhere);

    if($stpd)
      {
      $tquantity = $stpd[0]['tquantity']+$info['quantity'][$i];
      $dtqnt = $stpd[0]['dtquantity'];
      }
    else
      {
      $tquantity = $info['quantity'][$i];
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $info['product'][$i],
      'tquantity'  => $tquantity,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
            //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock); 
    }
  
  $vcdata = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $cusid,
    'vuType'   => 3,
    'tdAmount' => 0,
    'tcAmount' => $info['tAmount']-$info['scAmount'],
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  $cvoucher = $this->pm->insert_data('vaucher',$vcdata);
    //var_dump($vid); exit();
  $cvpdata = array(
    'vuid'    => $cvoucher,
    'vptype'  => 2,
    'catype'  => substr($info['customer'],0,1),
    'caid'    => substr($info['customer'],1),
    'dAmount' => 0,
    'cAmount' => $info['tAmount']-$info['scAmount'],
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  $this->pm->insert_data('voucher_particular',$cvpdata);
 
  $vddata = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $cusid,
    'vuType'   => 3,
    'tdAmount' => $info['tAmount']-$info['scAmount'],
    'tcAmount' => 0,
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  $dvoucher = $this->pm->insert_data('vaucher',$vddata);
    //var_dump($vid); exit();
  $dvpdata = array(
    'vuid'    => $dvoucher,
    'vptype'  => 1,
    'catype'  => substr($info['sledger'],0,1),
    'caid'    => substr($info['sledger'],1),
    'dAmount' => $info['tAmount']-$info['scAmount'],
    'cAmount' => 0,
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  $this->pm->insert_data('voucher_particular',$dvpdata); 
        
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Products Returns add Successfully !</h4>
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
  redirect('Return');
}

public function view_return($id)
  {
  $data['title'] = 'Return View';

  $other = array(
    'join' => 'left'
        );
  $where = array(
    'srid' => $id
        );
  $field = array(
    'returns' => 'returns.*',
    'users' => 'users.name'
          );
  $join = array(
    'users' => 'users.uid = returns.regby',
          );
  $returns = $this->pm->get_data('returns',$where,$field,$join,$other);
  $data['returns'] = $returns[0];

  $rfield = array(
    'returns_product' => 'returns_product.*',
    'products' => 'products.pName,products.pCode'
          );
  $rjoin = array(
    'products' => 'returns_product.pid = products.pid',
          );

  $data['rproduct']=$this->pm->get_data('returns_product',$where,$rfield,$rjoin,$other);
  $data['company'] = $this->pm->company_details();

  $this->load->view('return/viewReturns',$data);
}

public function delete_returns($id,$id2)
  {
  $where = array(
    'srid' => $id
        );
  $vwhere = array(
    'vuCode' => $id2
        );
  $result = $this->pm->delete_data('returns',$where);
  $pproduct = $this->pm->get_data('returns_product',$where);
  $result2 = $this->pm->delete_data('returns_product',$where);
    
  $length = count($pproduct);

  for($i = 0; $i < $length; $i++)
    {
    $swhere = array(
      'compid'     => $_SESSION['compid'],
      'pid' => $pproduct[$i]['pid']
            );

    $spd = $this->pm->get_data('stock',$swhere);
    
    $this->pm->delete_data('stock',$swhere);
        
    if($spd)
      {
      if($pproduct)
        {
        $tquantity = ($spd[0]['tquantity']+$pproduct[$i]['quantity']);
        $dtqnt = $spd[0]['dtquantity'];
        }
      else
        {
        $tquantity = $spd[0]['tquantity'];
        $dtqnt = $spd[0]['dtquantity'];
        }
      }
    else
      {
      $tquantity = 0;
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $pproduct[$i]['pid'],
      'tquantity'  => $tquantity,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock); 
    }
  
  $gvoucher = $this->pm->get_data('vaucher',$vwhere);
  $this->pm->delete_data('vaucher',$vwhere);
  
  $glnth = count($gvoucher);

  for($v = 0; $v < $glnth; $v++)
    {
    $gswhere = array(
      'vuid' => $gvoucher[$v]['vuid']
            );

    $this->pm->delete_data('voucher_particular',$gswhere);
    }
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Products Returns delete Successfully !</h4>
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
  redirect('Return');
}

public function purchase_return_list()
  {
  $data['title'] = 'Purchase Return';
  
  $other = array(
    'order_by' => 'prid'
        );
  if($_SESSION['new_preturn'] == 1)
    {
    $data['return'] = $this->pm->get_data('preturns',false,false,false,$other);
    }
  else
    {
    $where = array(
      'preturns.regby' => $_SESSION['uid']
            );
    $data['return'] = $this->pm->get_data('preturns',$where,false,false,$other);
    }

  $this->load->view('return/purchase_returns',$data);
}

public function new_purchase_return()
  {
  $data['title'] = 'Purchase Return';
          
  $data['product'] = $this->pm->get_data('products',false);
  $data['subaccount'] = $this->pm->get_payable_account_data();
  $data['subcaccount'] = $this->pm->get_payable_caccount_data();
  $data['mainaccount'] = $this->pm->get_expense_account_data();
  $data['mainsaccount'] = $this->pm->get_expense_saccount_data();
  $data['maincaccount'] = $this->pm->get_expense_caccount_data();
  $data['ptypeaccount'] = $this->pm->get_purchase_type_data();

  $this->load->view('return/new_preturn',$data);
}

public function returns_by_purchase_invoice()
  {
  $data['title'] = 'Purchase Return';
  
  $data['product'] = $this->pm->get_data('products',false);
  $data['subaccount'] = $this->pm->get_payable_account_data();
  $data['subcaccount'] = $this->pm->get_payable_caccount_data();
  $data['mainaccount'] = $this->pm->get_expense_account_data();
  $data['mainsaccount'] = $this->pm->get_expense_saccount_data();
  $data['maincaccount'] = $this->pm->get_expense_caccount_data();
  $data['ptypeaccount'] = $this->pm->get_purchase_type_data();
  
  $id = $this->input->post('prid');

  $where = array(
    'challan' => $id
        );
  $sales = $this->pm->get_data('purchase',$where);
    
  if($sales)
    {
    $data['returns'] = $sales[0];
    
    $pwhere = array(
      'puid' => $sales[0]['puid']
            );
    $field = array(
      'purchase_product' => 'purchase_product.*',
      'products' => 'products.pName,products.pCode'
            );
    $join = array(
      'products' => 'products.pid = purchase_product.pid'
            );
    $other = array(
      'join'=>'left'
            );
    $data['rproduct'] = $this->pm->get_data('purchase_product',$pwhere,$field,$join,$other);

    $this->load->view('return/edit_preturn',$data);
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> This Invoice ID Can not exit !</h4>
        </div>'
            ];
    $this->session->set_userdata($sdata);
    redirect('newpReturn');
    }
}

public function save_preturns()
  {
  $info = $this->input->post();

  $query = $this->db->select('prid')
                ->from('preturns')
                ->limit(1)
                ->order_by('prid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->prid+1;
    }
  else
    {
    $sn = 1;
    }

  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d", $sn);

  $cusid = 'PR-'.$cn.$pc;

  $data = array(
    'compid'  => $_SESSION['compid'],
    'prDate'  => date('Y-m-d',strtotime($info['date'])),
    'prCode'  => $cusid,
    'supid'   => substr($info['supplier'],1),
    'supType' => substr($info['supplier'],0,1),
    'sLegder' => substr($info['sledger'],1),
    'slType'  => substr($info['sledger'],0,1),
    'puType'  => $info['puType'],
    'challan' => $info['invoice'],
    'tAmount' => $info['tAmount'],
    'pAmount' => $info['tAmount'],
    'note'    => $info['note'],          
    'regby'   => $_SESSION['uid']
            );
    //var_dump($sale); exit();
    
  $result = $this->pm->insert_data('preturns',$data);
     
  $length = count($info['product']);

  for($i = 0;$i < $length;$i++)
    {
    $rpdata = array(
      'prid'     => $result,
      'pid'      => $info['product'][$i],
      'quantity' => $info['quantity'][$i],
      'pPrice'   => $info['sprice'][$i],
      'tPrice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
              );

    $result2 = $this->pm->insert_data('preturns_product',$rpdata);

    $swhere = array(
      'pid' => $info['product'][$i]
              );

    $stpd = $this->pm->get_data('stock',$swhere);
    $this->pm->delete_data('stock',$swhere);

    if($stpd)
      {
      $tquantity = $stpd[0]['tquantity']-$info['quantity'][$i];
      $dtqnt = $stpd[0]['dtquantity'];
      }
    else
      {
      $tquantity = '-'.$info['pices'][$i];
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $info['product'][$i],
      'tquantity'  => $tquantity,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
            //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock); 
    }
    
  $vcdata = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $cusid,
    'vuType'   => 4,
    'tdAmount' => $info['tAmount'],
    'tcAmount' => 0,
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  $cvoucher = $this->pm->insert_data('vaucher',$vcdata);
    //var_dump($vid); exit();
  $cvpdata = array(
    'vuid'    => $cvoucher,
    'vptype'  => 1,
    'catype'  => substr($info['supplier'],0,1),
    'caid'    => substr($info['supplier'],1),
    'dAmount' => $info['tAmount'],
    'cAmount' => 0,
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  $this->pm->insert_data('voucher_particular',$cvpdata);
 
  $vddata = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $cusid,
    'vuType'   => 4,
    'tdAmount' => 0,
    'tcAmount' => $info['tAmount'],
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  $dvoucher = $this->pm->insert_data('vaucher',$vddata);
    //var_dump($vid); exit();
  $dvpdata = array(
    'vuid'    => $dvoucher,
    'vptype'  => 2,
    'catype'  => substr($info['sledger'],0,1),
    'caid'    => substr($info['sledger'],1),
    'dAmount' => 0,
    'cAmount' => $info['tAmount'],
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  $this->pm->insert_data('voucher_particular',$dvpdata);
  
    //finished goods add
  $ftdata = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $cusid,
    'vuType'   => 4,
    'tdAmount' => 0,
    'tcAmount' => $info['tAmount'],
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  $fvoucher = $this->pm->insert_data('vaucher',$ftdata);
    //var_dump($vid); exit();
  $tfpdata = array(
    'vuid'    => $fvoucher,
    'vptype'  => 1,
    'catype'  => 'L',
    'caid'    => substr($info['puType'],1),
    'dAmount' => 0,
    'cAmount' => $info['tAmount'],
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  $this->pm->insert_data('voucher_particular',$tfpdata);
  
    //finished goods add

  if($result && $result2)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Purchase Returns add Successfully !</h4>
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
  redirect('pReturn');
}

public function view_purchase_return($id)
  {
  $data['title'] = 'Purchase Return';

  $other = array(
    'join' => 'left'
        );
  $where = array(
    'prid' => $id
        );
  $field = array(
    'preturns' => 'preturns.*',
    'company' => 'company.compName,company.compMobile',
    'users' => 'users.name'
          );
  $join = array(
    'company' => 'company.compid = preturns.compid',
    'users' => 'users.uid = preturns.regby'
          );
  $returns = $this->pm->get_data('preturns',$where,$field,$join,$other);
  $data['returns'] = $returns[0];

  $rfield = array(
    'preturns_product' => 'preturns_product.*',
    'products' => 'products.pName,products.pCode'
          );
  $rjoin = array(
    'products' => 'products.pid = preturns_product.pid',
          );

  $data['rproduct']=$this->pm->get_data('preturns_product',$where,$rfield,$rjoin,$other);
  $data['company'] = $this->pm->company_details();

  $this->load->view('return/view_preturns',$data);
}

public function delete_preturns($id,$id2)
  {
  $where = array(
    'prid' => $id
        );

  $vwhere = array(
    'vuCode' => $id2
        );
  $result = $this->pm->delete_data('preturns',$where);
  $pproduct = $this->pm->get_data('preturns_product',$where);
  $result2 = $this->pm->delete_data('preturns_product',$where);
  
  $length = count($pproduct);

  for($i = 0; $i < $length; $i++)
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
        $tquantity = ($spd[0]['tquantity']-$pproduct[$i]['quantity']);
        $dtqnt = $spd[0]['dtquantity'];
        }
      else
        {
        $tquantity = $spd[0]['tquantity'];
        $dtqnt = $spd[0]['dtquantity'];
        }
      }
    else
      {
      $tquantity = 0;
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $pproduct[$i]['pid'],
      'tquantity'  => $tquantity,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock); 
    }
    
  $gvoucher = $this->pm->get_data('vaucher',$vwhere);
  $this->pm->delete_data('vaucher',$vwhere);
  
  $glnth = count($gvoucher);

  for($v = 0; $v < $glnth; $v++)
    {
    $gswhere = array(
      'vuid' => $gvoucher[$v]['vuid']
            );

    $this->pm->delete_data('voucher_particular',$gswhere);
    }

  if($result && $result2)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Purchase Returns delete Successfully !</h4>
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
  redirect('pReturn');
}





}