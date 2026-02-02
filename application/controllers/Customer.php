<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');
    
class Customer extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}

public function all_customer_reports()
  {
  $data = ['title' => 'Account Receivable Report'];
  $where = [
    'matid' => 4
        ];
  $data['customer'] = $this->pm->get_data('child_atype',$where);
    //var_dump($data['customer']); exit();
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

  $this->load->view('customers/customerReport',$data);
}

public function customer_ledger_report()
  {
  $data = ['title' => 'Account Receivable Report'];
  $where = [
    'matid' => 4
        ];
  $data['customer'] = $this->pm->get_data('child_atype',$where);
  $data['company'] = $this->pm->company_details();

  if(isset($_GET['search']))
    {
    $report = $_GET['reports'];
    
    if($report == 'dailyReports')
      {
      $sdate = date("Y-m-d", strtotime($_GET['sdate']));
      $edate = date("Y-m-d", strtotime($_GET['edate']));
      $custid = $_GET['dcustomer'];
      $data['sdate'] = $sdate;
      $data['edate'] = $edate;
      $data['report'] = $report;

      $cwhere = array('caid' => $custid);

      $data['cust'] = $this->pm->get_data('child_atype',$cwhere);
      $data['voucher'] = $this->pm->voucher_dcust_ledger_data($custid,$sdate,$edate);
      }
    else if($report == 'monthlyReports')
      {
      $month = $_GET['month'];
      $data['month'] = $month;
      $year = $_GET['year'];
      $data['year'] = $year;
      $custid = $_GET['mcustomer'];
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

      $cwhere = array('caid' => $custid);

      $data['cust'] = $this->pm->get_data('child_atype',$cwhere);
      $data['voucher'] = $this->pm->voucher_mcust_ledger_data($custid,$month,$year);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      $custid = $_GET['ycustomer'];

      $cwhere = array('caid' => $custid);

      $data['cust'] = $this->pm->get_data('child_atype',$cwhere);
      $data['voucher'] = $this->pm->voucher_ycust_ledger_data($custid,$year);
      }
    else if($report == 'ocust')
      {
      $data['report'] = $report;
      $custid = $_GET['customer'];

      $cwhere = array('caid' => $custid);

      $data['cust'] = $this->pm->get_data('child_atype',$cwhere);
      $data['voucher'] = $this->pm->voucher_cust_ledger_data($custid);
      }
    }
  else
    {
    
    }
    
  $this->load->view('customers/customerLedger',$data);
}




}