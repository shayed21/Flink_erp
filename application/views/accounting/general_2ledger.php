<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>General Ledger</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">General Ledger</li>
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
                <h3 class="card-title">General Ledger</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>general2Ledger" method="get">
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
                            <select class="form-control select2" name="dvuType" id="dvuType" required="" style="width: 100%;">
                              <option value="All">All Voucher</option>
                              <?php foreach($caccount as $value){ ?>
                              <option value="<?php echo $value->caid; ?>"><?php echo $value->cadetails; ?></option>
                              <?php } ?>
                            </select>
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
                              <option value="1">January</option>
                              <option value="2">February</option>
                              <option value="3">March</option>
                              <option value="4">April</option>
                              <option value="5">May</option>
                              <option value="6">June</option>
                              <option value="7">July</option>
                              <option value="8">August</option>
                              <option value="9">September</option>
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
                            <select class="form-control select2" name="mvuType" id="mvuType" required="" style="width: 100%;">
                              <option value="All">All Voucher</option>
                              <?php foreach($caccount as $value){ ?>
                              <option value="<?php echo $value->caid; ?>"><?php echo $value->cadetails; ?></option>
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
                            <label>Select Voucher *</label>
                            <select class="form-control select2" name="yvuType" id="yvuType" required="" style="width: 100%;">
                              <option value="All">All Voucher</option>
                              <?php foreach($caccount as $value){ ?>
                              <option value="<?php echo $value->caid; ?>"><?php echo $value->cadetails; ?></option>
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
                
                <?php if(isset($_GET['search'])){ ?>
                <div id="print">
                <div class="col-sm-12 col-md-12 col-12" >
                  <div class="col-sm-12 col-md-12 col-12" >
                    
                    <?php if($report == 'dailyReports'){ ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>General Ledger Reports in : <?php echo $sdate.' - '.$edate; ?></h3>
                    </div>
                    <?php } else if ($report == 'monthlyReports'){ ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>General Ledger Reports in : <?php echo $name.' '.$year; ?></h3>
                    </div>
                    <?php } else if ($report == 'yearlyReports'){ ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>General Ledger Reports in : <?php echo $year; ?></h3>
                    </div>
                    <?php } ?><br>
                  </div>
                  <div class="col-sm-12 col-md-12 col-12" >
                    <?php foreach($voucher as $value){ 
                        
                    if(isset($_GET['search']))
                      {
                      $report = $_GET['reports'];
                              //var_dump($data['report']); exit();
                      if($report == 'dailyReports')
                        {
                        $particular = $this->db->select("voucher_particular.dAmount,voucher_particular.cAmount,voucher_particular.regdate,vaucher.vuDate,vaucher.vuCode,vaucher.vuType,vaucher.notes")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('DATE(vaucher.vuDate) >=',$sdate)
                                            ->where('DATE(vaucher.vuDate) <=',$edate)
                                            ->where('voucher_particular.catype','L')
                                            ->where('voucher_particular.caid',$value->caid)
                                            ->get()
                                            ->result();
                        }
                      else if($report == 'monthlyReports')
                        {
                        $particular = $this->db->select("voucher_particular.dAmount,voucher_particular.cAmount,voucher_particular.regdate,vaucher.vuDate,vaucher.vuCode,vaucher.vuType,vaucher.notes")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('MONTH(vaucher.vuDate)',$month)
                                            ->where('YEAR(vaucher.vuDate)',$year)
                                            ->where('voucher_particular.catype','L')
                                            ->where('voucher_particular.caid',$value->caid)
                                            ->get()
                                            ->result();

                        }
                     else if($report == 'yearlyReports')
                        {
                        $particular = $this->db->select("voucher_particular.dAmount,voucher_particular.cAmount,voucher_particular.regdate,vaucher.vuDate,vaucher.vuCode,vaucher.vuType,vaucher.notes")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('YEAR(vaucher.vuDate)',$year)
                                            ->where('voucher_particular.catype','L')
                                            ->where('voucher_particular.caid',$value->caid)
                                            ->get()
                                            ->result();
                        }
                      }
                    else
                      {
                      }
                    ?>
                    <table class="table table-striped table-bordered" style="margin-bottom: 50px;" >
                      <thead>
                        <tr>
                          <th colspan="6" style="text-align: center;"><h3><b><?php echo $value->cadetails; ?></b></h3></th>
                        </tr>
                        <tr>
                          <th style="width: 13%;"><h5><b>Date</b></h5></th>
                          <th><h5><b>Details</b></h5></th>
                          <th><h5><b>Narration</b></h5></th>
                          <th style="width: 8%;" ><h5><b>Debit</b></h5></th>
                          <th style="width: 8%;" ><h5><b>Credit</b></h5></th>
                          <th style="width: 8%;" ><h5><b>Balance</b></h5></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr class="gradeX">
                          <td><h5><b><?php echo date('d-m-Y',strtotime($value->regdate)); ?></b></h5></td>
                          <td><h5><b>Opening Balance</b></h5></td>
                          <td></td>
                          <td><h5><b><?php if($value->chType == 1){ echo number_format($value->chBalance, 2); } ?></b></h5></td>
                          <td><h5><b><?php if($value->chType == 2){ echo number_format($value->chBalance, 2); } ?></b></h5></td>
                          <td><h5><b><?php if($value->chType == 2){ echo number_format($value->chBalance, 2); }else { echo '-'.number_format($value->chBalance, 2); } ?></b></h5></td>
                        </tr> 
                        
                        <?php
                        $da = 0;
                        $ca = 0;
                        $ba = 0;
                        foreach($particular as $vvalue){
                            
                        $ledger = $this->db->select("SUM(dAmount) as dta,SUM(cAmount) as cta")
                                            ->from('voucher_particular')
                                            ->where('regdate <',$vvalue->regdate)
                                            ->where('voucher_particular.catype','L')
                                            ->where('voucher_particular.caid',$value->caid)
                                            ->get()
                                            ->row();
                        if($ledger)
                          {
                          $lca = $ledger->cta;
                          $lda = $ledger->dta;
                          }
                        else
                          {
                          $lca = 0;
                          $lda = 0;
                          }
                        if($value->chType == 1)
                          {
                          $tlba = ($lca-($value->chBalance+$lda));
                          }
                        else
                          {
                          $tlba = (($value->chBalance+$lca)-$lda);
                          }
                        ?>
                        <tr class="gradeX">
                          <td><h5><b><?php echo date('d-m-Y',strtotime($vvalue->vuDate)); ?></b></h5></td>
                          <td>
                            <h5><b>
                            <?php if($vvalue->vuType == 1){ ?>
                            <?php echo 'Sales'; ?>
                            <?php }else if($vvalue->vuType == 2){ ?>
                            <?php echo "Purchase"; ?>
                            <?php }else if($vvalue->vuType == 3){ ?>
                            <?php echo "Sales Return"; ?>
                            <?php }else if($vvalue->vuType == 4){ ?>
                            <?php echo "Purchase Return"; ?>
                            <?php }else if($vvalue->vuType == 5){ ?>
                            <?php echo "Sales Payment"; ?>
                            <?php }else if($vvalue->vuType == 6){ ?>
                            <?php echo "Purchase Payment"; ?>
                            <?php }else if($vvalue->vuType == 7){ ?>
                            <?php echo "Receive Voucher"; ?>
                            <?php }else if($vvalue->vuType == 8){ ?>
                            <?php echo "Payment Voucher"; ?>
                            <?php }else if($vvalue->vuType == 9){ ?>
                            <?php echo "Contra Voucher"; ?>
                            <?php }else if($vvalue->vuType == 10){ ?>
                            <?php echo "Journal Voucher"; ?>
                            <?php } ?>
                            </b></h5>
                          </td>
                          <td><h5><b><?php echo $vvalue->notes; ?></b></h5></td>
                          <td><h5><b><?php echo number_format($vvalue->dAmount, 2); $da += $vvalue->dAmount; ?></b></h5></td>
                          <td><h5><b><?php echo number_format($vvalue->cAmount, 2); $ca += $vvalue->cAmount; ?></b></h5></td>
                          <td><h5><b><?php echo number_format((($tlba+$vvalue->cAmount)-$vvalue->dAmount), 2); $ba += (($tlba+$vvalue->cAmount)-$vvalue->dAmount); ?></b></h5></td>
                        </tr>  
                        <?php } ?>
                      </tbody>
                      <tfoot>
                        <tr style="font-size:20px;">
                          <th colspan="3" style="text-align: right;"><h5><b>Total Amount</b></h5></th>
                          <th><h5><b><?php if($value->chType == 1){ echo number_format(($da+$value->chBalance), 2); } else {echo number_format($da, 2); } ?></b></h5></th>
                          <th><h5><b><?php if($value->chType == 2){ echo number_format(($ca+$value->chBalance), 2); } else {echo number_format($ca, 2); } ?></b></h5></th>
                          <td><h5><b><?php if($value->chType == 1){ echo number_format(($ca-($da+$value->chBalance)), 2); } else {echo number_format(($ca+$value->chBalance)-$da, 2); } ?></b></td>
                        </tr>
                      </tfoot>
                    </table>
                    <?php } ?>
                  </div>
                </div>
                </div>
                  
                <div class="form-group col-md-12 col-sm-12 col-12" style="text-align: center; margin-top: 20px">
                  <a href="javascript:void(0)" onclick="printDiv('print')" class="btn btn-primary"><i class="fa fa-print"></i> Print</a>
                </div>
                <?php } ?>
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
        $('#gexample').DataTable({
          "order": [[ 1, "asc" ]] 
          });
        });
    </script>

    <script type="text/javascript">
      $(document).ready(function() {
        $('#daily').click(function(){
          $('#dreports').removeAttr('class','d-none');
          $('#mreports').attr('class','d-none');
          $('#yreports').attr('class','d-none');

          $('#sdate').attr('required','required');
          $('#edate').attr('required','required');
          $('#dvuType').attr('required','required');
          
          $('#month').removeAttr('required','required');
          $('#year').removeAttr('required','required');
          $('#mvuType').removeAttr('required','required');
          
          $('#ryear').removeAttr('required','required');
          $('#yvuType').removeAttr('required','required');
          });

        $('#monthly').click(function(){
          $('#mreports').removeAttr('class','d-none');
          $('#dreports').attr('class','d-none');
          $('#yreports').attr('class','d-none');

          $('#sdate').removeAttr('required','required');
          $('#edate').removeAttr('required','required');
          $('#dvuType').removeAttr('required','required');
          
          $('#month').attr('required','required');
          $('#year').attr('required','required');
          $('#mvuType').attr('required','required');
          
          $('#ryear').removeAttr('required','required');
          $('#yvuType').removeAttr('required','required');
          });

        $('#yearly').click(function(){
          $('#yreports').removeAttr('class','d-none');
          $('#dreports').attr('class','d-none');
          $('#mreports').attr('class','d-none');

          $('#sdate').removeAttr('required','required');
          $('#edate').removeAttr('required','required');
          $('#dvuType').removeAttr('required','required');
          
          $('#month').removeAttr('required','required');
          $('#year').removeAttr('required','required');
          $('#mvuType').removeAttr('required','required');
          
          $('#ryear').attr('required','required');
          $('#yvuType').attr('required','required');
          });
        });
    </script>