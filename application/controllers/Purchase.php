<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Purchase extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}

public function index()
  {
  $data['title'] = 'Purchase';
  $where = array(
    'compid' => $_SESSION['compid']
        );
  $other = array(
    'order_by' => 'puid'
        );  
  if($_SESSION['all_purchase'] == 1)
    {
    $data['purchase'] = $this->pm->get_data('purchase',false,false,false,$other);
    }
  else
    {
    $where = array(
      'purchase.regby' => $_SESSION['uid']
            );
    $data['purchase'] = $this->pm->get_data('purchase',$where,false,false,$other);
    }

  $this->load->view('purchase/purchase_list',$data);
}

public function new_purchase() 
  {
  $data['title'] = 'Purchase';

  $where = array(
    'status' => 'Active'
        );

  $data['product'] = $this->pm->get_data('products',$where);
  $data['categories'] = $this->pm->get_data('categories',$where);
  $data['company'] = $this->pm->get_data('company',$where);
  $data['subaccount'] = $this->pm->get_payable_account_data();
  $data['subcaccount'] = $this->pm->get_payable_caccount_data();
  $data['mainaccount'] = $this->pm->get_expense_account_data();
  $data['mainsaccount'] = $this->pm->get_expense_saccount_data();
  $data['maincaccount'] = $this->pm->get_expense_caccount_data();
  $data['ptypeaccount'] = $this->pm->get_purchase_type_data();
  $data['pmethod'] = $this->pm->get_paymode_data();

  $this->load->view('purchase/newPurchase',$data);
}

public function get_Product()
  {
  $cid = $this->input->post('cid');
  $id = $this->input->post('id');
  $str = "";
  $where = array(
    'pid' => $id
        );

  $productlist = $this->pm->get_data('products',$where);
  foreach ($productlist as $value)
    {
    $id = $value['pid'];
    if($value['ptid'] == 1)
      {
      $type = 'Raw Product';
      } 
    else if($value['ptid'] == 2)
      {
      $type = 'Finish Product';
      } 
    else
      {
      $type = 'TLM Product';
      }
    $str .= "<tr>
    <td>".$value['pName'].' ( '.$value['pCode'].' )'."<input type='hidden' name='product[]' value='".$id."' required ></td>
    <td>".$type."</td>
    <td><input type='text' class='form-control' name='quantity[]' id='quantity_".$cid."' onkeyup='getTotal(".$cid.")' value='1' required ></td>
    <td><input type='text' class='form-control' name='pprice[]' id='pprice_".$cid."' onkeyup='getTotal(".$cid.")' value='".$value['pprice']."' required ></td>
    <td><input type='text' class='form-control tPrice' name='tprice[]' id='tprice_".$cid."' value='".$value['pprice']."' required readonly ></td>
    <td><span class='item_remove btn btn-danger' onclick='deleteProduct(this)' ><i class='fa fa-trash'></i></span></td></tr>";
    }
  echo json_encode($str);
}

