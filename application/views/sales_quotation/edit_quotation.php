<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Quotation</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>SalesQuotation">Quotations</a></li>
              <li class="breadcrumb-item active">Edit</li>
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
                <h3 class="card-title">Edit Quotation - <?php echo $quotation['quotation_no']; ?></h3>
                <span class="badge <?php 
                  switch($quotation['status']){
                    case 'Draft': echo 'badge-secondary'; break;
                    case 'Sent': echo 'badge-info'; break;
                    case 'Accepted': echo 'badge-success'; break;
                    case 'Rejected': echo 'badge-danger'; break;
                    default: echo 'badge-secondary';
                  }
                ?> float-right"><?php echo $quotation['status']; ?></span>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo base_url() ?>SalesQuotation/update_quotation" enctype='multipart/form-data'>
                  <input type="hidden" name="sqid" value="<?php echo $quotation['sqid']; ?>">
                  
                  <div class="row">
                    <div class="form-group col-md-3 col-sm-3 col-12">
                      <label>Date *</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y', strtotime($quotation['sqDate'])); ?>" required>
                    </div>
                    <div class="form-group col-md-3 col-sm-3 col-12">
                      <label>Valid Until</label>
                      <input type="text" name="validUntil" class="form-control datepicker" value="<?php echo $quotation['validUntil'] ? date('m/d/Y', strtotime($quotation['validUntil'])) : ''; ?>">
                    </div>
                    <div class="form-group col-md-3 col-sm-3 col-10">
                      <label>Party Name *</label>
                      <select class="form-control select2" name="customer" id="caType_1" onchange='totalcurrentbalance(1)' required>
                        <option value="">Select One</option>
                        <?php foreach($subcaccount as $value){ ?>
                        <option value="<?php echo 'L'.$value->caid; ?>" <?php echo ($quotation['custType'] == 'L' && $quotation['custid'] == $value->caid) ? 'selected' : ''; ?>><?php echo $value->cadetails.' ( '.$value->chMobile.' )'; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-3 col-sm-3 col-12">
                      <label>Party Address</label>
                      <p style="font-style: italic;" id="paddress"></p>
                    </div>
                      
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sales Ledger *</label>
                      <select class="form-control select2" name="sledger" id="caType_2" required>
                        <?php foreach($mainaccount as $value){ ?>
                        <option value="<?php echo 'M'.$value->matid; ?>" <?php echo ($quotation['slType'] == 'M' && $quotation['sLedger'] == $value->matid) ? 'selected' : ''; ?>><?php echo $value->scaType; ?></option>
                        <?php } ?>
                        <?php foreach($mainsaccount as $value){ ?>
                        <option value="<?php echo 'G'.$value->satid; ?>" <?php echo ($quotation['slType'] == 'G' && $quotation['sLedger'] == $value->satid) ? 'selected' : ''; ?>><?php echo $value->caType; ?></option>
                        <?php } ?>
                        <?php foreach($maincaccount as $value){ ?>
                        <option value="<?php echo 'L'.$value->caid; ?>" <?php echo ($quotation['slType'] == 'L' && $quotation['sLedger'] == $value->caid) ? 'selected' : ''; ?>><?php echo $value->cadetails; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Products Type *</label>
                      <select class="form-control select2" name="sType" id="caType_3" required>
                        <?php foreach($ptypeaccount as $value){ ?>
                        <option value="<?php echo 'L'.$value->caid; ?>" <?php echo ($quotation['sType'] == $value->caid) ? 'selected' : ''; ?>><?php echo $value->cadetails; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sales Type *</label>
                      <select class="form-control" name="scType" id="scType" required>
                        <option value="1" <?php echo ($quotation['scType'] == 1) ? 'selected' : ''; ?>>Retail Sale</option>
                        <option value="2" <?php echo ($quotation['scType'] == 2) ? 'selected' : ''; ?>>Whole Sale</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Category</label>
                      <select class="form-control select2" name="categories" id="categories">
                        <option value="">Select One</option>
                        <?php foreach($categories as $value){ ?>
                        <option value="<?php echo $value['catid']; ?>"><?php echo $value['catName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Sub Category</label>
                      <select class="form-control" name="scategory" id="scategory">
                        <option value="">Select Category First</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Product to Add</label>
                      <select name="pid" id="products" class="form-control select2">
                        <option value="">Select Category First</option>
                      </select>
                    </div>
                  </div>
                  
                  <div class="col-md-12 col-sm-12 col-12">
                    <table id="mtable" class="table table-bordered table-striped">
                      <thead class="btn-default">
                        <tr>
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
                        <?php 
                        $stAmount = 0;
                        foreach($quotationp as $value){ 
                          $stAmount += $value['tprice'];
                        ?>
                        <tr>
                          <td><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?><input type='hidden' name='product[]' value='<?php echo $value['pid']; ?>' required></td>
                          <td><input type='text' class='form-control' name='pdiscount[]' id='pdiscount_<?php echo $value['pid']; ?>' onkeyup='totalPrice(<?php echo $value['pid']; ?>)' value='<?php echo $value['pdiscount']; ?>' required></td>
                          <td><input type='text' class='form-control' name='sUnit[]' value='<?php echo $value['sUnit']; ?>'></td>
                          <td><input type='text' class='form-control' name='quantity[]' id='quantity_<?php echo $value['pid']; ?>' onkeyup='totalPrice(<?php echo $value['pid']; ?>)' value='<?php echo $value['quantity']; ?>' min='1' required></td>
                          <td><input type='text' class='form-control' name='sprice[]' id='sprice_<?php echo $value['pid']; ?>' onkeyup='totalPrice(<?php echo $value['pid']; ?>)' value='<?php echo $value['sprice']; ?>' required></td>
                          <td><input type='text' class='form-control tPrice' name='tprice[]' id='tprice_<?php echo $value['pid']; ?>' value='<?php echo $value['tprice']; ?>' required readonly></td>
                          <td><span class='item_remove btn btn-danger' onclick='deleteProduct(this)'><i class='fa fa-trash'></i></span></td>
                        </tr>
                        <?php } ?>
                      </tbody>
                      <tbody>
                        <tr>
                          <td colspan="5" align="right">Sub Total Amount</td>
                          <td>
                            <input type="text" class="form-control" id="stAmount" name="stAmount" placeholder="Amount" value="<?php echo number_format($stAmount, 2, '.', ''); ?>" required readonly>
                          </td>
                          <td></td>
                        </tr>
                        <tr>
                          <td colspan="5" align="right">Special Discount</td>
                          <td>
                            <input type="text" class="form-control" name="sdiscount" id="sdiscount" value="<?php echo $quotation['sdiscount']; ?>" onkeyup="sdiscountType()">
                            <input type="hidden" class="form-control" name="sdisAmount" id="sdisAmount" value="<?php echo $quotation['sdisAmount']; ?>">
                          </td>
                          <td></td>
                        </tr>
                        <tr>
                          <td colspan="5" align="right">Delivery Charge</td>
                          <td>
                            <input type="text" class="form-control" name="delivery" id="delivery" value="<?php echo $quotation['delivery']; ?>" onkeyup="calculate_remain()">
                          </td>
                          <td></td>
                        </tr>
                        <tr>
                          <td colspan="5" align="right">VAT</td>
                          <td>
                            <input type="text" class="form-control" name="vat" id='vat' onkeyup="calculate_vat()" value="<?php echo $quotation['vat']; ?>">
                            <input type="hidden" class="form-control" name="vAmount" id="vAmount" value="<?php echo $quotation['vAmount']; ?>">
                          </td>
                          <td></td>
                          <input type="hidden" class="form-control" name="ait" id="ait" onkeyup="calculate_remain()" value="<?php echo $quotation['aAmount']; ?>">
                        </tr>
                        <tr>
                          <td colspan="5" align="right">Net Amount *</td>
                          <td><input type="text" class="form-control" name="tAmount" id="tAmount" value="<?php echo number_format($quotation['tAmount'], 2, '.', ''); ?>" required readonly></td>
                          <td></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Sales Representative Name</label>
                      <select class="form-control select2" name="empid" id="empid">
                        <option value="">Select One</option>
                        <?php foreach($employee as $value){ ?>
                        <option value="<?php echo $value['empid']; ?>" <?php echo ($quotation['eid'] == $value['empid']) ? 'selected' : ''; ?>><?php echo $value['empName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-8 col-sm-8 col-12">
                      <label>Narration / Note</label>
                      <textarea type="text" class="form-control" name="note" id="editor" placeholder="If have any note" rows="2"><?php echo $quotation['note']; ?></textarea>
                    </div>
                    <div class="form-group col-md-12 col-sm-12 col-12">
                      <label>Terms & Conditions</label>
                      <textarea type="text" class="form-control" name="terms" placeholder="Terms and conditions for this quotation" rows="3"><?php echo $quotation['terms']; ?></textarea>
                    </div>
                  </div>
                    
                  <div class="form-group col-md-12 col-sm-12 col-xs-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Update Quotation</button>
                    <a href="<?php echo site_url('SalesQuotation') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i>&nbsp;&nbsp;Back</a>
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
      $.ajax({
        method: "POST",
        url: url,
        dataType: 'json',
        data: {"id": id},
        success: function(data){ 
          $('#scategory').removeAttr("disabled")
          var HTML = "<option value=''>Select One</option>";
          for (var key in data) {
            if(data.hasOwnProperty(key)) {
              HTML += "<option value='" + data[key]["scatid"] + "'>" + data[key]["scatName"] + "</option>";
            }
          }
          $("#scategory").html(HTML);
          $("#scategory").select2();
        },
        error: function(data){
          alert('error');
        }
      });
    });
  });
</script>

<script type="text/javascript">
  function categoryWiseProductSort() {
    var url = "<?php echo base_url(); ?>SalesQuotation/get_quotation_product";
    var cid = $('#categories').val();
    var id = $('#scategory').val();
    $.ajax({
      method: "POST",
      url: url,
      dataType: 'json',
      data: {"id": id, "cid": cid},
      success: function(data){ 
        $('#products').removeAttr("disabled")
        var HTML = "<option value=''>Select One</option><option value='all'>All</option>";
        for (var key in data) {
          if (data.hasOwnProperty(key)) {
            HTML += "<option value='" + data[key]["pid"] + "'>" + data[key]["pName"] + ' ( ' + data[key]["pCode"] + ' )' + "</option>";
          }
        }
        $("#products").html(HTML);
      },
      error: function(data){
        alert('error');
      }
    });
  }
  $(document).ready(function() {
    categoryWiseProductSort();
    $('#scategory').change(function() {
      categoryWiseProductSort();
    });
  });
</script>

<script type="text/javascript">
  $('#products').change(function(){
    var id = $('#products option:selected').val();
    var sid = $('#scategory option:selected').val();
    var stid = $('#scType').val();
    var info = {'id': id, 'stid': stid, 'sid': sid};
    var url = '<?php echo base_url() ?>' + 'SalesQuotation/get_product_details/';
    $.ajax({
      type: 'POST',
      async: false,
      url: url,
      data: info,
      dataType: 'json',
      success: function(data){
        $('#mtable').append(data);
        calculateTotalPrice();
      }
    });
  });
</script>

<script type="text/javascript">
  function deleteProduct(o) {
    var p = o.parentNode.parentNode;
    p.parentNode.removeChild(p);
    calculateTotalPrice();
  }
</script>

<script type="text/javascript">
  function totalPrice(id) {
    var qnt = $('#quantity_' + id).val();
    var price = $('#sprice_' + id).val();
    var pdis = $('#pdiscount_' + id).val();
    var tPrice = price * qnt;
    var final = (tPrice * pdis) / 100;
    var totalPrice = tPrice - final;
    $('#tprice_' + id).val(parseFloat(totalPrice).toFixed(2));
    calculateTotalPrice();
    calculate_remain();
  }

  function calculateTotalPrice() {
    var sum = 0;
    $(".tPrice").each(function(){
      sum += parseFloat($(this).val());
    });
    $('#stAmount').val(parseFloat(sum).toFixed(2));
    calculate_remain();
  }

  function sdiscountType() {
    var disc = $('#sdiscount').val();
    var total = $('#stAmount').val();
    var discc = disc.slice(-1);
    var disca = disc.substring(0, disc.length - 1);
    
    if(discc == '%') {
      var dis = ((total * disca) / 100);
      $('#sdiscount').val(disc);
    } else {
      var dis = disc;
    }
    $('#sdisAmount').val(parseFloat(dis).toFixed(2));
    calculate_remain();
  }

  function calculate_vat() {
    var disc = $('#vat').val();
    var total = $('#stAmount').val();
    var discc = disc.slice(-1);
    var disca = disc.substring(0, disc.length - 1);
    
    if(discc == '%') {
      var dis = ((total * disca) / 100);
    } else {
      var dis = disc;
    }
    $('#vAmount').val(parseFloat(dis).toFixed(2));
    calculate_remain();
  }

  function calculate_remain() {
    var total = $('#stAmount').val();
    var sdis = $('#sdisAmount').val();
    var vat = $('#vAmount').val();
    var ait = $('#ait').val();
    var delivery = $('#delivery').val();
    
    var ta = +total + +vat + +ait + +delivery;
    var tpa = sdis;
    var tna = ta - tpa;
    
    $('#tAmount').val(parseFloat(tna).toFixed(2));
  }
</script>

<script type="text/javascript">
  function totalcurrentbalance(id) {
    var cid = $('#caType_' + id).val();
    var url = '<?php echo base_url() ?>' + 'Sale/get_child_account_data';
    var id = cid.slice(1);
    $.ajax({
      method: 'POST',
      url: url,
      dataType: 'json',
      data: {'id': id},
      success: function(data){
        var HTML = "<span>" + data["chAddress"] + "</span>";
        $('#paddress').html(HTML);
      },
      error: function(){
        alert('error');
      }
    });
  }
</script>
