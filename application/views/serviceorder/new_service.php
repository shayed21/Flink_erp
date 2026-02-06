<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
  
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1>New Service Order</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>serviceList">Service Orders</a></li>
              <li class="breadcrumb-item active">New Service Order</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <form action="<?php echo base_url(); ?>Serviceorder/save_service_order" method="post">
          <div class="row">
            <!-- Customer & Product Info -->
            <div class="col-md-8">
              <div class="card">
                <div class="card-header">
                  <div class="df-card-header">
                    <h3 class="card-title df-card-title"><i class="fas fa-tools mr-2"></i>Service Order Information</h3>
                  </div>
                </div>
                <div class="card-body">
                  <!-- Customer Section -->
                  <h6 class="text-muted mb-3" style="border-bottom:1px solid #eee; padding-bottom:8px;"><i class="fas fa-user mr-1"></i> Customer Information</h6>
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Customer Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="customer_name" required placeholder="Full Name">
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Mobile <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="customer_mobile" required placeholder="Mobile Number">
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Address</label>
                        <input type="text" class="form-control" name="customer_address" placeholder="Address">
                      </div>
                    </div>
                  </div>

                  <!-- Product Section -->
                  <h6 class="text-muted mb-3 mt-2" style="border-bottom:1px solid #eee; padding-bottom:8px;"><i class="fas fa-box mr-1"></i> Product Information</h6>
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Product (from Inventory)</label>
                        <select class="form-control select2" name="pid" id="productSelect">
                          <option value="0">-- Select or Skip --</option>
                          <?php foreach($products as $p){ ?>
                          <option value="<?php echo $p['pid']; ?>"><?php echo $p['pName']; ?> (<?php echo $p['pCode']; ?>)</option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Product Name (Manual)</label>
                        <input type="text" class="form-control" name="product_name" id="productNameManual" placeholder="If not in inventory">
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Serial Number</label>
                        <input type="text" class="form-control" name="serial_no" placeholder="Serial / IMEI / Barcode">
                      </div>
                    </div>
                  </div>

                  <!-- Problem Section -->
                  <h6 class="text-muted mb-3 mt-2" style="border-bottom:1px solid #eee; padding-bottom:8px;"><i class="fas fa-exclamation-triangle mr-1"></i> Problem Details</h6>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Problem Type</label>
                        <div class="input-group">
                          <select class="form-control" name="pt_id" id="problemTypeSelect">
                            <option value="0">-- Select Problem Type --</option>
                            <?php foreach($problem_types as $pt){ ?>
                            <option value="<?php echo $pt->pt_id; ?>"><?php echo $pt->problem_name; ?></option>
                            <?php } ?>
                          </select>
                          <div class="input-group-append">
                            <button class="btn btn-outline-success" type="button" id="addProblemBtn" title="Add New"><i class="fa fa-plus"></i></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Technician / Assigned To</label>
                        <input type="text" class="form-control" name="technician" placeholder="Technician name">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label>Problem Description</label>
                        <textarea class="form-control" name="problem_desc" rows="3" placeholder="Describe the issue in detail..."></textarea>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Sidebar: Dates & Charges -->
            <div class="col-md-4">
              <div class="card">
                <div class="card-header">
                  <div class="df-card-header">
                    <h3 class="card-title df-card-title"><i class="fas fa-calendar mr-2"></i>Schedule & Charges</h3>
                  </div>
                </div>
                <div class="card-body">
                  <div class="form-group">
                    <label>Service Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="service_date" value="<?php echo date('Y-m-d'); ?>" required>
                  </div>
                  <div class="form-group">
                    <label>Expected Completion Date</label>
                    <input type="date" class="form-control" name="expected_date">
                  </div>
                  <div class="form-group">
                    <label>Service Charge</label>
                    <input type="number" class="form-control" name="service_charge" value="0" step="0.01" min="0">
                  </div>
                  <div class="form-group">
                    <label>Notes</label>
                    <textarea class="form-control" name="notes" rows="3" placeholder="Any additional notes..."></textarea>
                  </div>
                </div>
              </div>

              <div class="card">
                <div class="card-body text-right">
                  <a href="<?php echo base_url(); ?>serviceList" class="btn btn-secondary mr-2"><i class="fa fa-arrow-left"></i> Back</a>
                  <button type="reset" class="btn btn-outline-secondary mr-2"><i class="fa fa-undo"></i> Reset</button>
                  <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Create Order</button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </section>
  </div>

<?php $this->load->view('sidebar/sidebar'); ?>
<?php $this->load->view('footer/footer'); ?>

<script>
$(document).ready(function(){
  if($.fn.select2) $('#productSelect').select2({theme:'bootstrap4'});
  
  // Quick add problem type
  $('#addProblemBtn').click(function(){
    var name = prompt('Enter Problem Type Name:');
    if(name && name.trim() != ''){
      $.post('<?php echo base_url(); ?>Serviceorder/quick_add_problem_type', {name: name.trim()}, function(res){
        var data = JSON.parse(res);
        if(data.success){
          $('#problemTypeSelect').append('<option value="'+data.id+'" selected>'+data.name+'</option>');
        }
      });
    }
  });
});
</script>
