<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Category extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}

public function index()
  {
  $data['title'] = 'Category';

  $data['category'] = $this->pm->get_data('categories',false);
  
  $this->load->view('category/category',$data);
}

public function save_category()
  {
  $info = $this->input->post();

  $data = array(
    'compid'  => $_SESSION['compid'],
    'catName' => $info['catName'],          
    'regby'   => $_SESSION['uid']
        );

  $result = $this->pm->insert_data('categories',$data);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Category add Successfully !</h4>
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
  redirect('Category');
}

public function get_category_data()
  {
  $section = $this->pm->get_category_data($_POST['id']);
  $someJSON = json_encode($section);
  echo $someJSON;
}

public function update_category()
  {
  $info = $this->input->post();

  $data = array(
    'compid'  => $_SESSION['compid'],
    'catName' => $info['catName'],
    'status'  => $info['status'],            
    'upby'    => $_SESSION['uid']
        );

  $where = array(
    'catid' => $info['catid']
        );

  $result = $this->pm->update_data('categories',$data,$where);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Category update Successfully !</h4>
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
  redirect('Category');
}

public function delete_category($id)
  {
  $where = array(
    'catid' => $id
        );

  $empu = $this->pm->get_data('products',$where);

  if(!$empu)
    {
    $result = $this->pm->delete_data('categories',$where);

    if($result)
      {
      $sdata = [
        'exception' =>'<div class="alert alert-danger alert-dismissible">
          <h4><i class="icon fa fa-check"></i> Category delete Successfully !</h4>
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
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> All ready add this Category in Product !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Category');
}

public function sub_category_list()
  {
  $data['title'] = 'Sub Category';
  
  $other = array(
    'join' => 'left',
    'order_by' => 'scatid'
        );
  $field = array(
    'sub_category' => 'sub_category.*',
    'categories' => 'categories.catName'
        );
  $join = array(
    'categories' => 'categories.catid = sub_category.catid'
        );
  
  $data['subcategory'] = $this->pm->get_data('sub_category',false,$field,$join,$other);
    
  $data['category'] = $this->pm->get_data('categories',false);
  
  $this->load->view('category/sub_category',$data);
}

public function save_sub_category()
  {
  $info = $this->input->post();

  $data = array(
    'compid'    => $_SESSION['compid'],
    'catid'    => $info['category'],
    'scatName' => $info['scatName'],
    'regby'    => $_SESSION['uid']
        );

  $result = $this->pm->insert_data('sub_category',$data);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Sub Category added Successfully !</h4>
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
  redirect('subCategory');
}

public function get_sub_category_data()
  {
  $section = $this->pm->get_sub_category_data($_POST['id']);
  $someJSON = json_encode($section);
  echo $someJSON;
}

public function update_sub_category()
  {
  $info = $this->input->post();

  $data = array(
    'catid'    => $info['category'],
    'scatName' => $info['scatName'],
    'status'   => $info['status'],            
    'upby'     => $_SESSION['uid']
        );

  $where = array(
    'scatid' => $info['scatid']
        );

  $result = $this->pm->update_data('sub_category',$data,$where);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Sub Category updated Successfully !</h4>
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
  redirect('subCategory');
}

public function delete_sub_category($id)
  {
  $where = array(
    'scatid' => $id
        );

  $result = $this->pm->delete_data('sub_category',$where);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Sub Category deleted Successfully !</h4>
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
  redirect('subCategory');
}

public function product_units()
  {
  $data['title'] = 'Unit';

  $data['unit'] = $this->pm->get_data('sma_units',false);

  $this->load->view('category/product_units',$data);
}

public function save_units()
  {
  $info = $this->input->post();

  $data = array(
    'compid'  => $_SESSION['compid'],
    'untName' => $info['untName'],         
    'regby'   => $_SESSION['uid']
        );

  $result = $this->pm->insert_data('sma_units',$data);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i>Units add Successfully !</h4>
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
  redirect('Unit');
}

public function get_unit_data()
  {
  $section = $this->pm->get_unit_data($_POST['id']);
  $someJSON = json_encode($section);
  echo $someJSON;
}

public function update_units()
  {
  $info = $this->input->post();

  $data = array(
    'compid'  => $_SESSION['compid'],
    'untName' => $info['untName'],
    'status'  => $info['status'],            
    'upby'    => $_SESSION['uid']
        );

  $where = array(
    'untid' => $info['untid']
        );

  $result = $this->pm->update_data('sma_units',$data,$where);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i>Unit update Successfully !</h4>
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
  redirect('Unit');
}

public function delete_units($id)
  {
  $where = array(
    'untid' => $id
        );
  $empu = $this->pm->get_data('products',$where);

  if(!$empu)
    {
    $result = $this->pm->delete_data('sma_units',$where);

    if($result)
      {
      $sdata = [
        'exception' =>'<div class="alert alert-danger alert-dismissible">
          <h4><i class="icon fa fa-check"></i> Unit delete Successfully !</h4>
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
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> All ready add this Unit in Product !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('Unit');
}


public function company_setup()
  {
  $data['title'] = 'Location';
  
  $other = array(
    'join' => 'left',
    'order_by' => 'compid'
        );
  $field = array(
    'company' => 'company.*',
    'com_profile' => 'com_profile.com_name'
        );
  $join = array(
    'com_profile' => 'com_profile.com_pid = company.com_pid'
        );
  $data['company'] = $this->pm->get_data('company',false,$field,$join,$other);
  $data['warehouse'] = $this->pm->get_data('com_profile',false);
  
  $this->load->view('category/company',$data);
}

public function save_company()
  {
  $info = $this->input->post();

  $data = array(
    'compName'    => $info['compName'],
    'com_pid'     => $info['company'],
    'compMobile'  => $info['compMobile'],
    'compEmail'   => $info['compEmail'],
    'compAddress' => $info['compAddress'], 
    'regby'       => $_SESSION['uid']
        );

  $result = $this->pm->insert_data('company',$data);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Location add Successfully !</h4>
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
  redirect('company');
}

public function get_company_data()
  {
  $section = $this->pm->get_company_data($_POST['id']);
  $someJSON = json_encode($section);
  echo $someJSON;
}

public function update_company()
  {
  $info = $this->input->post();

  $data = array(
    'compName'    => $info['compName'],
    'com_pid'     => $info['company'],
    'compMobile'  => $info['compMobile'],
    'compEmail'   => $info['compEmail'],
    'compAddress' => $info['compAddress'],
    'status'      => $info['status'],            
    'upby'        => $_SESSION['uid']
        );

  $where = array(
    'compid' => $info['compid']
        );

  $result = $this->pm->update_data('company',$data,$where);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Location update Successfully !</h4>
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
  redirect('company');
}

public function delete_company($id)
  {
  $where = array(
    'compid' => $id
        );
  $empu = $this->pm->get_data('users',$where);

  if(!$empu)
    {
    $result = $this->pm->delete_data('company',$where);

    if($result)
      {
      $sdata = [
        'exception' =>'<div class="alert alert-danger alert-dismissible">
          <h4><i class="icon fa fa-check"></i> Location delete Successfully !</h4>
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
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> All ready add this Location in User !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('company');
}

public function warehouse_setup()
  {
  $data['title'] = 'Company';

  $data['company'] = $this->pm->get_data('com_profile',false);
  
  $this->load->view('category/warehouse',$data);
}

public function save_warehouse()
  {
  $info = $this->input->post();

  $data = array(
    'com_name'    => $info['com_name'],
    'com_mobile'  => $info['com_mobile'],
    'com_email'   => $info['com_email'],
    'com_address' => $info['com_address'], 
    'regby'       => $_SESSION['uid']
        );

  $result = $this->pm->insert_data('com_profile',$data);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Company add Successfully !</h4>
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
  redirect('warehouse');
}

public function get_warehouse_data()
  {
  $section = $this->pm->get_warehouse_data($_POST['id']);
  $someJSON = json_encode($section);
  echo $someJSON;
}

public function update_warehouse()
  {
  $info = $this->input->post();

  $data = array(
    'com_name'    => $info['com_name'],
    'com_mobile'  => $info['com_mobile'],
    'com_email'   => $info['com_email'],
    'com_address' => $info['com_address'], 
    'status'      => $info['status'],            
    'upby'        => $_SESSION['uid']
        );

  $where = array(
    'com_pid' => $info['com_pid']
        );

  $result = $this->pm->update_data('com_profile',$data,$where);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Company update Successfully !</h4>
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
  redirect('warehouse');
}

public function delete_warehouse($id)
  {
  $where = array(
    'com_pid' => $id
        );
  $empu = $this->pm->get_data('company',$where);

  if(!$empu)
    {
    $result = $this->pm->delete_data('com_profile',$swhere);

    if($result)
      {
      $sdata = [
        'exception' =>'<div class="alert alert-danger alert-dismissible">
          <h4><i class="icon fa fa-check"></i> Company delete Successfully !</h4>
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
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> All ready add this Company in Location !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('warehouse');
}

public function vendor_setup()
  {
  $data['title'] = 'Vendor';

  $data['vendor'] = $this->pm->get_data('vendor',false);
  
  $this->load->view('category/vendor',$data);
}

public function save_vendor()
  {
  $info = $this->input->post();

  $data = array(
    'vName'    => $info['vName'],
    'vMobile'  => $info['vMobile'],
    'vEmail'   => $info['vEmail'],
    'vAddress' => $info['vAddress'], 
    'regby'       => $_SESSION['uid']
        );

  $result = $this->pm->insert_data('vendor',$data);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Company add Successfully !</h4>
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
  redirect('vendor');
}

public function get_vendor_data()
  {
  $section = $this->pm->get_vendor_data($_POST['id']);
  $someJSON = json_encode($section);
  echo $someJSON;
}

public function update_vendor()
  {
  $info = $this->input->post();
//print_r($info); die;
  $data = array(
    'vName'    => $info['vName'],
    'vMobile'  => $info['vMobile'],
    'vEmail'   => $info['vEmail'],
    'vAddress' => $info['vAddress'],
    'status'      => $info['status'],            
    'upby'        => $_SESSION['uid']
        );

  $where = array(
    'vid' => $info['vid']
        );

  $result = $this->pm->update_data('vendor',$data,$where);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Company update Successfully !</h4>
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
  redirect('vendor');
}

public function delete_vendor($id)
  {
  $where = array(
    'vid' => $id
        );
  $empu = $this->pm->get_data('users',$where);

  if(!$empu)
    {
    $result = $this->pm->delete_data('vendor',$where);

    if($result)
      {
      $sdata = [
        'exception' =>'<div class="alert alert-danger alert-dismissible">
          <h4><i class="icon fa fa-check"></i> Company delete Successfully !</h4>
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
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> All ready add this Company in User !</h4>
        </div>'
            ];
    }
  $this->session->set_userdata($sdata);
  redirect('vendor');
}

//////////////////////////////////// book size setup ///////////////////////////
public function book_size()
  {
  $data['title'] = 'Book Size';

  $data['booksize'] = $this->pm->get_data('book_size',false);
  
  $this->load->view('category/bookSize',$data);
}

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
  redirect('BookSize');
}

public function get_book_size_data()
  {
  $section = $this->pm->get_book_size_data($_POST['id']);
  $someJSON = json_encode($section);
  echo $someJSON;
}

public function update_size()
  {
  $info = $this->input->post();

  $data = array(
    'bsName'  => $info['bsName'],
    'status'      => $info['status'],            
    'upby'        => $_SESSION['uid']
        );

  $where = array(
    'bsid' => $info['bsid']
        );

  $result = $this->pm->update_data('book_size',$data,$where);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Book Size updated Successfully !</h4>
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
  redirect('BookSize');
}

public function delete_size($id)
  {
  $where = array(
    'bsid' => $id
        );
//   $empu = $this->pm->get_data('book_size',$where);

//   if(!$empu)
//     {
    $result = $this->pm->delete_data('book_size',$where);

    if($result)
      {
      $sdata = [
        'exception' =>'<div class="alert alert-danger alert-dismissible">
          <h4><i class="icon fa fa-check"></i> Book Size deleted Successfully !</h4>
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
//     }
//   else
//     {
//     $sdata = [
//       'exception' =>'<div class="alert alert-danger alert-dismissible">
//         <h4><i class="icon fa fa-ban"></i> Already added this book size in User !</h4>
//         </div>'
//             ];
//     }
  $this->session->set_userdata($sdata);
  redirect('BookSize');
}

public function save()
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
    'pbAmount'  => $info['pbAmount'],
    'pfAmount'  => $info['pfAmount'],
    'bsPrice'   => $info['bsPrice'],
    'pbProfit'  => $info['pbProfit'],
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



}