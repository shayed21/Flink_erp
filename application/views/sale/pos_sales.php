<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar22'); ?>
  <style>
    .text {
      display: block;
      /* or inline-block */
      text-overflow: ellipsis;
      word-wrap: break-word;
      overflow: hidden;
      max-height: 1.6em;
      max-width: 7.8em;
      line-height: 1.8em;
      }
  </style>
  <style>
    input {
      font-size: 18px;
      padding: 5px;
      height: 35px;
      width: 350px;
      border: 1px solid #000;
      outline: none;
      border-radius: 5px;
      color: #000;
      /*   border-bottom: none; */
      }

    datalist {
      position: absolute;
      background-color: white;
      border: 1px solid #000;
      border-radius: 0 0 5px 5px;
      border-top: none;
      width: 350px;
      padding: 5px;
      }

    option {
      background-color: white;
      padding: 4px;
      color: #000;
      margin-bottom: 1px;
      font-size: 18px;
      cursor: pointer;
      background: #eeeeee
      }

    option:hover,
    .active {
      background-color: red;
      }
  </style>
  <!--<link rel="stylesheet" href="<?=base_url()?>/assets/plugins/jquery-flexdatalist-2.3.0/jquery.flexdatalist.min.css">-->
  <div class="basic-form-area mg-b-15" style="min-height: 550px;">
    <div class="container-fluid">
      <div class="row" style="margin: 15px 15px 0px 15px;">
        <?php
        $exception=$this->session->userdata('exception');
        if(isset($exception))
        {
        echo $exception;
        $this->session->unset_userdata('exception');
        } ?>

        <div style="background: #F5F5F5;" class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
          <div class="sparkline8-list basic-res-b-30 shadow-reset">
            <div class="sparkline8-hd">
            </div>
            <div class="sparkline8-graph">
              <div class="basic-login-form-ad">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="basic-login-inner">
                      <form method="POST" action="<?= site_url('Sale/save_pos_sale') ?>" enctype="multipart/form-data">
                        <div class="row">
                          <div class="form-group col-md-4 col-sm-4 col-xs-10">
                            <label>Select Party Name *</label>
                            <select class="form-control select2" name="customer" id="caType_1" onchange='totalcurrentbalance(1)' required >
                              <option value="">Select One</option>
                              <!--<?php foreach($subaccount as $value){ ?>-->
                              <!--<option value="<?= 'G'.$value->satid; ?>"><?= $value->caType; ?></option>-->
                              <!--<?php } ?>-->
                              <?php foreach($subcaccount as $value){ ?>
                              <option value="<?= 'L'.$value->caid; ?>"><?= $value->cadetails;echo ($value->chCompany)? ' ('.$value->chCompany.')':''; ?></option>
                              <?php } ?>
                            </select>
                            <p style="font-style: italic; margin-left: 20px;" id="acBalance_1" ></p>
                          </div>
                          <div class="form-group col-md-2 col-sm-2 col-2">
                            <button type="button" class="btn btn-danger btn-sm newLedger" data-toggle="modal" data-target=".bs-example-modal-newLedger" style="margin-top: 35px;"><i class="fa fa-plus"></i></button>
                          </div>
                          <div class="form-group col-md-6 col-sm-6 col-12">
                            <label>Select Sales Ledger *</label>
                            <select class="form-control select2" name="sledger" id="caType_2" onchange='totalcurrentbalance(2)'  required >
                              <!--<option value="">Select One</option>-->
                              <?php foreach($mainaccount as $value){ ?>
                              <option value="<?= 'M'.$value->matid; ?>"><?= $value->scaType; ?></option>
                              <?php } ?>
                              <?php foreach($mainsaccount as $value){ ?>
                              <option value="<?= 'G'.$value->satid; ?>"><?= $value->caType; ?></option>
                              <?php } ?>
                              <?php foreach($maincaccount as $value){ ?>
                              <option value="<?= 'L'.$value->caid; ?>"><?= $value->cadetails; ?></option>
                              <?php } ?>
                            </select>
                            <p style="font-style: italic; margin-left: 20px;" id="acBalance_2" ></p>
                          </div>
                          <div class="form-group col-md-6 col-sm-6 col-12">
                            <label>Select Sales Type *</label>
                            <select class="form-control select2" name="sType" id="caType_3" onchange='totalcurrentbalance(3)'  required >
                              <!--<option value="">Select One</option>-->
                              <?php foreach($ptypeaccount as $value){ ?>
                              <option value="<?= 'L'.$value->caid; ?>"><?= $value->cadetails; ?></option>
                              <?php } ?>
                            </select>
                            <p style="font-style: italic; margin-left: 20px;" id="acBalance_3" ></p>
                          </div>
                          <div class="form-group col-md-6 col-sm-6 col-xs-12">
                            <label>SELECT PRODUCT *</label>
                            <input list="pdlist" name="productID" id="productID" class="form-control" placeholder="Search Product Name / Code" autofocus />
                            <datalist id="pdlist">
                              <?php foreach($products as $value){ ?>
                              <option value="<?= $value['pCode']; ?>">(<?= $value['pName']; ?>)</option>
                              <?php } ?>
                            </datalist>
                          </div>
                        </div>

                        <div class="col-md-12 col-sm-12 col-xs-12">
                          <table id="mtable" style="margin-top:20px; margin-bottom: 20px" class="table">
                            <thead>
                              <tr style="background: #000; color: #fff;">
                                <th style="width: 50%;">ITEM</th>
                                <th style="width: 15%;">QTY</th>
                                <th style="width: 15%;">RATE</th>
                                <th style="width: 15%;">AMOUNT</th>
                                <th style="width: 10%;">#</th>
                              </tr>
                            </thead>
                            <tbody id="tbody">

                            </tbody>
                          </table>
                        </div>

                        <div class="row">
                          <div class="form-group col-md-6 col-sm-6 col-xs-12">
                            <label>VAT Amount</label>
                            <input type="hidden" class="form-control" name="tsAmount" id="tsAmount" value="0" required >
                            <input type="text" class="form-control" name="vAmount" id="vAmount" onkeyup="shippingCost()" value="0" >
                          </div>
                          <div class="form-group col-md-6 col-sm-6 col-xs-12">
                            <label>AIT Amount</label>
                            <input type="text" class="form-control" name="aAmount" id="aAmount" onkeyup="shippingCost()" value="0">
                          </div>
                          <div class="form-group col-md-6 col-sm-6 col-xs-12">
                            <label>Discount Amount</label>
                            <input type="text" class="form-control" name="discount" id="discount" onkeyup="discountType()" value="0" >
                            <input type="hidden" class="form-control" id="disAmount" name="disAmount" value="0">
                          </div>
                          <div class="form-group col-md-6 col-sm-6 col-xs-12">
                            <label>New Amount *</label>
                            <input type="text" class="form-control" name="nAmount" id="nAmount" placeholder="Total Amount" required readonly >
                          </div>
                          <!--<div class="form-group col-md-4 col-sm-4 col-xs-12">-->
                          <!--  <label style="color: green;">PAID Amount *</label>-->
                          <!--  <input type="text" class="form-control" name="pAmount" id="pAmount" onkeyup="duecalculator()" placeholder="Paid Amount" required >-->
                          <!--</div>-->
                          <!--<div class="form-group col-md-4 col-sm-4 col-xs-12">-->
                          <!--  <label style="color: red;">DUE Amount </label>-->
                          <!--  <input type="text" class="form-control" name="dAmount" id="dAmount" placeholder="Due Amount" value="0" required readonly >-->
                          <!--</div>-->
                          <div class="form-group col-md-12 col-sm-12 col-12">
                            <label>Sales Representative Name</label>
                            <select class="form-control select2" name="empid" id="empid" >
                              <option value="">Select One</option>
                              <?php foreach($employee as $value){ ?>
                              <option <?= ($_SESSION['empid'] == $value['empid'])?'selected':''?> value="<?= $value['empid']; ?>"><?= $value['empName']; ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="form-group col-md-12 col-sm-12 col-xs-12">
                            <label>Notes</label>
                            <input type="text" class="form-control" name="note" placeholder="If have any notes">
                          </div>
                        </div>
                        <div class="form-group col-md-12 col-sm-12 col-xs-12" style="text-align: center; margin-top: 20px;">
                          <button type="submit" class="btn btn-success form-control" ><i class="fa fa-floppy-o"></i> PAY NOW</button>
                          <a class="btn btn-danger form-control mt-2" href="<?= site_url(); ?>posSales"><i class="fa fa-trash"></i> CANCEL</a>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
          <div class="sparkline8-list basic-res-b-30 shadow-reset">
            <div class="sparkline8-graph" style="margin-left: 10px;">
              <div class="basic-login-form-ad" style="background: #f5f5f5;min-height: 636px;">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="margin:0 auto;">
                    <input class="form-control" type="text" id="search-box" placeholder="Search..." title="Search your product here" style="margin:10px;">
                     <!--<button id="sort-button">Sort A-Z</button> -->
                </div>
                <div class="row" style="padding: 10px 5px 5px 5px;margin-left: 20px;overflow:scroll;height:100vh;" id="button-container">
                  <?php $i = 0; foreach($sproduct as $value){ $i++; ?>
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="background: white; text-align: center; margin-bottom:10px; margin-right:5px; width: 100px; height: 100px;border: 1px solid #eee; overflow: hidden;">
                    <button class="btn btn-link" value="<?= $value['pCode']; ?>" id="productcode_<?= $value['pid']; ?>" onclick="pos_product_add(<?= $value['pid']; ?>)" title="<?= $value['pName']; ?>">
                      <?php if($value['image'] == null){ ?>
                      <i class="fa fa-shopping-cart" style="max-height: 60px;font-size:60px;"></i>
                      <?php } else{ ?>
                      <img src="<?= base_url().'upload/product/'.$value['image']; ?>" style="max-height: 60px;">
                      <?php } ?>
                      <p class="text" align="" style="color: black; font-size: 13px; font-weight: bold;text-align:center;"><?= $value['pName']; ?></p>
                    </button>
                  </div>
                  <?php if($i%6 == 0) { ?>
                    <!--<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></div>-->
                  <?php } ?>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
    
    
    <div id="newLedger" class="modal fade bs-example-modal-newLedger" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-md">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Party Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?= base_url('Sale/save_child_account'); ?>" method="post">
            <div class="col-md-12 col-sm-12 col-12">
              <div class="row">
                <div class="col-md-6 col-sm-6 col-12">
                  <div class="form-group">
                    <label>Select Account First *</label>
                    <select type="text" class="form-control" name="ltype" required >
                        <option value="">Select One</option>
                        <?php foreach($subaccount as $value){ ?>
                        <option value="<?= $value['satid']; ?>"><?= $value['caType']; ?></option>
                        <?php } ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Party Name *</label>
                    <input type="text" class="form-control" name="cadetails" placeholder="Party Name" required >
                  </div>
                  <div class="form-group">
                    <label>Party Company</label>
                    <input type="text" class="form-control" name="chCompany" placeholder="Party Company" >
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
    
    
  <!--<script src="<?=base_url()?>/assets/plugins/jquery-flexdatalist-2.3.0/jquery.flexdatalist.min.js"></script>-->
  
<?php $this->load->view('footer/pos_footer'); ?>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

<script>
    $(document).ready(function() {
        $('#search-box').on('input', function() {
            var searchTerm = $(this).val().toLowerCase();
            $('#button-container div').each(function() {
                var buttonText = $(this).text().toLowerCase();
                if (buttonText.indexOf(searchTerm) === -1) {
                    $(this).hide();
                } else {
                    $(this).show();
                }
            });
        });
    });
    $(document).ready(function() {
        // Filter buttons based on search term
        $('#search-box').on('input', function() {
            // Same as above
        });
        // Sort buttons based on text
        $('#sort-button').on('click', function() {
            var buttons = $('#button-container button').get();
            buttons.sort(function(a, b) {
                var aText = $(a).text().toLowerCase();
                var bText = $(b).text().toLowerCase();
                return aText.localeCompare(bText);
            });
            $('#button-container').empty().append(buttons);
        });
    });
</script>

    <script type="text/javascript">
      var browsers = document.getElementById('productID');
        // On Select Event Listener
      browsers.addEventListener('change', function(e){
        var val = this.value;
        if($('#pdlist option').filter(function(){
          return this.value.toUpperCase() === val.toUpperCase();
          }).length) {
          var productCode = val
          var url = '<?= base_url() ?>' + 'Sale/get_pos_sale_details/' + productCode;
          $('#productID').val('');
              //alert(productCode); alert(url); //exit();
          $.ajax({
            type: 'GET',
            url: url,
            dataType: 'text',
            success: function(data){
                //alert(data);
              if(data == 1)
                {
                alert('You have already added this item');
                }
              else if(data == 2)
                {
                alert('This item Stock not available!');
                }
              else
                {
                var jsondata = JSON.parse(data);
                          //alert(jsondata); exit();
                $('#mtable').append(jsondata);
                          //$('#parcelID').val('');
                          //return false;
                calculatePrice(); 
                }
              }
            });
          }
        });


      jQuery(document).ready(function($){
        function delay(callback, ms){
          var timer = 0;
          return function(){
            var context = this,args = arguments;
            clearTimeout(timer);
            timer = setTimeout(function(){
              callback.apply(context, args);
              }, ms || 0);
            };
          }
    
        // Enter event Listene
        $('#productID').on('keyup', delay(function(e){
          //if(e.keyCode == 13){
          var productCode = $('#productID').val();
          console.log(productCode);
          var url = '<?= base_url() ?>' + 'Sale/get_pos_sale_details/' + productCode;
          $('#productID').val('');
              //alert(id); alert(url); //exit();
          $.ajax({
            type: 'GET',
            url: url,
            dataType: 'text',
            success: function(data){
                console.log(data);
              if(data == 1)
                {
                alert('You have already added this item');
                }
              else if(data == 2)
                {
                alert('This item Stock not available!');
                }
              else
                {
                var jsondata = JSON.parse(data);
                          //alert(jsondata); exit();
                $('#mtable').append(jsondata);
                          //$('#parcelID').val('');
                          //return false;
                calculatePrice(); 
                }
              }
            });
          //}
        }, 200));
      });

    //   $('.flexdatalist').flexdatalist({
    //     minLength: 1
    //     });
    </script>

    <script type="text/javascript">
      function pos_product_add(id){
        var id = $('#productcode_' + id).val();
        var info = {'id': id};
        var url = '<?= base_url() ?>' + 'Sale/get_pos_sale_details/' + id;
        //   console.log(url);
          // $('#productID').val('');
          //alert(id); alert(url);
        $.ajax({
          type: 'POST',
          async: false,
          url: url,
          data: info,
          dataType: 'json',
          success: function(data){
            //alert(data);
            if(data == 1)
              {
              alert('You have already added this item');
              }
            else if(data == 2)
              {
              alert('This item Stock not available!');
              }
            else
              {
                // alert(data); 
                // var jsondata = JSON.parse(data);
              $('#mtable tbody').append(data);
                //   $('#productID').val('');
              }

            // $('#mtable tbody').append(jsondata);
            // //$('#productID').val('');
            calculatePrice();
            }
          });
        }
    </script>

    <script type="text/javascript">
      function deleteProduct(o) {
        var p = o.parentNode.parentNode;
        p.parentNode.removeChild(p);
        
        calculatePrice();
        }
    </script>

    <script type="text/javascript">
      function totalPrice(id)
        {
        var qnt = $('#quantity_'+id).val();
        var price = $('#sprice_'+id).val();
            //alert(pices); alert(salePrice);
        var tPrice = price*qnt;
        
        $('#tprice_'+id).val(parseFloat(tPrice).toFixed(2));
        
        calculatePrice();
        }

      function calculatePrice()
        {
        var sum=0;
        $(".tPrice").each(function(){
            sum += parseFloat($(this).val());
            });
            //alert(sum);
        $('#tsAmount').val(parseFloat(sum).toFixed(2));
        $('#nAmount').val(parseFloat(sum).toFixed(2));
        $('#pAmount').val(parseFloat(sum).toFixed(2));
        }
    </script>
    
    <script type="text/javascript">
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
    </script>

    <script type="text/javascript">
      function shippingCost(){
        var vat = $('#vAmount').val();
        var total = $('#tsAmount').val();
        var tdis = $('#disAmount').val();
        var ait = $('#aAmount').val();
        
        var da = +vat + +total + +ait;
          //alert(da);alert(dat);
        var tsa = da - tdis;
          //alert(remaining);
        $('#nAmount').val(parseFloat(tsa).toFixed(2));
        $('#pAmount').val(parseFloat(tsa).toFixed(2));
        //$('#total_paid').val(parseFloat(total).toFixed(2));
        }
    </script>

    <script type="text/javascript">
      function duecalculator(){
        var disc = $('#pAmount').val();
        var total = $('#nAmount').val();
        var remaining = total-disc;
        $('#dAmount').val(parseFloat(remaining).toFixed(2));
        }
    </script>

    <script type="text/javascript">
      (function()
        {
        var textField = document.getElementById('productID');
        if(textField)
          {
          textField.addEventListener('keydown', function(mozEvent){
            var event = window.event || mozEvent;
            if(event.keyCode === 13){
              event.preventDefault();
              }
            });
          }
        })();
    </script>

    <script type="text/javascript">
  
      input.onfocus = function(){
        browsers.style.display = 'block';
        input.style.borderRadius = "5px 5px 0 0";
        };

      for(let option of browsers.options){
        option.onclick = function(){
          input.value = option.value;
          browsers.style.display = 'none';
          input.style.borderRadius = "5px";
          }
        };

      input.oninput = function(){
        currentFocus = -1;
        var text = input.value.toUpperCase();
        for(let option of browsers.options)
          {
          if(option.value.toUpperCase().indexOf(text) > -1)
            {
            option.style.display = "block";
            }
          else
            {
            option.style.display = "none";
            }
          };
        }

      var currentFocus = -1;
      input.onkeydown = function(e)
        {
        if(e.keyCode == 40)
          {
          currentFocus++
          addActive(browsers.options);
          }
        else if(e.keyCode == 38)
          {
          currentFocus--
          addActive(browsers.options);
          }
        else if(e.keyCode == 13)
          {
          e.preventDefault();
          if(currentFocus > -1)
            {
              /*and simulate a click on the "active" item:*/
            if(browsers.options) browsers.options[currentFocus].click();
            }
          }
        }

      function addActive(x)
        {
        if(!x) return false;
        removeActive(x);
        if (currentFocus >= x.length) currentFocus = 0;
        if (currentFocus < 0) currentFocus = (x.length - 1);
        x[currentFocus].classList.add("active");
        }

      function removeActive(x)
        {
        for(var i = 0; i < x.length; i++)
          {
          x[i].classList.remove("active");
          }
        }
    </script>
    
    <script type="text/javascript">
      function totalcurrentbalance(id){
        var atid = $('#caType_'+id).val();
        var url = '<?= base_url() ?>' + 'Voucher/get_account_current_balance_data';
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