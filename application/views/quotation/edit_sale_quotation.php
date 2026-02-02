<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Quotation</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Quotation</li>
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
                <h3 class="card-title">Quotation Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Quotation/update_sale_quotation ") ?>">
                  <input type="hidden" name="squid" value="<?php echo $quotation['squid']?>" required >
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Quotation Date *</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y',strtotime($quotation['sqDate'])) ?>" required >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Party Name *</label>
                      <select class="form-control select2" name="customer" required >
                        <option value="">Select One</option>
                        <?php foreach($subcaccount as $value){ ?>
                        <option <?php echo ($quotation['custType'].''.$quotation['custid'] == 'L'.$value->caid)?'selected':''?> value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Product *</label>
                      <select class="form-control select2" id="product" >
                        <option value="">Select One</option>
                        <?php foreach($product as $value){ ?>
                        <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                  
                  <div class="col-md-12 col-sm-12 col-12" >
                    <table class="table table-bordered table-striped">
                      <thead class="btn-default">
                        <tr>
                          <th>Product</th>
                          <th>Quantity</th>      
                          <th>Unit Price</th>
                          <th>Total Price</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody id="tbody">
                        <?php 
                        foreach($squotation as $value){
                        $pid = $value['pid'];
                        ?>
                        <tr>
                          <td>
                            <?php echo $value['pName']; ?>
                            <input type="hidden" name='product[]' value="<?php echo $pid; ?>" required >
                          </td>
                          <td>
                            <input type='text' class='form-control' name='squantity[]' id="quantity_<?php echo $pid; ?>" onkeyup="getstotal('<?php echo $pid; ?>')" value="<?php echo $value['quantity']; ?>" required >
                          </td>
                          <td>
                            <input type='text' class='form-control' name='ssprice[]' id='sprice_<?php echo $pid; ?>' onkeyup='getstotal(<?php echo $pid; ?>)' value='<?php echo $value['sprice']; ?>' required >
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
                    </table>
                  </div>
                  
                  <div class="row" >
                    <div class="form-group col-md-4 col-sm-4 col-xs-12">
                      <label>Total Amount</label>                        
                      <input type="text" class="form-control" name="tAmount" id="tAmount" value="<?php echo $quotation['tAmount']; ?>" required readonly >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-xs-12">
                      <label>Note</label>                        
                      <input type="text" class="form-control" name="note" value="<?php echo $quotation['note']; ?>"  >
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-xs-12" style="margin-top: 20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
                    <a href="<?php echo site_url('SQuotation') ?>" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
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
        $('#product').change(function(){        
          var id = $('#product').val();
          var url = '<?php echo base_url() ?>'+'Quotation/get_quotation_product_details/'+id;
            //alert(id); alert(url);
          $.ajax({
            type: 'GET',
            url: url,
            dataType: 'text',
            success: function(data){
                //alert(data);
              var jsondata = JSON.parse(data);                
              $('#tbody').append(jsondata);
              
              $('#product').select2();
              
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
        //alert(total);
        $('#tAmount').val(parseFloat(ssum).toFixed(2));
        }
    </script>
