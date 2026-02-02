<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Vendor_m extends CI_Controller {
    
public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}
    
public function index()
  {
  $data['title'] = 'Vendor Manufacturer';

  $other = array(
    'order_by' => 'mfid'
        );
  if($_SESSION['all_vmanufacture'] == 1)
    {
    $data['m_manufacturer'] = $this->pm->get_data('m_manufacturer',false,false,false,$other);
    }
  else
    {
    $where = array(
      'm_manufacturer.regby' => $_SESSION['uid']
            );
    $data['m_manufacturer'] = $this->pm->get_data('m_manufacturer',false,false,false,$other);
    }
  
    //var_dump($data['purchase']); exit();
  $this->load->view('v_manufacturer/v_manufacturer',$data);
}
    
public function new_manufacturer() 
  {
  $data['title'] = 'Vendor Manufacturer';
  $rwhere = array(
    'ptid' => 1
        );
  $fwhere = array(
    'ptid' => 2
        );
  $data['rproduct'] = $this->pm->get_data('products',$rwhere);
  $data['fproduct'] = $this->pm->get_data('products',$fwhere);
  $data['vendor'] = $this->db->get('vendor')->result();

  $this->load->view('v_manufacturer/new_v_manufacturer',$data);
}

public function get_manufacturer_details()
  {
  $id = $this->input->post('id');

  $where = array(
    'pid' => $id,
        );
   
  $service = $this->pm->get_data('products',$where);
  $str='';
  foreach($service as $value)
    {
    $id = $value['pid'];
    $str.="<tr>
    <td>".$value['pName'].' ( '.$value['pCode'].' )'."<input type='hidden' name='product[]' value='".$id."' required ></td>
    <td><input type='text' class='form-control' onkeyup='totalPrice(".$id.")' name='pices[]' id='pices_".$id."' value='0' min='1' required ></td>
    <td><span class='item_remove btn btn-danger' onclick='deleteProduct(this)' >x</span>
    </td></tr>";
    }
  echo json_encode($str);
}

public function get_manufacturer_ndetails()
  {
  $id = $this->input->post('id');

  $where = array(
    'pid' => $id,
        );
   
  $service = $this->pm->get_data('products',$where);
  $str='';
  foreach($service as $value)
    {
    $id = $value['pid'];
    $str.="<tr>
    <td>".$value['pName'].' ( '.$value['pCode'].' )'."<input type='hidden' name='nproduct[]' value='".$id."' required ></td>
    <td><input type='text' class='form-control' onkeyup='totalPrice(".$id.")' name='quantity[]' id='pices_".$id."' value='0' min='1' required ></td>
    <td><span class='item_remove btn btn-danger' onclick='deleteProduct(this)' >x</span>
    </td></tr>";
    }
  echo json_encode($str);
}

