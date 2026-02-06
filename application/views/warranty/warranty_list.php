<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
  
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1>Warranty Claims</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Warranty Claims</li>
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
        
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <div class="df-card-header">
                  <h3 class="card-title df-card-title"><i class="fas fa-shield-alt mr-2"></i>Warranty Claims</h3>
                  <div class="df-card-actions">
                    <a href="<?php echo base_url(); ?>checkWarranty" class="btn btn-info"><i class="fa fa-search"></i>&nbsp;Check Warranty</a>
                    <a href="<?php echo base_url(); ?>newWarranty" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp;New Claim</a>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <table id="example" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Claim No</th>
                      <th>Invoice</th>
                      <th>Product</th>
                      <th>Claim Date</th>
                      <th>Warranty Expiry</th>
                      <th>Problem</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i=0; foreach($claims as $c){ $i++; ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><strong><?php echo $c->claim_no; ?></strong></td>
                      <td><?php echo $c->invoice; ?></td>
                      <td><?php echo $c->pName; ?> <small class="text-muted">(<?php echo $c->pCode; ?>)</small></td>
                      <td><?php echo date('d-m-Y', strtotime($c->claim_date)); ?></td>
                      <td><?php echo date('d-m-Y', strtotime($c->warranty_expiry)); ?></td>
                      <td><?php echo $c->problem_name ? $c->problem_name : '-'; ?></td>
                      <td>
                        <?php 
                        $badge = 'secondary';
                        if($c->status == 'Pending') $badge = 'warning';
                        else if($c->status == 'Approved') $badge = 'info';
                        else if($c->status == 'Fixed') $badge = 'success';
                        else if($c->status == 'Replaced') $badge = 'primary';
                        else if($c->status == 'Rejected') $badge = 'danger';
                        ?>
                        <span class="badge badge-<?php echo $badge; ?>"><?php echo $c->status; ?></span>
                      </td>
                      <td>
                        <div class="df-actions">
                          <a class="df-action df-action--view" href="<?php echo base_url().'viewWarranty/'.$c->wc_id; ?>" title="View"><i class="fa fa-eye"></i></a>
                          <?php if($c->status == 'Pending'){ ?>
                          <a class="df-action df-action--delete" href="<?php echo base_url().'Warranty/delete_claim/'.$c->wc_id; ?>" onclick="return confirm('Delete this warranty claim?');" title="Delete"><i class="fa fa-trash"></i></a>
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
