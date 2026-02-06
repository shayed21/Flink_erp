<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

<style>
/* ── Add / Edit Product Page ── */
.df-page-card{
  background:#fff;
  border-radius:14px;
  box-shadow:0 4px 24px rgba(16,24,40,.06);
  border:1px solid rgba(16,24,40,.07);
  overflow:hidden;
  margin-bottom:24px;
}
.df-page-card-head{
  padding:18px 24px;
  border-bottom:1px solid rgba(16,24,40,.07);
  display:flex;
  align-items:center;
  justify-content:space-between;
  flex-wrap:wrap;
  gap:10px;
}
.df-page-card-head h4{
  margin:0;
  font-weight:800;
  font-size:17px;
  color:rgba(16,24,40,.90);
}
.df-page-body{
  padding:24px;
}

/* ── Section dividers ── */
.df-section-label{
  font-size:13px;
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:.6px;
  color:var(--df-accent,#2f7dff);
  margin:0 0 16px 0;
  padding:0 0 10px 0;
  border-bottom:2px solid rgba(47,125,255,.12);
  display:flex;
  align-items:center;
  gap:8px;
}
.df-section-label i{
  font-size:14px;
  opacity:.7;
}
.df-hr{
  border:0;
  border-top:1px solid rgba(16,24,40,.07);
  margin:20px 0 22px 0;
}

/* ── Form controls ── */
.df-add-page .form-group{
  margin-bottom:16px;
}
.df-add-page label{
  display:block;
  font-size:12.5px;
  font-weight:700;
  color:rgba(16,24,40,.72);
  text-transform:uppercase;
  letter-spacing:.4px;
  margin-bottom:6px;
}
.df-add-page .form-control{
  border-radius:8px;
  border:1px solid rgba(16,24,40,.14);
  padding:9px 12px;
  font-size:14px;
  height:auto !important;
  transition:border .16s, box-shadow .16s;
  background:#fafbfc;
}
.df-add-page .form-control:focus{
  border-color:#2f7dff;
  box-shadow:0 0 0 3px rgba(47,125,255,.10);
  background:#fff;
}
.df-add-page .select2-container .select2-selection--single{
  border-radius:8px!important;
  border:1px solid rgba(16,24,40,.14)!important;
  height:40px!important;
  background:#fafbfc!important;
}
.df-add-page .select2-container--default .select2-selection--single .select2-selection__rendered{
  line-height:38px!important;
  padding-left:12px;
  color:rgba(16,24,40,.80);
}
.df-add-page .select2-container--default .select2-selection--single .select2-selection__arrow{
  height:38px!important;
}

/* ── Plus button inline ── */
.df-field-with-add{
  display:flex;
  gap:8px;
  align-items:flex-start;
}
.df-field-with-add>select,
.df-field-with-add>.select2-container{
  flex:1;
  min-width:0;
}
.df-quick-add{
  width:40px;
  height:40px;
  min-width:40px;
  display:flex;
  align-items:center;
  justify-content:center;
  border:1px dashed rgba(47,125,255,.40);
  border-radius:8px;
  background:rgba(47,125,255,.05);
  color:#2f7dff;
  cursor:pointer;
  transition:all .16s;
  font-size:15px;
  flex-shrink:0;
}
.df-quick-add:hover{
  background:rgba(47,125,255,.14);
  border-style:solid;
}

/* ── Warranty row ── */
.df-warranty-row{
  display:flex;
  gap:10px;
}
.df-warranty-row .form-control{
  flex:1;
}

/* ── File upload area ── */
.df-upload-zone{
  border:2px dashed rgba(16,24,40,.12);
  border-radius:10px;
  padding:24px;
  text-align:center;
  cursor:pointer;
  transition:all .2s;
  background:#fafbfc;
}
.df-upload-zone:hover{
  border-color:#2f7dff;
  background:rgba(47,125,255,.03);
}
.df-upload-zone i{
  font-size:28px;
  color:rgba(16,24,40,.28);
  margin-bottom:8px;
}
.df-upload-zone p{
  margin:0;
  font-size:13px;
  color:rgba(16,24,40,.52);
}
.df-upload-zone input[type=file]{
  position:absolute;
  width:100%;
  height:100%;
  top:0;left:0;
  opacity:0;
  cursor:pointer;
}
.df-upload-zone-inner{
  position:relative;
}

/* ── Product code toggle ── */
.df-code-toggle{
  width:40px;
  height:40px;
  min-width:40px;
  display:flex;
  align-items:center;
  justify-content:center;
  border:1px solid rgba(16,24,40,.14);
  border-radius:8px;
  background:#fafbfc;
  cursor:pointer;
  transition:all .16s;
  font-size:14px;
  color:rgba(16,24,40,.55);
}
.df-code-toggle:hover{
  background:#2f7dff;
  color:#fff;
  border-color:#2f7dff;
}

/* ── Bottom action bar ── */
.df-form-bar{
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:16px 24px;
  border-top:1px solid rgba(16,24,40,.07);
  background:#fafbfc;
}
.df-form-bar-right{
  display:flex;
  gap:10px;
}
.df-form-bar .btn{
  padding:10px 28px;
  font-weight:600;
  font-size:14px;
}

/* ── Required asterisk ── */
.req{color:#ef4444;font-weight:400;}

/* ── Image preview ── */
#imgPreview{
  max-width:120px;
  max-height:120px;
  border-radius:10px;
  margin-top:10px;
  display:none;
  border:1px solid rgba(16,24,40,.10);
}
</style>

<div class="content-wrapper df-add-page">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1><?= $title; ?></h1></div>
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
  if(isset($exception)){
    echo $exception;
    $this->session->unset_userdata('exception');
  }
  ?>

  <section class="content">
    <div class="container-fluid">
      <form method="POST" action="<?php echo base_url(); ?>Product/save_product" enctype="multipart/form-data" id="addProductForm">
        <div class="df-page-card">

          <!-- Card Header -->
          <div class="df-page-card-head">
            <h4><i class="fas fa-box-open" style="color:var(--df-accent);margin-right:6px;"></i> Product Information</h4>
            <span style="font-size:12px;color:rgba(16,24,40,.50);">Fields marked <span class="req">*</span> are required</span>
          </div>

          <div class="df-page-body">
            <div class="row">

              <!-- ═══ LEFT COLUMN ═══ -->
              <div class="col-lg-8">

                <!-- BASIC INFO -->
                <div class="df-section-label"><i class="fas fa-info-circle"></i> Basic Details</div>
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Product Code <span class="req">*</span></label>
                      <div class="df-field-with-add">
                        <input type="text" class="form-control" name="pCode" id="outputField" value="<?= $next_code; ?>" placeholder="Product Code" required readonly style="flex:1;">
                        <span id="readonlyToggle" class="df-code-toggle" title="Toggle manual edit"><i class="fas fa-lock"></i></span>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Product Type <span class="req">*</span></label>
                      <select class="form-control" name="ptype" id="ptype" required>
                        <option value="">Select Type</option>
                        <option value="1">Raw Product</option>
                        <option value="2" selected>Finish Product</option>
                        <option value="3">TLM Product</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Brand</label>
                      <div class="df-field-with-add">
                        <select class="form-control" name="brand" id="brand">
                          <option value="">Select Brand</option>
                          <?php foreach($brands as $brand){ ?>
                          <option value="<?= $brand['brand_id']; ?>"><?= $brand['brand_name']; ?></option>
                          <?php } ?>
                        </select>
                        <span class="df-quick-add" id="addBrandBtn" title="Add Brand"><i class="fa fa-plus"></i></span>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label>Product Name <span class="req">*</span></label>
                      <input type="text" class="form-control" name="pName" placeholder="Enter full product name" required>
                    </div>
                  </div>
                </div>

                <hr class="df-hr">

                <!-- CATEGORY -->
                <div class="df-section-label"><i class="fas fa-layer-group"></i> Classification</div>
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Category <span class="req">*</span></label>
                      <div class="df-field-with-add">
                        <select class="form-control" name="category" id="category" required>
                          <option value="">Select Category</option>
                          <?php foreach($category as $cat){ ?>
                          <option value="<?= $cat['catid']; ?>"><?= $cat['catName']; ?></option>
                          <?php } ?>
                        </select>
                        <span class="df-quick-add" id="addCategoryBtn" title="Add Category"><i class="fa fa-plus"></i></span>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Sub Category</label>
                      <div class="df-field-with-add">
                        <select class="form-control" name="scategory" id="scategory">
                          <option value="">Select Category First</option>
                        </select>
                        <span class="df-quick-add" id="addSubCategoryBtn" title="Add Sub Category"><i class="fa fa-plus"></i></span>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Unit <span class="req">*</span></label>
                      <div class="df-field-with-add">
                        <select class="form-control" name="unit" id="unit" required>
                          <option value="">Select Unit</option>
                          <?php foreach($unit as $u){ ?>
                          <option value="<?= $u['untid']; ?>"><?= $u['untName']; ?></option>
                          <?php } ?>
                        </select>
                        <span class="df-quick-add" id="addUnitBtn" title="Add Unit"><i class="fa fa-plus"></i></span>
                      </div>
                    </div>
                  </div>
                </div>

                <hr class="df-hr">

                <!-- PRICING -->
                <div class="df-section-label"><i class="fas fa-tags"></i> Pricing & Inventory</div>
                <div class="row">
                  <div class="col-md-3 col-6">
                    <div class="form-group">
                      <label>Purchase Price <span class="req">*</span></label>
                      <input type="number" step="0.01" class="form-control" name="pprice" value="0" required>
                    </div>
                  </div>
                  <div class="col-md-3 col-6">
                    <div class="form-group">
                      <label>MRP</label>
                      <input type="number" step="0.01" class="form-control" name="rprice" value="0">
                    </div>
                  </div>
                  <div class="col-md-3 col-6">
                    <div class="form-group">
                      <label>Wholesale Price</label>
                      <input type="number" step="0.01" class="form-control" name="sprice" value="0">
                    </div>
                  </div>
                  <div class="col-md-3 col-6">
                    <div class="form-group">
                      <label>Alert Qty</label>
                      <input type="number" class="form-control" name="alertq" value="0">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-4 col-6">
                    <div class="form-group">
                      <label>Showroom Stock</label>
                      <input type="number" class="form-control" name="showStock" value="0">
                    </div>
                  </div>
                  <div class="col-md-4 col-6" id="showStockR" style="display:none;">
                    <div class="form-group">
                      <label>Store Stock (Raw)</label>
                      <input type="number" class="form-control" name="showStockR" value="0">
                    </div>
                  </div>
                  <div class="col-md-4 col-6" id="showStockF">
                    <div class="form-group">
                      <label>Store Stock (Finish)</label>
                      <input type="number" class="form-control" name="showStockF" value="0">
                    </div>
                  </div>
                  <div class="col-md-4 col-6">
                    <div class="form-group">
                      <label>Warranty</label>
                      <div class="df-warranty-row">
                        <input type="number" class="form-control" name="warranty_value" placeholder="0" min="0">
                        <select class="form-control" name="warranty_unit">
                          <option value="">—</option>
                          <option value="Days">Days</option>
                          <option value="Months">Months</option>
                          <option value="Years">Years</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
              <!-- END LEFT COLUMN -->

              <!-- ═══ RIGHT COLUMN ═══ -->
              <div class="col-lg-4">

                <div class="df-section-label"><i class="fas fa-image"></i> Product Image</div>

                <div class="df-upload-zone" id="uploadZone">
                  <div class="df-upload-zone-inner">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p><strong>Click to upload</strong></p>
                    <p style="font-size:11px;margin-top:4px;">PNG, JPG — max 500 KB</p>
                    <input type="file" name="userfile" id="productImage" accept="image/png,image/jpg,image/jpeg">
                  </div>
                </div>
                <img id="imgPreview" src="#" alt="Preview">

                <!-- Quick Summary Card -->
                <div style="margin-top:24px;background:#f7f9fc;border-radius:10px;padding:18px;border:1px solid rgba(16,24,40,.06);">
                  <p style="font-weight:700;font-size:13px;color:rgba(16,24,40,.72);margin:0 0 12px 0;text-transform:uppercase;letter-spacing:.4px;"><i class="fas fa-keyboard" style="margin-right:6px;color:var(--df-accent);"></i> Quick Add Shortcuts</p>
                  <div style="font-size:12.5px;color:rgba(16,24,40,.60);line-height:2;">
                    <i class="fa fa-plus" style="color:#2f7dff;width:16px;"></i> Click <strong>+</strong> next to any dropdown to instantly add a new Brand, Category, Sub-Category, or Unit without leaving this page.
                  </div>
                </div>

                <!-- Tips -->
                <div style="margin-top:16px;background:#fffbeb;border-radius:10px;padding:18px;border:1px solid rgba(245,158,11,.15);">
                  <p style="font-weight:700;font-size:13px;color:rgba(16,24,40,.72);margin:0 0 8px 0;"><i class="fas fa-lightbulb" style="color:#f59e0b;margin-right:6px;"></i> Tips</p>
                  <ul style="font-size:12.5px;color:rgba(16,24,40,.58);margin:0;padding-left:16px;line-height:1.9;">
                    <li>Product code auto-generates from type</li>
                    <li>Click the lock icon to manually edit code</li>
                    <li>Stock fields change based on product type</li>
                  </ul>
                </div>
              </div>
              <!-- END RIGHT COLUMN -->

            </div>
          </div>
          <!-- END df-page-body -->

          <!-- Action Bar -->
          <div class="df-form-bar">
            <a href="<?php echo base_url(); ?>Product" class="btn btn-light" style="border:1px solid rgba(16,24,40,.14);"><i class="fa fa-arrow-left"></i> Back to Products</a>
            <div class="df-form-bar-right">
              <button type="reset" class="btn btn-light" style="border:1px solid rgba(16,24,40,.14);"><i class="fa fa-undo"></i> Reset</button>
              <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Product</button>
            </div>
          </div>

        </div>
      </form>
    </div>
  </section>
</div>

<?php $this->load->view('footer/footer'); ?>

<script>
$(document).ready(function(){

  /* ── Toggle product code lock ── */
  var locked = true;
  $('#readonlyToggle').click(function(){
    locked = !locked;
    $('#outputField').prop('readonly', locked);
    $(this).find('i').toggleClass('fa-lock fa-lock-open');
  });

  /* ── Auto product code from type ── */
  $('#ptype').change(function(){
    if(!locked) return;
    var t = $(this).val(),
        base = '<?= substr($next_code, 0, strrpos($next_code,"-")+1-strlen($next_code)); ?>',
        num  = '<?= substr($next_code, -4); ?>';
    var prefix = 'KKML-';
    if(t=='1') $('#outputField').val(prefix+'R-'+num);
    else if(t=='2') $('#outputField').val(prefix+'F-'+num);
    else if(t=='3') $('#outputField').val(prefix+'TLM-'+num);

    // stock fields
    if(t==='1'){ $('#showStockR').show(); $('#showStockF').hide(); }
    else if(t==='2'){ $('#showStockR').hide(); $('#showStockF').show(); }
    else { $('#showStockR, #showStockF').hide(); }
  });

  /* ── Load subcategories ── */
  $('#category').change(function(){
    var catid = $(this).val();
    if(catid){
      $.post("<?php echo base_url(); ?>Product/get_subcategory_data", {id:catid}, function(data){
        var h = '<option value="">Select</option>';
        for(var k in data) if(data.hasOwnProperty(k))
          h += '<option value="'+data[k].scatid+'">'+data[k].scatName+'</option>';
        $('#scategory').html(h).prop('disabled',false);
      },'json');
    }
  });

  /* ── Quick-add helpers ── */
  function quickAdd(url, extraData, targetSelect, labelName){
    var name = prompt('Enter '+labelName+' name:');
    if(!name) return;
    var payload = $.extend({name:name}, extraData||{});
    $.post(url, payload, function(r){
      if(r.success){
        $(targetSelect).append('<option value="'+r.id+'" selected>'+r.name+'</option>');
      } else {
        alert(r.message||'Error');
      }
    },'json');
  }

  $('#addBrandBtn').click(function(){ quickAdd("<?= base_url(); ?>Product/quick_add_brand",null,'#brand','Brand'); });
  $('#addCategoryBtn').click(function(){ quickAdd("<?= base_url(); ?>Product/quick_add_category",null,'#category','Category'); });
  $('#addSubCategoryBtn').click(function(){
    var cid = $('#category').val();
    if(!cid){ alert('Select a category first'); return; }
    quickAdd("<?= base_url(); ?>Product/quick_add_subcategory",{catid:cid},'#scategory','Sub-Category');
  });
  $('#addUnitBtn').click(function(){ quickAdd("<?= base_url(); ?>Product/quick_add_unit",null,'#unit','Unit'); });

  /* ── Image preview ── */
  $('#productImage').change(function(){
    var reader = new FileReader();
    reader.onload = function(e){ $('#imgPreview').attr('src',e.target.result).show(); };
    if(this.files[0]) reader.readAsDataURL(this.files[0]);
  });

});
</script>
