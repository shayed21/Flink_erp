  <style>
    .notification-badge {
      position: absolute;
      top: 8px;
      right: 8px;
      background-color: red;
      color: white;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      font-size: 12px;
      display: flex;
      justify-content: center;
      align-items: center;
      }
    .mt-2, .my-2 {
      margin-top: 0rem!important;
      }
    .nav-pills .nav-link {
      color: #000000;
      }

    .nav-pills .nav-link:not(.active):hover {
      color: blue;
      }
    .nav-sidebar li.active a {
      background-color: #001e91;
      color: white;
      }
    .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
      color: #fff;
      background-color: #001e91;
      }
    .goog-te-gadget-simple {
      background-color: #B9E9FC !important;
      border-radius: 2rem;
      }
    #google_translate_element img{
      /*background-color: #B9E9FC;*/
      border-radius: 2rem;
      }
  </style>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-dark" style="background-color: #001e91; ">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
      </ul>
      <ul class="navbar-nav ml-auto" style="display:flex;justify-content:center;align-items:center;">
        <?php if($_SESSION['alert_report'] == 1){ ?>
        <li class="nav-item">
          <div class="nav-link" id="alert" style="font-size: 2rem; margin-top: -20px;">
            <a href="<?php echo base_url(); ?>lowStock" style="color: yellow;">
              <i class="fas fa-exclamation-circle" title="Stock Alert"></i>
              <span class="notification-badge"><?php echo $this->session->userdata('low_stock_count'); ?></span> 
            </a>
          </div>
        </li>
        <?php } ?>
        <li class="nav-item">
             <!--Translate Button -->
          <div class="nav-link" id="google_translate_element" style="font-size: 3rem;"></div>
        </li>
        <?php if($_SESSION['possale'] == 1){ ?>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url(); ?>posSales" style="background-color: #B9E9FC; padding: 7px 10px 10px 10px; border-radius: 20px; color: black;box-shadow: 1px 1px 5px 2px #7f8183;" >
            <i class="fa fa-th-large"></i> POS SALE
          </a>
        </li>
        <?php } ?>
        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#"><?= $_SESSION['name'] ?>&nbsp;&nbsp;&nbsp;<i class="fas fa-angle-down"></i></a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <!--<a href="<?php echo base_url(); ?>myProfile" class="dropdown-item">My Profile</a>-->
            <?php if($_SESSION['comprofile'] == 1){ ?>
            <div class="dropdown-divider"></div>
            <a href="<?php echo base_url(); ?>comProfile" class="dropdown-item">Company Profile</a>
            <?php } ?>
            <div class="dropdown-divider"></div>
            <a href="<?php echo base_url(); ?>aSetting" class="dropdown-item">Change Password</a>
            <div class="dropdown-divider"></div>
            <a href="<?php echo base_url(); ?>Login/logout" class="dropdown-item">Logout</a>
          </div>
        </li>
      </ul>
    </nav>
    <aside class="main-sidebar elevation-4" style="background-color: #B9E9FC;">
      <a href="<?php echo base_url(); ?>Dashboard" class="brand-link">
      <?php $company = $this->pm->company_details(); ?>
      <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" alt="Logo" class="brand-image" style="margin-left: 0px; opacity: .8">
      
      <!--<span class="brand-text font-weight-light"><?= $_SESSION['compname'] ?></span>-->
      </a>
      <hr style="margin-top: 2rem !important;">
      <div class="sidebar">
        <!--<div class="mt-3 mb-3" style="text-align: center;">-->
        <!--  <a href="<?php echo base_url(); ?>posSales" style="background-color: #fff; padding: 10px; border-radius: 20px; color: #000;" ><i class="fa fa-plus"></i> POS SALE</a>-->
        <!--</div>-->

        <?php $this->load->view('sidebar/sidebar'); ?>

      </div>
    </aside>