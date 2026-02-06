<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

<style>
.df-form-section {
  background: #ffffff;
  border-radius: 14px;
  padding: 24px;
  margin-bottom: 20px;
  border: 1px solid rgba(16,24,40,.08);
}
.df-form-section-title {
  font-size: 16px;
  font-weight: 800;
  color: rgba(16,24,40,.88);
  margin-bottom: 18px;
  padding-bottom: 12px;
  border-bottom: 1px solid rgba(16,24,40,.08);
}
.df-input-group {
  position: relative;
}
.df-input-plus {
  position: absolute;
  right: 8px;
  top: 50%;
  transform: translateY(-50%);
  width: 36px;
  height: 36px;
  background: rgba(47,125,255,.10);
  color: #2f7dff;
  border: none;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all .16s ease;
  z-index: 10;
}
.df-input-plus:hover {
  background: rgba(47,125,255,.18);
}
.df-input-with-plus {
  padding-right: 52px !important;
}
.df-warranty-group {
  display: flex;
  gap: 12px;
}
.df-warranty-group select,
.df-warranty-group input {
  flex: 1;
}
.df-form-actions {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
  margin-top: 30px;
}
.df-btn-lg {
  padding: 12px 32px;
  font-weight: 600;
}
.form-control, .select2-container .select2-selection--single {
  border-radius: 10px;
  border: 1px solid rgba(16,24,40,.14);
  padding: 10px 14px;
  height: auto !important;
}
.form-control:focus {
  border-color: #2f7dff;
  box-shadow: 0 0 0 3px rgba(47,125,255,.10);
}
label {
  font-weight: 600;
  color: rgba(16,24,40,.82);
  margin-bottom: 8px;
}
.text-danger {
  color: #ef4444;
}
.df-toggle-icon {
  border: 1px solid #49505740;
  padding: 9px 12px;
  border-radius: 8px;
  cursor: pointer;
  transition: all .16s ease;
}
.df-toggle-icon:hover {
  background: #2f7dff;
  color: white;
  border-color: #2f7dff;
}
</style>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1><?= $title; ?></h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Product">All Products</a></li>
            <li class="breadcrumb-item active"><?= $title; ?></li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <?php
  $exception = $this->session->userdata('exception');
  if(isset($exception)) {
    echo $exception;
    $this->session->unset_userdata('exception');
  }
  ?>

  <section class="content">
    <div class="container-fluid">
      <form method="POST" action="<?php echo base_url(); ?>Product/save_product" enctype="multipart/form-data">
        
        <!-- Basic Information -->
        <div class="df-form-section">
          <h3 class="df-form-section-title">Basic Information</h3>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Product Code <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input type="text" class="form-control" name="pCode" id="outputField" value="<?= $next_code; ?>" placeholder="Product Code" required readonly>
                  <div class="input-group-append">
                    <span id="readonlyToggle" class="df-toggle-icon" title="Toggle Edit">
                      <i class="fas fa-random"></i>
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Product Type <span class="text-danger">*</span></label>
                <select class="form-control select2" name="ptype" id="ptype" required>
                  <option value="">Select Type</option>
                  <option value="3">TLM Product</option>
                  <option value="1">Raw Product</option>
                  <option value="2" selected>Finish Product</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Product Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="pName" placeholder="Enter product name" required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group df-input-group">
                <label>Brand</label>
                <select class="form-control select2 df-input-with-plus" name="brand" id="brand">
                  <option value="">Select Brand</option>
                  <?php foreach($brands as $brand) { ?>
                  <option value="<?php echo $brand['brand_id']; ?>"><?php echo $brand['brand_name']; ?></option>
                  <?php } ?>
                </select>
                <button type="button" class="df-input-plus" id="addBrandBtn" title="Add New Brand">
                  <i class="fa fa-plus"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Category & Classification -->
        <div class="df-form-section">
          <h3 class="df-form-section-title">Category & Classification</h3>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group df-input-group">
                <label>Category <span class="text-danger">*</span></label>
                <select class="form-control select2 df-input-with-plus" name="category" id="category" required>
                  <option value="">Select Category</option>
                  <?php foreach($category as $cat) { ?>
                  <option value="<?php echo $cat['catid']; ?>"><?php echo $cat['catName']; ?></option>
                  <?php } ?>
                </select>
                <button type="button" class="df-input-plus" id="addCategoryBtn" title="Add New Category">
                  <i class="fa fa-plus"></i>
                </button>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group df-input-group">
                <label>Sub Category</label>
                <select class="form-control select2 df-input-with-plus" name="scategory" id="scategory">
                  <option value="">Select Category First</option>
                </select>
                <button type="button" class="df-input-plus" id="addSubCategoryBtn" title="Add New Sub Category">
                  <i class="fa fa-plus"></i>
                </button>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group df-input-group">
                <label>Unit <span class="text-danger">*</span></label>
                <select class="form-control select2 df-input-with-plus" name="unit" id="unit" required>
                  <option value="">Select Unit</option>
                  <?php foreach($unit as $u) { ?>
                  <option value="<?php echo $u['untid']; ?>"><?php echo $u['untName']; ?></option>
                  <?php } ?>
                </select>
                <button type="button" class="df-input-plus" id="addUnitBtn" title="Add New Unit">
                  <i class="fa fa-plus"></i>
                </button>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Warranty Period</label>
                <div class="df-warranty-group">
                  <input type="number" class="form-control" name="warranty_value" id="warranty_value" placeholder="Enter value" min="0">
                  <select class="form-control" name="warranty_unit" id="warranty_unit">
                    <option value="">Select Unit</option>
                    <option value="Days">Days</option>
                    <option value="Months">Months</option>
                    <option value="Years">Years</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Pricing -->
        <div class="df-form-section">
          <h3 class="df-form-section-title">Pricing</h3>
          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label>Purchase Price <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control" name="pprice" value="0" required>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>MRP</label>
                <input type="number" step="0.01" class="form-control" name="rprice" value="0">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Wholesale Price</label>
                <input type="number" step="0.01" class="form-control" name="sprice" value="0">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Alert Quantity</label>
                <input type="number" class="form-control" name="alertq" value="0">
              </div>
            </div>
          </div>
        </div>

        <!-- Stock -->
        <div class="df-form-section">
          <h3 class="df-form-section-title">Stock Information</h3>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Stock in Showroom</label>
                <input type="number" class="form-control" name="showStock" value="0">
              </div>
            </div>
            <div class="col-md-4" id="showStockR" style="display:none;">
              <div class="form-group">
                <label>Stock in Store (Raw)</label>
                <input type="number" class="form-control" name="showStockR" value="0">
              </div>
            </div>
            <div class="col-md-4" id="showStockF">
              <div class="form-group">
                <label>Stock in Store (Finish)</label>
                <input type="number" class="form-control" name="showStockF" value="0">
              </div>
            </div>
          </div>
        </div>

        <!-- Image Upload -->
        <div class="df-form-section">
          <h3 class="df-form-section-title">Product Image</h3>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Product Image <small class="text-danger">(Max 500KB, PNG/JPG)</small></label>
                <input type="file" class="form-control-file" name="userfile" accept="image/png,image/jpg,image/jpeg">
              </div>
            </div>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="df-form-actions">
          <a href="<?php echo base_url(); ?>Product" class="btn btn-secondary df-btn-lg">
            <i class="fa fa-times"></i> Cancel
          </a>
          <button type="submit" class="btn btn-primary df-btn-lg">
            <i class="fa fa-save"></i> Save Product
          </button>
        </div>

      </form>
    </div>
  </section>
