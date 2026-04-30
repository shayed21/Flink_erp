<?php
$query = $this->db->select('empid')
                  ->from('employees')
                  ->limit(1)
                  ->order_by('empid', 'DESC')
                  ->get()
                  ->row();

if ($query)
  {
  $sn = $query->empid + 1;
  }
else
  {
  $sn = 1;
  }

$cn = strtoupper(substr($_SESSION['compname'], 0, 3));
$pc = sprintf("%'05d", $sn);
$nextEmployeeCode = 'E-' . $cn . $pc;
?>

<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

<style>
  .employee-modal-shell .modal-dialog {
    max-width: 1240px;
    margin: 1rem auto;
  }

  .employee-modal-shell .modal-content {
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 2rem);
    border: 0;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 28px 60px rgba(15, 23, 42, 0.2);
  }

  .employee-modal-shell form {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    min-height: 0;
  }

  .employee-modal-shell .modal-header {
    flex-shrink: 0;
    padding: 1.35rem 1.5rem 0.9rem;
    border-bottom: 0;
    background:
      radial-gradient(circle at top right, rgba(255, 255, 255, 0.14), transparent 30%),
      linear-gradient(135deg, #113a63 0%, #0f766e 100%);
    color: #fff;
  }

  .employee-modal-shell .modal-title {
    font-size: 1.3rem;
    font-weight: 800;
  }

  .employee-modal-shell .modal-subtitle {
    margin-top: 0.35rem;
    color: rgba(255, 255, 255, 0.78);
    font-size: 0.92rem;
  }

  .employee-modal-shell .close {
    color: #fff;
    text-shadow: none;
    opacity: 0.9;
  }

  .employee-modal-shell .modal-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    overflow-x: hidden;
    -webkit-overflow-scrolling: touch;
    padding: 1.35rem 1.5rem;
    background: linear-gradient(180deg, #f4f8fc 0%, #fbfdff 100%);
  }

  .employee-modal-shell .modal-footer {
    flex-shrink: 0;
    padding: 1rem 1.5rem 1.4rem;
    border-top: 0;
    background: #fbfdff;
    box-shadow: 0 -12px 30px rgba(15, 23, 42, 0.06);
  }

  .employee-modal-banner {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.9rem;
    margin-bottom: 1.15rem;
    padding: 1rem 1.1rem;
    border: 1px solid #dce8f3;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.92);
  }

  .employee-modal-banner__title {
    color: #12263f;
    font-size: 1rem;
    font-weight: 800;
  }

  .employee-modal-banner__text {
    color: #61758a;
    font-size: 0.9rem;
  }

  .employee-modal-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.58rem 0.85rem;
    border-radius: 999px;
    background: #eaf5f2;
    color: #0f766e;
    font-size: 0.82rem;
    font-weight: 800;
    white-space: nowrap;
  }

  .employee-modal-section {
    margin-bottom: 1.15rem;
    padding: 1.15rem;
    border: 1px solid #dbe6f0;
    border-radius: 22px;
    background: rgba(255, 255, 255, 0.96);
    box-shadow: 0 14px 28px rgba(15, 23, 42, 0.04);
  }

  .employee-modal-section:last-child {
    margin-bottom: 0;
  }

  .employee-modal-section__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 1rem;
  }

  .employee-modal-section__title {
    margin: 0;
    color: #12263f;
    font-size: 1rem;
    font-weight: 800;
  }

  .employee-modal-section__meta {
    color: #6b7f94;
    font-size: 0.85rem;
  }

  .employee-modal-section label {
    color: #41566d;
    font-size: 0.84rem;
    font-weight: 700;
    margin-bottom: 0.42rem;
  }

  .employee-modal-shell .form-control,
  .employee-modal-shell .form-control-file,
  .employee-modal-shell select,
  .employee-modal-shell textarea {
    border-radius: 14px;
  }

  .employee-modal-shell .form-control,
  .employee-modal-shell select,
  .employee-modal-shell textarea {
    min-height: 44px;
    border: 1px solid #d7e3ee;
    background: #f9fbfd;
    box-shadow: none;
  }

  .employee-modal-shell textarea.form-control {
    min-height: 92px;
    resize: vertical;
  }

  .employee-modal-shell .form-control:focus,
  .employee-modal-shell select:focus,
  .employee-modal-shell textarea:focus {
    border-color: rgba(37, 99, 235, 0.35);
    box-shadow: 0 0 0 0.18rem rgba(37, 99, 235, 0.08);
    background: #fff;
  }

  .employee-modal-shell .form-control-file {
    padding: 0.55rem 0.75rem;
    border: 1px dashed #cbd8e6;
    background: #f9fbfd;
  }

  .employee-form-note {
    color: #6b7f94;
    font-size: 0.78rem;
    margin-top: 0.3rem;
  }

  .employee-modal-shell .btn {
    border-radius: 14px;
    font-weight: 700;
    padding: 0.72rem 1rem;
  }

  .employee-modal-shell .btn-payroll {
    min-width: 132px;
  }

  @media (max-width: 767.98px) {
    .employee-modal-shell .modal-dialog {
      margin: 0.5rem;
    }

    .employee-modal-shell .modal-content {
      max-height: calc(100vh - 1rem);
      border-radius: 22px;
    }

    .employee-modal-shell .modal-header,
    .employee-modal-shell .modal-body,
    .employee-modal-shell .modal-footer {
      padding-left: 1rem;
      padding-right: 1rem;
    }

    .employee-modal-section {
      padding: 1rem;
      border-radius: 18px;
    }
  }
