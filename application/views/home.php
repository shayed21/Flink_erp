<?php
$todaySales = (float) ($sale->total ?? 0);
$todayPurchase = (float) ($purchase->total ?? 0);
$todayIncome = (float) ($voucher->ctotal ?? 0);
$todayExpense = (float) ($voucher->dtotal ?? 0);

$totalSales = (float) (($tsale->ttotal ?? 0) - ($sreturn->total ?? 0));
$totalPurchase = (float) (($tpurchase->ttotal ?? 0) - ($preturn->total ?? 0));
$stockUnits = (float) ($stock->total ?? 0);

$todayTradeGap = $todaySales - $todayPurchase;
$todayCashflow = $todayIncome - $todayExpense;
$grossSpread = $totalSales - $totalPurchase;
$purchaseCoverage = $totalPurchase > 0 ? ($totalSales / $totalPurchase) * 100 : 0;

$sp30Sales = isset($sp_30['sales']) ? $sp_30['sales'] : array();
$sp30Purchase = isset($sp_30['purchase']) ? $sp_30['purchase'] : array();
$avgDailySales = count($sp30Sales) ? array_sum($sp30Sales) / count($sp30Sales) : 0;
$avgDailyPurchase = count($sp30Purchase) ? array_sum($sp30Purchase) / count($sp30Purchase) : 0;

$sp6Labels = isset($sp_6m['labels']) ? $sp_6m['labels'] : array();
$sp6Sales = isset($sp_6m['sales']) ? $sp_6m['sales'] : array();
$sp6Purchase = isset($sp_6m['purchase']) ? $sp_6m['purchase'] : array();
$profitSeries = array();
$profitMonths = 0;
$lossMonths = 0;
$bestMonth = '';
$bestMonthValue = null;

for ($i = 0; $i < count($sp6Labels); $i++)
  {
  $profitValue = (float) ($sp6Sales[$i] ?? 0) - (float) ($sp6Purchase[$i] ?? 0);
  $profitSeries[] = $profitValue;

  if ($profitValue >= 0)
    {
    $profitMonths++;
    }
  else
    {
    $lossMonths++;
    }

  if ($bestMonthValue === null || $profitValue > $bestMonthValue)
    {
    $bestMonthValue = $profitValue;
    $bestMonth = $sp6Labels[$i];
    }
  }

$sixMonthNetProfit = array_sum($profitSeries);

$topSalesList = array_slice($sales, 0, 6);
$companyName = isset($company->com_name) && $company->com_name ? $company->com_name : $_SESSION['compname'];
?>

<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