public function save_purchase()
  {
  $info = $this->input->post();

  $query = $this->db->select('puid')
                ->from('purchase')
                ->limit(1)
                ->order_by('puid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->puid+1;
    }
  else
    {
    $sn = 1;
    }
  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d",$sn);

  $cusid = 'PO-'.$cn.$pc;
    //var_dump($cusid); exit();
  $purchase = array(
    'compid'   => $info['company'],
    'challan'  => $cusid,
    'puDate'   => date('Y-m-d', strtotime($info['date'])),
    'supid'    => substr($info['supplier'],1),
    'supType'  => substr($info['supplier'],0,1),
    'sLegder'  => substr($info['sledger'],1),
    'slType'   => substr($info['sledger'],0,1),
    'puType'   => $info['puType'],
    'gAmount'  => $info['gAmount'],
    'tax'      => $info['tax'],
    //'accountType' => $info['pmethod'],
    'txAmount' => $info['txAmount'],
    'tAmount'  => $info['tAmount'],
    'note'     => $info['note'],
    'regby'    => $_SESSION['uid']
            );
       // var_dump($purchase); exit();
  $result = $this->pm->insert_data('purchase',$purchase);

  $length = count($info['product']);
        
  for($i = 0; $i < $length; $i++)
    {
    $pproduct = array(
      'puid'     => $result,
      'pid'      => $info['product'][$i],
      'quantity' => $info['quantity'][$i],
      'pprice'   => $info['pprice'][$i],                    
      'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
            );
        //var_dump($purchase_product);            
    $result2 = $this->pm->insert_data('purchase_product',$pproduct); 

    // $swhere = array(
    //   'pid' => $info['product'][$i]
    //             );

    // $stpd = $this->pm->get_data('stock',$swhere);
    // $this->pm->delete_data('stock',$swhere);

    // if($stpd)
    //   {
    //   $tqnt = $info['quantity'][$i]+$stpd[0]['tquantity'];
    //   $dtqnt = $stpd[0]['dtquantity'];
    //   }
    // else
    //   {
    //   $tqnt = $info['quantity'][$i];
    //   $dtqnt = 0;
    //   }

    // $stock = array(
    //   'compid'     => $_SESSION['compid'],
    //   'pid'        => $info['product'][$i],
    //   'tquantity'  => $tqnt,
    //   'dtquantity' => $dtqnt,
    //   'regby'      => $_SESSION['uid']
    //           );
    //         //var_dump($stock_info);    
    // $this->pm->insert_data('stock',$stock);                 
    }
  
//   $vcdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $cusid,
//     'vuType'   => 2,
//     'tdAmount' => 0,
//     'tcAmount' => $info['gAmount'],
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $cvoucher = $this->pm->insert_data('vaucher',$vcdata);
//     //var_dump($vid); exit();
//   $cvpdata = array(
//     'vuid'    => $cvoucher,
//     'vptype'  => 2,
//     'catype'  => substr($info['supplier'],0,1),
//     'caid'    => substr($info['supplier'],1),
//     'dAmount' => 0,
//     'cAmount' => $info['gAmount'],
//     'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$cvpdata);
 
//   $vddata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $cusid,
//     'vuType'   => 2,
//     'tdAmount' => $info['gAmount'],
//     'tcAmount' => 0,
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $dvoucher = $this->pm->insert_data('vaucher',$vddata);
//     //var_dump($vid); exit();
//   $dvpdata = array(
//       'vuid'    => $dvoucher,
//       'vptype'  => 1,
//       'catype'  => substr($info['sledger'],0,1),
//       'caid'    => substr($info['sledger'],1),
//       'dAmount' => $info['gAmount'],
//       'cAmount' => 0,
//       'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$dvpdata); 
  
//   //finished goods add
//   $ftdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $cusid,
//     'vuType'   => 2,
//     'tdAmount' => $info['gAmount'],
//     'tcAmount' => 0,
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $fvoucher = $this->pm->insert_data('vaucher',$ftdata);
  
//   $tfpdata = array(
//     'vuid'    => $fvoucher,
//     'vptype'  => 1,
//     'catype'  => 'L',
//     'caid'    => substr($info['puType'],1),
//     'dAmount' => $info['gAmount'],
//     'cAmount' => 0,
//     'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$tfpdata);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Purchase added Successfully !</h4>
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
  redirect('Purchase');
}

public function view_purchase($id)
  {
  $data['title'] = 'Purchase';
  
  $other = array(
    'join' => 'left'
        );
  $where = array(
    'puid' => $id
        );
  $pfield = array(
    'purchase_product' => 'purchase_product.*',
    'products' => 'products.pName,products.pCode'
          );
  $pjoin = array(
    'products' => 'products.pid = purchase_product.pid'
          );
    
  $data['pproduct'] = $this->pm->get_data('purchase_product',$where,$pfield,$pjoin,$other);
  $field = array(
    'purchase' => 'purchase.*',
    'company' => 'company.compName,company.compMobile',
    'users' => 'users.name'
          );
  $join = array(
    'company' => 'company.compid = purchase.compid',
    'users' => 'users.uid = purchase.regby'
          );
  $purchase = $this->pm->get_data('purchase',$where,$field,$join,$other);
  $data['purchase'] = $purchase[0];

  $data['company'] = $this->pm->company_details();
    
  $this->load->view('purchase/viewPurchase',$data);
}

