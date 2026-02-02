<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Closing Inventory Report</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Closing Inventory Report</li>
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
                <h3 class="card-title">Closing Inventory Report</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>closeInventory" method="get">
                    <div class="col-md-12 col-sm-12 col-12">
                      <div class="form-group">
                        <b>
                          <input type="radio" name="reports" value="dailyReports" id="daily" required >&nbsp;&nbsp;Daily Ledger&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="radio" name="reports" value="monthlyReports" id="monthly" required >&nbsp;&nbsp;Monthly Ledger&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="radio" name="reports" value="yearlyReports" id="yearly" required >&nbsp;&nbsp;Yearly Ledger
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
                          <div class="form-group col-md-2 col-sm-2 col-12">
                            <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                          </div>
                        </div>
                      </div>

                    </div>
                  </form>
                </div><hr>
                
                <div id="print">
                    <?php if(isset($_GET['search'])) { ?>
                    <?php if ($report == 'dailyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Closing Inventory Reports in : <?php echo date('d-m-Y',strtotime($sdate)).' - '.date('d-m-Y',strtotime($edate)); ?></b></h3>
                    </div>
                    <?php } else if ($report == 'monthlyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Closing Inventory Reports in : <?php echo $name.' '.$year; ?></b></h3>
                    </div>
                    <?php } else if ($report == 'yearlyReports') { ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Closing Inventory Reports in : <?php echo $year; ?></b></h3>
                    </div>
                    <?php } ?>
                    <?php } ?>
                    <div class="col-md-12 col-sm-12 col-12">
                      <table id="datatable" class="table table-striped table-bordered" style="font-size:10px;width:100%;">
                        <thead>
                          <tr>
                            <th style="width: 3%;">#SN.</th>
                            <th>Products</th>
                            <th>Date</th>
                            <th>Challan</th>
                            <th>Purchase</th>
                            <th>P.Return</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th>Invoice</th>
                            <th>Sale</th>
                            <th>S.Return</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th style="width: 8%;" >Value</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 0;
                          $ts = 0;
                          $tsa = 0;
                          $tp = 0;
                          $tpa = 0;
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
                          <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $value->pName; ?></td>
                            <td>
                              <?php foreach($purchase as $pvalue){ ?>
                              <?php echo date('d-m-Y',strtotime($pvalue->puDate)); ?><br>
                              <?php } ?>
                            </td>
                            <td>
                              <?php foreach($purchase as $pvalue){ ?>
                              <?php echo $pvalue->challan; ?><br>
                              <?php } ?>
                            </td>
                            <td>
                              <?php $pt = 0; $tpqnt = 0; $tppa = 0; foreach($purchase as $pvalue){ $pt++; ?>
                              <?php $tpqnt += $pvalue->quantity; $tppa += $pvalue->pprice;  ?>
                              <?php } ?>
                              <?php echo $tpqnt; ?>
                            </td>
                            <td><?php echo $trqnt; ?></td>
                            <td><?php echo ($tpqnt-$trqnt); ?></td>
                            <td>
                              <?php $tp = round(($tppa/$pt), 2); ?>
                              <?php echo $tp; ?>
                            </td>
                            <td>
                              <?php $tpa = ($tpqnt-$trqnt); ?>
                              <!--<?php echo $tpa; ?>-->
                              <!--<?php echo $tp; ?>-->
                              <?php echo ($tp*$tpa); ?>
                            </td>
                            <td>
                              <?php foreach($sale as $svalue){ ?>
                              <?php echo date('d-m-Y',strtotime($svalue->saDate)); ?><br>
                              <?php } ?>
                            </td>
                            <td>
                              <?php foreach($sale as $svalue){ ?>
                              <?php echo $svalue->invoice; ?><br>
                              <?php } ?>
                            </td>
                            <td>
                              <?php $tsqnt = 0; $tspa = 0; foreach($sale as $svalue){ ?>
                              <?php $tsqnt += $svalue->quantity; $tspa += $svalue->sprice;  ?>
                              <?php } ?>
                              <?php echo $tsqnt; ?>
                            </td>
                            <td><?php echo $tsrqnt; ?></td>
                            <td><?php echo ($tsqnt-$tsrqnt); ?></td>
                            <td>
                              <?php echo $tp; ?>
                            </td>
                            <td>
                              <?php $tsa = ($tsqnt-$tsrqnt); ?>
                              <?php echo ($tp*$tsa); ?>
                            </td>
                            <td><?php echo (($tp*$tpa)-($tp*$tsa)); ?></td>
                          </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </div>
                </div><br>
                <div class="form-group col-md-12" style="text-align: center;margin-top: 20px">
                  <a href="javascript:void(0)" style="width: 100px;" value="Print" onclick="printDiv('print')" class="btn btn-primary"><i class="fa fa-print"> </i>  Print</a>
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
        $('#datatable').DataTable({
          scrollX: true,
          });
        });
    </script> 
    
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