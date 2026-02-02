<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Balance Sheet</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Balance Sheet</li>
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
              <div class="card-header d-flex p-0">
                <h3 class="card-title p-3">Balance Sheet List</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>balanceSheet" method="get">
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
                            <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus"></i>&nbsp;Search</button>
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
                            <select class="form-control" name="year" id="year" required="">
                              <?php $d = date("Y"); ?>
                              <option value="">Select One</option>
                              <?php for ($x = 2020; $x <= $d; $x++) { ?>
                              <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="form-group col-md-2 col-sm-2 col-12">
                            <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus"></i>&nbsp;Search</button>
                          </div>
                        </div>
                      </div>

                      <div class="d-none" id="yreports">
                        <div class="row">
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Year *</label>
                            <select class="form-control" name="ryear" id="ryear" required="">
                              <?php $d = date("Y"); ?>
                              <option value="">Select One</option>
                              <?php for ($x = 2020; $x <= $d; $x++) { ?>
                              <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="form-group col-md-2 col-sm-2 col-xs-12">
                            <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>

                <div id="print">
                  <div class="row" id="header" style="display: none">
                    <!--<div class="col-sm-2 col-md-2 col-2" style="margin-top: 30px;">-->
                    <!--  <img src="<?php echo base_url($company->com_logo); ?>" style="width: 100%;" >-->
                    <!--</div>-->
                    <div class="col-sm-12 col-md-12 col-12" style="text-align:center;">
                      <div class="col-sm-12 col-md-12 col-12">
                        <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="width: 100%;" >
                      </div>
                      <div class="col-sm-12 col-md-12 col-12">
                        <b><?php echo $company->com_address; ?></b>
                      </div>
                    </div>
                  </div>

                  <?php if(isset($_GET['search'])){ ?>
                  <?php if($report == 'dailyReports'){ ?>
                  <div class="box-header" style="text-align: center;">
                    <h3 class="box-title"><b>Balance Sheet Reports in : <?php echo date('d-m-Y', strtotime($sdate)).' - '.date('d-m-Y', strtotime($edate)); ?></b></h3>
                  </div>
                  <?php } else if ($report == 'monthlyReports'){ ?>
                  <div class="box-header" style="text-align: center;">
                    <h3 class="box-title"><b>Balance Sheet Reports in : <?php echo $name.' '.$year; ?></b></h3>
                  </div>
                  <?php } else if ($report == 'yearlyReports'){ ?>
                  <div class="box-header" style="text-align: center;">
                    <h3 class="box-title"><b>Balance Sheet Reports in : <?php echo $year; ?></b></h3>
                  </div>
                  <?php } } ?><br>
                  <?php $s = 0; ?>
                  <div class="col-sm-12 col-md-12 col-12">
            <?php 
                foreach($heads as $head){
                    $group = $this->db->select("*") //all the groups for the individual head
                                      ->from('major_atype')
                                      ->where('catid',$head['catid'])
                                      ->where('status', 'Active')
                                      ->get()
                                      ->result();
            ?>
                    <h4 class="head" style="text-decoration: underline; margin-top: 10px;"><b><?php echo $head['catName']; ?></b></h4>
                    <div class="col-sm-12 col-md-12 col-12" style="margin-left: 20px;">
            <?php 
                $tma = 0;
                foreach($group as $g){
                    $ledger = $this->db->select("*") // all the ledgers for the individual group.
                                    ->from('sub_atype')
                                    ->where('matid', $g->matid)
                                    ->where('status', 'Active')
                                    ->get()
                                    ->result();
                    if(isset($_GET['search']))
                      {
                      $report = $_GET['reports'];
                          //var_dump($data['report']); exit();
                      if($report == 'dailyReports')
                        {
                        //list of vouchers with catType L (child_atype)
                        $tsta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              child_atype.caid,
                                              child_atype.chType,
                                              child_atype.chBalance,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('matid', $g->matid)
                                    ->where('vuDate >=', $sdate)
                                    ->where('vuDate <=', $edate)
                                    ->where('voucher_particular.catype','L')
                                    ->get()
                                    ->row();
                        // echo '<pre>';print_r($tsta);
                        
                        // list of vouchers with catType G (sub_atype)
                        $ts2ta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              sub_atype.matid,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('matid', $g->matid)
                                    ->where('vuDate >=', $sdate)
                                    ->where('vuDate <=', $edate)
                                    ->where('voucher_particular.catype','G')
                                    ->get()
                                    ->row();
                        
                        
                        // list of vouchers of catype M (major_atype)
                        $ts3ta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('caid', $g->matid)
                                    ->where('vuDate >=', $sdate)
                                    ->where('vuDate <=', $edate)
                                    ->where('voucher_particular.catype','M')
                                    ->get()
                                    ->row();
                        }
                      else if($report == 'monthlyReports')
                        {
                        $tsta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              child_atype.caid,
                                              child_atype.chType,
                                              child_atype.chBalance,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('matid', $g->matid)
                                    ->where('MONTH(vuDate)', $month)
                                    ->where('YEAR(vuDate)', $year)
                                    ->where('voucher_particular.catype','L')
                                    ->get()
                                    ->row();
                
                        $ts2ta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              sub_atype.matid,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('matid', $g->matid)
                                    ->where('MONTH(vuDate)', $month)
                                    ->where('YEAR(vuDate)', $year)
                                    ->where('voucher_particular.catype','G')
                                    ->get()
                                    ->row();
                
                        $ts3ta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('caid', $g->matid)
                                    ->where('MONTH(vuDate)', $month)
                                    ->where('YEAR(vuDate)', $year)
                                    ->where('voucher_particular.catype','M')
                                    ->get()
                                    ->row();
                        }
                      else if($report == 'yearlyReports')
                        {
                        $tsta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              child_atype.caid,
                                              child_atype.chType,
                                              child_atype.chBalance,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('matid', $g->matid)
                                    ->where('YEAR(vuDate)', $year)
                                    ->where('voucher_particular.catype','L')
                                    ->get()
                                    ->row();
                
                        $ts2ta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              sub_atype.matid,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('matid', $g->matid)
                                    ->where('YEAR(vuDate)', $year)
                                    ->where('voucher_particular.catype','G')
                                    ->get()
                                    ->row();
                
                        $ts3ta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('caid', $g->matid)
                                    ->where('YEAR(vuDate)', $year)
                                    ->where('voucher_particular.catype','M')
                                    ->get()
                                    ->row();
                        }
                      }
                    else
                      {
                      $tsta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              child_atype.caid,
                                              child_atype.chType,
                                              child_atype.chBalance,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('matid', $g->matid)
                                    ->where('voucher_particular.catype','L')
                                    ->get()
                                    ->row();
                
                        $ts2ta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              sub_atype.matid,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('matid', $g->matid)
                                    ->where('voucher_particular.catype','G')
                                    ->get()
                                    ->row();
                
                        $ts3ta = $this->db->select("
                                              SUM(voucher_particular.cAmount) as ctotal,
                                              SUM(voucher_particular.dAmount) as dtotal,
                                              vaucher.vuDate")
                                    ->from('voucher_particular')
                                    ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                    ->where('caid', $g->matid)
                                    ->where('voucher_particular.catype','M')
                                    ->get()
                                    ->row();
                      }
                    if($head['catid'] == 1 || $head['catid'] == 5)
                      {
                      if($tsta)
                        {
                            // echo $opBal = $tsta->opBal;
                            // print_r($tsta);
                        // if($tsta || $tsta->chType == 1)
                        //   {
                        //   $vpa = (($tsta->dtotal+$tsta->chBalance)-$tsta->ctotal);
                        //   }
                        // else
                        //   {
                        //   $vpa = ($tsta->dtotal-($tsta->ctotal+$tsta->chBalance));
                        //   }
                          $vpa = ($tsta->dtotal-$tsta->ctotal);
                        }
                      else
                        {
                        $vpa = 0;
                        }
                      if($ts2ta)
                        {
                        $v2pa = ($ts2ta->dtotal-$ts2ta->ctotal);
                        }
                      else
                        {
                        $v2pa = 0;
                        }
                      if($ts3ta)
                        {
                        $v3pa = ($ts3ta->dtotal-$ts3ta->ctotal);
                        }
                      else
                        {
                        $v3pa = 0;
                        }
                      }
                    if($head['catid'] == 3 || $head['catid'] == 4 || $head['catid'] == 2)
                      {
                      if($tsta)
                        {
                        if($tsta->chType == 2)
                          {
                          $vpa = (($tsta->ctotal+$tsta->chBalance)-$tsta->dtotal);
                          }
                        else
                          {
                          $vpa = ($tsta->ctotal-($tsta->dtotal+$tsta->chBalance));
                          }
                        }
                      else
                        {
                        $vpa = 0;
                        }
                      if($ts2ta)
                        {
                        $v2pa = ($ts2ta->ctotal-$ts2ta->dtotal);
                        }
                      else
                        {
                        $v2pa = 0;
                        }
                      if($ts3ta)
                        {
                        $v3pa = ($ts3ta->ctotal-$ts3ta->dtotal);
                        }
                      else
                        {
                        $v3pa = 0;
                        }
                      }
                  ?>
                <div class="row">
                  <div class="col-sm-8 col-md-8 col-8">
                    <b><?php echo $g->scaType; ?></b>
                  </div>
                  <div class="col-sm-4 col-md-4 col-4 text-center">
                    <?php echo number_format(($vpa+$v2pa+$v3pa), 2); $tma += ($vpa+$v2pa+$v3pa); ?>
                  </div>
                </div>
                
                  <?php
                  $tcia = 0;
                  foreach($product as $value){
                  $pid = $value->pid;
                  
                  if(isset($_GET['search']))
                    {
                    $report = $_GET['reports'];
                    $data['report'] = $report;
                      //var_dump($data['report']); exit();
                    if($report == 'dailyReports')
                      {
                      $purchase = $this->db->select("purchase.puDate,purchase.challan,purchase_product.pprice,purchase_product.quantity")
                                    ->from('purchase_product')
                                    ->join('purchase','purchase.puid = purchase_product.puid','left')
                                    ->where_in('pid',$pid)
                                    ->where('purchase.puDate >=',$sdate)
                                    ->where('purchase.puDate <=',$edate)
                                    ->get()
                                    ->result();
                
                      $preturn = $this->db->select("SUM(quantity) as tsq")
                                    ->from('preturns_product')
                                    ->where('pid',$pid)
                                    ->where('DATE(regdate) >=',$sdate)
                                    ->where('DATE(regdate) <=',$edate)
                                    ->get()
                                    ->row();
                                    
                      $sale = $this->db->select("sales.invoice,sales.saDate,sale_product.sprice,sale_product.quantity")
                                    ->from('sale_product')
                                    ->join('sales','sales.said = sale_product.said','left')
                                    ->where_in('pid',$pid)
                                    ->where('sales.saDate >=',$sdate)
                                    ->where('sales.saDate <=',$edate)
                                    ->get()
                                    ->result();
                      
                      $sreturn = $this->db->select("SUM(quantity) as tsq")
                                    ->from('returns_product')
                                    ->where('pid',$pid)
                                    ->where('DATE(regdate) >=',$sdate)
                                    ->where('DATE(regdate) <=',$edate)
                                    ->get()
                                    ->row();
                      }
                    else if($report == 'monthlyReports')
                      {
                      $purchase = $this->db->select("purchase.puDate,purchase.challan,purchase_product.pprice,purchase_product.quantity")
                                    ->from('purchase_product')
                                    ->join('purchase','purchase.puid = purchase_product.puid','left')
                                    ->where_in('pid',$pid)
                                    ->where('MONTH(puDate)',$month)
                                    ->where('YEAR(puDate)',$year)
                                    ->get()
                                    ->result();
                
                      $preturn = $this->db->select("SUM(quantity) as tsq")
                                    ->from('preturns_product')
                                    ->where('pid',$pid)
                                    ->where('MONTH(regdate)',$month)
                                    ->where('YEAR(regdate)',$year)
                                    ->get()
                                    ->row();
                                    
                      $sale = $this->db->select("sales.invoice,sales.saDate,sale_product.sprice,sale_product.quantity")
                                    ->from('sale_product')
                                    ->join('sales','sales.said = sale_product.said','left')
                                    ->where_in('pid',$pid)
                                    ->where('MONTH(saDate)',$month)
                                    ->where('YEAR(saDate)',$year)
                                    ->get()
                                    ->result();
                      
                      $sreturn = $this->db->select("SUM(quantity) as tsq")
                                    ->from('returns_product')
                                    ->where('pid',$pid)
                                    ->where('MONTH(regdate)',$month)
                                    ->where('YEAR(regdate)',$year)
                                    ->get()
                                    ->row();
                      }
                    else if($report == 'yearlyReports')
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
                  ?>
                <?php $pt = 0; $tpqnt = 0; $tppa = 0; foreach($purchase as $pvalue){ $pt++; ?>
                <?php $tpqnt += $pvalue->quantity; $tppa += $pvalue->pprice;  ?>
                <?php } ?>
                <?php $tsqnt = 0; $tspa = 0; foreach($sale as $svalue){ ?>
                <?php $tsqnt += $svalue->quantity; $tspa += $svalue->sprice;  ?>
                <?php } ?>
                  
                <?php $tp = round(($tppa/$pt), 2); ?>
                <?php $tpa = ($tpqnt-$trqnt); ?>
                <?php $tsa = ($tsqnt-$tsrqnt); ?>
                
                <?php  $tcia += (($tp*$tpa)-($tp*$tsa)); ?>
                <?php } ?>
                                        
                <?php foreach($ledger as $l){
                $particular = $this->db->select("*") // all the particulars of individual ledger
                                    ->from('child_atype')
                                    ->where('satid', $l->satid)
                                    ->where('status', 'Active')
                                    ->get()
                                    ->result();
                if(isset($_GET['search']))
                  {
                  $report = $_GET['reports'];
                                          //var_dump($data['report']); exit();
                  if($report == 'dailyReports')
                    {
                    $samnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          child_atype.caid,
                                          child_atype.chType,
                                          child_atype.chBalance,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('satid', $l->satid)
                                ->where('vuDate >=', $sdate)
                                ->where('vuDate <=', $edate)
                                ->where('voucher_particular.catype','L')
                                ->get()
                                ->row();
            
                    $sa2mnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('caid', $l->satid)
                                ->where('vuDate >=', $sdate)
                                ->where('vuDate <=', $edate)
                                ->where('voucher_particular.catype','G')
                                ->get()
                                ->row();
                    }
                  else if($report == 'monthlyReports')
                    {
                    $samnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          child_atype.caid,
                                          child_atype.chType,
                                          child_atype.chBalance,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('satid', $l->satid)
                                ->where('MONTH(vuDate)', $month)
                                ->where('YEAR(vuDate)', $year)
                                ->where('voucher_particular.catype','L')
                                ->get()
                                ->row();
            
                    $sa2mnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('caid', $l->satid)
                                ->where('MONTH(vuDate)', $month)
                                ->where('YEAR(vuDate)', $year)
                                ->where('voucher_particular.catype','G')
                                ->get()
                                ->row();
                    }
                  else if($report == 'yearlyReports')
                    {
                    $samnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          child_atype.caid,
                                          child_atype.chType,
                                          child_atype.chBalance,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('satid', $l->satid)
                                ->where('YEAR(vuDate)', $year)
                                ->where('voucher_particular.catype','L')
                                ->get()
                                ->row();
            
                    $sa2mnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('caid', $l->satid)
                                ->where('YEAR(vuDate)', $year)
                                ->where('voucher_particular.catype','G')
                                ->get()
                                ->row();
                    }
                  }
                else
                  {
                  $samnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          child_atype.caid,
                                          child_atype.chType,
                                          child_atype.chBalance,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('satid', $l->satid)
                                ->where('voucher_particular.catype','L')
                                ->get()
                                ->row();
            
                  $sa2mnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('caid', $l->satid)
                                ->where('voucher_particular.catype','G')
                                ->get()
                                ->row();
                  }
                
                if($l->satid == 18)
                  {
                  if(isset($_GET['search']))
                    {
                    if($report == 'dailyReports')
                      {
                      $revenue = $this->pm->get_revenue_daily_data($sdate,$edate);
                      $cogs = $this->pm->get_cogs_dis_data($sdate,$edate);
                      $ocogs = $this->pm->get_ocogs_dis_data($sdate,$edate);
                      $pcogs = $this->pm->get_pcogs_dis_data($sdate,$edate);
                      $scogs = $this->pm->get_scogs_dis_data($sdate,$edate);
                      $ecogs = $this->pm->get_ecogs_dis_data($sdate,$edate);
                  
                      $oincome = $this->pm->get_oincome_dis_data($sdate,$edate);
                      $aexpense = $this->pm->get_aexpense_dis_data($sdate,$edate);
                      $sexpense = $this->pm->get_sexpense_dis_data($sdate,$edate);
                      $fexpense = $this->pm->get_fexpense_dis_data($sdate,$edate);
                      $incgain = $this->pm->get_incgain_dis_data($sdate,$edate);
                      $expgain = $this->pm->get_expgain_dis_data($sdate,$edate);
                      $inctax = $this->pm->get_inctax_dis_data($sdate,$edate);
                      $surplus = $this->pm->get_surplus_dis_data($sdate,$edate);
                      $deftax = $this->pm->get_deftax_dis_data($sdate,$edate);
                      $unrgain = $this->pm->get_unrgain_dis_data($sdate,$edate);
                      $unrexp = $this->pm->get_unrexp_dis_data($sdate,$edate);
                      }
                    else if($report == 'monthlyReports')
                      {
                      $revenue = $this->pm->get_revenue_monthly_data($month,$year);
                      $cogs = $this->pm->get_cogs_mis_data($month,$year);
                      $ocogs = $this->pm->get_ocogs_mis_data($month,$year);
                      $pcogs = $this->pm->get_pcogs_mis_data($month,$year);
                      $scogs = $this->pm->get_scogs_mis_data($month,$year);
                      $ecogs = $this->pm->get_ecogs_mis_data($month,$year);
                  
                      $oincome = $this->pm->get_oincome_mis_data($month,$year);
                      $aexpense = $this->pm->get_aexpense_mis_data($month,$year);
                      $sexpense = $this->pm->get_sexpense_mis_data($month,$year);
                      $fexpense = $this->pm->get_fexpense_mis_data($month,$year);
                      $incgain = $this->pm->get_incgain_mis_data($month,$year);
                      $expgain = $this->pm->get_expgain_mis_data($month,$year);
                      $inctax = $this->pm->get_inctax_mis_data($month,$year);
                      $surplus = $this->pm->get_surplus_mis_data($month,$year);
                      $deftax = $this->pm->get_deftax_mis_data($month,$year);
                      $unrgain = $this->pm->get_unrgain_mis_data($month,$year);
                      $unrexp = $this->pm->get_unrexp_mis_data($month,$year);
                      }
                    else if($report == 'yearlyReports')
                      {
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
                      }
                    }
                  else
                    {
                    $revenue = $this->pm->get_revenue_data();
                    $cogs = $this->pm->get_cogs_is_data();
                    $ocogs = $this->pm->get_ocogs_is_data();
                    $pcogs = $this->pm->get_pcogs_is_data();
                    $scogs = $this->pm->get_scogs_is_data();
                    $ecogs = $this->pm->get_ecogs_is_data();
                      
                    $oincome = $this->pm->get_oincome_is_data();
                    $aexpense = $this->pm->get_aexpense_is_data();
                    $sexpense = $this->pm->get_sexpense_is_data();
                    $fexpense = $this->pm->get_fexpense_is_data();
                    $incgain = $this->pm->get_incgain_is_data();
                    $expgain = $this->pm->get_expgain_is_data();
                    $inctax = $this->pm->get_inctax_is_data();
                    $surplus = $this->pm->get_surplus_is_data();
                    $deftax = $this->pm->get_deftax_is_data();
                    $unrgain = $this->pm->get_unrgain_is_data();
                    $unrexp = $this->pm->get_unrexp_is_data();
                    }
                    
                  //$oproft = (($revenue+$oincome)-($ocogs+$pcogs-($pcogs - $scogs) + $ecogs+($sexpense+$aexpense)));
                  //$oproft = $pcogs;
                  $oproft = (($revenue+$oincome)-((($ocogs + $pcogs+ $ecogs) -$tcia)+($sexpense+$aexpense)));
                  //echo 'operating'.$oproft;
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
                  $vs2pa = 0;
                  }
                else
                  {
                if($head['catid'] == 1 || $head['catid'] == 5)
                  {
                  if($samnt)
                    {
                    if($samnt->chType == 1)
                      {
                      $vspa = (($samnt->dtotal+$samnt->chBalance)-$samnt->ctotal);
                      }
                    else
                      {
                      $vspa = ($samnt->dtotal-($samnt->chBalance+$samnt->ctotal));
                      }
                    }
                  else
                    {
                    $vspa = 0;
                    }
                  if($sa2mnt)
                    {
                    $vs2pa = ($sa2mnt->dtotal-$sa2mnt->ctotal);
                    }
                  else
                    {
                    $vs2pa = 0;
                    }
                  }
                if($head['catid'] == 3 || $head['catid'] == 4 || $head['catid'] == 2)
                  {
                  if($samnt)
                    {
                    if($samnt->chType == 2)
                      {
                      $vspa = (($samnt->ctotal+$samnt->chBalance)-$samnt->dtotal);
                      }
                    else
                      {
                      $vspa = ($samnt->ctotal-($samnt->chBalance+$samnt->dtotal));
                      }
                    }
                  else
                    {
                    $vspa = 0;
                    }
                  if($sa2mnt)
                    {
                    $vs2pa = ($sa2mnt->ctotal-$sa2mnt->dtotal);
                    }
                  else
                    {
                    $vs2pa = 0;
                    }
                  }
                  }
                  // total ledger amount
                  $tvspa = 0;
                  $oproft = 0;
                ?>
                                  
                <div class="row">
                  <div class="col-sm-8 col-md-8 col-8">
                    <a class="" data-toggle="collapse" href="#collapseExample<?php echo $s;?>"role="button" aria-expanded="false" aria-controls="collapseExample<?php echo $s;?>" style="text-decoration:none;margin-left: 20px; font-size:16px; color:black;">
                      <b style="margin-left: 20px;"><?php echo $l->caType; ?></b>
                    </a>
                  </div>
                  <div class="col-sm-4 col-md-4 col-4">
                    <b><?php echo number_format($vspa+$vs2pa, 2); $tvspa += $vspa+$vs2pa; ?></b>
                  </div>
                </div>
                <div class="collapse" id="collapseExample<?php echo $s;?>" style="margin-left: 60px; font-size:13px;">
                  <?php 
                  $tpar = 0;
                //   echo '<pre>';print_r($particular);
                  foreach($particular as $p){
                  if(isset($_GET['search']))
                    {
                    $report = $_GET['reports'];
                        //var_dump($data['report']); exit();
                    if($report == 'dailyReports')
                      {
                      $amnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          child_atype.caid,
                                          child_atype.chType,
                                          child_atype.chBalance,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('voucher_particular.caid',$p->caid)
                                ->where('vuDate >=', $sdate)
                                ->where('vuDate <=', $edate)
                                ->where('voucher_particular.catype','L')
                                ->get()
                                ->row();
                      }
                    else if($report == 'monthlyReports')
                      {
                      $amnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          child_atype.caid,
                                          child_atype.chType,
                                          child_atype.chBalance,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('voucher_particular.caid',$p->caid)
                                ->where('MONTH(vuDate)', $month)
                                ->where('YEAR(vuDate)', $year)
                                ->where('voucher_particular.catype','L')
                                ->get()
                                ->row();
                      }
                    else if($report == 'yearlyReports')
                      {
                      $amnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          child_atype.caid,
                                          child_atype.chType,
                                          child_atype.chBalance,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('voucher_particular.caid',$p->caid)
                                ->where('voucher_particular.catype','L')
                                ->where('YEAR(vuDate)',$year)
                                ->get()
                                ->row();
                    //   $damnt = $this->db->select("
                    //                       voucher_particular.cAmount,
                    //                       voucher_particular.dAmount,
                    //                       child_atype.caid,
                    //                       child_atype.chType,
                    //                       child_atype.chBalance,
                    //                       vaucher.vuDate")
                    //             ->from('voucher_particular')
                    //             ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                    //             ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                    //             ->where('voucher_particular.caid',$p->caid)
                    //             ->where('YEAR(vuDate)',$year)
                    //             ->where('voucher_particular.catype','L')
                    //             ->get()
                    //             ->result();
                                
                      }
                    }
                  else
                    {
                    $amnt = $this->db->select("
                                          SUM(voucher_particular.cAmount) as ctotal,
                                          SUM(voucher_particular.dAmount) as dtotal,
                                          child_atype.caid,
                                          child_atype.chType,
                                          child_atype.chBalance,
                                          vaucher.vuDate")
                                ->from('voucher_particular')
                                ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                ->where('voucher_particular.caid',$p->caid)
                                ->where('voucher_particular.catype','L')
                                ->get()
                                ->row();  
                    }
                  
                  if($head['catid'] == 1 || $head['catid'] == 5)
                    {
                    //var_dump($amnt); exit();
                    if($amnt)
                      {
                      if($p->chType == 1)
                        {
                        $vcpa = (($amnt->dtotal+$p->chBalance)-$amnt->ctotal);
                        }
                      else
                        {
                        $vcpa = ($amnt->dtotal-($p->chBalance+$amnt->ctotal));
                        }
                      }
                    else
                      {
                      $vcpa = 0;
                      }
                    }
                  if($head['catid'] == 3 || $head['catid'] == 4 || $head['catid'] == 2)
                    {
                    if($amnt)
                      {
                      if($p->chType == 2)
                        {
                        $vcpa = (($amnt->ctotal+$p->chBalance)-$amnt->dtotal);
                        }
                      else
                        {
                        $vcpa = ($amnt->ctotal-($p->chBalance+$amnt->dtotal));
                        }
                      }
                    else
                      {
                      $vcpa = 0;
                      }
                    }
                  ?>
                  <div class="row">
                    <div class="col-sm-6 col-md-6 col-6 ledger" style="margin-left: 60px;"><?php echo $p->cadetails; ?></div>
                    <div class="col-sm-4 col-md-4 col-4" style="margin-left: 50px;"><?php echo number_format($vcpa, 2);$tpar += $vcpa; ?>
                    <!--<?php $caddfd = 0; foreach ($damnt as $value){ ?>-->
                    <!--<?php echo number_format($value->dAmount, 2); $caddfd += $value->dAmount;  ?><br>-->
                    <!--<?php } ?>-->
                    <!--<?php echo $caddfd; ?>-->
                    </div>
                  </div>
                  <?php } $s++; ?>
                </div>
                <?php }} 
            ?>
  </div><hr>
        <div class="row">
          <div class="col-sm-8 col-md-8 col-8 text-right">
            <b><?php echo 'Total '.$head['catName']; ?></b>
          </div>
          <div class="col-sm-4 col-md-4 col-4 text-center">
            <b><?php echo number_format($tma, 2); ?></b>
          </div>
        </div>
        <?php } ?><hr>
        
        <?php 
        
        if(isset($_GET['search']))
          {
          $report = $_GET['reports'];
              //var_dump($data['report']); exit();
          if($report == 'dailyReports')
            {
            $assets = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('vuDate >=', $sdate)
                        ->where('vuDate <=', $edate)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $asse2ts = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('vuDate >=', $sdate)
                        ->where('vuDate <=', $edate)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $asse3ts = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('vuDate >=', $sdate)
                        ->where('vuDate <=', $edate)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
            }
          else if($report == 'monthlyReports')
            {
            $assets = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('MONTH(vuDate)', $month)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $asse2ts = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('MONTH(vuDate)', $month)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $asse3ts = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('MONTH(vuDate)', $month)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
            }
          else if($report == 'yearlyReports')
            {
            $assets = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $asse2ts = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $asse3ts = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
            }
          }
        else
          {
          $assets = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $asse2ts = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $asse3ts = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',1)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
          }
          if($assets)
            {
            if($assets->chType == 1)
              {
              $vapa = (($assets->dtotal+$assets->chBalance)-$assets->ctotal);
              }
            else
              {
              $vapa = ($assets->dtotal-($assets->ctotal+$assets->chBalance));
              }
            }
          else
            {
            $vapa = 0;
            }
          if($asse2ts)
            {
            $va2pa = ($asse2ts->dtotal-$asse2ts->ctotal);
            }
          else
            {
            $va2pa = 0;
            }
          if($asse3ts)
            {
            $va3pa = ($asse3ts->dtotal-$asse3ts->ctotal);
            }
          else
            {
            $va3pa = 0;
            }
            
        if(isset($_GET['search']))
          {
          $report = $_GET['reports'];
              //var_dump($data['report']); exit();
          if($report == 'dailyReports')
            {
            $liability = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('vuDate >=', $sdate)
                        ->where('vuDate <=', $edate)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $liabili2ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('vuDate >=', $sdate)
                        ->where('vuDate <=', $edate)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $liabili3ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('vuDate >=', $sdate)
                        ->where('vuDate <=', $edate)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
            }
          else if($report == 'monthlyReports')
            {
            $liability = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('MONTH(vuDate)', $month)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $liabili2ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('MONTH(vuDate)', $month)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $liabili3ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('MONTH(vuDate)', $month)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
            }
          else if($report == 'yearlyReports')
            {
            $liability = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $liabili2ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $liabili3ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
            }
          }
        else
          {
          $liability = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $liabili2ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $liabili3ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',2)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
          }
          if($liability)
            {
            if($liability->chType == 1)
              {
              $vlpa = (($liability->ctotal+$liability->chBalance)-$liability->dtotal);
              }
            else
              {
              $vlpa = ($liability->ctotal-($liability->dtotal+$liability->chBalance));
              }
            }
          else
            {
            $vlpa = 0;
            }
          if($liabili2ty)
            {
            $vl2pa = ($liabili2ty->ctotal-$liabili2ty->dtotal);
            }
          else
            {
            $vl2pa = 0;
            }
          if($liabili3ty)
            {
            $vl3pa = ($liabili3ty->ctotal-$liabili3ty->dtotal);
            }
          else
            {
            $vl3pa = 0;
            }
        
        if(isset($_GET['search']))
          {
          $report = $_GET['reports'];
              //var_dump($data['report']); exit();
          if($report == 'dailyReports')
            {
            $equity = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('vuDate >=', $sdate)
                        ->where('vuDate <=', $edate)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $equi2ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('vuDate >=', $sdate)
                        ->where('vuDate <=', $edate)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $equi3ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('vuDate >=', $sdate)
                        ->where('vuDate <=', $edate)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
            }
          else if($report == 'monthlyReports')
            {
            $equity = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('MONTH(vuDate)', $month)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $equi2ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('MONTH(vuDate)', $month)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $equi3ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('MONTH(vuDate)', $month)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
            }
          else if($report == 'yearlyReports')
            {
            $equity = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $equi2ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $equi3ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('YEAR(vuDate)', $year)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
            }
          }
        else
          {
          $equity = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  child_atype.caid,
                                  child_atype.chType,
                                  child_atype.chBalance,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('voucher_particular.catype','L')
                        ->get()
                        ->row();
    
            $equi2ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  sub_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('voucher_particular.catype','G')
                        ->get()
                        ->row();
    
            $equi3ty = $this->db->select("
                                  SUM(voucher_particular.cAmount) as ctotal,
                                  SUM(voucher_particular.dAmount) as dtotal,
                                  major_atype.matid,
                                  vaucher.vuDate")
                        ->from('voucher_particular')
                        ->join('major_atype','major_atype.matid = voucher_particular.caid','left')
                        ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                        ->where('catid',3)
                        ->where('voucher_particular.catype','M')
                        ->get()
                        ->row();
          }
          if($equity)
            {
            if($equity->chType == 1)
              {
              $vepa = (($equity->ctotal+$equity->chBalance)-$equity->dtotal);
              }
            else
              {
              $vepa = ($equity->ctotal-($equity->dtotal+$equity->chBalance));
              }
            }
          else
            {
            $vepa = 0;
            }
          if($equi2ty)
            {
            $ve2pa = ($equi2ty->ctotal-$equi2ty->dtotal);
            }
          else
            {
            $ve2pa = 0;
            }
          if($equi3ty)
            {
            $ve3pa = ($equi3ty->ctotal-$equi3ty->dtotal);
            }
          else
            {
            $ve3pa = 0;
            }

        ?>
        <div class="row">
          <div class="col-sm-8 col-md-8 col-8">
            <b><?php echo 'Total Liability & Equity'; ?></b>
          </div>
          <div class="col-sm-4 col-md-4 col-4 text-center"><b><?php echo number_format(($vlpa+$vl2pa+$vl3pa+$vepa+$ve2pa+$ve3pa), 2); ?></b></div>
        </div>
                    
                    <div class="row">
                      <div class="col-sm-8 col-md-8 col-8">
                        <b><?php echo 'Suspense Account'; ?></b>
                      </div>
                      <div class="col-sm-4 col-md-4 col-4 text-center"><b>
                        <?php echo number_format((($vapa+$va2pa+$va3pa)-($vlpa+$vl2pa+$vl3pa+$vepa+$ve2pa+$ve3pa)), 2); ?>
                        </b></div>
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
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>

    <script type="text/javascript">
      $(document).ready(function(){
        $('#daily').click(function(){
          $('#dreports').removeAttr('class', 'd-none');
          $('#mreports').attr('class', 'd-none');
          $('#yreports').attr('class', 'd-none');

          $('#sdate').attr('required', 'required');
          $('#edate').attr('required', 'required');

          $('#month').removeAttr('required', 'required');
          $('#year').removeAttr('required', 'required');

          $('#ryear').removeAttr('required', 'required');
          });

        $('#monthly').click(function(){
          $('#mreports').removeAttr('class', 'd-none');
          $('#dreports').attr('class', 'd-none');
          $('#yreports').attr('class', 'd-none');

          $('#sdate').removeAttr('required', 'required');
          $('#edate').removeAttr('required', 'required');
            
          $('#month').attr('required', 'required');
          $('#year').attr('required', 'required');
          
          $('#ryear').removeAttr('required', 'required');
          });

        $('#yearly').click(function(){
          $('#yreports').removeAttr('class', 'd-none');
          $('#dreports').attr('class', 'd-none');
          $('#mreports').attr('class', 'd-none');
            
          $('#sdate').removeAttr('required', 'required');
          $('#edate').removeAttr('required', 'required');
            
          $('#month').removeAttr('required', 'required');
          $('#year').removeAttr('required', 'required');
          
          $('#ryear').attr('required', 'required');
          });
        });
    </script>