public function edit_purchase($id)
  {
  $data['title'] = 'Purchase';

  $pwhere = array(
    'puid' => $id
        );
  $pfield = array(
    'purchase_product' => 'purchase_product.*',
    'categories' => 'categories.catName,categories.catid',
    'products' => 'products.pName,products.pCode, products.catid, products.ptid, products.scatid'
          );
  $pjoin = array(
    'products' => 'products.pid = purchase_product.pid',
    'categories' => 'categories.catid = products.catid'
          );
  $pother = array(
    'join' => 'left'
        );

  $data['pproduct'] = $this->pm->get_data('purchase_product',$pwhere,$pfield,$pjoin,$pother);
  $data['pp'] = $data['pproduct'][0];

  $purchase = $this->pm->get_data('purchase',$pwhere);
  $data['purchase'] = $purchase[0];

  $data['product'] = $this->pm->get_data('products',false);
  $data['categories'] = $this->pm->get_data('categories',array('status' => 'Active'));
  $data['scategory'] = $this->pm->get_data('sub_category',array('status' => 'Active'));
  $data['company'] = $this->pm->get_data('company',false);
  $data['subaccount'] = $this->pm->get_payable_account_data();
  $data['subcaccount'] = $this->pm->get_payable_caccount_data();
  $data['mainaccount'] = $this->pm->get_expense_account_data();
  $data['mainsaccount'] = $this->pm->get_expense_saccount_data();
  $data['maincaccount'] = $this->pm->get_expense_caccount_data();
  $data['ptypeaccount'] = $this->pm->get_purchase_type_data();
    
  $this->load->view('purchase/editPurchase',$data);
}

