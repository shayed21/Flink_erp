<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Sales</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Sales</li>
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
                <h3 class="card-title">Sale Voucher</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo base_url() ?>Sale/saved_sale" enctype='multipart/form-data' >
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Date *</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y') ?>" required >
                    </div>
                    <div class="form-group col-md-3 col-sm-3 col-10">
                      <label> Party Name *</label>
                      <select class="form-control select2" name="customer" id="caType_1" onchange='totalcurrentbalance(1)' required >
                        <option value="">Select One</option>
                        <?php foreach($subcaccount as $value){ ?>
                        <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails.' ( '.$value->chMobile.' )'; ?></option>
                        <?php } ?>
                      </select>
                      <p style="font-style: italic; margin-left: 20px;" id="acBalance_1" ></p>
                    </div>
                    <div class="form-group col-md-1 col-sm-1 col-2">
                      <button type="button" class="btn btn-danger btn-sm newLedger" data-toggle="modal" data-target=".bs-example-modal-newLedger" style="margin-top: 35px;"><i class="fa fa-plus"></i></button>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Party Address</label>
                      <p style="font-style: italic;" id="paddress" ></p>
                    </div>
                      
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sales Ledger *</label>
                      <select class="form-control select2" name="sledger" id="caType_2" onchange='totalcurrentbalance(2)'  required >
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
                      <label>Select Products Type *</label>
                      <select class="form-control select2" name="sType" id="caType_3" onchange='totalcurrentbalance(3)'  required >
                        <!--<option value="">Select One</option>-->
                        <?php foreach($ptypeaccount as $value){ ?>
                        <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                        <?php } ?>
                      </select>
                      <p style="font-style: italic; margin-left: 20px;" id="acBalance_3" ></p>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sales Type *</label>
                      <select class="form-control" name="scType" id="scType" required >
                        <option value="1">Retail Sale</option>
                        <option value="2">Whole Sale</option>
                      </select>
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
                        <label>Select Product *</label>
                        <select name="pid" id="products" class="form-control select2" required >
                          <option value="">Select Category Frist</option>
                        </select>
                    </div>
                    <!--<div class="form-group col-md-4 col-sm-4 col-12">-->
                    <!--  <label>Select Product *</label>-->
                    <!--  <select class="form-control select2" id="productID" >-->
                    <!--    <option value="">Select One</option>-->
                    <!--    <?php foreach($product as $value){ ?>-->
                    <!--    <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>-->
                    <!--    <?php } ?>-->
                    <!--  </select>-->
                    <!--</div>-->
                  </div>
                  
                  <div class="col-md-12 col-sm-12 col-12" >
                    <table id="mtable" class="table table-bordered table-striped">
                      <thead class="btn-default">
                        <tr>
                          <!--<th>Sl No</th>-->
                          <th>Item Name</th>
                          <th>Discount (%)</th>
                          <th>Unit</th>
                          <th>Quantity</th>
                          <th>Unit Price(MRP)</th>
                          <th>Sub Total</th> 
                          <th>Action</th>                       
                        </tr>
                      </thead>
                      <tbody id="tbody">

                      </tbody>
                      <tbody>
                        <tr>
                          <td colspan="5" align="right">Sub Total Amount</td>
                          <td>
                            <input type="text" class="form-control" id="stAmount" name="stAmount" placeholder="Amount" value="0" required readonly >
                          </td>
                          <td></td>
                        </tr>
                        <!--<tr>-->
                        <!--  <td colspan="4" align="right">Regular Discount</td>-->
                        <!--  <td>-->
                        <!--    <input type="text" class="form-control" name="discount" id="discount"  value="0" onkeyup="discountType()" >-->
                        <!--    <input type="hidden" class="form-control" name="disAmount" id="disAmount" value="0" >-->
                        <!--  </td>-->
                        <!--  <td></td>-->
                        <!--</tr>-->
                        <tr>
                          <td colspan="5" align="right">Special Discount</td>
                          <td>
                            <input type="text" class="form-control" name="sdiscount" id="sdiscount"  value="0" onkeyup="sdiscountType()" >
                            <input type="hidden" class="form-control" name="sdisAmount" id="sdisAmount" value="0">
                          </td>
                          <td></td>
                        </tr>
                        <tr>
                          <td colspan="5" align="right">Delivery Charge</td>
                          <td>
                            <input type="text" class="form-control" name="delivery" id="delivery" value="0" onkeyup="calculate_remain()" >
                          </td>
                          <td></td>
                        </tr>
                        <tr>
                          <td colspan="5" align="right">VAT</td>
                          <td>
                            <input type="text" class="form-control" name="vat" id='vat' onkeyup="calculate_vat()" value="0" >
                            <input type="hidden" class="form-control" name="vAmount" id="vAmount" value="0" >
                          </td>
                          <td></td>
                          <input type="hidden" class="form-control" name="ait" id="ait" onkeyup="calculate_remain()" value="0" >
                        </tr>
                        <tr>
                          <td colspan="5" align="right">Net Amount *</td>
                          <td><input type="text" class="form-control" name="tAmount" id="tAmount" required readonly ></td>
                          <td></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Sales Representative Name</label>
                      <select class="form-control select2" name="empid" id="empid" >
                        <option value="">Select One</option>
                        <?php foreach($employee as $value){ ?>
                        <option <?php echo ($_SESSION['empid'] == $value['empid'])?'selected':''?> value="<?php echo $value['empid']; ?>"><?php echo $value['empName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sales Method *</label>
                      <select class="form-control" name="sMethod" id="sMethod" required >
                        <option value="">Select One</option>
                        <option value="3">Direct Sale</option>
                        <option value="4">Vpp Challan</option>
                        <option value="5">Condition Challan</option>
                        <option value="6">Credit/Due Challan</option>
                      </select>
                    </div>
                    <div class="d-none col-md-4 col-sm-4 col-12" id="postCode" style="width: 30%;">
                      <div class="form-group col-md-12 col-sm-12 col-12" style="width: 100%;">
                        <label>Post Code</label>
                        <div style="width: 100%;">
                        <input type="text" class="form-control" name="postCode" placeholder="Challan Post Code" >
                        </div>
                      </div>
                    </div>

                    <div class="d-none col-md-4 col-sm-4 col-12" id="courier" style="width: 30%;" >
                      <div class="form-group col-md-12 col-sm-12 col-12" style="width: 100%;">
                        <label>Courier</label>
                        <div style="width: 100%;">
                        <input type="text" class="form-control" name="courier" placeholder="Challan Courier" >
                        </div>
                      </div>
                    </div>
                    
                    <div class="form-group col-md-12 col-sm-12 col-12">
                      <label>Narration</label>
                      <textarea type="text" class="form-control" name="note" id="editor" placeholder="If have any note" rows="4" ></textarea>
                    </div>
                  </div>
                    
                  <div class="form-group col-md-12 col-sm-12 col-xs-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info" ><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
                    <a href="<?php echo site_url('Sale') ?>" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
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
            <h4 class="modal-title">Party Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Sale/save_child_account'); ?>" method="post">
            <div class="col-md-12 col-sm-12 col-12">
              <div class="row">
                <div class="col-md-6 col-sm-6 col-12">
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Select Account First *</label>
                    <select type="text" class="form-control select2" name="ltype" required >
                        <option value="">Select One</option>
                        <?php foreach($subaccount as $value){ ?>
                        <option value="<?php echo $value['satid']; ?>"><?php echo $value['caType']; ?></option>
                        <?php } ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Party Name *</label>
                    <input type="text" class="form-control" name="cadetails" placeholder="Party Name" required >
                  </div>
                  <div class="form-group">
                    <label>Party Company </label>
                    <input type="text" class="form-control" name="chCompany" placeholder="Party Company">
                  </div>
                  <div class="form-group">
                    <label>Address</label>
                    <input type="text" class="form-control" name="chAddress" placeholder="Address" >
                  </div>
                  <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" class="form-control" name="chMobile" placeholder="Mobile Number" >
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
                      <option value="Active">Active</option>
                      <option value="Inactive">Inactive </option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Email ID</label>
                    <input type="email" class="form-control" name="chEmail" placeholder="example@gmail.com" >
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
                    // console.log(data);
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
          var cid = $('#categories').val();
          var id = $('#scategory').val();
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
              var HTML = "<option value=''>Select One</option><option value='all'>All</option>";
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
      $('#products').change(function(){
        var id = $('#products option:selected').val();
        var sid = $('#scategory option:selected').val();
        var stid = $('#scType').val();
        var info = {'id':id,'stid':stid, 'sid':sid};
        var url = '<?php echo base_url() ?>' + 'Sale/get_product_details/';
          //alert(id); alert(stid); alert(url); exit();
        $.ajax({
          type: 'POST',
          async: false,
          url: url,
          data:info,
          dataType: 'json',
          success: function(data){
            //alert(data);

            $('#mtable').append(data);
            
            calculateTotalPrice();
            //$('#productID').val('');
            }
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
      function totalPrice(id)
        {
        var qnt = $('#quantity_'+id).val();
        var price = $('#sprice_'+id).val();
        
        var pdis = $('#pdiscount_'+id).val();
        
        var tPrice = price * qnt;
        
        var final = (tPrice*pdis)/100;
        
        var totalPrice = tPrice - final;
        
        $('#tprice_'+id).val(parseFloat(totalPrice).toFixed(2));
        
        calculateTotalPrice();
        calculate_remain();
        }

      function calculateTotalPrice()
        {
        var sum=0;
        $(".tPrice").each(function(){
            sum += parseFloat($(this).val());
            });
            //alert(sum);
        $('#stAmount').val(parseFloat(sum).toFixed(2));
        $('#tAmount').val(parseFloat(sum).toFixed(2));
        $('#dAmount').val(parseFloat(sum).toFixed(2));
        }
        
      function discountType()
        {
        var disc = $('#discount').val();
        var total = $('#stAmount').val();
        var discc = disc.slice(-1);
        var disca = disc.substring(0, disc.length - 1);
        //alert(total); alert(tsa);
        
        if(discc == '%')
          {
          var dis = ((total*disca)/100);
          $('#discount').val(disc);
          }
        else
          {
          var dis = disc;
          }
          
        $('#disAmount').val(parseFloat(dis).toFixed(2));
        
        calculate_remain();
        }
        
      function sdiscountType()
        {
        var disc = $('#sdiscount').val();
        var total = $('#stAmount').val();
        var discc = disc.slice(-1);
        var disca = disc.substring(0, disc.length - 1);
        
        console.log(discc, disca, disc);
        
        if(discc == '%')
          {
          var dis = ((total*disca)/100);
          $('#sdiscount').val(disc);
          }
        else
          {
          var dis = disc;
          }
          console.log(dis);
        $('#sdisAmount').val(parseFloat(dis).toFixed(2));
        
        calculate_remain();
        }
      
      function calculate_vat()
        {
        var disc = $('#vat').val();
        var total = $('#stAmount').val();
        var discc = disc.slice(-1);
        var disca = disc.substring(0, disc.length - 1);
        //alert(total); alert(tsa);
        
        if(discc == '%')
          {
          var dis = ((total*disca)/100);
          }
        else
          {
          var dis = disc;
          }
          
        $('#vAmount').val(parseFloat(dis).toFixed(2));
        
        calculate_remain();
        }

      function calculate_remain()
        {
        var total = $('#stAmount').val();
        //var paid = $('#pAmount').val();
        // var dis = $('#disAmount').val();
        var sdis = $('#sdisAmount').val();
        var vat = $('#vAmount').val();
        var ait = $('#ait').val();
        var delivery = $('#delivery').val();
        
        var ta = +total + +vat + +ait + +delivery;
        var tpa = sdis;
        var tna = ta - tpa;
        //var tda = total - tpa;
        
        $('#tAmount').val(parseFloat(tna).toFixed(2));
        //$('#dAmount').val(parseFloat(tda).toFixed(2));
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
    
    <script type="text/javascript">
      function totalcurrentbalance(id){
        var cid = $('#caType_'+id).val();
        var url = '<?php echo base_url() ?>' + 'Sale/get_child_account_data';
        var id = cid.slice(1);
          //alert(cid); alert(id); alert(url);
        $.ajax({
          method: 'POST',
          url     : url,
          dataType: 'json',
          data    : {'id' : id},
          success: function(data){
            //alert(data);
            var HTML = "<span>"+data["chAddress"]+"</span>";
            //alert(HTML);
            $('#paddress').html(HTML);
            },
          error:function(){
            alert('error');
            }
          });
        }
    </script>
    
    <script type="text/javascript">
      $(document).ready(function(){
        $('#sMethod').on('change',function(){
          var sMethod = $("#sMethod").val();
          
          if(sMethod == 3 || sMethod == 4  || sMethod == 6)
            {
            $('#postCode').removeAttr('class','d-none');
            $('#courier').attr('class','d-none');
            }
          else if(sMethod == 5)
            {
            $('#postCode').attr('class','d-none');
            $('#courier').removeAttr('class','d-none');
            }
          else
            {
            $('#postCode').attr('class','d-none');
            $('#courier').attr('class','d-none');
            }
          });
        });
    </script>