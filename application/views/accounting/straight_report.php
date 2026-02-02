<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Straight Report</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Straight Report</li>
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
                <h3 class="card-title">Straight Report</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>StraightReport" method="get">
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
                        <label>Select Account *</label>
                        <select class="form-control select2" name="aType" required style="width: 100%;">
                          <option value="All">All Ledger</option>
                          <?php foreach($caccount as $value){ ?>
                          <option value="<?php echo $value->caid; ?>"><?php echo $value->cadetails; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="form-group col-md-2 col-sm-2 col-xs-12">
                        <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" aria-hidden="true"></i>&nbsp;Search</button>
                      </div>
                    </div>
                  </form>
                </div>

                <div class="col-sm-12 col-md-12 col-12">
                  <?php if(isset($_GET['search'])){ ?>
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
                    
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Straight Ledger Reports in : <?php echo $year; ?></b></h3>
                    </div><br>

                    <div class="box-body">
                      <div class="col-sm-12 col-md-12 col-12">
                        <table id="example" class="table table-striped table-bordered" style="font-size: 10px;">
                          <thead>
                            <tr>
                              <th style="width: 5%;">#SN.</th>
                              <th>Particulars</th>
                              <th>Balance (01-01-<?php echo $year; ?>)</th>
                              <th>Addition (C)</th>
                              <th>Disposal (C)</th>
                              <th>Balance (31-12-<?php echo $year; ?>)</th>
                              <th>Rate</th>
                              <th>Depreciation (01-01-<?php echo $year; ?>)</th>
                              <th>Addition (D)</th>
                              <th>Disposal (D)</th>
                              <th>Balance (31-12-<?php echo $year; ?>)</th>
                              <th style="width: 12%;" >Value (31-12-<?php echo $year; ?>)</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $i = 0;
                            foreach ($voucher as $value) {
                            $i++;
                            $lyear = ($year-1);
                            
                            $carate = $this->db->select("*")
                                                ->from('child_aledger')
                                                ->where('caid',$value->caid)
                                                ->where('child_aledger.depMethod','Straight Depreciation')
                                                ->get()
                                                ->row();
                            // var_dump($carate);
                            if($carate)
                              {
                              $rate =  $carate->depRate;
                              $sdate =  $carate->depEffect;
                              $edate =  $carate->assetLife;
                              $emnth =  date('m', strtotime($sdate));
                              
                              if(date("Y", strtotime($sdate)) === date("Y", strtotime($year)))
                                {
                                $pcla = 0;
                                $ccla = $carate->pAmount;
                                $pacla = 0;
                                $cacla = (((($ccla*$rate)/100)/12)*$emnth);
                                }
                              else
                                {
                                $pcla = $carate->pAmount;
                                $ccla = 0;
                                $pacla = (((($pcla*$rate)/100)/12)*$emnth);
                                $cacla = 0;
                                }
                              }
                            else
                              {
                              $rate = 0;
                              $sdate = 0;
                              $edate = 0;
                              
                              $pcla = 0;
                              $ccla = 0;
                              $pacla = 0;
                              $cacla = 0;
                              }
                            //var_dump($lyear); var_dump($value->caid);     
                            $paccount = $this->db->select("voucher_particular.dAmount,voucher_particular.cAmount,child_atype.cadetails,vaucher.vuDate,child_aledger.depMethod")
                                                ->from('voucher_particular')
                                                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                                ->join('child_aledger','child_aledger.caid = child_atype.caid','left')
                                                ->where('YEAR(vaucher.vuDate)',$lyear)
                                                ->where('voucher_particular.catype','L')
                                                ->where('voucher_particular.caid',$value->caid)
                                                ->where('child_aledger.depMethod','Straight Depreciation')
                                                ->get()
                                                ->result();
                              
                            $caccount = $this->db->select("voucher_particular.dAmount,voucher_particular.cAmount,child_atype.cadetails,vaucher.vuDate,child_aledger.depMethod")
                                                ->from('voucher_particular')
                                                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                                ->join('child_aledger','child_aledger.caid = child_atype.caid','left')
                                                ->where('YEAR(vaucher.vuDate)',$year)
                                                ->where('voucher_particular.catype','L')
                                                ->where('voucher_particular.caid',$value->caid)
                                                ->where('child_aledger.depMethod','Straight Depreciation')
                                                ->get()
                                                ->result();
                            ?>
                            <tr class="gradeX">
                              <td><?php echo $i; ?></td>
                              <td><?php echo $value->cadetails; ?></td>
                              <td>
                                <?php 
                                $tpyva = 0; 
                                $tcpyva = 0; 
                                foreach($paccount as $pvalue){ 
                                ?>
                                <?php $tpyva+= $pvalue->dAmount; $tcpyva+= $pvalue->cAmount; ?>
                                <?php } ?>
                                <?php echo number_format(($pcla+$tpyva), 2); ?>
                              </td>
                              <td>
                                <?php 
                                $tcra = 0; 
                                $tccra = 0;
                                foreach($caccount as $cvalue){ 
                                ?>
                                <?php $tcra+= $cvalue->dAmount; $tccra+= $cvalue->cAmount; ?>
                                <?php } ?>
                                <?php echo number_format(($ccla+$tcra), 2); ?>
                              </td>
                              <td><?php echo number_format(($tcpyva+$tccra), 2);?></td>
                              <td><?php echo number_format(($pcla+$tpyva+$ccla+$tcra+$tcpyva+$tccra), 2); ?></td>
                              <td><?php echo number_format($rate, 2).'%';?></td>
                              <td>
                                <?php 
                                $tcyva = 0;
                                $tccyva = 0; 
                                foreach($paccount as $pvalue){ 
                                $pmnth =  date('m', strtotime($pvalue->vuDate));
                                ?>
                                <?php $tcyva+= (((($pvalue->dAmount*$rate)/100)/12)*$pmnth); $tccyva+= (((($pvalue->cAmount*$rate)/100)/12)*$pmnth); ?>
                                <?php } ?>
                                
                                <?php echo number_format(($pacla+$tcyva), 2);?>
                              </td>
                              <td>
                                <?php 
                                $tcyra = 0; 
                                $tccyra = 0; 
                                foreach($caccount as $cvalue){ 
                                $cmnth =  date('m', strtotime($cvalue->vuDate));
                                ?>
                                <?php $tcyra+= (((($cvalue->dAmount*$rate)/100)/12)*$cmnth); $tccyra+= (((($cvalue->cAmount*$rate)/100)/12)*$cmnth); ?>
                                <?php } ?>
                                
                                <?php echo number_format(($tccyva+$tccyra), 2); ?>
                              </td>
                              <td><?php echo number_format(($cacla), 2);?></td>
                              <td><?php echo number_format(($pacla+$tcyva+$cacla+$tcyra), 2); ?></td>
                              <td><?php echo number_format((($pcla+$tpyva+$ccla+$tcra+$tcpyva+$tccra)-($pacla+$tcyva+$cacla+$tcyra+$tccyva+$tccyra)), 2); ?></td>
                            </tr>   
                            <?php } ?>
                          </tbody>
                        </table>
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
      </div>
    </section>
  </div>
  

<?php $this->load->view('footer/footer'); ?>

