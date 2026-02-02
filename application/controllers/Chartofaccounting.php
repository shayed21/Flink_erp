<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Chartofaccounting extends CI_Controller
  {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}



public function major_account_type_list()
  {
  $data['title'] = 'Groups';

  $other = array(
    // 'order_by' => 'matid',
    'join' => 'left',
      );
  $field = array(
    'major_atype' => 'major_atype.*',
    'caccount_type' => 'caccount_type.catName',
      );
  $join = array(
    'caccount_type' => 'caccount_type.catid = major_atype.catid',
      );
  
  $data['caccount'] = $this->pm->get_data('major_atype',false,$field,$join,$other);
  $data['atype'] = $this->pm->get_data('caccount_type',false);

  $this->load->view('accounting/major_account', $data);
}

public function save_major_account_type()
  {
  $info = $this->input->post();

  $data = array(
    'catid'   => $info['catid'],
    'scaType' => $info['scaType'],
    'mCode'   => $info['mCode'],
    'regby'   => $_SESSION['uid'],
        );

  $result = $this->pm->insert_data('major_atype',$data);

  if($result)
    {
    $sdata = [
      'exception' => '<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Major Account type add Successfully !</h4></div>',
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
  redirect('mAType');
}

public function get_major_account_type_data()
  {
  $grup = $this->pm->get_major_account_type_data($_POST['id']);
  $someJSON = json_encode($grup);
  echo $someJSON;
}

public function update_major_account_type()
  {
  $info = $this->input->post();

  $where = array(
    'matid' => $info['matid'],
        );
  $data = array(
    'catid'   => $info['catid'],
    'scaType' => $info['scaType'],
    'mCode'   => $info['mCode'],
    'status'  => $info['status'],
    'upby'    => $_SESSION['uid'],
        );

  $result = $this->pm->update_data('major_atype',$data,$where);

  if($result)
    {
    $sdata = [
      'exception' => '<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Major Account Type Update Successfully !</h4></div>',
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
  redirect('mAType');
}

public function delete_major_account_type($id)
  {
  $where = array(
    'matid' => $id,
        );

  $result = $this->pm->delete_data('major_atype',$where);

  if($result)
    {
    $sdata = [
      'exception' => '<div class="alert alert-danger alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Major Account type delete Successfully !</h4></div>',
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
  redirect('mAType');
}

public function sub_account_type_list()
  {
  $data['title'] = 'Ledgers';

  $other = array(
    'order_by' => 'satid',
    'join' => 'left',
      );
  $field = array(
    'sub_atype' => 'sub_atype.*',
    'caccount_type' => 'caccount_type.catName',
    'major_atype' => 'major_atype.scaType'
      );
  $join = array(
    'caccount_type' => 'caccount_type.catid = sub_atype.catid',
    'major_atype' => 'major_atype.matid = sub_atype.matid'
      );
  
  $data['caccount'] = $this->pm->get_data('sub_atype',false,$field,$join,$other);
  $data['atype'] = $this->pm->get_data('caccount_type',false);

  $this->load->view('accounting/sub_account', $data);
}

public function get_sub_account_data()
  {
  $grup = $this->pm->get_sub_account_data($_POST['id']);
  $someJSON = json_encode($grup);
  echo $someJSON;
}

public function save_sub_account_type()
  {
  $info = $this->input->post();

  $data = array(
    'catid'  => $info['atype'],
    'matid'  => $info['sAccount'],
    'caType' => $info['catype'],
    'caCode' => $info['caCode'],
    'regby'  => $_SESSION['uid'],
        );

  $result = $this->pm->insert_data('sub_atype',$data);

  if($result)
    {
    $sdata = [
      'exception' => '<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Sub Account type add Successfully !</h4></div>',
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
  redirect('sAType');
}

public function get_chart_account_type_data()
  {
  $grup = $this->pm->get_chart_account_type_data($_POST['id']);
  $someJSON = json_encode($grup);
  echo $someJSON;
}

public function update_sub_account_type()
  {
  $info = $this->input->post();

  $where = array(
    'satid' => $info['satid'],
        );
  $data = array(
    'catid'  => $info['atype'],
    'matid'  => $info['sAccount'],
    'caType' => $info['catype'],
    'caCode' => $info['caCode'],
    'status' => $info['status'],
    'upby'   => $_SESSION['uid'],
        );

  $result = $this->pm->update_data('sub_atype',$data,$where);

  if($result)
    {
    $sdata = [
      'exception' => '<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Sub Account Type Update Successfully !</h4></div>',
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
  redirect('sAType');
}

public function delete_chart_of_account_type($id)
  {
  $where = array(
    'satid' => $id,
        );

  $result = $this->pm->delete_data('sub_atype',$where);

  if($result)
    {
    $sdata = [
      'exception' => '<div class="alert alert-danger alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Sub Account type delete Successfully !</h4></div>',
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
  redirect('sAType');
}

//////////// Start Particulars /////////////////////////

public function child_account_type_list()
  {
  $data['title'] = 'Particulars';
  
  $other = array(
    'order_by' => 'caid',
    'join' => 'left',
       );
  $field = array(
    'child_atype'   => 'child_atype.*',
    'caccount_type' => 'caccount_type.catName',
    'major_atype'   => 'major_atype.scaType',
    'sub_atype'     => 'sub_atype.caType',
        );
  $join = array(
    'caccount_type' => 'caccount_type.catid = child_atype.catid',
    'major_atype'   => 'major_atype.matid = child_atype.matid',
    'sub_atype'     => 'sub_atype.satid = child_atype.satid',
        );
  if($_SESSION['role'] > 2 && $_SESSION['role'] != 16 )
    {
    $where = array(
      'child_atype.compid' => $_SESSION['compid']
            );
    $data['caccount'] = $this->pm->get_data('child_atype',$where,$field,$join,$other);
    }
  else
    {
    $data['caccount'] = $this->pm->get_data('child_atype',false,$field,$join,$other);
    }
  $this->load->view('accounting/child_account',$data);
}

public function new_child_account_type()
  {
  $data['title'] = 'Add Particulars';
  
  $data['atype'] = $this->pm->get_data('caccount_type',false);
  $data['subtype'] = $this->pm->get_data('sub_atype',false);

  $this->load->view('accounting/new_child_account',$data);
}

public function get_account_type()
  {
  $where = array(
    'matid' => $_POST['id'],
        );
  $grup = $this->pm->get_data('sub_atype',$where);
  $someJSON = json_encode($grup);
  echo $someJSON;
}

public function get_chaild_account_data()
  {
  $grup = $this->pm->get_chaild_account_data($_POST['id']);
  $someJSON = json_encode($grup);
  echo $someJSON;
}

public function save_child_ledger_data()
  {
  $data = array(
    'satid'     => $_POST['satid'],
    'pAmount'   => $_POST['pAmount'],
    'depMethod' => $_POST['depMethod'],
    'depRate'   => $_POST['depRate'],
    'assetLife' => $_POST['assetLife'],
    'depEffect' => $_POST['depEffect'],
    'location'  => $_POST['location']
        );
        //var_dump($data); exit();
  $this->session->set_userdata($data);
}

public function save_child_account()
  {
  $info = $this->input->post();

  $led = $this->db->select('*')
                  ->from('sub_atype')
                  ->limit(1) 
                  ->where('satid',$info['catype'])
                  // ->order_by('caCode','DESC')
                  ->get()
                  ->row();
  $par = $this->db->select('chCode')
                  ->from('child_atype')
                  ->limit(1) 
                  ->where('satid',$info['catype'])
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
    'compid'    => $_SESSION['compid'],
    'catid'     => $led->catid,
    'matid'     => $led->matid,
    'satid'     => $info['catype'],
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
  
  if(isset($_SESSION['satid']) && $_SESSION['satid'] == $info['catype'])
    {
    $ldata = array(
      'caid'      => $result,
      'pAmount'   => $_SESSION['pAmount'],
      'depMethod' => $_SESSION['depMethod'],
      'depRate'   => $_SESSION['depRate'],
      'assetLife' => $_SESSION['assetLife'],
      'depEffect' => $_SESSION['depEffect'],
      'location'  => $_SESSION['location'],
      'regby'     => $_SESSION['uid']
            );
    $this->pm->insert_data('child_aledger',$ldata);
    $this->session->unset_userdata($ldata);
    unset($ldata);
    }
    
  if($result)
    {
    $sdata = [
      'exception' => '<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Child Account add Successfully !</h4></div>',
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
  redirect('newCAccount');
}

public function edit_child_account($id)
  {
  $data['title'] = 'Update Particulars';
  
  $where = array(
    'caid' => $id
        );
  $other = array(
    'join' => 'left',
       );
  $field = array(
    'child_atype'   => 'child_atype.*',
    'caccount_type' => 'caccount_type.catName',
    'major_atype'   => 'major_atype.scaType',
    'sub_atype'     => 'sub_atype.caType',
        );
  $join = array(
    'caccount_type' => 'caccount_type.catid = child_atype.catid',
    'major_atype'   => 'major_atype.matid = child_atype.matid',
    'sub_atype'     => 'sub_atype.satid = child_atype.satid',
        );
  $data['account'] = $this->pm->get_data('child_atype',$where,$field,$join,$other);
  $data['atype'] = $this->pm->get_data('caccount_type',false);
  $data['subtype'] = $this->pm->get_data('sub_atype',false);

  $this->load->view('accounting/edit_child_account',$data);
}

public function update_child_account()
  {
  $info = $this->input->post();
  
  $led = $this->db->select('catid,matid')
                ->from('sub_atype')
                ->limit(1) 
                ->where('satid',$info['catype'])
                ->get()
                ->row();
                  
  $where = array(
    'caid' => $info['caid']
        );
  $data = array(
    'catid'     => $led->catid,
    'matid'     => $led->matid,
    'satid'     => $info['catype'],
    'cadetails' => $info['cadetails'],
    'chMobile'  => $info['chMobile'],
    'chEmail'   => $info['chEmail'],
    'chAddress' => $info['chAddress'],
    'chCompany' => $info['chCompany'],
    'chType'    => $info['chType'],
    'chBalance' => $info['chBalance'],
    'status'    => $info['status'],
    'upby'      => $_SESSION['uid'],
        );
  $result = $this->pm->update_data('child_atype',$data,$where);
   
  if($result)
    {
    $sdata = [
      'exception' => '<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Child Account Update Successfully !</h4></div>',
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
  redirect('cAType');
}

public function delete_child_account($id)
  {
  $where = array(
    'caid' => $id,
        );
  $result = $this->pm->delete_data('child_atype',$where);
     
  if($result)
    {
    $sdata = [
      'exception' => '<div class="alert alert-danger alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Child Account delete Successfully !</h4></div>',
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
  redirect('cAType');
}

///////////////// End Particulars //////////////////////////////

public function chart_of_account_report()
  {
  $data = ['title' => 'Chart of Accounts'];
  $data['company'] = $this->pm->company_details();
  $data['heads'] = $this->pm->get_data('caccount_type',false);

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
                //var_dump($data['month']); exit();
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
      else if ($month == 6)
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

  $this->load->view('accounting/coa_reports',$data);
}

public function journal_entry_account_list()
  {
  $data = ['title' => 'Journal Entry'];
  $data['company'] = $this->pm->company_details();

  if(isset($_GET['search']))
    {
    $rtype = $_GET['rtype'];

    if($rtype == 'customer')
      {
      $data['rtype'] = $rtype;
      $report = $_GET['reports'];

      if($report == 'dailyReports')
        {
        $sdate = date("Y-m-d", strtotime($_GET['sdate']));
        $edate = date("Y-m-d", strtotime($_GET['edate']));
        $custid = $_GET['dcustomer'];
        $data['sdate'] = $sdate;
        $data['edate'] = $edate;
        $data['report'] = $report;

        $cwhere = array('custid' => $custid);

        $data['cust'] = $this->pm->get_data('customers',$cwhere);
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

        $cwhere = array('custid' => $custid);

        $data['cust'] = $this->pm->get_data('customers',$cwhere);
        $data['voucher'] = $this->pm->voucher_mcust_ledger_data($custid,$month,$year);
        } 
      else if($report == 'yearlyReports')
        {
        $year = $_GET['ryear'];
        $data['year'] = $year;
        $data['report'] = $report;
        $custid = $_GET['ycustomer'];

        $cwhere = array('custid' => $custid);

        $data['cust'] = $this->pm->get_data('customers',$cwhere);
        $data['voucher'] = $this->pm->voucher_ycust_ledger_data($custid,$year);
        }
      else if($report == 'ocust')
        {
        $data['report'] = $report;
        $custid = $_GET['customer'];

        $cwhere = array('custid' => $custid);

        $data['cust'] = $this->pm->get_data('customers',$cwhere);
        $data['voucher'] = $this->pm->voucher_cust_ledger_data($custid);
        }
      }
    else if($rtype == 'supplier')
      {
      $data['rtype'] = $rtype;
      $report = $_GET['reports'];

      if($report == 'dailysReports')
        {
        $sdate = date("Y-m-d", strtotime($_GET['ssdate']));
        $edate = date("Y-m-d", strtotime($_GET['esdate']));
        $data['sdate'] = $sdate;
        $data['edate'] = $edate;
        $data['report'] = $report;

        $sid = $_GET['dsupplier'];
        $where = array('supid' => $sid);

        $data['supp'] = $this->pm->get_data('suppliers', $where);
        $data['voucher'] = $this->pm->get_dsvoucher_data($sdate,$edate,$sid);
        } 
      else if($report == 'monthlysReports')
        {
        $month = $_GET['smonth'];
        $data['month'] = $month;
        $year = $_GET['syear'];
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

        $sid = $_GET['msupplier'];
        $where = array('supid' => $sid);

        $data['supp'] = $this->pm->get_data('suppliers',$where);
        $data['voucher'] = $this->pm->get_msvoucher_data($month,$year,$sid);
        }
      else if($report == 'yearlysReports')
        {
        $year = $_GET['rsyear'];
        $data['year'] = $year;
        $data['report'] = $report;

        $sid = $_GET['ysupplier'];
        $where = array('supid' => $sid);

        $data['supp'] = $this->pm->get_data('suppliers',$where);
        $data['voucher'] = $this->pm->get_ysvoucher_data($year,$sid);
        }
      else if($report == 'asupplier')
        {
        $data['report'] = $report;

        $sid = $_GET['supplier'];
        $where = array('supid' => $sid);

        $data['supp'] = $this->pm->get_data('suppliers', $where);
        $data['voucher'] = $this->pm->get_svoucher_data($sid);
        }
      }
    else
      {

      }
    }
  $this->load->view('accounting/journal_entry',$data);
}

public function balance_sheet_list()
  {
  $data = ['title' => 'Balance Sheet'];
  $data['company'] = $this->pm->company_details();
  $where = array(
    'catid <' => 4
        );
  $data['heads'] = $this->pm->get_data('caccount_type',$where);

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
      
      $data['product'] = $this->pm->get_dclosing_products_data($sdate,$edate);
      }
    else if($report == 'monthlyReports')
      {
      $month = $_GET['month'];
      $data['month'] = $month;
      $year = $_GET['year'];
      $data['year'] = $year;
                //var_dump($data['month']); exit();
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
      
      $data['product'] = $this->pm->get_mclosing_products_data($month,$year);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      
      $data['product'] = $this->pm->get_yclosing_products_data($year);
      }
    }
  else
    {
    $data['product'] = $this->pm->get_closing_products_data();
    }
    //var_dump($data['product']);exit();
  $this->load->view('accounting/balance_sheet', $data);
}

public function income_statement_list()
  {
  $data = ['title' => 'Profit Loss A/C'];
  $data['company'] = $this->pm->company_details();
  
  $data['heads'] = $this->pm->get_data('caccount_type',false);


  if(isset($_GET['search']))
    {
    $report = $_GET['reports'];
    // var_dump($_GET['plac']);exit();

    if($report == 'dailyReports')
      {
      $sdate = date("Y-m-d", strtotime($_GET['sdate']));
      $edate = date("Y-m-d", strtotime($_GET['edate']));
      $data['sdate'] = $sdate;
      $data['edate'] = $edate;
      $data['report'] = $report;
      
        //   $data['revenue'] = $this->pm->get_income_dis_data($sdate,$edate);
      $data['revenue'] = $this->pm->get_revenue_daily_data($sdate,$edate);
      $data['cogs'] = $this->pm->get_cogs_dis_data($sdate,$edate);
      $data['ocogs'] = $this->pm->get_ocogs_dis_data($sdate,$edate);
      $data['pcogs'] = $this->pm->get_pcogs_dis_data($sdate,$edate);
      $data['scogs'] = $this->pm->get_scogs_dis_data($sdate,$edate);
      $data['ecogs'] = $this->pm->get_ecogs_dis_data($sdate,$edate);
      $data['oincome'] = $this->pm->get_oincome_dis_data($sdate,$edate);
      $data['aexpense'] = $this->pm->get_aexpense_dis_data($sdate,$edate);
      $data['sexpense'] = $this->pm->get_sexpense_dis_data($sdate,$edate);
      $data['fexpense'] = $this->pm->get_fexpense_dis_data($sdate,$edate);
      $data['incgain'] = $this->pm->get_incgain_dis_data($sdate,$edate);
      $data['expgain'] = $this->pm->get_expgain_dis_data($sdate,$edate);
      $data['inctax'] = $this->pm->get_inctax_dis_data($sdate,$edate);
      $data['surplus'] = $this->pm->get_surplus_dis_data($sdate,$edate);
      $data['deftax'] = $this->pm->get_deftax_dis_data($sdate,$edate);
      $data['unrgain'] = $this->pm->get_unrgain_dis_data($sdate,$edate);
      $data['unrexp'] = $this->pm->get_unrexp_dis_data($sdate,$edate);
      $data['product'] = $this->pm->get_dclosing_products_data($sdate,$edate);
      }
    else if($report == 'monthlyReports')
      {
      $month = $_GET['month'];
      $data['month'] = $month;
      $year = $_GET['year'];
      $data['year'] = $year;
                //var_dump($data['month']); exit();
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
      
        // $data['revenue'] = $this->pm->get_income_mis_data($month,$year);
      $data['revenue'] = $this->pm->get_revenue_monthly_data($month,$year);
      $data['cogs'] = $this->pm->get_cogs_mis_data($month,$year);
      $data['ocogs'] = $this->pm->get_ocogs_mis_data($month,$year);
      $data['pcogs'] = $this->pm->get_pcogs_mis_data($month,$year);
      $data['scogs'] = $this->pm->get_scogs_mis_data($month,$year);
      $data['ecogs'] = $this->pm->get_ecogs_mis_data($month,$year);
      $data['oincome'] = $this->pm->get_oincome_mis_data($month,$year);
      $data['aexpense'] = $this->pm->get_aexpense_mis_data($month,$year);
      $data['sexpense'] = $this->pm->get_sexpense_mis_data($month,$year);
      $data['fexpense'] = $this->pm->get_fexpense_mis_data($month,$year);
      $data['incgain'] = $this->pm->get_incgain_mis_data($month,$year);
      $data['expgain'] = $this->pm->get_expgain_mis_data($month,$year);
      $data['inctax'] = $this->pm->get_inctax_mis_data($month,$year);
      $data['surplus'] = $this->pm->get_surplus_mis_data($month,$year);
      $data['deftax'] = $this->pm->get_deftax_mis_data($month,$year);
      $data['unrgain'] = $this->pm->get_unrgain_mis_data($month,$year);
      $data['unrexp'] = $this->pm->get_unrexp_mis_data($month,$year);
      $data['product'] = $this->pm->get_mclosing_products_data($month,$year);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      
        //$data['revenue'] = $this->pm->get_income_yis_data($year);
      $data['revenue'] = $this->pm->get_revenue_yearly_data($year);
      $data['cogs'] = $this->pm->get_cogs_yis_data($year);
      $data['ocogs'] = $this->pm->get_ocogs_yis_data($year);
      $data['pcogs'] = $this->pm->get_pcogs_yis_data($year);
      $data['scogs'] = $this->pm->get_scogs_yis_data($year);
      $data['ecogs'] = $this->pm->get_ecogs_yis_data($year);
      $data['oincome'] = $this->pm->get_oincome_yis_data($year);
      $data['aexpense'] = $this->pm->get_aexpense_yis_data($year);
      $data['sexpense'] = $this->pm->get_sexpense_yis_data($year);
      $data['fexpense'] = $this->pm->get_fexpense_yis_data($year);
      $data['incgain'] = $this->pm->get_incgain_yis_data($year);
      $data['expgain'] = $this->pm->get_expgain_yis_data($year);
      $data['inctax'] = $this->pm->get_inctax_yis_data($year);
      $data['surplus'] = $this->pm->get_surplus_yis_data($year);
      $data['deftax'] = $this->pm->get_deftax_yis_data($year);
      $data['unrgain'] = $this->pm->get_unrgain_yis_data($year);
      $data['unrexp'] = $this->pm->get_unrexp_yis_data($year);
      $data['product'] = $this->pm->get_yclosing_products_data($year);
      }
    }
  else
    {
    // $data['revenue'] = $this->pm->get_income_is_data();
    // $data['revenue'] = $this->pm->get_revenue_data();
    // $data['cogs'] = $this->pm->get_cogs_is_data();
    // $data['oincome'] = $this->pm->get_oincome_is_data();
    // $data['aexpense'] = $this->pm->get_aexpense_is_data();
    // $data['sexpense'] = $this->pm->get_sexpense_is_data();
    // $data['fexpense'] = $this->pm->get_fexpense_is_data();
    // $data['incgain'] = $this->pm->get_incgain_is_data();
    // $data['expgain'] = $this->pm->get_expgain_is_data();
    // $data['inctax'] = $this->pm->get_inctax_is_data();
    // $data['surplus'] = $this->pm->get_surplus_is_data();
    // $data['deftax'] = $this->pm->get_deftax_is_data();
    // $data['unrgain'] = $this->pm->get_unrgain_is_data();
    // $data['unrexp'] = $this->pm->get_unrexp_is_data();
    }
  
    //var_dump($data['unrgain']); var_dump($data['unrexp']); exit();

  $this->load->view('accounting/income_statement', $data);
}

public function trail_balance_list()
  {
  $data = ['title' => 'Trial Balance'];
  $data['company'] = $this->pm->company_details();
  $where = array(
    'status' => 'Active'
        );
  $data['matype'] = $this->pm->get_data('major_atype',$where);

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
                //var_dump($data['month']); exit();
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

  $this->load->view('accounting/trail_balance', $data);
}

public function general_ledger_list()
  {
  $data = ['title' => 'General Ledger'];
  $data['company'] = $this->pm->company_details();
  
  $data['caccount'] = $this->pm->get_credit_chart_account_data();
  $data['ledgers'] = $this->pm->get_ledgers_chart_account_data();
  $data['groups'] = $this->pm->get_groups_chart_account_data();
  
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
      $vuType = $_GET['dvuType'];
      $data['vuType'] = $vuType;
      
      $data['voucher'] = $this->pm->get_dvoucher_ledger_data($sdate,$edate,$vuType);
      }
    else if($report == 'monthlyReports')
      {
      $month = $_GET['month'];
      $data['month'] = $month;
      $year = $_GET['year'];
      $data['year'] = $year;
                //var_dump($data['month']); exit();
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
      else if ($month == 6)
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
      
      $vuType = $_GET['mvuType'];
      $data['vuType'] = $vuType;
      
      $data['voucher'] = $this->pm->get_mvoucher_ledger_data($month,$year,$vuType);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      $vuType = $_GET['yvuType'];
      $data['vuType'] = $vuType;
      //var_dump($year); var_dump($vuType); exit();
      $data['voucher'] = $this->pm->get_yvoucher_ledger_data($year,$vuType);
      }
    }
  else
    {
    $data['voucher'] = $this->pm->get_voucher_ledger_data();
    }
   //var_dump($data['voucher']); exit();
  $this->load->view('accounting/general_ledger', $data);
}

public function general_2ledger_list()
  {
  $data = ['title' => 'General Ledger'];
  $data['company'] = $this->pm->company_details();
  
  $data['caccount'] = $this->pm->get_credit_chart_account_data();
  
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
      $vuType = $_GET['dvuType'];
      $data['vuType'] = $vuType;
      
      $data['voucher'] = $this->pm->get_dvoucher_2ledger_data($sdate,$edate,$vuType);
      }
    else if($report == 'monthlyReports')
      {
      $month = $_GET['month'];
      $data['month'] = $month;
      $year = $_GET['year'];
      $data['year'] = $year;
                //var_dump($data['month']); exit();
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
      else if ($month == 6)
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
      
      $vuType = $_GET['mvuType'];
      $data['vuType'] = $vuType;
      
      $data['voucher'] = $this->pm->get_mvoucher_2ledger_data($month,$year,$vuType);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      $vuType = $_GET['yvuType'];
      $data['vuType'] = $vuType;
      //var_dump($year); var_dump($vuType); exit();
      $data['voucher'] = $this->pm->get_yvoucher_2ledger_data($year,$vuType);
      }
    }
  else
    {
    
    }
   //var_dump($data['voucher']); exit();
  $this->load->view('accounting/general_2ledger', $data);
}

public function voucher_ledger_report()
  {
  $data = ['title' => 'Voucher Ledger'];
  $data['company'] = $this->pm->company_details();
  $data['caccount'] = $this->pm->get_credit_chart_account_data();
  $data['ledgers'] = $this->pm->get_ledgers_chart_account_data();
  $data['groups'] = $this->pm->get_groups_chart_account_data();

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
      $vuType = $_GET['dvuType'];
      $data['vuType'] = $vuType;
      
      $data['voucher'] = $this->pm->get_dvoucher_ledger_data($sdate,$edate,$vuType);
      }
    else if($report == 'monthlyReports')
      {
      $month = $_GET['month'];
      $data['month'] = $month;
      $year = $_GET['year'];
      $data['year'] = $year;
                //var_dump($data['month']); exit();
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
      else if ($month == 6)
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
      
      $vuType = $_GET['mvuType'];
      $data['vuType'] = $vuType;
      
      $data['voucher'] = $this->pm->get_mvoucher_ledger_data($month,$year,$vuType);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      $vuType = $_GET['yvuType'];
      $data['vuType'] = $vuType;
      //var_dump($year); var_dump($vuType); exit();
      $data['voucher'] = $this->pm->get_yvoucher_ledger_data($year,$vuType);
      }
    }
  else
    {
    $data['voucher'] = $this->pm->get_voucher_ledger_data();
    }

  $this->load->view('accounting/voucher_ledger', $data);
}

public function straight_ledger_report()
  {
  $data = ['title' => 'Straight Report'];
  $data['company'] = $this->pm->company_details();
  
  $data['caccount'] = $this->pm->get_chart_ledger_account_data();

  if(isset($_GET['search']))
    {
    $year = $_GET['ryear'];
    $data['year'] = $year;
    $caid = $_GET['aType'];
    $data['caid'] = $caid;
      //var_dump($year); var_dump($vuType); exit();
    $data['voucher'] = $this->pm->get_ychart_ledger_data($year,$caid);
    }

  $this->load->view('accounting/straight_report', $data);
}

public function reducing_ledger_report()
  {
  $data = ['title' => 'Reducing Report'];
  $data['company'] = $this->pm->company_details();
  $data['caccount'] = $this->pm->get_chart_ledger_account_data();

  if(isset($_GET['search']))
    {
    $year = $_GET['ryear'];
    $data['year'] = $year;
    $caid = $_GET['aType'];
    $data['caid'] = $caid;
      //var_dump($year); var_dump($vuType); exit();
    $data['voucher'] = $this->pm->get_yrchart_ledger_data($year,$caid);
    }

  $this->load->view('accounting/reducing_report', $data);
}

public function equity_statement_report()
  {
  $data = ['title' => 'Equity Statement Report'];

  $data['company'] = $this->pm->company_details();

  if(isset($_GET['search']))
    {
    $data['fyear'] = $_GET['fyear'];
    $data['tyear'] = $_GET['tyear'];
    $data['dyear'] = (($_GET['tyear']-$_GET['fyear'])+1);
    }
  else
    {
    
    }
  $this->load->view('accounting/equity_statement_report',$data);
}



}