public function update_purchase()
  {
  $info = $this->input->post();

  $purchase = array(
    'compid'   => $info['company'],
    'puDate'   => date('Y-m-d', strtotime($info['date'])),
    'supid'    => substr($info['supplier'],1),
    'supType'  => substr($info['supplier'],0,1),
    'sLegder'  => substr($info['sledger'],1),
    'slType'   => substr($info['sledger'],0,1),
    'puType'   => $info['puType'],
    'gAmount'  => $info['gAmount'],
    'tax'      => $info['tax'],
    'txAmount' => $info['txAmount'],
    'tAmount'  => $info['tAmount'],
    'note'     => $info['note'],
    'upby'     => $_SESSION['uid']
        );

  $where = array(
    'puid' => $info['puid']
        );
  $purchase = $this->pm->get_data('purchase',$where);
  $result = $this->pm->update_data('purchase',$purchase,$where);
  $pproduct = $this->pm->get_data('purchase_product',$where);
  $this->pm->delete_data('purchase_product',$where);
  $lnth = count($pproduct);
  
  if($purchase[0]['status'] == 1)
    {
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
        $tqnt = ($spd[0]['tquantity']-$pproduct[$i]['quantity']);
        $dtqnt = $spd[0]['dtquantity'];
        }
      else
        {
        $tqnt = $spd[0]['tquantity'];
        $dtqnt = $spd[0]['dtquantity'];
        }
      }
    else
      {
      $tqnt = 0;
      $dtqnt = 0;
      }

    $stockinfo = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $pproduct[$i]['pid'],
      'tquantity'  => $tqnt,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stockinfo); 
    }
    }

  $length = count($info['product']);
        
  for($i = 0; $i < $length; $i++)
    {
    $pproduct = array(
      'puid'     => $info['puid'],
      'pid'      => $info['product'][$i],
      'quantity' => $info['quantity'][$i],
      'pprice'   => $info['pprice'][$i],                    
      'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
            );
    //var_dump($purchase_product);            
    $result2 = $this->pm->insert_data('purchase_product',$pproduct); 

    // $swhere = array(
    //   'pid' => $info['product'][$i]
    //           );

    // $stpd = $this->pm->get_data('stock',$swhere);
    // $this->pm->delete_data('stock',$swhere);

    // if($stpd)
    //   {
    //   $tquantity = $info['quantity'][$i]+$stpd[0]['tquantity'];
    //   $dtqnt = $stpd[0]['dtquantity'];
    //   }
    // else
    //   {
    //   $tquantity = $info['quantity'][$i];
    //   $dtqnt = 0;
    //   }

    // $stock = array(
    //   'compid'     => $_SESSION['compid'],
    //   'pid'        => $info['product'][$i],
    //   'tquantity'  => $tquantity,
    //   'dtquantity' => $dtqnt,
    //   'regby'      => $_SESSION['uid']
    //           );
    //     //var_dump($stock_info);    
    // $this->pm->insert_data('stock',$stock);                 
    }
  
  $vwhere = array(
    'vuCode' => $info['puCode']
        );
  $gvoucher = $this->pm->get_data('vaucher',$vwhere);
  //$this->pm->delete_data('vaucher',$vwhere);
  
  $glnth = count($gvoucher);

  for($v = 0; $v < $glnth; $v++)
    {
    $gswhere = array(
      'vuid' => $gvoucher[$v]['vuid']
            );

    //$this->pm->delete_data('voucher_particular',$gswhere);
    }
    
  $vcdata = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['puCode'],
    'vuType'   => 2,
    'tdAmount' => 0,
    'tcAmount' => $info['gAmount'],
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  //$cvoucher = $this->pm->insert_data('vaucher',$vcdata);
    //var_dump($vid); exit();
  $cvpdata = array(
    'vuid'    => $cvoucher,
    'vptype'  => 2,
    'catype'  => substr($info['supplier'],0,1),
    'caid'    => substr($info['supplier'],1),
    'dAmount' => 0,
    'cAmount' => $info['gAmount'],
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  //$this->pm->insert_data('voucher_particular',$cvpdata);
 
  $vddata = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['puCode'],
    'vuType'   => 2,
    'tdAmount' => $info['gAmount'],
    'tcAmount' => 0,
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  //$dvoucher = $this->pm->insert_data('vaucher',$vddata);
    //var_dump($vid); exit();
  $dvpdata = array(
    'vuid'    => $dvoucher,
    'vptype'  => 1,
    'catype'  => substr($info['sledger'],0,1),
    'caid'    => substr($info['sledger'],1),
    'dAmount' => $info['gAmount'],
    'cAmount' => 0,
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  //$this->pm->insert_data('voucher_particular',$dvpdata); 
  
//   $vtdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $info['puCode'],
//     'vuType'   => 2,
//     'tdAmount' => 0,
//     'tcAmount' => $info['txAmount'],
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $tvoucher = $this->pm->insert_data('vaucher',$vtdata);
//     //var_dump($vid); exit();
//   $tvpdata = array(
//       'vuid'    => $tvoucher,
//       'vptype'  => 2,
//       'catype'  => 'L',
//       'caid'    => 85,
//       'dAmount' => 0,
//       'cAmount' => $info['txAmount'],
//       'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$tvpdata);
  
    //finished goods add
  $ftdata = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['puCode'],
    'vuType'   => 2,
    'tdAmount' => $info['gAmount'],
    'tcAmount' => 0,
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  //$fvoucher = $this->pm->insert_data('vaucher',$ftdata);
    //var_dump($vid); exit();
  $tfpdata = array(
    'vuid'    => $fvoucher,
    'vptype'  => 1,
    'catype'  => 'L',
    'caid'    => substr($info['puType'],1),
    'dAmount' => $info['gAmount'],
    'cAmount' => 0,
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  //$this->pm->insert_data('voucher_particular',$tfpdata);
  
    //finished goods add

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Purchase updated Successfully !</h4></div>'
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
  redirect('Purchase');
}

public function purchase_approve($id)
  {
  $data['title'] = 'Approve Purchase';

  $pwhere = array(
    'puid' => $id
        );
  $pfield = array(
    'purchase_product' => 'purchase_product.*',
    'categories' => 'categories.catName,categories.catid',
    'products' => 'products.pName,products.pCode, products.catid, products.ptid, products.scatid'
          );
  $pjoin = array(
    'products' => 'products.pid = purchase_product.pid',
    'categories' => 'categories.catid = products.catid'
          );
  $pother = array(
    'join' => 'left'
        );

  $data['pproduct'] = $this->pm->get_data('purchase_product',$pwhere,$pfield,$pjoin,$pother);
  $data['pp'] = $data['pproduct'][0];

  $purchase = $this->pm->get_data('purchase',$pwhere);
  $data['purchase'] = $purchase[0];

  $data['product'] = $this->pm->get_data('products',false);
  $data['categories'] = $this->pm->get_data('categories',array('status' => 'Active'));
  $data['scategory'] = $this->pm->get_data('sub_category',array('status' => 'Active'));
  $data['company'] = $this->pm->get_data('company',false);
  $data['subaccount'] = $this->pm->get_payable_account_data();
  $data['subcaccount'] = $this->pm->get_payable_caccount_data();
  $data['mainaccount'] = $this->pm->get_expense_account_data();
  $data['mainsaccount'] = $this->pm->get_expense_saccount_data();
  $data['maincaccount'] = $this->pm->get_expense_caccount_data();
  $data['ptypeaccount'] = $this->pm->get_purchase_type_data();
  $data['pmethod'] = $this->pm->get_paymode_data();
    
  $this->load->view('purchase/approvePurchase',$data);
}

public function approve_purchase()
  {
  $info = $this->input->post();

  $purchase = array(
    'compid'   => $info['company'],
    'puDate'   => date('Y-m-d', strtotime($info['date'])),
    'supid'    => substr($info['supplier'],1),
    'supType'  => substr($info['supplier'],0,1),
    'sLegder'  => substr($info['sledger'],1),
    'slType'   => substr($info['sledger'],0,1),
    'puType'   => $info['puType'],
    'gAmount'  => $info['gAmount'],
    'tax'      => $info['tax'],
    'txAmount' => $info['txAmount'],
    'tAmount'  => $info['tAmount'],
    'note'     => $info['note'],
    'status'   => 1,
    'upby'     => $_SESSION['uid']
        );

  $where = array(
    'puid' => $info['puid']
        );

  $result = $this->pm->update_data('purchase',$purchase,$where);
  $pproduct = $this->pm->get_data('purchase_product',$where);
  $this->pm->delete_data('purchase_product',$where);
//   $lnth = count($pproduct);

//   for($i = 0; $i < $lnth; $i++)
//     {
//     $swhere = array(
//       'pid' => $pproduct[$i]['pid']
//             );

//     $spd = $this->pm->get_data('stock',$swhere);
//     $this->pm->delete_data('stock',$swhere);
        
//     if($spd)
//       {
//       if($pproduct)
//         {
//         $tqnt = ($spd[0]['tquantity']-$pproduct[$i]['quantity']);
//         $dtqnt = $spd[0]['dtquantity'];
//         }
//       else
//         {
//         $tqnt = $spd[0]['tquantity'];
//         $dtqnt = $spd[0]['dtquantity'];
//         }
//       }
//     else
//       {
//       $tqnt = 0;
//       $dtqnt = 0;
//       }

//     $stockinfo = array(
//       'compid'     => $_SESSION['compid'],
//       'pid'        => $pproduct[$i]['pid'],
//       'tquantity'  => $tqnt,
//       'dtquantity' => $dtqnt,
//       'regby'      => $_SESSION['uid']
//               );
//         //var_dump($stock_info);    
//     $this->pm->insert_data('stock',$stockinfo); 
//     }

  $length = count($info['product']);
        
  for($i = 0; $i < $length; $i++)
    {
    $pproduct = array(
      'puid'     => $info['puid'],
      'pid'      => $info['product'][$i],
      'quantity' => $info['quantity'][$i],
      'pprice'   => $info['pprice'][$i],                    
      'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
            );
    //var_dump($purchase_product);            
    $result2 = $this->pm->insert_data('purchase_product',$pproduct); 

    $swhere = array(
      'compid' => $info['company'],
      'pid'    => $info['product'][$i]
              );

    $stpd = $this->pm->get_data('stock',$swhere);
    $this->pm->delete_data('stock',$swhere);

    if($stpd)
      {
      $tquantity = $info['quantity'][$i]+$stpd[0]['tquantity'];
      $dtqnt = $stpd[0]['dtquantity'];
      }
    else
      {
      $tquantity = $info['quantity'][$i];
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => $info['company'],
      'pid'        => $info['product'][$i],
      'tquantity'  => $tquantity,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock);                 
    }
  
  $vwhere = array(
    'vuCode' => $info['puCode']
        );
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
    
  $vcdata = array(
    'compid'   => $info['company'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['puCode'],
    'vuType'   => 2,
    'tdAmount' => 0,
    'tcAmount' => $info['gAmount'],
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  $cvoucher = $this->pm->insert_data('vaucher',$vcdata);
    //var_dump($vid); exit();
  $cvpdata = array(
    'vuid'    => $cvoucher,
    'vptype'  => 2,
    'catype'  => substr($info['supplier'],0,1),
    'caid'    => substr($info['supplier'],1),
    'dAmount' => 0,
    'cAmount' => $info['gAmount'],
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  $this->pm->insert_data('voucher_particular',$cvpdata);
 
  $vddata = array(
    'compid'   => $info['company'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['puCode'],
    'vuType'   => 2,
    'tdAmount' => $info['gAmount'],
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
      'dAmount' => $info['gAmount'],
      'cAmount' => 0,
      'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  $this->pm->insert_data('voucher_particular',$dvpdata); 
  
//   $vtdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $info['puCode'],
//     'vuType'   => 2,
//     'tdAmount' => 0,
//     'tcAmount' => $info['txAmount'],
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $tvoucher = $this->pm->insert_data('vaucher',$vtdata);
//     //var_dump($vid); exit();
//   $tvpdata = array(
//       'vuid'    => $tvoucher,
//       'vptype'  => 2,
//       'catype'  => 'L',
//       'caid'    => 85,
//       'dAmount' => 0,
//       'cAmount' => $info['txAmount'],
//       'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$tvpdata);
  
//     //finished goods add
//   $ftdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $info['puCode'],
//     'vuType'   => 2,
//     'tdAmount' => $info['gAmount'],
//     'tcAmount' => 0,
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $fvoucher = $this->pm->insert_data('vaucher',$ftdata);
//     //var_dump($vid); exit();
//   $tfpdata = array(
//       'vuid'    => $fvoucher,
//       'vptype'  => 1,
//       'catype'  => 'L',
//       'caid'    => substr($info['puType'],1),
//       'dAmount' => $info['gAmount'],
//       'cAmount' => 0,
//       'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$tfpdata);
  
//     //finished goods add

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Purchase Approved !</h4></div>'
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
  redirect('Purchase');
}

public function delete_purchases($id,$id2)
  {
  $where = array(
    'puid' => $id
        );

  $vwhere = array(
    'vuCode' => $id2
        );
  $purchase = $this->pm->get_data('purchase',$where);
  $result = $this->pm->delete_data('purchase',$where);
  $pproduct = $this->pm->get_data('purchase_product',$where);
  $result2 = $this->pm->delete_data('purchase_product',$where);
    
  $length = count($pproduct);
  if($purchase[0]['status'] == 1)
    {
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
        <h4><i class="icon fa fa-check"></i> Purchase delete Successfully !</h4>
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
  redirect('Purchase');
}







public function purchases_quotation($id)
  {
  $data['title'] = 'Purchases Quotation';

  $data['product'] = $this->pm->get_data('products',false);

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
  $data['pproduct'] = $this->pm->get_data('pquotation_product',$where,$field,$join);

  $quotation = $this->pm->get_data('pquotation',$where);
  $data['purchase'] = $quotation[0];     
  
  $this->load->view('purchase/purchase_quotation',$data);
}

public function save_purchase_quotation()
  {
  $info = $this->input->post();

  $query = $this->db->select('puid')
                ->from('purchase')
                ->limit(1)
                ->order_by('puid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->puid+1;
    }
  else
    {
    $sn = 1;
    }
  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d",$sn);

  $cusid = 'PO-'.$cn.$pc;
    //var_dump($cusid); exit();
  $purchase = array(
    'compid'      => $_SESSION['compid'],
    'challan'     => $cusid,
    'qutid'       => $info['pqid'],
    'puDate'      => date('Y-m-d', strtotime($info['date'])),
    'supid'       => $info['supplier'],
    'tAmount'     => $info['tAmount'],
    'pAmount'     => $info['pAmount'],
    'dAmount'     => $info['dAmount'],
    'accountType' => $info['accountType'],
    'accountNo'   => $info['accountNo'],
    'note'        => $info['note'],
    'regby'       => $_SESSION['uid']
            );
       // var_dump($purchase); exit();
  $result = $this->pm->insert_data('purchase',$purchase);

  $length = count($info['product']);
        
  for($i = 0; $i < $length; $i++)
    {
    $pproduct = array(
      'puid'     => $result,
      'pid'      => $info['product'][$i],
      'quantity' => $info['quantity'][$i],
      'pprice'   => $info['pprice'][$i],                    
      'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
            );
        //var_dump($purchase_product);            
    $result2 = $this->pm->insert_data('purchase_product',$pproduct); 

    $swhere = array(
      'pid' => $info['product'][$i]
              );

    $stpd = $this->pm->get_data('stock',$swhere);
    $this->pm->delete_data('stock',$swhere);

    if($stpd)
      {
      $tquantity = $info['quantity'][$i]+$stpd[0]['tquantity'];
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

  $voucher = array(
    'compid'      => $_SESSION['compid'],
    'vuCode'      => $result,
    'vuDate'      => date('Y-m-d', strtotime($info['date'])),
    'supid'       => $info['supplier'],
    'vuType'      => 2,
    'tAmount'     => $info['pAmount'],
    'accountType' => $info['accountType'],
    'accountNo'   => $info['accountNo'],
    'notes'       => $info['note'],
    'vstatus'     => 0,
    'regby'       => $_SESSION['uid']
            );
       // var_dump($purchase); exit();
  $this->pm->insert_data('vaucher',$voucher);
        
  if($result && $result2)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Purchase add Successfully !</h4>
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
  redirect('Purchase');
}





public function purchases_reports()
  {
  $data = ['title' => 'Purchase Reports'];
  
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
            //var_dump($employee); exit();
      $data['purchase'] = $this->pm->get_dpurchses_data($sdate,$edate);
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
      else if ($month == 06)
        {
        $name = 'June';
        }
      else if ($month == 07)
        {
        $name = 'July';
        }
      else if ($month == 8)
        {
        $name = 'August';
        }
      else if ($month == 9)
        {
        $name = 'September';
        }
      else if ($month == 10)
        {
        $name = 'October';
        }
      else if ($month == 11)
        {
        $name = 'November';
        }
      else
        {
        $name = 'December';
        }
      $data['name'] = $name;
      $data['report'] = $report;

      $data['purchase'] = $this->pm->get_mpurchses_data($month,$year);
      }
    else if ($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;

      $data['purchase'] = $this->pm->get_ypurchses_data($year);
      }
    }
  else
    {
    $data['purchase'] = $this->pm->get_purchses_data();
    }

  $this->load->view('purchase/purchase_reports',$data);
}

public function save_child_account()
  {
  $info = $this->input->post();

  $led = $this->db->select('*')
                  ->from('sub_atype')
                  ->limit(1) 
                  ->where('satid',9)
                  ->get()
                  ->row();
  $par = $this->db->select('chCode')
                  ->from('child_atype')
                  ->limit(1) 
                  ->where('satid',9)
                  ->order_by('chCode','DESC')
                  ->get()
                  ->row();
  if($led && !$par)
    {
    $sn = $led->caCode+1;
    }
  else
    {
    $sn = $par->chCode+1;
    }

    // $cn = strtoupper(substr($_SESSION['compname'],0,3));
    // $pc = sprintf("%'05d",$sn);

    // $cusid = 'P'.$cn.$pc;
              
  $data = array(
    'catid'     => $led->catid,
    'matid'     => $led->matid,
    'satid'     => 9,
    'cadetails' => $info['cadetails'],
    'chCode'    => $sn,
    'chMobile'  => $info['chMobile'],
    'chEmail'   => $info['chEmail'],
    'chAddress' => $info['chAddress'],
    'chType'    => $info['chType'],
    'chBalance' => $info['chBalance'],
    'status'    => $info['status'],
    'regby'     => $_SESSION['uid']
        );
        //var_dump($data); exit();
  $result = $this->pm->insert_data('child_atype',$data);
  
  if($result)
    {
    $sdata = [
      'exception' => '<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Supplier added Successfully !</h4></div>',
            ];
    }
  else
    {
    $sdata = [
      'exception' => '<div class="alert alert-danger alert-dismissible">
      <h4><i class="icon fa fa-ban"></i> Failed !</h4></div>',
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('newPurchase');
}



}