<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Sales Type Reports</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Sales Type Reports</li>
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
                <h3 class="card-title">Sales Type Reports</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>childSReport" method="get">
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
                              <option value="">Select One</option>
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
                    <?php if(isset($_GET['search'])) { ?>
                    <?php if ($report == 'dailyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Sales Type Reports in : <?php echo date('d-m-Y', strtotime($sdate)).' - '.date('d-m-Y', strtotime($edate)); ?></b></h3>
                    </div>
                    <?php } else if ($report == 'monthlyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Sales Type Reports in : <?php echo $name.' '.$year; ?></b></h3>
                    </div>
                    <?php } else if ($report == 'yearlyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Sales Type Reports in : <?php echo $year; ?></b></h3>
                    </div>
                    <?php } ?>
                    <?php } ?>
                    <div class="col-sm-12 col-md-12 col-12">
                      <table id="example" class="table table-striped table-bordered" >
                        <thead>
                          <tr>
                            <th style="width: 5%;">#SN.</th>
                            <th>Invoice</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th style="width: 12%;" >CRO</th>
                          </tr>
                        </thead>
                        <?php
                        for($i = 0; $i <= 6; $i++)
                          {
                          if(isset($_GET['search']))
                            {
                            $report = $_GET['reports'];
                            $data['report'] = $report;
                              //var_dump($data['report']); exit();
                            if($report == 'dailyReports')
                              {
                              $tsale = $this->db->select('
                                                      sales.*,
                                                      users.name,
                                                      users.compname')
                                              ->from('sales')
                                              ->join('users','users.uid = sales.regby','left')
                                              ->where('sMethod',$i)
                                              ->where('saDate >=', $sdate)
                                              ->where('saDate <=', $edate)
                                              ->where('sales.sstatus',1)
                                              ->get()
                                              ->result();
                              }
                            else if($report == 'monthlyReports')
                              {
                              $tsale = $this->db->select('
                                                      sales.*,
                                                      users.name,
                                                      users.compname')
                                              ->from('sales')
                                              ->join('users','users.uid = sales.regby','left')
                                              ->where('sMethod',$i)
                                              ->where('MONTH(saDate)',$month)
                                              ->where('YEAR(saDate)',$year)
                                              ->where('sales.sstatus',1)
                                              ->get()
                                              ->result();
                              }
                            elseif($report == 'yearlyReports')
                              {
                              $tsale = $this->db->select('
                                                      sales.*,
                                                      users.name,
                                                      users.compname')
                                              ->from('sales')
                                              ->join('users','users.uid = sales.regby','left')
                                              ->where('sMethod',$i)
                                              ->where('YEAR(saDate)',$year)
                                              ->where('sales.sstatus',1)
                                              ->get()
                                              ->result();
                              }
                            }
                          else
                            {
                            $tsale = $this->db->select('
                                                      sales.*,
                                                      users.name,
                                                      users.compname')
                                              ->from('sales')
                                              ->join('users','users.uid = sales.regby','left')
                                              ->where('sMethod',$i)
                                              ->where('sales.sstatus',1)
                                              ->get()
                                              ->result();
                            }
                          
                        ?>
                        <tbody>
                          <?php if($tsale){ ?>
                          <tr>
                            <th style="text-align: center;" colspan="6" >
                              <?php if($i == 1){ ?>
                              Online / Website Sale
                              <?php } else if($i == 2){ ?>
                              Call Sale
                              <?php } else if($i == 3){ ?>
                              Direct Sale
                              <?php } else if($i == 4){ ?>
                              Vpp Challan
                              <?php } else if($i == 5){ ?>
                              Condition Challan
                              <?php } else { ?>
                              Credit/Due Challan
                              <?php } ?>
                            </th>
                          </tr>
                          <?php } ?>
                          <?php
                          $s = 0;
                          $ts = 0;
                          foreach ($tsale as $value){
                          $s++;
                          
                            if($value->custType == 'G')
                              {
                              $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$value->custid)->get()->row();
                              if($subaccount)
                                {
                                $pname = $subaccount->caType;
                                }
                              else
                                {
                                $pname = 'N/A';
                                }
                              }
                            else if($value->custType == 'L')
                              {
                              $chaccount = $this->db->select("cadetails")->FROM('child_atype')->where('caid',$value->custid)->get()->row();
                              if($chaccount)
                                {
                                $pname = $chaccount->cadetails;
                                }
                              else
                                {
                                $pname = 'N/A';
                                }
                              }
                            else
                              {
                              $pname = 'N/A';
                              }
                          ?>
                          <tr>
                            <td><?php echo $s; ?></td>
                            <td><?php echo $value->invoice; ?></td>
                            <td><?php echo date('j F Y', strtotime($value->saDate)); ?></td>
                            <td><?php echo $pname; ?></td>
                            <td><?php echo number_format($value->tAmount, 2); $ts += $value->tAmount; ?></td>
                            <td><?php echo $value->name; ?></td>
                          </tr> 
                          <?php } ?>
                        </tbody>
                        <?php } ?>
                      </table>
                    </div>
                    <div class="row no-print" >
                      <div class="col-12" style="text-align: center;">
                        <a href="javascript:void(0)" class="btn btn-primary" onclick="printDiv2('print')" ><i class="fas fa-print"></i> Print</a>
                      </div>
                    </div>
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