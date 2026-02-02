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
                <form method="POST" action="<?php echo site_url("Quotation/save_quotation") ?>">
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Costing Date *</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y') ?>" required >
                    </div>
                    <div>
                        
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Party Name</label>
                      <select class="form-control select2" name="customer" id="caType_1" onchange='totalcurrentbalance(1)'>
                        <option value="">Select One</option>
                        <?php foreach($subcaccount as $value){ ?>
                        <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                        <?php } ?>
                      </select>
                      <p style="font-style: italic; margin-left: 20px;" id="acBalance_1" ></p>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Product *</label>
                      <select class="form-control select2" name="product" required >
                        <option value="">Select One</option>
                        <?php foreach($product as $value){ ?>
                        <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Book Size *</label>
                      <div class="input-group input-group-sm">
                          <!--<select class="form-control select2" name="bSize" required >-->
                          <!--  <option value="">Select One</option>-->
                          <!--  <?php foreach($bsize as $value){ ?>-->
                          <!--  <option value="<?php echo $value['bsid']; ?>"><?php echo $value['bsName']; ?></option>-->
                          <!--  <?php } ?>-->
                          <!--</select>-->
                        <select name="bSize" id="bSize" class="form-control select2" required >
                        </select>
                        <span class="input-group-append" style="margin-left:-30px;">
                          <button type="button" class="btn btn-danger btn-sm book_size_add" data-toggle="modal" data-target=".bs-example-modal-book_size_add" style="position: absolute; height: -webkit-fill-available;"><i class="fa fa-plus"></i></button>
                        </span>
                      </div>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Forma Quantity *</label>
                      <input type="text" class="form-control" name="fSize" id="fSize" onkeyup="calculateTotalPrice()" placeholder="Forma Quantity" required >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Book Quantity *</label>
                      <input type="text" class="form-control" name="bQuantity" id="bQuantity" onkeyup="calculateTotalPrice()" placeholder="Book Quantity" required >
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
                      <tbody id="tbody">

                      </tbody>
                      <tbody>
                        <tr>
                          <td colspan="4" align="right" ><b>Total Amount *</b></td>
                          <td colspan="3" ><input type="text" class="form-control" name="tAmount" id="tAmount" placeholder="Amount" required readonly ></td>
                        </tr>
                        <tr>
                          <td colspan="4" align="right" ><b>Invest Money ( % )</b></td>
                          <td><input type="text" class="form-control" name="invest" id="invest" onkeyup="investType()" placeholder="%" ></td>
                          <td><input type="text" class="form-control" name="iMonth" id="iMonth" onkeyup="investType()" placeholder="Month" ></td>
                          <td><input type="text" class="form-control" name="iAmount" id="iAmount" value="0" readonly ></td>
                        </tr>
                        <tr>
                          <td colspan="4" align="right" ><b>Over Head & Others Cost ( % )</b></td>
                          <td><input type="text" class="form-control" name="overhCost" id="overhCost" onkeyup="costType()" placeholder="%" ></td>
                          <td><input type="text" class="form-control" name="oMonth" id="oMonth" onkeyup="costType()" placeholder="Month" ></td>
                          <td><input type="text" class="form-control" name="ocAmount" id="ocAmount" value="0" readonly ></td>
                        </tr>
                        <tr>
                          <td colspan="4" align="right" ><b>Office Rent ( % )</b></td>
                          <td><input type="text" class="form-control" name="officeRent" id="officeRent" onkeyup="rentType()" placeholder="%" ></td>
                          <td><input type="text" class="form-control" name="rMonth" id="rMonth" onkeyup="rentType()" placeholder="Month" ></td>
                          <td><input type="text" class="form-control" name="rAmount" id="rAmount" value="0" readonly ></td>
                        </tr>
                        <tr>
                          <td colspan="4" align="right" ><b>Profit ( % )</b></td>
                          <td><input type="text" class="form-control" name="profit" id="profit" onkeyup="profitType()" placeholder="%" ></td>
                          <td><input type="text" class="form-control" name="pMonth" id="pMonth" onkeyup="profitType()" placeholder="Month" ></td>
                          <td><input type="text" class="form-control" name="pAmount" id="pAmount" value="0" readonly ></td>
                        </tr>
                        <tr>
                          <td colspan="4" align="right" ><b>Net Amount *</b></td>
                          <td colspan="3" ><input type="text" class="form-control" name="nAmount" id="nAmount" placeholder="Amount" required readonly ></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Note</label>                        
                      <input type="text" class="form-control" name="note" placeholder="If have any note">
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
                    <a href="<?php echo site_url(); ?>Quotation" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  
    <div id="book_size_add" class="modal fade bs-example-modal-book_size_add" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Add Book Size</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
            <form method="POST" action="<?php echo base_url() ?>Quotation/save_size" >
              <div class="form-group col-md-12 col-sm-12 col-12">
                <label>Size *</label>
                <input type="text" class="form-control" name="bsName" placeholder="Size *" required >
              </div>
              
              <div class="form-group col-md-12 col-sm-12 col-12" >
                <button type="submit" class="form-control btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
              </div>
            </form>
        </div>
      </div>
    </div>

<?php $this->load->view('footer/footer'); ?>

    <script type="text/javascript" >
      $(function(){
        load_book_sizes();
        function load_book_sizes(){
          var url = "<?php echo base_url()?>Quotation/get_costing_bsizes";
          //alert(url);
          $.ajax({
            type:'POST',
            url: url,       
            dataType: 'json',
            success:function(data){
            //alert(data);
              var HTML = "";
              for (var key in data) 
                {
                if (data.hasOwnProperty(key))
                  {
                  HTML +="<option value='"+data[key]["bsid"]+"'>" + data[key]["bsName"] + "</option>";
                  }
                }
              $("#bSize").html(HTML);
              }
            });
          }

        // $("#pbsubmit").click(function(){
        //   var customerName = $("#customerName").val();
        //   var mobile = $("#mobile").val();
        //   var email = $("#email").val();
        //   var address = $("#address").val();
        //   var balance = $("#balance").val();
        //   var dataString = 'customerName='+ customerName + '&mobile='+ mobile + '&email='+ email + '&address='+ address + '&balance='+ balance;
        //   // AJAX Code To Submit Form.
        //   $.ajax({
        //     type: "POST",
        //     url: "<?php echo site_url('Customer/add_customer') ?>",
        //     data: dataString,
        //     cache: false,
        //     success: function(result){
        //       //alert(result);
        //       load_book_sizes();
        //       $(".card-body").css({ overflow:"auto" });
        //       $('#book_size_add').remove();
        //       $('.modal-backdrop').remove();
        //       }
        //     });
        //   return false;
        // });
      });
      
    </script>
    
    <script type="text/javascript">
      $(document).ready(function(){
        $('#service').change(function(){        
          var id = $('#service').val();
          var url = '<?php echo base_url() ?>'+'Quotation/get_service/' + id;
            //alert(id); alert(url);
          $.ajax({
            type: 'GET',
            url: url,
            dataType: 'text',
            success: function(data){
                //alert(data);
              var jsondata = JSON.parse(data);                
              $('#tbody').append(jsondata);
              $('#rproduct').select2();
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