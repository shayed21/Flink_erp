<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
  
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1>New Warranty Claim</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>warrantyList">Warranty</a></li>
              <li class="breadcrumb-item active">New Claim</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <form action="<?php echo base_url(); ?>Warranty/save_claim" method="post">
          <div class="card">
            <div class="card-header">
              <div class="df-card-header">
                <h3 class="card-title df-card-title"><i class="fas fa-shield-alt mr-2"></i>Warranty Claim Information</h3>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <!-- Invoice Info -->
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Invoice Number <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input type="text" class="form-control" id="invoiceInput" name="invoice" value="<?php echo isset($_GET['invoice']) ? $_GET['invoice'] : ''; ?>" required placeholder="Enter or search invoice">
                      <div class="input-group-append">
                        <button class="btn btn-outline-primary" type="button" id="searchInvBtn"><i class="fa fa-search"></i></button>
                      </div>
                    </div>
                    <input type="hidden" name="said" id="saidInput" value="<?php echo isset($_GET['said']) ? $_GET['said'] : ''; ?>">
                    <input type="hidden" name="custid" id="custidInput" value="<?php echo isset($_GET['custid']) ? $_GET['custid'] : ''; ?>">
                    <input type="hidden" name="cust_type" id="custTypeInput" value="<?php echo isset($_GET['cust_type']) ? $_GET['cust_type'] : 'L'; ?>">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Sale Date</label>
                    <input type="text" class="form-control" id="saleDateDisplay" name="sale_date" value="<?php echo isset($_GET['sale_date']) ? $_GET['sale_date'] : ''; ?>" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Warranty Expiry</label>
                    <input type="text" class="form-control" id="warrantyExpiryDisplay" name="warranty_expiry" value="<?php echo isset($_GET['expiry']) ? $_GET['expiry'] : ''; ?>" readonly>
                  </div>
                </div>
              </div>
              
              <div class="row">
                <!-- Product Selection -->
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Product <span class="text-danger">*</span></label>
                    <select class="form-control select2" name="pid" id="productSelect" required>
                      <option value="">-- Select Product --</option>
                      <?php foreach($products as $p){ ?>
                      <option value="<?php echo $p['pid']; ?>" <?php echo (isset($_GET['pid']) && $_GET['pid'] == $p['pid']) ? 'selected' : ''; ?>><?php echo $p['pName']; ?> (<?php echo $p['pCode']; ?>)</option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Problem Type <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <select class="form-control" name="pt_id" id="problemTypeSelect" required>
                        <option value="">-- Select Problem --</option>
                        <?php foreach($problem_types as $pt){ ?>
                        <option value="<?php echo $pt->pt_id; ?>"><?php echo $pt->problem_name; ?></option>
                        <?php } ?>
                      </select>
                      <div class="input-group-append">
                        <button class="btn btn-outline-success" type="button" id="addProblemBtn" title="Add New Problem Type"><i class="fa fa-plus"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" class="form-control" name="quantity" value="1" min="1">
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Problem Description</label>
                    <textarea class="form-control" name="problem_desc" rows="3" placeholder="Describe the problem in detail..."></textarea>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="card-footer text-right">
              <a href="<?php echo base_url(); ?>warrantyList" class="btn btn-secondary mr-2"><i class="fa fa-arrow-left"></i> Back</a>
              <button type="reset" class="btn btn-outline-secondary mr-2"><i class="fa fa-undo"></i> Reset</button>
              <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Submit Claim</button>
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
  
  // Search invoice
  $('#searchInvBtn').click(function(){
    var inv = $('#invoiceInput').val().trim();
    if(!inv){ alert('Enter invoice number first'); return; }
    
    $.post('<?php echo base_url(); ?>Warranty/search_warranty', {invoice: inv}, function(res){
      var data = JSON.parse(res);
      if(data.success){
        $('#saidInput').val(data.sale.said);
        $('#custidInput').val(data.sale.custid);
        $('#custTypeInput').val(data.sale.cust_type);
        $('#saleDateDisplay').val(data.sale.sale_date);
        
        // If only one product, auto-select it
        if(data.products.length > 0){
          var p = data.products[0];
          $('#productSelect').val(p.pid).trigger('change');
          $('#warrantyExpiryDisplay').val(p.warranty_expiry);
        }
        
        toastr.success('Invoice found! Sale date: ' + data.sale.sale_date);
      } else {
        toastr.error(data.message);
      }
    });
  });
  
  // Quick add problem type
  $('#addProblemBtn').click(function(){
    var name = prompt('Enter Problem Type Name:');
    if(name && name.trim() != ''){
      $.post('<?php echo base_url(); ?>Warranty/quick_add_problem_type', {name: name.trim()}, function(res){
        var data = JSON.parse(res);
        if(data.success){
          $('#problemTypeSelect').append('<option value="'+data.id+'" selected>'+data.name+'</option>');
          toastr.success('Problem type added!');
        }
      });
    }
  });
});
</script>
