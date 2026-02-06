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
        <div class="row mb-3">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap:12px;">
                  <div>
                    <div class="text-muted" style="font-size:13px;">Welcome back</div>
                    <div style="font-size:20px;font-weight:800;">
                      <?php echo isset($company->com_name) ? $company->com_name : $_SESSION['compname']; ?>
                    </div>
                  </div>
                  <div class="text-muted" style="font-size:13px;">
                    <?php echo date('l, d M Y'); ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-3 col-md-6 mb-3">
            <div class="df-kpi">
              <div class="df-kpi__meta">
                <div class="df-kpi__label">Today Sales</div>
                <div class="df-kpi__value"><?php echo number_format((float)$sale->total, 2); ?></div>
              </div>
              <div class="df-kpi__icon"><i class="fa-regular fa-money-bill-1"></i></div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mb-3">
            <div class="df-kpi">
              <div class="df-kpi__meta">
                <div class="df-kpi__label">Today Purchase</div>
                <div class="df-kpi__value"><?php echo number_format((float)$purchase->total, 2); ?></div>
              </div>
              <div class="df-kpi__icon"><i class="fa-solid fa-bag-shopping"></i></div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mb-3">
            <div class="df-kpi">
              <div class="df-kpi__meta">
                <div class="df-kpi__label">Income</div>
                <div class="df-kpi__value"><?php echo number_format((float)$voucher->ctotal, 2); ?></div>
              </div>
              <div class="df-kpi__icon"><i class="fa-solid fa-arrow-trend-up"></i></div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mb-3">
            <div class="df-kpi">
              <div class="df-kpi__meta">
                <div class="df-kpi__label">Expense</div>
                <div class="df-kpi__value"><?php echo number_format((float)$voucher->dtotal, 2); ?></div>
              </div>
              <div class="df-kpi__icon"><i class="fa-solid fa-arrow-trend-down"></i></div>
            </div>
          </div>
        </div>

        <?php 
          $ts = (($tsale->ttotal)-$sreturn->total);
          $tp = (($tpurchase->ttotal)-$preturn->total);
        ?>

        <div class="row">
          <div class="col-lg-8 mb-3">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title df-card-title">Sales vs Purchase (Last 30 Days)</h3>
              </div>
              <div class="card-body">
                <canvas id="spLine" height="120"></canvas>
              </div>
            </div>
          </div>
          <div class="col-lg-4 mb-3">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title df-card-title">Sales vs Purchase (Total)</h3>
              </div>
              <div class="card-body">
                <canvas id="spPie" height="200"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-6 mb-3">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title df-card-title">Top Products (by Quantity)</h3>
              </div>
              <div class="card-body">
                <canvas id="topProducts" height="180"></canvas>
              </div>
            </div>
          </div>
          <div class="col-lg-6 mb-3">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title df-card-title">Best Sale Products</h3>
              </div>
              <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th style="width: 5%;">#</th>
                      <th>Code</th>
                      <th>Product</th>
                      <th style="width: 15%;">Qty</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $i = 0;
                      foreach ($sales as $value){
                        $i++;
                        if($i <= 7){
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value->pCode; ?></td>
                      <td><?php echo $value->pName; ?></td>
                      <td><?php echo $value->total; ?></td>
                    </tr>
                    <?php }} ?>
                  </tbody>
                </table>
                <div class="text-center">
                  <a class="btn btn-primary" href="<?= base_url()?>tsProduct" target="_blank" rel="noopener">View More</a>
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
  // Pie (total)
  var gp = <?php echo (float)$ts; ?>;
  var np = <?php echo (float)$tp; ?>;

  var pieCtx = document.getElementById("spPie").getContext("2d");
  new Chart(pieCtx, {
    type: "doughnut",
    data: {
      labels: ["Sales", "Purchase"],
      datasets: [{
        data: [gp, np],
        backgroundColor: ["#2f7dff", "#0b1733"],
        borderWidth: 0
      }]
    },
    options: {
      plugins: { legend: { position: 'bottom' } },
      cutout: "65%"
    }
  });

  // Line (last 30 days) - real data
  var sp = <?php echo json_encode($sp_30, JSON_NUMERIC_CHECK); ?>;
  var lineCtx = document.getElementById("spLine").getContext("2d");
  new Chart(lineCtx, {
    type: "line",
    data: {
      labels: sp.labels,
      datasets: [
        {
          label: "Sales",
          data: sp.sales,
          borderColor: "#2f7dff",
          backgroundColor: "rgba(47,125,255,.12)",
          tension: .35,
          fill: true,
          pointRadius: 0
        },
        {
          label: "Purchase",
          data: sp.purchase,
          borderColor: "#0b1733",
          backgroundColor: "rgba(11,23,51,.10)",
          tension: .35,
          fill: true,
          pointRadius: 0
        }
      ]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'bottom' } },
      scales: {
        x: { grid: { display: false } },
        y: { grid: { color: "rgba(16,24,40,.08)" } }
      }
    }
  });

  // Top products bar (from PHP list)
  var tpLabels = [];
  var tpData = [];
  <?php
    $j = 0;
    foreach ($sales as $v) {
      $j++;
      if ($j <= 7) {
        $name = addslashes($v->pName);
        echo "tpLabels.push('".$name."');\n";
        echo "tpData.push(".(float)$v->total.");\n";
      }
    }
  ?>

  var barCtx = document.getElementById("topProducts").getContext("2d");
  new Chart(barCtx, {
    type: "bar",
    data: {
      labels: tpLabels,
      datasets: [{
        label: "Qty",
        data: tpData,
        backgroundColor: "rgba(47,125,255,.22)",
        borderColor: "rgba(47,125,255,.6)",
        borderWidth: 1,
        borderRadius: 10
      }]
    },
    options: {
      plugins: { legend: { display: false } },
      scales: {
        x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true } },
        y: { grid: { color: "rgba(16,24,40,.08)" } }
      }
    }
  });
</script>