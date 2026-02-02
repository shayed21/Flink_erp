<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Particular Account</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Particular Account</li>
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
                <h3 class="card-title">Particular Account Information</h3>
              </div>
              <div class="card-body">
                <form action="<?php echo base_url('Chartofaccounting/update_child_account');?>" method="post">
                  <input type="hidden" name="caid" value="<?php echo $account[0]['caid']; ?>" required >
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
                            <option <?php echo ($account[0]['satid'] == $value['satid'])?'selected':''?> value="<?php echo $value['satid']; ?>"><?= $value['caType']; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Particular Account Type *</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" name="cadetails" value="<?php echo $account[0]['cadetails']; ?>" placeholder="Child Account Type" required >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Select DR/CR</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <select type="text" class="form-control" name="chType" required >
                            <option value="">Select One</option>
                            <option <?php echo ($account[0]['chType'] == 1)?'selected':''?> value="1">Debit</option>
                            <option <?php echo ($account[0]['chType'] == 2)?'selected':''?> value="2">Credit </option>
                          </select>
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Opening Balance</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" name="chBalance" value="<?php echo $account[0]['chBalance']; ?>" placeholder="Amount" >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Address</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" name="chAddress" value="<?php echo $account[0]['chAddress']; ?>" placeholder="Address" >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Company</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" name="chCompany" value="<?php echo $account[0]['chCompany']; ?>" placeholder="Company" >
                        </div>
                      </div>
                    </div>
                    <?php 
                    $balance = $this->pm->get_chaild_account_data($value['satid']); 
                    
                    if($balance)
                      {
                      $drBalance = $balance->dtotal;
                      $crBalance = $balance->ctotal;
                      $bAmount = $crBalance - $drBalance;
                      }
                    else
                      {
                      $drBalance = 0;
                      $crBalance = 0;
                      $bAmount = 0;
                      }
                    ?>
                    <div class="col-md-6 col-sm-6 col-12">
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Debit Balance</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" id="drBalance" value="<?php echo $drBalance; ?>" readonly >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Credit Balance</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" id="crBalance" value="<?php echo $crBalance; ?>" readonly >
                        </div>
                      </div><hr>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Difference Balance</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" id="bAmount" value="<?php echo $bAmount; ?>" readonly >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Mobile Number</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="text" class="form-control" name="chMobile" value="<?php echo $account[0]['chMobile']; ?>" maxlength="11" placeholder="Mobile Number" >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Email ID</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <input type="email" class="form-control" name="chEmail" value="<?php echo $account[0]['chEmail']; ?>" placeholder="example@gmail.com" >
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <label>Select Status</label>
                        </div>
                        <div class="form-group col-md-6 col-sm-6 col-12">
                          <select type="text" class="form-control" name="status" required >
                            <option value="">Select One</option>
                            <option <?php echo ($account[0]['status'] == 'Active')?'selected':''?> value="Active">Active</option>
                            <option <?php echo ($account[0]['status'] == 'Inactive')?'selected':''?> value="Inactive">Inactive </option>
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top: 20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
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
          });
        });
    </script>
    