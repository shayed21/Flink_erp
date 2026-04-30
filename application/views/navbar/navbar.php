<body class="hold-transition sidebar-mini devflink-theme">
  <div class="wrapper">
    <?php $company = $this->pm->company_details(); ?>
    <!-- ═══ TOP HEADER BAR ═══ -->
    <nav class="main-header navbar navbar-expand navbar-dark df-topbar">
      <!-- Left: Sidebar toggle -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link df-topbar-btn" data-widget="pushmenu" href="#" role="button" title="Toggle Menu"><i class="fas fa-bars"></i></a>
        </li>
      </ul>

      <!-- Right: Quick actions + user -->
      <ul class="navbar-nav ml-auto df-topbar-right">

        <!-- Calculator -->
        <li class="nav-item">
          <a class="nav-link df-topbar-btn" href="#" id="dfCalcToggle" title="Calculator"><i class="fas fa-calculator"></i></a>
        </li>

        <!-- Stock Alert -->
        <?php if($_SESSION['alert_report'] == 1){ ?>
        <li class="nav-item">
          <a class="nav-link df-topbar-btn df-topbar-btn--alert" href="<?php echo base_url(); ?>lowStock" title="Low Stock Alert">
            <i class="fas fa-bell"></i>
            <?php $lsc = $this->session->userdata('low_stock_count'); if($lsc > 0){ ?>
            <span class="df-badge"><?= $lsc; ?></span>
            <?php } ?>
          </a>
        </li>
        <?php } ?>

        <!-- POS Sale -->
        <?php if($_SESSION['possale'] == 1){ ?>
        <li class="nav-item">
          <a class="nav-link df-topbar-chip" href="<?php echo base_url(); ?>posSales" title="POS Sale">
            <i class="fa fa-th-large"></i> <span class="d-none d-md-inline">POS</span>
          </a>
        </li>
        <?php } ?>

        <!-- Language / Translate -->
        <li class="nav-item">
          <div class="nav-link df-topbar-btn df-translate-wrap" title="Language">
            <i class="fas fa-globe" id="dfLangIcon"></i>
            <div id="google_translate_element" class="df-translate-widget"></div>
          </div>
        </li>

        <!-- Fullscreen -->
        <li class="nav-item">
          <a class="nav-link df-topbar-btn" href="#" id="dfFullscreen" title="Fullscreen"><i class="fas fa-expand"></i></a>
        </li>

        <!-- User dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link df-topbar-user" data-toggle="dropdown" href="#">
            <span class="df-topbar-avatar"><i class="fas fa-user"></i></span>
            <span class="d-none d-md-inline"><?= $_SESSION['name']; ?></span>
            <i class="fas fa-chevron-down" style="font-size:10px;margin-left:4px;opacity:.6;"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-right df-dropdown">
            <div class="df-dropdown-header">
              <strong><?= $_SESSION['name']; ?></strong>
              <small><?= ($company && !empty($company->com_name)) ? $company->com_name : (isset($_SESSION['compname']) ? $_SESSION['compname'] : ''); ?></small>
            </div>
            <div class="dropdown-divider"></div>
            <?php if($_SESSION['comprofile'] == 1){ ?>
            <a href="<?php echo base_url(); ?>comProfile" class="dropdown-item"><i class="fas fa-building"></i> Company Profile</a>
            <?php } ?>
            <a href="<?php echo base_url(); ?>aSetting" class="dropdown-item"><i class="fas fa-key"></i> Change Password</a>
            <div class="dropdown-divider"></div>
            <a href="<?php echo base_url(); ?>Login/logout" class="dropdown-item df-dropdown-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </div>
        </li>
      </ul>
    </nav>

    <!-- ═══ SIDEBAR ═══ -->
    <aside class="main-sidebar elevation-4">
      <a href="<?php echo base_url(); ?>Dashboard" class="brand-link">
        <?php if($company && !empty($company->com_logo)){ ?>
          <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" alt="Company Logo" class="brand-image df-brand-logo">
        <?php } else { ?>
          <span class="df-brand-fallback">
            <span class="df-brand-fallback-icon"><i class="fas fa-layer-group"></i></span>
          </span>
        <?php } ?>
      </a>
      <div class="sidebar">
        <?php $this->load->view('sidebar/sidebar'); ?>
      </div>
    </aside>

<!-- ═══ CALCULATOR POPUP ═══ -->
<div id="dfCalcModal" class="df-calc-overlay" style="display:none;">
  <div class="df-calc-box">
    <div class="df-calc-head">
      <span>Calculator</span>
      <button type="button" id="dfCalcClose" class="df-calc-close">&times;</button>
    </div>
    <input type="text" id="dfCalcDisplay" class="df-calc-display" readonly>
    <div class="df-calc-keys">
      <button data-v="7">7</button><button data-v="8">8</button><button data-v="9">9</button><button data-v="/" class="df-calc-op">&divide;</button>
      <button data-v="4">4</button><button data-v="5">5</button><button data-v="6">6</button><button data-v="*" class="df-calc-op">&times;</button>
      <button data-v="1">1</button><button data-v="2">2</button><button data-v="3">3</button><button data-v="-" class="df-calc-op">&minus;</button>
      <button data-v="0">0</button><button data-v=".">.</button><button data-v="=" class="df-calc-eq">=</button><button data-v="+" class="df-calc-op">+</button>
      <button data-v="C" class="df-calc-clear" style="grid-column:span 4;">Clear</button>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',function(){
  // Calculator
  var d=document.getElementById('dfCalcDisplay'),expr='';
  document.getElementById('dfCalcToggle').addEventListener('click',function(e){e.preventDefault();document.getElementById('dfCalcModal').style.display='flex';d.value='';expr='';});
  document.getElementById('dfCalcClose').addEventListener('click',function(){document.getElementById('dfCalcModal').style.display='none';});
  document.getElementById('dfCalcModal').addEventListener('click',function(e){if(e.target===this)this.style.display='none';});
  document.querySelectorAll('.df-calc-keys button').forEach(function(b){
    b.addEventListener('click',function(){
      var v=this.getAttribute('data-v');
      if(v==='C'){expr='';d.value='';}
      else if(v==='='){try{d.value=eval(expr)||'';}catch(e){d.value='Error';}expr=d.value.toString();}
      else{expr+=v;d.value=expr;}
    });
  });
  // Fullscreen
  document.getElementById('dfFullscreen').addEventListener('click',function(e){
    e.preventDefault();
    if(!document.fullscreenElement){document.documentElement.requestFullscreen();}else{document.exitFullscreen();}
  });
});
</script>
