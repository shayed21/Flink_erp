<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Setting</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Setting</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Setting</h3>
            </div>

            <div class="card-body">
              <div class="row">
                <?php if($_SESSION['category'] == 1){ ?>
                <div class="col-md-3 col-sm-6 col-12">
                  <a href="<?php echo base_url('Category') ?>" > 
                    <div class="info-box bg-info">
                      <span class="info-box-icon"><i class="fas fa-align-center"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Category</span>
                        <span class="info-box-number"><?php echo $category; ?></span>
                      </div>
                    </div>
                  </a>
                </div>
                <?php } if($_SESSION['sub_category'] == 1){ ?>
                <div class="col-md-3 col-sm-6 col-12">
                  <a href="<?php echo base_url('subCategory') ?>" > 
                    <div class="info-box bg-info">
                      <span class="info-box-icon"><i class="fas fa-align-center"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Sub Category</span>
                        <span class="info-box-number"><?php echo $scategory; ?></span>
                      </div>
                    </div>
                  </a>
                </div>
                <?php } if($_SESSION['units'] == 1){ ?>
                <div class="col-md-3 col-sm-6 col-12">
                  <a href="<?php echo base_url('Unit') ?>" > 
                    <div class="info-box bg-success">
                      <span class="info-box-icon"><i class="fas fa-align-center"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Unit</span>
                        <span class="info-box-number"><?php echo $unit; ?></span>
                      </div>
                    </div>
                  </a>
                </div>
                <?php } if($_SESSION['user_type'] == 1){ ?>
                <div class="col-md-3 col-sm-6 col-12">
                  <a href="<?php echo base_url('uRole') ?>" > 
                    <div class="info-box bg-warning">
                      <span class="info-box-icon"><i class="fas fa-align-center"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">User Type</span>
                        <span class="info-box-number"><?php echo $utype; ?></span>
                      </div>
                    </div>
                  </a>
                </div>
                <?php } if($_SESSION['location'] == 1){ ?>
                <div class="col-md-3 col-sm-6 col-12">
                  <a href="<?php echo base_url('company') ?>" > 
                    <div class="info-box bg-danger">
                      <span class="info-box-icon"><i class="fas fa-align-center"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Location</span>
                        <span class="info-box-number"><?php echo $warehouse; ?></span>
                      </div>
                    </div>
                  </a>
                </div>
                <?php } if($_SESSION['department'] == 1){ ?>
                <div class="col-md-3 col-sm-6 col-12">
                  <a href="<?php echo base_url('Department') ?>" > 
                    <div class="info-box bg-info">
                      <span class="info-box-icon"><i class="fas fa-align-center"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Department</span>
                        <span class="info-box-number"><?php echo $department; ?></span>
                      </div>
                    </div>
                  </a>
                </div>
                <?php } if($_SESSION['designation'] == 1){ ?>
                <div class="col-md-3 col-sm-6 col-12">
                  <a href="<?php echo base_url('Designation') ?>" > 
                    <div class="info-box bg-success">
                      <span class="info-box-icon"><i class="fas fa-align-center"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Designation</span>
                        <span class="info-box-number"><?php echo $designation; ?></span>
                      </div>
                    </div>
                  </a>
                </div>
                <?php } if($_SESSION['book_size'] == 1){ ?>
                <div class="col-md-3 col-sm-6 col-12">
                  <a href="<?php echo base_url('BookSize') ?>" > 
                    <div class="info-box bg-success">
                      <span class="info-box-icon"><i class="fas fa-align-center"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Book Size</span>
                        <span class="info-box-number"><?php echo $size; ?></span>
                      </div>
                    </div>
                  </a>
                </div>
                <?php } if($_SESSION['warehouse'] == 1){ ?>
                <div class="col-md-3 col-sm-6 col-12">
                  <a href="<?php echo base_url() ?>warehouse" > 
                    <div class="info-box bg-info">
                      <span class="info-box-icon"><i class="fas fa-align-center"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Company</span>
                        <span class="info-box-number"><?php echo $company; ?></span>
                      </div>
                    </div>
                  </a>
                </div>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>