<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	 public function __construct()
      {
      parent::__construct();
      $this->load->model("prime_model","pm");
     // $this->checkPermission();
    }

	public function index()
	{
		$this->load->view('welcome_message');
	}
	
	public function user_id_with_device(){
	    $data = array("operation" => "fetch_user_in_device_list","auth_user" => "Khoshroz","auth_code" => "fq8i9l323oj3s5w1phzny0nb0tzv4fv");
        $datapayload = json_encode($data);
        $api_request = curl_init('https://rumytechnologies.com/rams/json_api');
        curl_setopt($api_request, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($api_request, CURLINFO_HEADER_OUT, true);
        curl_setopt($api_request, CURLOPT_POST, true);
        curl_setopt($api_request, CURLOPT_POSTFIELDS, $datapayload);
        curl_setopt($api_request, CURLOPT_HTTPHEADER, array('Content-Type:
        application/json','Content-Length: ' . strlen($datapayload)));
        $result = curl_exec($api_request);
        // echo "<pre>";
        // print_r($result); die;
        $replace_syntax = str_replace('{"device_user":',"",$result);
        // echo "<pre>";
        // print_r($replace_syntax);die;
        $replace_syntax = substr($replace_syntax, 0, -1);
        // echo "<pre>";
        // print_r($replace_syntax);die;
        
        $user_id_with_device = json_decode($replace_syntax);
        $data['user_with_device'] = $user_id_with_device;
        $data['title'] = 'User With Device'; 
        $data['count_data'] = COUNT($data['user_with_device']);
        
        $this->load->view('access_machine/user_with_device',$data);
	}
	
	public function user_info(){
	    $data = array("operation" => "fetch_user_list","auth_user" => "Khoshroz","auth_code" => "fq8i9l323oj3s5w1phzny0nb0tzv4fv");
        $datapayload = json_encode($data);
        $api_request = curl_init('https://rumytechnologies.com/rams/json_api');
        curl_setopt($api_request, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($api_request, CURLINFO_HEADER_OUT, true);
        curl_setopt($api_request, CURLOPT_POST, true);
        curl_setopt($api_request, CURLOPT_POSTFIELDS, $datapayload);
        curl_setopt($api_request, CURLOPT_HTTPHEADER, array('Content-Type:
        application/json','Content-Length: ' . strlen($datapayload)));
        $result = curl_exec($api_request);
        // echo "<pre>";
        // print_r($result); die;
        $replace_syntax = str_replace('{"user_list":',"",$result);
        //echo "<pre>";
        //print_r($replace_syntax);//die;
        $replace_syntax = substr($replace_syntax, 0, -1);
        // echo "<pre>";
        // print_r($replace_syntax);die;
        $user_info = json_decode($replace_syntax);
        
        $data['user_with_device'] = $user_info;
        $data['count_data'] = COUNT($data['user_with_device']);
        $data['title'] = 'User With Device';
        
        $this->load->view('access_machine/user_with_device',$data);
        
	}
	
	public function machine_details(){
	    $data = array("operation" => "fetch_device_detail","auth_user" => "Khoshroz","auth_code" => "fq8i9l323oj3s5w1phzny0nb0tzv4fv");
        $datapayload = json_encode($data);
        $api_request = curl_init('https://rumytechnologies.com/rams/json_api');
        curl_setopt($api_request, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($api_request, CURLINFO_HEADER_OUT, true);
        curl_setopt($api_request, CURLOPT_POST, true);
        curl_setopt($api_request, CURLOPT_POSTFIELDS, $datapayload);
        curl_setopt($api_request, CURLOPT_HTTPHEADER, array('Content-Type:
        application/json','Content-Length: ' . strlen($datapayload)));
        $result = curl_exec($api_request);
        $result1= json_decode($result);
        // echo "<pre>";
        // print_r($result1); die;
        
	}
	
	public function user_log(){
	  $start_date = date('2023-10-15');
	  $now_date = date('Y-m-d');
	  $data = array("operation" => "fetch_log","auth_user" => "Khoshroz","auth_code"
        => "fq8i9l323oj3s5w1phzny0nb0tzv4fv","start_date" => "$start_date","end_date" =>
        "$now_date","start_time" => "05:59:00",
        "end_time" => "21:59:00");
        $datapayload = json_encode($data);
        $api_request = curl_init('https://rumytechnologies.com/rams/json_api');
        curl_setopt($api_request, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($api_request, CURLINFO_HEADER_OUT, true);
        curl_setopt($api_request, CURLOPT_POST, true);
        curl_setopt($api_request, CURLOPT_POSTFIELDS, $datapayload);
        curl_setopt($api_request, CURLOPT_HTTPHEADER, array('Content-Type:
        application/json','Content-Length: ' . strlen($datapayload)));
        $result = curl_exec($api_request);
        // echo "<pre>";
        // print_r($result); die;
        $replace_syntax = str_replace('{"log":',"",$result);
        // print_r($replace_syntax);
        $replace_syntax = substr($replace_syntax, 0, -1);
        // echo "<pre>";
        // print_r($replace_syntax);
        // die;
        $json_data = json_decode($replace_syntax);
        foreach ($json_data as $data) {
            $data = array(
            //'compid'    => $_SESSION['compid'],
            'compid'    => 1,
            'unit_name'    => $data->unit_name,
            'registration_id'    => $data->registration_id,
            'access_id'    => $data->access_id,
            'department'    => $data->department,
            'access_time'    => $data->access_time,
            'access_date'    => $data->access_date,
            'user_name'    => $data->user_name,
            'unit_id'    => $data->unit_id,
            'card'    => $data->card,
            );
    
        $result = $this->pm->insert_data('attendance',$data);
        }
        
	}
	public function user_log_date(){
	    $now_date = date('2023-10-14');
	   // echo date_default_timezone_get();
	   // echo $now_date; die; 
	  $data = array("operation" => "fetch_log","auth_user" => "Khoshroz","auth_code"
        => "fq8i9l323oj3s5w1phzny0nb0tzv4fv","start_date" => "$now_date","end_date" =>
        "$now_date","start_time" => "05:59:00",
        "end_time" => "21:59:00");
        //print_r($data);die;
        $datapayload = json_encode($data);
        $api_request = curl_init('https://rumytechnologies.com/rams/json_api');
        curl_setopt($api_request, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($api_request, CURLINFO_HEADER_OUT, true);
        curl_setopt($api_request, CURLOPT_POST, true);
        curl_setopt($api_request, CURLOPT_POSTFIELDS, $datapayload);
        curl_setopt($api_request, CURLOPT_HTTPHEADER, array('Content-Type:
        application/json','Content-Length: ' . strlen($datapayload)));
        $result = curl_exec($api_request);
        // echo "<pre>";
        // print_r($result); die;
        $replace_syntax = str_replace('{"log":',"",$result);
        // print_r($replace_syntax);
        $replace_syntax = substr($replace_syntax, 0, -1);
        echo "<pre>";
        print_r($replace_syntax);
        die;
        $json_data = json_decode($replace_syntax);
        foreach ($json_data as $data) {
            $data = array(
            //'compid'    => $_SESSION['compid'],
            'compid'    => 1,
            'unit_name'    => $data->unit_name,
            'registration_id'    => $data->registration_id,
            'access_id'    => $data->access_id,
            'department'    => $data->department,
            'access_time'    => $data->access_time,
            'access_date'    => $data->access_date,
            'user_name'    => $data->user_name,
            'unit_id'    => $data->unit_id,
            'card'    => $data->card,
            );
    
        $result = $this->pm->insert_data('attendance',$data);
        }
        
	}
}
