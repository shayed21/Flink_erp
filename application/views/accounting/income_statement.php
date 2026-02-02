<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

<style>
    .htitle{
        border:3px solid black;
        padding: 5px;
    }
</style>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Profit Loss A/C</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Profit Loss A/C</li>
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
              <div class="card-header d-flex p-0">
                <h3 class="card-title p-3">Profit Loss A/C</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>incomeStatement" method="get">
                    <div class="col-md-12 col-sm-12 col-12">
                      <div class="form-group">
                        <b>
                          <!--<input type="radio" name="reports" value="dailyReports" id="daily" required >&nbsp;&nbsp;Daily Reports&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-->
                          <input type="radio" name="reports" value="monthlyReports" id="monthly" required >&nbsp;&nbsp;Monthly Reports&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="radio" name="reports" value="yearlyReports" id="yearly" required >&nbsp;&nbsp;Yearly Reports
                        </b>
                      </div>

                      <div class="d-none" id="dreports">
                        <div class="row">
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Start Date *</label>
                            <input type="text" class="form-control datepicker" name="sdate" value="<?php echo date('m/d/Y') ?>" id="sdate" required="">
                          </div>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>End Date *</label>
                            <input type="text" class="form-control datepicker" name="edate" value="<?php echo date('m/d/Y') ?>" id="edate" required="">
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
                            <select class="form-control" name="month" id="month" required="">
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
                          <div class="form-group col-md-2 col-sm-2 col-12">
                            <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus"></i>&nbsp;Search</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </form>
                </div><hr>

                <div class="box-body">
                  <div id="print">
                    <div class="row" id="header" style="display: none">
                     <div class="col-sm-12 col-md-12 col-12">
                        <div class="col-sm-12 col-md-12 col-12" style="text-align:center;">
                          <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="width: 50%;">
                        </div>
                      </div>
                    </div>

                    <?php if(isset($_GET['search'])) { ?>
                    <?php if ($report == 'dailyReports'){ ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Accounts Reports in : <?php echo $reportof = $sdate.' - '.$edate; ?></b></h3>
                    </div>
                    <?php } else if ($report == 'monthlyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Accounts Reports in : <?php echo $reportof = $name.' '.$year; ?></b></h3>
                    </div>
                    <?php } else if ($report == 'yearlyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Accounts Reports in : <?php echo $reportof = $year; ?></b></h3>
                    </div>
                    <?php } else { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Accounts Reports</b></h3>
                    </div>
                    <?php } ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Profit/Loss</b></h3>
                    </div><br>
                    <div class="row">
                        <div class="col-md-2 col-sm-2 col-2"></div>
                        <div class="col-md-8 col-sm-8 col-8">
                          <table class="table table-bordered" style="line-height:5px;">
                            <thead>
                              <tr>
                                <th><span style="border:3px solid black;padding:5px;">Particulars</span></th>
                                <th style="width: 30%;"><span style="border:3px solid black;padding:5px;"><?= $reportof;?></span></th>
                              </tr>
                            </thead>
                            
                            <?php
                              $i = 0;
                              $tcia = 0;
                              foreach($product as $value){
                              $i++;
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
                            <tbody>
                              <tr>
                                <th><b>Revenue</b></th>
                                <td style="width: 10%;"><?php echo number_format($revenue, 2); ?></td>
                              </tr>
                              <tr>
                                <td><a data-toggle="collapse" href="#collapseCGSold"role="button" aria-expanded="false" aria-controls="collapseCGSold" style="text-decoration: none; color: black;">Less: Cost of Goods Sold</a></td>
                                <?php $tcofgs = ($cogs); $total = ($ocogs + $pcogs -($tcia) + $ecogs); ?>
                                <td style="width: 10%;"><?php echo number_format($total, 2); ?></td>
                              </tr>
                              
                              <tr class="collapse" id="collapseCGSold" >
                                <td>
                                  <span style="margin-left: 50px;" >Opening Inventory</span>
                                </td>
                                <td style="width: 10%;"><span style="margin-left: -50px;" ><?php echo number_format($ocogs, 2); ?></span></td>
                              </tr>
                              <tr class="collapse" id="collapseCGSold" >
                                <td>
                                  <span style="margin-left: 50px;" >Add: Purchase</span>
                                </td>
                                <td style="width: 10%;"><span style="margin-left: -50px;" ><?php echo number_format($pcogs, 2); ?></span></td>
                              </tr>
                              <!--<tr class="collapse" id="collapseCGSold" >-->
                              <!--  <td>-->
                              <!--    <span style="margin-left: 50px;" >Less: Closing Inventory</span>-->
                              <!--  </td>-->
                              <!--  <td style="width: 10%;"><span style="margin-left: -50px;" ><?php echo number_format($tcia, 2); ?></span></td>-->
                              <!--</tr>-->
                              <!--<tr class="collapse" id="collapseCGSold" >-->
                              <!--  <td>-->
                              <!--    <span style="margin-left: 50px;" >Add: Direct Expense</span>-->
                              <!--  </td>-->
                              <!--  <td style="width: 10%;"><span style="margin-left: -50px;" ><?php echo number_format($ecogs, 2); ?></span></td>-->
                              <!--</tr>-->
                              
                              <tr>
                                <td>
                                  <!--<b><?php if(($revenue - $total) < 0){ echo 'Gross Loss';}else{echo 'Gross Profit';} ?></b>-->
                                  <b>Gross profit/ (loss)</b>
                                </td>
                                <?php
                                    $pl = ($revenue - $total); 
                                    if($pl > 0){
                                ?>
                                <th style="width: 10%;border-top:1px solid black;"><?php echo number_format(($revenue - $total), 2); ?></th>
                                <?php }else{ ?>
                                <th style="width: 10%;border-top:1px solid black;"><?php echo '('.number_format(abs($revenue - $total), 2).')'; ?></th>
                                <?php } ?>
                              </tr>
                              <!--<tr>-->
                              <!--  <td>-->
                              <!--    <a data-toggle="collapse" href="#collapseOIncome"role="button" aria-expanded="false" aria-controls="collapseOIncome" style="text-decoration: none; color: black;">Other income</a>-->
                              <!--  </td>-->
                              <!--  <td style="width: 10%;"><?php echo number_format($oincome, 2); ?></td>-->
                              <!--</tr>-->
                              
                              <?php 
                              $subaccount = $this->db->select("satid,caType,caCode")
                                                    ->from('sub_atype')
                                                    ->where('matid',11)
                                                    ->get()
                                                    ->result();
                              ?>
                              <?php foreach($subaccount as $savalue){ 
                              if(isset($_GET['search']))
                                {
                                $report = $_GET['reports'];
                                    //var_dump($data['report']); exit();
                                if($report == 'dailyReports')
                                  {
                                  $samnt = $this->db->select("
                                                      SUM(voucher_particular.cAmount) as ctotal,
                                                      SUM(voucher_particular.dAmount) as dtotal,
                                                      vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$savalue->satid)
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
                                                      vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$savalue->satid)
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
                                                      vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$savalue->satid)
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
                                                      vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$savalue->satid)
                                            ->where('voucher_particular.catype','G')
                                            ->get()
                                            ->row();
                                }
                              if($samnt)
                                {
                                $sapa = $samnt->ctotal-$samnt->dtotal;
                                }
                              else
                                {
                                $sapa = 0;
                                }
                              ?>
                              <!--<tr class="collapse" id="collapseOIncome" >-->
                              <!--  <td>-->
                              <!--    <span style="margin-left: 50px;" ><?php echo $savalue->caType; ?></span>-->
                              <!--  </td>-->
                              <!--  <td style="width: 10%;"><span style="margin-left: -50px;" ><?php echo number_format($sapa, 2); ?></span></td>-->
                              <!--</tr>-->
                              <?php } ?>
                              
                              <!--<tr>-->
                              <!--  <td><b>Operating Expenses</b></td>-->
                              <!--  <td style="width: 10%;"></td>-->
                              <!--</tr>-->
                              <tr>
                                <td>
                                  <a data-toggle="collapse" href="#collapseFExpense"role="button" aria-expanded="false" aria-controls="collapseFExpense" style="text-decoration: none; color: black;">Less: Administrative Expenses</a>
                                </td>
                                <td style="width: 10%;"><?php echo number_format($aexpense, 2); ?></td>
                              </tr>
                              <?php 
                              $oeaccount = $this->db->select("caid,cadetails")
                                                    ->from('child_atype')
                                                    ->where('satid',28)
                                                    ->get()
                                                    ->result();
                              ?>
                              <?php foreach($oeaccount as $oevalue){ 
                              if(isset($_GET['search']))
                                {
                                $report = $_GET['reports'];
                                    //var_dump($data['report']); exit();
                                if($report == 'dailyReports')
                                  {
                                  $oe1amnt = $this->db->select("
                                                      SUM(voucher_particular.cAmount) as ctotal,
                                                      SUM(voucher_particular.dAmount) as dtotal,
                                                      vaucher.vuDate")
                                                ->from('voucher_particular')
                                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                                ->where('voucher_particular.caid',$oevalue->caid)
                                                ->where('voucher_particular.catype','L')
                                                ->where('vuDate >=', $sdate)
                                                ->where('vuDate <=', $edate)
                                                ->get()
                                                ->row();
                                  }
                                else if($report == 'monthlyReports')
                                  {
                                  $oe1amnt = $this->db->select("
                                                      SUM(voucher_particular.cAmount) as ctotal,
                                                      SUM(voucher_particular.dAmount) as dtotal,
                                                      vaucher.vuDate")
                                                ->from('voucher_particular')
                                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                                ->where('voucher_particular.caid',$oevalue->caid)
                                                ->where('voucher_particular.catype','L')
                                                ->where('MONTH(vuDate)', $month)
                                                ->where('YEAR(vuDate)', $year)
                                                ->get()
                                                ->row();
                                  }
                                else if($report == 'yearlyReports')
                                  {
                                  $oe1amnt = $this->db->select("
                                                      SUM(voucher_particular.cAmount) as ctotal,
                                                      SUM(voucher_particular.dAmount) as dtotal,
                                                      vaucher.vuDate")
                                                ->from('voucher_particular')
                                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                                ->where('voucher_particular.caid',$oevalue->caid)
                                                ->where('voucher_particular.catype','L')
                                                ->where('YEAR(vuDate)', $year)
                                                ->get()
                                                ->row();
                                  }
                                }
                              else
                                {
                                $oe1amnt = $this->db->select("
                                                      SUM(voucher_particular.cAmount) as ctotal,
                                                      SUM(voucher_particular.dAmount) as dtotal,
                                                      vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$oevalue->caid)
                                            ->where('voucher_particular.catype','L')
                                            ->get()
                                            ->row(); 
                                }
                              if($oe1amnt)
                                {
                                $oepa = $oe1amnt->dtotal-$oe1amnt->ctotal;
                                }
                              else
                                {
                                $oepa = 0;
                                }
                              ?>
                              <tr class="collapse" id="collapseFExpense" >
                                <td>
                                  <span style="margin-left: 50px;" ><?php echo $oevalue->cadetails; ?></span>
                                </td>
                                <td style="width: 10%;"><span style="margin-left: -50px;" ><?php echo number_format($oepa, 2); ?></span></td>
                              </tr>
                              <?php } ?>
                              
                              <tr>
                                <td>
                                  <a data-toggle="collapse" href="#collapseSDExpense"role="button" aria-expanded="false" aria-controls="collapseSDExpense" style="text-decoration: none; color: black;">Less: Selling and Distribution Expenses</a>
                                </td>
                                <td style="width: 10%;"><?php echo number_format($sexpense, 2); ?></td>
                              </tr>
                              
                              <?php 
                              $sdeaccount = $this->db->select("caid,cadetails")
                                                    ->from('child_atype')
                                                    ->where('satid',29)
                                                    ->get()
                                                    ->result();
                              ?>
                              <?php foreach($sdeaccount as $oevalue){ 
                              if(isset($_GET['search']))
                                {
                                $report = $_GET['reports'];
                                    //var_dump($data['report']); exit();
                                if($report == 'dailyReports')
                                  {
                                  $oe1amnt = $this->db->select("
                                                      SUM(voucher_particular.cAmount) as ctotal,
                                                      SUM(voucher_particular.dAmount) as dtotal,
                                                      vaucher.vuDate")
                                                ->from('voucher_particular')
                                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                                ->where('voucher_particular.caid',$oevalue->caid)
                                                ->where('voucher_particular.catype','L')
                                                ->where('vuDate >=', $sdate)
                                                ->where('vuDate <=', $edate)
                                                ->get()
                                                ->row();
                                  }
                                else if($report == 'monthlyReports')
                                  {
                                  $oe1amnt = $this->db->select("
                                                      SUM(voucher_particular.cAmount) as ctotal,
                                                      SUM(voucher_particular.dAmount) as dtotal,
                                                      vaucher.vuDate")
                                                ->from('voucher_particular')
                                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                                ->where('voucher_particular.caid',$oevalue->caid)
                                                ->where('voucher_particular.catype','L')
                                                ->where('MONTH(vuDate)', $month)
                                                ->where('YEAR(vuDate)', $year)
                                                ->get()
                                                ->row();
                                  }
                                else if($report == 'yearlyReports')
                                  {
                                  $oe1amnt = $this->db->select("
                                                      SUM(voucher_particular.cAmount) as ctotal,
                                                      SUM(voucher_particular.dAmount) as dtotal,
                                                      vaucher.vuDate")
                                                ->from('voucher_particular')
                                                ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                                ->where('voucher_particular.caid',$oevalue->caid)
                                                ->where('voucher_particular.catype','L')
                                                ->where('YEAR(vuDate)', $year)
                                                ->get()
                                                ->row();
                                  }
                                }
                              else
                                {
                                $oe1amnt = $this->db->select("
                                                      SUM(voucher_particular.cAmount) as ctotal,
                                                      SUM(voucher_particular.dAmount) as dtotal,
                                                      vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$oevalue->caid)
                                            ->where('voucher_particular.catype','L')
                                            ->get()
                                            ->row(); 
                                }
                              if($oe1amnt)
                                {
                                $sdepa = $oe1amnt->dtotal-$oe1amnt->ctotal;
                                }
                              else
                                {
                                $sdepa = 0;
                                }
                              ?>
                              <tr class="collapse" id="collapseSDExpense" >
                                <td>
                                  <span style="margin-left: 50px;" ><?php echo $oevalue->cadetails; ?></span>
                                </td>
                                <td style="width: 10%;"><span style="margin-left: -50px;" ><?php echo number_format($sdepa, 2); ?></span></td>
                              </tr>
                              <?php } ?>
                              
                              <!--<tr>-->
                              <!--  <td></td>-->
                              <!--  <td style="width: 10%;border-top:1px solid black;"><?php echo number_format(($sexpense+$aexpense), 2); ?></td>-->
                              <!--</tr>-->
                              <tr>
                                <td><b>Operating Profit</b></td>
                                <?php $oproft = (($revenue) - ($total+$aexpense + $sexpense)); ?>
                                <!--<?php $oproft = (($revenue + $oincome) - ($total+$aexpense + $sexpense)); ?>-->
                                <th style="width: 10%;border-top:1px solid black;"><?php echo number_format($oproft, 2); ?></th>
                              </tr>
                              <tr>
                                <td>Add: Non-operating income</td>
                                <td style="width: 10%;"><?php echo number_format($fexpense, 2); ?></td>
                              </tr>
                              <tr>
                                <td>Less: Financial Expenses</td>
                                <td style="width: 10%;"><?php echo number_format($fexpense, 2); ?></td>
                              </tr>
                              <!--<tr>-->
                              <!--  <td><a data-toggle="collapse" href="#collapseFExchange"role="button" aria-expanded="false" aria-controls="collapseFExchange" style="text-decoration: none; color: black;">Foreign Exchange <?php $c= 0; if($incgain > $expgain){ ?>Gain<?php } else if($incgain < $expgain){ ?>Loss<?php } else { ?>Gain / Loss<?php } ?></a></td>-->
                              <!--  <td style="width: 10%;"><?php if($incgain > $expgain){ ?><?php echo number_format(($incgain-$expgain), 2); $c = ($incgain-$expgain); ?><?php } else if($incgain < $expgain){ ?><?php echo number_format(($expgain-$incgain), 2); $c = ($incgain-$expgain); ?><?php } else { $c = 0; ?>0.00<?php } ?></td>-->
                              <!--</tr>-->
                              
                              <!--<tr class="collapse" id="collapseFExchange" >-->
                              <!--  <td>-->
                              <!--    <span style="margin-left: 50px;" >Gain</span>-->
                              <!--  </td>-->
                              <!--  <td style="width: 10%;"><span style="margin-left: -50px;" ><?php echo number_format($incgain, 2); ?></span></td>-->
                              <!--</tr>-->
                              <!--<tr class="collapse" id="collapseFExchange">-->
                              <!--  <td>-->
                              <!--    <span style="margin-left: 50px;" >Loss</span>-->
                              <!--  </td>-->
                              <!--  <td style="width: 10%;"><span style="margin-left: -50px;" ><?php echo number_format($expgain, 2); ?></span></td>-->
                              <!--</tr>-->
                              
                              <!--<tr>-->
                              <!--  <td></td>-->
                              <!--  <?php $texp = $fexpense-$c; ?>-->
                              <!--  <td style="width: 10%;border-top:1px solid black;"><?php echo number_format($texp, 2); ?></td>-->
                              <!--</tr>-->
                              <tr>
                                <td><b>Earning Before TAX (EBT)</b></td>
                                <?php $npwtax = ($oproft - $texp); ?>
                                <th style="width: 10%;border-top:1px solid black;"><?php echo number_format($npwtax, 2); ?></th>
                              </tr>
                              <tr>
                                <td>Less: Income TAX Expenses</td>
                                <td style="width: 10%;"><?php echo number_format($inctax, 2); ?></td>
                              </tr>
                              <tr>
                                <td><b>Earning After TAX (EAT)</b></td>
                                <?php $nptax = ($npwtax - $inctax); ?>
                                <td style="width: 10%;border-top:1px solid black;border-bottom:4px solid black;"><?php echo number_format($nptax, 2); ?></td>
                              </tr>
                              <tr>
                                <td></td>
                                <td style="width: 10%;"></td>
                              </tr>
                              <!--<tr>-->
                              <!--  <td><b>Other Comprehensive Income</b></td>-->
                              <!--  <td style="width: 10%;"></td>-->
                              <!--</tr>-->
                              <!--<tr>-->
                              <!--  <td>Revaluation Surplus</td>-->
                              <!--  <td style="width: 10%;"><?php echo number_format($surplus, 2); ?></td>-->
                              <!--</tr>-->
                              <!--<tr>-->
                              <!--  <td>Less: Deferred TAX</td>-->
                              <!--  <td style="width: 10%;"><?php echo number_format($deftax, 2); ?></td>-->
                              <!--</tr>-->
                              <!--<tr>-->
                              <!--  <td></td>-->
                              <!--  <td style="width: 10%;border-top:1px solid black;"><?php echo number_format(($surplus-$deftax), 2); ?></td>-->
                              <!--</tr>-->
                              <!--<tr>-->
                              <!--  <td><a data-toggle="collapse" href="#collapseUExchange"role="button" aria-expanded="false" aria-controls="collapseUExchange" style="text-decoration: none; color: black;">Unrealized <?php $uc= 0; if($unrgain > $unrexp){ ?>Gain<?php } else if($unrgain < $unrexp){ ?>Loss<?php } else { ?>Gain / Loss<?php } ?> on available for sale securities-net</a></td>-->
                              <!--  <td style="width: 10%;"><?php if($unrgain > $unrexp){ ?><?php echo number_format($uc = ($unrgain-$unrexp), 2); ?><?php } else if($unrgain < $unrexp){ ?><?php echo number_format($uc = ($unrgain-$unrexp), 2); ?><?php } else { ?>0.00<?php } ?></td>-->
                              <!--</tr>-->
                              
                              <!--<tr class="collapse" id="collapseUExchange" >-->
                              <!--  <td>-->
                              <!--    <span style="margin-left: 50px;" >Gain</span>-->
                              <!--  </td>-->
                              <!--  <td style="width: 10%;"><span style="margin-left: -50px;" ><?php echo number_format($unrgain, 2); ?></span></td>-->
                              <!--</tr>-->
                              <!--<tr class="collapse" id="collapseUExchange">-->
                              <!--  <td>-->
                              <!--    <span style="margin-left: 50px;" >Loss</span>-->
                              <!--  </td>-->
                              <!--  <td style="width: 10%;"><span style="margin-left: -50px;" ><?php echo number_format($unrexp, 2); ?></span></td>-->
                              <!--</tr>-->
                              <!--<tr>-->
                              <!--  <td></td>-->
                              <!--  <?php $ugta = ($surplus-$deftax)+$uc; ?>-->
                              <!--  <td style="width: 10%;border-top:1px solid black;"><?php echo number_format($ugta, 2); ?></td>-->
                              <!--</tr>-->
                              <!--<tr>-->
                              <!--  <td><b>Total Comprehensive Income</b></td>-->
                              <!--  <th style="width: 10%;border-top:1px solid black;border-bottom:4px solid black;"><?php echo number_format(($nptax+$ugta), 2); ?></th>-->
                              <!--  <input class="d-none" type="text" name=plac value="<?php echo number_format(($nptax+$ugta), 2); ?>">-->
                              <!--</tr>-->
                            </tbody>
                          </table>
                        </div>
                        <div class="col-md-2 col-sm-2 col-2"></div>
                        
                    </div><br><br><br><br>
                    <div class="col-sm-12 col-md-12 col-12">
                      <div class="col-md-12 col-12" style="text-align: center;">
                        <div class="row">
                          <div class="col-md-4 col-sm-4 col-4">
                            <p style="text-decoration:underline;"><h5 style="text-decoration:underline;"><b>General Manager (B D)</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-4 col-4">                         
                            <p style="text-decoration:underline;"><h5 style="text-decoration:underline;"><b>Accounts</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-4 col-4">                         
                            <p style="text-decoration:underline;"><h5 style="text-decoration:underline;"><b>Prepared By</b></h5></p>
                          </div><br><br><br><br>
                          <div class="col-md-6 col-sm-6 col-6">                        
                            <p style="text-decoration:underline;"><h5 style="text-decoration:underline;"><b>Director</b></h5></p>
                          </div>
                          <div class="col-md-6 col-sm-6 col-6">                        
                            <p style="text-decoration:underline;"><h5 style="text-decoration:underline;"><b>Group Director</b></h5></p>
                          </div><br><br><br><br>
                          
                
                          <div class="col-md-12 col-sm-12 col-12" style="text-align:center;">                          
                            <p><h5 style="text-decoration:underline;"><b>Hon'ble MD Sir</b></h5></p>
                          </div>
                        </div>
                    </div>

                  </div><br>
                  <?php } ?>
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