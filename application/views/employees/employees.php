<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Staff / Employee</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Staff / Employee</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <?php
    $exception = $this->session->userdata('exception');
    if(isset($exception))
    {
    echo $exception;
    $this->session->unset_userdata('exception');
    } ?>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Staff / Employee List</h3>
                <?php if($_SESSION['new_employee'] == 1){ ?>
                <button type="button" class="btn btn-primary add_emp" data-toggle="modal" data-target=".bs-example-modal-aemp" style="float: right" ><i class="fa fa-plus"></i> New Staff</button>
                <?php } ?>
              </div>

              <div class="card-body">
                <div class="table-responsive">
                  <table id="example" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>SN</th>
                      <th>ID</th>
                      <th>NAME</th>
                      <th>MOBILE</th>
                      <th>EMAIL</th>
                      <th>ADDRESS</th>
                      <th>JOIN DATE</th>
                      <th>SALARY</th>
                      <th>STATUS</th>
                      <th>ENTRY BY </th>
                      <th>ENTRY TIME</th>
                      <th style="width: 8%;">ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($employee as $value) {
                    $i++;
                    ?>
                    <tr class="gradeX">
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value['empCode']; ?></td>
                      <td><?php echo $value['empName']; ?></td>
                      <td><?php echo $value['phone']; ?></td>
                      <td><?php echo $value['email']; ?></td>
                      <td><?php echo $value['empaddress']; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($value['joiningDate'])); ?></td>
                      <td><?php echo number_format($value['salary'], 2); ?></td>
                      <td><?php echo $value['status']; ?></td>      
                      <td><?php echo $value['name']; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($value['regdate'])).' <br><span style="font-weight:bold;">'.date('h:i:s a', strtotime($value['regdate'])).'</span>'; ?></td>
                      <td>
                        <a class=" btn btn-info btn-xs" href="<?php echo base_url('employee/view_cv').'/'.$value['empid'] ?>" target="_blank"><i class="fa fa-eye"></i></a>
                        <?php if($_SESSION['edit_employee'] == 1){ ?>
                        <button type="button" class="btn btn-success btn-xs emp_edit" data-toggle="modal" data-target=".bs-example-modal-eemp" id="<?php echo $value['empid']; ?>" ><i class="fa fa-edit"></i></button>
                        <?php } if($_SESSION['delete_employee'] == 1){ ?>
                        <a class="btn btn-danger btn-xs" href="<?php echo site_url('employee/delete_Employee').'/'.$value['empid'] ?>" onclick="return confirm('Are you sure you want to Delete this Employee ?');" ><i class="fa fa-trash"></i></a>
                        <?php } ?>
                     </td>
                    </tr>   
                    <?php } ?> 
                  </tbody>
                </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

    <div class="modal fade bs-example-modal-aemp" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Staff Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Employee/save_employee');?>" method="post" enctype="multipart/form-data" >
            <div class="col-md-12 col-sm-12 col-12">
              <div class="row">
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Photo ID <span style="color:gray;">(Optional) </span></label>
                  <input type="file" name="userfile" >
                </div>
                <?php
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
                ?>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Staff / Employee ID *</label>
                  <input type="text" class="form-control" name="empCode" value="<?php echo $cusid; ?>" required >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Staff / Employee Name *</label>
                  <input type="text" class="form-control" name="employeeName" placeholder="Staff / Employee Name" required >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Department</label>
                      <select name="dptid" id="department" class="form-control select2" style="width:100%;">
                        <option value="">Select One</option>
                        <?php foreach ($dept as $value) { ?>
                        <option value="<?php echo $value['dptid']; ?>"><?php echo $value['dptName']; ?></option>
                        <?php } ?>
                      </select>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Designation</label>
                      <select name="designation" class="form-control select2" style="width:100%;">
                        <option value="">Select One</option>
                        <?php foreach ($des as $value) { ?>
                        <option value="<?php echo $value['dsId']; ?>"><?php echo $value['dsName']; ?></option>
                        <?php } ?>
                      </select>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Employee Type</label>
                  <select name="empType" class="form-control"  >
                    <option value="">Select One</option>
                    <option value="1">Permanent</option>
                    <option value="2">Contractual</option>
                    <option value="3">Daily Basis</option>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Select Location *</label>
                      <select class="form-control select2" name="compid" required style="width:100%;">
                        <option value="">Select One</option>
                        <?php foreach($location as $value){ ?>
                        <option value="<?php echo $value['compid']; ?>"><?php echo $value['compName']; ?></option>
                        <?php } ?>
                      </select>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Select Company *</label>
                  <div>
                      <select class="form-control" name="company" required style="width:100%;">
                        <option value="">Select One</option>
                        <?php foreach($company as $value){ ?>
                        <option value="<?php echo $value['com_pid']; ?>"><?php echo $value['com_name']; ?></option>
                        <?php } ?>
                      </select>
                  </div>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Gender</label>
                  <select name="gender" class="form-control"  >
                    <option value="">Select One</option>
                    <option value="1">Male</option>
                    <option value="2">Female</option>
                    <option value="3">Other</option>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>NID</label>
                  <input type="text" class="form-control" name="nid" placeholder="NID Number" >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Birth ID</label>
                  <input type="text" class="form-control" name="bid" placeholder="Birth ID" >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Contact Number *</label>
                  <input type="text" class="form-control" name="phone" placeholder="Mobile Number *" onkeypress="return isNumberKey(event)" maxlength="11" minlength="11" required >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Email</label>
                  <input type="email" class="form-control" name="email" placeholder="example@gmail.com" >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Present Address *</label>
                  <input type="text" class="form-control" name="empaddress" placeholder="Address" required >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Permanent Address </label>
                  <input type="text" class="form-control" name="pAddress" placeholder="Permanent Address">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Blood Group </label>
                  <input type="text" class="form-control" name="blood" placeholder="Blood Group">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Academic Status </label>
                  <input type="text" class="form-control" name="aStatus" placeholder="Academic Status">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Experience </label>
                  <textarea type="text" class="form-control" name="experience" placeholder="Experience"></textarea>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Joining Date *</label>
                  <input type="text" class="form-control datepicker" name="joiningDate" placeholder="Joining Date" required >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Father's Name </label>
                  <input type="text" class="form-control" name="fName" placeholder="Father's Name">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Father's NID </label>
                  <input type="text" class="form-control" name="fNid" placeholder="Father's NID">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Father's Mobile </label>
                  <input type="text" class="form-control" name="fPhone" placeholder="Father's Phone">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Mother's Name </label>
                  <input type="text" class="form-control" name="mName" placeholder="Mother's Name">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Mother's NID </label>
                  <input type="text" class="form-control" name="mNid" placeholder="Mother's NID">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Mother's Mobile </label>
                  <input type="text" class="form-control" name="mPhone" placeholder="Mother's Phone">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Marital Status</label>
                  <select name="mStatus" class="form-control"  >  
                    <option value="">Select One</option>
                    <option value="1">Married</option>
                    <option value="2">Unmarried</option>
                    <option value="3">Widow</option>
                    <option value="4">Others</option>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>No. of Child </label>
                  <input type="text" class="form-control" name="childNo" placeholder="No. of Child">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Spouse Name </label>
                  <input type="text" class="form-control" name="sName" placeholder="Spouse Name">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Spouse NID </label>
                  <input type="text" class="form-control" name="sNid" placeholder="Spouse NID">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Spouse Mobile </label>
                  <input type="text" class="form-control" name="sPhone" placeholder="Spouse Phone">
                </div>
                
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Salary</label>
                  <input type="text" class="form-control" name="salary" placeholder="Salary" >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>NOC </label>
                  <input type="file" name="noc">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Chairman/Commissioner Certificate</label>
                  <input type="file" name="cert" >
                </div>
                
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Documents</label>
                  <input type="file" name="docs">
                </div>
                <!--<div class="form-group col-md-3 col-sm-3 col-12">-->
                <!--  <label>CL</label>-->
                <!--  <input type="text" class="form-control" name="cl" placeholder="CL">-->
                <!--</div>-->
                <!--<div class="form-group col-md-3 col-sm-3 col-12">-->
                <!--  <label>ML</label>-->
                <!--  <input type="text" class="form-control" name="ml" placeholder="ML" >-->
                <!--</div>-->
                <!--<div class="form-group col-md-3 col-sm-3 col-12">-->
                <!--  <label>EL</label>-->
                <!--  <input type="text" class="form-control" name="el" placeholder="el" >-->
                <!--</div>-->
              </div>
              <input type="hidden" id="emp_id" name="emp_id" >
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade bs-example-modal-eemp" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-xl">
        <div class="modal-content" >
          <div class="modal-header">
            <h4 class="modal-title" >Update Staff Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Employee/update_Employee');?>" method="post" enctype="multipart/form-data">
            <div class="col-md-12 col-sm-12 col-12">
              <div class="row">
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Photo ID <span style="color:gray;">(Optional) </span></label>
                  <input type="file" name="userfile" id="photo">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Staff / Employee ID *</label>
                  <input type="text" class="form-control" name="empCode" id="empCode" required >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Staff / Employee Name *</label>
                  <input type="text" class="form-control" name="employeeName" id="empName" required>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Department</label>
                  <select name="dptid" id="empdept" class="form-control"  >
                    <option value="">Select One</option>
                    <?php foreach ($dept as $value) { ?>
                    <option value="<?php echo $value['dptid']; ?>"><?php echo $value['dptName']; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Designation</label>
                  <div>
                      <select name="designation" id="designation" class="form-control" style="width:100%;">
                        <option value="">Select One</option>
                        <?php foreach ($des as $value) { ?>
                        <option value="<?php echo $value['dsId']; ?>"><?php echo $value['dsName']; ?></option>
                        <?php } ?>
                      </select>
                  </div>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Employee Type</label>
                  <select name="empType" id="empType" class="form-control"  >
                    <option value="">Select One</option>
                    <option value="1">Permanent</option>
                    <option value="2">Contractual</option>
                    <option value="3">Daily Basis</option>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Gender</label>
                  <select name="gender" id="gender" class="form-control"  >
                    <option value="">Select One</option>
                    <option value="1">Male</option>
                    <option value="2">Female</option>
                    <option value="3">Other</option>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Select Location *</label>
                  <div>
                      <select class="form-control" name="compid" id="compid" required style="width:100%;">
                        <option value="">Select One</option>
                        <?php foreach($location as $value){ ?>
                        <option value="<?php echo $value['compid']; ?>"><?php echo $value['compName']; ?></option>
                        <?php } ?>
                      </select>
                  </div>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Select Company *</label>
                  <div>
                      <select class="form-control" name="company" id="company" required style="width:100%;">
                        <option value="">Select One</option>
                        <?php foreach($company as $value){ ?>
                        <option value="<?php echo $value['com_pid']; ?>"><?php echo $value['com_name']; ?></option>
                        <?php } ?>
                      </select>
                  </div>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>NID</label>
                  <input type="text" class="form-control" name="nid" id="nid" >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Birth ID</label>
                  <input type="text" class="form-control" name="bid" id="bid" >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Contact Number *</label>
                  <input type="text" class="form-control" name="phone" id="phone" onkeypress="return isNumberKey(event)" maxlength="11" minlength="11" required >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Email</label>
                  <input type="email" class="form-control" name="email" id="email">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Present Address *</label>
                  <input type="text" class="form-control" name="empaddress" id="preAddress" required >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Permanent Address </label>
                  <input type="text" class="form-control" name="pAddress" id="pAddress">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Blood Group </label>
                  <input type="text" class="form-control" name="blood" id="blood">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Academic Status </label>
                  <input type="text" class="form-control" name="aStatus" id="aStatus">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Experience </label>
                  <textarea type="text" class="form-control" name="experience" id="experience"></textarea>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>NOC </label>
                   <input type="file" name="noc" id="noc">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Chairman/Commissioner Certificate</label>
                  <input type="file" name="cert" >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Documents</label>
                  <input type="file" name="docs" >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Joining Date *</label>
                  <input type="date" class="form-control datepicker" name="joiningDate" id="jDate" required >
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Father's Name </label>
                  <input type="text" class="form-control" name="fName" id="fName">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Father's NID </label>
                  <input type="text" class="form-control" name="fNid" id="fNid">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Father's Mobile </label>
                  <input type="text" class="form-control" name="fPhone" id="fPhone">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Mother's Name </label>
                  <input type="text" class="form-control" name="mName" id="mName">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Mother's NID </label>
                  <input type="text" class="form-control" name="mNid" id="mNid">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Mother's Mobile </label>
                  <input type="text" class="form-control" name="mPhone" id="mPhone">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Marital Status</label>
                  <select name="mStatus" id="mStatus" class="form-control"  >  
                    <option value="">Select One</option>
                    <option value="1">Married</option>
                    <option value="2">Unmarried</option>
                    <option value="3">Widow</option>
                    <option value="4">Others</option>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>No. of Child </label>
                  <input type="text" class="form-control" id="childNo" name="childNo" placeholder="No. of Child">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Spouse Name </label>
                  <input type="text" class="form-control" name="sName" id="sName">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Spouse NID </label>
                  <input type="text" class="form-control" name="sNid" id="sNid">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Spouse Mobile </label>
                  <input type="text" class="form-control" name="sPhone" id="sPhone">
                </div>
                <div class="form-group col-md-3 col-sm-3 col-12">
                  <label>Salary</label>
                  <input type="text" class="form-control" name="salary" id="salary">
                </div>
                <!--<div class="form-group col-md-3 col-sm-3 col-12">-->
                <!--  <label>CL</label>-->
                <!--  <input type="text" class="form-control" name="cl" id="cl" placeholder="CL">-->
                <!--</div>-->
                <!--<div class="form-group col-md-3 col-sm-3 col-12">-->
                <!--  <label>ML</label>-->
                <!--  <input type="text" class="form-control" name="ml" id="ml" placeholder="ML" >-->
                <!--</div>-->
                <!--<div class="form-group col-md-3 col-sm-3 col-12">-->
                <!--  <label>EL</label>-->
                <!--  <input type="text" class="form-control" name="el" id="el" placeholder="el" >-->
                <!--</div>-->
                <div class="form-group col-md-3 col-sm-3 col-12" >
                  <label>Status</label>
                  <select class="form-control" name="status" id="status" >
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                  </select>
                </div>
              </div>
              <input type="hidden" id="emp_id" name="emp_id" required >
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    
<?php $this->load->view('footer/footer'); ?>

    <script type="text/javascript">
      $(document).ready(function(){
        $(document).on('click','.emp_edit',function(){
          var catid = $(this).attr('id');
          //alert(l_id);
          $('input[name="emp_id"]').val(catid);
          });

        $(document).on('click','.emp_edit',function(){
          var id = $(this).attr('id');
            //alert(id);
          var url = '<?php echo base_url() ?>Employee/get_emp_data';
            //alert(url);
          $.ajax({
            method: 'POST',
            url     : url,
            dataType: 'json',
            data    : {'id' : id},
            success:function(data){ 
              console.log(data);
              var HTML = data["empCode"];
              var HTML1 = data["empName"];
              var HTML2 = data["empaddress"];
              var HTML3 = data["phone"];
              var HTML4 = data["email"];
              var HTML5 = data["joiningDate"];
              var HTML6 = data["salary"];
              var HTML7 = data["nid"];
              var HTML8 = data["status"];
              var HTML9 = data["dpt_id"];
            //   var HTML10 = data["experience"];/
            //   alert(HTML5);
              $("#empCode").val(HTML);
              $("#empName").val(HTML1);
              $("#preAddress").val(HTML2);
              $("#phone").val(HTML3);
            //   $("#photo").val(data["photo"]);
              $("#email").val(HTML4);
              $("#jDate").val(HTML5);
              $("#salary").val(HTML6);
              $("#nid").val(HTML7);
              $("#status").val(HTML8);
              $("#empdept").val(HTML9);
              $("#designation").val(data["designation"]);
              $("#experience").val(data["experience"]);
              $("#gender").val(data["gender"]);
              $("#compid").val(data["compid"]);
              $("#company").val(data["company"]);
              $("#childNo").val(data["childNo"]);
              $("#bid").val(data["bid"]);
              $("#pAddress").val(data["pAddress"]);
              $("#blood").val(data["blood"]);
              $("#aStatus").val(data["aStatus"]);
              $("#noc").val(data["noc"]);
              $("#fName").val(data["fName"]);
              $("#fNid").val(data["fNid"]);
              $("#fPhone").val(data["fPhone"]);
              $("#mName").val(data["mName"]);
              $("#mNid").val(data["mNid"]);
              $("#mPhone").val(data["mPhone"]);
              $("#mStatus").val(data["mStatus"]);
              $("#sName").val(data["sName"]);
              $("#sNid").val(data["sNid"]);
              $("#sPhone").val(data["sPhone"]);
              $("#mPhone").val(data["mPhone"]);
              $("#empType").val(data["empType"]);
            //   $("#cl").val(data["cl"]);
            //   $("#ml").val(data["ml"]);
            //   $("#el").val(data["el"]);
              },
            error:function(){
              alert('error');
              }
            });
          });
        });
    </script>