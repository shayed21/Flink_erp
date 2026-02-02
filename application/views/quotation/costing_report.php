<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
  <style>
      hr {
          padding:0;
          margin:0;
          background-color:black;
      }
  </style>
  <style>
    tr.group td {
        background-color: #f2f2f2;
        font-weight: bold;
    }
</style>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Costing Reports</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Costing Reports</li>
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
                <h3 class="card-title">Costing Reports</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>costingReport" method="get">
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
                            <label>Select Product *</label>
                            <select class="form-control select2" name="dproduct" >
                              <option value="All">All Products</option>
                              <?php foreach($products as $value){ ?>
                              <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName']; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Status *</label>
                            <select class="form-control select2" name="dstatus" >
                              <option value="All">All</option>
                              <option value="0">Not approved</option>
                              <option value="1">Approved</option>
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
                            <label>Select Product *</label>
                            <select class="form-control select2" name="mproduct" >
                              <option value="All">All Products</option>
                              <?php foreach($products as $value){ ?>
                              <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName']; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Status *</label>
                            <select class="form-control select2" name="mstatus" >
                              <option value="All">All</option>
                              <option value="0">Not approved</option>
                              <option value="1">Approved</option>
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
                            <label>Select Product *</label>
                            <select class="form-control select2" name="yproduct" >
                              <option value="All">All Products</option>
                              <?php foreach($products as $value){ ?>
                              <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName']; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="form-group col-md-3 col-sm-3 col-12">
                            <label>Status *</label>
                            <select class="form-control select2" name="ystatus" >
                              <option value="All">All</option>
                              <option value="0">Not Approved</option>
                              <option value="1">Approved</option>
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
                $st = '';
                $met = '';
                    if(isset($_GET['search'])) {
                        if($status != 'All'){
                            if($status == '0'){
                                $st = 'Not approved';
                            }
                            else{
                                $st = 'Approved';
                            }
                        }
                        if($product != 'All'){
                            $pName = $this->db->select('pName')->from('products')->where('pid', $product)->get()->row();
                            if($pName){
                                $eName = $pName->pName;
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
                      <div class="col-sm-12 col-md-12 col-12" style="text-align:center;">
                        <h2><?= $eName.' '.$title.': <br>'.$filDate;?></h2>
                      </div>
                    </div><br>
                    <?php if(isset($_GET['search'])){ ?>
                    <?php
                        if ($report == 'dailyReports') {        
                    ?>
                    <div class="box-header no-print" style="text-align: center;">
                      <h3 class="box-title"><b><?= $eName.'\'s '.$st.' Costing'?> Report in :<br> <?php echo date('d-m-Y', strtotime($sdate)).' - '.date('d-m-Y', strtotime($edate)); ?></b></h3>
                    </div>
                    <?php } else if ($report == 'monthlyReports') { ?>
                    <div class="box-header no-print" style="text-align: center;">
                      <h3 class="box-title"><b><?= $eName.'\'s '.$st.' Costing'?> Report in :<br> <?php echo $name.' '.$year; ?></b></h3>
                    </div>
                    <?php } else if ($report == 'yearlyReports') { ?>
                    <div class="box-header no-print" style="text-align: center;">
                      <h3 class="box-title"><b><?= $eName.'\'s '.$st.' Costing'?> Report in :<br> <?php echo $year; ?></b></h3>
                    </div>
                    <?php } ?>
                    <?php } ?>
                    <div class=" table-responsive">
                      <table id="" class="table-bordered" style="border-color:black">
                        <thead>
                          <tr style="text-align:center;">
                            <th style="width: 5%;">#SN.</th>
                            <th>Invoice</th>
                            <th>Date</th>
                            <th>Party</th>
                            <th style="width:20%;">Product</th>
                            <th>Book Size</th>
                            <th>Forma</th>
                            <th>Book Qty</th>
                            <th style="width:20%;">Service</th>
                            <th>Total Amount</th>
                            <th>Per Production Cost</th>
                            <th>Per Forma Cost</th>
                            <th>Sale Price</th>
                            <th>Profit</th>
                            <th>Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 0;
                          $ts = 0;
                          $tpb = 0;
                          $tpf = 0;
                          $tbs = 0;
                          $tprofit = 0;
                          $pmobile = '';
                          foreach ($costing as $value){
                          $i++;
                          $c = 0;
                          
                             $cp = $this->db->select('quotation_service.*,
                                                        products.pName,
                                                        products.pCode,
                                                        service.sName')
                                                ->from('quotation_service')
                                                ->join('service','service.sid = quotation_service.sid', 'left')
                                                ->join('products','products.pid = quotation_service.pid', 'left')
                                                ->where('qutid', $value->qutid)
                                                ->order_by('quotation_service.qutid', 'DESC' )
                                                ->get()
                                                ->result();
                          $c = count($cp);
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
                              $chaccount = $this->db->select("cadetails, chMobile")->FROM('child_atype')->where('caid',$value->custid)->get()->row();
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
                          ?>
                          <tr>
                            <td><?php echo $i; ?></td>
                            <td><a href="<?php echo site_url().'viewQuotation/'.$value->qutid; ?>" target="_blank"><?php echo $value->qinvoice; ?></a></td>
                            <td><?php echo date('j F Y', strtotime($value->qutDate)); ?></td>
                            <td><?php echo $pname.'<br>'.$pmobile; ?></td>
                            <td><?php echo $value->pName; ?></td>
                            <td><?php echo $value->bsName; ?></td>
                            <td><?php echo $value->fSize; ?></td>
                            <td><?php echo $value->bQuantity; ?></td>
                            <td>
                                <?php 
                                    foreach($cp as $c){
                                        echo '<span>'.$c->sName.'</span><hr style="padding:0;margin:0;">';
                                    } 
                                ?>
                            </td>
                            <td><?php echo number_format($value->tAmount, 2); $ts += $value->tAmount; ?></td>
                            <td><?php echo number_format(($value->tAmount/$value->bQuantity), 2); $tpb += ($value->tAmount/$value->bQuantity); ?></td>
                            <td><?php echo number_format(($value->tAmount/$value->fSize), 2); $tpf += ($value->tAmount/$value->fSize); ?></td>
                            <td><?php echo number_format(($value->nAmount/$value->bQuantity), 2); $tbs += ($value->nAmount/$value->bQuantity); ?></td>
                            <td><?php echo number_format((($value->nAmount/$value->bQuantity)-($value->tAmount/$value->bQuantity)), 2); $tprofit += (($value->nAmount/$value->bQuantity)-($value->tAmount/$value->bQuantity)); ?></td>
                            <td>
                                <?php
                                    if($value->status == 0){
                                        echo '<span style="color:red;font-weight:bold;">Not approved</span>';
                                    }
                                    else{
                                        echo '<span style="color:green;font-weight:bold;">Approved</span>';
                                    }
                                ?>
                            </td>
                          </tr> 
                        </tbody>
                        <?php }?>
                        <!--<tfoot>-->
                        <!--  <tr>-->
                        <!--    <th colspan="6" style="text-align:right;">Total Amount</th>-->
                        <!--    <th><?php echo number_format($tQ, 2); ?></th>-->
                        <!--    <th></th>-->
                        <!--    <th><?php echo number_format($tas, 2); ?></th>-->
                        <!--    <th><?php echo number_format($tsd, 2); ?></th>-->
                        <!--    <th><?php echo number_format($tdd, 2); ?></th>-->
                        <!--    <th><?php echo number_format($ts, 2); ?></th>-->
                        <!--    <th></th>-->
                        <!--  </tr>-->
                        <!--</tfoot>-->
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
          $('#dproduct').attr('required','required');
          $('#dstatus').attr('required','required');
          
          $('#month').removeAttr('required','required');
          $('#year').removeAttr('required','required');
          $('#mproduct').removeAttr('required','required');
          $('#mstatus').removeAttr('required','required');
          
          $('#ryear').removeAttr('required','required');
          $('#yproduct').removeAttr('required','required');
          $('#ystatus').removeAttr('required','required');
          });

        $('#monthly').click(function(){
          $('#mreports').removeAttr('class','d-none');
          $('#dreports').attr('class','d-none');
          $('#yreports').attr('class','d-none');

          $('#sdate').removeAttr('required','required');
          $('#edate').removeAttr('required','required');
          $('#dproduct').removeAttr('required','required');
          $('#dstatus').removeAttr('required','required');
          
          $('#month').attr('required','required');
          $('#year').attr('required','required');
          $('#mproduct').attr('required','required');
          $('#mstatus').attr('required','required');
          
          $('#ryear').removeAttr('required','required');
          $('#yproduct').removeAttr('required','required');
          $('#ystatus').removeAttr('required','required');
          });

        $('#yearly').click(function(){
          $('#yreports').removeAttr('class','d-none');
          $('#dreports').attr('class','d-none');
          $('#mreports').attr('class','d-none');

          $('#sdate').removeAttr('required','required');
          $('#edate').removeAttr('required','required');
          $('#dproduct').removeAttr('required','required');
          $('#dstatus').removeAttr('required','required');
          
          $('#month').removeAttr('required','required');
          $('#year').removeAttr('required','required');
          $('#mproduct').removeAttr('required','required');
          $('#mstatus').removeAttr('required','required');
          
          $('#ryear').attr('required','required');
          $('#dproduct').attr('required','required');
          $('#dstatus').attr('required','required');
          });
        });
    </script>