<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class R_manufacturer extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}
    
public function index()
  {
  $data['title'] = 'Receive Own Manufacturer'; 
  $other = array(
    'order_by' => 'mfid'
        );
  $data['manufacturer'] = $this->pm->get_data('manufacturer',false,false,false,$other);
  $this->load->view('r_manufacturer/r_manufacturer', $data);
}

public function vendor_manufacturer()
  {
  $data['title'] = 'Receive Vendor Manufacturer'; 
  $other = array(
    'order_by' => 'mfid'
        );
  $data['manufacturer'] = $this->pm->get_data('m_manufacturer',false,false,false,$other);
  $this->load->view('r_manufacturer/r_v_manufacturer', $data);
}

public function others_manufacturer()
  {
  $data['title'] = 'Receive Others Manufacturer'; 
  $other = array(
    'order_by' => 'mfid'
        );
  $data['manufacturer'] = $this->pm->get_data('o_manufacturer',false,false,false,$other);
  $this->load->view('r_manufacturer/r_o_manufacturer', $data);
}
    
public function new_manufacturer() 
  {
  $data['title'] = 'Others Manufacturer';
  $rwhere = array(
    'ptid' => 1
        );
  $fwhere = array(
    'ptid' => 2
        );
  $data['rproduct'] = $this->pm->get_data('products',$rwhere);
  $data['fproduct'] = $this->pm->get_data('products',$fwhere);
  $data['vendor'] = $this->db->get('vendor')->result();

  $this->load->view('r_manufacturer/new_r_manufacturer',$data);
}
        
public function get_own_manufacturer()
  {
  $mType = $this->input->post('m_type');
  $other = array(
    'order_by' => 'mfid'
        );
  if($mType =="Others")
    {
    $manufacturer = $this->pm->get_data('o_manufacturer',false,false,false,$other);
    }
  else if($mType =="Own")
    {
    $manufacturer = $this->pm->get_data('manufacturer',false,false,false,$other); 
    }
  else if($mType =="Vendor")
    {
    $manufacturer = $this->pm->get_data('m_manufacturer',false,false,false,$other);    
    }
  echo json_encode($manufacturer);
}

