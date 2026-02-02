<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Product</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Product</li>
            </ol>
          </div>
        </div>
      </div>
    </section>
 <?php
    $parts = explode('-', $product['pCode']);
    // var_dump($parts[1]);
  ?>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Update Product</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo base_url() ?>Product/update_product" enctype="multipart/form-data" >
                  <div class="row">
                    <input type="hidden" name="pid" value="<?php echo $product['pid']; ?>" required >
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Product Code</label>
                      <input type="text" class="form-control" name="pCode" id="outputField" value="<?php echo $product['pCode']; ?>" required >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Product Name *</label>
                      <input type="text" class="form-control" name="pName" value="<?php echo $product['pName']; ?>" required >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Category *</label>
                      <select class="form-control select2" name="category" id="category" required >
                        <option value="">Select One</option>
                        <?php foreach($category as $value) { ?>
                        <option <?php echo ($product['catid'] == $value['catid'])?'selected':''?> value="<?php echo $value['catid']; ?>"><?php echo $value['catName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sub Category</label>
                      <select class="form-control select2" name="scategory" id="scategory" >
                        <option value="">Select One</option>
                        <?php foreach($scategory as $value) { ?>
                        <option <?php echo ($product['scatid'] == $value['scatid'])?'selected':''?> value="<?php echo $value['scatid']; ?>"><?php echo $value['scatName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Product Unit *</label>
                      <select class="form-control" name="unit" required >
                        <option value="">Select One</option>
                        <?php foreach($unit as $value) { ?>
                        <option <?php echo ($product['untid'] == $value['untid'])?'selected':''?> value="<?php echo $value['untid']; ?>"><?php echo $value['untName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Product Type *</label>
                      <select class="form-control" name="ptype" id="ptype" required >
                        <option value="">Select One</option>
                        <option <?php echo ($product['ptid'] == 1)?'selected':''?> value="1">Raw Product</option>
                        <option <?php echo ($product['ptid'] == 2)?'selected':''?> value="2">Finish Product</option>
                        <option <?php echo ($product['ptid'] == 3)?'selected':''?> value="3">TLM Product</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Purchase Price *</label>
                      <input type="text" class="form-control" name="pprice" id="pprice" onkeyup="totalsaleprice()" value="<?php echo $product['pprice']; ?>"  required >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>MRP</label>
                      <input type="text" class="form-control" name="rprice" value="<?php echo $product['rprice']; ?>" >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Wholesale Price</label>
                      <input type="text" class="form-control" name="sprice" id="sprice" value="<?php echo $product['sprice']; ?>" >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Product Warranty</label>
                      <input type="text" class="form-control" name="warranty" value="<?php echo $product['warranty']; ?>"  >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Alert Quantity</label>
                      <input type="number" class="form-control" name="alertq" value="<?php echo $product['alertq']; ?>"   >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Stock in Showroom</label>
                      <input type="number" class="form-control" name="showStock" value="<?php echo $product['showStock']; ?>"   >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Stock in Store (Raw)</label>
                      <input type="number" class="form-control" name="showStockR" value="<?php echo $product['showStockR']; ?>"   >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Stock in Store (Finish)</label>
                      <input type="number" class="form-control" name="showStockF" value="<?php echo $product['showStockF']; ?>"   >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-xs-12">
                      <label>Product Image <small style="color: red;">( Maximum image size 500kb and png, jpg format )</small></label><br>
                      <input type="file" name="userfile" >
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12" style="text-align: center; margin-top: 20px;">
                    <div class="col-md-9 col-md-offset-4">  
                      <button type="submit" class="btn btn-info"><i class="far fa-save"></i> Update</button>
                      <a href="<?php echo site_url('Product') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
 

<?php $this->load->view('footer/footer'); ?>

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
            //alert(data);
          $('#scategory').removeAttr("disabled")
          var HTML = "<option value=''>Select One</option>";
          for (var key in data) 
            {
            if(data.hasOwnProperty(key))
              {
              HTML +="<option value='"+data[key]["scatid"]+"'>" + data[key]["scatName"]+"</option>";
            }}
          $("#scategory").html(HTML);
          },
        error:function(data){
          alert('error');
          }
        });
    });
  });
</script>

<script type="text/javascript">
      $(document).ready(function(){
        $('#ptype').change(function(){
          var ptype = $('#ptype').val();
            // alert(ptype);
            if(ptype == 1){
                $('#outputField').val('<?= $parts[0].'-R-'.$parts[2]; ?>');
            }
            else if(ptype == 2){
                $('#outputField').val('<?= $parts[0].'-F-'.$parts[2]; ?>');
            }
            else if(ptype == 3){
                $('#outputField').val('<?= $parts[0].'-TLM-'.$parts[2]; ?>');
            }
            else{
                $('#outputField').val('Select Product type');
            }
          });
        });
    </script>
    <script type="text/javascript">
      function totalsaleprice()
        {
        var pp = $('#pprice').val();
        var pv = $('#pvat').val();
        var pa = $('#pait').val();
        //var pt = $('#tax').val();
            //alert(pp); alert(pv); alert(pa);
        var vat = (pp*pv)/100;
        var tvat = +pp + +vat;
        
        var ait = (tvat*pa)/100;
        var tait = +tvat + +ait;
        
        //var tax = (tait*pt)/100;
        //var tsp = +tait + +tax;
        
        $('#sprice').val(parseFloat(tait).toFixed(2));
        }
    </script>