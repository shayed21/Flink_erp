<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Employees Reports</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Employees Reports</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Employees Reports</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>empReport" method="get">
                    <div class="col-md-12 col-sm-12 col-12">
                      <div class="form-group col-md-12 col-sm-12 col-12">
                        <b>
                          <input type="radio" name="reports" value="dailyReports" id="daily" required >&nbsp;&nbsp;Daily Reports&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="radio" name="reports" value="monthlyReports" id="monthly" required >&nbsp;&nbsp;Monthly Reports&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="radio" name="reports" value="yearlyReports" id="yearly" required >&nbsp;&nbsp;Yearly Reports
                        </b>
                      </div>

                      <div class="d-none" id="dreports">
                        <div class="row">
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Start Date *</label>
                            <input type="text" class="form-control datepicker" name="sdate" value="<?php echo date('m/d/Y') ?>" id="sdate" required="" >
                          </div>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>End Date *</label>
                            <input type="text" class="form-control datepicker" name="edate" value="<?php echo date('m/d/Y') ?>" id="edate" required="" >
                          </div>
                          <div class="form-group col-md-2 col-sm-2 col-12">
                            <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                          </div>
                        </div>
                      </div>

                      <div class="d-none" id="mreports">
                        <div class="row">
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Month *</label>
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
                          <div class="form-group col-md-2 col-sm-2 col-xs-12">
                            <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" aria-hidden="true"></i>&nbsp;Search</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>

                <div class="col-sm-12 col-md-12 col-12">
                  <div id="print">
                    <div class="col-sm-12 col-md-12 col-12">
                    <?php if(isset($_GET['search'])) { ?>
                      <?php if ($report == 'dailyReports') { ?>
                        <div class="box-header" style="text-align: center;">
                          <h3 class="box-title"><b>Employee Reports in : <?php echo $sdate.' - '.$edate; ?></b></h3>
                        </div>
                      <?php } else if ($report == 'monthlyReports') { ?>
                        <div class="box-header" style="text-align: center;">
                          <h3 class="box-title"><b>Employee Reports in : <?php echo $name.' '.$year; ?></b></h3>
                        </div>
                      <?php } else if ($report == 'yearlyReports') { ?>
                        <div class="box-header" style="text-align: center;">
                          <h3 class="box-title"><b>Employee Reports in : <?php echo $year; ?></b></h3>
                        </div>
                      <?php } ?>
                    <?php } ?>
                    </div>
                    <div class="col-sm-12 col-md-12 col-12 table-responsive">
                      <table id="example" class="table table-striped table-bordered" >
                        <thead>
                          <tr>
                            <th style="width: 5%;">#SN.</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Mobile</th>
                            <th>Sales</th>
                            <th>Purchase</th>
                            <!--<th>Payment</th>-->
                            <th>S-Return</th>
                            <th style="width: 10%;">P-Return</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 0;
                          $tsa = 0;
                          $tpa = 0;
                          $pat = 0;
                          $tra = 0;
                          $tda = 0;
                          foreach ($employee as $value){
                              if($value['empid'] > 0){
                          $i++;
                          $des = $this->db->select('employees.designation,
                                                    employees.empid,
                                                    designation.dsName')
                                          ->from('employees')
                                          ->where('employees.empid', $value['empid'])
                                          ->join('designation','designation.dsId = employees.designation', 'left')
                                          ->get()
                                          ->row();

                          $id = $value['uid'];

                          if(isset($_GET['search']))
                            {
                            $report = $_GET['reports'];
                            $data['report'] = $report;
                              //var_dump($data['report']); exit();
                            if($report == 'dailyReports')
                              {
                              $tsale = $this->db->select("SUM(tAmount) as total")
                                                ->FROM('sales')
                                                ->where('regby',$id)
                                                ->where('saDate >=', $sdate)
                                                ->where('saDate <=', $edate)
                                                ->get()
                                                ->row();
                              
                              $tpurchase = $this->db->select("SUM(tAmount) as total")
                                                ->FROM('purchase')
                                                ->where('regby',$id)
                                                ->where('puDate >=', $sdate)
                                                ->where('puDate <=', $edate)
                                                ->get()
                                                ->row();

                              $tvpaid = $this->db->select("SUM(tdAmount) as total")
                                                  ->FROM('vaucher')
                                                  ->where('regby',$id)
                                                  ->where('vuDate >=', $sdate)
                                                  ->where('vuDate <=', $edate)
                                                  ->get()
                                                  ->row();

                              $treturn = $this->db->select("SUM(tAmount) as total")
                                                  ->FROM('returns')
                                                  ->WHERE('regby',$id)
                                                  ->where('srDate >=', $sdate)
                                                  ->where('srDate <=', $edate)
                                                  ->get()
                                                  ->row();
                              
                              $tpreturn = $this->db->select("SUM(tAmount) as total")
                                                  ->FROM('preturns')
                                                  ->WHERE('regby',$id)
                                                  ->where('prDate >=', $sdate)
                                                  ->where('prDate <=', $edate)
                                                  ->get()
                                                  ->row();
                              }
                            else if($report == 'monthlyReports')
                              {
                              $tsale = $this->db->select("SUM(tAmount) as total")
                                                ->FROM('sales')
                                                ->where('regby',$id)
                                                ->where('MONTH(saDate)',$month)
                                                ->where('YEAR(saDate)',$year)
                                                ->get()
                                                ->row();
                              
                              $tpurchase = $this->db->select("SUM(tAmount) as total")
                                                ->FROM('purchase')
                                                ->where('regby',$id)
                                                ->where('MONTH(puDate)',$month)
                                                ->where('YEAR(puDate)',$year)
                                                ->get()
                                                ->row();

                              $tvpaid = $this->db->select("SUM(tdAmount) as total")
                                                  ->FROM('vaucher')
                                                  ->where('regby',$id)
                                                  ->where('MONTH(vuDate)',$month)
                                                  ->where('YEAR(vuDate)',$year)
                                                  ->get()
                                                  ->row();

                              $treturn = $this->db->select("SUM(tAmount) as total")
                                                  ->FROM('returns')
                                                  ->where('regby',$id)
                                                  ->where('MONTH(srDate)',$month)
                                                  ->where('YEAR(srDate)',$year)
                                                  ->get()
                                                  ->row();
                              
                              $tpreturn = $this->db->select("SUM(tAmount) as total")
                                                  ->FROM('preturns')
                                                  ->where('regby',$id)
                                                  ->where('MONTH(prDate)',$month)
                                                  ->where('YEAR(prDate)',$year)
                                                  ->get()
                                                  ->row();
                              }
                            else if($report == 'yearlyReports')
                              {
                              $tsale = $this->db->select("SUM(tAmount) as total")
                                                ->FROM('sales')
                                                ->where('regby',$id)
                                                ->where('YEAR(saDate)',$year)
                                                ->get()
                                                ->row();
                              
                              $tpurchase = $this->db->select("SUM(tAmount) as total")
                                                ->FROM('purchase')
                                                ->where('regby',$id)
                                                ->where('YEAR(puDate)',$year)
                                                ->get()
                                                ->row();

                              $tvpaid = $this->db->select("SUM(tdAmount) as total")
                                                  ->FROM('vaucher')
                                                  ->where('regby',$id)
                                                  ->where('YEAR(vuDate)',$year)
                                                  ->get()
                                                  ->row();

                              $treturn = $this->db->select("SUM(tAmount) as total")
                                                  ->FROM('returns')
                                                  ->where('regby',$id)
                                                  ->where('YEAR(srDate)',$year)
                                                  ->get()
                                                  ->row();
                              
                              $tpreturn = $this->db->select("SUM(tAmount) as total")
                                                  ->FROM('preturns')
                                                  ->where('regby',$id)
                                                  ->where('YEAR(prDate)',$year)
                                                  ->get()
                                                  ->row();
                              }
                            }
                          else
                            {
                            $tsale = $this->db->select("SUM(tAmount) as total")
                                                ->FROM('sales')
                                                ->where('regby',$id)
                                                ->get()
                                                ->row();
                              
                            $tpurchase = $this->db->select("SUM(tAmount) as total")
                                                ->FROM('purchase')
                                                ->where('regby',$id)
                                                ->get()
                                                ->row();

                            $tvpaid = $this->db->select("SUM(tdAmount) as total")
                                                  ->FROM('vaucher')
                                                  ->where('regby',$id)
                                                  ->get()
                                                  ->row();

                            $treturn = $this->db->select("SUM(tAmount) as total")
                                                  ->FROM('returns')
                                                  ->where('regby',$id)
                                                  ->get()
                                                  ->row();
                              
                            $tpreturn = $this->db->select("SUM(tAmount) as total")
                                                  ->FROM('preturns')
                                                  ->where('regby',$id)
                                                  ->get()
                                                  ->row();
                            }
                          ?>
                          <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $value['name']; ?></td>
                            <td><?php echo $des->dsName; ?></td>
                            <td><?php echo $value['mobile']; ?></td>
                            <td><?php echo number_format($tsale->total, 2); $tsa += $tsale->total; ?></td>
                            <td><?php echo number_format($tpurchase->total, 2); $tpa += $tpurchase->total; ?></td>
                            <!--<td><?php echo number_format($tvpaid->total, 2); $pat += $tvpaid->total; ?></td>-->
                            <td><?php echo number_format($treturn->total, 2); $tra += $treturn->total; ?></td>
                            <td><?php echo number_format($tpreturn->total, 2); $tda += $tpreturn->total; ?></td>
                          </tr>
                          <?php }} ?>
                        </tbody>
                        <tfoot>
                          <tr>
                            <td colspan="4" align="right"><b>Total Amount</b></td>
                            <td><b><?php echo number_format($tsa, 2); ?></b></td>
                            <td><b><?php echo number_format($tpa, 2); ?></b></td>
                            <!--<td><b><?php echo number_format($pat, 2); ?></b></td>-->
                            <td><b><?php echo number_format($tra, 2); ?></b></td>
                            <td><b><?php echo number_format($tda, 2); ?></b></td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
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
      $(document).ready(function() {
        $('#daily').click(function(){
          $('#dreports').removeAttr('class','d-none');
          $('#mreports').attr('class','d-none');
          $('#yreports').attr('class','d-none');

          $('#sdate').attr('required','required');
          $('#edate').attr('required','required');
          
          $('#month').removeAttr('required','required');
          $('#year').removeAttr('required','required');
          
          $('#ryear').removeAttr('required','required');
          });

        $('#monthly').click(function(){
          $('#mreports').removeAttr('class','d-none');
          $('#dreports').attr('class','d-none');
          $('#yreports').attr('class','d-none');

          $('#sdate').removeAttr('required','required');
          $('#edate').removeAttr('required','required');
          
          $('#month').attr('required','required');
          $('#year').attr('required','required');
          
          $('#ryear').removeAttr('required','required');
          });

        $('#yearly').click(function(){
          $('#yreports').removeAttr('class','d-none');
          $('#dreports').attr('class','d-none');
          $('#mreports').attr('class','d-none');

          $('#sdate').removeAttr('required','required');
          $('#edate').removeAttr('required','required');
          
          $('#month').removeAttr('required','required');
          $('#year').removeAttr('required','required');
          
          $('#ryear').attr('required','required');
          });
        });
    </script>