public function save_manufacturer()
  {
  $info = $this->input->post();
    //echo "<pre>";print_r($info);die;
  $query = $this->db->select('mfid')
                ->from('m_manufacturer')
                ->limit(1)
                ->order_by('mfid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->mfid+1;
    }
  else
    {
    $sn = 1;
    }

  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d", $sn);

  $cusid = 'MF-'.$cn.$pc;

  $sale = array(
    'compid' => $_SESSION['compid'],
    'mCode'  => $cusid,
    'mDate'  => date('Y-m-d', strtotime($info['date'])),
    'note'   => $info['note'],
    'regby'  => $_SESSION['uid'],
    'vendorID'  => $info['vendorID']
            );
        //var_dump($sale); exit();
  $result = $this->pm->insert_data('m_manufacturer',$sale);
       
  $length = count($info['product']);

  for($i = 0; $i < $length; $i++)
    {
    $spdata = array(
      'mfid'     => $result,
      'pid'      => $info['product'][$i],                       
      'quantity' => $info['pices'][$i],
      'vendorID'  => $info['vendorID'],
      'regby'    => $_SESSION['uid']
          );

    $this->pm->insert_data('m_manufacturer_product',$spdata);
    $swhere = array(
      'pid' => $info['product'][$i]
              );

    $stpd = $this->pm->get_data('stock',$swhere);
    //$this->pm->delete_data('stock',$swhere);

    if($stpd)
      {
      $tqnt = $stpd[0]['tquantity']-$info['pices'][$i];
      $dtqnt = $stpd[0]['dtquantity'];
      }
    else
      {
      $tqnt = '-'.$info['pices'][$i];
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $info['product'][$i],
      'vendorID'  => $info['vendorID'],
      'tquantity'  => $tqnt,
      'dtquantity' => $dtqnt,
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    //$this->pm->insert_data('stock',$stock); 
    }

  $lnth = count($info['nproduct']);
        
  for($j = 0; $j < $lnth; $j++)
    {
    $pproduct = array(
      'mfid'     => $result,
      'pid'      => $info['nproduct'][$j],
      'quantity' => $info['quantity'][$j],
      'vendorID'  => $info['vendorID'],
      'regby'    => $_SESSION['uid']
            );
        //var_dump($purchase_product);            
    $this->pm->insert_data('m_manufacturer_mproduct',$pproduct); 

    $sswhere = array(
      'pid' => $info['product'][$j]
                );

    $sstpd = $this->pm->get_data('stock',$sswhere);
    //$this->pm->delete_data('stock',$sswhere);

    if($sstpd)
      {
      $tsqnt = $info['quantity'][$j]+$sstpd[0]['tquantity'];
      $dtsqnt = $sstpd[0]['dtquantity'];
      }
    else
      {
      $tsqnt = $info['quantity'][$j];
      $dtsqnt = 0;
      }

    $sstock = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $info['nproduct'][$j],
      'tquantity'  => $tsqnt,
      'dtquantity' => $dtsqnt,
      'vendorID'  => $info['vendorID'],
      'regby'      => $_SESSION['uid']
              );
            //var_dump($stock_info);    
    //$this->pm->insert_data('stock',$sstock);                 
    }
     
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Manufacturer add Successfully !</h4>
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
  redirect('VManufacturer');
}

public function view_manufacturer($id)
  {
  $data['title'] = 'Vendor Manufacturer';

  $where = array(
    'mfid' => $id
        );
  $quotation = $this->pm->get_data('m_manufacturer',$where);
  
  $data['service'] = $quotation[0];
    //print_r($data['service']);die;
  $field = array(
    'manufacturer_product' => 'm_manufacturer_product.*',
    'products' => 'products.pName,products.pCode,products.warranty',
    'sma_units' => 'sma_units.untName'
            );
  $join = array(
    'products' => 'products.pid = m_manufacturer_product.pid',
    'sma_units' => 'sma_units.untid = products.untid'
            );

  $data['sservice'] = $this->pm->get_data('m_manufacturer_product',$where,$field,$join);
  $mfield = array(
    'manufacturer_mproduct' => 'm_manufacturer_mproduct.*',
    'products' => 'products.pName,products.pCode,products.warranty',
    'sma_units' => 'sma_units.untName'
            );
  $mjoin = array(
    'products' => 'products.pid = m_manufacturer_mproduct.pid',
    'sma_units' => 'sma_units.untid = products.untid'
            );

  $data['mproduct'] = $this->pm->get_data('m_manufacturer_mproduct',$where,$mfield,$mjoin);
  
  $data['company'] = $this->pm->company_details();
  
  $this->load->view('v_manufacturer/view_v_manufacturer',$data);
}

public function edit_manufacturer($id)
  {
  $data['title'] = 'Vendor Manufacturer';

  $where = array(
    'mfid' => $id
        );
  $quotation = $this->pm->get_data('m_manufacturer',$where);
  $data['service'] = $quotation[0];
    //print_r($data['service']);die;
  $field = array(
    'manufacturer_product' => 'm_manufacturer_product.*',
    'products' => 'products.pName,products.pCode,products.warranty',
    'sma_units' => 'sma_units.untName'
            );
  $join = array(
    'products' => 'products.pid = m_manufacturer_product.pid',
    'sma_units' => 'sma_units.untid = products.untid'
            );

  $data['sservice'] = $this->pm->get_data('m_manufacturer_product',$where,$field,$join);
  $mfield = array(
    'manufacturer_mproduct' => 'm_manufacturer_mproduct.*',
    'products' => 'products.pName,products.pCode,products.warranty',
    'sma_units' => 'sma_units.untName'
            );
  $mjoin = array(
    'products' => 'products.pid = m_manufacturer_mproduct.pid',
    'sma_units' => 'sma_units.untid = products.untid'
            );

  $data['mproduct'] = $this->pm->get_data('m_manufacturer_mproduct',$where,$mfield,$mjoin);
  $rwhere = array(
    'ptid' => 1
        );
  $fwhere = array(
    'ptid' => 2
        );
  $data['rproduct'] = $this->pm->get_data('products',$rwhere);
  $data['fproduct'] = $this->pm->get_data('products',$fwhere);
  $data['vendor'] = $this->db->get('vendor')->result();
  
  $this->load->view('v_manufacturer/edit_v_manufacturer',$data);
}

