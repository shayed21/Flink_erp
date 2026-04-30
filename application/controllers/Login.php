<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Login extends CI_Controller {

	/**
	 * UTF-8 object
	 *
	 * @var	object
	 */
	public $utf8;

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model",'pm');
}

        ################################################
        #   /* Pages  start*/                          #
        ################################################

public function index()
  {
  $data['title'] = 'Sign In';
  $data['company'] = $this->pm->company_details();
        
  $this->load->view('login',$data);
}

public function login_process()
  {
  $info = $this->input->post();

  $uname = $info['username'];
  if(is_numeric($uname))
    {     
    $where = array(
      'mobile'   => $info['username'],
      'status'   => 'Active',
      'password' => $info['password']
            );
    }
  else
    {
    $where = array(
      'email'    => $info['username'],
      'status'   => 'Active',
      'password' => $info['password']
            );
    }
     //var_dump($where); //exit();
  $user_data = $this->pm->get_data('users',$where);
    //var_dump($user_data); exit();
  if($user_data)
    {
    $udata = [
      'uid'      => $user_data[0]['uid'],
      'name'     => $user_data[0]['name'],
      'compname' => $user_data[0]['compname'],
      'email'    => $user_data[0]['email'],
      'role'     => $user_data[0]['userrole'],
      'compid'   => $user_data[0]['compid'],
      'empid'    => $user_data[0]['empid']
              ];
        //var_dump($udata); exit();
    $this->session->set_userdata($udata);

    $pwhere = array(
      'utype' => $user_data[0]['userrole']
          );

    $master = $this->pm->get_data('tbl_user_m_permission',$pwhere);
    $page = $this->pm->get_data('tbl_user_p_permission',$pwhere);
    $function = $this->pm->get_data('tbl_user_f_permission',$pwhere);
        //var_dump($paccess); exit();
    if($page)
      {
      $mdata = [
        'inventory'    => $master[0]['inventory'],
        'requisition'  => $master[0]['requisition'],
        'manufacturer' => $master[0]['manufacturer'],
        'voucher'      => $master[0]['voucher'],
        'accounting'   => $master[0]['accounting'],
        'users'        => $master[0]['users'],
        'payroll'      => $master[0]['payroll'],
        'reports'      => $master[0]['reports'],
        'settings'     => $master[0]['settings'],
        'workschedule' => $master[0]['workschedule'],
        'access_setup' => $master[0]['access_setup'],
                        ];
                        
      $pdata = [
        'product'           => $page[0]['product'],
        'service'           => $page[0]['service'],
        'purchase'          => $page[0]['purchase'],
        'sales'             => $page[0]['sales'],
        'possale'           => $page[0]['possale'],
        'sreturn'           => $page[0]['sreturn'],
        'preturn'           => $page[0]['preturn'],
        'costing'           => $page[0]['costing'],
        'rmrequisition'     => $page[0]['rmrequisition'],
        'rmdelivery'        => $page[0]['rmdelivery'],
        'fgrequisition'     => $page[0]['fgrequisition'],
        'fgdelivery'        => $page[0]['fgdelivery'],
        'omanufacturer'     => $page[0]['omanufacturer'],
        'vmanufacturer'     => $page[0]['vmanufacturer'],
        'otmanufacturer'    => $page[0]['otmanufacturer'],
        'vendor'            => $page[0]['vendor'],
        'rmanufacturer'     => $page[0]['rmanufacturer'],
        'rvoucher'          => $page[0]['rvoucher'],
        'pvoucher'          => $page[0]['pvoucher'],
        'cvoucher'          => $page[0]['cvoucher'],
        'jvoucher'          => $page[0]['jvoucher'],
        'groups'            => $page[0]['groups'],
        'ledgers'           => $page[0]['ledgers'],
        'particulars'       => $page[0]['particulars'],
        'chart_account'     => $page[0]['chart_account'],
        'balance_sheet'     => $page[0]['balance_sheet'],
        'profit_account'    => $page[0]['profit_account'],
        'trail_balance'     => $page[0]['trail_balance'],
        'general_ledger'    => $page[0]['general_ledger'],
        'voucher_ledger'    => $page[0]['voucher_ledger'],
        'employee'          => $page[0]['employee'],
        'user'              => $page[0]['user'],
        'salarystructure'   => $page[0]['salarystructure'],
        'emp_payment'       => $page[0]['emp_payment'],
        'emp_attendance'    => $page[0]['emp_attendance'],
        'leave_day'         => $page[0]['leave_day'],
        'leave_apply'       => $page[0]['leave_apply'],
        'leave_list'        => $page[0]['leave_list'],
        'festival_bonus'    => $page[0]['festival_bonus'],
        'performance_bonus' => $page[0]['performance_bonus'],
        'working_day'       => $page[0]['working_day'],
        'office_time'       => $page[0]['office_time'],
        'sales_report'      => $page[0]['sales_report'],
        'purchase_report'   => $page[0]['purchase_report'],
        'journal_report'    => $page[0]['journal_report'],
        'stock_report'      => $page[0]['stock_report'],
        'damage_report'     => $page[0]['damage_report'],
        'closing_inventory' => $page[0]['closing_inventory'],
        'straight_report'   => $page[0]['straight_report'],
        'reducing_report'   => $page[0]['reducing_report'],
        'equity_report'     => $page[0]['equity_report'],
        'attendance_report' => $page[0]['attendance_report'],
        'emp_pay_report'    => $page[0]['emp_pay_report'],
        'saletype_report'   => $page[0]['saletype_report'],
        'bestsale_report'   => $page[0]['bestsale_report'],
        'itemsale_report'   => $page[0]['itemsale_report'],
        'alert_report'      => $page[0]['alert_report'],
        'category'          => $page[0]['category'],
        'sub_category'      => $page[0]['sub_category'],
        'units'             => $page[0]['units'],
        'user_type'         => $page[0]['user_type'],
        'location'          => $page[0]['location'],
        'department'        => $page[0]['department'],
        'designation'       => $page[0]['designation'],
        'book_size'         => $page[0]['book_size'],
        'warehouse'         => $page[0]['warehouse'],
        'comprofile'        => $page[0]['comprofile'],
        'squotation'        => $page[0]['squotation'],
        'schedule'          => $page[0]['schedule'],
                        ];

      $fdata = [
        'new_product'        => $function[0]['new_product'],
        'edit_product'       => $function[0]['edit_product'],
        'delete_product'     => $function[0]['delete_product'],
        'store_product'      => $function[0]['store_product'],
        'new_service'        => $function[0]['new_service'],
        'edit_service'       => $function[0]['edit_service'],
        'delete_service'     => $function[0]['delete_service'],
        'all_purchase'       => $function[0]['all_purchase'],
        'new_purchase'       => $function[0]['new_purchase'],
        'edit_purchase'      => $function[0]['edit_purchase'],
        'delete_purchase'    => $function[0]['delete_purchase'],
        'approve_purchase'   => $function[0]['approve_purchase'],
        'all_sale'           => $function[0]['all_sale'],
        'new_sale'           => $function[0]['new_sale'],
        'edit_sale'          => $function[0]['edit_sale'],
        'delete_sale'        => $function[0]['delete_sale'],
        'approve_sale'       => $function[0]['approve_sale'],
        'all_sreturn'        => $function[0]['all_sreturn'],
        'new_sreturn'        => $function[0]['new_sreturn'],
        'edit_sreturn'       => $function[0]['edit_sreturn'],
        'delete_sreturn'     => $function[0]['delete_sreturn'],
        'all_preturn'        => $function[0]['all_preturn'],
        'new_preturn'        => $function[0]['new_preturn'],
        'edit_preturn'       => $function[0]['edit_preturn'],
        'delete_preturn'     => $function[0]['delete_preturn'],
        'all_costing'        => $function[0]['all_costing'],
        'new_costing'        => $function[0]['new_costing'],
        'edit_costing'       => $function[0]['edit_costing'],
        'delete_costing'     => $function[0]['delete_costing'],
        'approve_costing'    => $function[0]['approve_costing'],
        'all_requisition'    => $function[0]['all_requisition'],
        'new_requisition'    => $function[0]['new_requisition'],
        'edit_requisition'   => $function[0]['edit_requisition'],
        'delete_requisition' => $function[0]['delete_requisition'],
        'approve_requisition' => $function[0]['approve_requisition'],
        'all_rmdelivery'     => $function[0]['all_rmdelivery'],
        'new_rmdelivery'     => $function[0]['new_rmdelivery'],
        'edit_rmdelivery'    => $function[0]['edit_rmdelivery'],
        'delete_rmdelivery'  => $function[0]['delete_rmdelivery'],
        'all_fgrequisition'  => $function[0]['all_fgrequisition'],
        'new_fgrequisition'  => $function[0]['new_fgrequisition'],
        'edit_fgrequisition' => $function[0]['edit_fgrequisition'],
        'delete_fgrequisition' => $function[0]['delete_fgrequisition'],
        'approve_fgrequisition' => $function[0]['approve_fgrequisition'],
        'all_fgdelivery'     => $function[0]['all_fgdelivery'],
        'new_fgdelivery'     => $function[0]['new_fgdelivery'],
        'edit_fgdelivery'    => $function[0]['edit_fgdelivery'],
        'delete_fgdelivery'  => $function[0]['delete_fgdelivery'],
        'all_manufacture'    => $function[0]['all_manufacture'],
        'new_manufacture'    => $function[0]['new_manufacture'],
        'edit_manufacture'   => $function[0]['edit_manufacture'],
        'delete_manufacture' => $function[0]['delete_manufacture'],
        'approve_manufacture' => $function[0]['approve_manufacture'],
        'all_vmanufacture'   => $function[0]['all_vmanufacture'],
        'new_vmanufacture'   => $function[0]['new_vmanufacture'],
        'edit_vmanufacture'  => $function[0]['edit_vmanufacture'],
        'delete_vmanufacture'  => $function[0]['delete_vmanufacture'],
        'approve_vmanufacture' => $function[0]['approve_vmanufacture'],
        'all_omanufacture'   => $function[0]['all_omanufacture'],
        'new_omanufacture'   => $function[0]['new_omanufacture'],
        'edit_omanufacture'  => $function[0]['edit_omanufacture'],
        'delete_omanufacture'  => $function[0]['delete_omanufacture'],
        'approve_omanufacture' => $function[0]['approve_omanufacture'],
        'new_vendor'         => $function[0]['new_vendor'],
        'edit_vendor'        => $function[0]['edit_vendor'],
        'delete_vendor'      => $function[0]['delete_vendor'],
        'new_mreceive'       => $function[0]['new_mreceive'],
        'edit_mreceive'      => $function[0]['edit_mreceive'],
        'delete_mreceive'    => $function[0]['delete_mreceive'],
        'new_rvoucher'       => $function[0]['new_rvoucher'],
        'edit_rvoucher'      => $function[0]['edit_rvoucher'],
        'delete_rvoucher'    => $function[0]['delete_rvoucher'],
        'new_pvoucher'       => $function[0]['new_pvoucher'],
        'edit_pvoucher'      => $function[0]['edit_pvoucher'],
        'delete_pvoucher'    => $function[0]['delete_pvoucher'],
        'new_cvoucher'       => $function[0]['new_cvoucher'],
        'edit_cvoucher'      => $function[0]['edit_cvoucher'],
        'delete_cvoucher'    => $function[0]['delete_cvoucher'],
        'new_jvoucher'       => $function[0]['new_jvoucher'],
        'edit_jvoucher'      => $function[0]['edit_jvoucher'],
        'delete_jvoucher'    => $function[0]['delete_jvoucher'],
        'new_group'          => $function[0]['new_group'],
        'edit_group'         => $function[0]['edit_group'],
        'delete_group'       => $function[0]['delete_group'],
        'new_ledger'         => $function[0]['new_ledger'],
        'edit_ledger'        => $function[0]['edit_ledger'],
        'delete_ledger'      => $function[0]['delete_ledger'],
        'new_particular'     => $function[0]['new_particular'],
        'edit_particular'    => $function[0]['edit_particular'],
        'delete_particular'  => $function[0]['delete_particular'],
        'new_employee'       => $function[0]['new_employee'],
        'edit_employee'      => $function[0]['edit_employee'],
        'delete_employee'    => $function[0]['delete_employee'],
        'new_user'           => $function[0]['new_user'],
        'edit_user'          => $function[0]['edit_user'],
        'delete_user'        => $function[0]['delete_user'],
        'new_sstructure'     => $function[0]['new_sstructure'],
        'edit_sstructure'    => $function[0]['edit_sstructure'],
        'delete_sstructure'  => $function[0]['delete_sstructure'],
        'new_payment'        => $function[0]['new_payment'],
        'edit_payment'       => $function[0]['edit_payment'],
        'delete_payment'     => $function[0]['delete_payment'],
        'new_attendance'     => $function[0]['new_attendance'],
        'out_attendance'     => $function[0]['out_attendance'],
        'delete_attendance'  => $function[0]['delete_attendance'],
        'new_leave_day'      => $function[0]['new_leave_day'],
        'edit_leave_day'     => $function[0]['edit_leave_day'],
        'delete_leave_day'   => $function[0]['delete_leave_day'],
        'new_lapply'         => $function[0]['new_lapply'],
        'edit_lapply'        => $function[0]['edit_lapply'],
        'delete_lapply'      => $function[0]['delete_lapply'],
        'approve_leave'      => $function[0]['approve_leave'],
        'new_fbouns'         => $function[0]['new_fbouns'],
        'edit_fbouns'        => $function[0]['edit_fbouns'],
        'delete_fbouns'      => $function[0]['delete_fbouns'],
        'new_pbouns'         => $function[0]['new_pbouns'],
        'edit_pbouns'        => $function[0]['edit_pbouns'],
        'delete_pbouns'      => $function[0]['delete_pbouns'],
        'new_wday'           => $function[0]['new_wday'],
        'edit_wday'          => $function[0]['edit_wday'],
        'delete_wday'        => $function[0]['delete_wday'],
        'new_otime'          => $function[0]['new_otime'],
        'edit_otime'         => $function[0]['edit_otime'],
        'delete_otime'       => $function[0]['delete_otime'],
        'new_category'       => $function[0]['new_category'],
        'edit_category'      => $function[0]['edit_category'],
        'delete_category'    => $function[0]['delete_category'],
        'new_sub_category'   => $function[0]['new_sub_category'],
        'edit_sub_category'  => $function[0]['edit_sub_category'],
        'delete_sub_category' => $function[0]['delete_sub_category'],
        'new_unit'           => $function[0]['new_unit'],
        'edit_unit'          => $function[0]['edit_unit'],
        'delete_unit'        => $function[0]['delete_unit'],
        'new_utype'          => $function[0]['new_utype'],
        'edit_utype'         => $function[0]['edit_utype'],
        'delete_utype'       => $function[0]['delete_utype'],
        'new_location'       => $function[0]['new_location'],
        'edit_location'      => $function[0]['edit_location'],
        'delete_location'    => $function[0]['delete_location'],
        'new_department'     => $function[0]['new_department'],
        'edit_department'    => $function[0]['edit_department'],
        'delete_department'  => $function[0]['delete_department'],
        'new_designation'    => $function[0]['new_designation'],
        'edit_designation'   => $function[0]['edit_designation'],
        'delete_designation' => $function[0]['delete_designation'],
        'new_book_size'      => $function[0]['new_book_size'],
        'edit_book_size'     => $function[0]['edit_book_size'],
        'delete_book_size'   => $function[0]['delete_book_size'],
        'new_warehouse'      => $function[0]['new_warehouse'],
        'edit_warehouse'     => $function[0]['edit_warehouse'],
        'delete_warehouse'   => $function[0]['delete_warehouse'],
        'all_squotation'     => $function[0]['all_squotation'],
        'new_squotation'     => $function[0]['new_squotation'],
        'edit_squotation'    => $function[0]['edit_squotation'],
        'delete_squotation'  => $function[0]['delete_squotation'],
        'new_schedule'       => $function[0]['new_schedule'],
        'edit_schedule'      => $function[0]['edit_schedule'],
        'delete_schedule'    => $function[0]['delete_schedule']
                ];

      $this->session->set_userdata($mdata);
      $this->session->set_userdata($pdata);
      $this->session->set_userdata($fdata);
      }
    redirect('Dashboard');
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Invalid Login id or Password !</h4>
        </div>'
            ];

    $this->session->set_userdata($sdata);
    redirect('Login');
    }
}

