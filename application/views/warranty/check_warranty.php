<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
  
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"><h1>Check Warranty</h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>warrantyList">Warranty</a></li>
              <li class="breadcrumb-item active">Check Warranty</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <!-- Search Card -->
        <div class="card">
          <div class="card-header">
            <div class="df-card-header">
              <h3 class="card-title df-card-title"><i class="fas fa-search mr-2"></i>Search by Invoice Number</h3>
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="input-group">
                  <input type="text" class="form-control form-control-lg" id="invoiceSearch" placeholder="Enter Invoice Number (e.g., INV-INF00001)" autocomplete="off">
                  <div class="input-group-append">
                    <button class="btn btn-primary btn-lg" id="searchBtn" type="button"><i class="fa fa-search"></i> Search</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Results -->
        <div id="searchResults" style="display:none;">
          <!-- Sale Info Card -->
          <div class="card">
            <div class="card-header">
              <div class="df-card-header">
                <h3 class="card-title df-card-title"><i class="fas fa-file-invoice mr-2"></i>Invoice Details</h3>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-3"><strong>Invoice:</strong> <span id="resInvoice"></span></div>
                <div class="col-md-3"><strong>Sale Date:</strong> <span id="resSaleDate"></span></div>
                <div class="col-md-3"><strong>Customer:</strong> <span id="resCustomer"></span></div>
                <div class="col-md-3"><strong>Mobile:</strong> <span id="resMobile"></span></div>
              </div>
            </div>
          </div>

          <!-- Products Table -->
          <div class="card">
            <div class="card-header">
              <div class="df-card-header">
                <h3 class="card-title df-card-title"><i class="fas fa-boxes mr-2"></i>Products & Warranty Status</h3>
              </div>
            </div>
            <div class="card-body">
              <table class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Brand</th>
                    <th>Qty</th>
                    <th>Warranty Period</th>
                    <th>Warranty Expiry</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody id="productResults"></tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="noResults" style="display:none;">
          <div class="alert alert-warning"><i class="fas fa-exclamation-triangle mr-2"></i><span id="noResultMsg"></span></div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('sidebar/sidebar'); ?>
<?php $this->load->view('footer/footer'); ?>

<script>
$(document).ready(function(){
  var saleData = null;
  
  $('#searchBtn').click(function(){
    doSearch();
  });
  
  $('#invoiceSearch').keypress(function(e){
    if(e.which == 13) doSearch();
  });
  
  function doSearch(){
    var inv = $('#invoiceSearch').val().trim();
    if(!inv){ alert('Please enter an invoice number'); return; }
    
    $('#searchBtn').html('<i class="fa fa-spinner fa-spin"></i> Searching...').prop('disabled',true);
    
    $.post('<?php echo base_url(); ?>Warranty/search_warranty', {invoice: inv}, function(res){
      var data = JSON.parse(res);
      $('#searchBtn').html('<i class="fa fa-search"></i> Search').prop('disabled',false);
      
      if(data.success){
        saleData = data;
        $('#resInvoice').text(data.sale.invoice);
        $('#resSaleDate').text(data.sale.sale_date);
        $('#resCustomer').text(data.sale.customer_name);
        $('#resMobile').text(data.sale.customer_mobile || 'N/A');
        
        var html = '';
        $.each(data.products, function(i, p){
          var badgeClass = 'secondary';
          if(p.warranty_status == 'Under Warranty') badgeClass = 'success';
          else if(p.warranty_status == 'Warranty Expired') badgeClass = 'danger';
          
          html += '<tr>';
          html += '<td>'+(i+1)+'</td>';
          html += '<td>'+p.pCode+'</td>';
          html += '<td>'+p.pName+'</td>';
          html += '<td>'+p.brand_name+'</td>';
          html += '<td>'+p.quantity+'</td>';
          html += '<td>'+p.warranty_period+'</td>';
          html += '<td>'+p.warranty_expiry+'</td>';
          html += '<td><span class="badge badge-'+badgeClass+'">'+p.warranty_status+'</span></td>';
          html += '<td>';
          if(p.warranty_status == 'Under Warranty'){
            html += '<a href="<?php echo base_url(); ?>newWarranty?said='+data.sale.said+'&invoice='+data.sale.invoice+'&pid='+p.pid+'&sale_date='+data.sale.sale_date+'&expiry='+p.warranty_expiry+'&custid='+data.sale.custid+'&cust_type='+data.sale.cust_type+'" class="btn btn-sm btn-warning"><i class="fa fa-plus"></i> Claim</a>';
          } else {
            html += '<span class="text-muted">-</span>';
          }
          html += '</td>';
          html += '</tr>';
        });
        
        $('#productResults').html(html);
        $('#searchResults').show();
        $('#noResults').hide();
      } else {
        $('#searchResults').hide();
        $('#noResultMsg').text(data.message);
        $('#noResults').show();
      }
    });
  }
});
</script>
