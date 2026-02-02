<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Purchase</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Purchase</li>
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
                <h3 class="card-title">Purchase Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Purchase/save_purchase") ?>">
                  <div class="col-md-12 col-sm-12 col-12">
                    <div class="row">
                      <div class="form-group col-md-4 col-sm-4 col-xs-12">
                        <label>Purchase Date *</label>
                        <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y') ?>" required >
                      </div>
                      <div class="form-group col-md-3 col-sm-3 col-10">
                        <label>Party Name *</label>
                        <select class="form-control select2" name="supplier" id="caType_1" onchange='totalcurrentbalance(1)' required >
                          <option value="">Select One</option>
                          <?php foreach($subaccount as $value){ ?>
                          <option value="<?php echo 'G'.$value->satid; ?>"><?php echo $value->caType; ?></option>
                          <?php } ?>
                          <?php foreach($subcaccount as $value){ ?>
                          <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                          <?php } ?>
                        </select>
                        <p style="font-style: italic; margin-left: 20px;" id="acBalance_1" ></p>
                      </div>
                      <div class="form-group col-md-1 col-sm-1 col-2">
                        <button type="button" class="btn btn-danger btn-sm newLedger" data-toggle="modal" data-target=".bs-example-modal-newLedger" style="margin-top: 35px;"><i class="fa fa-plus"></i></button>
                      </div>                          
                      <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Purchase Ledger *</label>
                        <select class="form-control select2" name="sledger" id="caType_2" onchange='totalcurrentbalance(2)'  required >
                          <!--<option value="">Select One</option>-->
                          <?php foreach($mainaccount as $value){ ?>
                          <option value="<?php echo 'M'.$value->matid; ?>"><?php echo $value->scaType; ?></option>
                          <?php } ?>
                          <?php foreach($mainsaccount as $value){ ?>
                          <option value="<?php echo 'G'.$value->satid; ?>"><?php echo $value->caType; ?></option>
                          <?php } ?>
                          <?php foreach($maincaccount as $value){ ?>
                          <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                          <?php } ?>
                        </select>
                        <p style="font-style: italic; margin-left: 20px;" id="acBalance_2" ></p>
                      </div>
                      <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Purchase Type *</label>
                        <select class="form-control select2" name="puType" id="caType_3" onchange='totalcurrentbalance(3)'  required >
                          <!--<option value="">Select One</option>-->
                          <?php foreach($ptypeaccount as $value){ ?>
                          <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                          <?php } ?>
                        </select>
                        <p style="font-style: italic; margin-left: 20px;" id="acBalance_3" ></p>
                      </div>
                      <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Select Category *</label>
                        <div class="input-group input-group-sm">
                          <select class="form-control select2" name="categories" id="categories" >
                            <option value="">Select One</option>
                            <?php foreach($categories as $value){ ?>
                            <option value="<?php echo $value['catid']; ?>"><?php echo $value['catName']; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sub Category</label>
                      <select class="form-control" name="scategory" id="scategory">
                        <option value="">Select Category First</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Warehouse *</label>
                      <select class="form-control select2" name="company" required >
                        <option value="">Select One</option>
                        <?php foreach($company as $value){ ?>
                        <option value="<?php echo $value['compid']; ?>"><?php echo $value['compName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <input type="hidden" id="pCode" class="form-control" value="1" required >
                    <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Select Product *</label>
                        <select name="product" id="products" class="form-control select2">
                          <option value="">Select Category Frist</option>
                        </select>
                    </div>
                      <!--<div class="form-group col-md-4 col-sm-4 col-12">-->
                      <!--  <label>Select Product *</label>-->
                      <!--  <select class="form-control select2" id="products" >-->
                      <!--    <option value="">Select One</option>-->
                      <!--    <?php foreach($product as $value){ ?>-->
                      <!--    <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>-->
                      <!--    <?php } ?>-->
                      <!--  </select>-->
                      <!--</div>-->
                    </div>
                        
                    <div class="col-md-12 col-sm-12 col-12">
                      <table id="mtable" class="table table-bordered table-striped">
                        <thead class="btn-default">
                          <tr>
                            <th>Product</th>   
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Price</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody id="mtable">

                        </tbody>
                        <tbody>
                          <tr>
                            <td colspan="4" align="right">Total Amount *</td>
                            <td><input type="text" class="form-control" name="gAmount" id="gAmount" required readonly ></td>
                            <td></td>
                          </tr>
                           <tr>
                            <td colspan="4" align="right">Tax (% or amount)</td>
                            <td>
                              <input type="text" class="form-control" name="tax" id="tax" onkeyup="discountType()" placeholder="Tax" >
                              <input type="hidden" class="form-control" name="txAmount" id="txAmount" value="0" >
                            </td>
                            <td></td>
                          </tr>
                          <tr>
                            <td colspan="4" align="right">Net Amount *</td>
                            <td><input type="text" class="form-control" name="tAmount" id="tAmount" required readonly ></td>
                            <td></td>
                          </tr>
                          <!--<tr>-->
                          <!--  <td colspan="3" align="right">Paid Amount *</td>-->
                          <!--  <td><input type="text" class="form-control" name="pAmount" id="pAmount" onkeypress="return isNumberKey(event)" onkeyup="calculate_remain()" required ></td>-->
                          <!--  <td></td>-->
                          <!--</tr>-->
                          <!--<tr>-->
                          <!--  <td colspan="3" align="right">Due Amount *</td>-->
                          <!--  <td><input type="text" class="form-control" name="dAmount" id="dAmount" readonly ></td>-->
                          <!--  <td></td>-->
                          <!--</tr>-->
                        </tbody>
                      </table>
                    </div>
                    
                    <!--<div class="row">-->
                    <!--  <div class="form-group col-md-4 col-sm-4 col-12">-->
                    <!--    <label>Payment Method </label>-->
                    <!--    <select class="form-control select2" name="pmethod" id="caType_4" onchange='totalcurrentbalance(4)'>-->
                    <!--      <option value="">Select One</option>-->
                    <!--      <?php foreach($pmethod as $value){ ?>-->
                    <!--      <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>-->
                    <!--      <?php } ?>-->
                    <!--    </select>-->
                    <!--    <p style="font-style: italic; margin-left: 20px;" id="acBalance_4" ></p>-->
                    <!--  </div>-->
                    <!--</div>             -->
                    <div class="row">
                      <div class="form-group col-md-12 col-sm-12 col-12">
                        <label>Narration</label>
                        <textarea type="text" class="form-control" name="note" id="editor" placeholder="Narration" ></textarea>
                      </div>
                    </div>             
                    <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top:20px; text-align: center;">
                      <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
                      <a href="<?php echo site_url('Purchase') ?>" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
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
    
    <div id="newLedger" class="modal fade bs-example-modal-newLedger" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-md">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Supplier Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Purchase/save_child_account'); ?>" method="post">
            <div class="col-md-12 col-sm-12 col-12">
              <div class="row">
                <div class="col-md-6 col-sm-6 col-12">
                  <div class="form-group">
                    <label>Supplier Name *</label>
                    <input type="text" class="form-control" name="cadetails" placeholder="Supplier Name *" required >
                  </div>
                  <div class="form-group">
                    <label>Address</label>
                    <input type="text" class="form-control" name="chAddress" placeholder="Address" >
                  </div>
                  <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" class="form-control" name="chMobile" placeholder="Mobile Number" >
                  </div>
                  <div class="form-group">
                    <label>Email ID</label>
                    <input type="email" class="form-control" name="chEmail" placeholder="example@gmail.com" >
                  </div>
                </div>
                <div class="col-md-6 col-sm-6 col-12">
                  <div class="form-group">
                    <label>Select DR/CR</label>
                    <select type="text" class="form-control" name="chType" required >
                      <option value="1">Debit</option>
                      <option value="2">Credit </option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Opening Balance</label>
                    <input type="text" class="form-control" name="chBalance" value="0" placeholder="Amount" >
                  </div>
                  <div class="form-group">
                    <label>Select Status</label>
                    <select type="text" class="form-control" name="status" required >
                      <option value="">Select One</option>
                      <option value="Active">Active</option>
                      <option value="Inactive">Inactive </option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>

<?php $this->load->view('footer/footer'); ?>

    <script type="text/javascript">
        $(document).ready(function(){
          $('#categories').change(function(){
            var id = $('#categories').val();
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
        function categoryWiseProductSort() {
        // $('#categories').change(function() {
          var url = "<?php echo base_url(); ?>Sale/get_sale_product";
          var cid = $('#categories').val() ;
          var id = $('#scategory').val() ;
            // alert(url);
            // alert(id);
          $.ajax({
            method: "POST",
            url     : url,
            dataType: 'json',
            data    : {"id" : id, "cid": cid},
            success:function(data){ 
                //alert(data);
              $('#products').removeAttr("disabled")
              var HTML = "<option value=''>Select One</option>";
              for (var key in data) 
                {if (data.hasOwnProperty(key)) {
                  HTML +="<option value='"+data[key]["pid"]+"'>" + data[key]["pName"]+' ( '+ data[key]["pCode"]+' )'+"</option>";
                }}
              $("#products").html(HTML);
              },
            error:function(data){
              alert('error');
              }
            });
        //   });
        }
        $(document).ready(function() {
        // Call the function initially when the page loads
        categoryWiseProductSort();
    
        // Add a change event listener to the ptype select
        $('#scategory').change(function() {
          categoryWiseProductSort(); // Call the function when ptype changes
        });
      });
    </script>

    <script type="text/javascript">
      $(document).ready(function(){
        $('#products').change(function(){    
          var id = $('#products').val();
          var cid = $('#pCode').val();
            //alert(id);
          var info = {'id':id,'cid':cid};
          var base_url = '<?php echo base_url() ?>'+'Purchase/get_Product';
                // alert(base_url);
          var sid = 1;
          var pCode = +cid + +sid;
            //   alert(pCode);
          $('#pCode').val(pCode);
          $.ajax({
            type: 'POST',
            url: base_url,
            data:info,
            dataType: 'text',
            success: function(data){
              var jsondata = JSON.parse(data);                
              $('#mtable').append(jsondata);
              
              $('#products').val("");
              
              calculatePrice();
              }
            });
          });
        });
    </script>
    
    <script type="text/javascript" >
      function deleteProduct(o){
        var p=o.parentNode.parentNode;
        p.parentNode.removeChild(p);
         
        calculatePrice();
        }
    </script>
    
    <script type="text/javascript">
      function getTotal(id){        
        var tqnt = $('#quantity_'+id).val();
        var ppa = $('#pprice_'+id).val();
            // alert(tp); alert(quantity);
        var total = tqnt*ppa;
        
        $('#tprice_' + id).val(parseFloat(total).toFixed(2));
        
        calculatePrice();
        }
      
      function discountType()
        {
        var disc = $('#tax').val();
        var total = $('#gAmount').val();
        var discc = disc.slice(-1);
        var disca = disc.substring(0, disc.length - 1);
            //alert(discc);
        if(discc == '%')
          {
          var da = ((total*disca)/100);
            
          $('#txAmount').val(da);
          }
        else
          {
          $('#txAmount').val(disc);
          }
          //alert(remaining);
        calculatePrice();
        }

      function calculatePrice(){
        var sum=0;
        $(".tPrice").each(function()
          {
          sum += parseFloat($(this).val());
          });
        var tax = $('#txAmount').val();
        var total = +sum + +tax;
         
        $('#gAmount').val(parseFloat(sum).toFixed(2));
        $('#tAmount').val(parseFloat(total).toFixed(2));
        $('#dAmount').val(parseFloat(total).toFixed(2));
        }

      function calculate_remain(){
        var paid = $('#pAmount').val();
        var total = $('#tAmount').val();
        var due = total-paid;
        
        $('#dAmount').val(parseFloat(due).toFixed(2));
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

    