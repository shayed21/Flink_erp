<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Costing</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Costing</li>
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
                <h3 class="card-title">Costing Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Quotation/update_Quotation ") ?>">
                  <input type="hidden" name="qutid" value="<?php echo $quotation['qutid']?>" required >
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Costing Date *</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y',strtotime($quotation['qutDate'])) ?>" required >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Party Name *</label>
                      <select class="form-control select2" name="customer" id="caType_1" onchange='totalcurrentbalance(1)' required >
                        <option value="">Select One</option>
                        <?php foreach($subcaccount as $value){ ?>
                        <option <?php echo ($quotation['custType'].''.$quotation['custid'] == 'L'.$value->caid)?'selected':''?> value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                        <?php } ?>
                      </select>
                      <p style="font-style: italic; margin-left: 20px;" id="acBalance_1" ></p>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Product *</label>
                      <select class="form-control select2" name="product" required >
                        <option value="">Select One</option>
                        <?php foreach($product as $value){ ?>
                        <option <?php echo ($quotation['pid'] == $value['pid'])?'selected':''?> value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Book Size *</label>
                      <!--<input type="text" class="form-control" name="bSize" value="<?php echo $quotation['bSize']; ?>" required >-->
                      <select class="form-control select2" name="bSize" required >
                        <option value="">Select One</option>
                        <?php foreach($bsize as $value){ ?>
                        <option <?php echo ($quotation['bSize'] == $value['bsid'])?'selected':''?> value="<?php echo $value['bsid']; ?>"><?php echo $value['bsName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Forma Quantity *</label>
                      <input type="text" class="form-control" name="fSize" id="fSize" onkeyup="calculateTotalPrice()" value="<?php echo $quotation['fSize']; ?>" required >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Book Quantity *</label>
                      <input type="text" class="form-control" name="bQuantity" id="bQuantity" onkeyup="calculateTotalPrice()" value="<?php echo $quotation['bQuantity']; ?>" required >
                    </div>
                  </div>
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Service *</label>
                      <select class="form-control select2" id="service" >
                        <option value="">Select One</option>
                        <?php foreach($service as $value){ ?>
                        <option value="<?php echo $value['sid']; ?>"><?php echo $value['sName'].' ( '.$value['sCode'].' )'; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-12 col-sm-12 col-12" >
                    <table class="table table-bordered table-striped">
                      <thead class="btn-default">
                        <tr>
                          <th>Service</th>
                          <th>Materials</th>
                          <th>Unit</th>
                          <th>Quantity</th>
                          <th>Price</th>
                          <th>Total</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody id="t2body">
                        <?php 
                        foreach($squotation as $value){
                        $pid = $value['sid'];
                        ?>
                        <tr>
                          <td>
                            <?php echo $value['sName'].' ( '.$value['sCode'].' )'; ?>
                            <input type="hidden" name='service[]' value="<?php echo $pid; ?>" required >
                          </td> 
                          <td>
                            <select class='form-control select2' name='rproduct[]' >
                              <?php foreach($rproduct as $cvalue){ ?> 
                              <option value="">Select One</option>
                              <option <?php echo ($value['pid'] == $cvalue['pid'])?'selected':''?> value="<?php echo $cvalue['pid']; ?>"><?php echo $cvalue['pName']; ?></option>
                              <?php } ?>
                            </select>
                          </td>
                          <td>
                            <input type='text' class='form-control' name='pUnit[]' value="<?php echo $value['pUnit']; ?>" >
                          </td>
                          <td>
                            <input type='text' class='form-control' name='squantity[]' id="quantity_<?php echo $pid; ?>" onkeyup="getTotal('<?php echo $pid; ?>')" value="<?php echo $value['quantity']; ?>" required >
                          </td>
                          <td>
                            <input type='text' class='form-control' name='ssprice[]' id='sprice_<?php echo $pid; ?>' onkeyup='getTotal(<?php echo $pid; ?>)' value='<?php echo $value['sprice']; ?>' required >
                          </td>
                          <td>
                            <input type='text' class='tsPrice form-control' name='stprice[]' id='tprice_<?php echo $pid; ?>' value='<?php echo $value['tprice']; ?>' required readonly >
                          </td>
                          <td>
                            <span class='item_remove btn btn-danger' onclick='deleteProduct(this)' ><i class="fa fa-trash"></i></span>
                          </td>
                        </tr>
                        <?php } ?>
                      </tbody>
                      <tbody>
                        <tr>
                          <td colspan="4" align="right" ><b>Total Amount *</b></td>
                          <td colspan="3" ><input type="text" class="form-control" name="tAmount" id="tAmount" value="<?php echo $quotation['tAmount']; ?>" placeholder="Amount" required readonly ></td>
                        </tr>
                        <tr>
                          <td colspan="4" align="right" ><b>Invest Money ( % )</b></td>
                          <td><input type="text" class="form-control" name="invest" id="invest" onkeyup="investType()" value="<?php echo $quotation['invest']; ?>" placeholder="%" ></td>
                          <td><input type="text" class="form-control" name="iMonth" id="iMonth" onkeyup="investType()" value="<?php echo $quotation['iMonth']; ?>" placeholder="Month" ></td>
                          <td><input type="text" class="form-control" name="iAmount" id="iAmount" value="<?php echo $quotation['iAmount']; ?>" readonly ></td>
                        </tr>
                        <tr>
                          <td colspan="4" align="right" ><b>Over Head & Others Cost ( % )</b></td>
                          <td><input type="text" class="form-control" name="overhCost" id="overhCost" onkeyup="costType()" value="<?php echo $quotation['overhCost']; ?>" placeholder="%" ></td>
                          <td><input type="text" class="form-control" name="oMonth" id="oMonth" onkeyup="costType()" value="<?php echo $quotation['oMonth']; ?>" placeholder="Month" ></td>
                          <td><input type="text" class="form-control" name="ocAmount" id="ocAmount" value="<?php echo $quotation['ocAmount']; ?>" readonly ></td>
                        </tr>
                        <tr>
                          <td colspan="4" align="right" ><b>Office Rent ( % )</b></td>
                          <td><input type="text" class="form-control" name="officeRent" id="officeRent" onkeyup="rentType()" value="<?php echo $quotation['officeRent']; ?>" placeholder="%" ></td>
                          <td><input type="text" class="form-control" name="rMonth" id="rMonth" onkeyup="rentType()" value="<?php echo $quotation['rMonth']; ?>" placeholder="Month" ></td>
                          <td><input type="text" class="form-control" name="rAmount" id="rAmount" value="<?php echo $quotation['rAmount']; ?>" readonly ></td>
                        </tr>
                        <tr>
                          <td colspan="4" align="right" ><b>Profit ( % )</b></td>
                          <td><input type="text" class="form-control" name="profit" id="profit" onkeyup="profitType()" value="<?php echo $quotation['profit']; ?>" placeholder="%" ></td>
                          <td><input type="text" class="form-control" name="pMonth" id="pMonth" onkeyup="profitType()" value="<?php echo $quotation['pMonth']; ?>" placeholder="Month" ></td>
                          <td><input type="text" class="form-control" name="pAmount" id="pAmount" value="<?php echo $quotation['pAmount']; ?>" readonly ></td>
                        </tr>
                        <tr>
                          <td colspan="4" align="right" ><b>Net Amount *</b></td>
                          <td colspan="3" ><input type="text" class="form-control" name="nAmount" id="nAmount" value="<?php echo $quotation['nAmount']; ?>" required readonly ></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  
                  <div class="row" >
                    <div class="form-group col-md-4 col-sm-4 col-xs-12">
                      <label>Note</label>                        
                      <input type="text" class="form-control" name="note" value="<?php echo $quotation['note']; ?>"  >
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-xs-12" style="margin-top: 20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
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
      $(document).ready(function(){
        $('#service').change(function(){        
          var id = $('#service').val();
        //   alert(id);
          var url = '<?php echo base_url() ?>'+'Quotation/get_service/' + id;
            //alert(id); alert(url);
          $.ajax({
            type: 'GET',
            url: url,
            dataType: 'text',
            success: function(data){
                //alert(data);
              var jsondata = JSON.parse(data);                
              $('#t2body').append(jsondata);
              
              calculateTotalPrice();
              }
            });
          });
        });
    </script>
    
    <script type="text/javascript" >
      function deleteProduct(o){
        var p=o.parentNode.parentNode;
        p.parentNode.removeChild(p);
         
        calculateTotalPrice();
        }
    </script>

    <script type="text/javascript">
      function getstotal(id)
        {
        var tp = $('#sprice_' + id).val();
        var qnt = $('#quantity_' + id).val();
        
        var total = qnt*tp;
        
        $('#tprice_' + id).val(parseFloat(total).toFixed(2));
        
        calculateTotalPrice();
        }

      function calculateTotalPrice(){
        var ssum=0;
        $(".tsPrice").each(function(){
          ssum += parseFloat($(this).val());
          });
        
        var invest = $('#iAmount').val();
        var cost = $('#ocAmount').val();
        var rent = $('#rAmount').val();
        var profit = $('#pAmount').val();
        //alert(total);
        var total = +ssum + +invest + +cost + +rent + +profit;
        
        $('#tAmount').val(parseFloat(ssum).toFixed(2));
        $('#nAmount').val(parseFloat(total).toFixed(2));
        }
        
      function investType()
        {
        var vat = $('#invest').val();
        var mnth = $('#iMonth').val();
        var total = $('#tAmount').val();
        
        var tmv = ((mnth*vat));
        var tva = (tmv/12);
        var da = (total*tva);
        var dat = (da/100);
        
        $('#iAmount').val(parseFloat(dat).toFixed(2));
          
            //alert(remaining);
        calculateTotalPrice();
        }
      
      function costType()
        {
        var vat = $('#overhCost').val();
        var mnth = $('#oMonth').val();
        var total = $('#tAmount').val();
        
        var tmv = ((mnth*vat));
        var tva = (tmv/12);
        var da = (total*tva);
        var dat = (da/100);
        
        $('#ocAmount').val(parseFloat(dat).toFixed(2));
          
            //alert(remaining);
        calculateTotalPrice();
        }
        
      function rentType()
        {
        var vat = $('#officeRent').val();
        var mnth = $('#rMonth').val();
        var total = $('#tAmount').val();
        
        var tmv = ((mnth*vat));
        var tva = (tmv/12);
        var da = (total*tva);
        var dat = (da/100);
        
        $('#rAmount').val(parseFloat(dat).toFixed(2));
          
            //alert(remaining);
        calculateTotalPrice();
        }
      
      function profitType()
        {
        var vat = $('#profit').val();
        var mnth = $('#pMonth').val();
        var total = $('#tAmount').val();
        
        var tmv = ((mnth*vat));
        var tva = (tmv/12);
        var da = (total*tva);
        var dat = (da/100);
        
        $('#pAmount').val(parseFloat(dat).toFixed(2));
          
            //alert(remaining);
        calculateTotalPrice();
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