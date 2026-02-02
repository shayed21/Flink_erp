<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Purchase Approve</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Purchase Approve</li>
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
                <h3 class="card-title">Purchase Approve Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Purchase/approve_purchase"); ?>">
                  <div class="row">
                    <input type="hidden" name="puid" value="<?php echo $purchase['puid']; ?>" required >
                    <input type="hidden" name="puCode" value="<?php echo $purchase['challan']; ?>" required >
                    <div class="form-group col-md-4 col-sm-4 col-xs-12">
                      <label>Purchase Date</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y',strtotime($purchase['puDate'])) ?>" required >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Party Name *</label>
                      <select class="form-control select2" name="supplier" id="caType_1" onchange='totalcurrentbalance(1)' required >
                        <option value="">Select One</option>
                        <?php foreach($subaccount as $value){ ?>
                        <option <?php echo ($purchase['supType'].''.$purchase['supid'] == 'G'.$value->satid)?'selected':''?> value="<?php echo 'G'.$value->satid; ?>"><?php echo $value->caType; ?></option>
                        <?php } ?>
                        <?php foreach($subcaccount as $value){ ?>
                        <option <?php echo ($purchase['supType'].''.$purchase['supid'] == 'L'.$value->caid)?'selected':''?> value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                        <?php } ?>
                      </select>
                      <p style="font-style: italic; margin-left: 20px;" id="acBalance_1" ></p>
                      
                      <!--<select class="form-control select2" name="supplier" required >-->
                      <!--  <option value="">Select One</option>-->
                      <!--  <?php foreach($supplier as $value) { ?>-->
                      <!--  <option <?php echo ($purchase['supid'] == $value['supid'])?'selected':''?> value="<?php echo $value['supid']; ?>" ><?php echo $value['supName'].' ( '.$value['supCode'].' )'; ?></option>-->
                      <!--  <?php } ?>-->
                      <!--</select>-->
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Purchase Ledger *</label>
                      <select class="form-control select2" name="sledger" id="caType_2" onchange='totalcurrentbalance(2)' required >
                        <option value="">Select One</option>
                        <?php foreach($mainaccount as $value){ ?>
                        <option <?php echo ($purchase['slType'].''.$purchase['sLegder'] == 'M'.$value->matid)?'selected':''?> value="<?php echo 'M'.$value->matid; ?>"><?php echo $value->scaType; ?></option>
                        <?php } ?>
                        <?php foreach($mainsaccount as $value){ ?>
                        <option <?php echo ($purchase['slType'].''.$purchase['sLegder'] == 'G'.$value->satid)?'selected':''?> value="<?php echo 'G'.$value->satid; ?>"><?php echo $value->caType; ?></option>
                        <?php } ?>
                        <?php foreach($maincaccount as $value){ ?>
                        <option <?php echo ($purchase['slType'].''.$purchase['sLegder'] == 'L'.$value->caid)?'selected':''?> value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                        <?php } ?>
                      </select>
                      <p style="font-style: italic; margin-left: 20px;" id="acBalance_2" ></p>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Purchase Type *</label>
                        <select class="form-control select2" name="puType" id="caType_3" onchange='totalcurrentbalance(3)'  required >
                          <option value="">Select One</option>
                          <?php foreach($ptypeaccount as $value){ ?>
                          <option <?php echo ($purchase['puType'] == 'L'.$value->caid)?'selected':''?> value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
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
                            <option <?php echo ($pp['catid'] == $value['catid'])?'selected':''?> value="<?php echo $value['catid']; ?>"><?php echo $value['catName']; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sub Category</label>
                      <select class="form-control select2" name="scategory" id="scategory" >
                        <option value="">Select One</option>
                        <?php foreach($scategory as $value) { ?>
                        <option <?php echo ($pp['scatid'] == $value['scatid'])?'selected':''?> value="<?php echo $value['scatid']; ?>"><?php echo $value['scatName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Warehouse *</label>
                      <select class="form-control select2" name="company" required >
                        <option value="">Select One</option>
                        <?php foreach($company as $value){ ?>
                        <option <?php echo ($purchase['compid'] == $value['compid'])?'selected':''?> value="<?php echo $value['compid']; ?>"><?php echo $value['compName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Select Product *</label>
                        <select name="product" id="products" class="form-control select2">
                          <option value="">Select Category Frist</option>
                        </select>
                    </div>
                    <!--<div class="form-group col-md-4 col-sm-4 col-12">-->
                    <!--  <label>Select Product</label>-->
                    <!--  <select class="form-control select2"  id="products" >-->
                    <!--    <option value="">Select Supplier</option>-->
                    <!--    <?php foreach($product as $value){ ?>-->
                    <!--    <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>-->
                    <!--    <?php } ?>-->
                    <!--  </select>-->
                    <!--</div>-->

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
                        <tbody id="tbody">
                          <?php foreach($pproduct as $value){
                          $id = $value['pid'];
                          ?>
                          <tr>
                            <td>
                              <?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?>
                              <input type="hidden" name='product[]' value="<?php echo $value['pid']; ?>" required >
                            </td>
                            <td>
                              <?php if($value['ptid'] == 1){ ?>
                              <?php echo 'Raw Product'; ?>
                              <?php } else if($value['ptid'] == 2){ ?>
                              <?php echo 'Finish Product'; ?>
                              <?php } else{ ?>
                              <?php echo 'TLM Product'; ?>
                              <?php } ?>
                            </td>
                            <td>
                              <input type='text' class="form-control" name='quantity[]'  id="quantity_<?php echo $value['pid']?>" onkeyup="getTotal('<?php echo $id ?>')" value="<?php echo $value['quantity']; ?>" required >
                            </td>
                            <td>
                              <input type='text' class="form-control" name='pprice[]' id='pprice_<?php echo $id; ?>' onkeyup='getTotal(<?php echo $value['pid']?>)' value='<?php echo $value['pprice']; ?>' required >
                            </td>
                            <td>
                              <input type='text' class='form-control tPrice' name='tprice[]' id='tprice_<?php echo $id; ?>'  value='<?php echo $value['tprice']; ?>' required readonly >
                            </td>
                            <td>
                              <span class='item_remove btn btn-danger' onclick='deleteProduct(this)' ><i class='fa fa-trash'></i></span>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                        <tbody>
                          <tr>
                            <td colspan="4" align="right">Total Amount *</td>
                            <td><input type="text" class="form-control" name="gAmount" id="gAmount" value="<?php echo $purchase['gAmount']; ?>" required readonly ></td>
                            <td></td>
                          </tr>
                          <tr>
                            <td colspan="4" align="right">Tax Amount</td>
                            <td>
                              <input type="text" class="form-control" name="tax" id="tax" onkeyup="discountType()" value="<?php echo $purchase['tax']; ?>" placeholder="Tax Amount" >
                              <input type="hidden" class="form-control" name="txAmount" id="txAmount" value="<?php echo $purchase['txAmount']; ?>" >
                            </td>
                            <td></td>
                          </tr>
                          <tr>
                            <td colspan="4" align="right">Total Price *</td>
                            <td><input type="text" class="form-control" name="tAmount" id="tAmount" value="<?php echo $purchase['tAmount']; ?>" required readonly ></td>
                            <td></td>
                          </tr>
                          <!--<tr>-->
                          <!--  <td colspan="3" align="right">Paid Amount *</td>-->
                          <!--  <td><input type="text" class="form-control" name="pAmount" id="pAmount" onkeyup="calculate_remain()" value="<?php echo $purchase['pAmount']; ?>" onkeypress="return isNumberKey(event)" required ></td>-->
                          <!--  <td></td>-->
                          <!--</tr>-->
                          <!--<tr>-->
                          <!--  <td colspan="3" align="right">Due Amount *</td>-->
                          <!--  <td><input type="text" class="form-control" name="dAmount" id="dAmount" value="<?php echo $purchase['dAmount']; ?>" readonly ></td>-->
                          <!--  <td></td>-->
                          <!--</tr>-->
                        </tbody>
                      </table>  
                    </div>    

                    <!--<div class="form-group col-md-4 col-sm-4 col-xs-12">-->
                    <!--  <label>Account Type *</label>-->
                    <!--  <select class="form-control" name="accountType" id="accountType" required >-->
                    <!--    <option <?php echo ($purchase['accountType'] == 'Cash')?'selected':''?> value="Cash">Cash</option>-->
                    <!--    <option <?php echo ($purchase['accountType'] == 'Bank')?'selected':''?> value="Bank">Bank</option>-->
                    <!--    <option <?php echo ($purchase['accountType'] == 'Mobile')?'selected':''?> value="Mobile">Mobile</option>-->
                    <!--  </select>-->
                    <!--</div>-->
                    <!--<div class="form-group col-md-4 col-sm-4 col-xs-12">-->
                    <!--  <label>Account Number *</label>-->
                    <!--  <select name="accountNo" id="accountNo" class="form-control" required >-->
                    <!--    <option value="">Select Account Type First</option>-->
                    <!--  </select>-->
                    <!--</div>-->
                    <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Payment Method</label>
                        <select class="form-control select2" name="pmethod" id="caType_4" onchange='totalcurrentbalance(4)'>
                          <option value="">Select One</option>
                          <?php foreach($pmethod as $value){ ?>
                          <option <?php echo ($purchase['accountType'] == 'L'.$value->caid)?'selected':''?> value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                          <?php } ?>
                        </select>
                        <p style="font-style: italic; margin-left: 20px;" id="acBalance_4" ></p>
                    </div>
                    <div class="form-group col-md-12 col-sm-12 col-xs-12">
                      <label>Narration</label>
                      <!--<input type="text" class="form-control" name="note" value="<?php echo $purchase['note']; ?>" >-->
                      <textarea type="text" class="form-control" name="note" id="editor" placeholder="Narration" ><?php echo $purchase['note']; ?></textarea>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
                    <a href="<?php echo site_url('Purchase') ?>" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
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
            //alert(id);
          var base_url = '<?php echo base_url() ?>'+'Purchase/get_Product/'+id;
                // alert(base_url);
          $.ajax({
            type: 'GET',
            url: base_url,
            dataType: 'text',
            success: function(data){
              var jsondata = JSON.parse(data);                
              $('#mtable').append(jsondata);
              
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
      $(document).ready(function(){
        var value = $("#accountType").val();
        $('#accountNo').empty();
        getAccountNo(value, '#accountNo');
        $('#accountNo').val("<?php echo $purchase['accountNo'] ?>");
        });

      $('#accountType').on('change',function(){
        var value = $(this).val();
        $('#accountNo').empty();
        getAccountNo(value, '#accountNo');
        });
        
        function getAccountNo(value,place){
          $(place).empty();
          if(value != ''){
            $.ajax({
              url: '<?php echo site_url()?>Voucher/getAccountNo',
              async: false,
              dataType: "json",
              data: 'id=' + value,
              type: "POST",
              success: function (data){
                $(place).append(data);
                $(place).trigger("chosen:updated");
                }
              });
            }
          else
            {
            customAlert('Please Select Account Type', "error", true);
            }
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