<style>
  .df-dashboard {
    --df-bg: linear-gradient(180deg, #eef4fb 0%, #f7fafc 100%);
    --df-surface: #ffffff;
    --df-surface-soft: #f5f8fc;
    --df-border: #dbe5ef;
    --df-text: #12263f;
    --df-muted: #61758a;
    --df-primary: #0f766e;
    --df-primary-strong: #115e59;
    --df-accent: #2563eb;
    --df-ink: #102a43;
    --df-warm: #f59e0b;
    --df-danger: #dc2626;
    --df-shadow: 0 16px 36px rgba(15, 23, 42, 0.07);
    --df-shadow-sm: 0 10px 24px rgba(15, 23, 42, 0.05);
  }

  .df-dashboard.content-wrapper {
    background: var(--df-bg);
    min-height: calc(100vh - 57px);
  }

  .df-page-title {
    margin: 0;
    font-size: 1.7rem;
    font-weight: 800;
    color: var(--df-text);
  }

  .df-hero {
    position: relative;
    overflow: hidden;
    border-radius: 26px;
    padding: 1.4rem 1.5rem;
    margin-bottom: 1.1rem;
    color: #fff;
    background:
      radial-gradient(circle at top right, rgba(255, 255, 255, 0.18), transparent 24%),
      linear-gradient(135deg, #0f172a 0%, #123a63 42%, #0f766e 100%);
    box-shadow: var(--df-shadow);
  }

  .df-hero::after {
    content: "";
    position: absolute;
    right: -40px;
    bottom: -70px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.07);
  }

  .df-hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    margin-bottom: 0.6rem;
    padding: 0.4rem 0.72rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    font-size: 0.74rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .df-hero h2 {
    margin: 0 0 0.45rem;
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1.12;
  }

  .df-hero p {
    max-width: 620px;
    margin: 0;
    color: rgba(255, 255, 255, 0.82);
    line-height: 1.5;
    font-size: 0.95rem;
  }

  .df-hero__aside {
    display: grid;
    gap: 0.65rem;
    position: relative;
    z-index: 1;
  }

  .df-glass {
    padding: 0.8rem 0.9rem;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
  }

  .df-glass__label {
    color: rgba(255, 255, 255, 0.72);
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-weight: 700;
  }

  .df-glass__value {
    margin-top: 0.2rem;
    font-size: 1.15rem;
    font-weight: 800;
  }

  .df-glass__meta {
    margin-top: 0.18rem;
    color: rgba(255, 255, 255, 0.66);
    font-size: 0.8rem;
  }

  .df-kpi-grid {
    margin-bottom: 1rem;
  }

  .df-modern-kpi {
    height: 100%;
    padding: 0.9rem 1rem;
    border: 1px solid var(--df-border);
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.84);
    box-shadow: var(--df-shadow);
    border-left: 4px solid var(--df-accent);
    transition: transform .18s ease, box-shadow .22s ease, border-color .18s ease;
  }
  .df-modern-kpi:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.12);
  }
  .df-modern-kpi--sales {
    border-left-color: #2563eb;
  }
  .df-modern-kpi--purchase {
    border-left-color: #0f766e;
  }
  .df-modern-kpi--income {
    border-left-color: #f59e0b;
  }
  .df-modern-kpi--stock {
    border-left-color: #7c3aed;
  }

  .df-modern-kpi__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
  }

  .df-modern-kpi__label {
    color: var(--df-muted);
    font-size: 0.74rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-weight: 800;
  }

  .df-modern-kpi__value {
    margin-top: 0.3rem;
    color: var(--df-text);
    font-size: 1.45rem;
    font-weight: 800;
    line-height: 1;
  }

  .df-modern-kpi__icon {
    width: 40px;
    height: 40px;
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    color: #fff;
    background: linear-gradient(135deg, var(--df-accent), #60a5fa);
    box-shadow: 0 10px 24px rgba(37, 99, 235, 0.26);
  }
  .df-modern-kpi__icon--teal {
    background: linear-gradient(135deg,#0f766e,#14b8a6);
    box-shadow: 0 10px 24px rgba(15,118,110,.24);
  }
  .df-modern-kpi__icon--amber {
    background: linear-gradient(135deg,#f59e0b,#fbbf24);
    box-shadow: 0 10px 24px rgba(245,158,11,.24);
  }
  .df-modern-kpi__icon--violet {
    background: linear-gradient(135deg,#7c3aed,#a855f7);
    box-shadow: 0 10px 24px rgba(124,58,237,.24);
  }

  .df-modern-kpi__meta {
    margin-top: 0.5rem;
    color: var(--df-muted);
    font-size: 0.82rem;
    line-height: 1.45;
  }

  .df-modern-kpi__trend {
    margin-top: 0.6rem;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.35rem 0.62rem;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 700;
  }

  .df-modern-kpi__trend--up {
    color: #0f766e;
    background: #e9f9f4;
  }

  .df-modern-kpi__trend--down {
    color: #b91c1c;
    background: #fef0f0;
  }

  .df-panel {
    height: 100%;
    border: 1px solid var(--df-border);
    border-radius: 22px;
    background: rgba(255, 255, 255, 0.88);
    box-shadow: var(--df-shadow);
    overflow: hidden;
  }

  .df-panel__head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 0.95rem 1rem 0;
  }

  .df-panel__title {
    margin: 0;
    color: var(--df-text);
    font-size: 0.98rem;
    font-weight: 800;
  }

  .df-panel__subtitle {
    margin-top: 0.2rem;
    color: var(--df-muted);
    font-size: 0.82rem;
    line-height: 1.45;
  }

  .df-panel__body {
    padding: 0.8rem 1rem 1rem;
  }

  .df-panel__pill {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.38rem 0.65rem;
    border-radius: 999px;
    background: var(--df-surface-soft);
    color: var(--df-text);
    font-size: 0.75rem;
    font-weight: 700;
  }

  .df-micro-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.65rem;
  }

  .df-micro-card {
    padding: 0.72rem 0.82rem;
    border-radius: 15px;
    background: var(--df-surface-soft);
    border: 1px solid #e7eef6;
  }
  .df-micro-card__top {
    display: flex;
    align-items: center;
    gap: 0.55rem;
  }
  .df-micro-card__icon {
    width: 28px;
    height: 28px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #eaf2ff;
    color: var(--df-accent);
    font-size: 0.8rem;
    flex: 0 0 28px;
  }

  .df-micro-card__label {
    color: var(--df-muted);
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  .df-micro-card__value {
    margin-top: 0.25rem;
    color: var(--df-text);
    font-size: 1.02rem;
    font-weight: 800;
  }

  .df-insight-list {
    display: grid;
    gap: 0.6rem;
  }

  .df-insight {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 0.72rem 0.8rem;
    border: 1px solid #e8eef5;
    border-radius: 15px;
    background: #fff;
  }

  .df-insight__left {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    min-width: 0;
  }

  .df-insight__icon {
    width: 34px;
    height: 34px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #e7f0ff;
    color: var(--df-accent);
  }

  .df-insight__name {
    color: var(--df-text);
    font-weight: 700;
    font-size: 0.9rem;
  }

  .df-insight__meta {
    color: var(--df-muted);
    font-size: 0.78rem;
  }

  .df-insight__value {
    color: var(--df-text);
    font-weight: 800;
    white-space: nowrap;
    font-size: 0.92rem;
  }

  .df-table {
    margin: 0;
  }

  .df-table thead th {
    border-top: 0;
    border-bottom: 1px solid #e6eef5;
    color: var(--df-muted);
    font-size: 0.74rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  .df-table td {
    vertical-align: middle;
    border-top-color: #eef3f8;
    padding-top: 0.55rem;
    padding-bottom: 0.55rem;
    font-size: 0.86rem;
  }

  .df-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.32rem 0.58rem;
    border-radius: 999px;
    background: #eef5ff;
    color: var(--df-accent);
    font-weight: 700;
    font-size: 0.72rem;
  }

  .df-btn-modern {
    border-radius: 12px;
    font-weight: 700;
    padding: 0.58rem 0.9rem;
    background: linear-gradient(135deg, var(--df-accent), #1d4ed8);
    border: 0;
  }

  .df-chart-wrap {
    position: relative;
    min-height: 235px;
  }

  .df-chart-wrap--sm {
    min-height: 180px;
  }

  .df-essentials-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.65rem;
  }

  .df-essential-card {
    padding: 0.8rem 0.85rem;
    border-radius: 16px;
    border: 1px solid #e8eef5;
    background: #fff;
    box-shadow: var(--df-shadow-sm);
  }

  .df-essential-card__top {
    display: flex;
    align-items: center;
    gap: 0.65rem;
  }

  .df-essential-card__icon {
    width: 34px;
    height: 34px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #eef5ff;
    color: var(--df-accent);
    font-size: 0.92rem;
  }

  .df-essential-card__name {
    color: var(--df-text);
    font-weight: 800;
    font-size: 0.86rem;
  }

  .df-essential-card__meta {
    margin-top: 0.18rem;
    color: var(--df-muted);
    font-size: 0.75rem;
    line-height: 1.35;
  }

  .df-essential-card__value {
    margin-top: 0.55rem;
    color: var(--df-text);
    font-size: 1.15rem;
    font-weight: 800;
  }

  .df-panel--compact .df-panel__body {
    padding-top: 0.7rem;
  }

  @media (max-width: 991.98px) {
    .df-hero {
      padding: 1.2rem;
    }

    .df-hero h2 {
      font-size: 1.55rem;
    }

    .df-hero__aside {
      margin-top: 1rem;
    }
  }

  @media (max-width: 767.98px) {
    .df-micro-grid {
      grid-template-columns: 1fr;
    }

    .df-essentials-grid {
      grid-template-columns: 1fr;
    }

    .df-panel__head,
    .df-insight {
      align-items: flex-start;
    }

    .df-page-title {
      font-size: 1.4rem;
    }
  }
</style>

<div class="content-wrapper df-dashboard">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="df-page-title">Business Dashboard</h1>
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
  if (isset($exception))
    {
    echo $exception;
    $this->session->unset_userdata('exception');
    }
  ?>

  <section class="content">
    <div class="container-fluid">
      <div class="df-hero">
        <div class="row align-items-center">
          <div class="col-xl-8">
            <div class="df-hero__eyebrow">
              <i class="fas fa-chart-line"></i>
              Live Performance Snapshot
            </div>
            <h2><?php echo html_escape($companyName); ?> is tracking a stronger, more executive-ready analytics view.</h2>
            <p>
              Monitor trading volume, cash movement, customer footprint, stock position, and product momentum from a single workspace.
              This dashboard combines operational essentials with cleaner visual analytics for faster business decisions.
            </p>
          </div>
          <div class="col-xl-4">
            <div class="df-hero__aside">
              <div class="df-glass">
                <div class="df-glass__label">Today</div>
                <div class="df-glass__value"><?php echo date('l, d M Y'); ?></div>
                <div class="df-glass__meta">Live business snapshot</div>
              </div>
              <div class="df-glass">
                <div class="df-glass__label">Gross Spread</div>
                <div class="df-glass__value"><?php echo number_format($grossSpread, 2); ?></div>
                <div class="df-glass__meta">Net sales minus net purchase</div>
              </div>
              <div class="df-glass">
                <div class="df-glass__label">Purchase Coverage</div>
                <div class="df-glass__value"><?php echo number_format($purchaseCoverage, 1); ?>%</div>
                <div class="df-glass__meta">Sales to purchase efficiency</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row df-kpi-grid">
        <div class="col-xl-3 col-md-6 mb-3">
          <div class="df-modern-kpi df-modern-kpi--sales">
            <div class="df-modern-kpi__top">
              <div>
                <div class="df-modern-kpi__label">Today Sales</div>
                <div class="df-modern-kpi__value"><?php echo number_format($todaySales, 2); ?></div>
              </div>
              <div class="df-modern-kpi__icon"><i class="fas fa-dollar-sign"></i></div>
            </div>
            <div class="df-modern-kpi__meta">Average daily sales over last 30 days: <?php echo number_format($avgDailySales, 2); ?></div>
            <div class="df-modern-kpi__trend <?php echo $todayTradeGap >= 0 ? 'df-modern-kpi__trend--up' : 'df-modern-kpi__trend--down'; ?>">
              <i class="fas <?php echo $todayTradeGap >= 0 ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i>
              Trade gap today: <?php echo number_format($todayTradeGap, 2); ?>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="df-modern-kpi df-modern-kpi--purchase">
            <div class="df-modern-kpi__top">
              <div>
                <div class="df-modern-kpi__label">Today Purchase</div>
                <div class="df-modern-kpi__value"><?php echo number_format($todayPurchase, 2); ?></div>
              </div>
              <div class="df-modern-kpi__icon df-modern-kpi__icon--teal">
                <i class="fas fa-shopping-cart"></i>
              </div>
            </div>
            <div class="df-modern-kpi__meta">Average daily purchase over last 30 days: <?php echo number_format($avgDailyPurchase, 2); ?></div>
            <div class="df-modern-kpi__trend <?php echo $todayPurchase <= $todaySales ? 'df-modern-kpi__trend--up' : 'df-modern-kpi__trend--down'; ?>">
              <i class="fas <?php echo $todayPurchase <= $todaySales ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
              Compared with today sales
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="df-modern-kpi df-modern-kpi--income">
            <div class="df-modern-kpi__top">
              <div>
                <div class="df-modern-kpi__label">Income Flow</div>
                <div class="df-modern-kpi__value"><?php echo number_format($todayIncome, 2); ?></div>
              </div>
              <div class="df-modern-kpi__icon df-modern-kpi__icon--amber">
                <i class="fas fa-wallet"></i>
              </div>
            </div>
            <div class="df-modern-kpi__meta">Net cash movement today: <?php echo number_format($todayCashflow, 2); ?></div>
            <div class="df-modern-kpi__trend <?php echo $todayCashflow >= 0 ? 'df-modern-kpi__trend--up' : 'df-modern-kpi__trend--down'; ?>">
              <i class="fas <?php echo $todayCashflow >= 0 ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i>
              Credits vs debits
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="df-modern-kpi df-modern-kpi--stock">
            <div class="df-modern-kpi__top">
              <div>
                <div class="df-modern-kpi__label">Stock Units</div>
                <div class="df-modern-kpi__value"><?php echo number_format($stockUnits, 0); ?></div>
              </div>
              <div class="df-modern-kpi__icon df-modern-kpi__icon--violet">
                <i class="fas fa-boxes"></i>
              </div>
            </div>
            <div class="df-modern-kpi__meta">Products: <?php echo number_format($products_count); ?> | Customers: <?php echo number_format($customer); ?> | Suppliers: <?php echo number_format($supplier); ?></div>
            <div class="df-modern-kpi__trend df-modern-kpi__trend--up">
              <i class="fas fa-layer-group"></i>
              Inventory and network footprint
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-xl-8 mb-3">
          <div class="df-panel df-panel--compact">
            <div class="df-panel__head">
              <div>
                <h3 class="df-panel__title">Sales vs Purchase Momentum</h3>
                <div class="df-panel__subtitle">Last 30 days trading movement with real totals from the ERP.</div>
              </div>
              <div class="df-panel__pill">
                <i class="fas fa-chart-line"></i>
                Daily trend line
              </div>
            </div>
            <div class="df-panel__body">
              <div class="df-chart-wrap">
                <canvas id="dfTrendLine"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-4 mb-3">
          <div class="df-panel df-panel--compact">
            <div class="df-panel__head">
              <div>
                <h3 class="df-panel__title">Operations Mix</h3>
                <div class="df-panel__subtitle">How core money flows are distributed across the business.</div>
              </div>
              <div class="df-panel__pill">
                <i class="fas fa-chart-pie"></i>
                Revenue mix
              </div>
            </div>
            <div class="df-panel__body">
              <div class="df-chart-wrap--sm">
                <canvas id="dfMixDonut"></canvas>
              </div>
              <div class="df-micro-grid mt-3">
                <div class="df-micro-card">
                  <div class="df-micro-card__top">
                    <span class="df-micro-card__icon"><i class="fas fa-chart-line"></i></span>
                    <div class="df-micro-card__label">Net Sales</div>
                  </div>
                  <div class="df-micro-card__value"><?php echo number_format($totalSales, 2); ?></div>
                </div>
                <div class="df-micro-card">
                  <div class="df-micro-card__top">
                    <span class="df-micro-card__icon"><i class="fas fa-shopping-basket"></i></span>
                    <div class="df-micro-card__label">Net Purchase</div>
                  </div>
                  <div class="df-micro-card__value"><?php echo number_format($totalPurchase, 2); ?></div>
                </div>
                <div class="df-micro-card">
                  <div class="df-micro-card__top">
                    <span class="df-micro-card__icon"><i class="fas fa-hand-holding-usd"></i></span>
                    <div class="df-micro-card__label">Income</div>
                  </div>
                  <div class="df-micro-card__value"><?php echo number_format($todayIncome, 2); ?></div>
                </div>
                <div class="df-micro-card">
                  <div class="df-micro-card__top">
                    <span class="df-micro-card__icon"><i class="fas fa-file-invoice-dollar"></i></span>
                    <div class="df-micro-card__label">Expense</div>
                  </div>
                  <div class="df-micro-card__value"><?php echo number_format($todayExpense, 2); ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-xl-4 mb-3">
          <div class="df-panel df-panel--compact">
            <div class="df-panel__head">
              <div>
                <h3 class="df-panel__title">Daily Net Flow</h3>
                <div class="df-panel__subtitle">Positive days versus pressure days across the last month.</div>
              </div>
              <div class="df-panel__pill">
                <i class="fas fa-chart-column"></i>
                Sales - Purchase
              </div>
            </div>
            <div class="df-panel__body">
              <div class="df-chart-wrap--sm">
                <canvas id="dfNetFlowBar"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-4 mb-3">
          <div class="df-panel df-panel--compact">
            <div class="df-panel__head">
              <div>
                <h3 class="df-panel__title">Monthly Business Volume</h3>
                <div class="df-panel__subtitle">Six-month comparison of sales and purchases.</div>
              </div>
              <div class="df-panel__pill">
                <i class="fas fa-calendar-alt"></i>
                6 month view
              </div>
            </div>
            <div class="df-panel__body">
              <div class="df-chart-wrap--sm">
                <canvas id="dfMonthBar"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-4 mb-3">
          <div class="df-panel df-panel--compact">
            <div class="df-panel__head">
              <div>
                <h3 class="df-panel__title">Sales Pattern by Weekday</h3>
                <div class="df-panel__subtitle">Useful for planning staffing, stock, and promo timing.</div>
              </div>
              <div class="df-panel__pill">
                <i class="fas fa-bullseye"></i>
                Weekly rhythm
              </div>
            </div>
            <div class="df-panel__body">
              <div class="df-chart-wrap--sm">
                <canvas id="dfWeekRadar"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-xl-8 mb-3">
          <div class="df-panel df-panel--compact">
            <div class="df-panel__head">
              <div>
                <h3 class="df-panel__title">Profit / Loss Trend</h3>
                <div class="df-panel__subtitle">Monthly profitability snapshot based on sales minus purchase volume.</div>
              </div>
              <div class="df-panel__pill">
                <i class="fas fa-chart-line"></i>
                6 month profit curve
              </div>
            </div>
            <div class="df-panel__body">
              <div class="df-chart-wrap">
                <canvas id="dfProfitLossChart"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-4 mb-3">
          <div class="df-panel df-panel--compact">
            <div class="df-panel__head">
              <div>
                <h3 class="df-panel__title">Profitability Summary</h3>
                <div class="df-panel__subtitle">Quick readout of how recent months have performed.</div>
              </div>
              <div class="df-panel__pill">
                <i class="fas fa-scale-balanced"></i>
                Profit health
              </div>
            </div>
            <div class="df-panel__body">
              <div class="df-micro-grid">
                <div class="df-micro-card">
                  <div class="df-micro-card__top">
                    <span class="df-micro-card__icon"><i class="fas fa-balance-scale"></i></span>
                    <div class="df-micro-card__label">6 Month Net</div>
                  </div>
                  <div class="df-micro-card__value"><?php echo number_format($sixMonthNetProfit, 2); ?></div>
                </div>
                <div class="df-micro-card">
                  <div class="df-micro-card__top">
                    <span class="df-micro-card__icon"><i class="fas fa-medal"></i></span>
                    <div class="df-micro-card__label">Best Month</div>
                  </div>
                  <div class="df-micro-card__value"><?php echo html_escape($bestMonth ? $bestMonth : 'N/A'); ?></div>
                </div>
                <div class="df-micro-card">
                  <div class="df-micro-card__top">
                    <span class="df-micro-card__icon"><i class="fas fa-arrow-up"></i></span>
                    <div class="df-micro-card__label">Profit Months</div>
                  </div>
                  <div class="df-micro-card__value"><?php echo number_format($profitMonths); ?></div>
                </div>
                <div class="df-micro-card">
                  <div class="df-micro-card__top">
                    <span class="df-micro-card__icon"><i class="fas fa-arrow-down"></i></span>
                    <div class="df-micro-card__label">Loss Months</div>
                  </div>
                  <div class="df-micro-card__value"><?php echo number_format($lossMonths); ?></div>
                </div>
              </div>

              <div class="df-insight-list mt-3">
                <div class="df-insight">
                  <div class="df-insight__left">
                    <div class="df-insight__icon"><i class="fas fa-trophy"></i></div>
                    <div>
                      <div class="df-insight__name">Best Monthly Result</div>
                      <div class="df-insight__meta">Highest spread between sales and purchase</div>
                    </div>
                  </div>
                  <div class="df-insight__value"><?php echo number_format((float) $bestMonthValue, 2); ?></div>
                </div>

                <div class="df-insight">
                  <div class="df-insight__left">
                    <div class="df-insight__icon"><i class="fas fa-wave-square"></i></div>
                    <div>
                      <div class="df-insight__name">Current Profit Bias</div>
                      <div class="df-insight__meta">Based on the latest six-month profit/loss curve</div>
                    </div>
                  </div>
                  <div class="df-insight__value">
                    <?php echo $sixMonthNetProfit >= 0 ? 'Positive' : 'Negative'; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-xl-5 mb-3">
          <div class="df-panel">
            <div class="df-panel__head">
              <div>
                <h3 class="df-panel__title">Business Essentials</h3>
                <div class="df-panel__subtitle">Core operating counts and coverage numbers.</div>
              </div>
              <div class="df-panel__pill">
                <i class="fas fa-th-large"></i>
                Operating base
              </div>
            </div>
            <div class="df-panel__body">
              <div class="df-essentials-grid">
                <div class="df-essential-card">
                  <div class="df-essential-card__top">
                    <div class="df-essential-card__icon"><i class="fas fa-file-invoice-dollar"></i></div>
                    <div>
                      <div class="df-essential-card__name">Sales Records</div>
                      <div class="df-essential-card__meta">All captured sales</div>
                    </div>
                  </div>
                  <div class="df-essential-card__value"><?php echo number_format($sales_count); ?></div>
                </div>
                <div class="df-essential-card">
                  <div class="df-essential-card__top">
                    <div class="df-essential-card__icon"><i class="fas fa-receipt"></i></div>
                    <div>
                      <div class="df-essential-card__name">Purchase Records</div>
                      <div class="df-essential-card__meta">Procurement entries</div>
                    </div>
                  </div>
                  <div class="df-essential-card__value"><?php echo number_format($purchase_count); ?></div>
                </div>
                <div class="df-essential-card">
                  <div class="df-essential-card__top">
                    <div class="df-essential-card__icon"><i class="fas fa-user-group"></i></div>
                    <div>
                      <div class="df-essential-card__name">Customers</div>
                      <div class="df-essential-card__meta">Tracked customer base</div>
                    </div>
                  </div>
                  <div class="df-essential-card__value"><?php echo number_format($customer); ?></div>
                </div>
                <div class="df-essential-card">
                  <div class="df-essential-card__top">
                    <div class="df-essential-card__icon"><i class="fas fa-truck"></i></div>
                    <div>
                      <div class="df-essential-card__name">Suppliers</div>
                      <div class="df-essential-card__meta">Procurement partners</div>
                    </div>
                  </div>
                  <div class="df-essential-card__value"><?php echo number_format($supplier); ?></div>
                </div>
                <div class="df-essential-card">
                  <div class="df-essential-card__top">
                    <div class="df-essential-card__icon"><i class="fas fa-box-open"></i></div>
                    <div>
                      <div class="df-essential-card__name">Products</div>
                      <div class="df-essential-card__meta">Catalog size</div>
                    </div>
                  </div>
                  <div class="df-essential-card__value"><?php echo number_format($products_count); ?></div>
                </div>
                <div class="df-essential-card">
                  <div class="df-essential-card__top">
                    <div class="df-essential-card__icon"><i class="fas fa-users-cog"></i></div>
                    <div>
                      <div class="df-essential-card__name">Users</div>
                      <div class="df-essential-card__meta">System access count</div>
                    </div>
                  </div>
                  <div class="df-essential-card__value"><?php echo number_format($users_count); ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-7 mb-3">
          <div class="df-panel">
            <div class="df-panel__head">
              <div>
                <h3 class="df-panel__title">Top Selling Products</h3>
                <div class="df-panel__subtitle">High-performing products by quantity sold.</div>
              </div>
              <div class="df-panel__pill">
                <i class="fas fa-star"></i>
                Product momentum
              </div>
            </div>
            <div class="df-panel__body">
              <div class="row">
                <div class="col-lg-6 mb-3 mb-lg-0">
                  <div class="df-chart-wrap--sm">
                    <canvas id="dfTopProducts"></canvas>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="table-responsive">
                    <table class="table df-table">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Product</th>
                          <th>Code</th>
                          <th class="text-right">Qty</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php $i = 0; foreach ($topSalesList as $value) { $i++; ?>
                        <tr>
                          <td><span class="df-chip"><?php echo $i; ?></span></td>
                          <td><?php echo html_escape($value->pName); ?></td>
                          <td><?php echo html_escape($value->pCode); ?></td>
                          <td class="text-right font-weight-bold"><?php echo number_format((float) $value->total, 0); ?></td>
                        </tr>
                        <?php } ?>
                        <?php if (empty($topSalesList)) { ?>
                        <tr>
                          <td colspan="4" class="text-center text-muted">No sales product analytics available yet.</td>
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="mt-3">
                    <a class="btn btn-primary df-btn-modern" href="<?php echo base_url(); ?>tsProduct" target="_blank" rel="noopener">
                      <i class="fas fa-arrow-up-right-from-square"></i>
                      View Full Product Report
                    </a>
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
  (function () {
    var palette = {
      blue: '#2563eb',
      blueSoft: 'rgba(37,99,235,0.12)',
      teal: '#0f766e',
      tealSoft: 'rgba(15,118,110,0.14)',
      navy: '#102a43',
      navySoft: 'rgba(16,42,67,0.12)',
      amber: '#f59e0b',
      amberSoft: 'rgba(245,158,11,0.16)',
      red: '#dc2626',
      redSoft: 'rgba(220,38,38,0.12)',
      grid: 'rgba(15, 23, 42, 0.08)'
    };

    var moneyFormat = function (value) {
      return Number(value || 0).toLocaleString(undefined, {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
      });
    };

    var commonOptions = {
      responsive: true,
      maintainAspectRatio: false,
      legend: {
        labels: {
          fontColor: '#4b5b6b',
          boxWidth: 12
        }
      },
      tooltips: {
        callbacks: {
          label: function (tooltipItem, data) {
            var label = data.datasets[tooltipItem.datasetIndex].label || '';
            return label + ': ' + moneyFormat(tooltipItem.yLabel || tooltipItem.value);
          }
        }
      }
    };

    var trendData = <?php echo json_encode($sp_30, JSON_NUMERIC_CHECK); ?>;
    var monthlyData = <?php echo json_encode($sp_6m, JSON_NUMERIC_CHECK); ?>;
    var weekdayData = <?php echo json_encode($sales_weekday, JSON_NUMERIC_CHECK); ?>;
    var profitSeries = <?php echo json_encode($profitSeries, JSON_NUMERIC_CHECK); ?>;

    var topProductLabels = [];
    var topProductQty = [];
    <?php foreach ($topSalesList as $item) { ?>
      topProductLabels.push('<?php echo addslashes($item->pName); ?>');
      topProductQty.push(<?php echo (float) $item->total; ?>);
    <?php } ?>

    var netFlow = (trendData.sales || []).map(function (value, index) {
      return Number(value || 0) - Number((trendData.purchase || [])[index] || 0);
    });

    new Chart(document.getElementById('dfTrendLine').getContext('2d'), {
      type: 'line',
      data: {
        labels: trendData.labels,
        datasets: [
          {
            label: 'Sales',
            data: trendData.sales,
            borderColor: palette.blue,
            backgroundColor: palette.blueSoft,
            borderWidth: 3,
            fill: true,
            lineTension: 0.35,
            pointRadius: 0
          },
          {
            label: 'Purchase',
            data: trendData.purchase,
            borderColor: palette.teal,
            backgroundColor: palette.tealSoft,
            borderWidth: 3,
            fill: true,
            lineTension: 0.35,
            pointRadius: 0
          }
        ]
      },
      options: $.extend(true, {}, commonOptions, {
        scales: {
          xAxes: [{ gridLines: { display: false }, ticks: { fontColor: '#6b7c93' } }],
          yAxes: [{
            gridLines: { color: palette.grid },
            ticks: {
              fontColor: '#6b7c93',
              callback: function (value) { return moneyFormat(value); }
            }
          }]
        }
      })
    });

    new Chart(document.getElementById('dfMixDonut').getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: ['Net Sales', 'Net Purchase', 'Income', 'Expense'],
        datasets: [{
          data: [
            <?php echo json_encode($totalSales, JSON_NUMERIC_CHECK); ?>,
            <?php echo json_encode($totalPurchase, JSON_NUMERIC_CHECK); ?>,
            <?php echo json_encode($todayIncome, JSON_NUMERIC_CHECK); ?>,
            <?php echo json_encode($todayExpense, JSON_NUMERIC_CHECK); ?>
          ],
          backgroundColor: [palette.blue, palette.teal, palette.amber, palette.red],
          borderWidth: 0
        }]
      },
      options: $.extend(true, {}, commonOptions, {
        cutoutPercentage: 68,
        legend: { position: 'bottom' },
        tooltips: {
          callbacks: {
            label: function (tooltipItem, data) {
              var label = data.labels[tooltipItem.index] || '';
              var value = data.datasets[0].data[tooltipItem.index] || 0;
              return label + ': ' + moneyFormat(value);
            }
          }
        }
      })
    });

    new Chart(document.getElementById('dfNetFlowBar').getContext('2d'), {
      type: 'bar',
      data: {
        labels: trendData.labels,
        datasets: [{
          label: 'Net Flow',
          data: netFlow,
          backgroundColor: netFlow.map(function (value) {
            return value >= 0 ? 'rgba(37,99,235,0.65)' : 'rgba(220,38,38,0.55)';
          }),
          borderRadius: 8
        }]
      },
      options: $.extend(true, {}, commonOptions, {
        legend: { display: false },
        scales: {
          xAxes: [{ gridLines: { display: false }, ticks: { display: false } }],
          yAxes: [{
            gridLines: { color: palette.grid },
            ticks: {
              fontColor: '#6b7c93',
              callback: function (value) { return moneyFormat(value); }
            }
          }]
        }
      })
    });

    new Chart(document.getElementById('dfMonthBar').getContext('2d'), {
      type: 'bar',
      data: {
        labels: monthlyData.labels,
        datasets: [
          {
            label: 'Sales',
            data: monthlyData.sales,
            backgroundColor: 'rgba(37,99,235,0.72)',
            borderRadius: 10
          },
          {
            label: 'Purchase',
            data: monthlyData.purchase,
            backgroundColor: 'rgba(15,118,110,0.62)',
            borderRadius: 10
          }
        ]
      },
      options: $.extend(true, {}, commonOptions, {
        scales: {
          xAxes: [{ gridLines: { display: false }, ticks: { fontColor: '#6b7c93' } }],
          yAxes: [{
            gridLines: { color: palette.grid },
            ticks: {
              fontColor: '#6b7c93',
              callback: function (value) { return moneyFormat(value); }
            }
          }]
        }
      })
    });

    new Chart(document.getElementById('dfProfitLossChart').getContext('2d'), {
      type: 'line',
      data: {
        labels: monthlyData.labels,
        datasets: [{
          label: 'Profit / Loss',
          data: profitSeries,
          borderColor: '#16a34a',
          backgroundColor: 'rgba(22,163,74,0.14)',
          borderWidth: 3,
          fill: true,
          lineTension: 0.34,
          pointRadius: 4,
          pointBackgroundColor: profitSeries.map(function (value) {
            return value >= 0 ? '#16a34a' : '#dc2626';
          }),
          pointBorderColor: '#ffffff',
          pointHoverRadius: 5
        }]
      },
      options: $.extend(true, {}, commonOptions, {
        legend: { display: false },
        tooltips: {
          callbacks: {
            label: function (tooltipItem) {
              return 'Profit / Loss: ' + moneyFormat(tooltipItem.yLabel);
            }
          }
        },
        scales: {
          xAxes: [{ gridLines: { display: false }, ticks: { fontColor: '#6b7c93' } }],
          yAxes: [{
            gridLines: { color: palette.grid },
            ticks: {
              fontColor: '#6b7c93',
              callback: function (value) { return moneyFormat(value); }
            }
          }]
        },
        annotation: false
      })
    });

    new Chart(document.getElementById('dfWeekRadar').getContext('2d'), {
      type: 'radar',
      data: {
        labels: weekdayData.labels,
        datasets: [{
          label: 'Sales by Weekday',
          data: weekdayData.sales,
          borderColor: palette.amber,
          backgroundColor: palette.amberSoft,
          pointBackgroundColor: palette.amber,
          pointBorderColor: '#fff',
          pointRadius: 3
        }]
      },
      options: $.extend(true, {}, commonOptions, {
        legend: { display: false },
        scale: {
          angleLines: { color: 'rgba(15,23,42,0.12)' },
          gridLines: { color: 'rgba(15,23,42,0.08)' },
          pointLabels: { fontColor: '#52667a' },
          ticks: {
            backdropColor: 'transparent',
            fontColor: '#8aa0b7',
            callback: function (value) { return moneyFormat(value); }
          }
        }
      })
    });

    new Chart(document.getElementById('dfTopProducts').getContext('2d'), {
      type: 'bar',
      data: {
        labels: topProductLabels,
        datasets: [{
          label: 'Quantity',
          data: topProductQty,
          backgroundColor: [
            'rgba(37,99,235,0.75)',
            'rgba(15,118,110,0.72)',
            'rgba(245,158,11,0.72)',
            'rgba(124,58,237,0.72)',
            'rgba(220,38,38,0.68)',
            'rgba(59,130,246,0.52)'
          ],
          borderRadius: 12
        }]
      },
      options: $.extend(true, {}, commonOptions, {
        legend: { display: false },
        scales: {
          xAxes: [{
            gridLines: { display: false },
            ticks: {
              fontColor: '#6b7c93',
              autoSkip: false,
              callback: function (value) {
                return value.length > 12 ? value.substring(0, 12) + '...' : value;
              }
            }
          }],
          yAxes: [{
            gridLines: { color: palette.grid },
            ticks: {
              fontColor: '#6b7c93',
              callback: function (value) { return moneyFormat(value); }
            }
          }]
        }
      })
    });
  })();
</script>
