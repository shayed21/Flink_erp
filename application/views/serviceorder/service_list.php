<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
  
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1>Service Orders</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Service Orders</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <?php if($this->session->userdata('exception')){ ?>
          <?php echo $this->session->userdata('exception'); $this->session->unset_userdata('exception'); ?>
        <?php } ?>
        
        <!-- Summary Cards -->
        <div class="row mb-3">
          <?php
          $pending = 0; $inprogress = 0; $completed = 0; $delivered = 0;
          foreach($orders as $o){
            if($o->status == 'Pending') $pending++;
            else if($o->status == 'In Progress') $inprogress++;
            else if($o->status == 'Completed') $completed++;
            else if($o->status == 'Delivered') $delivered++;
          }
          ?>
          <div class="col-md-3">
            <div class="small-box bg-warning">
              <div class="inner"><h3><?php echo $pending; ?></h3><p>Pending</p></div>
              <div class="icon"><i class="fas fa-clock"></i></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="small-box bg-info">
              <div class="inner"><h3><?php echo $inprogress; ?></h3><p>In Progress</p></div>
              <div class="icon"><i class="fas fa-tools"></i></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="small-box bg-success">
              <div class="inner"><h3><?php echo $completed; ?></h3><p>Completed</p></div>
              <div class="icon"><i class="fas fa-check-circle"></i></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="small-box bg-secondary">
              <div class="inner"><h3><?php echo $delivered; ?></h3><p>Delivered</p></div>
              <div class="icon"><i class="fas fa-truck"></i></div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <div class="df-card-header">
                  <h3 class="card-title df-card-title"><i class="fas fa-tools mr-2"></i>All Service Orders</h3>
                  <div class="df-card-actions">
                    <a href="<?php echo base_url(); ?>newServiceOrder" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp;New Service Order</a>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <table id="example" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Service No</th>
                      <th>Customer</th>
                      <th>Mobile</th>
                      <th>Product</th>
                      <th>Problem</th>
                      <th>Service Date</th>
                      <th>Expected</th>
                      <th>Charge</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i=0; foreach($orders as $o){ $i++; ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><strong><?php echo $o->service_no; ?></strong></td>
                      <td><?php echo $o->customer_name; ?></td>
                      <td><?php echo $o->customer_mobile; ?></td>
                      <td><?php echo $o->pName ? $o->pName : ($o->product_name ? $o->product_name : '-'); ?></td>
                      <td><?php echo $o->problem_name ? $o->problem_name : '-'; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($o->service_date)); ?></td>
                      <td><?php echo $o->expected_date ? date('d-m-Y', strtotime($o->expected_date)) : '-'; ?></td>
                      <td><?php echo number_format($o->service_charge, 2); ?></td>
                      <td>
                        <?php 
                        $badge = 'secondary';
                        if($o->status == 'Pending') $badge = 'warning';
                        else if($o->status == 'In Progress') $badge = 'info';
                        else if($o->status == 'Completed') $badge = 'success';
                        else if($o->status == 'Delivered') $badge = 'secondary';
                        ?>
                        <span class="badge badge-<?php echo $badge; ?>"><?php echo $o->status; ?></span>
                      </td>
                      <td>
                        <div class="df-actions">
                          <a class="df-action df-action--view" href="<?php echo base_url().'viewService/'.$o->so_id; ?>" title="View"><i class="fa fa-eye"></i></a>
                          <?php if($o->status == 'Pending'){ ?>
                          <a class="df-action df-action--delete" href="<?php echo base_url().'Serviceorder/delete_service/'.$o->so_id; ?>" onclick="return confirm('Delete this service order?');" title="Delete"><i class="fa fa-trash"></i></a>
                          <?php } ?>
                        </div>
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

<?php $this->load->view('sidebar/sidebar'); ?>
<?php $this->load->view('footer/footer'); ?>
