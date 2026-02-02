<?php 
defined ('BASEPATH') OR exit('no direct script access allowed');
class Access_setup extends CI_Controller

##############################################################################
{   	/* Code Start From Here */
##############################################################################

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}

	#############################################################
	#				/* Pages start*/							#
	#############################################################
						
public function index()
	{
	$data = [
		'title' => 'Page Setup'
			];
	$data['master'] = $this->pm->get_data('tbl_master_page_title',false);
	$data['pagelist'] = $this->pm->get_page_and_function();

	$this->load->view('user_role/page_setup',$data);
}

public function add_master_title()
	{
  $info = $this->input->post();

	$data = [
		'c_master_title' => $info['c_master_title'],
		'master_title'   => $info['master_title'],
		'regby'          => $_SESSION['uid']
			];
		// var_dump($data); exit();

	$result = $this->pm->saveNewMaster_data($data);

	if($result)
		{
		$sdata = [
			'exception'  =>'<div class="alert alert-success alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4><i class ="icon fa fa-check"></i>Master Page Add Successfully !</h4>
				</div>'
				];
		}
	else
		{
		$sdata = [
			'exception'  => '<div class="alert alert-warning alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4><i class ="icon fa fa-warning"></i> Failed !</h4>
				</div>'
				];
		}
  $this->session->set_userdata($sdata);
  redirect('pageSetup');
}	

public function add_page_title()
	{
  $info = $this->input->post();

	$data = [
		'pagename'    => $info['pagename'],
		'cname'       => $info['cname'],
		'master_page' => $info['master_page'],
		'regby'       => $_SESSION['uid']
			];
		// var_dump($data); exit();

	$result = $this->pm->saveNewPage_data($data);

	if($result)
		{
		$sdata = [
			'exception'  =>'<div class="alert alert-success alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4><i class ="icon fa fa-check"></i> Page Add Successfully !</h4>
				</div>'
				];
		}
	else
		{
		$sdata = [
			'exception'  => '<div class="alert alert-warning alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4><i class ="icon fa fa-warning"></i> Failed !</h4>
				</div>'
				];
		}
  $this->session->set_userdata($sdata);
  redirect('pageSetup');	
}

public function get_page_data()
  {
  $master = $this->pm->get_page_data_by_master($_POST['id']);
  $someJSON = json_encode($master);
  echo $someJSON;
}

public function add_page_function_title()
	{
  $info = $this->input->post();

	$data = [
		'master'     => $info['master'],
		'pageid'     => $info['pageid'],
		'fcname'     => $info['fcname'],
		'pfunc_name' => $info['pfunc_name'],
		'regby'      => $_SESSION['uid']
			];
		// var_dump($data); exit();

	$result = $this->pm->saveNewPageFunction_data($data);

	if($result)
		{
		$sdata = [
			'exception'  =>'<div class="alert alert-success alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4><i class ="icon fa fa-check"></i> Page Function Add Successfully !</h4>
				</div>'
				];
		}
	else
		{
		$sdata = [
			'exception'  => '<div class="alert alert-warning alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4><i class ="icon fa fa-warning"></i> Failed !</h4>
				</div>'
				];
		}
  $this->session->set_userdata($sdata);
  redirect('pageSetup');
}

public function user_access_setup()
  {
  $data = ['title' => 'Access Setup'];

  $where = array('ax_id >'=> 2);
  $data['user'] = $this->pm->get_data('access_lavels',$where);
  
  $this->load->view('user_role/user_access_setup',$data);
}

public function view_uaccess_setup($id)
  {
  $data = ['title' => 'Access Setup'];

  $where = array('utype' => $id);
  $data['master'] = $this->pm->get_data('tbl_user_m_permission',$where);
  $data['page'] = $this->pm->get_data('tbl_user_p_permission',$where);
  $data['function'] = $this->pm->get_data('tbl_user_f_permission',$where);

  $uwhere = array('ax_id'=> $id);
  $data['user'] = $this->pm->get_data('access_lavels',$uwhere);
  
  $this->load->view('user_role/view_uaccess_setup',$data);
}

public function edit_uaccess_setup($id)
  {
  $data = ['title' => 'Access Setup'];

  $where = array('utype'=> $id);
  $data['master'] = $this->pm->get_data('tbl_user_m_permission',$where);
  $data['page'] = $this->pm->get_data('tbl_user_p_permission',$where);
  $data['function'] = $this->pm->get_data('tbl_user_f_permission',$where);

  $uwhere = array('ax_id'=> $id);
  $data['user'] = $this->pm->get_data('access_lavels',$uwhere);
  
  $this->load->view('user_role/edit_uaccess_setup',$data);
}

