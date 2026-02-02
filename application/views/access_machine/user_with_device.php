<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Employee List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Machine</li>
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
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Employee List</h3>
              </div>

              <div class="card-body table-responsive ">
                <table id="example" class="table table-bordered" >
                  <thead>
                    <tr>
                      <!--<th style="width: 5%;">#SN.</th>-->
                      <th>User ID</th>
                      <th>User Name</th>
                      <th style="width: 13%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    // echo '<pre>';print_r($user_with_device);
                    foreach ($user_with_device as $key => $value) { 
                    $i++;
                    ?>
                    <tr class="gradeX">      
                      <!--<td><?php echo $i; ?></td>-->
                      <td><?php echo $value->registraton_id; ?></td>
                      <td><?php echo $value->username; ?></td>  
                      <td></td>
                    </tr>   
                    <?php } ?> 
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>
