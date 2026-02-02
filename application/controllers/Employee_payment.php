<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Employee_payment extends CI_Controller{

public function __construct()
  {
  parent::__construct();       
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}

public function index()
  {
  $data['title'] = 'Employee Payments';

  $field = array(
    'emp_payment' => 'emp_payment.*',
    'employees' => 'employees.empName,employees.empCode'
          );
  $join = array(
    'employees' => 'emp_payment.empid = employees.empid'
          );
  $other = array(
    'order_by' => 'empPid',
    'join' => 'left'
          );
  
  $data['employees'] = $this->pm->get_data('emp_payment',false,$field,$join,$other);

  $this->load->view('employeePayment/payment_list',$data);
}

public function new_emp_payment()
  {
  $data['title'] = 'Employee Payment';
  $where = array(
    'status' => 'Active'
          );
  $data['employees'] = $this->pm->get_data('employees',$where);
  $data['account'] = $this->pm->get_transaction_account_data();

  $this->load->view('employeePayment/new_payment',$data);
}

// public function get_emp_salary_data()
//   {
//   $section = $this->pm->get_emp_salary_data($_POST['id'],$_POST['id2'],$_POST['id3']);
//   $someJSON = json_encode($section);
//   echo $someJSON;
// }
public function get_emp_salary_data()
  {
  $info = $this->input->post();
  
  $year = $info['id'];
  $month = $info['id2'];
  $id3 = $info['id3'];
  //$month = 01;
  //$year = 2021;
  
  $employee = $this->pm->get_emp_salary_data($month,$year,$id3);
  
  $str = '';
  foreach($employee as $value)
    {
    $empid = $value->empid;
    
    $struct = $this->db->select('*')
                ->from('salary_structure')
                ->where('ssid',1)
                ->get()
                ->row();
                
    $basic = (($struct->basic*$value->salary)/100);
    $hrent = (($struct->hrent*$value->salary)/100);
    $medical = (($struct->medical*$value->salary)/100);
    $transport = (($struct->transport*$value->salary)/100);
    
    $empin = $this->pm->get_emp_inattendence_data($empid,$month,$year);
    $empout = $this->pm->get_emp_outattendence_data($empid,$month,$year);
    if($empin >= 3)
      {
      $lfAmount = (($struct->basic/31)*$empin);
      }
    else
      {
      $lfAmount = 0;
      }
    if($empout > 0)
      {
      $afAmount = (($struct->basic/26)*$empout);
      }
    else
      {
      $afAmount = 0;
      }
    $str.="<tr>
      <td>".$value->empName."<input type='hidden' name='empid[]' value='".$empid."' required ></td>
      <td>".$basic."<input type='hidden' name='basic[]' id='basic_".$empid."' value='".$basic."' required ></td>
      <td>".$hrent."<input type='hidden' name='homre[]' id='homre_".$empid."' value='".$hrent."' required ></td>
      <td>".$medical."<input type='hidden' name='medical[]' id='medical_".$empid."' value='".$medical."' required ></td>
      <td>".$transport."<input type='hidden' name='transport[]' id='transport_".$empid."' value='".$transport."' required ></td>
      <td>".$value->salary."<input type='hidden' name='salary[]' id='salary_".$empid."' value='".$value->salary."' required ></td>
      <td><input type='text' class='form-control' name='wAllowance[]' id='wAllowance_".$empid."' onkeyup='totalSalary(".$empid.")' value='0' ></td>
      <td><input type='text' class='form-control' name='hAllowance[]' id='hAllowance_".$empid."' onkeyup='totalSalary(".$empid.")' value='0' ></td>
      <td><input type='text' class='form-control' name='pFund[]' id='pFund_".$empid."' onkeyup='totalSalary(".$empid.")' value='0' ></td>
      <td><input type='text' class='form-control' name='aPayment[]' id='aPayment_".$empid."' onkeyup='totalSalary(".$empid.")' value='0' ></td>
      <td>".$lfAmount."<input type='hidden' class='form-control' name='lfAmount[]' id='lfAmount_".$empid."' onkeyup='totalSalary(".$empid.")' value='".$lfAmount."' ></td>
      <td>".$afAmount."<input type='hidden' class='form-control' name='afAmount[]' id='afAmount_".$empid."' onkeyup='totalSalary(".$empid.")' value='".$afAmount."' ></td>
      <td><input type='text' class='form-control' name='lAmount[]' id='lAmount_".$empid."' onkeyup='totalSalary(".$empid.")' value='0' ></td>
      <td><input type='text' class='form-control' name='bAmount[]' id='bAmount_".$empid."' onkeyup='totalSalary(".$empid.")' value='0' ></td>
      <td><input type='text' class='form-control' name='ddAmount[]' id='ddAmount_".$empid."' onkeyup='totalSalary(".$empid.")' value='0' ></td>
      <td><input type='text' class='form-control' name='tPayment[]' id='payment_".$empid."' value='".$value->salary."'required readonly ></td>
      </tr>";
    }
  echo json_encode($str);
}

public function get_emp_salary()
  {
  $id = $this->input->post('id');
  $id2 = $this->input->post('id2');
  $id3 = $this->input->post('id3');

  $products = $this->pm->get_salary_emp($id,$id2);

  $str='';
  foreach($products as $value)
    {
    $empid = $value->employeeID;

    if($id3 != 0)
      {
      $fbonus = $this->db->select("bAmount")
                      ->from('festival_bonus')
                      ->where('fb_id',$id3)
                      ->get()
                      ->row();

      $fb = $fbonus->bAmount;

      $fba = $fb*$value->empSalary;
      }
    else
      {
      $fba = 0;
      }

    $pbonus = $this->db->select("SUM(bonus) as tpba")
                  ->from('prf_bonus')
                  ->where('empid',$empid)
                  ->where('year',$id)
                  ->where('month',$id2)
                  ->get()
                  ->row();
    if($pbonus->tpba > 0)
      {
      $pba = $pbonus->tpba;
      }
    else
      {
      $pba = 0;
      }
    
    $otbonus = $this->db->select("SUM(pAmount) as totba")
                  ->from('overtime_payment')
                  ->where('employee',$empid)
                  ->where('year',$id)
                  ->where('month',$id2)
                  ->get()
                  ->row();

    if($otbonus->totba > 0)
      {
      $otba = $otbonus->totba;
      }
    else
      {
      $otba = 0;
      }

    $lpbonus = $this->db->select("SUM(pAmount) as tlpa")
                  ->from('leave_payment')
                  ->where('employee',$empid)
                  ->where('year',$id)
                  ->where('month',$id2)
                  ->get()
                  ->row();

    if($lpbonus->tlpa > 0)
      {
      $lpba = $lpbonus->tlpa;
      }
    else
      {
      $lpba = 0;
      }

    $tpa = (($fba+$pba+$otba+$value->empSalary)-$lpba);

    $str.="<tr>
    <td><input type='checkbox' name='checkbox[]' value='".$value->employeeID."' ></td>
    <td>".$value->empName.' ( '.$value->empId.' )'."</td>
    <td>".$value->dept_name."</td>
    <td>".$fba."</td>
    <td>".$pba."</td>
    <td>".$otba."</td>
    <td>".$lpba."</td>
    <td>".$value->empSalary."</td>
    <td>".$tpa."</td></tr>";
    }
    //var_dump($str); exit();
  echo json_encode($str);
}

public function save_employee_payment()
  {        
  $info = $this->input->post();

  $length = count($info['empid']);
  for($i = 0; $i < $length; $i++)
    {
    $emps = array(
      'empid'       => $info['empid'][$i],
      'month'       => $info['month'],
      'year'        => $info['year'],
      'basic'       => $info['basic'][$i],
      'salary'      => $info['salary'][$i],
      'wAllowance'  => $info['wAllowance'][$i],
      'waAmount'    => (($info['basic'][$i]/26)*$info['wAllowance'][$i]),
      'hAllowance'  => $info['hAllowance'][$i],
      'haAmount'    => ((($info['basic'][$i]/26)*$info['hAllowance'][$i])*1.5),
      'pFund'       => $info['pFund'][$i],
      'aPayment'    => $info['aPayment'][$i],
      'lfAmount'    => $info['lfAmount'][$i],
      'afAmount'    => $info['afAmount'][$i],
      'uLeave'      => $info['lAmount'][$i],
      'lAmount'     => ((($info['basic'][$i]/26)*$info['lAmount'][$i])*1.5),
      'bAmount'     => $info['bAmount'][$i],
      'ddAmount'    => $info['ddAmount'][$i],
      'tPayment'    => $info['tPayment'][$i],
      'accountType' => 'L',
      'accountNo'   => $info['accountNo'],
      'note'        => $info['note'],
      'regby'       => $_SESSION['uid']
              );
        //var_dump($emps); exit();
    $result = $this->pm->insert_data('emp_payment',$emps);
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Employee Payments add Successfully !</h4>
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
  redirect('empPayment');
}

public function emp_payment_details($id)
  {
  $data['title'] = 'Employee Payment';

  $data['company'] = $this->pm->company_details();

  $where = array(
    'empPid' => $id
        );
  $field = array(
        'emp_payment' => 'emp_payment.*',
        'employees' => 'employees.empName,employees.empaddress,employees.phone,employees.email,employees.empCode',
        'department' => 'department.*',
        'com_profile' => 'com_profile.com_pid,com_profile.com_name'
            );
    $join = array(
        'employees' => 'employees.empid = emp_payment.empid',
        'department' => 'department.dptid = employees.dpt_id',
        'com_profile' => 'com_profile.compid = emp_payment.compid'
            );
  $other = array(
    'join' => 'left'
          );
  $collection = $this->pm->get_data('emp_payment',$where,$field,$join,$other);
  $data['empp'] = $collection[0];

  $this->load->view('employeePayment/emppDetails',$data);
}

public function delete_employee_payment($id)
  {        
  $emps = array(
    'empPid' => $id
            );
        //var_dump($emps); exit();
  $result = $this->pm->delete_data('emp_payment',$emps);

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Employee Payments delete Successfully !</h4>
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
  redirect('empPayment');
}

public function emp_payment_report()
  {
  $data = ['title' => 'Employee Payment Report'];
  $data['company'] = $this->pm->company_details();
  $data['employees'] = $this->pm->get_data('employees',false);
    
  if(isset($_GET['search']))
    {
    $report = $_GET['reports'];
    
    if($report == 'monthlyReports')
      {
      $month = $_GET['month'];
      $data['month'] = $month;
      $year = $_GET['year'];
      $data['year'] = $year;
  
      if($month == 1)
        {
        $name = 'January';
        }
      else if($month == 2)
        {
        $name = 'February';
        }
      else if($month == 3)
        {
        $name = 'March';
        }
      else if($month == 4)
        {
        $name = 'April';
        }
      else if($month == 5)
        {
        $name = 'May';
        }
      else if($month == 6)
        {
        $name = 'June';
        }
      else if($month == 7)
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
      $empid = $_GET['memployee'];
        //var_dump($month); var_dump($year); var_dump($empid); exit();
      $data['payment'] = $this->pm->get_memp_payment_data($month,$year,$empid);
      }
    else if ($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      $empid = $_GET['yemployee'];

      $data['payment'] = $this->pm->get_yemp_payment_data($year,$empid);
      }
    }
  else
    {
    $data['payment'] = $this->pm->get_emp_payment_data();
    }
    //var_dump('Hello');
  $this->load->view('employeePayment/empp_report',$data);
}







}