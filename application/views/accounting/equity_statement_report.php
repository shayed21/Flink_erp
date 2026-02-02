<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Equity Statement Reports</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Equity Statement Reports</li>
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
                <h3 class="card-title">Equity Statement Reports</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>eSMentReport" method="get">
                    <div class="row">
                      <div class="form-group col-md-3 col-sm-3 col-12">
                        <label>Select Year *</label>
                        <select class="form-control" name="fyear" required >
                          <?php $d = date("Y"); ?>
                          <option value="">Select One</option>
                          <?php for ($x = 2020; $x <= $d; $x++) { ?>
                          <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="form-group col-md-3 col-sm-3 col-12">
                        <label>Select Year *</label>
                        <select class="form-control" name="tyear" required >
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
                  </form>
                </div>

                <?php if(isset($_GET['search'])){ ?>
                <div class="col-sm-12 col-md-12 col-12">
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
                      <h3 class="box-title"><b>Statement of Changes in Equity in : <?php echo $fyear.' to '.$tyear; ?></b></h3>
                    </div><br>

                    <div class="box-body">
                      <table class="table table-striped table-bordered">
                        <thead>
                          <tr>
                            <th>Particulars</th>
                            <th>Share Capital</th>
                            <th>Share Money  Deposit</th>
                            <th>Retained Earnings</th>
                            <th style="width: 10%;" >Total</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php for($i = 0; $i < $dyear; $i++){ ?>
                          <?php
                          $year = ($fyear+$i);
                          
                          $product = $this->pm->get_yclosing_products_data($year);
                          
                          $tcia = 0;
      foreach($product as $value){
      $pid = $value->pid;
      
      if(isset($_GET['search']))
        {
        $purchase = $this->db->select("purchase.puDate,purchase.challan,purchase_product.pprice,purchase_product.quantity")
                        ->from('purchase_product')
                        ->join('purchase','purchase.puid = purchase_product.puid','left')
                        ->where_in('pid',$pid)
                        ->where('YEAR(puDate)',$year)
                        ->get()
                        ->result();
    
        $preturn = $this->db->select("SUM(quantity) as tsq")
                        ->from('preturns_product')
                        ->where('pid',$pid)
                        ->where('YEAR(regdate)',$year)
                        ->get()
                        ->row();
                        
        $sale = $this->db->select("sales.invoice,sales.saDate,sale_product.sprice,sale_product.quantity")
                        ->from('sale_product')
                        ->join('sales','sales.said = sale_product.said','left')
                        ->where_in('pid',$pid)
                        ->where('YEAR(saDate)',$year)
                        ->get()
                        ->result();
          
        $sreturn = $this->db->select("SUM(quantity) as tsq")
                        ->from('returns_product')
                        ->where('pid',$pid)
                        ->where('YEAR(regdate)',$year)
                        ->get()
                        ->row();
        }
      else
        {
        $purchase = $this->db->select("purchase.puDate,purchase.challan,purchase_product.pprice,purchase_product.quantity")
                    ->from('purchase_product')
                    ->join('purchase','purchase.puid = purchase_product.puid','left')
                    ->where_in('pid',$pid)
                    ->get()
                    ->result();
    
        $preturn = $this->db->select("SUM(quantity) as tsq")
                    ->from('preturns_product')
                    ->where('pid',$pid)
                    ->get()
                    ->row();
                    
        $sale = $this->db->select("sales.invoice,sales.saDate,sale_product.sprice,sale_product.quantity")
                    ->from('sale_product')
                    ->join('sales','sales.said = sale_product.said','left')
                    ->where_in('pid',$pid)
                    ->get()
                    ->result();
      
        $sreturn = $this->db->select("SUM(quantity) as tsq")
                    ->from('returns_product')
                    ->where('pid',$pid)
                    ->get()
                    ->row();
        }
      if($preturn)
        {
        $trqnt = $preturn->tsq;
        }
      else
        {
        $trqnt = 0;
        }
      if($sreturn)
        {
        $tsrqnt = $sreturn->tsq;
        }
      else
        {
        $tsrqnt = 0;
        }
     
    $pt = 0; $tpqnt = 0; $tppa = 0; foreach($purchase as $pvalue){ $pt++;
    $tpqnt += $pvalue->quantity; $tppa += $pvalue->pprice;
    }
    $tsqnt = 0; $tspa = 0; foreach($sale as $svalue){
    $tsqnt += $svalue->quantity; $tspa += $svalue->sprice;
    }
      
    $tp = round(($tppa/$pt), 2);
    $tpa = ($tpqnt-$trqnt);
    $tsa = ($tsqnt-$tsrqnt);
    
    $tcia += (($tp*$tpa)-($tp*$tsa));
    } 
    
                          $s1capital = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.satid")
                                          ->FROM('child_atype')
                                          ->join('voucher_particular','voucher_particular.caid = child_atype.caid','left')
                                          ->WHERE('child_atype.satid',14)
                                          ->where('voucher_particular.catype','L')
                                          ->where('YEAR(voucher_particular.regdate) <=',$year)
                                          ->get()
                                          ->row();
                          if($s1capital)
                            {
                            $s1cpta = ($s1capital->ctotal-$s1capital->dtotal);
                            }
                          else
                            {
                            $s1cpta = 0;
                            }
                          $s2capital = $this->db->select("SUM(cAmount) as ctotal,SUM(dAmount) as dtotal")
                                          ->FROM('voucher_particular')
                                          ->WHERE('caid',14)
                                          ->where('catype','G')
                                          ->where('YEAR(voucher_particular.regdate) <=',$year)
                                          ->get()
                                          ->row();
                          if($s2capital)
                            {
                            $s2cpta = ($s2capital->ctotal-$s2capital->dtotal);
                            }
                          else
                            {
                            $s2cpta = 0;
                            }
                        
                          $d1capital = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.satid")
                                          ->FROM('child_atype')
                                          ->join('voucher_particular','voucher_particular.caid = child_atype.caid','left')
                                          ->WHERE('child_atype.satid',78)
                                          ->where('voucher_particular.catype','L')
                                          ->where('YEAR(voucher_particular.regdate) <=',$year)
                                          ->get()
                                          ->row();
                          if($d1capital)
                            {
                            $d1cpta = ($d1capital->ctotal-$d1capital->dtotal);
                            }
                          else
                            {
                            $d1cpta = 0;
                            }
                          $d2capital = $this->db->select("SUM(cAmount) as ctotal,SUM(dAmount) as dtotal")
                                          ->FROM('voucher_particular')
                                          ->WHERE('caid',78)
                                          ->where('catype','G')
                                          ->where('YEAR(voucher_particular.regdate) <=',$year)
                                          ->get()
                                          ->row();
                          if($d2capital)
                            {
                            $d2cpta = ($d2capital->ctotal-$d2capital->dtotal);
                            }
                          else
                            {
                            $d2cpta = 0;
                            }
                          $prevenue = $this->pm->get_revenue_yearly_data($fyear);
                          $pcogs = $this->pm->get_cogs_yis_data($fyear);
                          $pocogs = $this->pm->get_ocogs_yis_data($fyear);
                          $ppcogs = $this->pm->get_pcogs_yis_data($fyear);
                          $pscogs = $this->pm->get_scogs_yis_data($fyear);
                          $pecogs = $this->pm->get_ecogs_yis_data($fyear);
                      
                          $poincome = $this->pm->get_oincome_yis_data($fyear);
                          $paexpense = $this->pm->get_aexpense_yis_data($fyear);
                          $psexpense = $this->pm->get_sexpense_yis_data($fyear);
                          $pfexpense = $this->pm->get_fexpense_yis_data($fyear);
                          $pincgain = $this->pm->get_incgain_yis_data($fyear);
                          $pexpgain = $this->pm->get_expgain_yis_data($fyear);
                          $pinctax = $this->pm->get_inctax_yis_data($fyear);
                          $psurplus = $this->pm->get_surplus_yis_data($fyear);
                          $pdeftax = $this->pm->get_deftax_yis_data($fyear);
                          $punrgain = $this->pm->get_unrgain_yis_data($fyear);
                          $punrexp = $this->pm->get_unrexp_yis_data($fyear);
                        
                          //$poproft = (($prevenue+$poincome)-($pocogs+$ppcogs-($ppcogs - $pscogs) + $pecogs+($psexpense+$paexpense)));
                          $poproft = (($prevenue+$poincome)-((($pocogs + $ppcogs+ $pecogs))+($psexpense+$paexpense)));
      
                          if($pincgain > $pexpgain)
                            {
                            $pc = ($pincgain-$pexpgain);
                            }
                          else if($pincgain < $pexpgain)
                            {
                            $pc = ($pexpgain-$pincgain);
                            }
                          else
                            {
                            $pc = 0;
                            }
                          $ptexp = ($pfexpense-$pc);
                          
                          $pnpwtax = ($poproft - $ptexp);
                          $pnptax = ($pnpwtax - $pinctax);
                          
                          if($punrgain > $punrexp)
                            {
                            $puc = ($punrgain-$punrexp);
                            }
                          else if($punrgain < $punrexp)
                            {
                            $puc = ($punrgain-$punrexp);
                            }
                          else
                            {
                            $puc = 0;
                            }
                          $pugta = ($psurplus-$pdeftax)+$puc;
                          if($fyear == $year)
                            {
                            $pvspa = 0;
                            }
                          else
                            {
                            $pvspa = ($pnptax+$pugta);
                            }
                          
                          $revenue = $this->pm->get_revenue_yearly_data($year);
                          $cogs = $this->pm->get_cogs_yis_data($year);
                          $ocogs = $this->pm->get_ocogs_yis_data($year);
                          $pcogs = $this->pm->get_pcogs_yis_data($year);
                          $scogs = $this->pm->get_scogs_yis_data($year);
                          $ecogs = $this->pm->get_ecogs_yis_data($year);
                      
                          $oincome = $this->pm->get_oincome_yis_data($year);
                          $aexpense = $this->pm->get_aexpense_yis_data($year);
                          $sexpense = $this->pm->get_sexpense_yis_data($year);
                          $fexpense = $this->pm->get_fexpense_yis_data($year);
                          $incgain = $this->pm->get_incgain_yis_data($year);
                          $expgain = $this->pm->get_expgain_yis_data($year);
                          $inctax = $this->pm->get_inctax_yis_data($year);
                          $surplus = $this->pm->get_surplus_yis_data($year);
                          $deftax = $this->pm->get_deftax_yis_data($year);
                          $unrgain = $this->pm->get_unrgain_yis_data($year);
                          $unrexp = $this->pm->get_unrexp_yis_data($year);
                        
                          //$oproft = (($revenue+$oincome)-($ocogs+$pcogs-($pcogs - $scogs) + $ecogs+($sexpense+$aexpense)));
                          $oproft = (($revenue+$oincome)-((($ocogs + $pcogs+ $ecogs) -$tcia)+($sexpense+$aexpense)));
      
                          if($incgain > $expgain)
                            {
                            $c = ($incgain-$expgain);
                            }
                          else if($incgain < $expgain)
                            {
                            $c = ($expgain-$incgain);
                            }
                          else
                            {
                            $c = 0;
                            }
                          $texp = ($fexpense-$c);
                          
                          $npwtax = ($oproft - $texp);
                          $nptax = ($npwtax - $inctax);
                          
                          if($unrgain > $unrexp)
                            {
                            $uc = ($unrgain-$unrexp);
                            }
                          else if($unrgain < $unrexp)
                            {
                            $uc = ($unrgain-$unrexp);
                            }
                          else
                            {
                            $uc = 0;
                            }
                          $ugta = ($surplus-$deftax)+$uc;
                          $vspa = ($nptax+$ugta);
                          ?>
                          <tr class="gradeX">
                            <td><b>Balance as at 01 January <?php echo $year; ?></b></td>
                            <td><?php echo number_format(($s1cpta+$s2cpta), 2); ?></td>
                            <td><?php echo number_format(($d1cpta+$d2cpta), 2); ?></td>
                            <td><?php echo number_format($pvspa, 2); ?></td>
                            <td><?php echo number_format(($s1cpta+$s2cpta+$d1cpta+$d2cpta+$pvspa), 2); ?></td>
                          </tr>
                          <tr class="gradeX">
                            <td><b>Net profit for the year <?php echo $year; ?></b></td>
                            <td></td>
                            <td></td>
                            <td><?php echo number_format($vspa, 2); ?></td>
                            <td></td>
                          </tr>
                          <tr class="gradeX">
                            <td><b>Balance as at 31 December <?php echo $year; ?></b></td>
                            <td><?php echo number_format(($s1cpta+$s2cpta), 2); ?></td>
                            <td><?php echo number_format(($d1cpta+$d2cpta), 2); ?></td>
                            <td><?php echo number_format($vspa, 2); ?></td>
                            <td><?php echo number_format(($s1cpta+$s2cpta+$d1cpta+$d2cpta+$vspa), 2); ?></td>
                          </tr><hr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12" style="text-align: center; margin-top: 20px">
                    <a href="javascript:void(0)" onclick="printDiv('print')" class="btn btn-primary"><i class="fa fa-print"></i> Print</a>
                  </div>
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

