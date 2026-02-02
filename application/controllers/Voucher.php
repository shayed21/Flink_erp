<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Voucher extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}




public function received_voucher_list()
  {
  $data['title'] = 'Receipt Voucher';

  $where = array(
    'vuType' => 7,
    'vstatus' => 1,
    'compid' => $_SESSION['compid']
          );
  $other = array(
    'order_by' => 'vuid'
          );
  $data['vaucher'] = $this->pm->get_data('vaucher',$where,false,false,$other);

  $this->load->view('vouchers/received_voucher',$data);
}

public function new_received_voucher()
  {
  $data['title'] = 'Received Voucher';
                
  $data['caccount'] = $this->pm->get_credit_chart_account_data();
  $data['ledgers'] = $this->pm->get_ledgers_chart_account_data();
  $data['groups'] = $this->pm->get_groups_chart_account_data();

  $this->load->view('vouchers/new_rvoucher',$data);
}

public function get_voucher_details()
  {
  $sl = $this->input->post('sl');
  $account = '';
  $ledaccount = '';
  $groaccount = '';
  $caccount = $this->pm->get_data('child_atype',false);
  $laccount = $this->pm->get_data('sub_atype',false);
  $gaccount = $this->pm->get_data('major_atype',false);
    //   foreach($caccount as $value){
    //     $cbalance = $this->pm->account_current_balance($value->caid);
    //   }
  foreach($caccount as $cvalue)
    {
    $account .= "<option value='L".$cvalue['caid']."' >".$cvalue['cadetails']."</option>";
    }
  foreach($laccount as $lvalue)
    {
    if($lvalue['caType'] == 'Cash' || $lvalue['caType'] == 'Bank'){
      continue;
      }
    else
      {
      $ledaccount .= "<option value='G".$lvalue['satid']."' >".$lvalue['caType']."</option>";
      }
    }
  foreach($gaccount as $gvalue)
    {
    $groaccount .= "<option value='M".$gvalue['matid']."' >".$gvalue['scaType']."</option>";
    }
    //var_dump($products); exit();
  $str='';
  $str="<tr>
    <td><select class='form-control' name='vptype[]' id='vptype_".$sl."' onchange='totaldebitcredit(".$sl.")' required ><option value=''>Select One</option><option value='1'>Dr</option><option value='2'>Cr</option></select></td>
    <td><div style='width: 100%;'><select class='form-control select2' name='account[]' id='caType_".$sl."' onchange='totalcurrentbalance(".$sl.")' required ><option value=''>Select One</option>".$account.$ledaccount.$groaccount."</select></div><p style='font-style: italic; margin-left: 20px;' id='acBalance_".$sl."' ></p></td>
    <td><input type='text' class='form-control tDebit' name='dAmount[]' id='dAmount_".$sl."' onkeyup='calculatedebit()' value='0' required readonly='' ></td>
    <td><input type='text' class='form-control tCredit' name='cAmount[]' id='cAmount_".$sl."' onkeyup='calculatecredit()' value='0' required readonly='' ></td>
    <td><span class='item_remove btn btn-danger btn-sm' onClick='$(this).parent().parent().remove();'><i class='fa fa-trash'></i></span></td></tr>";
  echo json_encode($str);
}

