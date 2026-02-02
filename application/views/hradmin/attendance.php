<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Employee Attendance</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Employee Attendance</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <?php
    $exception=$this->session->userdata('exception');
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
                <h3 class="card-title">Employee Attendance List</h3>
              </div>
              <div class="card-body table-responsive">
                <table id="example" class="table table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Date</th>
                      <th>Employee</th>
                      <th>Designation</th>
                      <th>In</th>
                      <th>Out</th>
                      <th style="width: 15%;">Status</th>
                      <!--<th>Out</th>-->
                      <!--<th>Status Out</th>-->
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                        foreach ($departments as $department){ ?>
                        <tr style="text-align:center;background-color:#d7d7d7;">
                            <td colspan="7"><strong><?php echo $department['dptName']; ?></strong></td>
                        </tr>
                        <?php 
                        $i = 1;
                        // echo "<pre>";print_r($attendance);
                        foreach ($attendance as $value){
                            if ($value->dpt_id == $department['dptid']){
                            $i++;
                            
                            $all_time_arr = explode(",",$value->time);
                            // echo "<pre>";print_r($all_time_arr);
                            $times = $all_time_arr;
                            $max_time = max($times);
                            $min_time = min($times);
                            // echo "The maximum time is $max_time and the minimum time is $min_time. <br>";
                        ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo date('d-m-Y',strtotime($value->access_date)); ?></td>
                      <td><?php echo $value->empName; ?></td>
                      <td><?php echo $this->db->where('dsId',$value->designation)->get('designation')->row()->dsName; ?></td>
                      <td><?php echo $min_time; ?></td>
                      <td><?php echo $max_time; ?></td>
                      <td><?= $max_time != ' ' ? 'Present':'Absent' ?></td>
                    </tr>
                   <?php } }?>
                <?php }?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

    <div class="modal fade bs-example-modal-add_customer" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content" >
          <div class="modal-header">
            <h4 class="modal-title">Employee Attendance</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Hradmin/save_emp_attendance');?>" method="post">
            <div class="col-md-12 col-sm-12 col-12">
              <div class="form-group">
                <label>Select Employee</label>
                <select name="employee" class="form-control" required >
                  <option value="">Select</option>
                  <?php foreach($employee as $value){ ?>
                  <option value="<?php echo $value['employeeID']; ?>"><?php echo $value['employeeName'].' ( '.$value['emp_id'].' )'; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group">
                <label>IN Time</label>
                <!--<input type="time" id="time-input" name="time">-->
                <input type="time" class="form-control timepicker" name="atime_in" placeholder="00:00:00" required >
              </div>
              <div class="form-group">
                <label>Office Address</label>
                <input type="text" class="form-control" name="oAddress" placeholder="Office Address" required >
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>

<?php $this->load->view('footer/footer'); ?>