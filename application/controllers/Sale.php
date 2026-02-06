<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Sale extends CI_Controller {

public function __construct(){
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
  $this->load->library('PHPExcel');
  $this->load->library('excel');
}

public function index()
  {
  $data['title'] = 'Sale';
  
  $other = array(
    'order_by' => 'said',
    'join' => 'left',
        );
  $field = array(
    'sales' => 'sales.*',
    'users' => 'users.name'
            );
  $join = array(
    'users' => 'users.uid = sales.regby'
            );
            
    //   $data['sales'] = $this->pm->get_data('sales',$where,false,false,$other);
  if($_SESSION['all_sale'] == 1)
    {
    $data['sales'] = $this->pm->get_data('sales',false,$field,$join,$other);
    }
  else
    {
    $where = array(
      'sales.regby' => $_SESSION['uid']
            );
    $data['sales'] = $this->pm->get_data('sales',$where,$field,$join,$other);
    }

  $this->load->view('sale/sales_list',$data);
}

public function new_sale()
  {
  $data['title'] = 'Sale';
  $where = array(
    'ptid'   => 2,
    'status' => 'Active'
        );
  $data['employee'] = $this->pm->get_data('employees',false);
  $data['subaccount'] = $this->pm->get_data('sub_atype',array('matid' => 4));
  $data['categories'] = $this->pm->get_data('categories',array('status' => 'Active'));
  $data['product'] = $this->pm->get_data('products',$where);
    //   $data['subaccount'] = $this->pm->get_receiveable_account_data();
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['mainaccount'] = $this->pm->get_income_account_data();
  $data['mainsaccount'] = $this->pm->get_income_saccount_data();
  $data['maincaccount'] = $this->pm->get_income_caccount_data();
  $data['ptypeaccount'] = $this->pm->get_purchase_type_data();

  $this->load->view('sale/NewSale',$data);
}

public function get_child_account_data()
  {
  $grup = $this->pm->get_child_account_data($_POST['id']);
  $someJSON = json_encode($grup);
  echo $someJSON;
}

public function get_sale_product()
  {
  $where = array(
    'catid' => $_POST['cid'],
    'scatid' => $_POST['id'],
            );
  $grup = $this->pm->get_data('products',$where);
  $someJSON = json_encode($grup);
  echo $someJSON;
}

public function get_product_details()
  {
  $id = $this->input->post('id');
  $sid = $this->input->post('sid');
  $stid = $this->input->post('stid');
  //$id = 1;
  //$stid = 2;
  if($id == 'all'){
      $where = array(
        'scatid' => $sid
          );
  }else{
      $where = array(
        'pid' => $id
          );
  }
  
  $other = array(
    'join' => 'left',
        );
  $field = array(
    'products' => 'products.*',
    'sma_units' => 'sma_units.untName'
            );
  $join = array(
    'sma_units' => 'sma_units.untid = products.untid'
            );
            
  $products = $this->pm->get_data('products',$where,$field,$join,$other);
  
  $str = '';
  foreach($products as $value)
    {
    $pid = $value['pid'];
    $sqt = $this->db->select('SUM(tquantity) as tqt')
                ->from('stock')
                ->where('pid',$pid)
                ->get()
                ->row();
    if($sqt)
      {
      $tpq = $sqt->tqt;
      }
    else
      {
      $tpq = 0;
      }
    if($stid == 1)
      {
      $sprice = $value['rprice'];
      }
    else
      {
      $sprice = $value['sprice'];
      }
    $str.="<tr>
      <td>".$value['pName'].' ( '.$value['pCode'].' )'."<input type='hidden' name='product[]' value='".$value['pid']."' required ></td>
      <td><input type='text' class='form-control' name='pdiscount[]' id='pdiscount_".$value['pid']."' onkeyup='totalPrice(".$value['pid'].")' value='0' required ></td>
      <td><input type='text' class='form-control' name='sUnit[]' value='".$value['untName']."' ></td>
      <td><input type='text' class='form-control' name='quantity[]' id='quantity_".$value['pid']."' onkeyup='totalPrice(".$value['pid'].")' value='1' max='$tpq' min='1' required ></td>
      <td><input type='text' class='form-control' name='sprice[]' id='sprice_".$value['pid']."' onkeyup='totalPrice(".$value['pid'].")' value='".$sprice."' required ></td>
      <td><input type='text' class='form-control tPrice' name='tprice[]' id='tprice_".$value['pid']."' value='".$sprice."' required readonly ></td>
      <td><span class='item_remove btn btn-danger' onclick='deleteProduct(this)' ><i class='fa fa-trash'></i></span></td>
      </tr>";
    }
  echo json_encode($str);
}

public function saved_sale()
  {
  $info = $this->input->post();

  $query = $this->db->select('said')
                ->from('sales')
                ->limit(1)
                ->order_by('said','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->said+1;
    }
  else
    {
    $sn = 1;
    }
  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d", $sn);

  $cusid = 'INV-'.$cn.$pc;

  $sale = array(
    'compid'      => $_SESSION['compid'],
    'invoice'     => $cusid,
    'saDate'      => date('Y-m-d', strtotime($info['date'])),
    'custid'      => substr($info['customer'],1),
    'custType'    => substr($info['customer'],0,1),
    'sLegder'     => substr($info['sledger'],1),
    'slType'      => substr($info['sledger'],0,1),
    'sType'       => substr($info['sType'],1),
    'eid'         => $info['empid'],
    'tAmount'     => $info['tAmount'],
    'pAmount'     => 0,
    // 'discount'    => $info['discount'],             
    // 'disAmount'   => $info['disAmount'],
    'sdiscount'   => $info['sdiscount'],             
    'sdisAmount'  => $info['sdisAmount'],
    'delivery'         => $info['delivery'], 
    'vat'         => $info['vat'], 
    'vAmount'     => $info['vAmount'],             
    'aAmount'     => $info['ait'],
    'dAmount'     => $info['tAmount'],
    'note'        => $info['note'],
    'scType'      => $info['scType'],
    'sMethod'     => $info['sMethod'],
    'postCode'    => $info['postCode'],
    'courier'     => $info['courier'],
    'regby'       => $_SESSION['uid']
            );
        //var_dump($sale); exit();
  $result = $this->pm->insert_data('sales',$sale);
       
  $length = count($info['product']);
  $ltamount = 0;
  for($i = 0; $i < $length; $i++)
    {
    //$pprice = $this->db->select("SUM(tprice) as tpp,SUM(quantity) as tqp")->from('purchase_product')->where('pid',$info['product'][$i])->get()->row();
    // var_dump($pprice->tqp);exit();
    //$ltamount += (($pprice->tpp/$pprice->tqp)*$info['quantity'][$i]);
    
    $spdata = array(
      'said'     => $result,
      'pid'      => $info['product'][$i],                       
      'quantity' => $info['quantity'][$i],
      'sUnit' => $info['sUnit'][$i],
      'pdiscount' => $info['pdiscount'][$i],
      'sprice'   => $info['sprice'][$i],
      'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
              );

    $this->pm->insert_data('sale_product',$spdata);

    // $swhere = array(
    //   'pid' => $info['product'][$i]
    //           );

    // $stpd = $this->pm->get_data('stock',$swhere);
    // $this->pm->delete_data('stock',$swhere);

    // if($stpd)
    //   {
    //   $tquantity = $stpd[0]['tquantity']-$info['quantity'][$i];
    //   $dtqnt = $stpd[0]['dtquantity'];
    //   }
    // else
    //   {
    //   $tquantity = '-'.$info['quantity'][$i];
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
    
//   $vcdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $cusid,
//     'vuType'   => 1,
//     'tdAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
//     'tcAmount' => 0,
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $cvoucher = $this->pm->insert_data('vaucher',$vcdata);
//     //var_dump($vid); exit();
//   $cvpdata = array(
//     'vuid'    => $cvoucher,
//     'vptype'  => 1,
//     'catype'  => substr($info['customer'],0,1),
//     'caid'    => substr($info['customer'],1),
//     'dAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
//     'cAmount' => 0,
//     'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$cvpdata);
 
//   $vddata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $cusid,
//     'vuType'   => 2,
//     'tdAmount' => 0,
//     'tcAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $dvoucher = $this->pm->insert_data('vaucher',$vddata);
//     //var_dump($vid); exit();
//   $dvpdata = array(
//     'vuid'    => $dvoucher,
//     'vptype'  => 2,
//     'catype'  => substr($info['sledger'],0,1),
//     'caid'    => substr($info['sledger'],1),
//     'dAmount' => 0,
//     'cAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
//     'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$dvpdata);
  

//     //finished goods add
//   $ftdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $cusid,
//     'vuType'   => 2,
//     'tdAmount' => 0,
//     'tcAmount' => $ltamount,
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $fvoucher = $this->pm->insert_data('vaucher',$ftdata);
//     //var_dump($vid); exit();
//   $tfpdata = array(
//     'vuid'    => $fvoucher,
//     'vptype'  => 2,
//     'catype'  => 'L',
//     'caid'    => substr($info['sType'],1),
//     'dAmount' => 0,
//     'cAmount' => $ltamount,
//     'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$tfpdata);
//     //finished goods add

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Product Sold Successfully !</h4>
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
  redirect('Sale');
  //   redirect('viewSale/'.$result);
}

public function view_invoice($id)
  {
  $data['title'] = 'Sale Invoice';

  $where = array(
    'said' => $id
        );
  $other = array(
    'join' => 'left'
        );
  $field = array(
    'sales' => 'sales.*',
    'users' => 'users.name'
          );
  $join = array(
    'users' => 'users.uid = sales.regby'
          );
  $prints = $this->pm->get_data('sales',$where,$field,$join,$other);
  $data['prints'] = $prints[0];

  $pfield = array(
    'sale_product' => 'sale_product.*',
    'products' => 'products.pName,products.pCode,products.warranty,products.warranty_period',
    'sma_units' => 'sma_units.untName',
    'brands' => 'brands.brand_name'
            );
  $pjoin = array(
    'products' => 'products.pid = sale_product.pid',
    'sma_units' => 'sma_units.untid = products.untid',
    'brands' => 'brands.brand_id = products.brand_id'
            );

  $data['salesp'] = $this->pm->get_data('sale_product',$where,$pfield,$pjoin,$other);

  $data['company'] = $this->pm->company_details();
    
  $this->load->view('sale/print_page',$data);
}

public function edit_sale($id)
  {
  $data['title'] = 'Sale';

  $where = array(
    'said' => $id
        );
  $prints = $this->pm->get_data('sales',$where);
  $data['sale'] = $prints[0];

  $other = array(
    'join' => 'left'
        );
  $pfield = array(
    'sale_product' => 'sale_product.*',
    'categories' => 'categories.catName,categories.catid',
    'products' => 'products.pName,products.pCode,products.catid,products.scatid'
        );
  $pjoin = array(
    'products' => 'products.pid = sale_product.pid',
    'categories' => 'categories.catid = products.catid'
          );

  $data['salesp'] = $this->pm->get_data('sale_product',$where,$pfield,$pjoin,$other);
  $data['sp'] = $data['salesp'][0];
  
  $swhere = array(
    'ptid'   => 2,
    'status' => 'Active'
        );
  $data['product'] = $this->pm->get_data('products',$swhere);
  $data['categories'] = $this->pm->get_data('categories',array('status' => 'Active'));
  $data['scategory'] = $this->pm->get_data('sub_category',array('status' => 'Active'));
  $data['subaccount'] = $this->pm->get_receiveable_account_data();
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['mainaccount'] = $this->pm->get_income_account_data();
  $data['mainsaccount'] = $this->pm->get_income_saccount_data();
  $data['maincaccount'] = $this->pm->get_income_caccount_data();
  $data['ptypeaccount'] = $this->pm->get_purchase_type_data();
  $data['employee'] = $this->pm->get_data('employees',false);

  $this->load->view('sale/EditSale',$data);
}

public function update_sale()
  {
  $info = $this->input->post();
    
  $sale = array(
    'compid'      => $_SESSION['compid'],
    'saDate'      => date('Y-m-d', strtotime($info['date'])),
    'custid'      => substr($info['customer'],1),
    'custType'    => substr($info['customer'],0,1),
    'sLegder'     => substr($info['sledger'],1),
    'slType'      => substr($info['sledger'],0,1),
    'sType'       => substr($info['sType'],1),
    'eid'         => $info['empid'],
    'tAmount'     => $info['tAmount'],
    'pAmount'     => 0,
    // 'discount'    => $info['discount'],             
    // 'disAmount'   => $info['disAmount'],
    'sdiscount'   => $info['sdiscount'],             
    'sdisAmount'  => $info['sdisAmount'],
    'vat'         => $info['vat'], 
    'delivery'         => $info['delivery'], 
    'vAmount'     => $info['vAmount'],         
    'aAmount'     => $info['ait'],
    'dAmount'     => $info['tAmount'],
    //'accountType' => $info['accountType'],
    //'accountNo'   => $info['accountNo'],
    'note'        => $info['note'],
    'scType'      => $info['scType'],
    'sMethod'     => $info['sMethod'],
    'postCode'    => $info['postCode'],
    'courier'     => $info['courier'],
    'upby'        => $_SESSION['uid']
        );

  $where = array(
    'said' => $info['said']
        );
    //var_dump($sale); exit();
  $result = $this->pm->update_data('sales',$sale,$where);

  $pp = $this->pm->get_data('sale_product',$where);
  $this->pm->delete_data('sale_product',$where);
  
  $lnth = count($pp);

  for($i = 0; $i < $lnth; $i++)
    {
    // $swhere = array(
    //   'pid' => $pp[$i]['pid']
    //         );

    // $spd = $this->pm->get_data('stock',$swhere);
    
    // $this->pm->delete_data('stock',$swhere);
        
    // if($spd)
    //   {
    //   if($pp)
    //     {
    //     $tquantity = ($spd[0]['tquantity']+$pp[$i]['quantity']);
    //     $dtqnt = $spd[0]['dtquantity'];
    //     }
    //   else
    //     {
    //     $tquantity = $spd[0]['tquantity'];
    //     $dtqnt = $spd[0]['dtquantity'];
    //     }
    //   }
    // else
    //   {
    //   $tquantity = 0;
    //   $dtqnt = 0;
    //   }

    // $stockinfo = array(
    //   'compid'      => $_SESSION['compid'],
    //   'pid'         => $pp[$i]['pid'],
    //   'tquantity'   => $tquantity,
    //   'dtquantity'  => $dtqnt,
    //   'regby'       => $_SESSION['uid']
    //           );
    //     //var_dump($stock_info);    
    // $this->pm->insert_data('stock',$stockinfo); 
    }

  $length = count($info['product']);
  $ltamount = 0;
  for($i = 0; $i < $length; $i++)
    {
    //$pprice = $this->db->select("SUM(tprice) as tpp,SUM(quantity) as tqp")->from('purchase_product')->where('pid',$info['product'][$i])->get()->row();
    
    //$ltamount += (($pprice->tpp/$pprice->tqp)*$info['quantity'][$i]);
    
    $spdata = array(
      'said'     => $info['said'],
      'pid'      => $info['product'][$i],                       
      'pdiscount' => $info['pdiscount'][$i],
      'quantity' => $info['quantity'][$i],
      'sUnit' => $info['sUnit'][$i],
      'sprice'   => $info['sprice'][$i],
      'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
            );

    $this->pm->insert_data('sale_product',$spdata);

    // $swhere = array(
    //   'pid' => $info['product'][$i]
    //             );

    // $stpd = $this->pm->get_data('stock',$swhere);
    // $this->pm->delete_data('stock',$swhere);

    // if($stpd)
    //   {
    //   $tquantity = $stpd[0]['tquantity']-$info['quantity'][$i];
    //   $dtqnt = $stpd[0]['dtquantity'];
    //   }
    // else
    //   {
    //   $tquantity = '-'.$info['quantity'][$i];
    //   $dtqnt = 0;
    //   }

    // $stock = array(
    //   'compid'     => $_SESSION['compid'],
    //   'pid'        => $info['product'][$i],
    //   'tquantity'  => $tquantity,
    //   'dtquantity' => $dtqnt,
    //   'regby'      => $_SESSION['uid']
    //           );
    // //var_dump($stock_info);    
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
    'vuType'   => 1,
    'tdAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
    'tcAmount' => 0,
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  //$cvoucher = $this->pm->insert_data('vaucher',$vcdata);
    //var_dump($vid); exit();
  $cvpdata = array(
    'vuid'    => 0,
    'vptype'  => 1,
    'catype'  => substr($info['customer'],0,1),
    'caid'    => substr($info['customer'],1),
    'dAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
    'cAmount' => 0,
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  //$this->pm->insert_data('voucher_particular',$cvpdata);
 
  $vddata = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['puCode'],
    'vuType'   => 2,
    'tdAmount' => 0,
    'tcAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  //$dvoucher = $this->pm->insert_data('vaucher',$vddata);
    //var_dump($vid); exit();
  $dvpdata = array(
    'vuid'    => 0,
    'vptype'  => 2,
    'catype'  => substr($info['sledger'],0,1),
    'caid'    => substr($info['sledger'],1),
    'dAmount' => 0,
    'cAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  //$this->pm->insert_data('voucher_particular',$dvpdata);
  
//   $vvdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $info['puCode'],
//     'vuType'   => 2,
//     'tdAmount' => 0,
//     'tcAmount' => $info['vat'],
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $vvoucher = $this->pm->insert_data('vaucher',$vvdata);
//     //var_dump($vid); exit();
//   $vvpdata = array(
//       'vuid'    => $vvoucher,
//       'vptype'  => 2,
//       'catype'  => 'L',
//       'caid'    => 163,
//       'dAmount' => 0,
//       'cAmount' => $info['vat'],
//       'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$vvpdata);
  
//   $vtdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $info['puCode'],
//     'vuType'   => 2,
//     'tdAmount' => 0,
//     'tcAmount' => $info['ait'],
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
//       'cAmount' => $info['ait'],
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
    'tdAmount' => 0,
    'tcAmount' => $ltamount,
    'notes'    => $info['note'],
    'vstatus'  => 0,
    'regby'    => $_SESSION['uid']
            );
    
  //$fvoucher = $this->pm->insert_data('vaucher',$ftdata);
    //var_dump($vid); exit();
  $tfpdata = array(
    'vuid'    => 0,
    'vptype'  => 2,
    'catype'  => 'L',
    'caid'    => substr($info['sType'],1),
    'dAmount' => 0,
    'cAmount' => $ltamount,
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  //$this->pm->insert_data('voucher_particular',$tfpdata);
    //finished goods add
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Sale product updated Successfully !</h4></div>'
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
  redirect('Sale');
}

public function sale_approve($id)
  {
  $data['title'] = 'Approve Sale ';

  $where = array(
    'said' => $id
        );
  $prints = $this->pm->get_data('sales',$where);
  $data['sale'] = $prints[0];

  $other = array(
    'join' => 'left'
        );
  $pfield = array(
    'sale_product' => 'sale_product.*',
    'categories' => 'categories.catName,categories.catid',
    'products' => 'products.pName,products.pCode,products.catid, products.scatid'
        );
  $pjoin = array(
    'products' => 'products.pid = sale_product.pid',
    'categories' => 'categories.catid = products.catid'
          );

  $data['salesp'] = $this->pm->get_data('sale_product',$where,$pfield,$pjoin,$other);
  
  $swhere = array(
    'ptid'   => 2,
    'status' => 'Active'
        );
  $data['product'] = $this->pm->get_data('products',$swhere);
  $data['categories'] = $this->pm->get_data('categories',array('status' => 'Active'));
  $data['scategory'] = $this->pm->get_data('sub_category',array('status' => 'Active'));
  $data['subaccount'] = $this->pm->get_receiveable_account_data();
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['mainaccount'] = $this->pm->get_income_account_data();
  $data['mainsaccount'] = $this->pm->get_income_saccount_data();
  $data['maincaccount'] = $this->pm->get_income_caccount_data();
  $data['ptypeaccount'] = $this->pm->get_purchase_type_data();
  $data['employee'] = $this->pm->get_data('employees',false);

  $this->load->view('sale/approveSale',$data);
}

public function approve_sale()
  {
  $info = $this->input->post();
    
  $sale = array(
    // 'compid'      => $_SESSION['compid'],
    'saDate'      => date('Y-m-d', strtotime($info['date'])),
    'custid'      => substr($info['customer'],1),
    'custType'    => substr($info['customer'],0,1),
    'sLegder'     => substr($info['sledger'],1),
    'slType'      => substr($info['sledger'],0,1),
    'sType'       => substr($info['sType'],1),
    'eid'         => $info['empid'],
    'tAmount'     => $info['tAmount'],
    'pAmount'     => 0,
    // 'discount'    => $info['discount'],             
    // 'disAmount'   => $info['disAmount'],
    'sdiscount'   => $info['sdiscount'],             
    'sdisAmount'  => $info['sdisAmount'],
    'vat'         => $info['vat'], 
    'delivery'         => $info['delivery'], 
    'vAmount'     => $info['vAmount'],            
    'aAmount'     => $info['ait'],
    'dAmount'     => $info['tAmount'],
    'note'        => $info['note'],
    'sstatus'        => 1,
    'scType'      => $info['scType'],
    'sMethod'     => $info['sMethod'],
    'postCode'    => $info['postCode'],
    'courier'     => $info['courier'],
    'upby'        => $_SESSION['uid']
        );

  $where = array(
    'said' => $info['said']
        );
    //var_dump($sale); exit();
  $result = $this->pm->update_data('sales',$sale,$where);
  $pp = $this->pm->get_data('sale_product',$where);
  $this->pm->delete_data('sale_product',$where);
  
//   $lnth = count($pp);

//   for($i = 0; $i < $lnth; $i++)
//     {
//     $swhere = array(
//       'pid' => $pp[$i]['pid']
//             );

//     $spd = $this->pm->get_data('stock',$swhere);
    
//     $this->pm->delete_data('stock',$swhere);
        
//     if($spd)
//       {
//       if($pp)
//         {
//         $tquantity = ($spd[0]['tquantity']+$pp[$i]['quantity']);
//         $dtqnt = $spd[0]['dtquantity'];
//         }
//       else
//         {
//         $tquantity = $spd[0]['tquantity'];
//         $dtqnt = $spd[0]['dtquantity'];
//         }
//       }
//     else
//       {
//       $tquantity = 0;
//       $dtqnt = 0;
//       }

//     $stockinfo = array(
//       'compid'      => $_SESSION['compid'],
//       'pid'         => $pp[$i]['pid'],
//       'tquantity'   => $tquantity,
//       'dtquantity'  => $dtqnt,
//       'regby'       => $_SESSION['uid']
//               );
//         //var_dump($stock_info);    
//     $this->pm->insert_data('stock',$stockinfo); 
//     }

  $length = count($info['product']);
  $ltamount = 0;
  for($i = 0; $i < $length; $i++)
    {
    // $pprice = $this->db->select("SUM(tprice) as tpp,SUM(quantity) as tqp")->from('purchase_product')->where('pid',$info['product'][$i])->get()->row();
    
    // $ltamount += (($pprice->tpp/$pprice->tqp)*$info['quantity'][$i]);
    
    $spdata = array(
      'said'     => $info['said'],
      'pid'      => $info['product'][$i],                       
      'quantity' => $info['quantity'][$i],
      'pdiscount' => $info['pdiscount'][$i],                       
      'vat'      => $info['vat'][$i],                       
      'ait'      => $info['ait'][$i],
      //'tax'      => $info['tax'][$i],
      'sprice'   => $info['sprice'][$i],
      'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
            );

    $this->pm->insert_data('sale_product',$spdata);

    $swhere = array(
      'compid' => $_SESSION['compid'],
      'pid'    => $info['product'][$i]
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
      $tquantity = '-'.$info['quantity'][$i];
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
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['puCode'],
    'vuType'   => 1,
    'tdAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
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
    'catype'  => substr($info['customer'],0,1),
    'caid'    => substr($info['customer'],1),
    'dAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
    'cAmount' => 0,
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  $this->pm->insert_data('voucher_particular',$cvpdata);
 
  $vddata = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['puCode'],
    'vuType'   => 2,
    'tdAmount' => 0,
    'tcAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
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
    'cAmount' => ($info['stAmount']-($info['disAmount']+$info['sdisAmount'])),
    'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  $this->pm->insert_data('voucher_particular',$dvpdata);
  
//     //finished goods add
//   $ftdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $info['puCode'],
//     'vuType'   => 2,
//     'tdAmount' => 0,
//     'tcAmount' => $ltamount,
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $fvoucher = $this->pm->insert_data('vaucher',$ftdata);
//     //var_dump($vid); exit();
//   $tfpdata = array(
//     'vuid'    => $fvoucher,
//     'vptype'  => 2,
//     'catype'  => 'L',
//     'caid'    => substr($info['sType'],1),
//     'dAmount' => 0,
//     'cAmount' => $ltamount,
//     'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$tfpdata);
//     //finished goods add
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Sale approved Successfully !</h4></div>'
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
  redirect('Sale');
}

public function delete_sales($id,$id2)
  {
  $where = array(
    'said' => $id
        );
    //var_dump($sale); exit();
  $result = $this->pm->delete_data('sales',$where);
  $vwhere = array(
    'vuCode' => $id2
        );
  $pproduct = $this->pm->get_data('sale_product',$where);
  //$this->pm->delete_data('vaucher',$vwhere);
    //var_dump($pproduct); exit();
  $result2 = $this->pm->delete_data('sale_product',$where);

  $length = count($pproduct);

  for($i = 0; $i < $length; $i++)
    {
    $swhere = array(
      'compid' => $_SESSION['compid'],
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

    $stock_info = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $pproduct[$i]['pid'],
      'tquantity'  => $tquantity,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock_info); 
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
        <h4><i class="icon fa fa-check"></i> Sale product delete Successfully !</h4>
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
  redirect('Sale');
}




public function sale_quotation($id)
  {
  $data['title'] = 'Sale Quotation';

  $data['customer'] = $this->pm->get_data('customers',false);
  $data['product'] = $this->pm->get_data('products',false);

  $where = array(
    'qutid' => $id
        );
  $field = array(
    'quotation_product' => 'quotation_product.*',
    'products' => 'products.pName,products.pCode'
        );
  $join = array(
    'products' => 'products.pid = quotation_product.pid'
        );
  $data['salesp'] = $this->pm->get_data('quotation_product',$where,$field,$join);

  $quotation = $this->pm->get_data('quotation',$where);
  $data['sale'] = $quotation[0];    
  
  $this->load->view('sale/sale_quotation',$data);
}

public function save_sale_quotation()
  {
  $info = $this->input->post();

  $query = $this->db->select('said')
                ->from('sales')
                ->limit(1)
                ->order_by('said','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->said+1;
    }
  else
    {
    $sn = 1;
    }
  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d", $sn);

  $cusid = 'INV-'.$cn.$pc;

  $sale = array(
    'compid'      => $_SESSION['compid'],
    'invoice'     => $cusid,
    'qutid'       => $info['qutid'],
    'saDate'      => date('Y-m-d', strtotime($info['date'])),
    'custid'      => $info['customer'],
    'tAmount'     => $info['tAmount'],
    'pAmount'     => $info['pAmount'],
    'discount'    => $info['discount'],             
    'disAmount'   => $info['disAmount'],
    'dAmount'     => $info['dAmount'],
    'accountType' => $info['accountType'],
    'accountNo'   => $info['accountNo'],
    'note'        => $info['note'],
    'regby'       => $_SESSION['uid']
            );
        //var_dump($sale); exit();
  $result = $this->pm->insert_data('sales',$sale);
       
  $length = count($info['product']);

  for($i = 0; $i < $length; $i++)
    {
    $spdata = array(
      'said'     => $result,
      'pid'      => $info['product'][$i],                       
      'quantity' => $info['quantity'][$i],
      'sprice'   => $info['sprice'][$i],
      'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
              );

    $this->pm->insert_data('sale_product',$spdata);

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
      $tquantity = '-'.$info['quantity'][$i];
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
    'custid'      => $info['customer'],
    'vuType'      => 1,
    'tAmount'     => $info['pAmount'],
    'accountType' => $info['accountType'],
    'accountNo'   => $info['accountNo'],
    'notes'       => $info['note'],
    'vstatus'     => 0,
    'regby'       => $_SESSION['uid']
            );
       // var_dump($purchase); exit();
  $this->pm->insert_data('vaucher',$voucher);

    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Product Sale Successfully !</h4>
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
  //redirect('Sale');
  redirect('viewSale/'.$result);
}



public function all_sales_reports()
  {
  $data['title'] = 'Sales Report';
  $data['employee'] = $this->pm->get_data('users',false);
  $data['company'] = $this->pm->company_details();

  if(isset($_GET['search']))
    {
    $report = $_GET['reports'];
    
    if($report == 'dailyReports')
      {
      $sdate = date("Y-m-d", strtotime($_GET['sdate']));
      $edate = date("Y-m-d", strtotime($_GET['edate']));
      $method = $_GET['dsMethod'];
      $data['sdate'] = $sdate;
      $data['edate'] = $edate;
      $data['report'] = $report;
      $empid = $_GET['demployee'];
      $status = $_GET['dstatus'];
      $data['method'] = $method;
      $data['emp'] = $empid;
      $data['status'] = $status;
        //var_dump($employee); exit();
      $data['sales'] = $this->pm->get_dsales_data($sdate,$edate,$method,$empid,$status);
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
      $method = $_GET['msMethod'];
      $empid = $_GET['memployee'];
      $status = $_GET['mstatus'];
      $data['method'] = $method;
      $data['emp'] = $empid;
      $data['status'] = $status;

      $data['sales'] = $this->pm->get_msales_data($month,$year,$method,$empid,$status);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      $method = $_GET['ysMethod'];
      $empid = $_GET['yemployee'];
      $status = $_GET['ystatus'];
      $data['method'] = $method;
      $data['emp'] = $empid;
      $data['status'] = $status;

      $data['sales'] = $this->pm->get_ysales_data($year,$method,$empid,$status);
      }
    }
  else
    {
    $data['sales'] = $this->pm->get_sales_data();
    }

  $this->load->view('sale/all_sales',$data);
}

public function child_sales_reports()
  {
  $data['title'] = 'Child Sales Report';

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
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      }
    }
  else
    {
    }

  $this->load->view('sale/child_sale_report',$data);
}

public function save_child_account()
  {
  $info = $this->input->post();

  $led = $this->db->select('*')
                  ->from('sub_atype')
                  ->limit(1) 
                  ->where('satid',5)
                  ->get()
                  ->row();
  $par = $this->db->select('chCode')
                  ->from('child_atype')
                  ->limit(1) 
                  ->where('satid',5)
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
    'compid'     => $_SESSION['compid'],
    'catid'     => 1,
    'matid'     => 4,
    'satid'     => $info['ltype'],
    'cadetails' => $info['cadetails'],
    'chCode'    => $sn,
    'chMobile'  => $info['chMobile'],
    'chEmail'   => $info['chEmail'],
    'chAddress' => $info['chAddress'],
    'chCompany' => $info['chCompany'],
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
      <h4><i class="icon fa fa-check"></i> Customer added Successfully !</h4></div>',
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
  redirect('newSale');
}

public function top_sale_product_report()
    {
    $data['title'] = 'Best Sale Product';

    $data['sales'] = $this->pm->get_top_sales_product_data();
    
    $data['company'] = $this->pm->company_details();

    $this->load->view('sale/top_sale_product',$data);
}

public function sales_product_reports()
  {
  $data['title'] = 'Sales Product Report';
  
  $data['product'] = $this->pm->get_data('products',array('ptid !=' => '1'));
  $data['company'] = $this->pm->company_details();
  $data['employee'] = $this->pm->get_data('users',false);

  if(isset($_GET['search']))
    {
    $report = $_GET['reports'];
    
    if($report == 'dailyReports')
        {
        $sdate = date("Y-m-d", strtotime($_GET['sdate']));
        $edate = date("Y-m-d", strtotime($_GET['edate']));
        $pid = $_GET['dproduct'];
        $user = $_GET['demployee'];
        $data['sdate'] = $sdate;
        $data['edate'] = $edate;
        $data['report'] = $report;
        //var_dump($data); exit();
        $data['sales'] = $this->pm->get_dsales_product_data($sdate,$edate,$pid, $user);
        }
    else if ($report == 'monthlyReports')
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
        elseif ($month == 02)
            {
            $name = 'February';
            }
        elseif ($month == 03)
            {
            $name = 'March';
            }
        elseif ($month == 04)
            {
            $name = 'April';
            }
        elseif ($month == 05)
            {
            $name = 'May';
            }
        elseif ($month == 06)
            {
            $name = 'June';
            }
        elseif ($month == 07)
            {
            $name = 'July';
            }
        elseif ($month == 8)
            {
            $name = 'August';
            }
        elseif ($month == 9)
            {
            $name = 'September';
            }
        elseif ($month == 10)
            {
            $name = 'October';
            }
        elseif ($month == 11)
            {
            $name = 'November';
            }
        else
            {
            $name = 'December';
            }
        $data['name'] = $name;
        $data['report'] = $report;
        $pid = $_GET['mproduct'];
        $user = $_GET['memployee'];

        $data['sales'] = $this->pm->get_msales_product_data($month,$year,$pid, $user);
        }
    else if ($report == 'yearlyReports')
        {
        $year = $_GET['ryear'];
        $data['year'] = $year;
        $data['report'] = $report;
        $pid = $_GET['yproduct'];
        $user = $_GET['yemployee'];

        $data['sales'] = $this->pm->get_ysales_product_data($year,$pid, $user);
        }
    }
  else
    {
    $data['sales'] = $this->pm->get_sales_product_data();
    }

  $this->load->view('sale/sales_product',$data);
}



public function sales_export_action()
  {
  $this->load->library("excel");
  $object = new PHPExcel();

  $object->setActiveSheetIndex(0);

  $table_columns = array("Invoice No.","Customer","Contact Number","Address","District","Area","Area ID","Division","Cash","Note","Seller Name","Seller Mobile");

  $column = 0;

  foreach($table_columns as $field)
    {
    $object->getActiveSheet()->setCellValueByColumnAndRow($column,1,$field);
    $column++;
    }

  $customer_data = $this->pm->get_sales_data();
    //var_dump($customer_data); exit();
  $excel_row = 2;

  foreach($customer_data as $row)
    {
    $mob = strtoupper(substr($row->umobile,3,11));
    
    $object->getActiveSheet()->setCellValueByColumnAndRow(0,$excel_row,$row->invoice_no);
    $object->getActiveSheet()->setCellValueByColumnAndRow(1,$excel_row,$row->customerName);
    $object->getActiveSheet()->setCellValueByColumnAndRow(2,$excel_row,$row->mobile);
    $object->getActiveSheet()->setCellValueByColumnAndRow(3,$excel_row,$row->address);
    $object->getActiveSheet()->setCellValueByColumnAndRow(8,$excel_row,$row->totalAmount);
    $object->getActiveSheet()->setCellValueByColumnAndRow(9,$excel_row,$row->note);
    $object->getActiveSheet()->setCellValueByColumnAndRow(10,$excel_row,$row->name);
    $object->getActiveSheet()->setCellValueByColumnAndRow(11,$excel_row,$mob);
    $excel_row++;
    }

  $object_writer = PHPExcel_IOFactory::createWriter($object,'Excel2007');
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="sales.xls"');
  ob_end_clean();
  $object_writer->save('php://output');
}

public function sales_dexport_action($sdate,$edate,$customer,$employee,$smethod)
  {
  $this->load->library("excel");
  $object = new PHPExcel();

  $object->setActiveSheetIndex(0);

  $table_columns = array("Invoice No.","Customer","Contact Number","Address","Total Amounr","Note","Seller Name","Seller Mobile");

  $column = 0;

  foreach($table_columns as $field)
    {
    $object->getActiveSheet()->setCellValueByColumnAndRow($column,1,$field);
    $column++;
    }

  $customer_data = $this->pm->get_dsales_data($sdate,$edate,$customer,$employee,$smethod);
    //var_dump($customer_data); exit();
  $excel_row = 2;

  foreach($customer_data as $row)
    {
    $mob = strtoupper(substr($row->umobile,3,11));
    
    $object->getActiveSheet()->setCellValueByColumnAndRow(0,$excel_row,$row->invoice_no);
    $object->getActiveSheet()->setCellValueByColumnAndRow(1,$excel_row,$row->customerName);
    $object->getActiveSheet()->setCellValueByColumnAndRow(2,$excel_row,$row->mobile);
    $object->getActiveSheet()->setCellValueByColumnAndRow(3,$excel_row,$row->address);
    $object->getActiveSheet()->setCellValueByColumnAndRow(4,$excel_row,$row->totalAmount);
    $object->getActiveSheet()->setCellValueByColumnAndRow(5,$excel_row,$row->note);
    $object->getActiveSheet()->setCellValueByColumnAndRow(6,$excel_row,$row->name);
    $object->getActiveSheet()->setCellValueByColumnAndRow(7,$excel_row,$mob);
    $excel_row++;
    }

  $object_writer = PHPExcel_IOFactory::createWriter($object,'Excel2007');
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="sales.xls"');
  ob_end_clean();
  $object_writer->save('php://output');
}

public function sales_mexport_action($month,$year,$customer,$employee,$smethod)
  {
  $this->load->library("excel");
  $object = new PHPExcel();

  $object->setActiveSheetIndex(0);

  $table_columns = array("Invoice No.","Customer","Contact Number","Address","Total Amounr","Note","Seller Name","Seller Mobile");

  $column = 0;

  foreach($table_columns as $field)
    {
    $object->getActiveSheet()->setCellValueByColumnAndRow($column,1,$field);
    $column++;
    }

  $customer_data = $this->pm->get_msales_data($month,$year,$customer,$employee,$smethod);
    //var_dump($customer_data); exit();
  $excel_row = 2;

  foreach($customer_data as $row)
    {
    $mob = strtoupper(substr($row->umobile,3,11));
    
    $object->getActiveSheet()->setCellValueByColumnAndRow(0,$excel_row,$row->invoice_no);
    $object->getActiveSheet()->setCellValueByColumnAndRow(1,$excel_row,$row->customerName);
    $object->getActiveSheet()->setCellValueByColumnAndRow(2,$excel_row,$row->mobile);
    $object->getActiveSheet()->setCellValueByColumnAndRow(3,$excel_row,$row->address);
    $object->getActiveSheet()->setCellValueByColumnAndRow(4,$excel_row,$row->totalAmount);
    $object->getActiveSheet()->setCellValueByColumnAndRow(5,$excel_row,$row->note);
    $object->getActiveSheet()->setCellValueByColumnAndRow(6,$excel_row,$row->name);
    $object->getActiveSheet()->setCellValueByColumnAndRow(7,$excel_row,$mob);
    $excel_row++;
    }

  $object_writer = PHPExcel_IOFactory::createWriter($object,'Excel2007');
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="sales.xls"');
  ob_end_clean();
  $object_writer->save('php://output');
}

public function sales_yexport_action($year,$customer,$employee,$smethod)
  {
  $this->load->library("excel");
  $object = new PHPExcel();

  $object->setActiveSheetIndex(0);

  $table_columns = array("Invoice No.","Customer","Contact Number","Address","Total Amounr","Note","Seller Name","Seller Mobile");

  $column = 0;

  foreach($table_columns as $field)
    {
    $object->getActiveSheet()->setCellValueByColumnAndRow($column,1,$field);
    $column++;
    }

  $customer_data = $this->pm->get_ysales_data($year,$customer,$employee,$smethod);
    //var_dump($customer_data); exit();
  $excel_row = 2;

  foreach($customer_data as $row)
    {
    $mob = strtoupper(substr($row->umobile,3,11));
    
    $object->getActiveSheet()->setCellValueByColumnAndRow(0,$excel_row,$row->invoice_no);
    $object->getActiveSheet()->setCellValueByColumnAndRow(1,$excel_row,$row->customerName);
    $object->getActiveSheet()->setCellValueByColumnAndRow(2,$excel_row,$row->mobile);
    $object->getActiveSheet()->setCellValueByColumnAndRow(3,$excel_row,$row->address);
    $object->getActiveSheet()->setCellValueByColumnAndRow(4,$excel_row,$row->totalAmount);
    $object->getActiveSheet()->setCellValueByColumnAndRow(5,$excel_row,$row->note);
    $object->getActiveSheet()->setCellValueByColumnAndRow(6,$excel_row,$row->name);
    $object->getActiveSheet()->setCellValueByColumnAndRow(7,$excel_row,$mob);
    $excel_row++;
    }

  $object_writer = PHPExcel_IOFactory::createWriter($object,'Excel2007');
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="sales.xls"');
  ob_end_clean();
  $object_writer->save('php://output');
}

public function monthly_sale_product_report()
  {
  $data['title'] = 'Monthly Product Sales Report';
  $where = array(
    'ptid' => 2
        );
  $data['product'] = $this->pm->get_data('products',$where);
  $data['company'] = $this->pm->company_details();

  if(isset($_GET['search']))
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
    }
  else
    {
    
    }

  $this->load->view('sale/product_sales_report',$data);
}

########### Pos Sales start ##################################

public function pos_sales_info()
  {
  unset($_SESSION['stockProducts']);
  
  $data = ['title'    => 'Pos Sales'];
  
  $join = array(
    'products' => 'products.pid = stock.pid'
            );
  $where = array(
    'products.ptid' => 2,
    'stock.tquantity >' => 0,
    'stock.compid' => $_SESSION['compid'],
    'products.status' => 'Active'
        );
  $data['products'] = $this->pm->get_data('stock',$where,false,$join);
  $data['employee'] = $this->pm->get_data('employees',false);
      
  $other = array(
    'limit' => 30
        );
  $data['sproduct'] = $this->pm->get_data('stock',$where,false,$join);
  $data['company'] = $this->pm->company_details();
  //var_dump($data['sproduct']); exit();      
  $data['subaccount'] = $this->pm->get_data('sub_atype',array('matid' => 4));
  //$data['subaccount'] = $this->pm->get_receiveable_account_data();
  $data['subcaccount'] = $this->pm->get_receiveable_caccount_data();
  $data['mainaccount'] = $this->pm->get_income_account_data();
  $data['mainsaccount'] = $this->pm->get_income_saccount_data();
  $data['maincaccount'] = $this->pm->get_income_caccount_data();
  $data['ptypeaccount'] = $this->pm->get_purchase_type_data();
  
  $this->load->view('sale/pos_sales',$data);
}

public function get_pos_sale_details($id)
  {
  $join = false;
  $other = false;
  $table = 'products';
    // $table = $this->input->post('table');
    // $id = $this->input->post('id');
  
  $stock = $this->db->select('stock.pid,products.pCode')->from('stock')->join('products','products.pid = stock.pid', 'left')->where('pCode',$id)->where('tquantity >',0)->get()->row();
          //var_dump($stock); exit();      
  if(isset($_SESSION['stockProducts']))
    {
	$tempStock= $_SESSION['stockProducts'];
    // 	if(isset($stock))
    // 	  {
    // 	  echo json_encode(2);
    // 	  }
	if(in_array($id,$tempStock))
	  {
	  echo json_encode(1);
	  }
	else
	  {
	  array_push($tempStock,$id);
      $this->session->set_userdata('stockProducts',$tempStock);
      $this->get_pos_sale_detailsAjax($id,$table);
	  }
    }
  else
    {
    //     if(isset($stock))
    // 	  {
    // 	  echo json_encode(2);
    // 	  }
    // 	else
    // 	  {
      $tempStock = array($id);
      $this->session->set_userdata('stockProducts',$tempStock);
      $this->get_pos_sale_detailsAjax($id,$table);
	  //}
    }
}

public function get_pos_sale_detailsAjax($id,$table)
  {
  if($table == "products") 
    {
    $where = array(
      'pCode' => $id,
      'tquantity >' => 0,
      'stock.compid' => $_SESSION['compid']
            );
    $join = array(
      'stock' => 'products.pid = stock.pid'
            );
    $other = array(
      'join' => 'left'
            );
    }

  $products = $this->pm->get_data($table,$where,false,$join,$other);
  
  $str = '';
  if($products){
  foreach($products as $value)
    {
    $pid = $value['pid'];
    $sqt = $this->db->select('tquantity')
                ->from('stock')
                ->where('pid',$pid)
                ->get()
                ->row();
    if($sqt)
      {
      $tpq = $sqt->tquantity;
      }
    else
      {
      $tpq = 0;
      }
    $str.="<tr>
      <td>".$value['pName'].' ( '.$value['pCode'].' )'."<input type='hidden' name='product[]' value='".$value['pid']."' required ></td>
      <td><input type='text' class='form-control' name='quantity[]' id='quantity_".$value['pid']."' onkeyup='totalPrice(".$value['pid'].")' value='1' max='$tpq' min='1' required ></td>
      <td><input type='text' class='form-control' name='sprice[]' id='sprice_".$value['pid']."' onkeyup='totalPrice(".$value['pid'].")' value='".$value['sprice']."' required ></td>
      <td><input type='text' class='form-control tPrice' name='tprice[]' id='tprice_".$value['pid']."' value='".$value['sprice']."' required readonly ></td>
      <td><span class='item_remove btn btn-danger' onclick='deleteProduct(this)' >x</span>
      </td>
      </tr>";
    }
  echo json_encode($str);
  }else{
      echo json_encode(2);
  }
}

public function save_pos_sale()
  {
  $info = $this->input->post();
  
  $query = $this->db->select('said')
                ->from('sales')
                ->limit(1)
                ->order_by('said','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->said+1;
    }
  else
    {
    $sn = 1;
    }
  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d", $sn);

  $cusid = 'INV-'.$cn.$pc;

  $sale = array(
    'compid'      => $_SESSION['compid'],
    'invoice'     => $cusid,
    'saDate'      => date('Y-m-d'),
    'custid'      => substr($info['customer'],1),
    'custType'    => substr($info['customer'],0,1),
    'sLegder'     => substr($info['sledger'],1),
    'slType'      => substr($info['sledger'],0,1),
    'sType'       => substr($info['sType'],1),
    'eid'         => $info['empid'],
    'tAmount'     => $info['nAmount'],
    'pAmount'     => 0,
    'discount'    => $info['discount'],             
    'disAmount'   => $info['disAmount'],
    'vAmount'     => $info['vAmount'],             
    'aAmount'     => $info['aAmount'],
    'dAmount'     => $info['nAmount'],
    //'accountType' => $info['accountType'],
    // 'accountNo'   => $info['accountNo'],
    'note'        => $info['note'],
    'status'      => 2,
    'regby'       => $_SESSION['uid']
            );
        //var_dump($sale); exit();
  $result = $this->pm->insert_data('sales',$sale);
       
  $length = count($info['product']);
  $ltamount = 0;
  for($i = 0; $i < $length; $i++)
    {
    // $pprice = $this->db->select("SUM(tprice) as tpp,SUM(quantity) as tqp")->from('purchase_product')->where('pid',$info['product'][$i])->get()->row();
    
    // if($pprice)
    //   {
    //   $ltamount += (($pprice->tpp/$pprice->tqp)*$info['quantity'][$i]);
    //   }
    // else
    //   {
    //   $ltamount += 0;
    //   }
   
    $spdata = array(
      'said'     => $result,
      'pid'      => $info['product'][$i],                       
      'quantity' => $info['quantity'][$i],
      //'vat'      => $info['vat'][$i],                       
      //'ait'      => $info['ait'][$i],
      //'tax'      => $info['tax'][$i],
      'sprice'   => $info['sprice'][$i],
      'tprice'   => $info['tprice'][$i],
      'regby'    => $_SESSION['uid']
              );

    $this->pm->insert_data('sale_product',$spdata);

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
      $tquantity = '-'.$info['quantity'][$i];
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
    'vuDate'   => date('Y-m-d'),
    'vuCode'   => $cusid,
    'vuType'   => 1,
    'tdAmount' => ($info['tsAmount']-($info['disAmount'])),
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
      'catype'  => substr($info['customer'],0,1),
      'caid'    => substr($info['customer'],1),
      'dAmount' => ($info['tsAmount']-($info['disAmount'])),
      'cAmount' => 0,
      'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  $this->pm->insert_data('voucher_particular',$cvpdata);
 
  $vddata = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d'),
    'vuCode'   => $cusid,
    'vuType'   => 2,
    'tdAmount' => 0,
    'tcAmount' => ($info['tsAmount']-($info['disAmount'])),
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
      'cAmount' => ($info['tsAmount']-($info['disAmount'])),
      'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
  $this->pm->insert_data('voucher_particular',$dvpdata);
  
//   $vvdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $cusid,
//     'vuType'   => 2,
//     'tdAmount' => 0,
//     'tcAmount' => $info['vat'],
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $vvoucher = $this->pm->insert_data('vaucher',$vvdata);
//     //var_dump($vid); exit();
//   $vvpdata = array(
//       'vuid'    => $vvoucher,
//       'vptype'  => 2,
//       'catype'  => 'L',
//       'caid'    => 163,
//       'dAmount' => 0,
//       'cAmount' => $info['vat'],
//       'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$vvpdata);
  
//   $vtdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d',strtotime($info['date'])),
//     'vuCode'   => $cusid,
//     'vuType'   => 2,
//     'tdAmount' => 0,
//     'tcAmount' => $info['ait'],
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
//       'cAmount' => $info['ait'],
//       'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$tvpdata);
  
//     //finished goods add
//   $ftdata = array(
//     'compid'   => $_SESSION['compid'],
//     'vuDate'   => date('Y-m-d'),
//     'vuCode'   => $cusid,
//     'vuType'   => 2,
//     'tdAmount' => 0,
//     'tcAmount' => $ltamount,
//     'notes'    => $info['note'],
//     'vstatus'  => 0,
//     'regby'    => $_SESSION['uid']
//             );
    
//   $fvoucher = $this->pm->insert_data('vaucher',$ftdata);
//     //var_dump($vid); exit();
//   $tfpdata = array(
//       'vuid'    => $fvoucher,
//       'vptype'  => 2,
//       'catype'  => 'L',
//       'caid'    => substr($info['sType'],1),
//       'dAmount' => 0,
//       'cAmount' => $ltamount,
//       'regby'   => $_SESSION['uid']
//           );
//     //var_dump($partdata);    
//   $this->pm->insert_data('voucher_particular',$tfpdata);
  
  if($result)
    {
    redirect('printPSale/'.$result);
    }
  else
    {
    $sdata = [
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> something is error !</h4>
        </div>'
            ];
    
    $this->session->set_userdata($sdata);
    redirect('posSales');
    }
}

public function pos_sales_details($sid)
  {
  $pid = $sid;
  $data = [
    'title'   => 'Sales',
    'company' => $this->pm->company_details(),
    'sales'   => $this->pm->get_salesdata($pid),
    'salesp'  => $this->pm->get_sales_products_data($pid)
      ];
  
  //$this->load->view('sale/view_pos_sales',$data);
  $this->load->view('sale/pos_print_details',$data);
}




########### Pos Sales End   ##################################



}