public function save_reveived_voucher()
  {
  $info = $this->input->post();

  $query = $this->db->select('vuid')
                ->from('vaucher')
                ->limit(1)
                ->order_by('vuid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->vuid+1;
    }
  else
    {
    $sn = 1;
    }
  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d", $sn);

  $cusid = 'RV-'.$cn.$pc;

  $data = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['vuCode'],
    'vuType'   => 7,
    'tdAmount' => $info['tdAmount'],
    'tcAmount' => $info['tcAmount'],
    'notes'    => $info['note'],
    'regby'    => $_SESSION['uid']
            );
    
  $result = $this->pm->insert_data('vaucher',$data);
    //var_dump($vid); exit();
    
  $length = count($info['vptype']);
    //var_dump($length); exit();
  for($i = 0; $i < $length; $i++)
    {
    $partdata = array(
      'vuid'    => $result,
      'vptype'  => $info['vptype'][$i],
      'catype'  => substr($info['account'][$i],0,1),
      'caid'    => substr($info['account'][$i],1),
      'dAmount' => $info['dAmount'][$i],
      'cAmount' => $info['cAmount'][$i],
      'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
    $result2 = $this->pm->insert_data('voucher_particular',$partdata); 
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Received Voucher Add Successfully !</h4>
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
  redirect('rVoucher');
}

public function received_voucher_details($id)
  {
  $data['title'] = 'Receipt Voucher';

  $where = array(
    'vuid' => $id
        );

  $voucher = $this->pm->get_data('vaucher',$where);
  $data['voucher'] = $voucher[0];
  $other = array(
    'join' => 'left'
        );
  $field = array(
    'voucher_particular' => 'voucher_particular.*',
    'child_atype' => 'child_atype.cadetails'
        );
  $join = array(
    'child_atype' => 'child_atype.caid = voucher_particular.caid'
        );
  $data['pvoucher'] = $this->pm->get_data('voucher_particular',$where,$field,$join,$other);

  $data['company'] = $this->pm->company_details();

  $this->load->view('vouchers/view_rvoucher',$data);
}

public function received_voucher_edit($id)
  {
  $data['title'] = 'Receipt Voucher';

  $data['caccount'] = $this->pm->get_credit_chart_account_data();
  $data['ledgers'] = $this->pm->get_ledgers_chart_account_data();
  $data['groups'] = $this->pm->get_groups_chart_account_data();

  $where = array(
    'vuid' => $id
        );

  $voucher = $this->pm->get_data('vaucher',$where);
  $data['voucher'] = $voucher[0];
  $data['pvoucher'] = $this->pm->get_data('voucher_particular',$where);

  $this->load->view('vouchers/edit_rvoucher',$data);
}

public function update_received_voucher()
  {
  $info = $this->input->post();

  $where = array(
    'vuid' => $info['vuid']
        );
    
  $data = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'tdAmount' => $info['tdAmount'],
    'tcAmount' => $info['tcAmount'],
    'notes'    => $info['note'],
    'upby'     => $_SESSION['uid']
            );
    
  $result = $this->pm->update_data('vaucher',$data,$where);
  $this->pm->delete_data('voucher_particular',$where);
    //var_dump($vid); exit();
  $length = count($info['vptype']);
    //var_dump($length); exit();
  for($i = 0; $i < $length; $i++)
    {
    $partdata = array(
      'vuid'    => $info['vuid'],
      'vptype'  => $info['vptype'][$i],
      'catype'  => substr($info['account'][$i],0,1),
      'caid'    => substr($info['account'][$i],1),
      'dAmount' => $info['dAmount'][$i],
      'cAmount' => $info['cAmount'][$i],
      'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
    $result2 = $this->pm->insert_data('voucher_particular',$partdata); 
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Received Voucher update Successfully !</h4>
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
  redirect('rVoucher');
}

public function received_voucher_delete($id)
  {
  $where = array(
    'vuid' => $id
        );
    
  $result = $this->pm->delete_data('vaucher',$where);
  $this->pm->delete_data('voucher_particular',$where);
    //var_dump($vid); exit();
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Received Voucher delete Successfully !</h4>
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
  redirect('rVoucher');
}

public function save_child_receive_account()
  {
  $info = $this->input->post();

  $led = $this->db->select('*')
                  ->from('sub_atype')
                  ->limit(1) 
                  ->where('satid',$info['catype'])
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
    'catid'     => $led->catid,
    'matid'     => $led->matid,
    'satid'     => $info['catype'],
    'cadetails' => $info['cadetails'],
    'chCode'    => $sn,
    'chMobile'  => $info['chMobile'],
    'chEmail'   => $info['chEmail'],
    'chAddress' => $info['chAddress'],
    'chType'    => $info['chType'],
    'chBalance' => $info['chBalance'],
    'status'    => $info['status'],
    'regby'     => $_SESSION['uid']
        );
        //var_dump($data); exit();
  $result = $this->pm->insert_data('child_atype',$data);
  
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
  redirect('newRVoucher');
}

///////////// Start Payment Voucher ///////////////////////////

public function payment_voucher_list()
  {
  $data['title'] = 'Payment Voucher';

  $where = array(
    'vuType' => 8,
    'vstatus' => 1,
    'compid' => $_SESSION['compid']
          );
  $other = array(
    'order_by' => 'vuid',
          );

  $data['vaucher'] = $this->pm->get_data('vaucher',$where,false,false,$other);
  
  $this->load->view('vouchers/payment_voucher',$data);
}

public function new_payment_voucher()
  {
  $data['title'] = 'Payment Voucher';
                
  $data['caccount'] = $this->pm->get_credit_chart_account_data();
  $data['ledgers'] = $this->pm->get_ledgers_chart_account_data();
  $data['groups'] = $this->pm->get_groups_chart_account_data();

  $this->load->view('vouchers/new_pvoucher',$data);
}

public function save_payment_voucher()
  {
  $info = $this->input->post();

  $query = $this->db->select('vuid')
                ->from('vaucher')
                ->limit(1)
                ->order_by('vuid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->vuid+1;
    }
  else
    {
    $sn = 1;
    }
  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d", $sn);

  $cusid = 'PV-'.$cn.$pc;

  $data = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['vuCode'],
    'vuType'   => 8,
    'tdAmount' => $info['tdAmount'],
    'tcAmount' => $info['tcAmount'],
    'notes'    => $info['note'],
    'regby'    => $_SESSION['uid']
            );
    
  $result = $this->pm->insert_data('vaucher',$data);
    //var_dump($vid); exit();
  $length = count($info['vptype']);
  
  for($i = 0; $i < $length; $i++)
    {
    $partdata = array(
      'vuid'    => $result,
      'vptype'  => $info['vptype'][$i],
      'catype'  => substr($info['account'][$i],0,1),
      'caid'    => substr($info['account'][$i],1),
      'dAmount' => $info['dAmount'][$i],
      'cAmount' => $info['cAmount'][$i],
      'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
    $result2 = $this->pm->insert_data('voucher_particular',$partdata); 
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Payment Voucher Added Successfully !</h4>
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
  redirect('pVoucher');
}

public function payment_voucher_details($id)
  {
  $data['title'] = 'Payment Voucher';

  $where = array(
    'vuid' => $id
        );
  $voucher = $this->pm->get_data('vaucher',$where);
  $data['voucher'] = $voucher[0];
  
  $other = array(
    'join' => 'left'
        );
  $field = array(
    'voucher_particular' => 'voucher_particular.*',
    'child_atype' => 'child_atype.cadetails'
        );
  $join = array(
    'child_atype' => 'child_atype.caid = voucher_particular.caid'
        );
  $data['pvoucher'] = $this->pm->get_data('voucher_particular',$where,$field,$join,$other);

  $data['company'] = $this->pm->company_details();

  $this->load->view('vouchers/view_pvoucher',$data);
}

public function payment_voucher_edit($id)
  {
  $data['title'] = 'Payment Voucher';

  $data['caccount'] = $this->pm->get_credit_chart_account_data();
  $data['ledgers'] = $this->pm->get_ledgers_chart_account_data();
  $data['groups'] = $this->pm->get_groups_chart_account_data();

  $where = array(
    'vuid' => $id
        );

  $voucher = $this->pm->get_data('vaucher',$where);
  $data['voucher'] = $voucher[0];
  $data['pvoucher'] = $this->pm->get_data('voucher_particular',$where);

  $this->load->view('vouchers/edit_pvoucher',$data);
}

public function update_payment_voucher()
  {
  $info = $this->input->post();

  $where = array(
    'vuid' => $info['vuid']
        );
    
  $data = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'tdAmount' => $info['tdAmount'],
    'tcAmount' => $info['tcAmount'],
    'notes'    => $info['note'],
    'upby'     => $_SESSION['uid']
            );
    
  $result = $this->pm->update_data('vaucher',$data,$where);
  $this->pm->delete_data('voucher_particular',$where);
    //var_dump($vid); exit();
  $length = count($info['vptype']);
    //var_dump($length); exit();
  for($i = 0; $i < $length; $i++)
    {
    $partdata = array(
      'vuid'    => $info['vuid'],
      'vptype'  => $info['vptype'][$i],
      'catype'  => substr($info['account'][$i],0,1),
      'caid'    => substr($info['account'][$i],1),
      'dAmount' => $info['dAmount'][$i],
      'cAmount' => $info['cAmount'][$i],
      'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
    $result2 = $this->pm->insert_data('voucher_particular',$partdata); 
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Payment Voucher updated Successfully !</h4>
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
  redirect('pVoucher');
}

public function payment_voucher_delete($id)
  {
  $where = array(
    'vuid' => $id
        );
  $result = $this->pm->delete_data('vaucher',$where);
    $this->pm->delete_data('voucher_particular',$where);
    //var_dump($vid); exit();

  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Payment Voucher deleted Successfully !</h4>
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
  redirect('pVoucher');
}

public function save_child_payment_account()
  {
  $info = $this->input->post();

  $led = $this->db->select('*')
                  ->from('sub_atype')
                  ->limit(1) 
                  ->where('satid',$info['catype'])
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
    'catid'     => $led->catid,
    'matid'     => $led->matid,
    'satid'     => $info['catype'],
    'cadetails' => $info['cadetails'],
    'chCode'    => $sn,
    'chMobile'  => $info['chMobile'],
    'chEmail'   => $info['chEmail'],
    'chAddress' => $info['chAddress'],
    'chType'    => $info['chType'],
    'chBalance' => $info['chBalance'],
    'status'    => $info['status'],
    'regby'     => $_SESSION['uid']
        );
        //var_dump($data); exit();
  $result = $this->pm->insert_data('child_atype',$data);
  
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
  redirect('newPVoucher');
}
////////////// End Payment Voucher ///////////////////////////

/////////////// Start Contra Voucher ////////////////////////

public function contra_voucher_list()
  {
  $data['title'] = 'Contra Voucher';
  $where = array(
    'vuType' => 9,
    'vstatus' => 1,
    'compid' => $_SESSION['compid']
          );
  $other = array(
    'order_by' => 'vuid'
          );
  $data['vaucher'] = $this->pm->get_data('vaucher',$where,false,false,$other);

  $this->load->view('vouchers/contra_voucher',$data);
}

public function new_contra_voucher()
  {
  $data['title'] = 'Contra Voucher';
                
  $data['caccount'] = $this->pm->get_contra_chart_account_data();

  $this->load->view('vouchers/new_cvoucher',$data);
}

public function save_contra_voucher()
  {
  $info = $this->input->post();

  $query = $this->db->select('vuid')
                ->from('vaucher')
                ->limit(1)
                ->order_by('vuid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->vuid+1;
    }
  else
    {
    $sn = 1;
    }
  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d", $sn);

  $cusid = 'CV-'.$cn.$pc;

  $data = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['vuCode'],
    'vuType'   => 9,
    'tdAmount' => $info['tdAmount'],
    'tcAmount' => $info['tcAmount'],
    'notes'    => $info['note'],
    'regby'    => $_SESSION['uid']
            );
    
  $result = $this->pm->insert_data('vaucher',$data);
    //var_dump($vid); exit();
    
  $length = count($info['vptype']);
    //var_dump($length); exit();
  for($i = 0; $i < $length; $i++)
    {
    $partdata = array(
      'vuid'    => $result,
      'vptype'  => $info['vptype'][$i],
      'catype'  => substr($info['account'][$i],0,1),
      'caid'    => substr($info['account'][$i],1),
      'dAmount' => $info['dAmount'][$i],
      'cAmount' => $info['cAmount'][$i],
      'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
    $result2 = $this->pm->insert_data('voucher_particular',$partdata); 
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Contra Voucher Added Successfully !</h4>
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
  redirect('cVoucher');
}

public function contra_voucher_details($id)
  {
  $data['title'] = 'Contra Voucher';

  $where = array(
    'vuid' => $id
        );

  $voucher = $this->pm->get_data('vaucher',$where);
  $data['voucher'] = $voucher[0];
  $other = array(
    'join' => 'left'
        );
  $field = array(
    'voucher_particular' => 'voucher_particular.*',
    'child_atype' => 'child_atype.cadetails'
        );
  $join = array(
    'child_atype' => 'child_atype.caid = voucher_particular.caid'
        );
  $data['pvoucher'] = $this->pm->get_data('voucher_particular',$where,$field,$join,$other);

  $data['company'] = $this->pm->company_details();

  $this->load->view('vouchers/view_cvoucher',$data);
}

public function contra_voucher_edit($id)
  {
  $data['title'] = 'Contra Voucher';

  $data['caccount'] = $this->pm->get_contra_chart_account_data();

  $where = array(
    'vuid' => $id
        );

  $voucher = $this->pm->get_data('vaucher',$where);
  $data['voucher'] = $voucher[0];
  $data['pvoucher'] = $this->pm->get_data('voucher_particular',$where);

  $this->load->view('vouchers/edit_cvoucher',$data);
}

public function update_contra_voucher()
  {
  $info = $this->input->post();

  $where = array(
    'vuid' => $info['vuid']
        );
  $data = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'tdAmount' => $info['tdAmount'],
    'tcAmount' => $info['tcAmount'],
    'notes'    => $info['note'],
    'upby'     => $_SESSION['uid']
            );
    
  $result = $this->pm->update_data('vaucher',$data,$where);
  $this->pm->delete_data('voucher_particular',$where);
    //var_dump($vid); exit();
  $length = count($info['vptype']);
    //var_dump($length); exit();
  for($i = 0; $i < $length; $i++)
    {
    $partdata = array(
      'vuid'    => $info['vuid'],
      'vptype'  => $info['vptype'][$i],
      'catype'  => substr($info['account'][$i],0,1),
      'caid'    => substr($info['account'][$i],1),
      'dAmount' => $info['dAmount'][$i],
      'cAmount' => $info['cAmount'][$i],
      'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
    $result2 = $this->pm->insert_data('voucher_particular',$partdata); 
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Contra Voucher update Successfully !</h4>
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
  redirect('cVoucher');
}

public function contra_voucher_delete($id)
  {
  $where = array(
    'vuid' => $id
        );
    
  $result = $this->pm->delete_data('vaucher',$where);
  $this->pm->delete_data('voucher_particular',$where);
    //var_dump($vid); exit();
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Contra Voucher delete Successfully !</h4>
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
  redirect('cVoucher');
}
////////////// End Contra Voucher /////////////////////////////

/////////// Start Journal Voucher /////////////////////////////

public function journal_voucher_list()
  {
  $data['title'] = 'Journal Voucher';

  $where = array(
    'vuType' => 10,
    'vstatus' => 1,
    'compid' => $_SESSION['compid']
          );
  $other = array(
    'order_by' => 'vuid'
          );
  $data['vaucher'] = $this->pm->get_data('vaucher',$where,false,false,$other);

  $this->load->view('vouchers/journal_voucher',$data);
}

public function new_journal_voucher()
  {
  $data['title'] = 'Journal Voucher';
                
  $data['caccount'] = $this->pm->get_credit_chart_account_data();
  $data['ledgers'] = $this->pm->get_ledgers_chart_account_data();
  $data['groups'] = $this->pm->get_groups_chart_account_data();

  $this->load->view('vouchers/new_jvoucher',$data);
}

public function get_account_current_balance_data()
  {
  $section = $this->pm->account_current_balance($_POST['atid']);
  $someJSON = json_encode($section);
  echo $someJSON;
}

public function get_jvoucher_details()
  {
  $sl = $this->input->post('sl');
  $account = '';
  $ledaccount = '';
  $groaccount = '';
  $caccount = $this->pm->get_data('child_atype',false);
  $laccount = $this->pm->get_data('sub_atype',false);
  $gaccount = $this->pm->get_data('major_atype',false);
    //   foreach($caccount as $value){
    //     $cbalance = $this->pm->account_current_balance($value->caid);
    //   }
  foreach($caccount as $cvalue)
    {
    $account .= "<option value='L".$cvalue['caid']."' >".$cvalue['cadetails']."</option>";
    }
  foreach($laccount as $lvalue)
    {
    if($lvalue['caType'] == 'Cash' || $lvalue['caType'] == 'Bank'){
      continue;
      }
    else
      {
      $ledaccount .= "<option value='G".$lvalue['satid']."' >".$lvalue['caType']."</option>";
      }
    }
  foreach($gaccount as $gvalue)
    {
    $groaccount .= "<option value='M".$gvalue['matid']."' >".$gvalue['scaType']."</option>";
    }
    //var_dump($products); exit();
  $str='';
  $str="<tr>
    <td><select class='form-control' name='vptype[]' id='vptype_".$sl."' onchange='totaldebitcredit(".$sl.")' required ><option value=''>Select One</option><option value='1'>Dr</option><option value='2'>Cr</option></select></td>
    <td><div style='width: 100%;'><select class='form-control select2' name='account[]' id='caType_".$sl."' onchange='totalcurrentbalance(".$sl.")' required ><option value=''>Select One</option>".$account.$ledaccount.$groaccount."</select></div><p style='font-style: italic; margin-left: 20px;' id='acBalance_".$sl."' ></p></td>
    <td><input type='text' class='form-control tDebit' name='dAmount[]' id='dAmount_".$sl."' onkeyup='calculatedebit()' value='0' required readonly='' ></td>
    <td><input type='text' class='form-control tCredit' name='cAmount[]' id='cAmount_".$sl."' onkeyup='calculatecredit()' value='0' required readonly='' ></td>
    <td><span class='item_remove btn btn-danger btn-sm' onClick='$(this).parent().parent().remove();'><i class='fa fa-trash'></i></span></td></tr>";
  echo json_encode($str);
}

public function save_journal_voucher()
  {
  $info = $this->input->post();

  $query = $this->db->select('vuid')
                ->from('vaucher')
                ->limit(1)
                ->order_by('vuid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->vuid+1;
    }
  else
    {
    $sn = 1;
    }
  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d", $sn);

  $cusid = 'JV-'.$cn.$pc;

  $data = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'vuCode'   => $info['vuCode'],
    'vuType'   => 10,
    'tdAmount' => $info['tdAmount'],
    'tcAmount' => $info['tcAmount'],
    'notes'    => $info['note'],
    'regby'    => $_SESSION['uid']
            );
    
  $result = $this->pm->insert_data('vaucher',$data);
    //var_dump($vid); exit();
    
  $length = count($info['vptype']);
    //var_dump($length); exit();
  for($i = 0; $i < $length; $i++)
    {
    $partdata = array(
      'vuid'    => $result,
      'vptype'  => $info['vptype'][$i],
      'catype'  => substr($info['account'][$i],0,1),
      'caid'    => substr($info['account'][$i],1),
      'dAmount' => $info['dAmount'][$i],
      'cAmount' => $info['cAmount'][$i],
      'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
    $result2 = $this->pm->insert_data('voucher_particular',$partdata); 
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Journal Voucher Added Successfully !</h4>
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
  redirect('jVoucher');
}

public function journal_voucher_details($id)
  {
  $data['title'] = 'Journal Voucher';

  $where = array(
    'vuid' => $id
        );

  $voucher = $this->pm->get_data('vaucher',$where);
  $data['voucher'] = $voucher[0];

  $data['pvoucher'] = $this->pm->get_data('voucher_particular',$where);

  $data['company'] = $this->pm->company_details();

  $this->load->view('vouchers/view_jvoucher',$data);
}

public function journal_voucher_edit($id)
  {
  $data['title'] = 'Journal Voucher';

  $data['caccount'] = $this->pm->get_credit_chart_account_data();
  $data['ledgers'] = $this->pm->get_ledgers_chart_account_data();
  $data['groups'] = $this->pm->get_groups_chart_account_data();

  $where = array(
    'vuid' => $id
        );

  $voucher = $this->pm->get_data('vaucher',$where);
  $data['voucher'] = $voucher[0];
  $data['pvoucher'] = $this->pm->get_data('voucher_particular',$where);

  $this->load->view('vouchers/edit_jvoucher',$data);
}

public function update_journal_voucher()
  {
  $info = $this->input->post();

  $where = array(
    'vuid' => $info['vuid']
        );
  $data = array(
    'compid'   => $_SESSION['compid'],
    'vuDate'   => date('Y-m-d',strtotime($info['date'])),
    'tdAmount' => $info['tdAmount'],
    'tcAmount' => $info['tcAmount'],
    'notes'    => $info['note'],
    'upby'     => $_SESSION['uid']
            );
    
  $result = $this->pm->update_data('vaucher',$data,$where);
  $this->pm->delete_data('voucher_particular',$where);
    //var_dump($vid); exit();
  $length = count($info['vptype']);
    //var_dump($length); exit();
  for($i = 0; $i < $length; $i++)
    {
    $partdata = array(
      'vuid'    => $info['vuid'],
      'vptype'  => $info['vptype'][$i],
      'catype'  => substr($info['account'][$i],0,1),
      'caid'    => substr($info['account'][$i],1),
      'dAmount' => $info['dAmount'][$i],
      'cAmount' => $info['cAmount'][$i],
      'regby'   => $_SESSION['uid']
          );
    //var_dump($partdata);    
    $result2 = $this->pm->insert_data('voucher_particular',$partdata); 
    }
  if($result2)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Journal Voucher update Successfully !</h4>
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
  redirect('jVoucher');
}

public function journal_voucher_delete($id)
  {
  $where = array(
    'vuid' => $id
        );
    
  $result = $this->pm->delete_data('vaucher',$where);
  $this->pm->delete_data('voucher_particular',$where);
    //var_dump($vid); exit();
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Journal Voucher delete Successfully !</h4>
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
  redirect('jVoucher');
}

public function journal_voucher_reports()
  {
  $data['title'] = 'Journal Voucher Reports';
  $data['major'] = $this->pm->get_data('major_atype',false);
  $data['group'] = $this->pm->get_data('sub_atype',false);
  $data['ledger'] = $this->pm->get_data('child_atype',false);
  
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
      
      $data['vaucher'] = $this->pm->get_djournal_voucher_data($sdate,$edate,$vuType);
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
        $vuType = $_GET['mvuType'];
        $data['vuType'] = $vuType;

      $data['vaucher'] = $this->pm->get_mjournal_voucher_data($month,$year,$vuType);
      } 
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      $vuType = $_GET['yvuType'];
      $data['vuType'] = $vuType;
    
      $data['vaucher'] = $this->pm->get_yjournal_voucher_data($year,$vuType);
      }
    }
  else
    {
    $data['vaucher'] = $this->pm->get_journal_voucher_data();
    }

  $this->load->view('vouchers/jvoucher_report',$data);
}

////////////////// End Journal Voucher /////////////////////////////


public function voucher_export_action()
    {
    $this->load->library("excel");
    $object = new PHPExcel();

    $object->setActiveSheetIndex(0);

    $table_columns = array("Date","Voucher No.","Voucher Type","Employee ID","Reference","Credit","Debit");

    $column = 0;

    foreach($table_columns as $field)
        {
        $object->getActiveSheet()->setCellValueByColumnAndRow($column,1,$field);
        $column++;
        }

    $supplier_data = $this->pm->get_voucher_data();

    $excel_row = 2;

    foreach($supplier_data as $row)
        {
        if($row->vauchertype == 'Credit Voucher')
            { 
            $cva = $row->totalamount;
            } 
        else
            {
            $cva = 00;
            }
        if($row->vauchertype != 'Credit Voucher')
            { 
            $dva = $row->totalamount;
            } 
        else
            {
            $dva = 00;
            }
        $object->getActiveSheet()->setCellValueByColumnAndRow(0,$excel_row,date('d-m-Y',strtotime($row->voucherdate)));
        $object->getActiveSheet()->setCellValueByColumnAndRow(1,$excel_row,$row->invoice);
        $object->getActiveSheet()->setCellValueByColumnAndRow(2,$excel_row,$row->vauchertype);
        $object->getActiveSheet()->setCellValueByColumnAndRow(3,$excel_row,$row->regby);
        $object->getActiveSheet()->setCellValueByColumnAndRow(4,$excel_row,$row->reference);
        $object->getActiveSheet()->setCellValueByColumnAndRow(5,$excel_row,$cva);
        $object->getActiveSheet()->setCellValueByColumnAndRow(6,$excel_row,$dva);
        $excel_row++;
        }

    $object_writer = PHPExcel_IOFactory::createWriter($object,'Excel2007');
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="voucher.xls"');
    ob_end_clean();
    $object_writer->save('php://output');
}





}