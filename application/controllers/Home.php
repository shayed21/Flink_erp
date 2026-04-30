<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Home extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model",'pm');       
  $this->checkPermission();
}

        ################################################
        #   /* Pages  start*/                          #
        ################################################

public function index()
  {
  $data['title'] = 'Dashboard';

  // Always show the latest company info (do not rely only on session)
  $data['company'] = $this->pm->company_details();

  $data['sale'] = $this->pm->today_sales_amount();
  $data['purchase'] = $this->pm->today_purchases_amount();
  $data['voucher'] = $this->pm->today_cvoucher_amount();
  
  $data['tsale'] = $this->pm->total_sales_amount();
  $data['tpurchase'] = $this->pm->total_purchases_amount();
  $data['sreturn'] = $this->pm->total_sreturns_amount();
  $data['preturn'] = $this->pm->total_preturns_amount();
  $data['stock'] = $this->pm->total_stock();
  $data['customer'] = $this->pm->total_customer();
  $data['supplier'] = $this->pm->total_supplier();
  $data['products_count'] = $this->pm->count_all('products');
  $data['sales_count'] = $this->pm->count_all('sales');
  $data['purchase_count'] = $this->pm->count_all('purchase');
  $data['users_count'] = $this->pm->count_all('users');
  
  // best sale part
  $data['sales'] = $this->pm->get_top_sales_product_data();

  // charts (real data)
  $data['sp_30'] = $this->pm->dashboard_last_n_days_sales_purchase(30);
  $data['sp_6m'] = $this->pm->dashboard_last_n_months_sales_purchase(6);
  $data['sales_weekday'] = $this->pm->dashboard_sales_weekday_breakdown(30);
    
  $this->load->view('home',$data);
}

public function setting_pages()
  {
  $data['title'] = 'Setting';

  $data['category'] = $this->pm->total_category();
  $data['scategory'] = $this->pm->total_scategory();
  $data['size'] = $this->pm->total_size();
  $data['unit'] = $this->pm->total_unit();
  $data['utype'] = $this->pm->total_user_type();
  $data['warehouse'] = $this->pm->total_company();
  $data['department'] = $this->pm->count_all('department');
  $data['designation'] = $this->pm->count_all('designation');
  $data['company'] = $this->pm->count_all('com_profile');
  
  $this->load->view('setting_pages',$data);
}

public function user_reports_pages()
  {
  $data['title'] = 'User Reports';

  $data['sale'] = $this->pm->today_sales_amount();
  $data['purchase'] = $this->pm->today_purchases_amount();
  $data['voucher'] = $this->pm->today_cvoucher_amount();
  //$data['service'] = $this->pm->total_service_amount();
  $data['stock'] = $this->pm->total_stock();
  $data['employee'] = $this->pm->count_all('employees');
  $data['customer'] = $this->pm->total_customer();
  $data['supplier'] = $this->pm->total_supplier();
  
  $this->load->view('report_settings',$data);
}

public function profile() 
  {
  $data['title'] = 'User Profile';

  $data['user'] = $this->pm->get_profile_data();
  
  $this->load->view('profile',$data);
}  

public function profile_update()
  {
  $config['upload_path'] = './upload/users/';
  $config['allowed_types'] = 'gif|jpg|png|jpeg|JPEG|JPG|PNG';
  $config['max_size'] = 0;
  $config['max_width'] = 0;
  $config['max_height'] = 0;

  $this->load->library('upload', $config);
  $this->upload->initialize($config);
  if($this->upload->do_upload('user_photo'))
    {
    $img = $this->upload->data('file_name');
    }
  else
    {
    $img = '';
    }

  $data = array('photo' =>  $img);
  $where = array('uid' => $this->input->post('uid'));
  $result = $this->pm->update_data('users',$data,$where);

  redirect('myProfile');
}

public function company_profile()
  {
  $data['title'] = 'Profile';
  $data['company'] = $this->pm->company_details();
  
  $this->load->view('company_profile',$data);
}

private function ensure_company_bank_fields()
  {
  $bankFields = [
    'bank_account_name' => "ALTER TABLE `com_profile` ADD `bank_account_name` VARCHAR(150) DEFAULT NULL AFTER `com_simg`",
    'bank_account_no'   => "ALTER TABLE `com_profile` ADD `bank_account_no` VARCHAR(100) DEFAULT NULL AFTER `bank_account_name`",
    'bank_branch'       => "ALTER TABLE `com_profile` ADD `bank_branch` VARCHAR(150) DEFAULT NULL AFTER `bank_account_no`",
    'bank_routing'      => "ALTER TABLE `com_profile` ADD `bank_routing` VARCHAR(100) DEFAULT NULL AFTER `bank_branch`"
  ];

  foreach($bankFields as $field => $sql)
    {
    if(!$this->db->field_exists($field,'com_profile'))
      {
      $this->db->query($sql);
      }
    }
}


