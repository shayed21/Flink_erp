<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Trial Balance</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Trial Balance</li>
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
                <h3 class="card-title p-3">Trial Balance List</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>trailBalance" method="get">
                    <div class="col-md-12 col-sm-12 col-12">
                      <div class="form-group">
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
                      <div class="col-sm-10 col-md-10 col-10" style="text-align:center;">
                        <div class="col-sm-12 col-md-12 col-12">
                          <h3><b><?php echo $company->com_name; ?></b></h3>
                        </div>
                        <div class="col-sm-12 col-md-12 col-12">
                          <b><?php echo $company->com_address; ?></b>
                        </div>
                        <div class="col-sm-12 col-md-12 col-12">
                          <h3><b>Trial Balance</b></h3>
                        </div>
                      </div>
                    </div>

                    <?php if(isset($_GET['search'])) { ?>
                    <?php if ($report == 'dailyReports'){ ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Trial Balance Reports in : <?php echo date('d-m-Y', strtotime($sdate)).' - '.date('d-m-Y', strtotime($edate)); ?></b></h3>
                    </div>
                    <?php } else if ($report == 'monthlyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Trial Balance Reports in : <?php echo $name.' '.$year; ?></b></h3>
                    </div>
                    <?php } else if ($report == 'yearlyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Trial Balance Reports in : <?php echo $year; ?></b></h3>
                    </div>
                    <?php } else { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Trial Balance Reports</b></h3>
                    </div>
                    <?php } } ?><br>

                    <div class="col-md-12 col-sm-12 col-12">
                      <!-- <div class="row" style="font-size: 18px;">
                        <div class="col-sm-6 col-md-6 col-6">
                          <b>Description</b>
                        </div>
                        <div class="col-sm-3 col-md-3 col-3 text-center">
                          <b>Debit</b>
                        </div>
                        <div class="col-sm-3 col-md-3 col-3 text-center">
                          <b>Credit</b>
                        </div>
                      </div><hr> -->

                      <table class="table table-bordered">
                        <tbody style="background:#e2e2e2;border:1px solid black;">
                          <tr align=center style="font-weight:700;">
                            <td rowspan="2" colspan="3">Particulars</td>
                            <td rowspan="2">Opening Balance</td>
                            <td colspan="2">Transaction Details</td>
                            <td colspan="2">Closing</td>
                          </tr>
                          <tr align=center style="font-weight:700;">
                            <td>Debit <br>(in BDT)</td>
                            <td>Credit <br>(in BDT)</td>
                            <td>Debit <br>(in BDT)</td>
                            <td>Credit <br>(in BDT)</td>
                          </tr>
                        </tbody>
                        <tbody style="border-bottom:1px solid black;">
                      
                        <?php 
                        $tca = 0;
                        $tda = 0;
                        $tcca = 0;
                        $tdca = 0;
                        foreach($matype as $value){
                          $subatype = $this->db->select("*")
                                            ->from('sub_atype')
                                            ->where('matid',$value['matid'])
                                            ->where('status','Active')
                                            ->get()
                                            ->result();
                    
                          if(isset($_GET['search']))
                            {
                            $report = $_GET['reports'];
                            $data['report'] = $report;
                              //var_dump($data['report']); exit();
                            if($report == 'dailyReports')
                              {
                              $ptsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','L')
                                            ->where('vuDate <', $sdate)
                                            ->get()
                                            ->row();
                              $pts2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','G')
                                            ->where('vuDate <', $sdate)
                                            ->get()
                                            ->row();
                              $pts3ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$value['matid'])
                                            ->where('voucher_particular.catype','M')
                                            ->where('vuDate <', $sdate)
                                            ->get()
                                            ->row();
                                            
                                            
                              $tsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','L')
                                            ->where('vuDate >=', $sdate)
                                            ->where('vuDate <=', $edate)
                                            ->get()
                                            ->row();
                              $ts2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','G')
                                            ->where('vuDate >=', $sdate)
                                            ->where('vuDate <=', $edate)
                                            ->get()
                                            ->row();
                              $ts3ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$value['matid'])
                                            ->where('voucher_particular.catype','M')
                                            ->where('vuDate >=', $sdate)
                                            ->where('vuDate <=', $edate)
                                            ->get()
                                            ->row();
                              }
                            else if($report == 'monthlyReports')
                              {
                              $ptsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','L')
                                            ->where('MONTH(vuDate) <',$month)
                                            ->where('YEAR(vuDate) <=',$year)
                                            ->get()
                                            ->row();
                              $pts2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','G')
                                            ->where('MONTH(vuDate) <',$month)
                                            ->where('YEAR(vuDate) <=',$year)
                                            ->get()
                                            ->row();
                              $pts3ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$value['matid'])
                                            ->where('voucher_particular.catype','M')
                                            ->where('MONTH(vuDate) <',$month)
                                            ->where('YEAR(vuDate) <=',$year)
                                            ->get()
                                            ->row();
                              
                              
                              $tsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','L')
                                            ->where('MONTH(vuDate)',$month)
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              $ts2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','G')
                                            ->where('MONTH(vuDate)',$month)
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              $ts3ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$value['matid'])
                                            ->where('voucher_particular.catype','M')
                                            ->where('MONTH(vuDate)',$month)
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              }
                            else if($report == 'yearlyReports')
                              {
                              $ptsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','L')
                                            ->where('YEAR(vuDate) <',$year)
                                            ->get()
                                            ->row();
                              $pts2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','G')
                                            ->where('YEAR(vuDate) <',$year)
                                            ->get()
                                            ->row();
                              $pts3ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$value['matid'])
                                            ->where('voucher_particular.catype','M')
                                            ->where('YEAR(vuDate) <',$year)
                                            ->get()
                                            ->row();
                                            
                              $tsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','L')
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              $ts2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','G')
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              $ts3ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$value['matid'])
                                            ->where('voucher_particular.catype','M')
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              }
                            
                            if($ptsta)
                            {
                            $pvc1pa = $ptsta->ctotal;
                            $pvd1pa = $ptsta->dtotal;
                            }
                          else
                            {
                            $pvc1pa = 0;
                            $pvd1pa = 0;
                            }
                          if($pts2ta)
                            {
                            $pvc2pa = $pts2ta->ctotal;
                            $pvd2pa = $pts2ta->dtotal;
                            }
                          else
                            {
                            $pvc2pa = 0;
                            $pvd2pa = 0;
                            }
                          if($pts3ta)
                            {
                            $pvc3pa = $pts3ta->ctotal;
                            $pvd3pa = $pts3ta->dtotal;
                            }
                          else
                            {
                              $pvc3pa = 0;
                              $pvd3pa = 0;
                              }
                            $pvcpa = $pvc1pa+$pvc2pa+$pvc3pa;
                            $pvdpa = $pvd1pa+$pvd2pa+$pvd3pa;
                            }
                          else
                            {
                            $tsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','L')
                                            ->get()
                                            ->row();
                            $ts2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('matid',$value['matid'])
                                            ->where('voucher_particular.catype','G')
                                            ->get()
                                            ->row();
                            $ts3ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.caid',$value['matid'])
                                            ->where('voucher_particular.catype','M')
                                            ->get()
                                            ->row();
                            
                            $pvcpa = 0;
                            $pvdpa = 0;
                            }
                            
                          if($tsta)
                            {
                            $vc1pa = $tsta->ctotal;
                            $vd1pa = $tsta->dtotal;
                            }
                          else
                            {
                            $vc1pa = 0;
                            $vd1pa = 0;
                            }
                          if($ts2ta)
                            {
                            $vc2pa = $ts2ta->ctotal;
                            $vd2pa = $ts2ta->dtotal;
                            }
                          else
                            {
                            $vc2pa = 0;
                            $vd2pa = 0;
                            }
                          if($ts3ta)
                            {
                            $vc3pa = $ts3ta->ctotal;
                            $vd3pa = $ts3ta->dtotal;
                            }
                          else
                            {
                            $vc3pa = 0;
                            $vd3pa = 0;
                            }
                          $vcpa = $vc1pa+$vc2pa+$vc3pa;
                          $vdpa = $vd1pa+$vd2pa+$vd3pa;
                        ?>
                          <tr class="<?php if($vdpa-$vcpa == 0){ ?> d-none <?php } ?>" style="border: 3px solid #827a7a;">
                            <td colspan="8" ><b><?php echo $value['scaType']; ?></b></td>
                          </tr>
                          <?php 
                          $bal = 0;
                          $str = '';
                          foreach($subatype as $svalue){
                          $childatype = $this->db->select("*")
                                            ->from('child_atype')
                                            ->where('satid',$svalue->satid)
                                            ->where('status','Active')
                                            ->get()
                                            ->result();
                          if(isset($_GET['search']))
                            {
                            $report = $_GET['reports'];
                            $data['report'] = $report;
                              //var_dump($data['report']); exit();
                            if($report == 'dailyReports')
                              {
                              $ptssta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('satid',$svalue->satid)
                                            ->where('voucher_particular.catype','L')
                                            ->where('vuDate <', $sdate)
                                            ->get()
                                            ->row();
                              $ptss2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$svalue->satid)
                                            ->where('voucher_particular.catype','G')
                                            ->where('vuDate <', $sdate)
                                            ->get()
                                            ->row();
                                            
                              $tssta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('satid',$svalue->satid)
                                            ->where('voucher_particular.catype','L')
                                            ->where('vuDate >=', $sdate)
                                            ->where('vuDate <=', $edate)
                                            ->get()
                                            ->row();
                              $tss2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$svalue->satid)
                                            ->where('voucher_particular.catype','G')
                                            ->where('vuDate >=', $sdate)
                                            ->where('vuDate <=', $edate)
                                            ->get()
                                            ->row();
                              }
                            else if($report == 'monthlyReports')
                              {
                              $ptssta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.catype','L')
                                            ->where('satid',$svalue->satid)
                                            ->where('MONTH(vuDate) <',$month)
                                            ->where('YEAR(vuDate) <=',$year)
                                            ->get()
                                            ->row();
                              $ptss2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$svalue->satid)
                                            ->where('voucher_particular.catype','G')
                                            ->where('MONTH(vuDate) <',$month)
                                            ->where('YEAR(vuDate) <=',$year)
                                            ->get()
                                            ->row();
                                            
                              $tssta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.catype','L')
                                            ->where('satid',$svalue->satid)
                                            ->where('MONTH(vuDate)',$month)
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              $tss2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$svalue->satid)
                                            ->where('voucher_particular.catype','G')
                                            ->where('MONTH(vuDate)',$month)
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              }
                            else if($report == 'yearlyReports')
                              {
                              $ptssta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.catype','L')
                                            ->where('satid',$svalue->satid)
                                            ->where('YEAR(vuDate) <',$year)
                                            ->get()
                                            ->row();
                              $ptss2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$svalue->satid)
                                            ->where('voucher_particular.catype','G')
                                            ->where('YEAR(vuDate) <',$year)
                                            ->get()
                                            ->row();
                                            
                              $tssta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('voucher_particular.catype','L')
                                            ->where('satid',$svalue->satid)
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              $tss2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$svalue->satid)
                                            ->where('voucher_particular.catype','G')
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              }
                            if($ptssta)
                            {
                            $pvsc1pa = $ptssta->ctotal;
                            $pvsd1pa = $ptssta->dtotal;
                            }
                          else
                            {
                            $pvsc1pa = 0;
                            $pvsd1pa = 0;
                            }
                          if($ptss2ta)
                            {
                            $pvsc2pa = $ptss2ta->ctotal;
                            $pvsd2pa = $ptss2ta->dtotal;
                            }
                          else
                            {
                            $pvsc2pa = 0;
                            $pvsd2pa = 0;
                            }
                          
                          $pvscpa = $pvsc1pa+$pvsc2pa;
                          $pvsdpa = $pvsd1pa+$pvsd2pa;
                            }
                          else
                            {
                            $tssta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,child_atype.caid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('child_atype','child_atype.caid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('satid',$svalue->satid)
                                            ->where('voucher_particular.catype','L')
                                            ->get()
                                            ->row();
                            $tss2ta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,sub_atype.satid,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('sub_atype','sub_atype.satid = voucher_particular.caid','left')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$svalue->satid)
                                            ->where('voucher_particular.catype','G')
                                            ->get()
                                            ->row();
                            $pvscpa = 0;
                            $pvsdpa = 0;
                            }
                            
                          if($tssta)
                            {
                            $vsc1pa = $tssta->ctotal;
                            $vsd1pa = $tssta->dtotal;
                            }
                          else
                            {
                            $vsc1pa = 0;
                            $vsd1pa = 0;
                            }
                          if($tss2ta)
                            {
                            $vsc2pa = $tss2ta->ctotal;
                            $vsd2pa = $tss2ta->dtotal;
                            }
                          else
                            {
                            $vsc2pa = 0;
                            $vsd2pa = 0;
                            }
                          
                          $vscpa = $vsc1pa+$vsc2pa;
                          $vsdpa = $vsd1pa+$vsd2pa;
                          ?>
                          <!--Sub-atype row-->
                          <tr class="<?php if($vsdpa-$vscpa == 0){ ?>d-none <?php } ?>" style="border: 3px solid #827a7a;" >
                            <td style="width:5%;"></td>
                            <td colspan="7" ><?php echo $svalue->caType; ?></td>
                          </tr>
                          <?php foreach($childatype as $cvalue){
                          if(isset($_GET['search']))
                            {
                            $report = $_GET['reports'];
                            $data['report'] = $report;
                              //var_dump($data['report']); exit();
                            if($report == 'dailyReports')
                              {
                              $ptcsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$cvalue->caid)
                                            ->where('voucher_particular.catype','L')
                                            ->where('vuDate <', $sdate)
                                            ->get()
                                            ->row();
                                            
                              $tcsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$cvalue->caid)
                                            ->where('voucher_particular.catype','L')
                                            ->where('vuDate >=', $sdate)
                                            ->where('vuDate <=', $edate)
                                            ->get()
                                            ->row();
                              }
                            else if($report == 'monthlyReports')
                              {
                              $ptcsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$cvalue->caid)
                                            ->where('voucher_particular.catype','L')
                                            ->where('MONTH(vuDate) <',$month)
                                            ->where('YEAR(vuDate) <=',$year)
                                            ->get()
                                            ->row();
                                            
                              $opBal = $this->db->select('chBalance, chType')
                                                 ->from('child_atype')
                                                 ->where('caid', $cvalue->caid)
                                                 ->get()
                                                 ->row();
                              
                              $tcsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$cvalue->caid)
                                            ->where('voucher_particular.catype','L')
                                            ->where('MONTH(vuDate)',$month)
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              }
                            else if($report == 'yearlyReports')
                              {
                              $ptcsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$cvalue->caid)
                                            ->where('voucher_particular.catype','L')
                                            ->where('YEAR(vuDate) <',$year)
                                            ->get()
                                            ->row();
                               $opBal = $this->db->select('chBalance, chType')
                                                 ->from('child_atype')
                                                 ->where('caid', $cvalue->caid)
                                                 ->get()
                                                 ->row();
                                // echo '<pre>';print_r($opBal);
                                            
                              $tcsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$cvalue->caid)
                                            ->where('voucher_particular.catype','L')
                                            ->where('YEAR(vuDate)',$year)
                                            ->get()
                                            ->row();
                              }
                            if($ptcsta)
                            {
                                $opType = $opBal->chType;
                                if($opType == 1){
                                    $str = 'Dr';
                                }elseif($opType == 2){
                                    $str = 'Cr';
                                }else{
                                    $str = '';
                                }
                                $bal = $opBal->chBalance;
                            }
                            else{
                                $opType = 0;
                                $bal = 0;
                            }
                            if($ptcsta)
                            {
                            $pvccpa = $ptcsta->ctotal;
                            $pvcdpa = $ptcsta->dtotal;
                            }
                          else
                            {
                            $pvccpa = 0;
                            $pvcdpa = 0;
                            }
                            }
                          else
                            {
                            $tcsta = $this->db->select("SUM(voucher_particular.cAmount) as ctotal,SUM(voucher_particular.dAmount) as dtotal,vaucher.vuDate")
                                            ->from('voucher_particular')
                                            ->join('vaucher','vaucher.vuid = voucher_particular.vuid','left')
                                            ->where('caid',$cvalue->caid)
                                            ->where('voucher_particular.catype','L')
                                            ->get()
                                            ->row();
                            $pvccpa = 0;
                            $pvcdpa = 0;
                            }
                            
                          if($tcsta)
                            {
                            $vccpa = $tcsta->ctotal;
                            $vcdpa = $tcsta->dtotal;
                            }
                          else
                            {
                            $vccpa = 0;
                            $vcdpa = 0;
                            }
                          ?>
                          <!--Child-atype row-->
                          <tr class="<?php if($vcdpa-$vccpa == 0){ ?> d-none <?php } ?>" style="border: 3px solid #827a7a;">
                            <td colspan="2"></td>
                            <td ><?php echo $cvalue->cadetails; ?></td>
                            <td align=center>
                              <?php if($value['catid'] == 1 || $value['catid'] == 5){ ?>
                              <?php $tccob = $pvcdpa-$pvccpa; ?>
                              <?php $tdcob = 0; ?>
                              <b><?php echo number_format($bal, 2).' '.$str; ?></b> <!--Opening balance-->
                              <?php }else{ ?>
                              <?php $tccob = 0; ?>
                              <?php $tdcob = $pvccpa-$pvcdpa; ?>
                              <b><?php echo number_format($bal, 2).' '.$str; ?></b>
                              <?php } ?>
                            </td>
                            <td align=center><?php echo number_format($vcdpa, 2); ?></td>
                            <td align=center><?php echo number_format($vccpa, 2); ?></td>
                            <td align=center><?php if($vcdpa > $vccpa){ ?><?php echo number_format(($vcdpa-$vccpa)+$tccob, 2); ?><?php }else{ ?><?php echo number_format(0, 2); ?><?php } ?></td>
                            <td align=center><?php if($vcdpa < $vccpa){ ?><?php echo number_format(($vccpa-$vcdpa)+$tdcob, 2); ?><?php }else{ ?><?php echo number_format(0, 2); ?><?php } ?></td>
                          </tr>
                          <?php } ?>
                          <tr class="<?php if($vsdpa-$vscpa == 0){ ?> d-none <?php } ?>" style="border: 3px solid #827a7a;" >
                            <?php if($vsdpa == $vsd2pa && $vscpa == $vsc2pa){ ?>
                            <td colspan="2" ></td>
                            <td><?php echo $svalue->caType; ?></td>
                            <?php } else { ?>
                            <td colspan="3" align="right" >Sub Total</td>
                            <?php } ?>
                            <td align=center>
                              <?php if($value['catid'] == 1 || $value['catid'] == 5){ ?>
                              <?php $tcsob = $pvsdpa-$pvscpa; ?>
                              <?php $tdsob = 0; ?>
                              <b><?php echo number_format($tcsob, 2); ?></b>
                              <?php }else{ ?>
                              <?php $tcsob = 0; ?>
                              <?php $tdsob = $pvscpa-$pvsdpa; ?>
                              <b><?php echo number_format($tdsob, 2); ?></b>
                              <?php } ?>
                            </td>
                            <td align=center><?php echo number_format($vsdpa, 2); ?></td>
                            <td align=center><?php echo number_format($vscpa, 2); ?></td>
                            <td align=center><?php if($vsdpa > $vscpa){ ?><?php echo number_format(($vsdpa-$vscpa)+$tdsob, 2); ?><?php }else{ ?><?php echo number_format(0, 2); ?><?php } ?></td>
                            <td align=center><?php if($vsdpa < $vscpa){ ?><?php echo number_format(($vscpa-$vsdpa)+$tdsob, 2); ?><?php }else{ ?><?php echo number_format(0, 2); ?><?php } ?></td>
                          </tr>
                          <?php } ?>
                          <tr class="<?php if($vdpa-$vcpa == 0){ ?> d-none <?php } ?>" style="border: 3px solid #827a7a;" >
                            <?php if($vdpa == $vd3pa && $vcpa == $vc3pa){ ?>
                            <td><?php echo $value['scaType']; ?></td>
                            <?php } else { ?>
                            <td colspan="3" align="right" ><b>Total Amount</b></td>
                            <?php } ?>
                            <td align=center>
                              <?php if($value['catid'] == 1 || $value['catid'] == 5){ ?>
                              <?php $tctob = $pvdpa-$pvcpa; ?>
                              <?php $tdtob = 0; ?>
                              <b><?php echo number_format($tctob, 2); ?></b>
                              <?php }else{ ?>
                              <?php $tctob = 0; ?>
                              <?php $tdtob = $pvcpa-$pvdpa; ?>
                              <b><?php echo number_format($tdtob, 2); ?></b>
                              <?php } ?>
                            </td>
                            <td align=center><b><?php echo number_format($vdpa, 2); $tca += $vdpa; ?></b></td>
                            <td align=center><b><?php echo number_format($vcpa, 2); $tda += $vcpa; ?></b></td>
                            <td align=center><b><?php if($vdpa > $vcpa){ ?><?php echo number_format(($vdpa-$vcpa)+$tctob, 2); $tcca += ($vdpa-$vcpa)+$tctob; ?><?php }else{ ?><?php echo number_format(0, 2); ?><?php } ?></b></td>
                            <td align=center><b><?php if($vdpa < $vcpa){ ?><?php echo number_format(($vcpa-$vdpa)+$tdtob, 2); $tdca += ($vcpa-$vdpa)+$tdtob; ?><?php }else{ ?><?php echo number_format(0, 2); ?><?php } ?></b></td>
                          </tr>
                          <?php } ?>
                        </tbody>
                        <tfoot>
                          <tr style="border: 3px solid #827a7a;">
                            <td colspan="4" align="right"><b>Grang Total Amount</b></td>
                            <td><b><?php echo number_format($tca, 2); ?></b></td>
                            <td><b><?php echo number_format($tda, 2); ?></b></td>
                            <td><b><?php echo number_format($tcca, 2); ?></b></td>
                            <td><b><?php echo number_format($tdca, 2); ?></b></td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>

                    <div class="col-sm-12 col-md-12 col-12">
                      <div class="row" style="margin-top: 30px; text-align: center;">
                        <div class="row">
                          <div class="col-md-3 col-sm-3 col-3">
                            <p style="text-decoration:underline;"><h5><b>Director</b></h5></p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                         
                            <p style="text-decoration:underline;"><h5><b>Group Director</b></h5></p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                         
                            <p style="text-decoration:underline;"><h5><b>General Manager (B D)</b></h5></p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                        
                            <p style="text-decoration:underline;"><h5><b>Signature</b></h5></p>
                          </div>
                          <br><br><br><br>
                
                          <div class="col-md-12 col-sm-12 col-12" style="text-align:center;">                          
                            <p style="text-decoration:underline;"><h5><b>Hon'ble MD Sir</b></h5></p>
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