public function update_manufacturer()
  {
  $info = $this->input->post();

  $where = array(
    'mfid' => $info['mfid']
        );

  $sale = array(
    'mDate'  => date('Y-m-d', strtotime($info['date'])),
    'note'   => $info['note'], 
    'vendorID'  => $info['vendorID'],
    'regby'  => $_SESSION['uid']
            );
        //var_dump($sale); exit();
  $result = $this->pm->update_data('m_manufacturer',$sale,$where);
  
  $pproduct = $this->pm->get_data('m_manufacturer_product',$where);
  $this->pm->delete_data('m_manufacturer_product',$where);
  $ln2th = count($pproduct);

  for($m = 0; $m < $ln2th; $m++)
    {
    $s2where = array(
      'pid' => $pproduct[$m]['pid']
            );

    $s2pd = $this->pm->get_data('stock',$s2where);
    //$this->pm->delete_data('stock',$s2where);
        
    if($s2pd)
      {
      if($pproduct)
        {
        $t2qnt = ($s2pd[0]['tquantity']+$pproduct[$m]['quantity']);
        $dt2qnt = $s2pd[0]['dtquantity'];
        }
      else
        {
        $t2qnt = $s2pd[0]['tquantity'];
        $dt2qnt = $s2pd[0]['dtquantity'];
        }
      }
    else
      {
      $t2qnt = 0;
      $dt2qnt = 0;
      }

    $stock2info = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $pproduct[$m]['pid'],
      'tquantity'  => $t2qnt,
      'dtquantity' => $dt2qnt,
      'vendorID'  => $info['vendorID'],
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    //$this->pm->insert_data('stock',$stock2info); 
    }

  $p2product = $this->pm->get_data('m_manufacturer_mproduct',$where);
  $this->pm->delete_data('m_manufacturer_mproduct',$where);
  $ln3th = count($p2product);

  for($n = 0; $n < $ln3th; $n++)
    {
    $s3where = array(
      'pid' => $p2product[$n]['pid']
            );

    $s3pd = $this->pm->get_data('stock',$s3where);
    //$this->pm->delete_data('stock',$s3where);
        
    if($s3pd)
      {
      if($p2product)
        {
        $t3qnt = ($s3pd[0]['tquantity']-$p2product[$n]['quantity']);
        $dt3qnt = $s3pd[0]['dtquantity'];
        }
      else
        {
        $t3qnt = $s3pd[0]['tquantity'];
        $dt3qnt = $s3pd[0]['dtquantity'];
        }
      }
    else
      {
      $t3qnt = 0;
      $dt3qnt = 0;
      }

    $stock3info = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $p2product[$n]['pid'],
      'tquantity'  => $t3qnt,
      'dtquantity' => $dt3qnt,
      'vendorID'  => $info['vendorID'],
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    //$this->pm->insert_data('stock',$stock3info); 
    }

  $length = count($info['product']);

  for($i = 0; $i < $length; $i++)
    {
    $spdata = array(
      'mfid'     => $info['mfid'],
      'pid'      => $info['product'][$i],                       
      'quantity' => $info['pices'][$i],
      'vendorID'  => $info['vendorID'],
      'regby'    => $_SESSION['uid']
          );

    $this->pm->insert_data('m_manufacturer_product',$spdata);
    $swhere = array(
      'pid' => $info['product'][$i]
              );

    $stpd = $this->pm->get_data('stock',$swhere);
    //$this->pm->delete_data('stock',$swhere);

    if($stpd)
      {
      $tqnt = $stpd[0]['tquantity']-$info['quantity'][$i];
      $dtqnt = $stpd[0]['dtquantity'];
      }
    else
      {
      $tqnt = '-'.$info['quantity'][$i];
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $info['product'][$i],
      'tquantity'  => $tqnt,
      'dtquantity' => $dtqnt,
      'vendorID'  => $info['vendorID'],
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    //$this->pm->insert_data('stock',$stock); 
    }

  $lnth = count($info['nproduct']);
        
  for($j = 0; $j < $lnth; $j++)
    {
    $pproduct = array(
      'mfid'     => $info['mfid'],
      'pid'      => $info['nproduct'][$j],
      'quantity' => $info['quantity'][$j],
      'vendorID'  => $info['vendorID'],
      'regby'    => $_SESSION['uid']
            );
        //var_dump($purchase_product);            
    $this->pm->insert_data('m_manufacturer_mproduct',$pproduct); 

    $sswhere = array(
      'pid' => $info['product'][$j]
                );

    $sstpd = $this->pm->get_data('stock',$sswhere);
    //$this->pm->delete_data('stock',$sswhere);

    if($sstpd)
      {
      $tsqnt = $info['quantity'][$j]+$sstpd[0]['tquantity'];
      $dtsqnt = $sstpd[0]['dtquantity'];
      }
    else
      {
      $tsqnt = $info['quantity'][$j];
      $dtsqnt = 0;
      }

    $sstock = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $info['nproduct'][$j],
      'tquantity'  => $tsqnt,
      'dtquantity' => $dtsqnt,
      'vendorID'  => $info['vendorID'],
      'regby'      => $_SESSION['uid']
              );
            //var_dump($stock_info);    
    //$this->pm->insert_data('stock',$sstock);                 
    }

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Update Manufacturer Successfully !</h4>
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
  redirect('VManufacturer');
}

