<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Accounts Ledger</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Accounts Ledger</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <?php
    $exception=$this->session->userdata('exception');
    if(isset($exception))
    {
    echo $exception;
    $this->session->unset_userdata('exception');
    } ?>
    
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Accounts Ledger Information</h3>
              </div>
              <div class="card-body">
                <form action="<?php echo base_url('Chartofaccounting/save_child_account'); ?>" method="post">
                  <div class="row">
                    <div class="col-md-6 col-sm-6 col-12">
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Select Ledger Account *</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <select type="text" class="form-control select2" name="catype" id="catype" required >
                            <option value="">Select Account First</option>
                            <?php foreach($subtype as $value){ ?>
                            <option value="<?php echo $value['satid']; ?>"><?= $value['caType']; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Particular Account Type *</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" name="cadetails" placeholder="Child Account Type" required >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Select DR/CR</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <select type="text" class="form-control" name="chType" required >
                            <option value="1">Debit</option>
                            <option value="2">Credit </option>
                          </select>
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Opening Balance</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" name="chBalance" value="0" placeholder="Amount" >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Address</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" name="chAddress" placeholder="Address" >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Company</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" name="chCompany" placeholder="Company" >
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-12">
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Debit Balance</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" id="drBalance" value="0" readonly >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Credit Balance</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" id="crBalance" value="0" readonly >
                        </div>
                      </div><hr>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Difference Balance</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" id="bAmount" value="0" readonly >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Mobile Number</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" name="chMobile" placeholder="Mobile Number" maxlength="11" >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Email ID</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="email" class="form-control" name="chEmail" placeholder="example@gmail.com" >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Select Status</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <select type="text" class="form-control" name="status" required >
                            <option value="">Select One</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive </option>
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
                    <a href="<?php echo site_url('cAType'); ?>" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  
    <div class="modal fade hide" id="myModal" >
      <div class="modal-dialog modal-sm">
        <div class="modal-content" >
          <div class="modal-header" >
            <h4 class="modal-title" >Non-current assets</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <div class="col-sm-12 col-md-12 col-12" >
            <div class="row">
              <div class="form-group col-sm-12 col-md-12 col-12" >
                <label>Purchase Amount *</label>
                <input type="text" class="form-control" name="pAmount" id="pAmount" placeholder="Amount" required >
              </div>
              <div class="form-group col-sm-12 col-md-12 col-12" >
                <label>Dep. Method *</label>
                <select class="form-control" name="depMethod" id="depMethod" required >
                  <option value="">Select One</option>
                  <option value="Straight Depreciation" >Straight Depreciation</option>
                  <option value="Reducing Depreciation" >Reducing Depreciation</option>
                </select>
              </div>
              <div class="form-group col-sm-12 col-md-12 col-12" >
                <label>Dep. Rate ( % ) *</label>
                <input type="text" class="form-control" name="depRate" id="depRate" placeholder="Dep. Rate ( % )" required >
              </div>
              <div class="form-group col-sm-12 col-md-12 col-12" >
                <label>Asset Life ( Years ) *</label>
                <input type="text" class="form-control" name="assetLife" id="assetLife" placeholder="Asset Life" required >
              </div>
              <div class="form-group col-sm-12 col-md-12 col-12" >
                <label>Dep. Effect From *</label>
                <input type="text" class="form-control datepicker" name="depEffect" id="depEffect" value="<?php echo date('m/d/Y'); ?>" required >
              </div>
              <div class="form-group col-sm-12 col-md-12 col-12" >
                <label>Location *</label>
                <input type="text" class="form-control" name="location" id="location" placeholder="Location" required >
              </div>
              <input type="hidden" name="satid" id="satid" required >
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary" id="caSubmit" ><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
            </div>
          </div>
        </div>
      </div>
    </div>

<?php $this->load->view('footer/footer'); ?>

    <script type="text/javascript" >
      $(document).ready(function(){
        $('#catype').change(function(){
          var url = "<?php echo base_url(); ?>Chartofaccounting/get_chaild_account_data";
          var id = $('#catype').val();
            //alert(id); alert(url);
          $.ajax({
            method: "POST",
            url     : url,
            dataType: 'json',
            data    : {'id':id},
            success:function(data){ 
                //alert(data);
              if(data["ctotal"])
               {
               var HTML = data["ctotal"];
               var HTML2 = data["dtotal"];
               }
              else
               {
               var HTML = 0;
               var HTML2 = 0;
               }
              var HTML3 = HTML2 - HTML;
              
              $("#crBalance").val(parseFloat(HTML).toFixed(2));
              $("#drBalance").val(parseFloat(HTML2).toFixed(2));
              $("#bAmount").val(parseFloat(HTML3).toFixed(2));
              },
            error:function(data){
              alert('error');
              }
            });
            
          var url2 = "<?php echo base_url(); ?>Chartofaccounting/get_chart_account_type_data";
          $.ajax({
            method: "POST",
            url     : url2,
            dataType: 'json',
            data    : {'id':id},
            success:function(data){ 
              var HTML = data["matid"];
                //alert(HTML);
              if(HTML == 1)
                {
                $('#myModal').modal('show');
                $("#satid").val(id);
                }
              else
                {
                $('#myModal').modal('hide');
                }
              },
            error:function(data){
              alert('error');
              }
            });
            
          });
        });
    </script>
    
    <script type="text/javascript" >
      $(function(){
        $("#caSubmit").click(function(){
          var satid     = $("#satid").val();
          var pAmount   = $("#pAmount").val();
          var depMethod = $("#depMethod").val();
          var depRate   = $("#depRate").val();
          var assetLife = $("#assetLife").val();
          var depEffect = $("#depEffect").val();
          var location = $("#location").val();
        //   alert(depEffect);
          var dataString = 'satid='+ satid + '&pAmount='+ pAmount + '&depMethod='+ depMethod + '&depRate='+ depRate + '&assetLife='+ assetLife + '&depEffect='+ depEffect + '&location='+ location;
            // AJAX Code To Submit Form.
          $.ajax({
            type: "POST",
            url: "<?php echo site_url('Chartofaccounting/save_child_ledger_data') ?>",
            data: dataString,
            cache: false,
            success: function(result){
              //alert(result);
              $('#myModal').remove();
              $('.modal-backdrop').remove();
              }
            });
          return false;
          });
        });
    </script>
    
