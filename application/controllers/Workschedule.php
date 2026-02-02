<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Workschedule extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}

public function work_schedule_list()
  {
  $data['title'] = 'Work Schedule';

  $other = array(
    'order_by' => 'wsid'
          );
  $data['schedule'] = $this->pm->get_data('work_schedule',false,false,false,$other);

  $this->load->view('works/work_schedule',$data);
}

public function new_work_schedule()
  {
  $data['title'] = 'Work Schedule';

  $this->load->view('works/new_work_schedule',$data);
}

public function get_work_schedule_data()
  {
  $str='';
  $str='<tr>
    <td><input type="text" class="form-control" name="wDetails[]" placeholder="Work Details" required ></td>
    <td><input type="text" class="form-control" name="pQuantity[]" placeholder="Printing Quantity" required ></td>
    <td><input type="text" class="form-control" name="kQuantity[]" placeholder="Paper Quantity" required ></td>
    <td><input type="text" class="form-control datepicker" name="psDate[]" placeholder="Send Paper Press Date" ></td>
    <td><input type="text" class="form-control" name="psName[]" placeholder="Press Name" ></td>
    <td><input type="text" class="form-control datepicker" name="peDate[]" placeholder="Printing End Date" ></td>
    <td><input type="text" class="form-control datepicker" name="fsDate[]" placeholder="Forma Send Date" ></td>
    <td><input type="text" class="form-control" name="bfName[]" placeholder="Bainding Name" ></td>
    <td><input type="text" class="form-control datepicker" name="rdDate[]" placeholder="Delivery Date" ></td>
    <td><input type="text" class="form-control" name="rQuantity[]" placeholder="Receive Quantity" ></td>
    <td><input type="text" class="form-control" name="lQuantity[]" placeholder="Left Quantity" ></td>
    <td><span class="item_remove btn btn-danger btn-sm" onClick="$(this).parent().parent().remove();"><i class="fa fa-trash"></i></span></td></tr>';
    
  echo json_encode($str);
}

public function save_work_schedule()
  {
  $info = $this->input->post();

  $data = array(
    'compid'  => $_SESSION['compid'],
    'wsDate'  => date('Y-m-d',strtotime($info['wsDate'])),
    'wsTitle' => $info['wsTitle'],
    'regby'   => $_SESSION['uid']
            );
    
  $result = $this->pm->insert_data('work_schedule',$data);
    //var_dump($vid); exit();
    
  $length = count($info['pQuantity']);
    //var_dump($length); exit();
  for($i = 0; $i < $length; $i++)
    {
    $partdata = array(
      'wsid'      => $result,
      'wDetails'  => $info['wDetails'][$i],
      'pQuantity' => $info['pQuantity'][$i],
      'kQuantity' => $info['kQuantity'][$i],
      'psDate'    => $info['psDate'][$i],
      'psName'    => $info['psName'][$i],
      'peDate'    => $info['peDate'][$i],
      'fsDate'    => $info['fsDate'][$i],
      'bfName'    => $info['bfName'][$i],
      'rdDate'    => $info['rdDate'][$i],
      'rQuantity' => $info['rQuantity'][$i],
      'lQuantity' => $info['lQuantity'][$i],
      'regby'     => $_SESSION['uid']
          );
    //var_dump($partdata);    
    $result2 = $this->pm->insert_data('work_schedule_details',$partdata); 
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Work Schedule Add Successfully !</h4>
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
  redirect('Workschedule');
}

public function view_work_schedule($id)
  {
  $data['title'] = 'Work Schedule';

  $where = array(
    'wsid' => $id
        );

  $voucher = $this->pm->get_data('work_schedule',$where);
  $data['voucher'] = $voucher[0];
  $data['pvoucher'] = $this->pm->get_data('work_schedule_details',$where);

  $data['company'] = $this->pm->company_details();

  $this->load->view('works/view_work_schedule',$data);
}

public function edit_work_schedule($id)
  {
  $data['title'] = 'Work Schedule';

  $where = array(
    'wsid' => $id
        );

  $voucher = $this->pm->get_data('work_schedule',$where);
  $data['voucher'] = $voucher[0];
  $data['pvoucher'] = $this->pm->get_data('work_schedule_details',$where);

  $this->load->view('works/edit_work_schedule',$data);
}

public function update_work_schedule()
  {
  $info = $this->input->post();

  $where = array(
    'wsid' => $info['wsid']
        );
    
  $data = array(
    'compid'  => $_SESSION['compid'],
    'wsDate'  => date('Y-m-d',strtotime($info['wsDate'])),
    'wsTitle' => $info['wsTitle'],
    'upby'    => $_SESSION['uid']
            );
    
  $result = $this->pm->update_data('work_schedule',$data,$where);
  $this->pm->delete_data('work_schedule_details',$where);
    //var_dump($vid); exit();
  $length = count($info['pQuantity']);
    //var_dump($length); exit();
  for($i = 0; $i < $length; $i++)
    {
    $partdata = array(
      'wsid'      => $info['wsid'],
      'wDetails'  => $info['wDetails'][$i],
      'pQuantity' => $info['pQuantity'][$i],
      'kQuantity' => $info['kQuantity'][$i],
      'psDate'    => $info['psDate'][$i],
      'psName'    => $info['psName'][$i],
      'peDate'    => $info['peDate'][$i],
      'fsDate'    => $info['fsDate'][$i],
      'bfName'    => $info['bfName'][$i],
      'rdDate'    => $info['rdDate'][$i],
      'rQuantity' => $info['rQuantity'][$i],
      'lQuantity' => $info['lQuantity'][$i],
      'regby'     => $_SESSION['uid']
          );
    //var_dump($partdata);    
    $result2 = $this->pm->insert_data('work_schedule_details',$partdata); 
    }
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Work Schedule update Successfully !</h4>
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
  redirect('Workschedule');
}

public function delete_work_schedule($id)
  {
  $where = array(
    'wsid' => $id
        );
    
  $result = $this->pm->delete_data('work_schedule',$where);
  $this->pm->delete_data('work_schedule_details',$where);
    //var_dump($vid); exit();
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Work Schedule delete Successfully !</h4>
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
  redirect('Workschedule');
}







}