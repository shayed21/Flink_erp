<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Manufacturer</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Manufacturer</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Manufacturer Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo site_url("R_manufacturer/save") ?>">
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>DATE *</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y') ?>" required >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Manufacturer Type *</label>
                     <select class="form-control select2" name="mType" id="mType" >
                          <option value="">Select Manufacturer Type</option>
                          <option value="Own">Own Manufacturer</option>
                          <option value="Vendor">Vendor Manufacturer</option>
                          <option value="Others">Others Manufacturer</option>
                          
                        </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Invoice *</label>
                     <select class="form-control select2" name="mfid" id="invoice" >
                          <option value="">Select Invoice</option>
                        </select>
                    </div>
                    
                  </div>

                  <div class="row" >
                    <div class="col-md-12 col-sm-6 col-12">
                      <table id="mtable" class="table table-bordered table-striped">
                        <thead class="btn-default">
                           <tr>
                              <th>Raw Material</th>
                              <th width="10%">R-Quantity</th>
                              <th width="10%">C-Quantity</th>
                              <th>Finish Goods</th>
                              <th width="10%">F-Quantity</th>
                              <th width="10%">Receive</th>
                            </tr>
                        </thead>
                        <tbody id="tbody">

                        </tbody>
                      </table>
                    </div>
                  </div>
                  
                  <div class="row" >
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Notes</label>
                      <input type="text" class="form-control" name="note" placeholder="If have any note">
                    </div>
                  </div>

                  <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;SUBMIT</button>
                    <a href="<?php echo site_url() ?>RManufacturer" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;BACK</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
<?php $this->load->view('footer/footer'); ?>


  <script type="text/javascript">
      $(document).ready(function(){
        $('#mType').change(function(){ 
          var m_type = $('#mType option:selected').val();
          var info = {'m_type':m_type};
          var url = '<?php echo base_url() ?>'+'R_manufacturer/get_own_manufacturer/';
          $.ajax({
            type: 'POST',
            async: false,
            url: url,
            data:info,
            dataType: 'json',
            success: function (data)
              {                            
             // let data = JSON.parse(result);
                 let output = "<option>Select Invoice</option>";
                for (let row in data) {
                    //console.log(data[row].r_date);
                    if(data[row].r_date == null){
                    output += `<option value="${data[row].mfid}">${data[row].mCode} (${data[row].mDate})</option>`;
                    }
                }
                 document.querySelector("#invoice").innerHTML = output
              }
            });
          });
        });
    </script>

    <script type="text/javascript">
      $(document).ready(function(){
        $('#invoice').change(function(){ 
          var mfid = $('#invoice option:selected').val();
          var m_type = $('#mType option:selected').val();
          var info = {'mfid':mfid,'m_type':m_type};
          var url = '<?php echo base_url() ?>'+'R_manufacturer/get_manufacturer_details/';
           // alert(mfid);
            //alert(info);alert(url);
          $.ajax({
            type: 'POST',
            async: false,
            url: url,
            data:info,
            dataType: 'json',
            success: function (data)
              {                            
              $('#mtable tbody').append(data);
              }
            });
          });
        });
    </script>


    <script type="text/javascript" >
      function deleteProduct(o) {
        var p=o.parentNode.parentNode;
        p.parentNode.removeChild(p);
        }
    </script>