public function forget_password()
  {
  $data['title'] = 'Forget Password';
  $data['company'] = $this->pm->company_details();
      
  $this->load->view('forget_password',$data);
}

public function check_forget_password()
  {
  $this->load->library('email');

  $empemail = $this->input->post('username');
  
  if(is_numeric($empemail))
    {
    $mid = $this->input->post('username');
    $fpe = $this->pm->check_mobile_number($mid);
    // var_dump($fpe); var_dump($mid); exit();
    
    if($fpe)
      {
      $prdata = [
        'useruid' => $fpe->uid
            ];
      
      $this->session->set_userdata($prdata);
      
      $digits = 6;
      $otp = str_pad(rand(0, pow(10, $digits)-1), $digits, '0', STR_PAD_LEFT);
      $msg = $otp.' is your otp code for verify. Expires in 10 minites. Sunshine it';

      $to = $mid;
      $token = "4451583824966151583824966";
      $message = $msg;
      $url = "http://sms.iglweb.com/api/v1/balance?api_key=(API";
      
      $data = array(
        'to'      => "$to",
        'message' => "$message",
        'token'   => "$token"
              );
            //var_dump($data); exit();
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL,$url);
      curl_setopt($ch, CURLOPT_ENCODING, '');
      curl_setopt($ch, CURLOPT_POSTFIELDS,$data);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      $smsresult = curl_exec($ch);

      $udata = array(
        'otp'  => $otp,
        'upby' => $_SESSION['useruid']
            );
        //var_dump($udata); exit();

      $uwhere = array(
        'mobile' => $mid,
        'uid'    => $_SESSION['useruid']
            );

      $result = $this->pm->update_data('users',$udata,$uwhere);
            
      if($result)
        {
        $sdata = [
          'exception' =>'<div class="alert alert-success alert-dismissible">
          <h4><i class="icon fa fa-check"></i> Enter Your OTP code !</h4>
            </div>'
                ];

        $this->session->set_userdata($sdata);
        redirect('otpPassword');
        }
      else
        {
        $sdata = [
          'exception' =>'<div class="alert alert-danger alert-dismissible">
          <h4><i class="icon fa fa-ban"></i> Somethings is Wrong !</h4>
            </div>'
                ];
    
        $this->session->set_userdata($sdata);
        redirect('forgetPassword');
        }
      }
    else
      {
      $sdata = [
          'exception' =>'<div class="alert alert-danger alert-dismissible">
          <h4><i class="icon fa fa-ban"></i> This mobile is not exit !</h4>
          </div>'
              ];
  
      $this->session->set_userdata($sdata);
      redirect('forgetPassword');
      }
    }
  else
    {
    $fpe = $this->pm->check_email($empemail);
    
    $prdata = [
      'useruid' => $fpe->uid
          ];
  
    $this->session->set_userdata($prdata);
        //var_dump($fpe); exit();
    if($fpe)
      {
      $config = Array(
        'protocol' => 'smtp',
        'smtp_host' => 'ssl://smtp.gmail.com',
        'smtp_port' => 465,
        'smtp_user' => 'example@gmail.com', // change it to yours
        'smtp_pass' => '123456', // change it to yours
        'mailtype' => 'html',
        'charset' => 'iso-8859-1',
        'wordwrap' => TRUE
            );

      $to = $fpe->email;

      $message = "<p>
          <h3>Hi !</h3>
          <h4>Reset your Sunshine Account Password.</h4>
          <p>We have received a request to reset your Sunshine account password associated with this email address. If you have not placed this request, you can safely ignore this email and we assure you that your account is completely secure.</p>
          <p>Please contact <b style='color: green;'>support@sunshine.com.bd</b> for any queries regarding this.</p><br>
          <h5>Cheers</h5>
          <h6>Sunshine Team</h6>
          <h6><b style='color: green;'>www.sunshine.com.bd</b></h6>
          </p>";
      $this->load->library('email',$config);
      $this->email->set_newline("\r\n");
      $this->email->from('sajadulshogib43@gmail.com'); // change it to yours
      $this->email->to($to);// change it to yours
      $this->email->subject('Forget Password');
      $this->email->message($message);
        
      if($this->email->send())
        {
        $sdata = [
          'exception' =>'<div class="alert alert-success alert-dismissible">
          <h4><i class="icon fa fa-check"></i> Check Your email !</h4>
            </div>'
                    ];  

        $this->session->set_userdata($sdata);
        redirect('Login');
        }
      else
        {
        $sdata = [
          'exception' =>'<div class="alert alert-danger alert-dismissible">
          <h4><i class="icon fa fa-ban"></i> Somethings is Wrong !</h4>
            </div>'
                ];

        $this->session->set_userdata($sdata);
        redirect('forgetPassword');
        }
      }
    else
      {
      $sdata = [
        'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> This email id is not exit !</h4>
          </div>'
              ];
  
      $this->session->set_userdata($sdata);
      redirect('forgetPassword');
      }
    }
}

