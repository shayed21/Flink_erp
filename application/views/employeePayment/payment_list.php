<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6 payroll-header">
            <h1>Staff / Employee Payments</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right payroll-breadcrumb">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Staff / Employee Payments</li>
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
            <div class="card payroll-card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title">Staff / Employee Payment Lists</h3>
                <?php if($_SESSION['new_payment'] == 1){ ?>
                <a href="<?php echo site_url('nempPayment') ?>" class="btn btn-payroll float-right"><i class="fa fa-plus"></i> New Payment</a>
                <?php } ?>
              </div>

              <div class="card-body">
                <div class="table-responsive payroll-responsive">
                <table id="example" class="table table-striped table-hover payroll-table">
                  <thead>
                    <tr>
                      <th>SN</th>
                      <th>EMPLOYEE</th>
                      <th>MONTH</th>
                      <th>YEAR</th>
                      <th>Salary</th>
                      <th>PAYMENT</th>
                      <th>ACCOUNT TYPE</th>
                      <th>NOTE</th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($employees as $key => $value) {
                    $i++;
                    ?>
                    <tr class="gradeX">
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value['empName']; ?></td>
                      <td>
                        <?php
                        $month = $value['month'];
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
                        ?>
                        <?php echo $name; ?>
                      </td>
                      <td><?php echo $value['year']; ?></td>
                      <td><?php echo number_format($value['salary'], 2); ?></td>
                      <td><?php echo number_format($value['tPayment'], 2); ?></td>
                      <td><?php echo $value['accountType']; ?></td>
                      <td><?php echo $value['note']; ?></td>
                      <td>
                        <a class="btn btn-success btn-xs" href="<?php echo site_url().'emppDetails/'.$value['empPid'] ?>" ><i class="fa fa-eye"></i></a>
                        <a class="btn btn-danger btn-xs" href="<?php echo site_url('Employee_payment/delete_employee_payment').'/'.$value['empPid']; ?>" onclick="return confirm('Are you sure you want to Delete this Payment ?');" ><i class="fa fa-trash"></i></a>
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
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>