</style>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6 payroll-header">
          <h1>Staff / Employee</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right payroll-breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item active">Staff / Employee</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <?php
  $exception = $this->session->userdata('exception');
  if (isset($exception))
    {
    echo $exception;
    $this->session->unset_userdata('exception');
    }
  ?>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-12">
          <div class="card payroll-card card-outline card-info">
            <div class="card-header">
              <h3 class="card-title">Staff / Employee List</h3>
              <?php if ($_SESSION['new_employee'] == 1) { ?>
              <button type="button" class="btn btn-payroll add_emp" data-toggle="modal" data-target="#employeeCreateModal" style="float: right">
                <i class="fa fa-plus"></i> New Staff
              </button>
              <?php } ?>
            </div>

            <div class="card-body">
              <div class="table-responsive payroll-responsive">
                <table id="example" class="table table-striped payroll-table">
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
                      <th>ENTRY BY</th>
                      <th>ENTRY TIME</th>
                      <th style="width: 8%;">ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($employee as $value)
                      {
                      $i++;
                    ?>
                    <tr class="gradeX">
                      <td><?php echo $i; ?></td>
                      <td><?php echo html_escape($value['empCode']); ?></td>
                      <td><?php echo html_escape($value['empName']); ?></td>
                      <td><?php echo html_escape($value['phone']); ?></td>
                      <td><?php echo html_escape($value['email']); ?></td>
                      <td><?php echo html_escape($value['empaddress']); ?></td>
                      <td><?php echo date('d-m-Y', strtotime($value['joiningDate'])); ?></td>
                      <td><?php echo number_format($value['salary'], 2); ?></td>
                      <td><?php echo html_escape($value['status']); ?></td>
                      <td><?php echo html_escape($value['name']); ?></td>
                      <td><?php echo date('d-m-Y', strtotime($value['regdate'])) . ' <br><span style="font-weight:bold;">' . date('h:i:s a', strtotime($value['regdate'])) . '</span>'; ?></td>
                      <td>
                        <a class="btn btn-payroll btn-xs" href="<?php echo base_url('employee/view_cv') . '/' . $value['empid']; ?>" target="_blank"><i class="fa fa-eye"></i></a>
                        <?php if ($_SESSION['edit_employee'] == 1) { ?>
                        <button type="button" class="btn btn-payroll btn-xs emp_edit" data-toggle="modal" data-target="#employeeEditModal" data-id="<?php echo $value['empid']; ?>">
                          <i class="fa fa-edit"></i>
                        </button>
                        <?php } if ($_SESSION['delete_employee'] == 1) { ?>
                        <a class="btn btn-secondary btn-xs" href="<?php echo site_url('employee/delete_Employee') . '/' . $value['empid']; ?>" onclick="return confirm('Are you sure you want to Delete this Employee ?');"><i class="fa fa-trash"></i></a>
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

<div class="modal fade employee-modal-shell" id="employeeCreateModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable" role="document">
    <div class="modal-content payroll-card">
      <form action="<?php echo base_url('Employee/save_employee'); ?>" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <div>
            <h4 class="modal-title">Staff Information</h4>
            <div class="modal-subtitle">Create a complete employee profile with cleaner structure, better spacing, and all required HR details in one flow.</div>
          </div>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>

        <div class="modal-body">
          <div class="employee-modal-banner">
            <div>
              <div class="employee-modal-banner__title">New staff profile setup</div>
              <div class="employee-modal-banner__text">Start with identity and placement, then complete contact, family, and document details.</div>
            </div>
            <div class="employee-modal-chip">
              <i class="fas fa-id-badge"></i>
              Next Code: <?php echo html_escape($nextEmployeeCode); ?>
            </div>
          </div>

          <div class="employee-modal-section">
            <div class="employee-modal-section__head">
              <div>
                <h5 class="employee-modal-section__title">Identity & Placement</h5>
                <div class="employee-modal-section__meta">Core profile, department, role, location, and company mapping.</div>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-lg-3 col-md-6">
                <label>Photo ID <span class="text-muted">(Optional)</span></label>
                <input type="file" class="form-control-file" name="userfile">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Staff / Employee ID *</label>
                <input type="text" class="form-control" name="empCode" value="<?php echo $nextEmployeeCode; ?>" required>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Staff / Employee Name *</label>
                <input type="text" class="form-control" name="employeeName" placeholder="Staff / Employee Name" required>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Department</label>
                <select name="dptid" class="form-control">
                  <option value="">Select One</option>
                  <?php foreach ($dept as $value) { ?>
                  <option value="<?php echo $value['dptid']; ?>"><?php echo html_escape($value['dptName']); ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Designation</label>
                <select name="designation" class="form-control">
                  <option value="">Select One</option>
                  <?php foreach ($des as $value) { ?>
                  <option value="<?php echo $value['dsId']; ?>"><?php echo html_escape($value['dsName']); ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Employee Type</label>
                <select name="empType" class="form-control">
                  <option value="">Select One</option>
                  <option value="1">Permanent</option>
                  <option value="2">Contractual</option>
                  <option value="3">Daily Basis</option>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Select Location *</label>
                <select class="form-control" name="compid" required>
                  <option value="">Select One</option>
                  <?php foreach ($location as $value) { ?>
                  <option value="<?php echo $value['compid']; ?>"><?php echo html_escape($value['compName']); ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Select Company *</label>
                <select class="form-control" name="company" required>
                  <option value="">Select One</option>
                  <?php foreach ($company as $value) { ?>
                  <option value="<?php echo $value['com_pid']; ?>"><?php echo html_escape($value['com_name']); ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Gender</label>
                <select name="gender" class="form-control">
                  <option value="">Select One</option>
                  <option value="1">Male</option>
                  <option value="2">Female</option>
                  <option value="3">Other</option>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>NID</label>
                <input type="text" class="form-control" name="nid" placeholder="NID Number">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Birth ID</label>
                <input type="text" class="form-control" name="bid" placeholder="Birth ID">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Joining Date *</label>
                <input type="text" class="form-control datepicker" name="joiningDate" placeholder="Joining Date" required>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Salary</label>
                <input type="text" class="form-control" name="salary" placeholder="Salary">
              </div>
            </div>
          </div>

          <div class="employee-modal-section">
            <div class="employee-modal-section__head">
              <div>
                <h5 class="employee-modal-section__title">Contact & Address</h5>
                <div class="employee-modal-section__meta">Primary communication details and present/permanent address information.</div>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-lg-3 col-md-6">
                <label>Contact Number *</label>
                <input type="text" class="form-control" name="phone" placeholder="Mobile Number" onkeypress="return isNumberKey(event)" maxlength="11" minlength="11" required>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Email</label>
                <input type="email" class="form-control" name="email" placeholder="example@gmail.com">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Present Address *</label>
                <input type="text" class="form-control" name="empaddress" placeholder="Present Address" required>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Permanent Address</label>
                <input type="text" class="form-control" name="pAddress" placeholder="Permanent Address">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Blood Group</label>
                <input type="text" class="form-control" name="blood" placeholder="Blood Group">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Academic Status</label>
                <input type="text" class="form-control" name="aStatus" placeholder="Academic Status">
              </div>
              <div class="form-group col-lg-6 col-md-12">
                <label>Experience</label>
                <textarea class="form-control" name="experience" placeholder="Experience summary, key roles, or notable work history"></textarea>
              </div>
            </div>
          </div>

          <div class="employee-modal-section">
            <div class="employee-modal-section__head">
              <div>
                <h5 class="employee-modal-section__title">Family & Personal Details</h5>
                <div class="employee-modal-section__meta">Guardian, parent, spouse, and marital information for the staff record.</div>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-lg-3 col-md-6">
                <label>Father's Name</label>
                <input type="text" class="form-control" name="fName" placeholder="Father's Name">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Father's NID</label>
                <input type="text" class="form-control" name="fNid" placeholder="Father's NID">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Father's Mobile</label>
                <input type="text" class="form-control" name="fPhone" placeholder="Father's Phone">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Mother's Name</label>
                <input type="text" class="form-control" name="mName" placeholder="Mother's Name">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Mother's NID</label>
                <input type="text" class="form-control" name="mNid" placeholder="Mother's NID">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Mother's Mobile</label>
                <input type="text" class="form-control" name="mPhone" placeholder="Mother's Phone">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Marital Status</label>
                <select name="mStatus" class="form-control">
                  <option value="">Select One</option>
                  <option value="1">Married</option>
                  <option value="2">Unmarried</option>
                  <option value="3">Widow</option>
                  <option value="4">Others</option>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>No. of Child</label>
                <input type="text" class="form-control" name="childNo" placeholder="No. of Child">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Spouse Name</label>
                <input type="text" class="form-control" name="sName" placeholder="Spouse Name">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Spouse NID</label>
                <input type="text" class="form-control" name="sNid" placeholder="Spouse NID">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Spouse Mobile</label>
                <input type="text" class="form-control" name="sPhone" placeholder="Spouse Phone">
              </div>
            </div>
          </div>

          <div class="employee-modal-section">
            <div class="employee-modal-section__head">
              <div>
                <h5 class="employee-modal-section__title">Documents</h5>
                <div class="employee-modal-section__meta">Upload supporting files for compliance and HR recordkeeping.</div>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-lg-4 col-md-6">
                <label>NOC</label>
                <input type="file" class="form-control-file" name="noc">
              </div>
              <div class="form-group col-lg-4 col-md-6">
                <label>Chairman/Commissioner Certificate</label>
                <input type="file" class="form-control-file" name="cert">
              </div>
              <div class="form-group col-lg-4 col-md-6">
                <label>Documents</label>
                <input type="file" class="form-control-file" name="docs">
                <div class="employee-form-note">Accepted types follow the current backend upload settings.</div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-payroll"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade employee-modal-shell" id="employeeEditModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable" role="document">
    <div class="modal-content payroll-card">
      <form action="<?php echo base_url('Employee/update_Employee'); ?>" method="post" enctype="multipart/form-data" id="employeeEditForm">
        <div class="modal-header">
          <div>
            <h4 class="modal-title">Update Staff Information</h4>
            <div class="modal-subtitle">Review and refine the existing employee profile with the same modern structure used in staff creation.</div>
          </div>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>

        <div class="modal-body">
          <div class="employee-modal-banner">
            <div>
              <div class="employee-modal-banner__title">Edit staff profile</div>
              <div class="employee-modal-banner__text">Update profile details, role mapping, family info, documents, and active status from one place.</div>
            </div>
            <div class="employee-modal-chip">
              <i class="fas fa-pen-to-square"></i>
              Update Mode
            </div>
          </div>

          <div class="employee-modal-section">
            <div class="employee-modal-section__head">
              <div>
                <h5 class="employee-modal-section__title">Identity & Placement</h5>
                <div class="employee-modal-section__meta">Edit basic profile, posting details, and active assignment fields.</div>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-lg-3 col-md-6">
                <label>Photo ID <span class="text-muted">(Optional)</span></label>
                <input type="file" class="form-control-file" name="userfile" id="photo">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Staff / Employee ID *</label>
                <input type="text" class="form-control" name="empCode" id="empCode" required>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Staff / Employee Name *</label>
                <input type="text" class="form-control" name="employeeName" id="empName" required>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Department</label>
                <select name="dptid" id="empdept" class="form-control">
                  <option value="">Select One</option>
                  <?php foreach ($dept as $value) { ?>
                  <option value="<?php echo $value['dptid']; ?>"><?php echo html_escape($value['dptName']); ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Designation</label>
                <select name="designation" id="designation" class="form-control">
                  <option value="">Select One</option>
                  <?php foreach ($des as $value) { ?>
                  <option value="<?php echo $value['dsId']; ?>"><?php echo html_escape($value['dsName']); ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Employee Type</label>
                <select name="empType" id="empType" class="form-control">
                  <option value="">Select One</option>
                  <option value="1">Permanent</option>
                  <option value="2">Contractual</option>
                  <option value="3">Daily Basis</option>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Gender</label>
                <select name="gender" id="gender" class="form-control">
                  <option value="">Select One</option>
                  <option value="1">Male</option>
                  <option value="2">Female</option>
                  <option value="3">Other</option>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Select Location *</label>
                <select class="form-control" name="compid" id="compid" required>
                  <option value="">Select One</option>
                  <?php foreach ($location as $value) { ?>
                  <option value="<?php echo $value['compid']; ?>"><?php echo html_escape($value['compName']); ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Select Company *</label>
                <select class="form-control" name="company" id="company" required>
                  <option value="">Select One</option>
                  <?php foreach ($company as $value) { ?>
                  <option value="<?php echo $value['com_pid']; ?>"><?php echo html_escape($value['com_name']); ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>NID</label>
                <input type="text" class="form-control" name="nid" id="nid">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Birth ID</label>
                <input type="text" class="form-control" name="bid" id="bid">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Joining Date *</label>
                <input type="date" class="form-control" name="joiningDate" id="jDate" required>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Salary</label>
                <input type="text" class="form-control" name="salary" id="salary">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Status</label>
                <select class="form-control" name="status" id="status">
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                </select>
              </div>
            </div>
          </div>

          <div class="employee-modal-section">
            <div class="employee-modal-section__head">
              <div>
                <h5 class="employee-modal-section__title">Contact & Address</h5>
                <div class="employee-modal-section__meta">Maintain communication details and address information for the employee file.</div>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-lg-3 col-md-6">
                <label>Contact Number *</label>
                <input type="text" class="form-control" name="phone" id="phone" onkeypress="return isNumberKey(event)" maxlength="11" minlength="11" required>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Email</label>
                <input type="email" class="form-control" name="email" id="email">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Present Address *</label>
                <input type="text" class="form-control" name="empaddress" id="preAddress" required>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Permanent Address</label>
                <input type="text" class="form-control" name="pAddress" id="pAddress">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Blood Group</label>
                <input type="text" class="form-control" name="blood" id="blood">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Academic Status</label>
                <input type="text" class="form-control" name="aStatus" id="aStatus">
              </div>
              <div class="form-group col-lg-6 col-md-12">
                <label>Experience</label>
                <textarea class="form-control" name="experience" id="experience"></textarea>
              </div>
            </div>
          </div>

          <div class="employee-modal-section">
            <div class="employee-modal-section__head">
              <div>
                <h5 class="employee-modal-section__title">Family & Personal Details</h5>
                <div class="employee-modal-section__meta">Update guardian, family, spouse, and related personal details.</div>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-lg-3 col-md-6">
                <label>Father's Name</label>
                <input type="text" class="form-control" name="fName" id="fName">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Father's NID</label>
                <input type="text" class="form-control" name="fNid" id="fNid">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Father's Mobile</label>
                <input type="text" class="form-control" name="fPhone" id="fPhone">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Mother's Name</label>
                <input type="text" class="form-control" name="mName" id="mName">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Mother's NID</label>
                <input type="text" class="form-control" name="mNid" id="mNid">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Mother's Mobile</label>
                <input type="text" class="form-control" name="mPhone" id="mPhone">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Marital Status</label>
                <select name="mStatus" id="mStatus" class="form-control">
                  <option value="">Select One</option>
                  <option value="1">Married</option>
                  <option value="2">Unmarried</option>
                  <option value="3">Widow</option>
                  <option value="4">Others</option>
                </select>
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>No. of Child</label>
                <input type="text" class="form-control" id="childNo" name="childNo" placeholder="No. of Child">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Spouse Name</label>
                <input type="text" class="form-control" name="sName" id="sName">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Spouse NID</label>
                <input type="text" class="form-control" name="sNid" id="sNid">
              </div>
              <div class="form-group col-lg-3 col-md-6">
                <label>Spouse Mobile</label>
                <input type="text" class="form-control" name="sPhone" id="sPhone">
              </div>
            </div>
          </div>

          <div class="employee-modal-section">
            <div class="employee-modal-section__head">
              <div>
                <h5 class="employee-modal-section__title">Documents</h5>
                <div class="employee-modal-section__meta">Replace or upload document files for this employee profile when needed.</div>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-lg-4 col-md-6">
                <label>NOC</label>
                <input type="file" class="form-control-file" name="noc" id="noc">
              </div>
              <div class="form-group col-lg-4 col-md-6">
                <label>Chairman/Commissioner Certificate</label>
                <input type="file" class="form-control-file" name="cert">
              </div>
              <div class="form-group col-lg-4 col-md-6">
                <label>Documents</label>
                <input type="file" class="form-control-file" name="docs">
                <div class="employee-form-note">Upload a fresh file only when you intend to replace the existing one.</div>
              </div>
            </div>
          </div>

          <input type="hidden" id="edit_emp_id" name="emp_id" required>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-payroll"><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $this->load->view('footer/footer'); ?>

<script type="text/javascript">
  $(document).ready(function(){
    $('#employeeCreateModal').on('hidden.bs.modal', function(){
      this.querySelector('form').reset();
    });

    $(document).on('click', '.emp_edit', function(){
      var id = $(this).data('id');
      $('#edit_emp_id').val(id);

      $.ajax({
        method: 'POST',
        url: '<?php echo base_url() ?>Employee/get_emp_data',
        dataType: 'json',
        data: {'id': id},
        success: function(data){
          $('#empCode').val(data["empCode"]);
          $('#empName').val(data["empName"]);
          $('#preAddress').val(data["empaddress"]);
          $('#phone').val(data["phone"]);
          $('#email').val(data["email"]);
          $('#jDate').val(data["joiningDate"]);
          $('#salary').val(data["salary"]);
          $('#nid').val(data["nid"]);
          $('#status').val(data["status"]);
          $('#empdept').val(data["dpt_id"]);
          $('#designation').val(data["designation"]);
          $('#experience').val(data["experience"]);
          $('#gender').val(data["gender"]);
          $('#compid').val(data["compid"]);
          $('#company').val(data["company"]);
          $('#childNo').val(data["childNo"]);
          $('#bid').val(data["bid"]);
          $('#pAddress').val(data["pAddress"]);
          $('#blood').val(data["blood"]);
          $('#aStatus').val(data["aStatus"]);
          $('#fName').val(data["fName"]);
          $('#fNid').val(data["fNid"]);
          $('#fPhone').val(data["fPhone"]);
          $('#mName').val(data["mName"]);
          $('#mNid').val(data["mNid"]);
          $('#mPhone').val(data["mPhone"]);
          $('#mStatus').val(data["mStatus"]);
          $('#sName').val(data["sName"]);
          $('#sNid').val(data["sNid"]);
          $('#sPhone').val(data["sPhone"]);
          $('#empType').val(data["empType"]);
        },
        error: function(){
          alert('error');
        }
      });
    });
  });
</script>
