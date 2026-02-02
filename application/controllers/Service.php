<?php
if(!defined('BASEPATH'))
  exit('No direct script access allowed');

class Service extends CI_Controller {

public function __construct()
  {
  parent::__construct();
  $this->load->model("prime_model","pm");
  $this->checkPermission();
}


public function index()
  {
  $data['title'] = 'Service';
  
  $other = array(
   'order_by' => 'sid'
        );
  $data['service'] = $this->pm->get_data('service',false,false,false,$other);
    //var_dump($data['purchase']); exit();
  $this->load->view('service/service_setup',$data);
}

public function save_service()
  {
  $info = $this->input->post();

  $query = $this->db->select('sid')
                ->from('service')
                ->limit(1)
                ->order_by('sid','DESC')
                ->get()
                ->row();
  if($query)
    {
    $sn = $query->sid+1;
    }
  else
    {
    $sn = 1;
    }

  $cn = strtoupper(substr($_SESSION['compname'],0,3));
  $pc = sprintf("%'05d",$sn);

  $cusid = 'S'.$cn.$pc;

  $service = array(
    'compid'   => $_SESSION['compid'],
    'sCode'    => $cusid,
    'sName'    => $info['sName'],
    'sprice'   => $info['sPrice'],
    'sDetails' => $info['sDetails'],
    'regby'    => $_SESSION['uid']
        );
      //var_dump($quotation); exit();
  $result = $this->pm->insert_data('service',$service);
        //var_dump($purchase_id); exit();
  
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Service add Successfully !</h4>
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
  redirect('service');
}

public function get_service_data()
  {
  $section = $this->pm->get_service_data($_POST['id']);
  $someJSON = json_encode($section);
  echo $someJSON;
}

public function update_service()
  {
  $info = $this->input->post();

  $service = array(
    'sName'    => $info['sName'],
    'sprice'   => $info['sPrice'],
    'sDetails' => $info['sDetails'],
    'status'    => $info['status'],
    'regby'     => $_SESSION['uid']
        );

  $where = array(
    'sid' => $info['sid']
        );
      //var_dump($quotation); exit();
  $result = $this->pm->update_data('service',$service,$where);
        //var_dump($purchase_id); exit();
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
      <h4><i class="icon fa fa-check"></i> Service Update Successfully !</h4></div>'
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
  redirect('service');
}

public function delete_service($id)
  {
  $where = array(
    'sid' => $id
        );

  $result = $this->pm->delete_data('service',$where);
  
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Service delete Successfully !</h4>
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
  redirect('service');
}








}