public function setup_user_access($id)
  {
  $info = $this->input->post();

  $where = array(
    'utype' => $id
        );

  if(isset($info['inventory']))
    {
    $inventory = 1;
    }
  else
    {
    $inventory = 0;
    }
  if(isset($info['requisition']))
    {
    $requisition = 1;
    }
  else
    {
    $requisition = 0;
    }
  if(isset($info['manufacturer']))
    {
    $manufacturer = 1;
    }
  else
    {
    $manufacturer = 0;
    }
  if(isset($info['voucher']))
    {
    $voucher = 1;
    }
  else
    {
    $voucher = 0;
    }
  if(isset($info['accounting']))
    {
    $accounting = 1;
    }
  else
    {
    $accounting = 0;
    }
  if(isset($info['users']))
    {
    $users = 1;
    }
  else
    {
    $users = 0;
    }
  if(isset($info['payroll']))
    {
    $payroll = 1;
    }
  else
    {
    $payroll = 0;
    }
  if(isset($info['reports']))
    {
    $reports = 1;
    }
  else
    {
    $reports = 0;
    }
  if(isset($info['settings']))
    {
    $settings = 1;
    }
  else
    {
    $settings = 0;
    }
  if(isset($info['workschedule']))
    {
    $workschedule = 1;
    }
  else
    {
    $workschedule = 0;
    }
  if(isset($info['access_setup']))
    {
    $access_setup = 1;
    }
  else
    {
    $access_setup = 0;
    }

  $mdata = [
    'inventory'    => $inventory,
    'requisition'  => $requisition,
    'manufacturer' => $manufacturer,
    'voucher'      => $voucher,
    'accounting'   => $accounting,
    'users'        => $users,
    'payroll'      => $payroll,
    'reports'      => $reports,
    'settings'     => $settings,
    'workschedule' => $workschedule,
    'access_setup' => $access_setup,
    'upby'         => $_SESSION['uid']
      ];
    //var_dump($data); exit();
  $result = $this->pm->update_data('tbl_user_m_permission',$mdata,$where);
  
  if(isset($info['product']))
    {
    $product = 1;
    }
  else
    {
    $product = 0;
    }
  if(isset($info['service']))
    {
    $service = 1;
    }
  else
    {
    $service = 0;
    }
  if(isset($info['purchase']))
    {
    $purchase = 1;
    }
  else
    {
    $purchase = 0;
    }
  if(isset($info['sales']))
    {
    $sales = 1;
    }
  else
    {
    $sales = 0;
    }
  if(isset($info['possale']))
    {
    $possale = 1;
    }
  else
    {
    $possale = 0;
    }
  if(isset($info['sreturn']))
    {
    $sreturn = 1;
    }
  else
    {
    $sreturn = 0;
    }
  if(isset($info['preturn']))
    {
    $preturn = 1;
    }
  else
    {
    $preturn = 0;
    }
  if(isset($info['costing']))
    {
    $costing = 1;
    }
  else
    {
    $costing = 0;
    }
  if(isset($info['rmrequisition']))
    {
    $rmrequisition = 1;
    }
  else
    {
    $rmrequisition = 0;
    }
  if(isset($info['rmdelivery']))
    {
    $rmdelivery = 1;
    }
  else
    {
    $rmdelivery = 0;
    }
  if(isset($info['fgrequisition']))
    {
    $fgrequisition = 1;
    }
  else
    {
    $fgrequisition = 0;
    }
  if(isset($info['fgdelivery']))
    {
    $fgdelivery = 1;
    }
  else
    {
    $fgdelivery = 0;
    }
  if(isset($info['omanufacturer']))
    {
    $omanufacturer = 1;
    }
  else
    {
    $omanufacturer = 0;
    }
  if(isset($info['vmanufacturer']))
    {
    $vmanufacturer = 1;
    }
  else
    {
    $vmanufacturer = 0;
    }
  if(isset($info['otmanufacturer']))
    {
    $otmanufacturer = 1;
    }
  else
    {
    $otmanufacturer = 0;
    }
  if(isset($info['vendor']))
    {
    $vendor = 1;
    }
  else
    {
    $vendor = 0;
    }
  if(isset($info['rmanufacturer']))
    {
    $rmanufacturer = 1;
    }
  else
    {
    $rmanufacturer = 0;
    }
  if(isset($info['rvoucher']))
    {
    $rvoucher = 1;
    }
  else
    {
    $rvoucher = 0;
    }
  if(isset($info['pvoucher']))
    {
    $pvoucher = 1;
    }
  else
    {
    $pvoucher = 0;
    }
  if(isset($info['cvoucher']))
    {
    $cvoucher = 1;
    }
  else
    {
    $cvoucher = 0;
    }
  if(isset($info['jvoucher']))
    {
    $jvoucher = 1;
    }
  else
    {
    $jvoucher = 0;
    }
  if(isset($info['groups']))
    {
    $groups = 1;
    }
  else
    {
    $groups = 0;
    }
  if(isset($info['ledgers']))
    {
    $ledgers = 1;
    }
  else
    {
    $ledgers = 0;
    }
  if(isset($info['particulars']))
    {
    $particulars = 1;
    }
  else
    {
    $particulars = 0;
    }
  if(isset($info['chart_account']))
    {
    $chart_account = 1;
    }
  else
    {
    $chart_account = 0;
    }
  if(isset($info['balance_sheet']))
    {
    $balance_sheet = 1;
    }
  else
    {
    $balance_sheet = 0;
    }
  if(isset($info['profit_account']))
    {
    $profit_account = 1;
    }
  else
    {
    $profit_account = 0;
    }
  if(isset($info['trail_balance']))
    {
    $trail_balance = 1;
    }
  else
    {
    $trail_balance = 0;
    }
  if(isset($info['general_ledger']))
    {
    $general_ledger = 1;
    }
  else
    {
    $general_ledger = 0;
    }
  if(isset($info['voucher_ledger']))
    {
    $voucher_ledger = 1;
    }
  else
    {
    $voucher_ledger = 0;
    }
  if(isset($info['employee']))
    {
    $employee = 1;
    }
  else
    {
    $employee = 0;
    }
  if(isset($info['user']))
    {
    $user = 1;
    }
  else
    {
    $user = 0;
    }
  if(isset($info['salarystructure']))
    {
    $salarystructure = 1;
    }
  else
    {
    $salarystructure = 0;
    }
  if(isset($info['emp_payment']))
    {
    $emp_payment = 1;
    }
  else
    {
    $emp_payment = 0;
    }
  if(isset($info['emp_attendance']))
    {
    $emp_attendance = 1;
    }
  else
    {
    $emp_attendance = 0;
    }
  if(isset($info['leave_day']))
    {
    $leave_day = 1;
    }
  else
    {
    $leave_day = 0;
    }
  if(isset($info['leave_apply']))
    {
    $leave_apply = 1;
    }
  else
    {
    $leave_apply = 0;
    }
  if(isset($info['leave_list']))
    {
    $leave_list = 1;
    }
  else
    {
    $leave_list = 0;
    }
  if(isset($info['festival_bonus']))
    {
    $festival_bonus = 1;
    }
  else
    {
    $festival_bonus = 0;
    }
  if(isset($info['performance_bonus']))
    {
    $performance_bonus = 1;
    }
  else
    {
    $performance_bonus = 0;
    }
  if(isset($info['working_day']))
    {
    $working_day = 1;
    }
  else
    {
    $working_day = 0;
    }
  if(isset($info['office_time']))
    {
    $office_time = 1;
    }
  else
    {
    $office_time = 0;
    }
  if(isset($info['sales_report']))
    {
    $sales_report = 1;
    }
  else
    {
    $sales_report = 0;
    }
  if(isset($info['purchase_report']))
    {
    $purchase_report = 1;
    }
  else
    {
    $purchase_report = 0;
    }
  if(isset($info['journal_report']))
    {
    $journal_report = 1;
    }
  else
    {
    $journal_report = 0;
    }
  if(isset($info['stock_report']))
    {
    $stock_report = 1;
    }
  else
    {
    $stock_report = 0;
    }
  if(isset($info['closing_inventory']))
    {
    $closing_inventory = 1;
    }
  else
    {
    $closing_inventory = 0;
    }
  if(isset($info['straight_report']))
    {
    $straight_report = 1;
    }
  else
    {
    $straight_report = 0;
    }
  if(isset($info['reducing_report']))
    {
    $reducing_report = 1;
    }
  else
    {
    $reducing_report = 0;
    }
  if(isset($info['equity_report']))
    {
    $equity_report = 1;
    }
  else
    {
    $equity_report = 0;
    }
  if(isset($info['attendance_report']))
    {
    $attendance_report = 1;
    }
  else
    {
    $attendance_report = 0;
    }
  if(isset($info['emp_pay_report']))
    {
    $emp_pay_report = 1;
    }
  else
    {
    $emp_pay_report = 0;
    }
  if(isset($info['saletype_report']))
    {
    $saletype_report = 1;
    }
  else
    {
    $saletype_report = 0;
    }
  if(isset($info['bestsale_report']))
    {
    $bestsale_report = 1;
    }
  else
    {
    $bestsale_report = 0;
    }
  if(isset($info['itemsale_report']))
    {
    $itemsale_report = 1;
    }
  else
    {
    $itemsale_report = 0;
    }
  if(isset($info['alert_report']))
    {
    $alert_report = 1;
    }
  else
    {
    $alert_report = 0;
    }
  if(isset($info['category']))
    {
    $category = 1;
    }
  else
    {
    $category = 0;
    }
  if(isset($info['sub_category']))
    {
    $sub_category = 1;
    }
  else
    {
    $sub_category = 0;
    }
  if(isset($info['units']))
    {
    $units = 1;
    }
  else
    {
    $units = 0;
    }
  if(isset($info['user_type']))
    {
    $user_type = 1;
    }
  else
    {
    $user_type = 0;
    }
  if(isset($info['location']))
    {
    $location = 1;
    }
  else
    {
    $location = 0;
    }
  if(isset($info['department']))
    {
    $department = 1;
    }
  else
    {
    $department = 0;
    }
  if(isset($info['designation']))
    {
    $designation = 1;
    }
  else
    {
    $designation = 0;
    }
  if(isset($info['book_size']))
    {
    $book_size = 1;
    }
  else
    {
    $book_size = 0;
    }
  if(isset($info['warehouse']))
    {
    $warehouse = 1;
    }
  else
    {
    $warehouse = 0;
    }
  if(isset($info['comprofile']))
    {
    $comprofile = 1;
    }
  else
    {
    $comprofile = 0;
    }
  if(isset($info['squotation']))
    {
    $squotation = 1;
    }
  else
    {
    $squotation = 0;
    }
  if(isset($info['schedule']))
    {
    $schedule = 1;
    }
  else
    {
    $schedule = 0;
    }

  $pdata = [
    'product'           => $product,
    'service'           => $service,
    'purchase'          => $purchase,
    'sales'             => $sales,
    'possale'           => $possale,
    'sreturn'           => $sreturn,
    'preturn'           => $preturn,
    'costing'           => $costing,
    'rmrequisition'     => $rmrequisition,
    'rmdelivery'        => $rmdelivery,
    'fgrequisition'     => $fgrequisition,
    'fgdelivery'        => $fgdelivery,
    'omanufacturer'     => $omanufacturer,
    'vmanufacturer'     => $vmanufacturer,
    'otmanufacturer'    => $otmanufacturer,
    'vendor'            => $vendor,
    'rmanufacturer'     => $rmanufacturer,
    'rvoucher'          => $rvoucher,
    'pvoucher'          => $pvoucher,
    'cvoucher'          => $cvoucher,
    'jvoucher'          => $jvoucher,
    'groups'            => $groups,
    'ledgers'           => $ledgers,
    'particulars'       => $particulars,
    'chart_account'     => $chart_account,
    'balance_sheet'     => $balance_sheet,
    'profit_account'    => $profit_account,
    'trail_balance'     => $trail_balance,
    'general_ledger'    => $general_ledger,
    'voucher_ledger'    => $voucher_ledger,
    'employee'          => $employee,
    'user'              => $user,
    'salarystructure'   => $salarystructure,
    'emp_payment'       => $emp_payment,
    'emp_attendance'    => $emp_attendance,
    'leave_day'         => $leave_day,
    'leave_apply'       => $leave_apply,
    'leave_list'        => $leave_list,
    'festival_bonus'    => $festival_bonus,
    'performance_bonus' => $performance_bonus,
    'working_day'       => $working_day,
    'office_time'       => $office_time,
    'sales_report'      => $sales_report,
    'purchase_report'   => $purchase_report,
    'journal_report'    => $journal_report,
    'stock_report'      => $stock_report,
    'closing_inventory' => $closing_inventory,
    'straight_report'   => $straight_report,
    'reducing_report'   => $reducing_report,
    'equity_report'     => $equity_report,
    'attendance_report' => $attendance_report,
    'emp_pay_report'    => $emp_pay_report,
    'saletype_report'   => $saletype_report,
    'bestsale_report'   => $bestsale_report,
    'itemsale_report'   => $itemsale_report,
    'alert_report'      => $alert_report,
    'category'          => $category,
    'sub_category'      => $sub_category,
    'units'             => $units,
    'user_type'         => $user_type,
    'location'          => $location,
    'department'        => $department,
    'designation'       => $designation,
    'book_size'         => $book_size,
    'warehouse'         => $warehouse,
    'comprofile'        => $comprofile,
    'squotation'        => $squotation,
    'schedule'          => $schedule,
    'upby'              => $_SESSION['uid']
            ];
  
  $result2 = $this->pm->update_data('tbl_user_p_permission',$pdata,$where);
  
  if(isset($info['new_product']))
    {
    $new_product = 1;
    }
  else
    {
    $new_product = 0;
    }
  if(isset($info['edit_product']))
    {
    $edit_product = 1;
    }
  else
    {
    $edit_product = 0;
    }
  if(isset($info['delete_product']))
    {
    $delete_product = 1;
    }
  else
    {
    $delete_product = 0;
    }
  if(isset($info['store_product']))
    {
    $store_product = 1;
    }
  else
    {
    $store_product = 0;
    }
  if(isset($info['new_service']))
    {
    $new_service = 1;
    }
  else
    {
    $new_service = 0;
    }
  if(isset($info['edit_service']))
    {
    $edit_service = 1;
    }
  else
    {
    $edit_service = 0;
    }
  if(isset($info['delete_service']))
    {
    $delete_service = 1;
    }
  else
    {
    $delete_service = 0;
    }
  if(isset($info['all_purchase']))
    {
    $all_purchase = 1;
    }
  else
    {
    $all_purchase = 0;
    }
  if(isset($info['new_purchase']))
    {
    $new_purchase = 1;
    }
  else
    {
    $new_purchase = 0;
    }
  if(isset($info['edit_purchase']))
    {
    $edit_purchase = 1;
    }
  else
    {
    $edit_purchase = 0;
    }
  if(isset($info['delete_purchase']))
    {
    $delete_purchase = 1;
    }
  else
    {
    $delete_purchase = 0;
    }
  if(isset($info['approve_purchase']))
    {
    $approve_purchase = 1;
    }
  else
    {
    $approve_purchase = 0;
    }
  if(isset($info['all_sale']))
    {
    $all_sale = 1;
    }
  else
    {
    $all_sale = 0;
    }
  if(isset($info['new_sale']))
    {
    $new_sale = 1;
    }
  else
    {
    $new_sale = 0;
    }
  if(isset($info['edit_sale']))
    {
    $edit_sale = 1;
    }
  else
    {
    $edit_sale = 0;
    }
  if(isset($info['delete_sale']))
    {
    $delete_sale = 1;
    }
  else
    {
    $delete_sale = 0;
    }
  if(isset($info['approve_sale']))
    {
    $approve_sale = 1;
    }
  else
    {
    $approve_sale = 0;
    }
  if(isset($info['all_sreturn']))
    {
    $all_sreturn = 1;
    }
  else
    {
    $all_sreturn = 0;
    }
  if(isset($info['new_sreturn']))
    {
    $new_sreturn = 1;
    }
  else
    {
    $new_sreturn = 0;
    }
  if(isset($info['edit_sreturn']))
    {
    $edit_sreturn = 1;
    }
  else
    {
    $edit_sreturn = 0;
    }
  if(isset($info['delete_sreturn']))
    {
    $delete_sreturn = 1;
    }
  else
    {
    $delete_sreturn = 0;
    }
  if(isset($info['all_preturn']))
    {
    $all_preturn = 1;
    }
  else
    {
    $all_preturn = 0;
    }
  if(isset($info['new_preturn']))
    {
    $new_preturn = 1;
    }
  else
    {
    $new_preturn = 0;
    }
  if(isset($info['edit_preturn']))
    {
    $edit_preturn = 1;
    }
  else
    {
    $edit_preturn = 0;
    }
  if(isset($info['delete_preturn']))
    {
    $delete_preturn = 1;
    }
  else
    {
    $delete_preturn = 0;
    }
  if(isset($info['all_costing']))
    {
    $all_costing = 1;
    }
  else
    {
    $all_costing = 0;
    }
  if(isset($info['new_costing']))
    {
    $new_costing = 1;
    }
  else
    {
    $new_costing = 0;
    }
  if(isset($info['edit_costing']))
    {
    $edit_costing = 1;
    }
  else
    {
    $edit_costing = 0;
    }
  if(isset($info['delete_costing']))
    {
    $delete_costing = 1;
    }
  else
    {
    $delete_costing = 0;
    }
  if(isset($info['approve_costing']))
    {
    $approve_costing = 1;
    }
  else
    {
    $approve_costing = 0;
    }
  if(isset($info['all_requisition']))
    {
    $all_requisition = 1;
    }
  else
    {
    $all_requisition = 0;
    }
  if(isset($info['new_requisition']))
    {
    $new_requisition = 1;
    }
  else
    {
    $new_requisition = 0;
    }
  if(isset($info['edit_requisition']))
    {
    $edit_requisition = 1;
    }
  else
    {
    $edit_requisition = 0;
    }
  if(isset($info['delete_requisition']))
    {
    $delete_requisition = 1;
    }
  else
    {
    $delete_requisition = 0;
    }
  if(isset($info['approve_requisition']))
    {
    $approve_requisition = 1;
    }
  else
    {
    $approve_requisition = 0;
    }
  if(isset($info['all_rmdelivery']))
    {
    $all_rmdelivery = 1;
    }
  else
    {
    $all_rmdelivery = 0;
    }
  if(isset($info['new_rmdelivery']))
    {
    $new_rmdelivery = 1;
    }
  else
    {
    $new_rmdelivery = 0;
    }
  if(isset($info['edit_rmdelivery']))
    {
    $edit_rmdelivery = 1;
    }
  else
    {
    $edit_rmdelivery = 0;
    }
  if(isset($info['delete_rmdelivery']))
    {
    $delete_rmdelivery = 1;
    }
  else
    {
    $delete_rmdelivery = 0;
    }
  if(isset($info['all_fgrequisition']))
    {
    $all_fgrequisition = 1;
    }
  else
    {
    $all_fgrequisition = 0;
    }
  if(isset($info['new_fgrequisition']))
    {
    $new_fgrequisition = 1;
    }
  else
    {
    $new_fgrequisition = 0;
    }
  if(isset($info['edit_fgrequisition']))
    {
    $edit_fgrequisition = 1;
    }
  else
    {
    $edit_fgrequisition = 0;
    }
  if(isset($info['delete_fgrequisition']))
    {
    $delete_fgrequisition = 1;
    }
  else
    {
    $delete_fgrequisition = 0;
    }
  if(isset($info['approve_fgrequisition']))
    {
    $approve_fgrequisition = 1;
    }
  else
    {
    $approve_fgrequisition = 0;
    }
  if(isset($info['all_fgdelivery']))
    {
    $all_fgdelivery = 1;
    }
  else
    {
    $all_fgdelivery = 0;
    }
  if(isset($info['new_fgdelivery']))
    {
    $new_fgdelivery = 1;
    }
  else
    {
    $new_fgdelivery = 0;
    }
  if(isset($info['edit_fgdelivery']))
    {
    $edit_fgdelivery = 1;
    }
  else
    {
    $edit_fgdelivery = 0;
    }
  if(isset($info['delete_fgdelivery']))
    {
    $delete_fgdelivery = 1;
    }
  else
    {
    $delete_fgdelivery = 0;
    }
  if(isset($info['all_manufacture']))
    {
    $all_manufacture = 1;
    }
  else
    {
    $all_manufacture = 0;
    }
  if(isset($info['new_manufacture']))
    {
    $new_manufacture = 1;
    }
  else
    {
    $new_manufacture = 0;
    }
  if(isset($info['edit_manufacture']))
    {
    $edit_manufacture = 1;
    }
  else
    {
    $edit_manufacture = 0;
    }
  if(isset($info['delete_manufacture']))
    {
    $delete_manufacture = 1;
    }
  else
    {
    $delete_manufacture = 0;
    }
  if(isset($info['approve_manufacture']))
    {
    $approve_manufacture = 1;
    }
  else
    {
    $approve_manufacture = 0;
    }
  if(isset($info['all_vmanufacture']))
    {
    $all_vmanufacture = 1;
    }
  else
    {
    $all_vmanufacture = 0;
    }
  if(isset($info['new_vmanufacture']))
    {
    $new_vmanufacture = 1;
    }
  else
    {
    $new_vmanufacture = 0;
    }
  if(isset($info['edit_vmanufacture']))
    {
    $edit_vmanufacture = 1;
    }
  else
    {
    $edit_vmanufacture = 0;
    }
  if(isset($info['delete_vmanufacture']))
    {
    $delete_vmanufacture = 1;
    }
  else
    {
    $delete_vmanufacture = 0;
    }
  if(isset($info['approve_vmanufacture']))
    {
    $approve_vmanufacture = 1;
    }
  else
    {
    $approve_vmanufacture = 0;
    }
  if(isset($info['all_omanufacture']))
    {
    $all_omanufacture = 1;
    }
  else
    {
    $all_omanufacture = 0;
    }
  if(isset($info['new_omanufacture']))
    {
    $new_omanufacture = 1;
    }
  else
    {
    $new_omanufacture = 0;
    }
  if(isset($info['edit_omanufacture']))
    {
    $edit_omanufacture = 1;
    }
  else
    {
    $edit_omanufacture = 0;
    }
  if(isset($info['delete_omanufacture']))
    {
    $delete_omanufacture = 1;
    }
  else
    {
    $delete_omanufacture = 0;
    }
  if(isset($info['approve_omanufacture']))
    {
    $approve_omanufacture = 1;
    }
  else
    {
    $approve_omanufacture = 0;
    }
  if(isset($info['new_vendor']))
    {
    $new_vendor = 1;
    }
  else
    {
    $new_vendor = 0;
    }
  if(isset($info['edit_vendor']))
    {
    $edit_vendor = 1;
    }
  else
    {
    $edit_vendor = 0;
    }
  if(isset($info['delete_vendor']))
    {
    $delete_vendor = 1;
    }
  else
    {
    $delete_vendor = 0;
    }
  if(isset($info['new_mreceive']))
    {
    $new_mreceive = 1;
    }
  else
    {
    $new_mreceive = 0;
    }
  if(isset($info['edit_mreceive']))
    {
    $edit_mreceive = 1;
    }
  else
    {
    $edit_mreceive = 0;
    }
  if(isset($info['delete_mreceive']))
    {
    $delete_mreceive = 1;
    }
  else
    {
    $delete_mreceive = 0;
    }
  if(isset($info['new_rvoucher']))
    {
    $new_rvoucher = 1;
    }
  else
    {
    $new_rvoucher = 0;
    }
  if(isset($info['edit_rvoucher']))
    {
    $edit_rvoucher = 1;
    }
  else
    {
    $edit_rvoucher = 0;
    }
  if(isset($info['delete_rvoucher']))
    {
    $delete_rvoucher = 1;
    }
  else
    {
    $delete_rvoucher = 0;
    }
  if(isset($info['new_pvoucher']))
    {
    $new_pvoucher = 1;
    }
  else
    {
    $new_pvoucher = 0;
    }
  if(isset($info['edit_pvoucher']))
    {
    $edit_pvoucher = 1;
    }
  else
    {
    $edit_pvoucher = 0;
    }
  if(isset($info['delete_pvoucher']))
    {
    $delete_pvoucher = 1;
    }
  else
    {
    $delete_pvoucher = 0;
    }
  if(isset($info['new_cvoucher']))
    {
    $new_cvoucher = 1;
    }
  else
    {
    $new_cvoucher = 0;
    }
  if(isset($info['edit_cvoucher']))
    {
    $edit_cvoucher = 1;
    }
  else
    {
    $edit_cvoucher = 0;
    }
  if(isset($info['delete_cvoucher']))
    {
    $delete_cvoucher = 1;
    }
  else
    {
    $delete_cvoucher = 0;
    }
  if(isset($info['new_jvoucher']))
    {
    $new_jvoucher = 1;
    }
  else
    {
    $new_jvoucher = 0;
    }
  if(isset($info['edit_jvoucher']))
    {
    $edit_jvoucher = 1;
    }
  else
    {
    $edit_jvoucher = 0;
    }
  if(isset($info['delete_jvoucher']))
    {
    $delete_jvoucher = 1;
    }
  else
    {
    $delete_jvoucher = 0;
    }
  if(isset($info['new_group']))
    {
    $new_group = 1;
    }
  else
    {
    $new_group = 0;
    }
  if(isset($info['edit_group']))
    {
    $edit_group = 1;
    }
  else
    {
    $edit_group = 0;
    }
  if(isset($info['delete_group']))
    {
    $delete_group = 1;
    }
  else
    {
    $delete_group = 0;
    }
  if(isset($info['new_ledger']))
    {
    $new_ledger = 1;
    }
  else
    {
    $new_ledger = 0;
    }
  if(isset($info['edit_ledger']))
    {
    $edit_ledger = 1;
    }
  else
    {
    $edit_ledger = 0;
    }
  if(isset($info['delete_ledger']))
    {
    $delete_ledger = 1;
    }
  else
    {
    $delete_ledger = 0;
    }
  if(isset($info['new_particular']))
    {
    $new_particular = 1;
    }
  else
    {
    $new_particular = 0;
    }
  if(isset($info['edit_particular']))
    {
    $edit_particular = 1;
    }
  else
    {
    $edit_particular = 0;
    }
  if(isset($info['delete_particular']))
    {
    $delete_particular = 1;
    }
  else
    {
    $delete_particular = 0;
    }
  if(isset($info['new_employee']))
    {
    $new_employee = 1;
    }
  else
    {
    $new_employee = 0;
    }
  if(isset($info['edit_employee']))
    {
    $edit_employee = 1;
    }
  else
    {
    $edit_employee = 0;
    }
  if(isset($info['delete_employee']))
    {
    $delete_employee = 1;
    }
  else
    {
    $delete_employee = 0;
    }
  if(isset($info['new_user']))
    {
    $new_user = 1;
    }
  else
    {
    $new_user = 0;
    }
  if(isset($info['edit_user']))
    {
    $edit_user = 1;
    }
  else
    {
    $edit_user = 0;
    }
  if(isset($info['delete_user']))
    {
    $delete_user = 1;
    }
  else
    {
    $delete_user = 0;
    }
  if(isset($info['new_sstructure']))
    {
    $new_sstructure = 1;
    }
  else
    {
    $new_sstructure = 0;
    }
  if(isset($info['edit_sstructure']))
    {
    $edit_sstructure = 1;
    }
  else
    {
    $edit_sstructure = 0;
    }
  if(isset($info['delete_sstructure']))
    {
    $delete_sstructure = 1;
    }
  else
    {
    $delete_sstructure = 0;
    }
  if(isset($info['new_payment']))
    {
    $new_payment = 1;
    }
  else
    {
    $new_payment = 0;
    }
  if(isset($info['edit_payment']))
    {
    $edit_payment = 1;
    }
  else
    {
    $edit_payment = 0;
    }
  if(isset($info['delete_payment']))
    {
    $delete_payment = 1;
    }
  else
    {
    $delete_payment = 0;
    }
  if(isset($info['new_attendance']))
    {
    $new_attendance = 1;
    }
  else
    {
    $new_attendance = 0;
    }
  if(isset($info['out_attendance']))
    {
    $out_attendance = 1;
    }
  else
    {
    $out_attendance = 0;
    }
  if(isset($info['delete_attendance']))
    {
    $delete_attendance = 1;
    }
  else
    {
    $delete_attendance = 0;
    }
  if(isset($info['new_leave_day']))
    {
    $new_leave_day = 1;
    }
  else
    {
    $new_leave_day = 0;
    }
  if(isset($info['edit_leave_day']))
    {
    $edit_leave_day = 1;
    }
  else
    {
    $edit_leave_day = 0;
    }
  if(isset($info['delete_leave_day']))
    {
    $delete_leave_day = 1;
    }
  else
    {
    $delete_leave_day = 0;
    }
  if(isset($info['new_lapply']))
    {
    $new_lapply = 1;
    }
  else
    {
    $new_lapply = 0;
    }
  if(isset($info['edit_lapply']))
    {
    $edit_lapply = 1;
    }
  else
    {
    $edit_lapply = 0;
    }
  if(isset($info['delete_lapply']))
    {
    $delete_lapply = 1;
    }
  else
    {
    $delete_lapply = 0;
    }
  if(isset($info['approve_leave']))
    {
    $approve_leave = 1;
    }
  else
    {
    $approve_leave = 0;
    }
  if(isset($info['new_fbouns']))
    {
    $new_fbouns = 1;
    }
  else
    {
    $new_fbouns = 0;
    }
  if(isset($info['edit_fbouns']))
    {
    $edit_fbouns = 1;
    }
  else
    {
    $edit_fbouns = 0;
    }
  if(isset($info['delete_fbouns']))
    {
    $delete_fbouns = 1;
    }
  else
    {
    $delete_fbouns = 0;
    }
  if(isset($info['new_pbouns']))
    {
    $new_pbouns = 1;
    }
  else
    {
    $new_pbouns = 0;
    }
  if(isset($info['edit_pbouns']))
    {
    $edit_pbouns = 1;
    }
  else
    {
    $edit_pbouns = 0;
    }
  if(isset($info['delete_pbouns']))
    {
    $delete_pbouns = 1;
    }
  else
    {
    $delete_pbouns = 0;
    }
  if(isset($info['new_wday']))
    {
    $new_wday = 1;
    }
  else
    {
    $new_wday = 0;
    }
  if(isset($info['edit_wday']))
    {
    $edit_wday = 1;
    }
  else
    {
    $edit_wday = 0;
    }
  if(isset($info['delete_wday']))
    {
    $delete_wday = 1;
    }
  else
    {
    $delete_wday = 0;
    }
  if(isset($info['new_otime']))
    {
    $new_otime = 1;
    }
  else
    {
    $new_otime = 0;
    }
  if(isset($info['edit_otime']))
    {
    $edit_otime = 1;
    }
  else
    {
    $edit_otime = 0;
    }
  if(isset($info['delete_otime']))
    {
    $delete_otime = 1;
    }
  else
    {
    $delete_otime = 0;
    }
  if(isset($info['new_category']))
    {
    $new_category = 1;
    }
  else
    {
    $new_category = 0;
    }
  if(isset($info['edit_category']))
    {
    $edit_category = 1;
    }
  else
    {
    $edit_category = 0;
    }
  if(isset($info['delete_category']))
    {
    $delete_category = 1;
    }
  else
    {
    $delete_category = 0;
    }
  if(isset($info['new_sub_category']))
    {
    $new_sub_category = 1;
    }
  else
    {
    $new_sub_category = 0;
    }
  if(isset($info['edit_sub_category']))
    {
    $edit_sub_category = 1;
    }
  else
    {
    $edit_sub_category = 0;
    }
  if(isset($info['delete_sub_category']))
    {
    $delete_sub_category = 1;
    }
  else
    {
    $delete_sub_category = 0;
    }
  if(isset($info['new_unit']))
    {
    $new_unit = 1;
    }
  else
    {
    $new_unit = 0;
    }
  if(isset($info['edit_unit']))
    {
    $edit_unit = 1;
    }
  else
    {
    $edit_unit = 0;
    }
  if(isset($info['delete_unit']))
    {
    $delete_unit = 1;
    }
  else
    {
    $delete_unit = 0;
    }
  if(isset($info['new_utype']))
    {
    $new_utype = 1;
    }
  else
    {
    $new_utype = 0;
    }
  if(isset($info['edit_utype']))
    {
    $edit_utype = 1;
    }
  else
    {
    $edit_utype = 0;
    }
  if(isset($info['delete_utype']))
    {
    $delete_utype = 1;
    }
  else
    {
    $delete_utype = 0;
    }
  if(isset($info['new_location']))
    {
    $new_location = 1;
    }
  else
    {
    $new_location = 0;
    }
  if(isset($info['edit_location']))
    {
    $edit_location = 1;
    }
  else
    {
    $edit_location = 0;
    }
  if(isset($info['delete_location']))
    {
    $delete_location = 1;
    }
  else
    {
    $delete_location = 0;
    }
  if(isset($info['new_department']))
    {
    $new_department = 1;
    }
  else
    {
    $new_department = 0;
    }
  if(isset($info['edit_department']))
    {
    $edit_department = 1;
    }
  else
    {
    $edit_department = 0;
    }
  if(isset($info['delete_department']))
    {
    $delete_department = 1;
    }
  else
    {
    $delete_department = 0;
    }
  if(isset($info['new_designation']))
    {
    $new_designation = 1;
    }
  else
    {
    $new_designation = 0;
    }
  if(isset($info['edit_designation']))
    {
    $edit_designation = 1;
    }
  else
    {
    $edit_designation = 0;
    }
  if(isset($info['delete_designation']))
    {
    $delete_designation = 1;
    }
  else
    {
    $delete_designation = 0;
    }
  if(isset($info['new_book_size']))
    {
    $new_book_size = 1;
    }
  else
    {
    $new_book_size = 0;
    }
  if(isset($info['edit_book_size']))
    {
    $edit_book_size = 1;
    }
  else
    {
    $edit_book_size = 0;
    }
  if(isset($info['delete_book_size']))
    {
    $delete_book_size = 1;
    }
  else
    {
    $delete_book_size = 0;
    }
  if(isset($info['new_warehouse']))
    {
    $new_warehouse = 1;
    }
  else
    {
    $new_warehouse = 0;
    }
  if(isset($info['edit_warehouse']))
    {
    $edit_warehouse = 1;
    }
  else
    {
    $edit_warehouse = 0;
    }
  if(isset($info['delete_warehouse']))
    {
    $delete_warehouse = 1;
    }
  else
    {
    $delete_warehouse = 0;
    }
  if(isset($info['all_squotation']))
    {
    $all_squotation = 1;
    }
  else
    {
    $all_squotation = 0;
    }
  if(isset($info['new_squotation']))
    {
    $new_squotation = 1;
    }
  else
    {
    $new_squotation = 0;
    }
  if(isset($info['edit_squotation']))
    {
    $edit_squotation = 1;
    }
  else
    {
    $edit_squotation = 0;
    }
  if(isset($info['delete_squotation']))
    {
    $delete_squotation = 1;
    }
  else
    {
    $delete_squotation = 0;
    }
  if(isset($info['new_schedule']))
    {
    $new_schedule = 1;
    }
  else
    {
    $new_schedule = 0;
    }
  if(isset($info['edit_schedule']))
    {
    $edit_schedule = 1;
    }
  else
    {
    $edit_schedule = 0;
    }
  if(isset($info['delete_schedule']))
    {
    $delete_schedule = 1;
    }
  else
    {
    $delete_schedule = 0;
    }

  $fdata = [
    'new_product'        => $new_product,
    'edit_product'       => $edit_product,
    'delete_product'     => $delete_product,
    'store_product'      => $store_product,
    'new_service'        => $new_service,
    'edit_service'       => $edit_service,
    'delete_service'     => $delete_service,
    'all_purchase'       => $all_purchase,
    'new_purchase'       => $new_purchase,
    'edit_purchase'      => $edit_purchase,
    'delete_purchase'    => $delete_purchase,
    'approve_purchase'   => $approve_purchase,
    'all_sale'           => $all_sale,
    'new_sale'           => $new_sale,
    'edit_sale'          => $edit_sale,
    'delete_sale'        => $delete_sale,
    'approve_sale'       => $approve_sale,
    'all_sreturn'        => $all_sreturn,
    'new_sreturn'        => $new_sreturn,
    'edit_sreturn'       => $edit_sreturn,
    'delete_sreturn'     => $delete_sreturn,
    'all_preturn'        => $all_preturn,
    'new_preturn'        => $new_preturn,
    'edit_preturn'       => $edit_preturn,
    'delete_preturn'     => $delete_preturn,
    'all_costing'        => $all_costing,
    'new_costing'        => $new_costing,
    'edit_costing'       => $edit_costing,
    'delete_costing'     => $delete_costing,
    'approve_costing'    => $approve_costing,
    'all_requisition'    => $all_requisition,
    'new_requisition'    => $new_requisition,
    'edit_requisition'   => $edit_requisition,
    'delete_requisition' => $delete_requisition,
    'approve_requisition' => $approve_requisition,
    'all_rmdelivery'     => $all_rmdelivery,
    'new_rmdelivery'     => $new_rmdelivery,
    'edit_rmdelivery'    => $edit_rmdelivery,
    'delete_rmdelivery'  => $delete_rmdelivery,
    'all_fgrequisition'  => $all_fgrequisition,
    'new_fgrequisition'  => $new_fgrequisition,
    'edit_fgrequisition' => $edit_fgrequisition,
    'delete_fgrequisition' => $delete_fgrequisition,
    'approve_fgrequisition' => $approve_fgrequisition,
    'all_fgdelivery'     => $all_fgdelivery,
    'new_fgdelivery'     => $new_fgdelivery,
    'edit_fgdelivery'    => $edit_fgdelivery,
    'delete_fgdelivery'  => $delete_fgdelivery,
    'all_manufacture'    => $all_manufacture,
    'new_manufacture'    => $new_manufacture,
    'edit_manufacture'   => $edit_manufacture,
    'delete_manufacture' => $delete_manufacture,
    'approve_manufacture' => $approve_manufacture,
    'all_vmanufacture'   => $all_vmanufacture,
    'new_vmanufacture'   => $new_vmanufacture,
    'edit_vmanufacture'  => $edit_vmanufacture,
    'delete_vmanufacture' => $delete_vmanufacture,
    'approve_vmanufacture' => $approve_vmanufacture,
    'all_omanufacture'   => $all_omanufacture,
    'new_omanufacture'   => $new_omanufacture,
    'edit_omanufacture'  => $edit_omanufacture,
    'delete_omanufacture' => $delete_omanufacture,
    'approve_omanufacture' => $approve_omanufacture,
    'new_vendor'         => $new_vendor,
    'edit_vendor'        => $edit_vendor,
    'delete_vendor'      => $delete_vendor,
    'new_mreceive'       => $new_mreceive,
    'edit_mreceive'      => $edit_mreceive,
    'delete_mreceive'    => $delete_mreceive,
    'new_rvoucher'       => $new_rvoucher,
    'edit_rvoucher'      => $edit_rvoucher,
    'delete_rvoucher'    => $delete_rvoucher,
    'new_pvoucher'       => $new_pvoucher,
    'edit_pvoucher'      => $edit_pvoucher,
    'delete_pvoucher'    => $delete_pvoucher,
    'new_cvoucher'       => $new_cvoucher,
    'edit_cvoucher'      => $edit_cvoucher,
    'delete_cvoucher'    => $delete_cvoucher,
    'new_jvoucher'       => $new_jvoucher,
    'edit_jvoucher'      => $edit_jvoucher,
    'delete_jvoucher'    => $delete_jvoucher,
    'new_group'          => $new_group,
    'edit_group'         => $edit_group,
    'delete_group'       => $delete_group,
    'new_ledger'         => $new_ledger,
    'edit_ledger'        => $edit_ledger,
    'delete_ledger'      => $delete_ledger,
    'new_particular'     => $new_particular,
    'edit_particular'    => $edit_particular,
    'delete_particular'  => $delete_particular,
    'new_employee'       => $new_employee,
    'edit_employee'      => $edit_employee,
    'delete_employee'    => $delete_employee,
    'new_user'           => $new_user,
    'edit_user'          => $edit_user,
    'delete_user'        => $delete_user,
    'new_sstructure'     => $new_sstructure,
    'edit_sstructure'    => $edit_sstructure,
    'delete_sstructure'  => $delete_sstructure,
    'new_payment'        => $new_payment,
    'edit_payment'       => $edit_payment,
    'delete_payment'     => $delete_payment,
    'new_attendance'     => $new_attendance,
    'out_attendance'     => $out_attendance,
    'delete_attendance'  => $delete_attendance,
    'new_leave_day'      => $new_leave_day,
    'edit_leave_day'     => $edit_leave_day,
    'delete_leave_day'   => $delete_leave_day,
    'new_lapply'         => $new_lapply,
    'edit_lapply'        => $edit_lapply,
    'delete_lapply'      => $delete_lapply,
    'approve_leave'      => $approve_leave,
    'new_fbouns'         => $new_fbouns,
    'edit_fbouns'        => $edit_fbouns,
    'delete_fbouns'      => $delete_fbouns,
    'new_pbouns'         => $new_pbouns,
    'edit_pbouns'        => $edit_pbouns,
    'delete_pbouns'      => $delete_pbouns,
    'new_wday'           => $new_wday,
    'edit_wday'          => $edit_wday,
    'delete_wday'        => $delete_wday,
    'new_otime'          => $new_otime,
    'edit_otime'         => $edit_otime,
    'delete_otime'       => $delete_otime,
    'new_category'       => $new_category,
    'edit_category'      => $edit_category,
    'delete_category'    => $delete_category,
    'new_sub_category'   => $new_sub_category,
    'edit_sub_category'  => $edit_sub_category,
    'delete_sub_category' => $delete_sub_category,
    'new_unit'           => $new_unit,
    'edit_unit'          => $edit_unit,
    'delete_unit'        => $delete_unit,
    'new_utype'          => $new_utype,
    'edit_utype'         => $edit_utype,
    'delete_utype'       => $delete_utype,
    'new_location'       => $new_location,
    'edit_location'      => $edit_location,
    'delete_location'    => $delete_location,
    'new_department'     => $new_department,
    'edit_department'    => $edit_department,
    'delete_department'  => $delete_department,
    'new_designation'    => $new_designation,
    'edit_designation'   => $edit_designation,
    'delete_designation' => $delete_designation,
    'new_book_size'      => $new_book_size,
    'edit_book_size'     => $edit_book_size,
    'delete_book_size'   => $delete_book_size,
    'new_warehouse'      => $new_warehouse,
    'edit_warehouse'     => $edit_warehouse,
    'delete_warehouse'   => $delete_warehouse,
    'all_squotation'     => $all_squotation,
    'new_squotation'     => $new_squotation,
    'edit_squotation'    => $edit_squotation,
    'delete_squotation'  => $delete_squotation,
    'new_schedule'       => $new_schedule,
    'edit_schedule'      => $edit_schedule,
    'delete_schedule'    => $delete_schedule,
    'upby'               => $_SESSION['uid']
                ];
    //var_dump($data2); exit();
  $result3 = $this->pm->update_data('tbl_user_f_permission',$fdata,$where);

    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> User Page and Function Access add Successfully !</h4>
      </div>'
          ];    
    

  $this->session->set_userdata($sdata);
  redirect('userAccess');
}




	#########################################################
	#				/* Pages End */							#
	#########################################################


############################################################################
}   	/* Code Ends Here */
############################################################################