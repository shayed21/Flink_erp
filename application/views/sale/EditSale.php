<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Update Sales</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Update Sales</li>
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
                <h3 class="card-title">Update Sale Information</h3>
              </div>
                <?php
                    // echo '<pre>';
                    // print_r($sale);
                ?>
              <div class="card-body">
                <form method="POST" action="<?php echo base_url() ?>Sale/update_sale" >
                  <input type="hidden" name="said" value="<?php echo $sale['said']; ?>" required >
                  <input type="hidden" name="puCode" value="<?php echo $sale['invoice']; ?>" required >
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Sale Date *</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y', strtotime($sale['saDate'])) ?>" required >
                    </div> 
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Party Name *</label>
                      <select class="form-control select2" name="customer" id="caType_1" onchange='totalcurrentbalance(1)' required >
                        <option value="">Select One</option>
                        <!--<?php foreach($subaccount as $value){ ?>-->
                        <!--<option <?php echo ($sale['custType'].''.$sale['custid'] == 'G'.$value->satid)?'selected':''?> value="<?php echo 'G'.$value->satid; ?>"><?php echo $value->caType; ?></option>-->
                        <!--<?php } ?>-->
                        <?php foreach($subcaccount as $value){ ?>
                        <option <?php echo ($sale['custType'].''.$sale['custid'] == 'L'.$value->caid)?'selected':''?> value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails.' ( '.$value->chMobile.' )'; ?></option>
                        <?php } ?>
                      </select>
                      <p style="font-style: italic; margin-left: 20px;" id="acBalance_1" ></p>
                      
                      <!--<select class="form-control select2" name="customer" required >-->
                      <!--  <option value="">Select One</option>-->
                      <!--  <?php foreach($customer as $value){ ?>-->
                      <!--  <option <?php echo ($sale['custid'] == $value['custid'])?'selected':''?> value="<?php echo $value['custid']; ?>"><?php echo $value['custName'].' ( '.$value['custCode'].' )'; ?></option>-->
                      <!--  <?php } ?>-->
                      <!--</select>-->
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sales Ledger *</label>
                      <select class="form-control select2" name="sledger" id="caType_2" onchange='totalcurrentbalance(2)' required >
                        <option value="">Select One</option>
                        <?php foreach($mainaccount as $value){ ?>
                        <option <?php echo ($sale['slType'].''.$sale['sLegder'] == 'M'.$value->matid)?'selected':''?> value="<?php echo 'M'.$value->matid; ?>"><?php echo $value->scaType; ?></option>
                        <?php } ?>
                        <?php foreach($mainsaccount as $value){ ?>
                        <option <?php echo ($sale['slType'].''.$sale['sLegder'] == 'G'.$value->satid)?'selected':''?> value="<?php echo 'G'.$value->satid; ?>"><?php echo $value->caType; ?></option>
                        <?php } ?>
                        <?php foreach($maincaccount as $value){ ?>
                        <option <?php echo ($sale['slType'].''.$sale['sLegder'] == 'L'.$value->caid)?'selected':''?> value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                        <?php } ?>
                      </select>
                      <p style="font-style: italic; margin-left: 20px;" id="acBalance_2" ></p>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sales Type *</label>
                      <select class="form-control select2" name="sType" id="caType_3" onchange='totalcurrentbalance(3)'  required >
                        <option value="">Select One</option>
                        <?php foreach($ptypeaccount as $value){ ?>
                        <option <?php echo ('L'.$sale['sType'] == 'L'.$value->caid)?'selected':''?> value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                        <?php } ?>
                      </select>
                      <p style="font-style: italic; margin-left: 20px;" id="acBalance_3" ></p>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sales Customer Type *</label>
                      <select class="form-control" name="scType" id="scType" required >
                        <option <?php echo ($sale['scType'] == 2)?'selected':''?> value="2">Whole Sale</option>
                        <option <?php echo ($sale['scType'] == 1)?'selected':''?> value="1">Retail Sale</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Select Category *</label>
                        <div class="input-group input-group-sm">
                          <select class="form-control select2" name="categories" id="categories" >
                            <option value="">Select One</option>
                            <?php foreach($categories as $value){ ?>
                            <option <?php echo ($sp['catid'] == $value['catid'])?'selected':''?> value="<?php echo $value['catid']; ?>"><?php echo $value['catName']; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sub Category</label>
                      <select class="form-control select2" name="scategory" id="scategory" >
                        <option value="">Select One</option>
                        <?php foreach($scategory as $value) { ?>
                        <option <?php echo ($sp['scatid'] == $value['scatid'])?'selected':''?> value="<?php echo $value['scatid']; ?>"><?php echo $value['scatName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Select Product *</label>
                        <select name="product" id="products" class="form-control select2">
                          <option value="">Select Sub-Category Frist</option>
                        </select>
                    </div>
                    <!--<div class="form-group col-md-4 col-sm-4 col-xs-12">-->
                    <!--  <label>Select Product</label>-->
                    <!--  <select id="productID" class="form-control select2">-->
                    <!--    <option value="">Select One</option>-->
                    <!--    <?php foreach($product as $value){ ?>-->
                    <!--    <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>-->
                    <!--    <?php } ?>-->
                    <!--  </select>-->
                    <!--</div>-->
                  </div>

                    <div class="col-sm-12 col-md-12 col-12"  >
                      <table id="mtable" class="table table-bordered table-striped">
                        <thead class="btn-default">
                          <tr>
                            <th>Item Name</th>
                            <th>Discount (%)</th>
                            <th>Unit</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Price</th> 
                            <th>Action</th> 
                          </tr>
                        </thead>
                        <tbody id="tbody">
                          <?php
                          $sl = 0;
                          foreach($salesp as $value){
                          $id = $value['pid'];
                          $sqt = $this->db->select('tquantity')
                                      ->from('stock')
                                      ->where('pid',$id)
                                      ->get()
                                      ->row();
                          if($sqt)
                            {
                            $tpq = $sqt->tquantity;
                            }
                          else
                            {
                            $tpq = 0;
                            }
                          ?>
                          <tr>
                            <td>
                              <?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?>
                              <input type='hidden' name='product[]' value="<?php echo $value['pid']; ?>" required >
                            </td>
                            <!--<td><?php echo $tpq; ?></td>-->
                             <td><input type='text' class='form-control' name='pdiscount[]' id='pdiscount_<?php echo $id ?>' onkeyup='totalPrice(<?php echo $id ?>)' value='<?php echo $value['pdiscount']; ?>' required ></td>
                            <td>
                              <input type='text' class='form-control' name='sUnit[]' value="<?php echo $value['sUnit']; ?>" >
                            </td>
                            <td>
                              <input type='text' class='form-control' name='quantity[]' id='quantity_<?php echo $id ?>' onkeyup='totalPrice(<?php echo $id ?>)' value="<?php echo $value['quantity']; ?>" required >
                            </td>
                            <td>
                              <input type='text' class='form-control' name='sprice[]' id='sprice_<?php echo $id ?>' onkeyup='totalPrice(<?php echo $id ?>)' value="<?php echo $value['sprice']; ?>" required >
                            </td>
                            <td>
                              <input type='text' class='tPrice form-control' name='tprice[]' id='tprice_<?php echo $id ?>' value="<?php echo $value['tprice']; $sl += $value['tprice']; ?>" required readonly >
                            </td>
                            <td>
                              <span class='btn btn-danger item_remove' onclick='deleteProduct(this)' >x</span>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                        <tbody>
                          <tr>
                            <td colspan="5" align="right">Sub Total Amount</td>
                            <td>
                              <input type="text" class="form-control" id="stAmount" name="stAmount" placeholder="Amount" value="<?php echo $sl; ?>" required readonly >
                            </td>
                            <td></td>
                          </tr>
                          <!--<tr>-->
                          <!--  <td colspan="4" align="right">Regular Discount</td>-->
                          <!--  <td>-->
                          <!--    <input type="text" class="form-control" name="discount" id="discount" value="<?php echo $sale['discount']; ?>" onkeyup="discountType()" >-->
                          <!--    <input type="hidden" class="form-control"  name="disAmount" id="disAmount" value="<?php echo $sale['disAmount']; ?>" >-->
                          <!--  </td>-->
                          <!--  <td></td>-->
                          <!--</tr>-->
                          <tr>
                          <td colspan="5" align="right">Special Discount</td>
                          <td>
                            <input type="text" class="form-control" name="sdiscount" id="sdiscount" value="<?php echo $sale['sdiscount']; ?>" onkeyup="sdiscountType()" >
                            <input type="hidden" class="form-control" name="sdisAmount" id="sdisAmount" value="0" >
                            <input type="hidden" class="form-control" name="scounter" id="scounter" value="<?php echo $sale['sdisAmount']; ?>" >
                          </td>
                          <td></td>
                        </tr>
                        <tr>
                          <td colspan="5" align="right">Delivery Charge</td>
                          <td>
                            <input type="text" class="form-control" name="delivery" id="delivery" value="<?php echo $sale['delivery']; ?>" onkeyup="calculate_remain()" >
                          </td>
                          <td></td>
                        </tr>
                        <tr>
                          <td colspan="5" align="right">VAT</td>
                           <td>
                            <input type="text" class="form-control" name="vat" id='vat' onkeyup="calculate_vat()" value="<?php echo $sale['vat']; ?>" >
                            <input type="hidden" class="form-control" name="vAmount" id="vAmount" value="<?php echo $sale['vAmount']; ?>" >
                          </td>
                          <td><input type="hidden" class="form-control" name="ait" id="ait" onkeyup="calculate_remain()" value="<?php echo $sale['aAmount']; ?>" ></td>
                        </tr>
                          <tr>
                            <td colspan="5" align="right">Net Amount *</td>
                            <td><input type="text" class="form-control" name="tAmount" id="tAmount" required value="<?php echo $sale['tAmount']; ?>" required readonly ></td>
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
                        <option <?php echo ($sale['eid'] == $value['empid'])?'selected':''?> value="<?php echo $value['empid']; ?>"><?php echo $value['empName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sales Method *</label>
                      <select class="form-control" name="sMethod" id="sMethod" required >
                        <option value="">Select One</option>
                        <!--<option <?php echo ($sale['sMethod'] == 1)?'selected':''?> value="1">Online / Website Sale</option>-->
                        <!--<option <?php echo ($sale['sMethod'] == 2)?'selected':''?> value="2">Call Sale</option>-->
                        <option <?php echo ($sale['sMethod'] == 3)?'selected':''?> value="3">Direct Sale</option>
                        <option <?php echo ($sale['sMethod'] == 4)?'selected':''?> value="4">Vpp Challan</option>
                        <option <?php echo ($sale['sMethod'] == 5)?'selected':''?> value="5">Condition Challan</option>
                        <option <?php echo ($sale['sMethod'] == 6)?'selected':''?> value="6">Credit/Due Challan</option>
                      </select>
                    </div>
                    <div class="<?php if($sale['sMethod'] != 3 || $sale['sMethod'] != 4 || $sale['sMethod'] != 6) { ?>d-none<?php } ?> col-md-4 col-sm-4 col-12" id="postCode" style="width: 30%;">
                      <div class="form-group col-md-12 col-sm-12 col-12" style="width: 100%;">
                        <label>Post Code</label>
                        <div style="width: 100%;">
                        <input type="text" class="form-control" name="postCode" value="<?php echo $sale['postCode']; ?>" placeholder="Challan Post Code" >
                        </div>
                      </div>
                    </div>

                    <div class="<?php if($sale['sMethod'] != 5) { ?>d-none<?php } ?> col-md-4 col-sm-4 col-12" id="courier" style="width: 30%;" >
                      <div class="form-group col-md-12 col-sm-12 col-12" style="width: 100%;">
                        <label>Courier</label>
                        <div style="width: 100%;">
                        <input type="text" class="form-control" name="courier" value="<?php echo $sale['courier']; ?>" placeholder="Challan Courier" >
                        </div>
                      </div>
                    </div>
                    <div class="form-group col-md-12 col-sm-12 col-12">
                      <label>Note</label>
                      <textarea type="text" class="form-control" name="note" id="editor" placeholder="If have any note" rows="4" ><?php echo $sale['note']; ?></textarea>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-xs-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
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
        var sid = $('#scategory option:selected').val() ;
        var id = $('#products option:selected').val();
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
            $('#mtable').append(data);
            
            calculateTotalPrice();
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
            //alert(pices); alert(salePrice);
        // var tPrice = price*qnt;
        
        var pdis = $('#pdiscount_'+id).val();
        
        var tPrice = price * qnt;
        
        var final = (tPrice*pdis)/100;
        
        var totalPrice = tPrice - final;
        
        $('#tprice_'+id).val(parseFloat(totalPrice).toFixed(2));
        
        calculateTotalPrice();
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
        calculate_remain();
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
        //alert(total); alert(tsa);
        
        if(discc == '%')
          {
          var dis = ((total*disca)/100);
          }
        else
          {
          var dis = disc;
          }
          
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
        var dis = 0;
        var sdis = $('#sdisAmount').val();
        var vat = $('#vAmount').val();
        var delivery = $('#delivery').val();
        
        var ta = +total + +vat + +delivery;
        var tpa = +dis + +sdis;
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
      $(document).ready(function(){
        $('#sMethod').on('change',function(){
          var sMethod = $("#sMethod").val();
          //alert(sMethod);
          if(sMethod == 4)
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
    