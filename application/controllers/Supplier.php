<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Supplier extends CI_Controller {

function __construct(){
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}


public function supplier_report()
  {
  $data = ['title' => 'Account Payable Reports'];
  $where = [
    'satid' => 9
        ];
  $data['supplier'] = $this->pm->get_data('child_atype',$where);
  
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
    else if($report == 'monthlyReports')
      {
      $month = $_GET['month'];
      $data['month'] = $month;
      $year = $_GET['year'];
      $data['year'] = $year;
        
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

  $this->load->view('suppliers/supplier_report',$data);
}

public function supplier_ledger()
  {
  $data = ['title' => 'Account Payable'];
  $where = [
    'satid' => 9
        ];
  $data['supplier'] = $this->pm->get_data('child_atype',$where);
  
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

      $sid = $_GET['dsupplier'];
      $where = array('caid' => $sid);

      $data['supp'] = $this->pm->get_data('child_atype',$where);
      $data['voucher'] = $this->pm->get_dsvoucher_data($sdate,$edate,$sid);
      }
    else if($report == 'monthlyReports')
      {
      $month = $_GET['month'];
      $data['month'] = $month;
      $year = $_GET['year'];
      $data['year'] = $year;
        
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

      $sid = $_GET['msupplier'];
      $where = array('caid' => $sid);

      $data['supp'] = $this->pm->get_data('child_atype',$where);
      $data['voucher'] = $this->pm->get_msvoucher_data($month,$year,$sid);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;

      $sid = $_GET['ysupplier'];
      $where = array('caid' => $sid);

      $data['supp'] = $this->pm->get_data('child_atype',$where);
      $data['voucher'] = $this->pm->get_ysvoucher_data($year,$sid);
      }
    else if($report == 'ocust')
      {
      $data['report'] = $report;
      $sid = $_GET['supplier'];
      $where = array('caid' => $sid);

      $data['supp'] = $this->pm->get_data('child_atype',$where);
      $data['voucher'] = $this->pm->get_svoucher_data($sid);
      }
    }
  else
    {
    }
    //var_dump('Hello');
  $this->load->view('suppliers/supplier_ledger',$data);
}




}