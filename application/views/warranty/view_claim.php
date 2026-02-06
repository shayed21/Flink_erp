<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
  
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1>Warranty Claim: <?php echo $claim->claim_no; ?></h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>warrantyList">Warranty</a></li>
              <li class="breadcrumb-item active"><?php echo $claim->claim_no; ?></li>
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
          <!-- Claim Info -->
          <div class="col-md-8">
            <div class="card">
              <div class="card-header">
                <div class="df-card-header">
                  <h3 class="card-title df-card-title"><i class="fas fa-info-circle mr-2"></i>Claim Information</h3>
                  <div class="df-card-actions">
                    <?php 
                    $badge = 'secondary';
                    if($claim->status == 'Pending') $badge = 'warning';
                    else if($claim->status == 'Approved') $badge = 'info';
                    else if($claim->status == 'Fixed') $badge = 'success';
                    else if($claim->status == 'Replaced') $badge = 'primary';
                    else if($claim->status == 'Rejected') $badge = 'danger';
                    ?>
                    <span class="badge badge-<?php echo $badge; ?>" style="font-size:14px; padding:8px 16px;"><?php echo $claim->status; ?></span>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-bordered">
                  <tr><td width="30%"><strong>Claim No</strong></td><td><?php echo $claim->claim_no; ?></td></tr>
                  <tr><td><strong>Invoice</strong></td><td><a href="<?php echo base_url().'viewSale/'.$claim->said; ?>"><?php echo $claim->invoice; ?></a></td></tr>
                  <tr><td><strong>Customer</strong></td><td><?php echo $customer_name; ?> <?php echo $customer_mobile ? '('.$customer_mobile.')' : ''; ?></td></tr>
                  <tr><td><strong>Product</strong></td><td><?php echo $claim->pName; ?> <small class="text-muted">(<?php echo $claim->pCode; ?>)</small></td></tr>
                  <tr><td><strong>Brand</strong></td><td><?php echo $claim->brand_name ? $claim->brand_name : '-'; ?></td></tr>
                  <tr><td><strong>Quantity</strong></td><td><?php echo $claim->quantity; ?></td></tr>
                  <tr><td><strong>Claim Date</strong></td><td><?php echo date('d-m-Y', strtotime($claim->claim_date)); ?></td></tr>
                  <tr><td><strong>Sale Date</strong></td><td><?php echo date('d-m-Y', strtotime($claim->sale_date)); ?></td></tr>
                  <tr><td><strong>Warranty Period</strong></td><td><?php echo $claim->warranty_period ? $claim->warranty_period : 'N/A'; ?></td></tr>
                  <tr><td><strong>Warranty Expiry</strong></td><td>
                    <?php 
                    $exp = $claim->warranty_expiry;
                    echo date('d-m-Y', strtotime($exp));
                    if(strtotime($exp) >= strtotime(date('Y-m-d'))){
                      echo ' <span class="badge badge-success">Valid</span>';
                    } else {
                      echo ' <span class="badge badge-danger">Expired</span>';
                    }
                    ?>
                  </td></tr>
                  <tr><td><strong>Problem Type</strong></td><td><?php echo $claim->problem_name ? $claim->problem_name : '-'; ?></td></tr>
                  <tr><td><strong>Problem Description</strong></td><td><?php echo $claim->problem_desc ? nl2br($claim->problem_desc) : '-'; ?></td></tr>
                  <?php if($claim->resolution){ ?>
                  <tr><td><strong>Resolution</strong></td><td><span class="badge badge-<?php echo $claim->resolution == 'Fix' ? 'success' : 'primary'; ?>"><?php echo $claim->resolution; ?></span></td></tr>
                  <tr><td><strong>Resolution Note</strong></td><td><?php echo $claim->resolution_note ? nl2br($claim->resolution_note) : '-'; ?></td></tr>
                  <?php } ?>
                  <?php if($claim->replacement_pid && $replacement_product){ ?>
                  <tr><td><strong>Replacement Product</strong></td><td><?php echo $replacement_product->pName; ?> (<?php echo $replacement_product->pCode; ?>) x <?php echo $claim->replacement_qty; ?></td></tr>
                  <?php } ?>
                  <?php if($claim->resolved_date){ ?>
                  <tr><td><strong>Resolved Date</strong></td><td><?php echo date('d-m-Y', strtotime($claim->resolved_date)); ?></td></tr>
                  <?php } ?>
                </table>
              </div>
            </div>
          </div>

          <!-- Actions Panel -->
          <div class="col-md-4">
            <?php if($claim->status == 'Pending'){ ?>
            <!-- Approve / Reject -->
            <div class="card">
              <div class="card-header bg-info text-white">
                <h3 class="card-title"><i class="fas fa-check-circle mr-2"></i>Approve / Reject</h3>
              </div>
              <div class="card-body">
                <form action="<?php echo base_url(); ?>Warranty/approve_claim" method="post" class="mb-3">
                  <input type="hidden" name="wc_id" value="<?php echo $claim->wc_id; ?>">
                  <button type="submit" class="btn btn-success btn-block"><i class="fa fa-check"></i> Approve Claim</button>
                </form>
                <hr>
                <form action="<?php echo base_url(); ?>Warranty/reject_claim" method="post">
                  <input type="hidden" name="wc_id" value="<?php echo $claim->wc_id; ?>">
                  <div class="form-group">
                    <label>Rejection Reason</label>
                    <textarea class="form-control" name="resolution_note" rows="2" placeholder="Reason for rejection..."></textarea>
                  </div>
                  <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Reject this claim?');"><i class="fa fa-times"></i> Reject Claim</button>
                </form>
              </div>
            </div>
            <?php } ?>

            <?php if($claim->status == 'Approved'){ ?>
            <!-- Resolution: Fix -->
            <div class="card">
              <div class="card-header bg-success text-white">
                <h3 class="card-title"><i class="fas fa-wrench mr-2"></i>Resolve - Fix</h3>
              </div>
              <div class="card-body">
                <form action="<?php echo base_url(); ?>Warranty/resolve_fix" method="post">
                  <input type="hidden" name="wc_id" value="<?php echo $claim->wc_id; ?>">
                  <div class="form-group">
                    <label>Fix Notes</label>
                    <textarea class="form-control" name="resolution_note" rows="2" placeholder="Describe the fix..."></textarea>
                  </div>
                  <div class="form-group">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" name="create_service" value="1" id="createServiceChk">
                      <label class="custom-control-label" for="createServiceChk">Create Service Order</label>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-success btn-block"><i class="fa fa-wrench"></i> Mark as Fixed</button>
                </form>
              </div>
            </div>

            <!-- Resolution: Replacement -->
            <div class="card">
              <div class="card-header bg-primary text-white">
                <h3 class="card-title"><i class="fas fa-exchange-alt mr-2"></i>Resolve - Replacement</h3>
              </div>
              <div class="card-body">
                <form action="<?php echo base_url(); ?>Warranty/resolve_replacement" method="post">
                  <input type="hidden" name="wc_id" value="<?php echo $claim->wc_id; ?>">
                  <div class="form-group">
                    <label>Replacement Product <span class="text-danger">*</span></label>
                    <select class="form-control select2" name="replacement_pid" required>
                      <option value="">-- Select Product --</option>
                      <?php foreach($products as $p){ ?>
                      <option value="<?php echo $p['pid']; ?>"><?php echo $p['pName']; ?> (<?php echo $p['pCode']; ?>)</option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" class="form-control" name="replacement_qty" value="1" min="1">
                  </div>
                  <div class="form-group">
                    <label>Notes</label>
                    <textarea class="form-control" name="resolution_note" rows="2" placeholder="Replacement notes..."></textarea>
                  </div>
                  <button type="submit" class="btn btn-primary btn-block" onclick="return confirm('This will deduct stock. Continue?');"><i class="fa fa-exchange-alt"></i> Process Replacement</button>
                </form>
              </div>
            </div>
            <?php } ?>

            <!-- Back Button -->
            <a href="<?php echo base_url(); ?>warrantyList" class="btn btn-secondary btn-block mb-3"><i class="fa fa-arrow-left"></i> Back to Claims List</a>
            
            <?php if($claim->status == 'Approved' || $claim->status == 'Fixed'){ ?>
            <a href="<?php echo base_url(); ?>checkWarranty" class="btn btn-info btn-block"><i class="fa fa-search"></i> Check Another Warranty</a>
            <?php } ?>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('sidebar/sidebar'); ?>
<?php $this->load->view('footer/footer'); ?>

<script>
$(document).ready(function(){
  if($.fn.select2) $('.select2').select2({theme:'bootstrap4'});
});
</script>
