<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
<style>
    .input-container {
      display: flex;
      align-items: center;
    }
    .input-container.form-control {
      flex: 1;
      margin-right: 10px;
    }
    #toggleIcon {
        border: 1px solid #49505740;
        padding: 9px;
    }
    #toggleIcon:hover, #toggleIcon:active, #toggleIcon:focus {
        background:blue;
        color:white;
    }
    #example.df-product-table th,
    #example.df-product-table td {
      padding: 0.35rem 0.45rem !important;
      vertical-align: middle;
      line-height: 1.2;
      font-size: 12px;
    }
    #example.df-product-table thead th {
      white-space: nowrap;
    }
    .df-dot-btn {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0;
    }
    .df-product-action-menu .dropdown-item {
      font-size: 12px;
      padding: 0.35rem 0.75rem;
    }
 </style>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1><?= $title;?></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active"><?= $title;?></li>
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
                <div class="df-card-header">
                  <h3 class="card-title df-card-title"><?= $title;?> List</h3>
                  <div class="df-card-actions">
                    <button type="button" class="btn btn-success template" data-toggle="modal" data-target=".bs-example-modal-template"><i class="fa fa-plus"></i> Set Opening Stock</button>
                    <?php if($_SESSION['store_product'] == 1){ ?>
                    <button type="button" class="btn damageProduct" data-toggle="modal" data-target=".bs-example-modal-damageProduct" style="background-color:#a700b2; color: white;"><i class="fa fa-plus"></i>&nbsp;Damage <?= $title;?></button>
                    <button type="button" class="btn btn-danger product_store" data-toggle="modal" data-target=".bs-example-modal-product_store"><i class="fa fa-plus"></i>&nbsp;Store <?= $title;?></button>
                    <?php } if($_SESSION['new_product'] == 1){ ?>
                    <a href="<?php echo base_url(); ?>addProduct" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp;New <?= $title;?></a>
                    <?php } ?>
                  </div>
                </div>
              </div>

              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered table-sm df-product-table" >
                  <thead>
                    <tr>
                      <!--<th style="width: 5%;">#SN.</th>-->
                      <th>Code</th>
                      <th>Name</th>
                      <th>Brand</th>
                      <th>Category</th>
                      <th>Sub-Category</th>
                      <th>Unit</th>
                      <th>Type</th>
                      <th>Purchase</th>
                      <th>MRP</th>
                      <th>Wholesale</th>
                      <th>Showroom</th>
                      <th>Store</th>
                      <th>Total Stock</th>
                      <th style="width: 6%;">Action</th> 
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    $st = 0;
                    $dst = 0;
                    foreach ($product as $value){
                    $i++;
                    
                    $stock = $this->db->select('SUM(tquantity) as tStock, SUM(dtquantity) as dStock')
                                    ->from('stock')
                                    ->where('pid',$value['pid'])
                                    ->get()
                                    ->row();

                    if($stock)
                      {
                      $st = $stock->tStock;
                      $dst = $stock->dStock;
                      }
                    else
                      {
                      $st = 0;
                      $dst = 0;
                      }
                    ?>
                    <tr>
                      <!--<td><?php echo $i; ?></td>-->
                      <td style="width:15%;"><?php echo $value['pCode']; ?></td>
                      <td><?php echo $value['pName']; ?></td>
                      <td><?php echo isset($value['brand_name']) ? $value['brand_name'] : '-'; ?></td>
                      <td><?php echo $value['catName']; ?></td>
                      <td><?php echo $value['scatName']; ?></td>
                      <td><?php echo $value['untName']; ?></td>
                      <td><?php if($value['ptid'] == 1){ ?><?php echo 'Raw Product'; ?><?php } else if($value['ptid'] == 2){ ?><?php echo 'Finish Product'; ?><?php } else{ ?><?php echo 'TLM Product'; ?><?php } ?></td>
                      <td><?php echo number_format($value['pprice'], 2); ?></td>
                      <td><?php echo number_format($value['rprice'], 2); ?></td>
                      <td><?php echo number_format($value['sprice'], 2); ?></td>
                      <td><?php echo $value['showStock']; ?></td>
                      <td><?php echo ($value['showStockR'] > 0)?$value['showStockR']:$value['showStockF']; ?></td>
                      <td><?php echo $st; ?> / <?php echo $dst; ?></td>
                      <td class="text-center">
                        <div class="dropdown">
                          <button class="btn btn-outline-secondary btn-sm df-dot-btn" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Actions">
                            <i class="fas fa-ellipsis-v"></i>
                          </button>
                          <div class="dropdown-menu dropdown-menu-right df-product-action-menu">
                            <a class="dropdown-item" href="<?php echo site_url().'viewProduct/'.$value['pid']; ?>">
                              <i class="fa fa-eye mr-1"></i> View
                            </a>
                            <?php if($_SESSION['edit_product'] == 1){ ?>
                            <a class="dropdown-item" href="<?php echo site_url().'editProduct/'.$value['pid']; ?>">
                              <i class="fa fa-edit mr-1"></i> Edit
                            </a>
                            <?php } if($_SESSION['delete_product'] == 1){ ?>
                            <a class="dropdown-item" href="<?php echo site_url('Product/delete_products').'/'.$value['pid']; ?>" onclick="return confirm('Are you sure you want to Delete this Product ?');">
                              <i class="fa fa-trash mr-1"></i> Delete
                            </a>
                            <a class="dropdown-item" href="<?php echo site_url().'pBarcode/'.$value['pid']; ?>">
                              <i class="fa fa-barcode mr-1"></i> Barcode
                            </a>
                            <?php } ?>
                          </div>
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
  


    <?php
    $query1 = $this->db->select('pid')
                      ->from('products')
                      ->where('compid',$_SESSION['compid'])
                      ->limit(1)
                      ->order_by('pid','DESC')
                      ->get()
                      ->row();
    if($query1)
        {
        $sn = $query1->pid+1;
        }
    else
        {
        $sn = 1;
        }
    // if($raw){
    //     $type = 'R';
    // }
    // if($finish){
    //     $type = 'F';
    // }
    // if($tlm){
    //     $type = 'T';
    // }
    // $cn = strtoupper(substr($_SESSION['compname'],0,3));
    $pc = sprintf("%'04d",$sn);
    $com = 'KKML-';
    
    ?>
      

    <div class="modal fade bs-example-modal-newProduct" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-md">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Product Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form method="POST" action="<?php echo base_url() ?>Product/save_product" enctype="multipart/form-data" >
            <div class="col-md-12 col-sm-12 col-12">
              <div class="row">
                <div class="form-group col-md-12 col-sm-12 col-12 input-container">
                  <label>Product Code *</label>
                  <input type="text" class="form-control" name="pCode" id="outputField" placeholder="Select Product Type" required readonly>
                  <span id="readonlyToggle" title="Toggle"><i id="toggleIcon" class="fas fa-random"></i></span>
                </div>
                
                <div class="form-group col-md-6 col-sm-6 col-12">
                    <label>Product Type *</label>
                  <select class="form-control select2" name="ptype" id="ptype" required>
                    <option value="">Select One</option>
                    <option value="3" <?php echo ($type == 'TLM Product') ? 'selected' : ''; ?>>TLM Product</option>
                    <option value="1" <?php echo ($type == 'Raw Product') ? 'selected' : ''; ?>>Raw Product</option>
                    <option value="2" <?php echo ($type == 'Finish Product') ? 'selected' : ''; ?>>Finish Product</option>
                  </select>
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Product Category *</label>
                  <select class="form-control select2" name="category" id="category" style="width:100%;" required >
                    <option value="">Select One</option>
                    <!--<option value="newCategory">New Category</option>-->
                    <?php foreach($category as $value) { ?>
                    <option value="<?php echo $value['catid']; ?>"><?php echo $value['catName']; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <!--<div class="d-none" id="newCategory">-->
                <!--  <div class="form-group col-md-12 col-sm-12 col-12">-->
                <!--    <label>Product Category *</label>-->
                <!--    <input type="text" class="form-control" name="newCategory" placeholder="New Category" id="newcat" required="" >-->
                <!--  </div>-->
                <!--</div>-->
                    <div class="form-group col-md-6 col-sm-6 col-12">
                      <label>Select Sub Category</label>
                      <select class="form-control" name="scategory" id="scategory">
                        <option value="">Select Category First</option>
                      </select>
                    </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Product Unit *</label>
                  <select class="form-control select2" name="unit" id="unit" style="width:100%;" required >
                    <option value="">Select One</option>
                    <option value="newUnit">New Unit</option>
                    <?php  foreach($unit as $value) { ?>
                    <option value="<?php echo $value['untid']; ?>"><?php echo $value['untName']; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="d-none" id="newUnit">
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Product Unit *</label>
                    <input type="text" class="form-control" name="newUnit" placeholder="New Unit" id="newut" required="" >
                  </div>
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Product Name *</label>
                  <input type="text" class="form-control" name="pName" placeholder="Product Name" required >
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Purchase Price *</label>
                  <input type="text" class="form-control" name="pprice" id="pprice" onkeyup="totalsaleprice()" value="0" placeholder="Amount" required >
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>MRP</label>
                  <input type="text" class="form-control" name="rprice" value="0" >
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Wholesale Price</label>
                  <input type="text" class="form-control" name="sprice" id="sprice" value="0" >
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Product warranty</label>
                  <input type="text" class="form-control" name="warranty" placeholder="Product warranty"   >
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Alert Quantity</label>
                  <input type="number" class="form-control" name="alertq" value="0"   >
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Stock in Showroom</label>
                  <input type="number" class="form-control" name="showStock" value='0'   >
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12" id="showStockR">
                  <label>Stock in Store (Raw)</label>
                  <input type="number" class="form-control" name="showStockR" value='0'   >
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12" id="showStockF">
                  <label>Stock in Store (Finish)</label>
                  <input type="number" class="form-control" name="showStockF"  value='0'   >
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Product Image <br><small style="color: red; font-size: 10px">( Maximum image size 500kb and png, jpg format )</small></label>
                  <input type="file" name="userfile" >
                </div>
              </div>
            </div>
            <div class="modal-footer form-group">
              <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade bs-example-modal-product_store" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Store Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url() ?>Product/save_product_store" method="POST" >
            <div class="col-md-12 col-sm-12 col-12">
              <div class="form-group col-md-12 col-sm-12 col-12">
                <label>Select Product</label>
                <select class="form-control select2" name="product" required style="width: 100%;" >
                  <option value="">Select One</option>
                  <?php foreach($product as $value){ ?>
                  <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>
                  <?php } ?>
                </select>
              </div>
              <?php if($_SESSION['role'] > 2) { ?>
              <input type="hidden" class="form-control" name="compid" value="<?= $_SESSION['compid']; ?>" required >
              <?php } else { ?>
              <div class="form-group col-md-12 col-sm-12 col-12">
                <label>Select Company</label>
                <select class="form-control select2" name="compid" style="width: 100%;" required>
                  <option value="">Select One</option>
                  <?php foreach($company as $value){ ?>
                  <option value="<?php echo $value['compid']; ?>"><?php echo $value['compName']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <?php }?>
              <div class="form-group col-md-12 col-sm-12 col-12">
                <label>Product Quantity</label>
                <input type="text" class="form-control" name="quantity" placeholder="Product Quantity" required >
              </div>
              <div class="form-group">
                <label>Notes</label>
                <input type="text" class="form-control" name="notes" placeholder="If have any notes"   >
              </div>
            </div>
            <div class="modal-footer form-group">
              <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    
    <div class="modal fade bs-example-modal-damageProduct" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Damage Product Info</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url() ?>Product/save_damage_product" method="POST" >
            <div class="col-md-12 col-sm-12 col-12">
              <div class="form-group col-md-12 col-sm-12 col-12">
                <label>Select Product</label>
                <select name="product" class="form-control select2" style="width:100%;" required >
                  <option value="">Select One</option>
                  <?php foreach($product as $value) { ?>
                  <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group">
                <label>Damage Quantity</label>
                <input type="text" class="form-control" name="quantity" placeholder="Damage Quantity" required >
              </div>
              <div class="form-group">
                <label>Remarks</label>
                <input type="text" class="form-control" name="remark" placeholder="Remarks"   >
              </div>
            </div>
            <div class="modal-footer form-group">
              <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!--<div id="templete" class="modal fade bs-example-modal-template" tabindex="-1" role="dialog" aria-hidden="true">-->
    <!--  <div class="modal-dialog modal-md">-->
    <!--    <div class="modal-content" >-->
    <!--      <div class="modal-header">-->
    <!--        <h4 class="modal-title">Import Product</h4>-->
    <!--        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>-->
    <!--      </div>-->
    <!--      <div class="col-md-12 col-sm-12 col-12">-->
    <!--        <div class="row">-->
    <!--          <div class="form-group col-md-6 col-sm-6 col-12">-->
    <!--            <div style="width: 100%;height: 100px;background: #fff4f4;text-align: center;">-->
    <!--              <a href="<?php echo base_url('assets/templates/products.xlsx') ?>" style="padding:1em;text-align: center;display:inline-block;text-decoration: none !important;margin:0 auto;">Blank format</a>-->
    <!--            </div>-->
    <!--          </div>-->
    <!--          <div class="form-group col-md-6 col-sm-6 col-12">-->
    <!--            <div style="width: 100%;height: 100px;background: #fff4f4;text-align: center;">-->
    <!--              <a href="<?php echo base_url('Product/export_action') ?>" style="padding:1em;text-align: center;display:inline-block;text-decoration: none !important;margin:0 auto;">Sample data</a>-->
    <!--            </div>-->
    <!--          </div>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--      <div class="col-md-12 col-sm-12 col-12">-->
    <!--        <form method="post" id="import_form" enctype="multipart/form-data">-->
    <!--          <div class="form-group col-md-12 col-sm-12 col-12">-->
    <!--            <label>Import Product<span style="color: red">  *</span><br>(Excel file Upload)</label>-->
    <!--            <input type="file" name="file" id="file" required accept=".xls, .xlsx" >-->
    <!--          </div>-->
    <!--          <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top: 20px; text-align: center;">-->
    <!--            <input type="submit" name="import" value="Import" class="btn btn-primary" >-->
    <!--          </div>-->
    <!--        </form>-->
    <!--      </div>-->
    <!--      <div class="modal-footer">-->
    <!--        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->
    
    <div id="templete" class="modal fade bs-example-modal-template" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-md">
        <div class="modal-content" >
          <div class="modal-header">
            <h4 class="modal-title">Add Opening Stock</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <div class="col-md-12 col-sm-12 col-12">
            <div class="row">
              <div class="form-group col-md-12 col-sm-12 col-12">
                <div style="width: 100%;height: 100px;background: #fff4f4;text-align: center;">
                  <a href="<?php echo base_url('assets/templates/openingstocktemp.xlsx') ?>" style="padding:1em;text-align: center;display:inline-block;text-decoration: none !important;margin:0 auto;">Blank format</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-12 col-sm-12 col-12">
            <form method="post" id="import_form" enctype="multipart/form-data" >
              <div class="form-group col-md-12 col-sm-12 col-12">
                <label>Import Product<span style="color: red">  *</span><br>(Excel file Upload)</label>
                <input type="file" name="file" id="file" required accept=".xls, .xlsx" >
              </div>
              <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top: 20px; text-align: center;">
                <input type="submit" name="import" value="Import" class="btn btn-info" >
              </div>
            </form>
            <div class="progress">
              <div id="progressBar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
          </div>
        </div>
      </div>
    </div>

<?php $this->load->view('footer/footer'); ?>

    <script>
$(document).ready(function () {
    // Initially, hide both Stock in Store (Raw) and Stock in Store (Finish)
    $('#showStockR, #showStockF').hide();

    // When the product type changes
    $('#ptype').on('change', function () {
        var selectedType = $(this).val();

        // If Raw Product is selected, show Stock in Store (Raw) and hide Stock in Store (Finish)
        if (selectedType === '1') {
            $('#showStockR').show();
            $('#showStockF').hide();
        }
        // If Finish Product is selected, show Stock in Store (Finish) and hide Stock in Store (Raw)
        else if (selectedType === '2') {
            $('#showStockR').hide();
            $('#showStockF').show();
        }
        // For other product types, hide both Stock in Store (Raw) and Stock in Store (Finish)
        else {
            $('#showStockR, #showStockF').hide();
        }
    });
});
</script>


    <script type="text/javascript">
        $(document).ready(function(){
          $('#import_form').on('submit',function(event){
            event.preventDefault();
            $.ajax({
              url:"<?php echo base_url(); ?>Product/opening_stock_import",
              method:"POST",
              data:new FormData(this),
              contentType:false,
              cache:false,
              processData:false,
              xhr: function () {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function (e) {
                  if (e.lengthComputable) {
                    var percent = Math.round((e.loaded / e.total) * 100);
                    $('#progressBar').css('width', percent + '%').html(percent + '%');
                  }
                });
                return xhr;
              },
              success:function(data){
                alert('Imported');
                $('#file').val('');
                console.log(data);
                $('#templete').remove();
                $('.modal-backdrop').remove();
                // window.location.reload();
              },
               error:function(){
                    alert('Not Imported');
                }
            });
          });
        });
      </script> 

    <script type="text/javascript">
        $(document).ready(function(){
          $('#category').change(function(){
            var id = $('#category').val();
            var url = "<?php echo base_url(); ?>Product/get_subcategory_data";
                  // alert(url);alert(id);
              $.ajax({
                method: "POST",
                url     : url,
                dataType: 'json',
                data    : {"id" : id},
                success:function(data){ 
                    console.log(data);
                  $('#scategory').removeAttr("disabled")
                  var HTML = "<option value=''>Select One</option>";
                  for (var key in data) 
                    {
                    if(data.hasOwnProperty(key))
                      {
                      HTML +="<option value='"+data[key]["scatid"]+"'>" + data[key]["scatName"]+"</option>";
                    }}
                  $("#scategory").html(HTML);
                  $("#scategory").select2();
                  },
                error:function(data){
                  alert('error');
                  }
                });
            });
          });
      </script>
    
    <script type="text/javascript">
      document.addEventListener("DOMContentLoaded", function() {
        const inputField = document.getElementById("outputField");
        const toggleButton = document.getElementById("readonlyToggle");
    
        toggleButton.addEventListener("click", function() {
          inputField.readOnly = !inputField.readOnly;
        });
      });
    </script>
    
    <script type="text/javascript">
      function updateOutputField() {
        var ptype = $('#ptype').val();
    
        if (ptype == 1) {
          $('#outputField').val('<?= $com.'R-'.$pc; ?>');
        } else if (ptype == 2) {
          $('#outputField').val('<?= $com.'F-'.$pc; ?>');
        } else if (ptype == 3) {
          $('#outputField').val('<?= $com.'TLM-'.$pc; ?>');
        } else {
          $('#outputField').val('Select Product type');
        }
      }
    
      $(document).ready(function() {
        // Call the function initially when the page loads
        updateOutputField();
    
        // Add a change event listener to the ptype select
        $('#ptype').change(function() {
          updateOutputField(); // Call the function when ptype changes
        });
      });
    </script>

<script type="text/javascript">
$(document).ready(function(){
$('#cat').change(function(){
  var catid = $('#cat').val();
    //alert(catid);
  if(catid == 'newCategory')
    {
    $('#newCategory').removeAttr('class','d-none');
    $('#newcat').attr('required','required');
    }
  else
    {
    $('#newCategory').attr('class','d-none');
    $('#newcat').removeAttr('required','required');
    }
  });
});
</script>

<script type="text/javascript">
$(document).ready(function(){
$('#unit').change(function(){
  var catid = $('#unit').val();
    //alert(catid);
  if(catid == 'newUnit')
    {
    $('#newUnit').removeAttr('class','d-none');
    $('#newut').attr('required','required');
    }
  else
    {
    $('#newUnit').attr('class','d-none');
    $('#newut').removeAttr('required','required');
    }
  });
});
</script>

<!--<script type="text/javascript">-->
<!--$(document).ready(function(){-->
<!--$('#import_form').on('submit',function(event){-->
<!--  event.preventDefault();-->
<!--  $.ajax({-->
<!--    url:"<?php echo base_url(); ?>Product/excel_import",-->
<!--    method:"POST",-->
<!--    data:new FormData(this),-->
<!--    contentType:false,-->
<!--    cache:false,-->
<!--    processData:false,-->
<!--    success:function(data){-->
<!--      $('#file').val('');-->
<!--      load_data();-->
<!--      alert(data);-->
<!--      $('#templete').remove();-->
<!--      }-->
<!--    });-->
<!--  });-->
<!--});-->
<!--</script>    -->