<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Work Schedule</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Work Schedule</li>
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
                <h3 class="card-title">Work Schedule List</h3>
                <?php if($_SESSION['new_schedule'] == 1){ ?>
                <a href="<?php echo site_url() ?>newWSchedule" class="btn btn-outline-success" style="float: right;" ><i class="fa fa-plus" style="margin-right: 10px;"></i>New Work Schedule</a>
                <?php } ?>
              </div>

              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered" >
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Date</th>
                      <th>Title</th>
                      <th style="width: 13%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($schedule as $value) {
                    $i++;
                    ?>
                    <tr class="gradeX">
                      <td><?php echo $i; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($value['wsDate'])); ?></td>
                      <td><?php echo $value['wsTitle']; ?></td>
                      <td>
                        <a class="btn btn-info btn-xs" href="<?php echo site_url().'viewWSchedule/'.$value['wsid']; ?>"><i class="fa fa-eye"></i></a>
                        <?php if($_SESSION['edit_schedule'] == 1){ ?>
                        <a class="btn btn-success btn-xs" href="<?php echo site_url().'editWSchedule/'.$value['wsid']; ?>"><i class="fa fa-edit"></i></a>
                        <?php } if($_SESSION['delete_schedule'] == 1){ ?>
                        <a class="btn btn-danger btn-xs" href="<?php echo site_url('Workschedule/delete_work_schedule').'/'.$value['wsid']; ?>" onclick="return confirm('Are you sure you want to delete this Work Schedule ?');" ><i class="fa fa-trash"></i></a>
                        <?php } ?>
                      </td>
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