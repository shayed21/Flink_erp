<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
  
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1>Service Order: <?php echo $order->service_no; ?></h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>serviceList">Service Orders</a></li>
              <li class="breadcrumb-item active"><?php echo $order->service_no; ?></li>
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
          <!-- Main Info -->
          <div class="col-md-8">
            <!-- Service Details -->
            <div class="card">
              <div class="card-header">
                <div class="df-card-header">
                  <h3 class="card-title df-card-title"><i class="fas fa-info-circle mr-2"></i>Service Details</h3>
                  <div class="df-card-actions">
                    <?php 
                    $badge = 'secondary';
                    if($order->status == 'Pending') $badge = 'warning';
                    else if($order->status == 'In Progress') $badge = 'info';
                    else if($order->status == 'Completed') $badge = 'success';
                    else if($order->status == 'Delivered') $badge = 'secondary';
                    ?>
                    <span class="badge badge-<?php echo $badge; ?>" style="font-size:14px; padding:8px 16px;"><?php echo $order->status; ?></span>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <table class="table table-bordered table-sm">
                      <tr><td width="40%"><strong>Service No</strong></td><td><?php echo $order->service_no; ?></td></tr>
                      <tr><td><strong>Customer</strong></td><td><?php echo $order->customer_name; ?></td></tr>
                      <tr><td><strong>Mobile</strong></td><td><?php echo $order->customer_mobile; ?></td></tr>
                      <tr><td><strong>Address</strong></td><td><?php echo $order->customer_address ? $order->customer_address : '-'; ?></td></tr>
                    </table>
                  </div>
                  <div class="col-md-6">
                    <table class="table table-bordered table-sm">
                      <tr><td width="40%"><strong>Product</strong></td><td><?php echo $order->pName ? $order->pName.' ('.$order->pCode.')' : ($order->product_name ? $order->product_name : '-'); ?></td></tr>
                      <tr><td><strong>Serial No</strong></td><td><?php echo $order->serial_no ? $order->serial_no : '-'; ?></td></tr>
                      <tr><td><strong>Problem Type</strong></td><td><?php echo $order->problem_name ? $order->problem_name : '-'; ?></td></tr>
                      <tr><td><strong>Technician</strong></td><td><?php echo $order->technician ? $order->technician : '-'; ?></td></tr>
                    </table>
                  </div>
                </div>
                <div class="row mt-2">
                  <div class="col-md-12">
                    <table class="table table-bordered table-sm">
                      <tr><td width="20%"><strong>Problem Description</strong></td><td><?php echo $order->problem_desc ? nl2br($order->problem_desc) : '-'; ?></td></tr>
                      <tr><td><strong>Service Date</strong></td><td><?php echo date('d-m-Y', strtotime($order->service_date)); ?></td></tr>
                      <tr><td><strong>Expected Date</strong></td><td><?php echo $order->expected_date ? date('d-m-Y', strtotime($order->expected_date)) : '-'; ?></td></tr>
                      <tr><td><strong>Completed Date</strong></td><td><?php echo $order->completed_date ? date('d-m-Y', strtotime($order->completed_date)) : '-'; ?></td></tr>
                      <tr><td><strong>Notes</strong></td><td><?php echo $order->notes ? nl2br($order->notes) : '-'; ?></td></tr>
                    </table>
                  </div>
                </div>
                
                <?php if($warranty_claim){ ?>
                <div class="alert alert-info mt-3">
                  <i class="fas fa-shield-alt mr-2"></i><strong>Linked Warranty Claim:</strong> 
                  <a href="<?php echo base_url().'viewWarranty/'.$warranty_claim->wc_id; ?>"><?php echo $warranty_claim->claim_no; ?></a>
                </div>
                <?php } ?>
              </div>
            </div>

            <!-- Spare Parts -->
            <div class="card">
              <div class="card-header">
                <div class="df-card-header">
                  <h3 class="card-title df-card-title"><i class="fas fa-cogs mr-2"></i>Spare Parts Used</h3>
                </div>
              </div>
              <div class="card-body">
                <?php if($order->status != 'Delivered'){ ?>
                <!-- Add Spare Part Form -->
                <form action="<?php echo base_url(); ?>Serviceorder/add_spare_part" method="post" class="mb-3">
                  <input type="hidden" name="so_id" value="<?php echo $order->so_id; ?>">
                  <div class="row">
                    <div class="col-md-4">
                      <select class="form-control select2" name="pid" id="sparePartSelect" required>
                        <option value="">-- Select Spare Part --</option>
                        <?php foreach($products as $p){ ?>
                        <option value="<?php echo $p['pid']; ?>" data-price="<?php echo $p['pprice']; ?>"><?php echo $p['pName']; ?> (<?php echo $p['pCode']; ?>)</option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="col-md-2">
                      <input type="number" class="form-control" name="quantity" placeholder="Qty" value="1" min="1" step="0.01" required>
                    </div>
                    <div class="col-md-3">
                      <input type="number" class="form-control" name="price" id="sparePrice" placeholder="Unit Price" value="0" step="0.01" min="0" required>
                    </div>
                    <div class="col-md-3">
                      <button type="submit" class="btn btn-success btn-block"><i class="fa fa-plus"></i> Add Part</button>
                    </div>
                  </div>
                </form>
                <?php } ?>

                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Part Code</th>
                      <th>Part Name</th>
                      <th>Qty</th>
                      <th>Unit Price</th>
                      <th>Total</th>
                      <?php if($order->status != 'Delivered'){ ?><th>Action</th><?php } ?>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $i=0; $spareTotal = 0;
                    foreach($spare_parts as $sp){ $i++;
                    $lineTotal = $sp->quantity * $sp->price;
                    $spareTotal += $lineTotal;
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $sp->pCode; ?></td>
                      <td><?php echo $sp->pName; ?></td>
                      <td><?php echo $sp->quantity; ?></td>
                      <td><?php echo number_format($sp->price, 2); ?></td>
                      <td><?php echo number_format($lineTotal, 2); ?></td>
                      <?php if($order->status != 'Delivered'){ ?>
                      <td>
                        <a class="btn btn-sm btn-danger" href="<?php echo base_url().'Serviceorder/remove_spare_part/'.$sp->ssp_id.'/'.$order->so_id; ?>" onclick="return confirm('Remove this part? Stock will be reversed.');"><i class="fa fa-trash"></i></a>
                      </td>
                      <?php } ?>
                    </tr>
                    <?php } ?>
                  </tbody>
                  <tfoot>
                    <tr>
                      <td colspan="5" class="text-right"><strong>Spare Parts Total:</strong></td>
                      <td><strong><?php echo number_format($spareTotal, 2); ?></strong></td>
                      <?php if($order->status != 'Delivered'){ ?><td></td><?php } ?>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-right"><strong>Service Charge:</strong></td>
                      <td><strong><?php echo number_format($order->service_charge, 2); ?></strong></td>
                      <?php if($order->status != 'Delivered'){ ?><td></td><?php } ?>
                    </tr>
                    <tr class="bg-light">
                      <td colspan="5" class="text-right"><strong>Grand Total:</strong></td>
                      <td><strong><?php echo number_format($spareTotal + $order->service_charge, 2); ?></strong></td>
                      <?php if($order->status != 'Delivered'){ ?><td></td><?php } ?>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-right"><strong>Paid Amount:</strong></td>
                      <td><strong class="text-success"><?php echo number_format($order->paid_amount, 2); ?></strong></td>
                      <?php if($order->status != 'Delivered'){ ?><td></td><?php } ?>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-right"><strong>Due:</strong></td>
                      <td><strong class="text-danger"><?php echo number_format(($spareTotal + $order->service_charge) - $order->paid_amount, 2); ?></strong></td>
                      <?php if($order->status != 'Delivered'){ ?><td></td><?php } ?>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>

          <!-- Sidebar: Actions -->
          <div class="col-md-4">
            <?php if($order->status != 'Delivered'){ ?>
            <!-- Update Status -->
            <div class="card">
              <div class="card-header bg-info text-white">
                <h3 class="card-title"><i class="fas fa-sync mr-2"></i>Update Service</h3>
              </div>
              <div class="card-body">
                <form action="<?php echo base_url(); ?>Serviceorder/update_status" method="post">
                  <input type="hidden" name="so_id" value="<?php echo $order->so_id; ?>">
                  
                  <div class="form-group">
                    <label>Status</label>
                    <select class="form-control" name="status">
                      <option value="Pending" <?php echo $order->status == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                      <option value="In Progress" <?php echo $order->status == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                      <option value="Completed" <?php echo $order->status == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                      <option value="Delivered" <?php echo $order->status == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                    </select>
                  </div>
                  
                  <div class="form-group">
                    <label>Technician</label>
                    <input type="text" class="form-control" name="technician" value="<?php echo $order->technician; ?>">
                  </div>
                  
                  <div class="form-group">
                    <label>Service Charge</label>
                    <input type="number" class="form-control" name="service_charge" value="<?php echo $order->service_charge; ?>" step="0.01" min="0">
                  </div>
                  
                  <div class="form-group">
                    <label>Paid Amount</label>
                    <input type="number" class="form-control" name="paid_amount" value="<?php echo $order->paid_amount; ?>" step="0.01" min="0">
                  </div>
                  
                  <div class="form-group">
                    <label>Notes</label>
                    <textarea class="form-control" name="notes" rows="2"><?php echo $order->notes; ?></textarea>
                  </div>
                  
                  <button type="submit" class="btn btn-info btn-block"><i class="fa fa-save"></i> Update</button>
                </form>
              </div>
            </div>
            <?php } ?>

            <!-- Back Button -->
            <a href="<?php echo base_url(); ?>serviceList" class="btn btn-secondary btn-block mb-3"><i class="fa fa-arrow-left"></i> Back to Service Orders</a>
            
            <!-- Print -->
            <button class="btn btn-outline-primary btn-block mb-3" onclick="window.print()"><i class="fa fa-print"></i> Print Service Order</button>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('sidebar/sidebar'); ?>
<?php $this->load->view('footer/footer'); ?>

<script>
$(document).ready(function(){
  if($.fn.select2) $('#sparePartSelect').select2({theme:'bootstrap4', placeholder:'Select Spare Part'});
  
  // Auto-fill price when spare part selected
  $('#sparePartSelect').change(function(){
    var price = $(this).find(':selected').data('price');
    if(price) $('#sparePrice').val(price);
  });
});
</script>
