<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
 
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Product Sales Reports</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Product Sales Reports</li>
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
                <h3 class="card-title">Product Sales Reports</h3>
              </div>

              <div class="card-body">
                <div class="col-sm-12 col-md-12 col-12">
                  <form action="<?php echo base_url() ?>msProduct" method="get">
                    <div class="row">
                      <div class="form-group col-md-3 col-sm-3 col-12">
                        <label>Select Month *</label>
                        <select class="form-control" name="month" required >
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
                        <select class="form-control" name="year" required >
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
                  </form>
                </div>
                
                <div class="col-sm-12 col-md-12 col-12">
                  <div id="print">
                    <div class="row" id="header" style="display: none">
                      <div class="col-sm-12 col-md-12 col-12">
                        <div class="col-sm-12 col-md-12 col-12" style="text-align:center;">
                          <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="width: 50%;">
                        </div>
                      </div>
                    </div>
                    <?php if(isset($_GET['search'])){ ?>
                    <div class="box-header no-print" style="text-align: center;">
                      <h3 class="box-title"><b>Product Sales Reports in : <?php echo $name.' '.$year; ?></b></h3>
                    </div>
                    <?php } ?>
                    <div class="col-sm-12 col-md-12 col-12" style="overflow-x:auto;" >
                      <table id="example" class="table table-striped table-bordered" >
                        <thead>
                          <tr>
                            <th style="width: 2%;">#SN.</th>
                            <th>Product</th>
                            <?php 
                            $d = 31;
                            for($day = 1; $day <= $d; $day++){ 
                            ?>
                            <th><?php echo $day; ?></th>
                            <?php } ?>
                            <th>Total</th>
                            <th>Price</th>
                            <th style="width: 10%;">Total Price</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 0;
                          $tsq = 0;
                          $tsa = 0;
                          foreach ($product as $value){
                          $i++;
                          ?>
                          <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $value['pName']; ?></a></td>
                            <?php 
                            $d = 31;
                            for($day = 1; $day <= $d; $day++){ 
                            if(isset($_GET['search']))
                              {
                              $date = $year.'-'.$month.'-'.$day;
                              $sale = $this->db->select("SUM(sale_product.quantity) as total,sales.said")
                                            ->FROM('sale_product')
                                            ->join('sales','sales.said = sale_product.said','left')
                                            ->where('pid',$value['pid'])
                                            ->where('saDate',$date)
                                            ->get()
                                            ->row(); 
                              if($sale)
                                {
                                $sqnt = $sale->total;
                                }
                              else
                                {
                                $sqnt = '0';
                                }
                              }
                            else
                              {
                              $sqnt = '0';
                              }
                            ?>
                            <td><?php echo $sqnt; ?></td>
                            <?php } ?>
                            <?php 
                            if(isset($_GET['search']))
                              {
                              $msale = $this->db->select("SUM(sale_product.quantity) as total,sales.said")
                                            ->FROM('sale_product')
                                            ->join('sales','sales.said = sale_product.said','left')
                                            ->where('pid',$value['pid'])
                                            ->where('MONTH(saDate)',$month)
                                            ->where('YEAR(saDate)',$year)
                                            ->get()
                                            ->row(); 
                              if($msale)
                                {
                                $tsqnt = $msale->total;
                                }
                              else
                                {
                                $tsqnt = '0';
                                }
                              }
                            else
                              {
                              $tsqnt = '0';
                              }
                            ?>
                            <td><?php echo $tsqnt; $tsq += $tsqnt; ?></td>
                            <td><?php echo number_format($value['sprice'], 2); ?></td>
                            <td><?php echo number_format(($value['sprice']*$tsqnt), 2); $tsa += ($value['sprice']*$tsqnt); ?></td>
                          </tr>
                          <?php } ?>
                        </tbody>
                        <tfoot>
                          <tr>
                            <th colspan="2" style="text-align: right;">Grand Total</th>
                            <?php 
                            $d = 31;
                            for($day = 1; $day <= $d; $day++){ 
                            if(isset($_GET['search']))
                              {
                              $date = $year.'-'.$month.'-'.$day;
                              $sale = $this->db->select("SUM(sale_product.quantity) as total,sales.said")
                                            ->FROM('sale_product')
                                            ->join('sales','sales.said = sale_product.said','left')
                                            ->where('saDate',$date)
                                            ->get()
                                            ->row(); 
                              if($sale)
                                {
                                $gsqnt = $sale->total;
                                }
                              else
                                {
                                $gsqnt = '0';
                                }
                              }
                            else
                              {
                              $gsqnt = '0';
                              }
                            ?>
                            <th><?php echo $gsqnt; ?></th>
                            <?php } ?>
                            <th><?php echo $tsq; ?></th>
                            <th></th>
                            <th><?php echo number_format($tsa, 2); ?></th>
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
                            <p style="text-decoration:underline;">Head of Operation</p>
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
                      <!--<div class="col-12" style="text-align: center;">-->
                      <!--  <a href="javascript:void(0)" class="btn btn-primary" onclick="printDiv2('print')" ><i class="fas fa-print"></i> Print</a>-->
                      <!--</div>-->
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

   