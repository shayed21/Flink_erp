<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Employee Payment Report</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Employee Payment Report</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Employee Payment Report</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>emppReport" method="get">
                    <div class="col-md-12 col-sm-12 col-12">
                      <div class="form-group">
                        <b>
                          <input type="radio" name="reports" value="monthlyReports" id="monthly" required >&nbsp;&nbsp;Monthly Ledger&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="radio" name="reports" value="yearlyReports" id="yearly" required >&nbsp;&nbsp;Yearly Ledger
                        </b>
                      </div>

                      <div class="d-none" id="mreports">
                        <div class="row">
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Month *</label>
                            <select class="form-control" name="month" id="month" required="" >
                              <option value="">Select Month</option>
                              <option value="01">January</option>
                              <option value="02">February</option>
                              <option value="03">March</option>
                              <option value="04">April</option>
                              <option value="05">May</option>
                              <option value="06">June</option>
                              <option value="07">July</option>
                              <option value="08">August</option>
                              <option value="09">September</option>
                              <option value="10">October</option>
                              <option value="11">November</option>
                              <option value="12">December</option>
                            </select>
                          </div>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Year *</label>
                            <select class="form-control" name="year" id="year" required="" >
                              <?php $d = date("Y"); ?>
                              <option value="">Select One</option>
                              <?php for ($x = 2020; $x <= $d; $x++) { ?>
                              <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Employee *</label>
                            <select class="form-control select2" name="memployee" id="memployee" required="" >
                              <option value="All">All Employee</option>
                              <?php foreach ($employees as $value) { ?>
                              <option value="<?php echo $value['empid']; ?>" ><?php echo $value['empName']; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="form-group col-md-2 col-sm-2 col-12">
                            <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                          </div>
                        </div>
                      </div>

                      <div class="d-none" id="yreports">
                        <div class="row">
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Year *</label>
                            <select class="form-control" name="ryear" id="ryear" required="" >
                              <?php $d = date("Y"); ?>
                              <option value="">Select One</option>
                              <?php for ($x = 2020; $x <= $d; $x++) { ?>
                              <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Employee *</label>
                            <select class="form-control select2" name="yemployee" id="yemployee" required="" >
                              <option value="All">All Employee</option>
                              <?php foreach ($employees as $value) { ?>
                              <option value="<?php echo $value['empid']; ?>" ><?php echo $value['empName']; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="form-group col-md-2 col-sm-2 col-12">
                            <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                          </div>
                        </div>
                      </div>

                    </div>
                  </form>
                </div><hr>

                <div class="box-body">
                  <div id="print">
                    <div class="row" id="header" style="display: none" >
                      <div class="col-sm-2 col-md-2 col-2" style="margin-top: 30px;">
                        <img src="<?php echo base_url($company->com_logo); ?>"  style="width: 100%;">
                      </div>
                      <div class="col-sm-10 col-md-10 col-10">
                        <div class="col-sm-12 col-md-12 col-12">
                          <h3><b><?php echo $company->com_name; ?></b></h3>
                        </div>
                        <div class="col-sm-12 col-md-12 col-12">
                          <b>Address&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo $company->com_address; ?></b>
                        </div>
                        <div class="col-sm-12 col-md-12 col-12">
                          <b>Email&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo $company->com_email; ?></b>
                        </div>
                        <div class="col-sm-12 col-md-12 col-12">
                          <b>Mobile&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo $company->com_mobile; ?></b>
                        </div>
                      </div>
                    </div>
                  <?php if(isset($_GET['search'])) { ?>
                    <?php if ($report == 'monthlyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Employee Payment Reports in : <?php echo $name.' '.$year; ?></b></h3>
                    </div>
                    <?php } else if ($report == 'yearlyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Employee Payment Reports in : <?php echo $year; ?></b></h3>
                    </div>
                    <?php } } ?>
                  
                    <div id="table-content">
                      <table id="" class="table table-bordered table-striped">
                        <thead>
                          <tr>
                            <th>#SN.</th>
                            <th>Date</th>
                            <th>Employee</th>
                            <th>Salary</th>
                            <!--<th>Festival</th>-->
                            <!--<th>Performance</th>-->
                            <!--<th>Leave</th>-->
                            <!--<th>Overtime</th>-->
                            <th>Payment</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 0;
                          $tsa = 0;
                          $tfa = 0;
                          $tra = 0;
                          $tla = 0;
                          $toa = 0;
                          $tpa = 0;
                          foreach ($payment as $value){
                          $i++;
                          ?>
                          <tr class="gradeX">
                            <td><?php echo $i; ?></td>
                            <td>
                              <?php
                                $month = $value->month;
                                if($month == 01)
                                  {
                                  $name = 'January';
                                  }
                                elseif($month == 02)
                                  {
                                  $name = 'February';
                                  }
                                elseif($month == 03)
                                  {
                                  $name = 'March';
                                  }
                                elseif($month == 04)
                                  {
                                  $name = 'April';
                                  }
                                elseif($month == 05)
                                  {
                                  $name = 'May';
                                  }
                                elseif($month == 06)
                                  {
                                  $name = 'June';
                                  }
                                elseif($month == 07)
                                  {
                                  $name = 'July';
                                  }
                                elseif($month == 8)
                                  {
                                  $name = 'August';
                                  }
                                elseif($month == 9)
                                  {
                                  $name = 'September';
                                  }
                                elseif($month == 10)
                                  {
                                  $name = 'October';
                                  }
                                elseif($month == 11)
                                  {
                                  $name = 'November';
                                  }
                                else
                                  {
                                  $name = 'December';
                                  }
                                ?>
                                <?php echo $name.' '.$value->year; ?>
                            </td>
                            <td><?php echo $value->empName.' ( '.$value->empCode.' )'; ?></td>
                            <td><?php echo number_format($value->salary, 2); $tsa += $value->salary; ?></td> 
                            <!--<td><?php echo number_format($value->fBonus, 2); $tfa += $value->fBonus; ?></td> -->
                            <!--<td><?php echo number_format($value->pBonus, 2); $tra += $value->pBonus; ?></td>-->
                            <!--<td><?php echo number_format($value->lPayment, 2); $tla += $value->lPayment; ?></td> /-->
                            <!--<td><?php echo number_format($value->oPayment, 2); $toa += $value->oPayment; ?></td>-->
                            <td><?php echo number_format($value->tPayment, 2); $tpa += $value->tPayment; ?></td>
                          </tr>
                          <?php } ?>
                        </tbody>
                        <tfoot>
                          <tr>
                            <th colspan="3" style="text-align: right;">Total Amount</th>
                            <th><?php echo number_format($tsa, 2); ?></th>
                            <!--<th><?php echo number_format($tfa, 2); ?></th>-->
                            <!--<th><?php echo number_format($tra, 2); ?></th>-->
                            <!--<th><?php echo number_format($tla, 2); ?></th>-->
                            <!--<th><?php echo number_format($toa, 2); ?></th>-->
                            <th><?php echo number_format($tpa, 2); ?></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>

                    <div class="col-sm-12 col-md-12 col-12">
                      <div class="col-sm-12 col-md-12 col-12" style="margin-top: 30px; text-align: center;">
                        <div class="row">
                          <div class="col-md-3 col-sm-3 col-3">
                            <p style="text-decoration:underline;">Director</p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                         
                            <p style="text-decoration:underline;">Group Director</p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                         
                            <p style="text-decoration:underline;">General Manager (B D)</p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                        
                            <p style="text-decoration:underline;"><?= $_SESSION['name'];?></p>
                          </div>
                          <br><br><br><br>
                
                          <div class="col-md-12 col-sm-12 col-12" style="text-align:center;">                          
                            <p style="text-decoration:underline;">Hon'ble MD Sir</p>
                          </div>
                        </div>
                      </div>
                    </div>
                    
                  </div><br>
                  <div class="form-group col-md-12 col-sm-12 col-12" style="text-align: center; margin-top: 20px">
                    <a href="javascript:void(0)" onclick="printDiv('print')" class="btn btn-primary"><i class="fa fa-print"></i> Print</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>

    <script type="text/javascript">
      $(document).ready(function(){
        $('#monthly').click(function(){
          $('#mreports').removeAttr('class','d-none');
          $('#yreports').attr('class','d-none');

          $('#month').attr('required','required');
          $('#year').attr('required','required');
          $('#memployee').attr('required','required');
          
          $('#ryear').removeAttr('required','required');
          $('#yemployee').removeAttr('required','required');
          });

        $('#yearly').click(function(){
          $('#yreports').removeAttr('class','d-none');
          $('#mreports').attr('class','d-none');
          
          $('#month').removeAttr('required','required');
          $('#year').removeAttr('required','required');
          $('#memployee').removeAttr('required','required');
          
          $('#ryear').attr('required','required');
          $('#yemployee').attr('required','required');
          });
        });
    </script> 