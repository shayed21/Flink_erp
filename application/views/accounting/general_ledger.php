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
                  <form action="<?php echo base_url() ?>generalLedger" method="get">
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
                              <!--<option value="">Select One</option>-->
                              <option value="All">All Voucher</option>
                              <?php foreach($caccount as $value){ ?>
                              <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                              <?php } ?>
                              <?php foreach($ledgers as $value){?>
                              <option value="<?php echo 'G'.$value->satid; ?>"><?php echo $value->caType; ?></option>
                              <?php } ?>
                              <?php foreach($groups as $value){?>
                              <option value="<?php echo 'M'.$value->matid; ?>"><?php echo $value->scaType; ?></option>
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
                              <!--<option value="">Select One</option>-->
                              <option value="All">All Voucher</option>
                              <?php foreach($caccount as $value){ ?>
                              <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                              <?php } ?>
                              <?php foreach($ledgers as $value){?>
                              <option value="<?php echo 'G'.$value->satid; ?>"><?php echo $value->caType; ?></option>
                              <?php } ?>
                              <?php foreach($groups as $value){?>
                              <option value="<?php echo 'M'.$value->matid; ?>"><?php echo $value->scaType; ?></option>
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
                              <!--<option value="">Select One</option>-->
                              <option value="All">All Voucher</option>
                              <?php foreach($caccount as $value){ ?>
                              <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                              <?php } ?>
                              <?php foreach($ledgers as $value){?>
                              <option value="<?php echo 'G'.$value->satid; ?>"><?php echo $value->caType; ?></option>
                              <?php } ?>
                              <?php foreach($groups as $value){?>
                              <option value="<?php echo 'M'.$value->matid; ?>"><?php echo $value->scaType; ?></option>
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

                <div class="col-sm-12 col-md-12 col-12" >
                  <div class="col-sm-12 col-md-12 col-12" >
                    <?php 
                      if(isset($_GET['search']))
                        {
                        $stype = substr($vuType,0,1);
                        $catid = substr($vuType,1);
    
                        if($stype == 'L')
                          {
                          $gaccount = $this->db->select("cadetails, chBalance, chType")
                                            ->FROM('child_atype')
                                            ->WHERE('caid',$catid)
                                            ->get()
                                            ->row();
                          if($gaccount)
                            {
                            $gactype = $gaccount->cadetails;
                            $gType = $gaccount->chType;
                            $gBal = $gaccount->chBalance;
                            }
                          else
                            {
                            $gactype = 'N/A';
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
                            $gactype = 'N/A';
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
                            $gactype = 'N/A';
                            }
                          }
                        else
                          {
                          $gactype = 'N/A';
                          }
                      ?>
                    <?php if($report == 'dailyReports'){ ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>General Ledger Reports in : <?php echo $sdate.' - '.$edate; ?><br><?php echo $gactype; ?></b> </h3>
                    </div>
                    <?php } else if ($report == 'monthlyReports'){ ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>General Ledger Reports in : <?php echo $name.' '.$year; ?><br><?php echo $gactype; ?></b></h3>
                    </div>
                    <?php } else if ($report == 'yearlyReports'){ ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>General Ledger Reports in : <?php echo $year; ?><br><?php echo $gactype; ?></b></h3>
                    </div>
                    <?php } ?><br>
                  </div>
                  <div class="col-sm-12 col-md-12 col-12" >
                    <table id="example" class="table table-striped table-bordered" style="width: 100%;">
                      <thead>
                        <tr>
                          <th style="width: 13%;"><h5><b>Date</b></h5></th>
                          <th><h5><b>Details</b></h5></th>
                          <th><h5><b>Narration</b></h5></th>
                          <th style="width: 8%;" ><h5><b>Debit</b></h5></th>
                          <th style="width: 8%;" ><h5><b>Credit</b></h5></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i = 0;
                        $da = 0;
                        $ca = 0;
                        // echo '<pre>';print_r($voucher);
                        foreach($voucher as $value) {
                        $i++;
                        if($value->catype == 'L')
                          {
                          $account = $this->db->select("cadetails,chBalance")
                                        ->FROM('child_atype')
                                        ->WHERE('caid',$value->caid)
                                        ->get()
                                        ->row();
                            // echo '<pre>';print_r($account);
                          if($account)
                            {
                            $actype = $account->cadetails;
                            $acBal = $account->chBalance;
                            }
                          else
                            {
                            $actype = 'N/A';
                            }
                          }
                        else if($value->catype == 'G')
                          {
                          $account = $this->db->select("caType")
                                        ->FROM('sub_atype')
                                        ->WHERE('satid',$value->caid)
                                        ->get()
                                        ->row();
                          if($account)
                            {
                            $actype = $account->caType;
                            }
                          else
                            {
                            $actype = 'N/A';
                            }
                          }
                        else if($value->catype == 'M')
                          {
                          $account = $this->db->select("scaType")
                                        ->FROM('major_atype')
                                        ->WHERE('matid',$value->caid)
                                        ->get()
                                        ->row();
                          if($account)
                            {
                            $actype = $account->scaType;
                            }
                          else
                            {
                            $actype = 'N/A';
                            }
                          }
                        else
                          {
                          $actype = 'N/A';
                          }
                          
                        ?>
                        <tr class="gradeX">
                          <td><h5><b><?php echo date('d-m-Y',strtotime($value->vuDate)); ?></b></h5></td>
                          <td>
                            <h5><b>
                            <?php if($value->vuType == 1){ ?>
                            <?php echo 'Sales'; ?>
                            <?php }else if($value->vuType == 2){ ?>
                            <?php echo "Purchase"; ?>
                            <?php }else if($value->vuType == 3){ ?>
                            <?php echo "Sales Return"; ?>
                            <?php }else if($value->vuType == 4){ ?>
                            <?php echo "Purchase Return"; ?>
                            <?php }else if($value->vuType == 5){ ?>
                            <?php echo "Sales Payment"; ?>
                            <?php }else if($value->vuType == 6){ ?>
                            <?php echo "Purchase Payment"; ?>
                            <?php }else if($value->vuType == 7){ ?>
                            <?php echo "Receive Voucher"; ?>
                            <?php }else if($value->vuType == 8){ ?>
                            <?php echo "Payment Voucher"; ?>
                            <?php }else if($value->vuType == 9){ ?>
                            <?php echo "Contra Voucher"; ?>
                            <?php }else if($value->vuType == 10){ ?>
                            <?php echo "Journal Voucher"; ?>
                            <?php } ?>
                            </b></h5>
                          </td>
                          <td><h5><b><?php echo $value->notes; ?></b></h5></td>
                          <td><h5><b><?php echo number_format($value->dAmount, 2); $da += $value->dAmount; ?></b></h5></td>
                          <td><h5><b><?php echo number_format($value->cAmount, 2); $ca += $value->cAmount; ?></b></h5></td>
                        </tr>  
                        <?php } ?>
                      </tbody>
                      <tfoot>
                        <tr style="font-size:20px;">
                          <th colspan="3" style="text-align: right;"><h5><b>Total Amount</b></h5></th>
                          <th><h5><b><?php echo number_format($da, 2); ?></b></h5></th>
                          <th><h5><b><?php echo number_format($ca, 2); ?></b></h5></th>
                        </tr>
                        <tr style="font-size:20px;">
                          <th colspan="3" style="text-align: right;"><h5><b>Opening Balance</b></h5></th>
                          <h5><b>
                          <?php 
                            if(isset($gType) && $gType == 2)
                              { 
                              echo '<th>0.00</th><th>'.number_format(($gBal), 2).'</th>';
                              $ca += $gBal;
                              }
                            else if(isset($gType) && $gType == 1)
                              { 
                              echo '<th>'.number_format(($gBal), 2).'</th><th>0.00</th>';
                              $da += $gBal;
                              }
                            else
                              {
                              echo '<th colspan="2"></th>';
                              }
                          ?></b>
                          </h5>
                        </tr>
                        <tr style="font-size:20px;">
                          <th colspan="3" style="text-align: right;"><h5><b>Balance</b></h5></th>
                          <th><h5><b><?php if($da > $ca){ ?><?php echo number_format(($da-$ca), 2); ?><?php } else { ?><?php echo '0.00'; ?><?php } ?></b></h5></th>
                          <th><h5><b><?php if($da < $ca){ ?><?php echo number_format(($ca-$da), 2); ?><?php } else { ?><?php echo '0.00'; ?><?php } ?></b></h5></th>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                  <?php } ?>
                </div>
                  
                  <div id="print">
                    <div class="row" id="header" style="display:none; margin-left: 5px">
                      <div class="col-md-12 col-sm-12 col-12" style="margin-right: 5px;">
                      <div class="col-md-12 col-sm-12 col-12" style="text-align: center">
                        <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height: 60px; width: auto;" ><?php } ?>
                        <h5><b><?php if($company){ ?><?php echo $company->com_address; ?><?php } ?></b></h5>
                        <h5><b><i class="fa fa-envelope"></i> <?php if($company){ ?><?php echo $company->com_email; ?><?php } ?>, <i class="fa fa-phone" style="transform: rotate(90deg);" ></i> <?php if($company){ ?><?php echo $company->com_mobile; ?><?php } ?></b></h5>
                        <h5><b><i class="fa fa-globe"></i> <?php if($company){ ?><?php echo $company->com_web; ?><?php } ?></b></h5>
                      </div>
                    </div><hr>
                    
                    <?php 
                        if(isset($_GET['search'])){ 
                        $stype = substr($vuType,0,1);
                        $catid = substr($vuType,1);
        
                        if($stype == 'L')
                          {
                              $gaccount = $this->db->select("cadetails, chBalance, chType")
                                            ->FROM('child_atype')
                                            ->WHERE('caid',$catid)
                                            ->get()
                                            ->row();
                              if($gaccount)
                                {
                                    $gactype = $gaccount->cadetails;
                                    $gType = $gaccount->chType;
                                    $gBal = $gaccount->chBalance;
                                }
                              else
                                {
                                    $gactype = 'N/A';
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
                                    $gactype = 'N/A';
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
                                    $gactype = 'N/A';
                                }
                          }
                        else
                          {
                            $gactype = 'N/A';
                          }
                     ?>
                    <?php if($report == 'dailyReports'){ ?>
                    <div class="col-md-12 col-sm-12 col-12" style="text-align: center;">
                      <h3 class="box-title"><b>General Ledger Reports in : <?php echo $sdate.' - '.$edate; ?><br><?php echo $gactype; ?></b> </h3>
                    </div>
                    <?php } else if ($report == 'monthlyReports'){ ?>
                    <div class="col-md-12 col-sm-12 col-12" style="text-align: center;">
                      <h3 class="box-title"><b>General Ledger Reports in : <?php echo $name.' '.$year; ?><br><?php echo $gactype; ?></b></h3>
                    </div>
                    <?php } else if ($report == 'yearlyReports'){ ?>
                    <div class="col-md-12 col-sm-12 col-12" style="text-align: center;">
                      <h3 class="box-title"><b>General Ledger Reports in : <?php echo $year; ?><br><?php echo $gactype; ?></b></h3>
                    </div>
                    <?php } ?><br>
                    <div class="col-md-12 col-sm-12 col-12">
                      <table id="" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th style="width: 13%;"><h5><b>Date</b></h5></th>
                          <th><h5><b>Details</b></h5></th>
                          <th><h5><b>Narration</b></h5></th>
                          <th style="width: 8%;" ><h5><b>Debit</b></h5></th>
                          <th style="width: 8%;" ><h5><b>Credit</b></h5></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i = 0;
                        $da = 0;
                        $ca = 0;
                        // echo '<pre>';print_r($voucher);
                        foreach($voucher as $value) {
                        $i++;
                        if($value->catype == 'L')
                          {
                          $account = $this->db->select("cadetails,chBalance")
                                        ->FROM('child_atype')
                                        ->WHERE('caid',$value->caid)
                                        ->get()
                                        ->row();
                            // echo '<pre>';print_r($account);
                          if($account)
                            {
                            $actype = $account->cadetails;
                            $acBal = $account->chBalance;
                            }
                          else
                            {
                            $actype = 'N/A';
                            }
                          }
                        else if($value->catype == 'G')
                          {
                          $account = $this->db->select("caType")
                                        ->FROM('sub_atype')
                                        ->WHERE('satid',$value->caid)
                                        ->get()
                                        ->row();
                          if($account)
                            {
                            $actype = $account->caType;
                            }
                          else
                            {
                            $actype = 'N/A';
                            }
                          }
                        else if($value->catype == 'M')
                          {
                          $account = $this->db->select("scaType")
                                        ->FROM('major_atype')
                                        ->WHERE('matid',$value->caid)
                                        ->get()
                                        ->row();
                          if($account)
                            {
                            $actype = $account->scaType;
                            }
                          else
                            {
                            $actype = 'N/A';
                            }
                          }
                        else
                          {
                          $actype = 'N/A';
                          }
                          
                        ?>
                        <tr class="gradeX">
                          <td><h5><b><?php echo date('d-m-Y',strtotime($value->vuDate)); ?></b></h5></td>
                          <td>
                            <h5><b>
                            <?php if($value->vuType == 1){ ?>
                            <?php echo 'Sales'; ?>
                            <?php }else if($value->vuType == 2){ ?>
                            <?php echo "Purchase"; ?>
                            <?php }else if($value->vuType == 3){ ?>
                            <?php echo "Sales Return"; ?>
                            <?php }else if($value->vuType == 4){ ?>
                            <?php echo "Purchase Return"; ?>
                            <?php }else if($value->vuType == 5){ ?>
                            <?php echo "Sales Payment"; ?>
                            <?php }else if($value->vuType == 6){ ?>
                            <?php echo "Purchase Payment"; ?>
                            <?php }else if($value->vuType == 7){ ?>
                            <?php echo "Receive Voucher"; ?>
                            <?php }else if($value->vuType == 8){ ?>
                            <?php echo "Payment Voucher"; ?>
                            <?php }else if($value->vuType == 9){ ?>
                            <?php echo "Contra Voucher"; ?>
                            <?php }else if($value->vuType == 10){ ?>
                            <?php echo "Journal Voucher"; ?>
                            <?php } ?>
                            </b></h5>
                          </td>
                          <td><h5><b><?php echo $value->notes; ?></b></h5></td>
                          <td><h5><b><?php echo number_format($value->dAmount, 2); $da += $value->dAmount; ?></b></h5></td>
                          <td><h5><b><?php echo number_format($value->cAmount, 2); $ca += $value->cAmount; ?></b></h5></td>
                        </tr>  
                        <?php } ?>
                      </tbody>
                      <tfoot>
                        <tr style="font-size:20px;">
                          <th colspan="3" style="text-align: right;"><h5><b>Total Amount</b></h5></th>
                          <th><h5><b><?php echo number_format($da, 2); ?></b></h5></th>
                          <th><h5><b><?php echo number_format($ca, 2); ?></b></h5></th>
                        </tr>
                        <tr style="font-size:20px;">
                          <th colspan="3" style="text-align: right;"><h5><b>Opening Balance</b></h5></th>
                          <h5><b>
                          <?php 
                              if(isset($gType) && $gType == 2){ 
                                    echo '<th>0.00</th><th>'.number_format(($gBal), 2).'</th>';
                                    $ca += $gBal;
                              } elseif(isset($gType) && $gType == 1) { 
                                   echo '<th>'.number_format(($gBal), 2).'</th><th>0.00</th>';
                                   $da += $gBal;
                              } else {
                                  echo '<th colspan="2"></th>';
                              }
                          ?></b></h5>
                        </tr>
                        <tr style="font-size:20px;">
                          <th colspan="3" style="text-align: right;"><h5><b>Balance</b></h5></th>
                          <th><h5><b><?php if($da > $ca){ ?><?php echo number_format(($da-$ca), 2); ?><?php } else { ?><?php echo '0.00'; ?><?php } ?></b></h5></th>
                          <th><h5><b><?php if($da < $ca){ ?><?php echo number_format(($ca-$da), 2); ?><?php } else { ?><?php echo '0.00'; ?><?php } ?></b></h5></th>
                        </tr>
                      </tfoot>
                      </table>
                    </div>
                    
                    
                    <?php } ?>
                    
                    
                    <div class="col-md-12 col-sm-12 col-12" style="text-align: center;">
                        <div class="row">
                          <div class="col-md-4 col-sm-4 col-4">
                            <p><h5 style="text-decoration:underline;" ><b>General Manager (B D)</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-4 col-4">                         
                            <p><h5 style="text-decoration:underline;" ><b>Accounts</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-4 col-4">      
                            <p><h5><b><?php echo $_SESSION['name']; ?></b></h5></p>
                            <p><h5 style="text-decoration:underline;" ><b>Prepared By</b></h5></p>
                          </div>
                          <div class="col-md-12 col-sm-12 col-12" style="text-align:center;">                          
                            <p><h5 style="text-decoration:underline;" ><b>Hon'ble MD Sir</b></h5></p>
                          </div>
                        </div>
                    </div>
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