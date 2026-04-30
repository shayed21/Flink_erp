<?php
$companyName = !empty($company->com_name) ? $company->com_name : (isset($_SESSION['compname']) ? $_SESSION['compname'] : 'Your company');
$salaryRow = isset($salary_structure['row']) ? $salary_structure['row'] : null;
$salaryTotal = isset($salary_structure['total']) ? (float) $salary_structure['total'] : 0;
$attendanceRate = isset($stats['attendance_rate']) ? max(0, min(100, (float) $stats['attendance_rate'])) : 0;
$quickActions = array_slice($quick_actions, 0, 4);
$payrollTrendJson = json_encode($payroll_trend);
$attendanceTrendJson = json_encode($attendance_trend);
$leaveStatusJson = json_encode($leave_status);
?>

<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

<style>
  .payroll-hub {
    --ph-bg: linear-gradient(180deg, #eef5fb 0%, #f7fbff 100%);
    --ph-surface: rgba(255, 255, 255, 0.92);
    --ph-surface-strong: #ffffff;
    --ph-border: #dbe6f2;
    --ph-text: #12263f;
    --ph-muted: #6b7f94;
    --ph-primary: #0f766e;
    --ph-secondary: #123a63;
    --ph-accent: #2563eb;
    --ph-warning: #d97706;
    --ph-danger: #dc2626;
    --ph-success: #0f766e;
    --ph-shadow: 0 18px 44px rgba(15, 23, 42, 0.08);
  }

  .payroll-hub.content-wrapper {
    min-height: calc(100vh - 57px);
    background: var(--ph-bg);
  }

  .ph-title {
    margin: 0;
    color: var(--ph-text);
    font-size: 1.95rem;
    font-weight: 800;
  }

  .ph-hero {
    position: relative;
    overflow: hidden;
    margin-bottom: 1.5rem;
    border-radius: 32px;
    padding: 2rem;
    color: #fff;
    background:
      radial-gradient(circle at top right, rgba(255, 255, 255, 0.16), transparent 24%),
      radial-gradient(circle at bottom left, rgba(96, 165, 250, 0.24), transparent 28%),
      linear-gradient(135deg, #0f172a 0%, #123a63 38%, #0f766e 100%);
    box-shadow: var(--ph-shadow);
  }

  .ph-hero::after {
    content: "";
    position: absolute;
    right: -100px;
    bottom: -100px;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
  }

  .ph-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.95rem;
    padding: 0.5rem 0.95rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    font-size: 0.8rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
  }

  .ph-hero h2 {
    margin: 0 0 0.7rem;
    font-size: 2.4rem;
    font-weight: 800;
    line-height: 1.08;
  }

  .ph-hero p {
    max-width: 720px;
    margin: 0;
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.7;
  }

  .ph-action-row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.85rem;
    margin-top: 1.35rem;
  }

  .ph-action {
    display: inline-flex;
    align-items: center;
    gap: 0.7rem;
    padding: 0.85rem 1rem;
    border-radius: 18px;
    color: #fff;
    text-decoration: none;
    border: 1px solid rgba(255, 255, 255, 0.14);
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(12px);
    transition: transform 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
  }

  .ph-action:hover {
    color: #fff;
    text-decoration: none;
    transform: translateY(-2px);
    background: rgba(255, 255, 255, 0.16);
    box-shadow: 0 16px 32px rgba(15, 23, 42, 0.18);
  }

  .ph-action__icon {
    width: 42px;
    height: 42px;
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.16);
    font-size: 1rem;
  }

  .ph-action__label {
    font-weight: 800;
  }

  .ph-action__meta {
    display: block;
    font-size: 0.82rem;
    color: rgba(255, 255, 255, 0.72);
  }

  .ph-hero-stack {
    position: relative;
    z-index: 1;
    display: grid;
    gap: 0.9rem;
  }

  .ph-glass {
    padding: 1rem 1.05rem;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.14);
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(14px);
  }

  .ph-glass__label {
    color: rgba(255, 255, 255, 0.72);
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
  }

  .ph-glass__value {
    margin-top: 0.35rem;
    font-size: 1.45rem;
    font-weight: 800;
  }

  .ph-glass__meta {
    margin-top: 0.25rem;
    font-size: 0.84rem;
    color: rgba(255, 255, 255, 0.7);
  }

  .ph-stat-grid {
    margin-bottom: 1.5rem;
  }

  .ph-stat-card {
    height: 100%;
    padding: 1.2rem 1.25rem;
    border-radius: 24px;
    border: 1px solid var(--ph-border);
    background: var(--ph-surface);
    box-shadow: var(--ph-shadow);
  }

  .ph-stat-card__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
  }

  .ph-stat-card__label {
    color: var(--ph-muted);
    font-size: 0.8rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .ph-stat-card__value {
    margin-top: 0.45rem;
    color: var(--ph-text);
    font-size: 1.95rem;
    font-weight: 800;
    line-height: 1;
  }

  .ph-stat-card__meta {
    margin-top: 0.7rem;
    color: var(--ph-muted);
    font-size: 0.92rem;
  }

  .ph-stat-card__icon {
    width: 48px;
    height: 48px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.1rem;
    box-shadow: 0 12px 24px rgba(37, 99, 235, 0.2);
  }

  .ph-panel {
    height: 100%;
    border-radius: 28px;
    border: 1px solid var(--ph-border);
    background: var(--ph-surface);
    box-shadow: var(--ph-shadow);
    overflow: hidden;
  }

  .ph-panel__head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 1.3rem 1.35rem 0;
  }

  .ph-panel__title {
    margin: 0;
    color: var(--ph-text);
    font-size: 1.08rem;
    font-weight: 800;
  }

  .ph-panel__subtitle {
    margin-top: 0.25rem;
    color: var(--ph-muted);
    font-size: 0.9rem;
  }

  .ph-panel__pill {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.5rem 0.8rem;
    border-radius: 999px;
    background: #eef5ff;
    color: var(--ph-accent);
    font-size: 0.82rem;
    font-weight: 700;
  }

  .ph-panel__body {
    padding: 1rem 1.35rem 1.35rem;
  }

  .ph-chart {
    min-height: 320px;
  }

  .ph-chart--sm {
    min-height: 230px;
  }

  .ph-setup-grid,
  .ph-module-grid,
  .ph-feed-list,
  .ph-workflow {
    display: grid;
    gap: 0.9rem;
  }

  .ph-setup-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .ph-setup-card {
    padding: 1rem;
    border-radius: 18px;
    background: #f7fbff;
    border: 1px solid #e6eef7;
  }

  .ph-setup-card__label {
    color: var(--ph-muted);
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  .ph-setup-card__value {
    margin-top: 0.35rem;
    color: var(--ph-text);
    font-size: 1.25rem;
    font-weight: 800;
  }

  .ph-setup-card__meta {
    margin-top: 0.25rem;
    color: var(--ph-muted);
    font-size: 0.84rem;
  }

  .ph-progress {
    height: 10px;
    margin-top: 0.8rem;
    border-radius: 999px;
    background: #e5edf5;
    overflow: hidden;
  }

  .ph-progress span {
    display: block;
    height: 100%;
    border-radius: inherit;
  }

  .ph-workflow {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }

  .ph-step {
    position: relative;
    padding: 1.15rem 1.1rem;
    border-radius: 22px;
    border: 1px solid var(--ph-border);
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
  }

  .ph-step__index {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 800;
    background: linear-gradient(135deg, var(--ph-secondary), var(--ph-primary));
    box-shadow: 0 10px 20px rgba(15, 118, 110, 0.18);
  }

  .ph-step__title {
    margin: 0.9rem 0 0.35rem;
    color: var(--ph-text);
    font-size: 1rem;
    font-weight: 800;
  }

  .ph-step__text {
    color: var(--ph-muted);
    font-size: 0.9rem;
    line-height: 1.6;
  }

  .ph-module-group {
    margin-bottom: 1.5rem;
  }

  .ph-module-group:last-child {
    margin-bottom: 0;
  }

  .ph-module-group__head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 1rem;
  }

  .ph-module-group__title {
    margin: 0;
    color: var(--ph-text);
    font-size: 1.25rem;
    font-weight: 800;
  }

  .ph-module-group__desc {
    margin-top: 0.2rem;
    color: var(--ph-muted);
  }

  .ph-module-group__badge {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.55rem 0.8rem;
    border-radius: 999px;
    background: #eaf5f2;
    color: var(--ph-primary);
    font-weight: 800;
  }

  .ph-module-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }

  .ph-module {
    height: 100%;
    display: block;
    padding: 1rem;
    border-radius: 22px;
    text-decoration: none;
    color: inherit;
    border: 1px solid var(--ph-border);
    background: var(--ph-surface-strong);
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.04);
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
  }

  .ph-module:hover {
    text-decoration: none;
    color: inherit;
    transform: translateY(-4px);
    border-color: #b8d0e7;
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.1);
  }

  .ph-module__icon {
    width: 48px;
    height: 48px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.85rem;
    color: #fff;
    font-size: 1.05rem;
    background: linear-gradient(135deg, var(--ph-accent), #60a5fa);
    box-shadow: 0 12px 24px rgba(37, 99, 235, 0.18);
  }

  .ph-module__title {
    color: var(--ph-text);
    font-size: 0.98rem;
    font-weight: 800;
  }

  .ph-module__text {
    margin-top: 0.35rem;
    color: var(--ph-muted);
    font-size: 0.88rem;
    line-height: 1.55;
  }

  .ph-feed {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    padding: 0.95rem 1rem;
    border-radius: 18px;
    border: 1px solid #e7eef7;
    background: #fff;
  }

  .ph-feed__main {
    min-width: 0;
  }

  .ph-feed__title {
    color: var(--ph-text);
    font-weight: 800;
  }

  .ph-feed__sub {
    margin-top: 0.2rem;
    color: var(--ph-muted);
    font-size: 0.86rem;
  }

  .ph-feed__value {
    white-space: nowrap;
    color: var(--ph-text);
    font-weight: 800;
  }

  .ph-status {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.36rem 0.68rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
  }

  .ph-status--success {
    color: #0f766e;
    background: #e8faf4;
  }

  .ph-status--warning {
    color: #b45309;
    background: #fff4e5;
  }

  .ph-status--danger {
    color: #b91c1c;
    background: #fef0f0;
  }

  .ph-status--info {
    color: #1d4ed8;
    background: #eef5ff;
  }

  .ph-empty {
    padding: 1rem;
    border-radius: 18px;
    border: 1px dashed #cfe0f1;
    color: var(--ph-muted);
    text-align: center;
    background: #f8fbfe;
  }

  @media (max-width: 1199.98px) {
    .ph-module-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 991.98px) {
    .ph-hero {
      padding: 1.6rem;
    }

    .ph-hero h2 {
      font-size: 2rem;
    }

    .ph-workflow {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 767.98px) {
    .ph-title {
      font-size: 1.55rem;
    }

    .ph-setup-grid,
    .ph-module-grid {
      grid-template-columns: 1fr;
    }

    .ph-panel__head,
    .ph-feed {
      align-items: flex-start;
    }
  }
</style>

<div class="content-wrapper payroll-hub">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="ph-title">Payroll Command Center</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item active">Payroll</li>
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
      <div class="ph-hero">
        <div class="row align-items-center">
          <div class="col-xl-8">
            <div class="ph-eyebrow">
              <i class="fas fa-bolt"></i>
              Low-click payroll workspace
            </div>
            <h2><?php echo html_escape($companyName); ?> can now run payroll from one fast, modern control center.</h2>
            <p>
              Open salary runs, attendance, leave, bonus setup, and payroll reports without hopping through scattered menus.
              This layout is built to reduce clicks, surface what is pending, and make the payroll module feel client-ready.
            </p>

            <?php if (!empty($quickActions)) { ?>
            <div class="ph-action-row">
              <?php foreach ($quickActions as $action) { ?>
              <a href="<?php echo site_url($action['route']); ?>" class="ph-action">
                <span class="ph-action__icon"><i class="<?php echo $action['icon']; ?>"></i></span>
                <span>
                  <span class="ph-action__label"><?php echo html_escape($action['label']); ?></span>
                  <span class="ph-action__meta"><?php echo html_escape($action['detail']); ?></span>
                </span>
              </a>
              <?php } ?>
            </div>
            <?php } ?>
          </div>

          <div class="col-xl-4">
            <div class="ph-hero-stack">
              <div class="ph-glass">
                <div class="ph-glass__label">Current Month</div>
                <div class="ph-glass__value"><?php echo date('F Y'); ?></div>
                <div class="ph-glass__meta"><?php echo number_format($stats['payout_count']); ?> payment rows processed this month</div>
              </div>
              <div class="ph-glass">
                <div class="ph-glass__label">Attendance Coverage</div>
                <div class="ph-glass__value"><?php echo number_format($attendanceRate, 1); ?>%</div>
                <div class="ph-glass__meta"><?php echo number_format($stats['attendance_today']); ?> present out of <?php echo number_format($stats['active_employees']); ?> active staff</div>
              </div>
              <div class="ph-glass">
                <div class="ph-glass__label">Setup Readiness</div>
                <div class="ph-glass__value"><?php echo number_format($stats['setup_score'], 0); ?>%</div>
                <div class="ph-glass__meta"><?php echo $stats['pending_leaves']; ?> leave requests pending review right now</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row ph-stat-grid">
        <div class="col-xl-3 col-md-6 mb-3">
          <div class="ph-stat-card">
            <div class="ph-stat-card__top">
              <div>
                <div class="ph-stat-card__label">Active Employees</div>
                <div class="ph-stat-card__value"><?php echo number_format($stats['active_employees']); ?></div>
              </div>
              <span class="ph-stat-card__icon" style="background:linear-gradient(135deg,#123a63,#2563eb);"><i class="fas fa-users"></i></span>
            </div>
            <div class="ph-stat-card__meta">Staff base currently available for salary processing and attendance capture.</div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="ph-stat-card">
            <div class="ph-stat-card__top">
              <div>
                <div class="ph-stat-card__label">Monthly Payout</div>
                <div class="ph-stat-card__value"><?php echo number_format($stats['payout_total'], 2); ?></div>
              </div>
              <span class="ph-stat-card__icon" style="background:linear-gradient(135deg,#0f766e,#14b8a6);"><i class="fas fa-money-bill-wave"></i></span>
            </div>
            <div class="ph-stat-card__meta"><?php echo number_format($stats['payout_count']); ?> payroll rows generated for <?php echo date('F'); ?>.</div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="ph-stat-card">
            <div class="ph-stat-card__top">
              <div>
                <div class="ph-stat-card__label">Present Today</div>
                <div class="ph-stat-card__value"><?php echo number_format($stats['attendance_today']); ?></div>
              </div>
              <span class="ph-stat-card__icon" style="background:linear-gradient(135deg,#2563eb,#60a5fa);"><i class="fas fa-user-check"></i></span>
            </div>
            <div class="ph-stat-card__meta">Live attendance coverage is running at <?php echo number_format($attendanceRate, 1); ?>% today.</div>
          </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
          <div class="ph-stat-card">
            <div class="ph-stat-card__top">
              <div>
                <div class="ph-stat-card__label">Pending Leaves</div>
                <div class="ph-stat-card__value"><?php echo number_format($stats['pending_leaves']); ?></div>
              </div>
              <span class="ph-stat-card__icon" style="background:linear-gradient(135deg,#d97706,#f59e0b);"><i class="fas fa-hourglass-half"></i></span>
            </div>
            <div class="ph-stat-card__meta">Requests that still need approval or action from the payroll team.</div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-xl-8 mb-3">
          <div class="ph-panel">
            <div class="ph-panel__head">
              <div>
                <h3 class="ph-panel__title">Payroll Momentum</h3>
                <div class="ph-panel__subtitle">Monthly payout value and processed rows over the last six payroll cycles.</div>
              </div>
              <div class="ph-panel__pill">
                <i class="fas fa-chart-line"></i>
                Six-month payroll trend
              </div>
            </div>
            <div class="ph-panel__body">
              <div class="ph-chart">
                <canvas id="phPayrollTrend"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-4 mb-3">
          <div class="ph-panel mb-3">
            <div class="ph-panel__head">
              <div>
                <h3 class="ph-panel__title">Setup Health</h3>
                <div class="ph-panel__subtitle">Payroll readiness at a glance so the next run does not stall.</div>
              </div>
              <div class="ph-panel__pill">
                <i class="fas fa-shield-check"></i>
                <?php echo number_format($stats['setup_score'], 0); ?>% ready
              </div>
            </div>
            <div class="ph-panel__body">
              <div class="ph-setup-grid">
                <div class="ph-setup-card">
                  <div class="ph-setup-card__label">Salary Structure</div>
                  <div class="ph-setup-card__value"><?php echo number_format($salaryTotal, 0); ?>%</div>
                  <div class="ph-setup-card__meta"><?php echo $salaryTotal >= 100 ? 'Balanced and ready for calculation.' : 'Needs adjustment to reach 100%.'; ?></div>
                  <div class="ph-progress"><span style="width: <?php echo min(100, $salaryTotal); ?>%; background:linear-gradient(135deg,#2563eb,#60a5fa);"></span></div>
                </div>
                <div class="ph-setup-card">
                  <div class="ph-setup-card__label">Office Time</div>
                  <div class="ph-setup-card__value"><?php echo !empty($office_time) ? date('h:i A', strtotime($office_time->off_start)) . ' - ' . date('h:i A', strtotime($office_time->off_end)) : 'Missing'; ?></div>
                  <div class="ph-setup-card__meta"><?php echo !empty($office_time) ? 'Active shift window is configured.' : 'No active office time is selected.'; ?></div>
                  <div class="ph-progress"><span style="width: <?php echo !empty($office_time) ? 100 : 20; ?>%; background:linear-gradient(135deg,#0f766e,#14b8a6);"></span></div>
                </div>
                <div class="ph-setup-card">
                  <div class="ph-setup-card__label">Working Days</div>
                  <div class="ph-setup-card__value"><?php echo !empty($working_day) ? number_format($working_day->workday) . ' days' : 'Missing'; ?></div>
                  <div class="ph-setup-card__meta"><?php echo !empty($working_day) ? 'Latest working-day setup is available.' : 'Add working days to improve salary accuracy.'; ?></div>
                  <div class="ph-progress"><span style="width: <?php echo !empty($working_day) ? 100 : 24; ?>%; background:linear-gradient(135deg,#d97706,#f59e0b);"></span></div>
                </div>
                <div class="ph-setup-card">
                  <div class="ph-setup-card__label">Bonus Layer</div>
                  <div class="ph-setup-card__value"><?php echo number_format($stats['festival_bonus_count']); ?> / <?php echo number_format($stats['performance_bonus_total'], 2); ?></div>
                  <div class="ph-setup-card__meta">Festival rules and this month’s performance bonus total.</div>
                  <div class="ph-progress"><span style="width: <?php echo $stats['festival_bonus_count'] > 0 || $stats['performance_bonus_total'] > 0 ? 100 : 30; ?>%; background:linear-gradient(135deg,#7c3aed,#a855f7);"></span></div>
                </div>
              </div>
            </div>
          </div>

          <div class="ph-panel">
            <div class="ph-panel__head">
              <div>
                <h3 class="ph-panel__title">Leave Status</h3>
                <div class="ph-panel__subtitle">Approval pressure and leave movement in one clean glance.</div>
              </div>
              <div class="ph-panel__pill">
                <i class="fas fa-chart-pie"></i>
                Approval split
              </div>
            </div>
            <div class="ph-panel__body">
              <div class="ph-chart--sm">
                <canvas id="phLeaveStatus"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-xl-12 mb-3">
          <div class="ph-panel">
            <div class="ph-panel__head">
              <div>
                <h3 class="ph-panel__title">Three-Step Payroll Flow</h3>
                <div class="ph-panel__subtitle">The module is organized so your payroll team can move from time capture to salary release with minimal friction.</div>
              </div>
              <div class="ph-panel__pill">
                <i class="fas fa-diagram-project"></i>
                Low-click workflow
              </div>
            </div>
            <div class="ph-panel__body">
              <div class="ph-workflow">
                <div class="ph-step">
                  <span class="ph-step__index">1</span>
                  <h4 class="ph-step__title">Capture Time</h4>
                  <div class="ph-step__text">Use attendance board, new attendance, or the machine feed to lock in daily staff presence before salary is calculated.</div>
                </div>
                <div class="ph-step">
                  <span class="ph-step__index">2</span>
                  <h4 class="ph-step__title">Clear Exceptions</h4>
                  <div class="ph-step__text">Review leave requests, validate salary structure, and confirm office timing so deductions and adjustments are reliable.</div>
                </div>
                <div class="ph-step">
                  <span class="ph-step__index">3</span>
                  <h4 class="ph-step__title">Run & Report</h4>
                  <div class="ph-step__text">Launch the payroll run, review payment rows, and move directly into payroll and attendance reports from the same workspace.</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <?php foreach ($module_groups as $group) { ?>
      <div class="ph-module-group">
        <div class="ph-module-group__head">
          <div>
            <h3 class="ph-module-group__title"><?php echo html_escape($group['title']); ?></h3>
            <div class="ph-module-group__desc"><?php echo html_escape($group['description']); ?></div>
          </div>
          <div class="ph-module-group__badge">
            <i class="fas fa-grid-2"></i>
            <?php echo count($group['items']); ?> tools
          </div>
        </div>

        <div class="ph-module-grid">
          <?php foreach ($group['items'] as $item) { ?>
          <a href="<?php echo site_url($item['route']); ?>" class="ph-module">
            <span class="ph-module__icon"><i class="<?php echo $item['icon']; ?>"></i></span>
            <div class="ph-module__title"><?php echo html_escape($item['label']); ?></div>
            <div class="ph-module__text"><?php echo html_escape($item['detail']); ?></div>
          </a>
          <?php } ?>
        </div>
      </div>
      <?php } ?>

      <div class="row">
        <div class="col-xl-4 mb-3">
          <div class="ph-panel">
            <div class="ph-panel__head">
              <div>
                <h3 class="ph-panel__title">Attendance Pulse</h3>
                <div class="ph-panel__subtitle">Present headcount across the last seven days.</div>
              </div>
              <div class="ph-panel__pill">
                <i class="fas fa-wave-square"></i>
                Seven-day view
              </div>
            </div>
            <div class="ph-panel__body">
              <div class="ph-chart--sm">
                <canvas id="phAttendanceTrend"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-4 mb-3">
          <div class="ph-panel">
            <div class="ph-panel__head">
              <div>
                <h3 class="ph-panel__title">Recent Payroll Runs</h3>
                <div class="ph-panel__subtitle">Latest employee payments processed in the system.</div>
              </div>
              <div class="ph-panel__pill">
                <i class="fas fa-receipt"></i>
                Latest 6 rows
              </div>
            </div>
            <div class="ph-panel__body">
              <div class="ph-feed-list">
                <?php if (!empty($recent_payments)) { ?>
                  <?php foreach ($recent_payments as $payment) { ?>
                  <div class="ph-feed">
                    <div class="ph-feed__main">
                      <div class="ph-feed__title"><?php echo html_escape($payment->empName); ?> <span class="ph-status ph-status--info"><?php echo html_escape($payment->empCode); ?></span></div>
                      <div class="ph-feed__sub"><?php echo date('M Y', strtotime($payment->year . '-' . str_pad($payment->month, 2, '0', STR_PAD_LEFT) . '-01')); ?> payroll batch</div>
                    </div>
                    <div class="ph-feed__value"><?php echo number_format($payment->tPayment, 2); ?></div>
                  </div>
                  <?php } ?>
                <?php } else { ?>
                <div class="ph-empty">No payroll rows have been generated yet.</div>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-4 mb-3">
          <div class="ph-panel">
            <div class="ph-panel__head">
              <div>
                <h3 class="ph-panel__title">Leave & Attendance Feed</h3>
                <div class="ph-panel__subtitle">The most recent staff exceptions and time events.</div>
              </div>
              <div class="ph-panel__pill">
                <i class="fas fa-stream"></i>
                Live workflow
              </div>
            </div>
            <div class="ph-panel__body">
              <div class="ph-feed-list">
                <?php if (!empty($recent_leaves)) { ?>
                  <?php foreach ($recent_leaves as $leave) { ?>
                  <?php
                  $leaveTone = 'warning';
                  if ($leave->status === 'Approve') { $leaveTone = 'success'; }
                  else if ($leave->status === 'Cancel') { $leaveTone = 'danger'; }
                  ?>
                  <div class="ph-feed">
                    <div class="ph-feed__main">
                      <div class="ph-feed__title"><?php echo html_escape($leave->empName); ?> <span class="ph-status ph-status--<?php echo $leaveTone; ?>"><?php echo html_escape($leave->status); ?></span></div>
                      <div class="ph-feed__sub"><?php echo html_escape($leave->leaveType); ?> • <?php echo number_format($leave->apply_day, 1); ?> days</div>
                    </div>
                    <div class="ph-feed__value"><?php echo date('d M', strtotime($leave->regdate)); ?></div>
                  </div>
                  <?php } ?>
                <?php } elseif (!empty($recent_attendance)) { ?>
                  <?php foreach ($recent_attendance as $attendance) { ?>
                  <div class="ph-feed">
                    <div class="ph-feed__main">
                      <div class="ph-feed__title"><?php echo html_escape($attendance->empName); ?></div>
                      <div class="ph-feed__sub">IN <?php echo html_escape($attendance->ain); ?> • OUT <?php echo html_escape($attendance->aout); ?></div>
                    </div>
                    <div class="ph-feed__value"><?php echo date('d M', strtotime($attendance->adate)); ?></div>
                  </div>
                  <?php } ?>
                <?php } else { ?>
                <div class="ph-empty">No recent leave or attendance events are available yet.</div>
                <?php } ?>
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
    if (typeof Chart === 'undefined') return;

    var payrollTrend = <?php echo $payrollTrendJson ? $payrollTrendJson : '{"labels":[],"amounts":[],"counts":[]}'; ?>;
    var attendanceTrend = <?php echo $attendanceTrendJson ? $attendanceTrendJson : '{"labels":[],"counts":[]}'; ?>;
    var leaveStatus = <?php echo $leaveStatusJson ? $leaveStatusJson : '{"Pending":0,"Approve":0,"Cancel":0}'; ?>;

    var payrollCtx = document.getElementById('phPayrollTrend');
    if (payrollCtx) {
      new Chart(payrollCtx.getContext('2d'), {
        type: 'bar',
        data: {
          labels: payrollTrend.labels,
          datasets: [
            {
              type: 'bar',
              label: 'Payout Amount',
              data: payrollTrend.amounts,
              backgroundColor: 'rgba(37, 99, 235, 0.76)',
              borderRadius: 14,
              borderSkipped: false
            },
            {
              type: 'line',
              label: 'Payroll Rows',
              data: payrollTrend.counts,
              borderColor: '#0f766e',
              backgroundColor: 'rgba(15, 118, 110, 0.18)',
              borderWidth: 3,
              fill: false,
              tension: 0.35,
              yAxisID: 'y1',
              pointBackgroundColor: '#0f766e',
              pointRadius: 4
            }
          ]
        },
        options: {
          maintainAspectRatio: false,
          interaction: { mode: 'index', intersect: false },
          plugins: {
            legend: { position: 'bottom' }
          },
          scales: {
            x: {
              grid: { display: false }
            },
            y: {
              beginAtZero: true,
              ticks: {
                callback: function (value) { return value.toLocaleString(); }
              }
            },
            y1: {
              beginAtZero: true,
              position: 'right',
              grid: { drawOnChartArea: false }
            }
          }
        }
      });
    }

    var attendanceCtx = document.getElementById('phAttendanceTrend');
    if (attendanceCtx) {
      new Chart(attendanceCtx.getContext('2d'), {
        type: 'line',
        data: {
          labels: attendanceTrend.labels,
          datasets: [{
            label: 'Present Staff',
            data: attendanceTrend.counts,
            borderColor: '#123a63',
            backgroundColor: 'rgba(18, 58, 99, 0.16)',
            borderWidth: 3,
            fill: true,
            tension: 0.35,
            pointRadius: 4,
            pointBackgroundColor: '#2563eb'
          }]
        },
        options: {
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false }
          },
          scales: {
            x: {
              grid: { display: false }
            },
            y: {
              beginAtZero: true
            }
          }
        }
      });
    }

    var leaveCtx = document.getElementById('phLeaveStatus');
    if (leaveCtx) {
      new Chart(leaveCtx.getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: ['Pending', 'Approved', 'Cancelled'],
          datasets: [{
            data: [leaveStatus.Pending || 0, leaveStatus.Approve || 0, leaveStatus.Cancel || 0],
            backgroundColor: ['#f59e0b', '#0f766e', '#dc2626'],
            borderWidth: 0,
            hoverOffset: 6
          }]
        },
        options: {
          maintainAspectRatio: false,
          cutout: '70%',
          plugins: {
            legend: { position: 'bottom' }
          }
        }
      });
    }
  })();
</script>