public function get_manufacturer_details()
  {
  $mType = $this->input->post('m_type');
  $mfid = $this->input->post('mfid');
  
  $where = array(
    'mfid' =>  $mfid
        );
  if($mType =="Others")
    { 
    $quotation = $this->pm->get_data('o_manufacturer',$where);
    $service = $quotation;
    $i = 0;
    $str='';
    foreach($service as $value)
      {
      $id = $value['mfid'];

      $mp = $this->db->select('o_manufacturer_mproduct.quantity,o_manufacturer_mproduct.pid,products.pName,products.pCode')
                  ->from('o_manufacturer_mproduct')
                  ->join('products','products.pid = o_manufacturer_mproduct.pid','left')
                  ->where('mfid',$id)
                  ->get()
                  ->result();

      $mnp = $this->db->select('o_manufacturer_product.quantity,o_manufacturer_product.pid,products.pName,products.pCode')
                  ->from('o_manufacturer_product')
                  ->join('products','products.pid = o_manufacturer_product.pid','left')
                  ->where('mfid',$id)
                  ->get()
                  ->result();
                 // print_r($mp);die;
                        
      $str.="<tr>";
      $str.= "<td><table>";
      foreach($mnp as $p){
        $str.="<tr><td>";
        $str.= $p->pName."-".$p->pCode;
        $str.= "</td></tr>";
        }
      $str.= "</td></table><td><table>";
      foreach($mnp as $p){
        $str.="<tr><td>";
        $str.= $p->quantity;
        $str.= "</td></tr>";
        }
      $str.= "</td></table><td> <table>";
        foreach($mnp as $p){
        $str.="<tr><td><input type='number' name='cItem[]' class='form-control'><input type='hidden' name='ppid[]' value='".$p->pid."' class='form-control'></td></tr>";
        }
      $str.= "</td></table><td> <table>";
      foreach($mp as $p){
        $str.="<tr><td>";
        $str.= $p->pName."-".$p->pCode;
        $str.= "</td></tr>";
        }
                    $str.= "</td></table><td><table>";
                        foreach($mp as $p){
                            $str.="<tr><td>";
                            $str.= $p->quantity;
                            $str.= "</td></tr>";
                        }
                    $str.= "</td></table><td><table>";
                        foreach($mp as $p){
                            $str.="<tr><td><input type='number' name='rItem[]' class='form-control'><input type='hidden' name='mpid[]' value='".$p->pid."' class='form-control'></td></tr>";
                        }
                    $str.= "</td></table>";
                    $str.= "</tr>";
                    }
            }elseif($mType =="Own"){
                $quotation = $this->pm->get_data('manufacturer',$where);
                $service = $quotation;
                 $i = 0;
                 $str='';
                  foreach($service as $value)
                    {
                        
                        $id = $value['mfid'];
    
                        $mp = $this->db->select('manufacturer_mproduct.quantity,manufacturer_mproduct.pid,products.pName,products.pCode')
                                      ->from('manufacturer_mproduct')
                                      ->join('products','products.pid = manufacturer_mproduct.pid','left')
                                      ->where('mfid',$id)
                                      ->get()
                                      ->result();
                       
    
                        $mnp = $this->db->select('manufacturer_product.quantity,manufacturer_product.pid,products.pName,products.pCode')
                                      ->from('manufacturer_product')
                                      ->join('products','products.pid = manufacturer_product.pid','left')
                                      ->where('mfid',$id)
                                      ->get()
                                      ->result();
                                     // print_r($mp);die;
                        
                    $str.="<tr>";
                    $str.= "<td><table>";
                    foreach($mnp as $p){
                        $str.="<tr><td>";
                        $str.= $p->pName."-".$p->pCode;
                        $str.= "</td></tr>";
                    }
                    $str.= "</td></table><td><table>";
                        foreach($mnp as $p){
                             $str.="<tr><td>";
                            $str.= $p->quantity;
                            $str.= "</td></tr>";
                        }
                    $str.= "</td></table><td> <table>";
                        foreach($mnp as $p){
                            $str.="<tr><td><input type='number' name='cItem[]' class='form-control'><input type='hidden' name='ppid[]' value='".$p->pid."' class='form-control'></td></tr>";
                        }
                    $str.= "</td></table><td> <table>";
                    foreach($mp as $p){
                         $str.="<tr><td>";
                         $str.= $p->pName."-".$p->pCode;
                         $str.= "</td></tr>";
                    }
                    $str.= "</td></table><td><table>";
                        foreach($mp as $p){
                            $str.="<tr><td>";
                            $str.= $p->quantity;
                            $str.= "</td></tr>";
                        }
                    $str.= "</td></table><td><table>";
                        foreach($mp as $p){
                            $str.="<tr><td><input type='number' name='rItem[]' class='form-control'><input type='hidden' name='mpid[]' value='".$p->pid."' class='form-control'></td></tr>";
                        }
                    $str.= "</td></table>";
                    $str.= "</tr>";
                    }
            }elseif($mType =="Vendor"){
                $quotation = $this->pm->get_data('m_manufacturer',$where); 
                $service = $quotation;
                 $i = 0;
                 $str='';
                  foreach($service as $value)
                    {
                        
                        $id = $value['mfid'];
    
                        $mp = $this->db->select('m_manufacturer_mproduct.quantity,m_manufacturer_mproduct.pid,products.pName,products.pCode')
                                      ->from('m_manufacturer_mproduct')
                                      ->join('products','products.pid = m_manufacturer_mproduct.pid','left')
                                      ->where('mfid',$id)
                                      ->get()
                                      ->result();
                       
    
                        $mnp = $this->db->select('m_manufacturer_product.quantity,m_manufacturer_product.pid,products.pName,products.pCode')
                                      ->from('m_manufacturer_product')
                                      ->join('products','products.pid = m_manufacturer_product.pid','left')
                                      ->where('mfid',$id)
                                      ->get()
                                      ->result();
                                     // print_r($mp);die;
                        
                    $str.="<tr>";
                    $str.= "<td><table>";
                    foreach($mnp as $p){
                        $str.="<tr><td>";
                        $str.= $p->pName."-".$p->pCode;
                        $str.= "</td></tr>";
                    }
                    $str.= "</td></table><td><table>";
                        foreach($mnp as $p){
                             $str.="<tr><td>";
                            $str.= $p->quantity;
                            $str.= "</td></tr>";
                        }
                    $str.= "</td></table><td> <table>";
                        foreach($mnp as $p){
                            $str.="<tr><td><input type='number' name='cItem[]' class='form-control'><input type='hidden' name='ppid[]' value='".$p->pid."' class='form-control'></td></tr>";
                        }
                    $str.= "</td></table><td> <table>";
                    foreach($mp as $p){
                         $str.="<tr><td>";
                         $str.= $p->pName."-".$p->pCode;
                         $str.= "</td></tr>";
                    }
                    $str.= "</td></table><td><table>";
                        foreach($mp as $p){
                            $str.="<tr><td>";
                            $str.= $p->quantity;
                            $str.= "</td></tr>";
                        }
                    $str.= "</td></table><td><table>";
                        foreach($mp as $p){
                            $str.="<tr><td><input type='number' name='rItem[]' class='form-control'><input type='hidden' name='mpid[]' value='".$p->pid."' class='form-control'></td></tr>";
                        }
                    $str.= "</td></table>";
                    $str.= "</tr>";
                    }
            }
  echo json_encode($str);
}
    
