<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <!--<section class="content-header">-->
    <!--  <div class="container-fluid">-->
    <!--    <div class="row mb-2">-->
    <!--      <div class="col-sm-6">-->
    <!--        <h1>Sales</h1>-->
    <!--      </div>-->
    <!--      <div class="col-sm-6">-->
    <!--        <ol class="breadcrumb float-sm-right">-->
    <!--          <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>-->
    <!--          <li class="breadcrumb-item active">Sales</li>-->
    <!--        </ol>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</section>-->

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Quotation Sale Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo base_url() ?>Sale/save_sale_quotation" >
                  <input type="hidden" name="qutid" value="<?php echo $sale['qutid']; ?>" required >
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Sale Date *</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y', strtotime($sale['qutDate'])) ?>" required >
                    </div> 
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Customer *</label>
                      <select class="form-control select2" name="customer" required >
                        <option value="">Select One</option>
                        <?php foreach($customer as $value){ ?>
                        <option <?php echo ($sale['custid'] == $value['custid'])?'selected':''?> value="<?php echo $value['custid']; ?>"><?php echo $value['custName'].' ( '.$value['custCode'].' )'; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-xs-12">
                      <label>Select Product</label>
                      <select id="productID" class="form-control select2">
                        <option value="">Select One</option>
                        <?php foreach($product as $value){ ?>
                        <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>
                        <?php } ?>
                      </select>
                    </div>

                    <div class="col-sm-12 col-md-12 col-12"  >
                      <table id="mtable" class="table table-bordered table-striped">
                        <thead class="btn-default">
                          <tr>
                            <th>Products</th>
                            <th>Stock</th>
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
                            <td><?php echo $tpq; ?></td>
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
                            <td colspan="4" align="right">Sub Total Amount</td>
                            <td>
                              <input type="text" class="form-control" id="stAmount" placeholder="Amount" value="<?php echo $sl; ?>" required readonly >
                            </td>
                            <td></td>
                          </tr>
                          <tr>
                            <td colspan="4" align="right">Discount</td>
                            <td>
                              <input type="text" class="form-control" name="discount" id="discount" value="0" onkeyup="discountType()" >
                              <input type="hidden" class="form-control"  name="disAmount" id="disAmount" value="0" >
                            </td>
                            <td></td>
                          </tr>
                          <tr>
                            <td colspan="4" align="right">Net Amount *</td>
                            <td><input type="text" class="form-control" name="tAmount" id="tAmount" required value="<?php echo $sale['tAmount']; ?>" required readonly ></td>
                            <td></td>
                          </tr>
                          <tr>
                            <td colspan="4" align="right">Paid Amount *</td>
                            <td><input type="text" class="form-control" name="pAmount" id="pAmount" onkeyup="calculate_remain()" value="0" onkeypress="return isNumberKey(event)" required ></td>
                            <td></td>
                          </tr>
                          <tr>
                            <td colspan="4" align="right">Due Amount</td>
                            <td><input type="text" class="form-control" name="dAmount" id="dAmount" value="<?php echo $sale['tAmount']; ?>" readonly ></td>
                            <td></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Account Type *</label>
                      <select class="form-control" name="accountType" id="accountType" required >
                        <option value="">Select One</option>
                        <option value="Cash">Cash</option>
                        <option value="Bank">Bank</option>
                        <option value="Mobile">Mobile</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Account No *</label>
                      <select class="form-control" name="accountNo" id="accountNo" required >
                        <option value="">Select Account Type First</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Note</label>
                      <textarea type="text" class="form-control" name="note" placeholder="If have any note" rows="4" ><?php echo $sale['note']; ?></textarea>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-xs-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
                    <a href="<?php echo site_url('Quotation') ?>" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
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
      $('#productID').change(function(){
        var id = $('#productID').val();
        var url = '<?php echo base_url() ?>' + 'Sale/get_product_details/'+id;
          //alert(id); exit();
        $.ajax({
          type: 'GET',
          url: url,
          dataType: 'text',
          success: function(data){
              //alert(data); exit();
            var jsondata = JSON.parse(data);
            $('#mtable').append(jsondata);
            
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
            //alert(pices); alert(salePrice);
        var tPrice = price*qnt;
        
        $('#tprice_'+id).val(parseFloat(tPrice).toFixed(2));
        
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

      function calculate_remain()
        {
        var total = $('#stAmount').val();
        var paid = $('#pAmount').val();
        var dis = $('#disAmount').val();
        
        var tpa = +paid + +dis;
        var tna = total - dis;
        var tda = total - tpa;
        
        $('#tAmount').val(parseFloat(tna).toFixed(2));
        $('#dAmount').val(parseFloat(tda).toFixed(2));
        }
    </script>
    
    <script type="text/javascript">
      $(document).ready(function(){
        var value = $("#accountType").val();
        $('#accountNo').empty();
        getAccountNo(value, '#accountNo');
        $('#accountNo').val("1");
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
    