<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Journal Ledger</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Journal Ledger</li>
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
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Journal Ledger Reports</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>jvReports" method="get">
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
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Voucher *</label>
                            <div>
                            <select class="form-control select2" name="dvuType" style="width: 100%;">
                              <option value="All">All Voucher</option>
                              <?php foreach($ledger as $value){ ?>
                              <option value="<?php echo 'L'.$value['caid']; ?>"><?php echo $value['cadetails']; ?></option>
                              <?php } ?>
                              <?php foreach($group as $value){?>
                              <option value="<?php echo 'G'.$value['satid']; ?>"><?php echo $value['caType']; ?></option>
                              <?php } ?>
                              <?php foreach($major as $value){?>
                              <option value="<?php echo 'M'.$value['matid']; ?>"><?php echo $value['scaType']; ?></option>
                              <?php } ?>
                            </select>
                            </div>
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
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Voucher *</label>
                            <div>
                            <select class="form-control select2" name="mvuType" style="width: 100%;">
                              <!--<option value="">Select One</option>-->
                              <option value="All">All Voucher</option>
                              <?php foreach($ledger as $value){ ?>
                              <option value="<?php echo 'L'.$value['caid']; ?>"><?php echo $value['cadetails']; ?></option>
                              <?php } ?>
                              <?php foreach($group as $value){?>
                              <option value="<?php echo 'G'.$value['satid']; ?>"><?php echo $value['caType']; ?></option>
                              <?php } ?>
                              <?php foreach($major as $value){?>
                              <option value="<?php echo 'M'.$value['matid']; ?>"><?php echo $value['scaType']; ?></option>
                              <?php } ?>
                            </select>
                            </div>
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
                            <label>Select Voucher *</label>
                            <div>
                            <select class="form-control select2" name="yvuType" style="width: 100%;">
                              <!--<option value="">Select One</option>-->
                              <option value="All">All Voucher</option>
                              <?php foreach($ledger as $value){ ?>
                              <option value="<?php echo 'L'.$value['caid']; ?>"><?php echo $value['cadetails']; ?></option>
                              <?php } ?>
                              <?php foreach($group as $value){?>
                              <option value="<?php echo 'G'.$value['satid']; ?>"><?php echo $value['caType']; ?></option>
                              <?php } ?>
                              <?php foreach($major as $value){?>
                              <option value="<?php echo 'M'.$value['matid']; ?>"><?php echo $value['scaType']; ?></option>
                              <?php } ?>
                            </select>
                            </div>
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
                                        <?php 
                    $stype = substr($vuType,0,1);
                    $catid = substr($vuType,1);
    
                    if($stype == 'L')
                      {
                      $gaccount = $this->db->select("cadetails")
                                    ->FROM('child_atype')
                                    ->WHERE('caid',$catid)
                                    ->get()
                                    ->row();
                      if($gaccount)
                        {
                        $gactype = $gaccount->cadetails;
                        }
                      else
                        {
                        $gactype = ' ';
                        }
                      }
                    else if($stype == 'G')
                      {
                      $gaccount = $this->db->select("caType")
                                    ->FROM('sub_atype')
                                    ->WHERE('satid',$catid)
                                    ->get()
                                    ->row();
                      if($gaccount)
                        {
                        $gactype = $gaccount->caType;
                        }
                      else
                        {
                        $gactype = ' ';
                        }
                      }
                    else if($stype == 'M')
                      {
                      $gaccount = $this->db->select("scaType")
                                    ->FROM('major_atype')
                                    ->WHERE('matid',$catid)
                                    ->get()
                                    ->row();
                      if($gaccount)
                        {
                        $gactype = $gaccount->scaType;
                        }
                      else
                        {
                        $gactype = ' ';
                        }
                      }
                    else
                      {
                      $gactype = ' ';
                      }
                     ?>
                    <?php if ($report == 'dailyReports') { ?>
                      <div class="box-header" style="text-align: center;">
                        <h3 class="box-title"><b>Journal Ledger Reports in : <?php echo date('d-m-Y', strtotime($sdate)).' - '.date('d-m-Y', strtotime($edate)); ?></b></h3>
                        <h3 class="box-title" ><b><?php echo $gactype; ?></b></h3>
                      </div>
                    <?php } else if ($report == 'monthlyReports') { ?>
                      <div class="box-header" style="text-align: center;">
                        <h3 class="box-title"><b>Journal Ledger Reports in : <?php echo $name.' '.$year; ?></b></h3>
                        <h3 class="box-title" ><b><?php echo $gactype; ?></b></h3>
                      </div>
                    <?php } else if ($report == 'yearlyReports') { ?>
                      <div class="box-header" style="text-align: center;">
                        <h3 class="box-title"><b>Journal Ledger Reports in : <?php echo $year; ?></b></h3>
                        <h3 class="box-title" ><b><?php echo $gactype; ?></b></h3>
                      </div>
                    <?php } ?>
                    <?php } ?>  
                    <table id="example" class="table table-striped table-bordered" >
                      <thead>
                        <tr>
                          <!--<th style="width: 5%;">#SN.</th>-->
                          <th>Invoice</th>
                          <th>Date</th>
                          <th>Account</th>
                          <th>Debit</th>
                          <th>Credit</th>
                          <th>Notes</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i = 0;
                        $tda = 0;
                        $tca = 0;
                        // var_dump($vaucher);
                        foreach($vaucher as $value){
                        $i++;
                        
                        $pvoucher = $this->db->select("*")
                                        ->from('voucher_particular')
                                        ->where('vuid',$value->vuid)
                                        ->get()
                                        ->result();
                        ?>
                        
                        <tr class="gradeX">
                          <!--<td><?php echo $i; ?></td>-->
                          <td><?php echo $value->vuCode; ?></td>
                          <td><?php echo date('d-m-Y', strtotime($value->vuDate)); ?></td>
                          <td>
                            <?php foreach($pvoucher as $pvalue){ ?>
                            <?php
                            if($pvalue->catype == 'L')
                              {
                              $account = $this->db->select("cadetails")
                                            ->FROM('child_atype')
                                            ->WHERE('caid',$pvalue->caid)
                                            ->get()
                                            ->row();
                              $actype = $account->cadetails;
                              }
                            else if($pvalue->catype == 'G')
                              {
                              $account = $this->db->select("caType")
                                            ->FROM('sub_atype')
                                            ->WHERE('satid',$pvalue->caid)
                                            ->get()
                                            ->row();
                              $actype = $account->caType;
                              }
                            else if($pvalue->catype == 'M')
                              {
                              $account = $this->db->select("scaType")
                                            ->FROM('major_atype')
                                            ->WHERE('matid',$pvalue->caid)
                                            ->get()
                                            ->row();
                              $actype = $account->scaType;
                              }
                            else
                              {
                              $actype = 'N/A';
                              }
                            ?>
                            <?php echo $actype; ?><br>
                            <?php } ?>
                          </td>
                          <td>
                            <?php foreach($pvoucher as $pvalue){ ?>
                            <?php if($pvalue->dAmount > 0){ ?>
                            <?php echo number_format($pvalue->dAmount, 2); $tda += $pvalue->dAmount; ?><br>
                            <?php }else { ?><br>
                            <?php } } ?>
                          </td>
                          <td>
                            <?php foreach($pvoucher as $pvalue){ ?>
                            <?php if($pvalue->cAmount > 0){ ?>
                            <?php echo number_format($pvalue->cAmount, 2); $tca += $pvalue->cAmount; ?><br>
                            <?php }else { ?><br>
                            <?php } } ?>
                          </td>
                          <td><?php echo $value->notes; ?></td>
                        </tr>
                        <?php } ?> 
                      </tbody>
                      <tfoot>
                        <tr>
                          <th colspan="3" align="right"><b>Grand Total</b></th>
                          <th><?php echo number_format($tda, 2); ?></th>
                          <th><?php echo number_format($tca, 2); ?></th>
                          <th></th>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                  <div class="col-md-12 col-sm-12 col-12" style="text-align: center;">
                    <a href="javascript:void(0)" class="btn btn-primary" onclick="printDiv('print')" ><i class="fas fa-print"></i> Print</a>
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