</div>

<?php $this->load->view('footer/footer'); ?>

<script>
$(document).ready(function() {
  // Toggle product code readonly
  $('#readonlyToggle').click(function() {
    $('#outputField').prop('readonly', function(i, v) { return !v; });
  });

  // Update product code based on type
  $('#ptype').change(function() {
    var type = $(this).val();
    var baseCode = '<?= substr($next_code, 0, -6); ?>';
    var number = '<?= substr($next_code, -4); ?>';
    if(type == '1') {
      $('#outputField').val(baseCode + 'R-' + number);
    } else if(type == '2') {
      $('#outputField').val(baseCode + 'F-' + number);
    } else if(type == '3') {
      $('#outputField').val(baseCode + 'TLM-' + number);
    }
    
    // Toggle stock fields
    if(type === '1') {
      $('#showStockR').show();
      $('#showStockF').hide();
    } else if(type === '2') {
      $('#showStockR').hide();
      $('#showStockF').show();
    } else {
      $('#showStockR, #showStockF').hide();
    }
  });

  // Load subcategories when category changes
  $('#category').change(function() {
    var catid = $(this).val();
    if(catid) {
      $.ajax({
        method: "POST",
        url: "<?php echo base_url(); ?>Product/get_subcategory_data",
        dataType: 'json',
        data: {"id": catid},
        success: function(data) {
          $('#scategory').prop('disabled', false);
          var html = '<option value="">Select One</option>';
          for(var key in data) {
            if(data.hasOwnProperty(key)) {
              html += '<option value="'+data[key]["scatid"]+'">'+data[key]["scatName"]+'</option>';
            }
          }
          $('#scategory').html(html);
        }
      });
    }
  });

  // Quick Add Brand
  $('#addBrandBtn').click(function() {
    var name = prompt('Enter brand name:');
    if(name) {
      $.ajax({
        method: "POST",
        url: "<?php echo base_url(); ?>Product/quick_add_brand",
        dataType: 'json',
        data: {"name": name},
        success: function(data) {
          if(data.success) {
            $('#brand').append('<option value="'+data.id+'" selected>'+data.name+'</option>');
            alert('Brand added successfully!');
          } else {
            alert('Error: ' + data.message);
          }
        }
      });
    }
  });

  // Quick Add Category
  $('#addCategoryBtn').click(function() {
    var name = prompt('Enter category name:');
    if(name) {
      $.ajax({
        method: "POST",
        url: "<?php echo base_url(); ?>Product/quick_add_category",
        dataType: 'json',
        data: {"name": name},
        success: function(data) {
          if(data.success) {
            $('#category').append('<option value="'+data.id+'" selected>'+data.name+'</option>');
            alert('Category added successfully!');
          } else {
            alert('Error: ' + data.message);
          }
        }
      });
    }
  });

  // Quick Add Sub Category
  $('#addSubCategoryBtn').click(function() {
    var catid = $('#category').val();
    if(!catid) {
      alert('Please select a category first!');
      return;
    }
    var name = prompt('Enter sub-category name:');
    if(name) {
      $.ajax({
        method: "POST",
        url: "<?php echo base_url(); ?>Product/quick_add_subcategory",
        dataType: 'json',
        data: {"name": name, "catid": catid},
        success: function(data) {
          if(data.success) {
            $('#scategory').append('<option value="'+data.id+'" selected>'+data.name+'</option>');
            alert('Sub-category added successfully!');
          } else {
            alert('Error: ' + data.message);
          }
        }
      });
    }
  });

  // Quick Add Unit
  $('#addUnitBtn').click(function() {
    var name = prompt('Enter unit name (e.g., Kg, Pcs, Liter):');
    if(name) {
      $.ajax({
        method: "POST",
        url: "<?php echo base_url(); ?>Product/quick_add_unit",
        dataType: 'json',
        data: {"name": name},
        success: function(data) {
          if(data.success) {
            $('#unit').append('<option value="'+data.id+'" selected>'+data.name+'</option>');
            alert('Unit added successfully!');
          } else {
            alert('Error: ' + data.message);
          }
        }
      });
    }
  });
});
</script>