public function delete_manufacturer($id)
  {
  $where = array(
    'mfid' => $id
        );
  $result = $this->pm->delete_data('m_manufacturer',$where);
  
  $pproduct = $this->pm->get_data('m_manufacturer_product',$where);
  $this->pm->delete_data('m_manufacturer_product',$where);
  $ln2th = count($pproduct);

  for($m = 0; $m < $ln2th; $m++)
    {
    $s2where = array(
      'pid' => $pproduct[$m]['pid']
            );

    $s2pd = $this->pm->get_data('stock',$s2where);
    //$this->pm->delete_data('stock',$s2where);
        
    if($s2pd)
      {
      if($pproduct)
        {
        $t2qnt = ($s2pd[0]['tquantity']+$pproduct[$m]['quantity']);
        $dt2qnt = $s2pd[0]['dtquantity'];
        }
      else
        {
        $t2qnt = $s2pd[0]['tquantity'];
        $dt2qnt = $s2pd[0]['dtquantity'];
        }
      }
    else
      {
      $t2qnt = 0;
      $dt2qnt = 0;
      }

    $stock2info = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $pproduct[$m]['pid'],
      'tquantity'  => $t2qnt,
      'dtquantity' => $dt2qnt,
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    //$this->pm->insert_data('stock',$stock2info); 
    }

  $p2product = $this->pm->get_data('m_manufacturer_mproduct',$where);
  $this->pm->delete_data('m_manufacturer_mproduct',$where);
  $ln3th = count($p2product);

  for($n = 0; $n < $ln3th; $n++)
    {
    $s3where = array(
      'pid' => $p2product[$n]['pid']
            );

    $s3pd = $this->pm->get_data('stock',$s3where);
    //$this->pm->delete_data('stock',$s3where);
        
    if($s3pd)
      {
      if($p2product)
        {
        $t3qnt = ($s3pd[0]['tquantity']-$p2product[$n]['quantity']);
        $dt3qnt = $s3pd[0]['dtquantity'];
        }
      else
        {
        $t3qnt = $s3pd[0]['tquantity'];
        $dt3qnt = $s3pd[0]['dtquantity'];
        }
      }
    else
      {
      $t3qnt = 0;
      $dt3qnt = 0;
      }

    $stock3info = array(
      'compid'     => $_SESSION['compid'],
      'pid'        => $p2product[$n]['pid'],
      'tquantity'  => $t3qnt,
      'dtquantity' => $dt3qnt,
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    //$this->pm->insert_data('stock',$stock3info); 
    }
  
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Manufacturer delete Successfully !</h4>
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
  redirect('VManufacturer');
}

public function approve_manufacturer($id)
  {
  $data['title'] = 'Manufacturer';

  $where = array(
    'mfid' => $id
        );
  $quotation = $this->pm->get_data('m_manufacturer',$where);
  $data['service'] = $quotation[0];
    //print_r($data['service']);die;
  $field = array(
    'manufacturer_product' => 'm_manufacturer_product.*',
    'products' => 'products.pName,products.pCode,products.warranty',
    'sma_units' => 'sma_units.untName'
            );
  $join = array(
    'products' => 'products.pid = m_manufacturer_product.pid',
    'sma_units' => 'sma_units.untid = products.untid'
            );

  $data['sservice'] = $this->pm->get_data('m_manufacturer_product',$where,$field,$join);
  $mfield = array(
    'manufacturer_mproduct' => 'm_manufacturer_mproduct.*',
    'products' => 'products.pName,products.pCode,products.warranty',
    'sma_units' => 'sma_units.untName'
            );
  $mjoin = array(
    'products' => 'products.pid = m_manufacturer_mproduct.pid',
    'sma_units' => 'sma_units.untid = products.untid'
            );

  $data['mproduct'] = $this->pm->get_data('m_manufacturer_mproduct',$where,$mfield,$mjoin);
 
  $this->load->view('v_manufacturer/approve_manufacturer',$data);
}

public function save_approve_manufacturer()
  {
  $info = $this->input->post();

  $where = array(
    'mfid' => $info['mfid']
        );

  $sale = array(
    'status' => 'Approved',
    'upby'   => $_SESSION['uid']
            );
        //var_dump($sale); exit();
  $manufacturer = $this->pm->get_data('m_manufacturer',$where);
  $result = $this->pm->update_data('m_manufacturer',$sale,$where);
  
  $pproduct = $this->pm->get_data('m_manufacturer_product',$where);
  $this->pm->delete_data('m_manufacturer_product',$where);
  $ln2th = count($pproduct);

  for($m = 0; $m < $ln2th; $m++)
    {
    $s2where = array(
      'compid' => $manufacturer[0]['compid'],
      'pid' => $pproduct[$m]['pid']
            );

    $s2pd = $this->pm->get_data('stock',$s2where);
    $this->pm->delete_data('stock',$s2where);
        
    if($s2pd)
      {
      if($pproduct)
        {
        $t2qnt = ($s2pd[0]['tquantity']+$pproduct[$m]['quantity']);
        $dt2qnt = $s2pd[0]['dtquantity'];
        }
      else
        {
        $t2qnt = $s2pd[0]['tquantity'];
        $dt2qnt = $s2pd[0]['dtquantity'];
        }
      }
    else
      {
      $t2qnt = 0;
      $dt2qnt = 0;
      }

    $stock2info = array(
      'compid'     => $manufacturer[0]['compid'],
      'pid'        => $pproduct[$m]['pid'],
      'tquantity'  => $t2qnt,
      'dtquantity' => $dt2qnt,
      'vendorID'   => $info['vendorID'],
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock2info); 
    }

  $p2product = $this->pm->get_data('m_manufacturer_mproduct',$where);
  $this->pm->delete_data('m_manufacturer_mproduct',$where);
  $ln3th = count($p2product);

  for($n = 0; $n < $ln3th; $n++)
    {
    $s3where = array(
      'compid' => $manufacturer[0]['compid'],
      'pid' => $p2product[$n]['pid']
            );

    $s3pd = $this->pm->get_data('stock',$s3where);
    //$this->pm->delete_data('stock',$s3where);
        
    if($s3pd)
      {
      if($p2product)
        {
        $t3qnt = ($s3pd[0]['tquantity']-$p2product[$n]['quantity']);
        $dt3qnt = $s3pd[0]['dtquantity'];
        }
      else
        {
        $t3qnt = $s3pd[0]['tquantity'];
        $dt3qnt = $s3pd[0]['dtquantity'];
        }
      }
    else
      {
      $t3qnt = 0;
      $dt3qnt = 0;
      }

    $stock3info = array(
      'compid'     => $manufacturer[0]['compid'],
      'pid'        => $p2product[$n]['pid'],
      'tquantity'  => $t3qnt,
      'dtquantity' => $dt3qnt,
      'vendorID'   => $info['vendorID'],
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    //$this->pm->insert_data('stock',$stock3info); 
    }

  $length = count($info['product']);

  for($i = 0; $i < $length; $i++)
    {
    $spdata = array(
      'mfid'     => $info['mfid'],
      'pid'      => $info['product'][$i],                       
      'quantity' => $info['pices'][$i],
      'vendorID' => $info['vendorID'],
      'regby'    => $_SESSION['uid']
          );

    $this->pm->insert_data('m_manufacturer_product',$spdata);
    $swhere = array(
      'compid' => $manufacturer[0]['compid'],
      'pid' => $info['product'][$i]
              );

    $stpd = $this->pm->get_data('stock',$swhere);
    $this->pm->delete_data('stock',$swhere);

    if($stpd)
      {
      $tqnt = $stpd[0]['tquantity']-$info['pices'][$i];
      $dtqnt = $stpd[0]['dtquantity'];
      }
    else
      {
      $tqnt = '-'.$info['pices'][$i];
      $dtqnt = 0;
      }

    $stock = array(
      'compid'     => $manufacturer[0]['compid'],
      'pid'        => $info['product'][$i],
      'tquantity'  => $tqnt,
      'dtquantity' => $dtqnt,
      'vendorID'  => $info['vendorID'],
      'regby'      => $_SESSION['uid']
              );
        //var_dump($stock_info);    
    $this->pm->insert_data('stock',$stock); 
    }

  $lnth = count($info['nproduct']);
        
  for($j = 0; $j < $lnth; $j++)
    {
    $pproduct = array(
      'mfid'     => $info['mfid'],
      'pid'      => $info['nproduct'][$j],
      'quantity' => $info['quantity'][$j],
      'vendorID' => $info['vendorID'],
      'regby'    => $_SESSION['uid']
            );
        //var_dump($purchase_product);            
    $this->pm->insert_data('m_manufacturer_mproduct',$pproduct); 

    $sswhere = array(
      'compid' => $manufacturer[0]['compid'],
      'pid' => $info['product'][$j]
                );

    $sstpd = $this->pm->get_data('stock',$sswhere);
    //$this->pm->delete_data('stock',$sswhere);

    if($sstpd)
      {
      $tsqnt = $info['quantity'][$j]+$sstpd[0]['tquantity'];
      $dtsqnt = $sstpd[0]['dtquantity'];
      }
    else
      {
      $tsqnt = $info['quantity'][$j];
      $dtsqnt = 0;
      }

    $sstock = array(
      'compid'     => $manufacturer[0]['compid'],
      'pid'        => $info['nproduct'][$j],
      'tquantity'  => $tsqnt,
      'dtquantity' => $dtsqnt,
      'vendorID'   => $info['vendorID'],
      'regby'      => $_SESSION['uid']
              );
            //var_dump($stock_info);    
    //$this->pm->insert_data('stock',$sstock);                 
    }

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Manufacturer Approve Successfully !</h4>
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
  redirect('VManufacturer');
}

public function manufacturer_reports()
  {
  $data['title'] = 'Manufacturer Report';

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
      $data['sales'] = $this->pm->get_vdmanufacturer_data($sdate,$edate);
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

      $data['sales'] = $this->pm->get_vmmanufacturer_data($month,$year);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;

      $data['sales'] = $this->pm->get_vymanufacturer_data($year);
      }
    }
  else
    {
    $data['sales'] = $this->pm->get_vmanufacturer_data();
    }

  $this->load->view('v_manufacturer/manufacturer_report',$data);
}


}