<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Raw Material Requisition</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Raw Material Requisition</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Raw Material Requisition Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Quotation/save_purchase_quotation") ?>">
                  <div class="row">
                    <div class="form-group col-md-3 col-sm-3 col-12">
                      <label>Requisition Date *</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y') ?>" required >
                    </div>
                    <!--<div class="form-group col-md-4 col-sm-4 col-12">-->
                    <!--  <label>Select Party Name *</label>-->
                    <!--  <select class="form-control select2" name="customer" id="caType_1" onchange='totalcurrentbalance(1)' required >-->
                    <!--    <option value="">Select One</option>-->
                    <!--    <?php foreach($subcaccount as $value){ ?>-->
                    <!--    <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>-->
                    <!--    <?php } ?>-->
                    <!--  </select>-->
                    <!--  <p style="font-style: italic; margin-left: 20px;" id="acBalance_1" ></p>-->
                    <!--</div>-->
                    <div class="form-group col-md-3 col-sm-3 col-12">
                      <label>Select Category *</label>
                      <select class="form-control select2" name="category" id="category" required >
                        <option value="">Select One</option>
                        <?php foreach($category as $value){ ?>
                        <option value="<?php echo $value['catid']; ?>"><?php echo $value['catName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-3 col-sm-3 col-12">
                      <label>Select Sub Category</label>
                      <select class="form-control" name="scategory" id="scategory" required >
                        <option value="">Select Category First</option>
                      </select>
                    </div>
                    <div class="form-group col-md-3 col-sm-3 col-12">
                      <label>Select Product *</label>
                      <select class="form-control select2" id="products" >
                        <option value="">Select One</option>
                        <!--<?php foreach($product as $value){ ?>-->
                        <!--<option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>-->
                        <!--<?php } ?>-->
                      </select>
                    </div>
                  </div>

                  <div class="col-md-12 col-sm-12 col-12" >
                    <table id="mtable" class="table table-bordered table-striped">
                      <thead class="btn-default">
                        <tr>
                          <th>Product</th>
                          <th>Stock</th>
                          <th>Quantity</th>
                          <!--<th>Unit Price</th>-->
                          <!--<th>Total Price</th>-->
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody id="tbody">

                      </tbody>
                    </table>
                  </div>

                  <div class="row">
                    <!--<div class="form-group col-md-4 col-sm-4 col-12">-->
                    <!--  <label>Total Amount *</label>-->
                    <!--  <input type="text" class="form-control" name="tAmount" id="tAmount" required readonly >-->
                    <!--</div> -->
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Instructed By *</label>
                      <select class="form-control select2" name="instructedBy" required >
                        <option value="">Select One</option>
                        <?php foreach($employee as $value){ ?>
                        <option value="<?php echo $value['empid']; ?>"><?php echo $value['empName'].' ( '.$value['empCode'].' )'; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Instructed For *</label>
                      <select class="form-control select2" name="instructedFor" required >
                        <option value="">Select One</option>
                        <?php foreach($employee as $value){ ?>
                        <option value="<?php echo $value['empid']; ?>"><?php echo $value['empName'].' ( '.$value['empCode'].' )'; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-12 col-sm-12 col-12">
                      <label>Note</label>     
                      <textarea type="text" class="form-control" name="note" id="editor" placeholder="If have any note" rows="4" ></textarea>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
                    <a href="<?php echo site_url('Requisition') ?>" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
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
      $(document).ready(function(){
        $('#scategory').change(function(){
          var url = "<?php echo base_url(); ?>Quotation/get_requisition_rproduct";
          var cid = $('#category').val() ;
          var id = $('#scategory').val() ;
            //alert(cid); alert(id); alert(url);
          $.ajax({
            method: "POST",
            url     : url,
            dataType: 'json',
            data    : {"id" : id, "cid": cid},
            success:function(data){ 
                //alert(data);
              $('#products').removeAttr("disabled")
              var HTML = "<option value=''>Select One</option>";
              for(var key in data) 
                {
                if (data.hasOwnProperty(key)){
                  HTML +="<option value='"+data[key]["pid"]+"'>" + data[key]["pName"]+' ( '+ data[key]["pCode"]+' )'+"</option>";
                }}
              $("#products").html(HTML);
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
        $('#products').change(function(){        
          var id = $('#products').val();
          var url = '<?php echo base_url() ?>'+'Quotation/get_Requisition_Product/' + id;
          //alert(id); alert(url);
          $.ajax({
            type: 'GET',
            url: url,
            dataType: 'text',
            success: function(data){
              var jsondata = JSON.parse(data);                
              $('#tbody').append(jsondata);
              }
            });
          });
        });
    </script>
    
    <script type="text/javascript" >
      function deleteProduct(o) {
        var p=o.parentNode.parentNode;
         p.parentNode.removeChild(p);
         
         calculateTotalPrice();
        }
    </script>

    <script type="text/javascript">
      function getTotal(id)
        {
        var tp = $('#sprice_' + id).val();
        var qnt = $('#quantity_' + id).val();
        
        var total = qnt*tp;
        
        $('#tprice_' + id).val(parseFloat(total).toFixed(2));
        
        calculateTotalPrice();
        }

      function calculateTotalPrice(){
        var sum=0;
        $(".tPrice").each(function(){
            sum += parseFloat($(this).val());
            });
            //alert(sum);
        $('#tAmount').val(parseFloat(sum).toFixed(2));
        }
    </script>

    <script type="text/javascript">
      function totalcurrentbalance(id){
        var atid = $('#caType_'+id).val();
        var url = '<?php echo base_url() ?>' + 'Voucher/get_account_current_balance_data';
          //alert(atid); alert(url);
        $.ajax({
          method: 'POST',
          url     : url,
          dataType: 'json',
          data    : {'atid' : atid},
          success: function(data){
            //alert(data);
            var HTML = "<span> CR. BL. # "+data+"</span>";
            //alert(HTML);
            $('#acBalance_'+id).html(HTML);
            },
          error:function(){
            alert('error');
            }
          });
        }
    </script>