public function save_company_profile()
  {
  $this->ensure_company_bank_fields();

  $info = $this->input->post();
      //var_dump('hello'); exit();
  $config['upload_path'] = './upload/company/';
  $config['allowed_types'] = 'gif|jpg|png|jpeg|JPEG|JPG|PNG';
  $config['max_size'] = 0;
  $config['max_width'] = 0;
  $config['max_height'] = 0;

  $this->load->library('upload',$config);
  $this->upload->initialize($config);
  
  $store = $this->db->select('compid,com_logo,com_simg')
                  ->from('com_profile')
                  ->where('com_pid',1)
                  ->get()
                  ->row();
                    
  if($this->upload->do_upload('userfile'))
    {
    $limg = $this->upload->data('file_name');
    }
  else
    {
    if($store)
      {
      $limg = $store->com_logo;
      }
    else
      {
      $limg = '';
      }
    } 

  if($this->upload->do_upload('signaturefile'))
    {
    $simg = $this->upload->data('file_name');
    }
  else
    {
    if($store)
      {
      $simg = $store->com_simg;
      }
    else
      {
      $simg = '';
      }
    }  

  $comp = [
    'com_name'    => $info['com_name'],
    'com_mobile'  => $info['com_mobile'],
    'com_address' => $info['com_address'],
    'com_email'   => $info['com_email'],
    'com_web'     => $info['com_web'],
    'com_vat'     => $info['com_vat'],
    'com_fab'     => $info['com_fab'],
    'com_logo'    => $limg,
    'com_simg'    => $simg,
    'bank_account_name' => isset($info['bank_account_name']) ? $info['bank_account_name'] : '',
    'bank_account_no'   => isset($info['bank_account_no']) ? $info['bank_account_no'] : '',
    'bank_branch'       => isset($info['bank_branch']) ? $info['bank_branch'] : '',
    'bank_routing'      => isset($info['bank_routing']) ? $info['bank_routing'] : '',
    'com_balance' => $info['balance'],
    'equipment'   => $info['equipment'],
    'regby'       => $_SESSION['uid']
          ];
        //var_dump($info); exit();
    
  if($store)
    {
    $where = array(
      'com_pid' => 1
          );

    $result = $this->pm->update_data('com_profile',$comp,$where);
    }
  else
    {
    $result = $this->pm->insert_data('com_profile',$comp);
    }

//   $cwhere = array(
//     'compid' => 1,

//           );
//   $cdata = [
//     'balance' => $info['balance'],
//     'upby'    => $_SESSION['uid']
//           ];
//   $this->pm->update_data('cash',$cdata,$cwhere);

    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Company Profile Setting Successfully !</h4>
        </div>'
            ];

    // Keep session company name in sync after update
    if (isset($info['com_name']) && $info['com_name'] !== '')
      {
      $this->session->set_userdata(['compname' => $info['com_name']]);
      $_SESSION['compname'] = $info['com_name'];
      }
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
  redirect('Dashboard');
}

public function account_setting()
  {
  $data['title'] = 'Account Setting';
    
  $this->load->view('accountSetting',$data);
}

public function save_account_setting()
  {
  $cpassword = $this->input->post('cpassword');
  $password  = $this->input->post('password');
  $npassword = $this->input->post('npassword');

  if ($password == $npassword)
    {
    $cpc = $this->pm->current_password_check($cpassword);
    //var_dump($fpe); exit();
    if($cpc)
      {
      $empdata = [
        'password' => $password,
        'upby'     => $_SESSION['uid']
            ];

      $where = [
        'uid' => $_SESSION['uid']
            ];   
            
      $result = $this->pm->update_data('users',$empdata,$where);

      if($result)
        {
        $sdata = [
          'exception' => '<div class="alert alert-primary alert-dismissible">
            <h4><i class="icon fa fa-check"></i> Password is changed successfully. !</h4>
            </div>'
                ]; 

        $this->session->set_userdata($sdata);
        redirect('Home');
         }
      else
        {
        $sdata = [
          'exception' => '<div class="alert alert-danger alert-dismissible">
            <h4><i class="icon fa fa-check"></i> Something is worng. Check !</h4>
            </div>'
                ]; 

        $this->session->set_userdata($sdata);
        redirect('aSetting');
        }
      }
    else
      {
      $sdata = [
        'exception' => '<div class="alert alert-danger alert-dismissible">
          <h4><i class="icon fa fa-check"></i> Can not mass previous Password !</h4>
          </div>'
              ]; 

      $this->session->set_userdata($sdata);
      redirect('aSetting');
      }
    }
  else
    {
    $sdata = [
      'exception' => '<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Confirm Your Password !</h4>
        </div>'
            ]; 

    $this->session->set_userdata($sdata);
    redirect('aSetting');
    }
}


        ################################################
        #   /* Pages  end*/                            #
        ################################################
}