public function otp_password()
  {
  $data['title'] = 'Forget Password';
  $data['company'] = $this->pm->company_details();
      
  $this->load->view('otp_password',$data);
}

public function check_otp()
  {
  $info = $this->input->post();

  $where = array(
    'otp' => $info['otp'],
    'uid' => $_SESSION['useruid']
          );
  
  $result = $this->pm->get_data('users',$where);
   // var_dump($result); exit();

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Password Setup Successfully !</h4>
        </div>'
            ];  

    $this->session->set_userdata($sdata);
    redirect('passwordSetup');
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
        </div>'
            ];

    $this->session->set_userdata($sdata);
    redirect('forgetPassword');
    }
}

public function password_setup()
  {
  $data['title'] = 'Password Setup';
  $data['company'] = $this->pm->company_details();
      
  $this->load->view('pass_setup',$data);
}

public function save_passord_setup()
  {
  $info = $this->input->post();

  $npassword = $info['npassword'];
  $cpassword = $info['cpassword'];

  if($npassword == $cpassword)
    {
    $info = [
      'password' => $info['npassword'],
      'upby'     => $_SESSION['useruid']
            ];
    
    $where = array(
      'uid' => $_SESSION['useruid']
            );
        //var_dump($where); exit();
    $result = $this->pm->update_data('users',$info,$where);

    if($result)
      {
      $sdata = [
        'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> New Password Setup Successfully !</h4>
          </div>'
              ];  

      $this->session->set_userdata($sdata);
            //$this->session->unset_userdata($prdata);
      redirect('Login');
      }
    else
      {
      $sdata = [
        'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-ban"></i> Failed !</h4>
          </div>'
              ];

      $this->session->set_userdata($sdata);
      redirect('passwordSetup');
      }
    }
  else
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
      <h4><i class="icon fa fa-ban"></i> Password can not match !</h4>
        </div>'
            ];

    $this->session->set_userdata($sdata);
    redirect('passwordSetup');
    }
}

public function logout()
  {
  $this->session->sess_destroy();
  redirect('Login');
}



        ################################################
        #   /* Pages  end*/                            #
        ################################################
}