public function save()
    {
      $info = $this->input->post();
        if($info['mType'] == "Own"){
            
              $where = array(
                'mfid' => $info['mfid']
                    );
            
              $sale = array(
                'r_date'  => date('Y-m-d', strtotime($info['date'])),
                'r_note'   => $info['note'], 
                'r_by'  => $_SESSION['uid']
                        );
              $result = $this->pm->update_data('manufacturer',$sale,$where);
              $ln2th = count($info['ppid']);
            
              for($m = 0; $m < $ln2th; $m++)
                {
            
                $stock2info = array(
                  'c_item' => $info['cItem'][$m],
                 );
                       
                $this->db->where('pid', $info['ppid'][$m])->where('mfid', $info['mfid'])->update('manufacturer_product', $stock2info); 
                }
            
             
              $ln3th = count($info['mpid']);
            
              for($n = 0; $n < $ln3th; $n++)
                {
                $s3where = array(
                   'r_item'        => $info['rItem'][$n],
                        );
            
                $this->db->where('pid', $info['mpid'][$n])->where('mfid', $info['mfid'])->update('manufacturer_mproduct', $s3where); 
                    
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
              redirect('RManufacturer');
        }
        if($info['mType'] == "Vendor"){
            
              $where = array(
                'mfid' => $info['mfid']
                    );
            
              $sale = array(
                'r_date'  => date('Y-m-d', strtotime($info['date'])),
                'r_note'   => $info['note'], 
                'r_by'  => $_SESSION['uid']
                        );
              $result = $this->pm->update_data('m_manufacturer',$sale,$where);
              $ln2th = count($info['ppid']);
            
              for($m = 0; $m < $ln2th; $m++)
                {
            
                $stock2info = array(
                  'c_item'        => $info['cItem'][$m],
                 );
                       
                $this->db->where('pid', $info['ppid'][$m])->where('mfid', $info['mfid'])->update('m_manufacturer_product', $stock2info); 
                }
            
             
              $ln3th = count($info['mpid']);
            
              for($n = 0; $n < $ln3th; $n++)
                {
                $s3where = array(
                   'r_item'        => $info['rItem'][$n],
                        );
            
                $this->db->where('pid', $info['mpid'][$n])->where('mfid', $info['mfid'])->update('m_manufacturer_mproduct', $s3where); 
                    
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
              redirect('R_manufacturer/vendor_manufacturer');
        }
        if($info['mType'] == "Others"){
            
              $where = array(
                'mfid' => $info['mfid']
                    );
            
              $sale = array(
                'r_date'  => date('Y-m-d', strtotime($info['date'])),
                'r_note'   => $info['note'], 
                'r_by'  => $_SESSION['uid']
                        );
              $result = $this->pm->update_data('o_manufacturer',$sale,$where);
              $ln2th = count($info['ppid']);
            
              for($m = 0; $m < $ln2th; $m++)
                {
            
                $stock2info = array(
                  'c_item'        => $info['cItem'][$m],
                 );
                       
                $this->db->where('pid', $info['ppid'][$m])->where('mfid', $info['mfid'])->update('o_manufacturer_product', $stock2info); 
                }
            
             
              $ln3th = count($info['mpid']);
            
              for($n = 0; $n < $ln3th; $n++)
                {
                $s3where = array(
                   'r_item'        => $info['rItem'][$n],
                        );
            
                $this->db->where('pid', $info['mpid'][$n])->where('mfid', $info['mfid'])->update('o_manufacturer_mproduct', $s3where); 
                    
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
              redirect('R_manufacturer/others_manufacturer');
        }
}

public function status($id, $tes)
    {
        if($tes==3){
           $where = array(
                'mfid' => $id
                    );
            
              $sale = array(
                's_date'  => date('Y-m-d'),
                'status'   => 'stop', 
                's_by'  => $_SESSION['uid']
                        );
              $result = $this->pm->update_data('o_manufacturer',$sale,$where); 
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
              redirect('R_manufacturer/others_manufacturer');
        }elseif($tes==2){
            $where = array(
                'mfid' => $id
                    );
            
              $sale = array(
                's_date'  => date('Y-m-d'),
                'status'   => 'stop', 
                's_by'  => $_SESSION['uid']
                        );
              $result = $this->pm->update_data('m_manufacturer',$sale,$where); 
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
              redirect('R_manufacturer/vendor_manufacturer');
        }
        
    }

public function viewRManufacturer($id, $tes) 
  {
       if($tes==1){
           $data['title'] = 'Own Manufacturer';

          $where = array(
            'mfid' => $id
                );
          $quotation = $this->pm->get_data('manufacturer',$where);
          
          $data['service'] = $quotation[0];
        //print_r($data['service']);die;
          $field = array(
            'manufacturer_product' => 'manufacturer_product.*',
            'products' => 'products.pName,products.pCode,products.warranty',
            'sma_units' => 'sma_units.untName'
                    );
          $join = array(
            'products' => 'products.pid = manufacturer_product.pid',
            'sma_units' => 'sma_units.untid = products.untid'
                    );
        
          $data['sservice'] = $this->pm->get_data('manufacturer_product',$where,$field,$join);
          $mfield = array(
            'manufacturer_mproduct' => 'manufacturer_mproduct.*',
            'products' => 'products.pName,products.pCode,products.warranty',
            'sma_units' => 'sma_units.untName'
                    );
          $mjoin = array(
            'products' => 'products.pid = manufacturer_mproduct.pid',
            'sma_units' => 'sma_units.untid = products.untid'
                    );
        
          $data['mproduct'] = $this->pm->get_data('manufacturer_mproduct',$where,$mfield,$mjoin);
          
          $data['company'] = $this->pm->company_details();
       }elseif($tes==2){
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
       }elseif($tes==3){
            $data['title'] = 'Others Manufacturer';
            
              $where = array(
                'mfid' => $id
                    );
              $quotation = $this->pm->get_data('o_manufacturer',$where);
              
              $data['service'] = $quotation[0];
            //print_r($data['service']);die;
              $field = array(
                'manufacturer_product' => 'o_manufacturer_product.*',
                'products' => 'products.pName,products.pCode,products.warranty',
                'sma_units' => 'sma_units.untName'
                        );
              $join = array(
                'products' => 'products.pid = o_manufacturer_product.pid',
                'sma_units' => 'sma_units.untid = products.untid'
                        );
            
              $data['sservice'] = $this->pm->get_data('o_manufacturer_product',$where,$field,$join);
              $mfield = array(
                'manufacturer_mproduct' => 'o_manufacturer_mproduct.*',
                'products' => 'products.pName,products.pCode,products.warranty',
                'sma_units' => 'sma_units.untName'
                        );
              $mjoin = array(
                'products' => 'products.pid = o_manufacturer_mproduct.pid',
                'sma_units' => 'sma_units.untid = products.untid'
                        );
            
              $data['mproduct'] = $this->pm->get_data('o_manufacturer_mproduct',$where,$mfield,$mjoin);
              
              $data['company'] = $this->pm->company_details();
             
       }
 
  
  $this->load->view('r_manufacturer/view_r_manufacturer',$data);
  }

public function editRManufacturer($id, $tes)
  {
    if($tes == 1){
      $data['title'] = 'Own';
      $where = array(
        'mfid' => $id
            );
      $quotation = $this->pm->get_data('manufacturer',$where);
      $data['service'] = $quotation[0];
    }elseif($tes == 2){
       $data['title'] = 'Vendor';
      $where = array(
        'mfid' => $id
            );
      $quotation = $this->pm->get_data('m_manufacturer',$where);
      $data['service'] = $quotation[0];  
    }elseif($tes == 3){
         $data['title'] = 'Others';
      $where = array(
        'mfid' => $id
            );
      $quotation = $this->pm->get_data('o_manufacturer',$where);
      $data['service'] = $quotation[0];   
    }
  
  $this->load->view('r_manufacturer/edit_r_manufacturer',$data);  
}

public function delete($id, $tes)
    {
      $value = 0;
        if($tes == 1){
            
              $where = array(
                'mfid' => $id
                    );
            
              $sale = array(
                'r_date'  => NULL,
                'r_note'   => NULL, 
                'r_by'  => $_SESSION['uid']
                        );
              $result = $this->pm->update_data('manufacturer',$sale,$where);
              $info_pro = $this->db->where('mfid',$id)->get('manufacturer_product')->result();
              $info_mpro = $this->db->where('mfid',$id)->get('manufacturer_product')->result();
              $ln2th = count($info_pro);
            
              for($m = 0; $m < $ln2th; $m++)
                {
            
                $stock2info = array(
                  'c_item' => $value,
                 );
                       
                $this->db->where('mfid', $id)->update('manufacturer_product', $stock2info); 
                }
            
             
              $ln3th = count($info_mpro);
            
              for($n = 0; $n < $ln3th; $n++)
                {
                $s3where = array(
                   'r_item'        => $value,
                        );
            
                $this->db->where('mfid', $id)->update('manufacturer_mproduct', $s3where); 
                    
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
              redirect('RManufacturer');
        }
        if($tes == 2){
            
              $where = array(
                'mfid' => $id
                    );
            
              $sale = array(
                'r_date'  => null,
                'r_note'   => null, 
                'r_by'  => $_SESSION['uid']
                        );
              $result = $this->pm->update_data('m_manufacturer',$sale,$where);
              $info_pro = $this->db->where('mfid',$id)->get('m_manufacturer_product')->result();
              $info_mpro = $this->db->where('mfid',$id)->get('m_manufacturer_product')->result();
              $ln2th = count($info_pro);
            
              for($m = 0; $m < $ln2th; $m++)
                {
            
                $stock2info = array(
                  'c_item'        => 0,
                 );
                       
                $this->db->where('mfid', $id)->update('m_manufacturer_product', $stock2info); 
                }
            
             
              $ln3th = count($info_mpro);
            
              for($n = 0; $n < $ln3th; $n++)
                {
                $s3where = array(
                   'r_item'        => 0,
                        );
            
                $this->db->where('mfid', $id)->update('m_manufacturer_mproduct', $s3where); 
                    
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
              redirect('R_manufacturer/vendor_manufacturer');
        }
        if($tes == 3){
            
              $where = array(
                'mfid' => $id
                    );
            
              $sale = array(
                'r_date'  => null,
                'r_note'   => null, 
                'r_by'  => $_SESSION['uid']
                        );
              $result = $this->pm->update_data('o_manufacturer',$sale,$where);
              $info_pro = $this->db->where('mfid',$id)->get('o_manufacturer_product')->result();
              $info_mpro = $this->db->where('mfid',$id)->get('o_manufacturer_product')->result();
              $ln2th = count($info_pro);
            
              for($m = 0; $m < $ln2th; $m++)
                {
            
                $stock2info = array(
                  'c_item'        => 0,
                 );
                       
                $this->db->where('mfid', $id)->update('o_manufacturer_product', $stock2info); 
                }
            
             
              $ln3th = count($info_mpro);
            
              for($n = 0; $n < $ln3th; $n++)
                {
                $s3where = array(
                   'r_item'        => 0,
                        );
            
                $this->db->where('mfid', $id)->update('o_manufacturer_mproduct', $s3where); 
                    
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
              redirect('R_manufacturer/others_manufacturer');
        }
    }

}