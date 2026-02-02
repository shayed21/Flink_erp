<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Employee extends CI_Controller {

public function __construct()
    {
    parent::__construct();       
    $this->load->model("prime_model","pm");
    $this->checkPermission();
}


public function emp_department()
    {
    $data['title'] = 'Department';

    $where = array(
        'compid' => $_SESSION['compid']
            );

    $data['dept'] = $this->pm->get_data('department',$where);

    $this->load->view('employees/department',$data);
}

public function save_department()
    {       
    $info = $this->input->post();
           
    $data = array(
        'compid'    => $_SESSION['compid'],
        'dptName' => $info['dptName'],
        'regby'     => $_SESSION['uid']
            );
    
    $result = $this->pm->insert_data('department',$data);

    if($result)
        {
        $sdata = [
          'exception' =>'<div class="alert alert-success alert-dismissible">
            <h4><i class="icon fa fa-check"></i>Staff department add Successfully !</h4>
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
    redirect('Department');
}

public function get_dept_data()
    {
    $section = $this->pm->get_dept_data($_POST['id']);
    $someJSON = json_encode($section);
    echo $someJSON;
}

public function update_dept()
    {       
    $info = $this->input->post();
           
    $data = array(
        'compid'    => $_SESSION['compid'],
        'dptName' => $info['dptName'],
        'status'    => $info['status'],
        'upby'      => $_SESSION['uid']
            );

    $where = array(
        'dptid ' => $info['dptid']
            );

    $result = $this->pm->update_data('department',$data,$where);

    if($result)
        {
        $sdata = [
          'exception' =>'<div class="alert alert-success alert-dismissible">
            <h4><i class="icon fa fa-check"></i>Staff Department updated Successfully !</h4>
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
    redirect('Department');
}

public function delete_dept($dptid )
    {
    $where = array(
        'dpt_id ' => $dptid 
            );
     $dwhere = array(
        'dptid ' => $dptid 
            );

    $prname = $this->db->select('dptName')
                     ->from('department')
                     ->where('dptid ', $dptid )
                     ->get()
                     ->row();
    
    $empd = $this->pm->get_data('employees',$where);
    
    
    
    

    if ($empd[0] == null)
        {
        $result = $this->pm->delete_data('department',$dwhere);

        if($result)
            {
            $sdata = [
              'exception' =>'<div class="alert alert-success alert-dismissible">
                <h4><i class="icon fa fa-check"></i>Staff department deleted Successfully !</h4>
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
        }
    else
        {
        $sdata = [
          'exception' =>'<div class="alert alert-danger alert-dismissible">
            <h4><i class="icon fa fa-ban"></i> Already added this department in employees !</h4>
            </div>'
                ];
        }
    $this->session->set_userdata($sdata);
    redirect('Department');
}

// Designation///////////////////////////////////////////////////

public function emp_designation()
    {
    $data['title'] = 'Designation';

    $where = array(
        'compid' => $_SESSION['compid']
            );

    $data['des'] = $this->pm->get_data('designation',$where);

    $this->load->view('employees/designation',$data);
}

public function save_designation()
    {       
    $info = $this->input->post();
           
    $data = array(
        'compid'    => $_SESSION['compid'],
        'dsName' => $info['dsName'],
        'regby'     => $_SESSION['uid']
            );
    
    $result = $this->pm->insert_data('designation',$data);

    if($result)
        {
        $sdata = [
          'exception' =>'<div class="alert alert-success alert-dismissible">
            <h4><i class="icon fa fa-check"></i>Staff Designation add Successfully !</h4>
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
    redirect('Designation');
}

public function get_des_data()
    {
    $section = $this->pm->get_des_data($_POST['id']);
    $someJSON = json_encode($section);
    echo $someJSON;
}

public function update_des()
    {       
    $info = $this->input->post();
           
    $data = array(
        'compid'    => $_SESSION['compid'],
        'dsName' => $info['dsName'],
        'status'    => $info['status'],
        'upby'      => $_SESSION['uid']
            );

    $where = array(
        'dsId' => $info['dsId']
            );

    $result = $this->pm->update_data('designation',$data,$where);

    if($result)
        {
        $sdata = [
          'exception' =>'<div class="alert alert-success alert-dismissible">
            <h4><i class="icon fa fa-check"></i>Staff Designation updated Successfully !</h4>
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
    redirect('Designation');
}

public function delete_des($des_id)
    {
    $where = array(
        'designation' => $des_id
            );
    $dwhere = array(
        'dsId' => $des_id
            );

    $prname = $this->db->select('dsName')
                     ->from('designation')
                     ->where('dsId', $des_id)
                     ->get()
                     ->row();
    
    $empd = $this->pm->get_data('employees',$where);
    
    
    
    

    if ($empd[0] == null)
        {
        $result = $this->pm->delete_data('designation',$dwhere);

        if($result)
            {
            $sdata = [
              'exception' =>'<div class="alert alert-success alert-dismissible">
                <h4><i class="icon fa fa-check"></i>Staff designation deleted Successfully !</h4>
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
        }
    else
        {
        $sdata = [
          'exception' =>'<div class="alert alert-danger alert-dismissible">
            <h4><i class="icon fa fa-ban"></i> Already added this designation in employees !</h4>
            </div>'
                ];
        }
    $this->session->set_userdata($sdata);
    redirect('Designation');
}

public function employee_info()
  {
  $data['title'] = 'Staff / Employee';

  $where = array(
    'compid' => $_SESSION['compid']
        );
  $other = array(
    'join' => 'left'
        );
  $field = array(
    'order_by' => 'employees.empid',
    'employees' => 'employees.*',
    'users' => 'users.name'
        );
  $join = array(
    'users' => 'users.uid = employees.regby'
        );

  $data['employee'] = $this->pm->get_data('employees',false,$field,$join,$other);
  $data['dept'] = $this->pm->get_data('department',$where);
  $data['des'] = $this->pm->get_data('designation',$where);
  $data['location'] = $this->pm->get_data('company',false);
  $data['company'] = $this->pm->get_data('com_profile',false);
    
    $this->load->view('employees/employees',$data);
}

public function save_employee()
    {       
    $info = $this->input->post();
    
    $config['upload_path'] = './upload/employee/';
    $config['allowed_types'] = 'gif|jpg|png|jpeg|JPEG|JPG|PNG|pdf|doc|docx|PDF|DOC|DOCX';
    $config['max_size'] = 2048;
    $config['max_width'] = 0;
    $config['max_height'] = 0;

    $this->load->library('upload', $config);
    $this->upload->initialize($config);
    //  photo
    if ($this->upload->do_upload('userfile'))
        {
        $img = $this->upload->data('file_name');
        }
    else
        {
        $img = '';
        }
    
    //docs
    if ($this->upload->do_upload('docs'))
        {
        $doc = $this->upload->data('file_name');
        }
    else
        {
        $doc = '';
        }
        
    // certificate    
    if ($this->upload->do_upload('cert'))
        {
        $cert = $this->upload->data('file_name');
        }
    else
        {
        $cert = '';
        }
    // certificate    
    if ($this->upload->do_upload('noc'))
        {
        $noc = $this->upload->data('file_name');
        }
    else
        {
        $noc = '';
        }

    $query = $this->db->select('empid')
                  ->from('employees')
                //   ->where('compid',$_SESSION['compid'])
                  ->limit(1)
                  ->order_by('empid','DESC')
                  ->get()
                  ->row();
    if($query)
        {
        $sn = $query->empid+1;
        }
    else
        {
        $sn = 1;
        }

    $cn = strtoupper(substr($_SESSION['compname'],0,3));
    $pc = sprintf("%'05d",$sn);

    $cusid = 'E-'.$cn.$pc;

    $employee = array(
        'compid'      => $info['compid'],
        'company'     => $info['company'],
        'empCode'     => $info['empCode'],
        'empName'     => $info['employeeName'],
        'dpt_id '     => $info['dptid'],
        'designation' => $info['designation'],
        'empType'     => $info['empType'],
        'gender'      => $info['gender'],
        'empaddress'  => $info['empaddress'],
        'experience'  => $info['experience'],
        'bid'         => $info['bid'],
        'pAddress'    => $info['pAddress'],
        'blood'       => $info['blood'],
        'aStatus'     => $info['aStatus'],
        'fName'       => $info['fName'],
        'fNid'        => $info['fNid'],
        'fPhone'      => $info['fPhone'],
        'mStatus'     => $info['mStatus'],
        'childNo'     => $info['childNo'],
        'mName'       => $info['mName'],
        'mNid'        => $info['mNid'],
        'mPhone'      => $info['mPhone'],
        'sName'       => $info['sName'],
        'sNid'        => $info['sNid'],
        'sPhone'      => $info['sPhone'],
        'noc'         => $noc,
        'documents'   => $doc,
        'cCertificate'=> $cert,
        'photo'       => $img,
        'phone'       => $info['phone'],
        'email'       => $info['email'],
        'joiningDate' => date('Y-m-d', strtotime($info['joiningDate'])),
        'salary'      => $info['salary'],
        'nid'         => $info['nid'],
        'regby'       => $_SESSION['uid']
                );
    
    // echo '<pre>';print_r($employee);die;
    $result = $this->pm->insert_data('employees',$employee);
    
    if($result)
        {
        $sdata = [
          'exception' =>'<div class="alert alert-success alert-dismissible">
            <h4><i class="icon fa fa-check"></i>Staff / Employee added Successfully !</h4>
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
    redirect('Employee');
}

public function get_emp_data()
    {
    $section = $this->pm->get_emp_data($_POST['id']);
    $someJSON = json_encode($section);
    echo $someJSON;
}

public function update_Employee()
    {       
    $info = $this->input->post();
    $config['upload_path'] = './upload/employee/';
    $config['allowed_types'] = 'gif|jpg|png|jpeg|JPEG|JPG|PNG|pdf|doc|docx|PDF|DOC|DOCX';
    $config['max_size'] = 2048;
    $config['max_width'] = 0;
    $config['max_height'] = 0;

    $this->load->library('upload', $config);
    $this->upload->initialize($config);
    //  photo
    if ($this->upload->do_upload('userfile'))
        {
        $img = $this->upload->data('file_name');
        }
    else
        {
        $img = '';
        }
    
    //docs
    if ($this->upload->do_upload('docs'))
        {
        $doc = $this->upload->data('file_name');
        }
    else
        {
        $doc = '';
        }
        
    // certificate    
    if ($this->upload->do_upload('cert'))
        {
        $cert = $this->upload->data('file_name');
        }
    else
        {
        $cert = '';
        }
    // certificate    
    if ($this->upload->do_upload('noc'))
        {
        $noc = $this->upload->data('file_name');
        }
    else
        {
        $noc = '';
        }
    
    $employee = array(
        'compid'      => $info['compid'],
        'company'     => $info['company'],
        'empCode'     => $info['empCode'],
        'empName'     => $info['employeeName'],
        'dpt_id '     => $info['dptid'],
        'designation' => $info['designation'],
        'empType'     => $info['empType'],
        'gender'      => $info['gender'],
        'empaddress'  => $info['empaddress'],
        'experience'  => $info['experience'],
        'bid'         => $info['bid'],
        'pAddress'    => $info['pAddress'],
        'blood'       => $info['blood'],
        'aStatus'     => $info['aStatus'],
        'fName'       => $info['fName'],
        'fNid'        => $info['fNid'],
        'fPhone'      => $info['fPhone'],
        'mStatus'     => $info['mStatus'],
        'childNo'     => $info['childNo'],
        'mName'       => $info['mName'],
        'mNid'        => $info['mNid'],
        'mPhone'      => $info['mPhone'],
        'sName'       => $info['sName'],
        'sNid'        => $info['sNid'],
        'sPhone'      => $info['sPhone'],
        'noc'         => $noc,
        'documents'   => $doc,
        'cCertificate'=> $cert,
        'photo'       => $img,
        'phone'       => $info['phone'],
        'email'       => $info['email'],
        'joiningDate' => date('Y-m-d', strtotime($info['joiningDate'])),
        'salary'      => $info['salary'],
        'nid'         => $info['nid'],
        'status'      => $info['status'],
        'upby'        => $_SESSION['uid']
                );
    // echo '<pre>';print_r($employee);die;
    $where = array(
        'empid' => $info['emp_id']
            );

    $result = $this->pm->update_data('employees',$employee,$where);
    
    if($result)
        {
        $sdata = [
          'exception' =>'<div class="alert alert-success alert-dismissible">
            <h4><i class="icon fa fa-check"></i>Staff update Successfully !</h4>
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
    redirect('Employee');
}

public function delete_Employee($id)
    {
    $where = array(
        'empid' => $id
            );

    $result = $this->pm->delete_data('employees',$where);

    if($result)
        {
        $sdata = [
          'exception' =>'<div class="alert alert-danger alert-dismissible">
            <h4><i class="icon fa fa-check"></i>Staff / Employee delete Successfully !</h4>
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
    redirect('Employee');
}

public function view_cv($id){
    $data['title'] = 'Employee CV';
    
    $where = array(
        'empid' => $id,
    );
    $other = array(
        'join' => 'left',
    );
    $field = array(
        'employees' => 'employees.*',
        'department' => 'department.dptName as dept_name',
        'designation' => 'designation.dsName'
    );
    $join = array(
        'department' => 'department.dptid = employees.dpt_id ',
        'designation' => 'designation.dsId = employees.designation'
    );

    $data['employee'] = $employee = $this->pm->get_data('employees', $where, $field, $join, $other);
    $data['employee'] = $employee[0];
    $data['company'] = $this->pm->company_details();

    $this->load->view('employees/employeeView', $data);
}

///////////////////////////target//////////////////////
public function employee_target()
  {
  $data['title'] = 'Employee Target';

  $where = array(
    'compid' => $_SESSION['compid']
        );
  
  $other = array(
    'order_by' => 'etid',
    'join' => 'left'
        );
  $field = array(
    'emp_targer' => 'emp_targer.*',
    'employees' => 'employees.emp_id,employees.employeeName,employees.trCode'
        );
  $join = array(
    'employees' => 'employees.employeeID = emp_targer.empid'
        );

  $data['target'] = $this->pm->get_data('emp_targer',false,$field,$join,$other);

  $data['employee'] = $this->pm->get_data('employees',$where);

  $this->load->view('employees/employee_target',$data);
}

public function save_emp_target()
  {       
  $info = $this->input->post();

  $employee = array(
    'compid'  => $_SESSION['compid'],
    'month'   => $info['month'],
    'year'    => $info['year'],
    'empid'   => $info['employee'],
    'tAmount' => $info['tAmount'],
    'notes'   => $info['notes'],
    'regby'   => $_SESSION['uid']
            );

  $result = $this->pm->insert_data('emp_targer',$employee);
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Employee Target add Successfully !</h4>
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
  redirect('empTarget');
}

public function get_emp_target_data()
  {
  $section = $this->pm->get_emp_target_data($_POST['id']);
  $someJSON = json_encode($section);
  echo $someJSON;
}

public function update_emp_target()
  {       
  $info = $this->input->post();

  $employee = array(
    'compid'  => $_SESSION['compid'],
    'month'   => $info['month'],
    'year'    => $info['year'],
    'empid'   => $info['employee'],
    'tAmount' => $info['tAmount'],
    'notes'   => $info['notes'],
    'upby'    => $_SESSION['uid']
            );
  $where = array(
    'etid' => $info['etid']
        );
        
  $result = $this->pm->update_data('emp_targer',$employee,$where);
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-success alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Employee Target update Successfully !</h4>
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
  redirect('empTarget');
}

public function delete_emp_target($id)
  {
  $where = array(
    'etid' => $id
        );
        
  $result = $this->pm->delete_data('emp_targer',$where);
    
  if($result)
    {
    $sdata = [
      'exception' =>'<div class="alert alert-danger alert-dismissible">
        <h4><i class="icon fa fa-check"></i> Employee Target delete Successfully !</h4>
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
  redirect('empTarget');
}

public function employee_target_sale_reports()
  {
  $data['title'] = 'Employee Target';
  
  $other = array(
    'order_by' => 'etid',
    'join' => 'left'
        );
  $field = array(
    'emp_targer' => 'emp_targer.*',
    'employees' => 'employees.emp_id,employees.employeeName,employees.trCode',
    'users' => 'users.uid',
        );
  $join = array(
    'employees' => 'employees.employeeID = emp_targer.empid',
    'users' => 'users.empid = employees.employeeID'
        );

  $data['company'] = $this->pm->company_details();

  if(isset($_GET['search']))
    {
    $report = $_GET['reports'];
    
    if ($report == 'monthlyReports')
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
      
      $where = array(
        'emp_targer.month' => $month,
        'emp_targer.year' => $year
                );
                
      $data['target'] = $this->pm->get_data('emp_targer',$where,$field,$join,$other);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      
      $where = array(
        'emp_targer.year' => $year
                );
        
      $data['target'] = $this->pm->get_data('emp_targer',$where,$field,$join,$other);
      }
    }
  else
    {
    $data['target'] = $this->pm->get_data('emp_targer',false,$field,$join,$other);
    }

  $this->load->view('employees/sale_target_reports',$data);
}

public function employee_report()
  {
  $data = ['title' => 'Employees Report'];

  $data['employee'] = $this->pm->get_data('users',false);
  $data['company'] = $this->pm->company_details();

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
    
  $this->load->view('employees/employee_report',$data);
}

public function employee_ledger()
  {
  $data = ['title' => 'Employees Ledger'];
  
  $data['employee'] = $this->pm->get_data('users',false);
  $data['company'] = $this->pm->company_details();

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
      
      $id = $_GET['demployee'];

      $data['sale'] = $this->pm->get_emp_dsales_data($id,$sdate,$edate);
      $data['purchase'] = $this->pm->get_emp_dpurchases_data($id,$sdate,$edate);
      $data['voucher'] = $this->pm->get_emp_dvouchers_data($id,$sdate,$edate);
      $data['return'] = $this->pm->get_emp_dreturns_data($id,$sdate,$edate);
      $data['preturn'] = $this->pm->get_emp_dpreturns_data($id,$sdate,$edate);
      }
    else if($report == 'monthlyReports')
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
      
      $id = $_GET['memployee'];

      $data['sale'] = $this->pm->get_emp_msales_data($id,$month,$year);
      $data['purchase'] = $this->pm->get_emp_mpurchases_data($id,$month,$year);
      $data['voucher'] = $this->pm->get_emp_mvouchers_data($id,$month,$year);
      $data['return'] = $this->pm->get_emp_mreturns_data($id,$month,$year);
      $data['preturn'] = $this->pm->get_emp_mpreturns_data($id,$month,$year);
      }
    else if($report == 'yearlyReports')
      {
      $year = $_GET['ryear'];
      $data['year'] = $year;
      $data['report'] = $report;
      $id = $_GET['yemployee'];

      $data['sale'] = $this->pm->get_emp_ysales_data($id,$year);
      $data['purchase'] = $this->pm->get_emp_ypurchases_data($id,$year);
      $data['voucher'] = $this->pm->get_emp_yvouchers_data($id,$year);
      $data['return'] = $this->pm->get_emp_yreturns_data($id,$year);
      $data['preturn'] = $this->pm->get_emp_ypreturns_data($id,$year);
      }
    else if($report == 'ocust')
      {
      $data['report'] = $report;
      $id = $_GET['employee'];

      $data['sale'] = $this->pm->get_emp_sales_data($id);
      $data['purchase'] = $this->pm->get_emp_purchases_data($id);
      $data['voucher'] = $this->pm->get_emp_vouchers_data($id);
      $data['return'] = $this->pm->get_emp_returns_data($id);
      $data['preturn'] = $this->pm->get_emp_preturns_data($id);
      }
    }
  else
    {
    
    }
    
  $this->load->view('employees/employee_ledger',$data);
}





}