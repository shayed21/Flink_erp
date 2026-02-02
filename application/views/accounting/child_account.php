<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Particular Account</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Particular Account</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <?php
    $exception=$this->session->userdata('exception');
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
                <h3 class="card-title">Particular Account List</h3>
                <?php if($_SESSION['new_particular'] == 1){ ?>
                <a href="<?php echo site_url('newCAccount') ?>" class="btn btn-outline-success" style="float: right;" ><i class="fa fa-plus" style="margin-right:10px;"></i>Create</a>
                <?php } ?>
              </div>
              <div class="card-body">
                <table id="example" class="table table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Code</th>
                      <th>Ledger Name</th>
                      <th>Under</th>
                      <th>Opening Bal</th>
                      <!--<th>Account</th>-->
                      <!--<th>Groups</th>-->
                      <th>Status</th>
                      <th style="width: 9%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($caccount as $value) {
                    $i++;
                    ?>
                    <tr class="gradeX">
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value['chCode']; ?></td>
                      <td><?php echo $value['cadetails']; ?></td>
                      <td><?php echo $value['caType']; ?></td>
                      <td><?php echo number_format($value['chBalance'], 2); ?></td>
                      <!--<td><?php echo $value['catName']; ?></td>-->
                      <!--<td><?php echo $value['scaType']; ?></td>-->
                      <td><?php echo $value['status']; ?></td>
                      <td>
                        <?php if($_SESSION['edit_particular'] == 1){ ?>
                        <a class="btn btn-success btn-xs" href="<?php echo site_url().'editCAccount/'.$value['caid']; ?>" ><i class="fa fa-edit"></i></a>
                        <?php } if($_SESSION['delete_particular'] == 1){ ?>
                        <?php if($_SESSION['role'] < 3){ ?>
                        <a class="btn btn-danger btn-xs" href="<?php echo site_url('Chartofaccounting/delete_child_account').'/'.$value['caid']; ?>" onclick="return confirm('Are you sure you want to delete this Account ?');" ><i class="fa fa-trash"></i></a>
                        <?php } } ?>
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