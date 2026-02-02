<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Dashboard</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <?php
    $exception = $this->session->userdata('exception');
    if(isset($exception))
    {
    echo $exception;
    $this->session->unset_userdata('exception');
    } ?>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Dashboard</h3>
              </div>

              <div class="card-body">

                <section class="content">
                  <div class="container-fluid">
                    <div class="box-header with-border">
                      <h2><b>Welcome To "<?php echo $_SESSION['compname']; ?>"</b></h2>
                    </div>

                    <div class="row">
                      <?php if($_SESSION['sales_report'] == 1){ ?>
                      <div class="col-lg-3 col-6">
                        <a href="<?php echo base_url('saleReport'); ?>">
                        <div class="small-box bg-success">
                          <div class="inner">
                            <h3><?php echo number_format($sale->total, 2); ?></h3>
                            <p>Total Sales</p>
                          </div>
                          <div class="icon">
                            <i class="far fa-money-bill-alt"></i>
                          </div>
                        </div>
                        </a>
                      </div>
                      <?php } if($_SESSION['purchase_report'] == 1){ ?>
                      <div class="col-lg-3 col-6">
                        <div class="small-box" style="background-color:#a700b2; color: white;">
                          <div class="inner">
                            <h3><?php echo number_format($purchase->total, 2); ?></h3>
                            <p>Total Purchase</p>
                          </div>
                          <div class="icon">
                            <i class="ion ion-bag"></i>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                      <div class="col-lg-3 col-6">
                        <div class="small-box bg-primary">
                          <div class="inner">
                            <h3><?php echo number_format($voucher->ctotal, 2); ?></h3>
                            <p>Total Income</p>
                          </div>
                          <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                          <div class="inner">
                            <h3><?php echo number_format($voucher->dtotal, 2); ?></h3>
                            <p>Total Expense</p>
                          </div>
                          <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                          </div>
                        </div>
                      </div>
                      
                          <?php 
                        $ts = (($tsale->ttotal)-$sreturn->total);   // total sales 
                        $tp = (($tpurchase->ttotal)-$preturn->total);   // total purchase 
                         ?>
                      <div class="col-lg-12 col-12">
                      <div class="row" style="display:flex;justify-content:center;align-items:center;">
                            <div class="col-lg-6 col-12">
                                  <div class="col-md-12 col-sm-12 col-12">
                                  <div class="card">
                                    <div id="chartContainer" style="height: 400px; width: 100%;"></div>
                                  </div>
                                </div>
                            </div>
                          
                            <div class="col-lg-6 col-12">
                              <div class="card" style="text-align: center;">
                                <h3><b>Sales Purchase Pie Chart</b></h3>
                                <canvas id="myChart" style=" width: 100%;"></canvas>
                              </div>
                            </div>
                      </div>
                      </div>
                    </div>
                    <hr>
                    <div class="row diagram">
                              <div class="col-lg-3 col-12"></div>
                              <div class="col-lg-6 col-12">
                        <div class="small-box" style="background-color:#1382d6;color: white;">
                            <div class="inner table-responsive" id="table-content " style="overflow:hidden;">
                                <h3 style="text-align:center;">Best Sale Products</h3>
                                <table class="table table-bordered" >
                                  <thead>
                                    <tr>
                                      <th style="width: 5%;">#SN.</th>
                                      <th>Code</th>
                                      <th style="width:60%;">Product</th>
                                      <th>Quantity</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php
                                     $i = 0;
                                     foreach ($sales as $value){
                                     $i++;
                                     if($i <= 5){
                                    ?>
                                    <tr>
                                      <td style="white-space: nowrap;overflow: hidden;width: 10px;height: 10px;text-overflow: ellipsis;"><?php echo $i; ?></td>
                                      <td style="white-space: wrap;overflow: hidden;width: 10px;height: 10px;text-overflow: ellipsis;"><?php echo $value->pCode; ?></td>
                                      <td style="white-space: wrap;overflow: hidden;width: 10px;height: 10px;text-overflow: ellipsis;"><?php echo $value->pName; ?></td>
                                      <td style="white-space: wrap;overflow: hidden;width: 10px;height: 10px;text-overflow: ellipsis;"><?php echo $value->total; ?></td>
                                    </tr>   
                                    <?php }} ?> 
                                  </tbody>
                                </table>
                                <div style="text-align:center;">
                                    <a href="<?= base_url()?>tsProduct" target="_blank">
                                        <button class="btn btn-danger" style="text-align:center;color:white !important;text-align:center;">View More</button>
                                    </a>
                                </div>
                            </div>
                          <div class="icon">
                            <i class="far fa-money-bill-alt"></i>
                          </div>
                        </div>
                      </div>
                          <div class="col-lg-3 col-12"></div>
                         
                    </div>
                  </div>
                </section>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>

    <script type="text/javascript">
      window.onload = function() {

        CanvasJS.addColorSet("greenShades",
          [
          "#1382d6",
          "#1382d6",
          "#1382d6",
          "#1382d6",
          "#1382d6" ,               
          "#1382d6" ,               
          "#1382d6"                
          ]);
 
        var chart = new CanvasJS.Chart("chartContainer", {
          animationEnabled: true,
          theme: "light1",
          colorSet: "greenShades",
          title:{
            text: "Last 7 Days Sales"
            },
          axisY: {
            title: "Products sales amount"
            },
          data: [{
            type: "column",
            yValueFormatString: "#,##0.## Taka",
            dataPoints: <?php echo json_encode($this->pm->graph_data_point(), JSON_NUMERIC_CHECK); ?>
          }]
        });
      chart.render();
      }
    </script>
    
<script>
  var gp = <?php echo $ts; ?>;
  var np = <?php echo $tp; ?>;
  // alert(te);
  var data = {
  labels: ["Total Sales", "Total Purchase"],
  datasets: [
    {
      data: [gp, np],
      backgroundColor: ["#4e6bb5", "#f7d563"]
    }
  ]
};
var ctx = document.getElementById("myChart").getContext("2d");
var myPieChart = new Chart(ctx, {
  type: "pie",
  data: data
});

</script>