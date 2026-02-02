<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Sale Reports</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Sale Reports</li>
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
                <h3 class="card-title">Sale Reports</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>saleReport" method="get">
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
                          <div class="form-group col-md-2 col-sm-2 col-12">
                            <label>Start Date *</label>
                            <input type="text" class="form-control datepicker" name="sdate" value="<?php echo date('m/d/Y') ?>" id="sdate" required="" >
                          </div>
                          <div class="form-group col-md-2 col-sm-2 col-12">
                            <label>End Date *</label>
                            <input type="text" class="form-control datepicker" name="edate" value="<?php echo date('m/d/Y') ?>" id="edate" required="" >
                          </div>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Sales Method *</label>
                            <select class="form-control select2" name="dsMethod" >
                              <option value="All">All Method</option>
                              <option value="3">Direct Sale</option>
                              <option value="4">Vpp Challan</option>
                              <option value="5">Condition Challan</option>
                              <option value="6">Credit/Due Challan</option>
                            </select>
                          </div>
                          <?php if($_SESSION['all_sale']  == 1){ ?>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Employee *</label>
                            <select class="form-control select2" name="demployee" >
                              <option value="All">All Employee</option>
                              <option value="cro">All CRO</option>
                              <?php foreach($employee as $value){ ?>
                              <option value="<?php echo $value['uid']; ?>"><?php echo $value['name']; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <?php } else{ ?>
                          <input type="hidden" name="demployee" value="<?php echo $_SESSION['uid']; ?>">
                          <?php }  ?>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Status *</label>
                            <select class="form-control select2" name="dstatus" >
                              <option value="All">All</option>
                              <option value="0">Pending</option>
                              <option value="1">Delivered</option>
                            </select>
                          </div>
                          <div class="form-group col-md-2 col-sm-2 col-12">
                            <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                          </div>
                        </div>
                      </div>

                      <div class="d-none" id="mreports">
                        <div class="row">
                          <div class="form-group col-md-2 col-sm-2 col-12">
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
                          <div class="form-group col-md-2 col-sm-2 col-12">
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
                            <label>Select Sales Method *</label>
                            <select class="form-control select2" name="msMethod" >
                              <option value="All">All Method</option>
                              <option value="3">Direct Sale</option>
                              <option value="4">Vpp Challan</option>
                              <option value="5">Condition Challan</option>
                              <option value="6">Credit/Due Challan</option>
                            </select>
                          </div>
                          <?php if($_SESSION['all_sale']  == 1){ ?>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Employee *</label>
                            <select class="form-control select2" name="memployee" >
                              <option value="All">All Employee</option>
                              <option value="cro">All CRO</option>
                              <?php foreach($employee as $value){ ?>
                              <option value="<?php echo $value['uid']; ?>"><?php echo $value['name']; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <?php } else{ ?>
                          <input type="hidden" name="memployee" value="<?php echo $_SESSION['uid']; ?>">
                          <?php }  ?>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Status *</label>
                            <select class="form-control select2" name="mstatus" >
                              <option value="All">All</option>
                              <option value="0">Pending</option>
                              <option value="1">Delivered</option>
                            </select>
                          </div>
                          <div class="form-group col-md-2 col-sm-2 col-12">
                            <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                          </div>
                        </div>
                      </div>

                      <div class="d-none" id="yreports">
                        <div class="row">
                          <div class="form-group col-md-2 col-sm-2 col-12">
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
                            <label>Select Sales Method *</label>
                            <select class="form-control select2" name="ysMethod" >
                              <option value="All">All Method</option>
                              <option value="3">Direct Sale</option>
                              <option value="4">Vpp Challan</option>
                              <option value="5">Condition Challan</option>
                              <option value="6">Credit/Due Challan</option>
                            </select>
                          </div>
                          <?php if($_SESSION['all_sale']  == 1){ ?>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Select Employee *</label>
                            <select class="form-control select2" name="yemployee" >
                              <option value="All">All Employee</option>
                              <option value="cro">All CRO</option>
                              <?php foreach($employee as $value){ ?>
                              <option value="<?php echo $value['uid']; ?>"><?php echo $value['name']; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <?php } else{ ?>
                          <input type="hidden" name="yemployee" value="<?php echo $_SESSION['uid']; ?>">
                          <?php }  ?>
                          <div class="form-group col-md-2 col-sm-2 col-12">
                            <label>Status *</label>
                            <select class="form-control select2" name="ystatus" >
                              <option value="All">All</option>
                              <option value="0">Pending</option>
                              <option value="1">Delivered</option>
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
                
                <?php 
                $eName = 'All';
                $filDate = '';
                    if(isset($_GET['search'])) {
                        $st = '';
                        $empName = '';
                        $met = '';
                        if($status != 'All'){
                            if($status == '0'){
                                $st = 'Pending';
                            }
                            else{
                                $st = 'Delivered';
                            }
                        }
                        if($method != 'All'){
                            if($method == 3){
                                $met = 'Direct Sale';
                            }
                            elseif($method == 4){
                                $met = 'VPP Challan';
                            }
                            elseif($method == 5){
                                $met = 'Condition Challan';
                            }
                            elseif($method == 3){
                                $met = 'Credit/Due Sale';
                            }
                        }
                        if($emp != 'All'){
                            $empName = $this->db->select('name')->from('users')->where('uid', $emp)->get()->row();
                            if($empName){
                                $eName = $empName->name;
                            }else{
                                $eName = 'All';
                            }
                        }else{
                            $eName = 'All';
                        }
                    if($report == 'dailyReports') {
                        $filDate = date('d-m-Y', strtotime($sdate)).' - '.date('d-m-Y', strtotime($edate));
                    }
                    elseif($report == 'monthlyReports') {
                        $filDate = $name.' '.$year;
                    }
                    elseif ($report == 'yearlyReports') {
                        $filDate = $year;
                    }
                    else{
                        $filDate = '';
                    }
                    ?>
                    <?php }
                ?>

                <div class="col-sm-12 col-md-12 col-12">
                  <div id="print">
                      <div class="row" id="header" style="display: none">
                      <div class="col-sm-12 col-md-12 col-12">
                        <div class="col-sm-12 col-md-12 col-12" style="text-align:center;">
                          <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="width: 50%;">
                        </div>
                      </div><br>
                      <div class="col-sm-6 col-md-6 col-6">
                        <span><?= 'Name: '.$eName.' '.$title;?></span>
                      </div>
                      <div class="col-sm-6 col-md-6 col-6" style="text-align:right;">
                        <span><?= 'Date: '.$filDate;?></span>
                      </div>
                    </div>
                    <?php if(isset($_GET['search'])){ ?>
                    <?php if ($report == 'dailyReports'){ ?>
                    <div class="box-header no-print" style="text-align: center;">
                      <h3 class="box-title"><b><?= $eName.'\'s '.$st.' '.$met ?> Reports in : <?php echo date('d-m-Y', strtotime($sdate)).' - '.date('d-m-Y', strtotime($edate)); ?></b></h3>
                    </div>
                    <?php } else if ($report == 'monthlyReports') { ?>
                    <div class="box-header no-print" style="text-align: center;">
                      <h3 class="box-title"><b><?= $eName.'\'s '.$st.' '.$met ?> Reports in : <?php echo $name.' '.$year; ?></b></h3>
                    </div>
                    <?php } else if ($report == 'yearlyReports'){ ?>
                    <div class="box-header no-print" style="text-align: center;">
                      <h3 class="box-title"><b><?= $eName.'\'s '.$st.' '.$met ?> Reports in : <?php echo $year; ?></b></h3>
                    </div>
                    <?php } ?>
                    <?php } ?>
                    <div class="col-md-12 col-sm-12 col-12">
                      <table id="" class="table-bordered" style="border-color:black; text-align:center;">
                        <thead>
                          <tr>
                            <th style="width: 2%;">#SN.</th>
                            <th>Invoice</th>
                            <th>Date</th>
                            <th>Party</th>
                            <th>Delivery Option</th>
                            <th style="width: 20%;">Products</th>
                            <th style="width: 10%;">Quantity</th>
                            <th style="width: 10%;">Unit Price</th>
                            <th style="width: 10%;">Sub-Total</th>
                            <th>Special Discount</th>
                            <th>Delivery Charge</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Method</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 0;
                          $ts = 0;
                          $tas = 0;
                          $td = 0;
                          $tsd = 0;
                          $tdd = 0;
                          $tQ = 0;
                          $tS = 0;
                          $tsp = 0;
                          $totalP = 0;
                          foreach ($sales as $sale){
                          $i++;
                          $c = 0;
                          
                          $sp = $this->db->select('sale_product.*,
                                                products.pName,
                                                products.pCode')
                                        ->from('sale_product')
                                        ->join('products','products.pid = sale_product.pid', 'left')
                                        ->where('said', $sale->said)
                                        ->order_by('sale_product.said','DESC')
                                        ->get()
                                        ->result();
                          $c = count($sp);
                          if($sale->custType == 'G')
                          {
                          $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$sale->custid)->get()->row();
                          if($subaccount)
                            {
                            $pname = $subaccount->caType;
                            }
                          else
                            {
                            $pname = 'N/A';
                            }
                          }
                        else if($sale->custType == 'L')
                          {
                          $chaccount = $this->db->select("cadetails, chMobile")->FROM('child_atype')->where('caid',$sale->custid)->get()->row();
                          if($chaccount)
                            {
                            $pname = $chaccount->cadetails;
                            $pmobile = $chaccount->chMobile;
                            }
                          else
                            {
                            $pname = 'N/A';
                            $pmobile = '';
                            }
                          }
                        else
                          {
                          $pname = 'N/A';
                          }
                        if($sale->courier != '' || $sale->courier != NULL)
                          {
                          $delivery = $sale->courier;
                          }
                        else if($sale->postCode != '' || $sale->postCode != NULL)
                          {
                          $delivery = $sale->postCode;
                          }
                        else
                          {
                          $delivery = '';
                          }
                          ?>
                          <tr>
                            <td><?php echo $i; ?></td>
                            <td><a href="<?php echo site_url().'viewSale/'.$sale->said; ?>" target="_blank"><?php echo $sale->invoice; ?></a></td>
                            <td><?php echo date('j F Y', strtotime($sale->saDate)); ?></td>
                            <td><?php echo $pname.'<br>'.$pmobile; ?></td>
                            <td><?php echo $delivery; ?></td>
                            <td colspan="4">
                              <table class="table-bordered table-striped" >
                                <?php foreach ($sp as $pvalue){
                                if($pvalue->pdiscount > 0)
                                  {
                                  $str = ($pvalue->sprice-(($pvalue->sprice*$pvalue->pdiscount)/100));
                                  }
                                else
                                  {
                                  $str = $pvalue->sprice;
                                  }
                                ?>
                                <tr>
                                  <td style="width: 20%;"><?php echo $pvalue->pName; ?></td>
                                  <td style="width: 10%;"><?php echo $pvalue->quantity; ?></td>
                                  <td style="width: 10%;"><?php echo $str; ?></td>
                                  <td style="width: 10%;"><?php echo $pvalue->tprice; ?></td>
                                </tr>
                                <?php } ?>
                              </table>
                            </td>
                            <td><?php echo number_format($sale->sdisAmount, 2); $tsd += $sale->sdisAmount; ?></td>
                            <td><?php echo number_format($sale->delivery, 2); $tdd += $sale->delivery; ?></td>
                            <td><?php echo number_format(($sale->tAmount - $sale->delivery), 2); $ts += ($sale->tAmount - $sale->delivery); ?></td>
                            <td>
                              <?php
                              if($sale->sstatus == 0)
                                {
                                echo '<span style="color:red;font-weight:bold;">Pending</span>';
                                }
                              else
                                {
                                echo '<span style="color:green;font-weight:bold;">Delivered</span>';
                                }
                              ?>
                            </td>
                            <td>
                              <?php
                              if($sale->sMethod == 1)
                                {
                                echo '<span style="font-weight: bold;">Online / Website Sale</span>';
                                }
                              else if($sale->sMethod == 2)
                                {
                                echo '<span style="font-weight: bold;">Call Sale</span>';
                                }
                              else if($sale->sMethod == 3)
                                {
                                echo '<span style="font-weight: bold;">Direct Sale</span>';
                                }
                              else if($sale->sMethod == 4)
                                {
                                echo '<span style="font-weight: bold;">Vpp Challan</span>';
                                }
                              else if($sale->sMethod == 5)
                                {
                                echo '<span style="font-weight: bold;">Condition Challan</span>';
                                }
                              else
                                {
                                echo '<span style="font-weight: bold;">Credit/Due Challan</span>';
                                }
                              ?>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                        <tfoot>
                          <tr>
                            <th colspan="6" style="text-align:right;">Total Amount</th>
                            <th><?php echo number_format($tQ, 2); ?></th>
                            <th><?php echo number_format($totalP, 2); ?></th>
                            <th><?php echo number_format($tsp, 2); ?></th>
                            <th><?php echo number_format($tsd, 2); ?></th>
                            <th><?php echo number_format($tdd, 2); ?></th>
                            <th><?php echo number_format($ts, 2); ?></th>
                            <th></th>
                            <th></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                    <br><br><br>
                    <div class="row" id="signs" style="display: none">
                      <div class="col-md-12 col-12" style="text-align: center;">
                        <div class="row">
                          <div class="col-md-3 col-sm-3 col-3">
                            <p style="text-decoration:underline;">Director</p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                         
                            <p style="text-decoration:underline;">Group Director</p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                         
                            <p style="text-decoration:underline;">General Manager (B D)</p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                        
                            <p style="text-decoration:underline;"><?= $_SESSION['name'];?></p>
                          </div>
                          <br><br><br><br>
                
                          <div class="col-md-12 col-sm-12 col-12" style="text-align:center;">                          
                            <p style="text-decoration:underline;">Hon'ble MD Sir</p>
                          </div>
                        </div>
                      </div>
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

    <script>
    $(document).ready(function () {
        $('#table1').DataTable( {
            dom: 'Bfrtip',
            buttons: [
                'copy',
                {
                    extend: 'excel',
                    messageTop: null
                },
                {
                    extend: 'print',
                    title: '',
                    messageTop: $('#header').html(),
                    messageBottom: null
                },
                {
                extend: 'colvis',
                collectionLayout: 'fixed columns',
                collectionTitle: 'Column visibility control'
            }
            ],
            responsive: true // Enable responsive design
        } );
    } );
</script>

<!-- Include the necessary CSS and JavaScript files as mentioned in the previous response -->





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