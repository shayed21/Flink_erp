<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Receipt Voucher</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Receipt Voucher</li>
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
                <h3 class="card-title">Receipt Voucher Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Voucher/save_reveived_voucher") ?>">
                  <div class="col-md-12 col-sm-12 col-12">
                    <div class="row">
                      <?php 
                      $query = $this->db->select('vuid')
                                    ->from('vaucher')
                                    ->limit(1)
                                    ->order_by('vuid','DESC')
                                    ->get()
                                    ->row();
                      if($query)
                        {
                        $sn = $query->vuid+1;
                        }
                      else
                        {
                        $sn = 1;
                        }
                      $cn = strtoupper(substr($_SESSION['compname'],0,3));
                      $pc = sprintf("%'05d", $sn);
                    
                      $cusid = 'RV-'.$cn.$pc;
                      ?>
                      <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Voucher No. *</label>
                        <input type="text" name="vuCode" class="form-control" value="<?php echo $cusid; ?>" required readonly >
                      </div>
                      <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Date *</label>
                        <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y') ?>" required >
                      </div>
                      <!--<div class="form-group col-md-3 col-sm-3 col-12">-->
                      <!--  <label>Account Type *</label>-->
                      <!--  <select class="form-control" name="accountType" id="accountType" required >-->
                      <!--    <option value="">Select One</option>-->
                      <!--    <option value="Cash">Cash</option>-->
                      <!--    <option value="Bank">Bank</option>-->
                      <!--    <option value="Mobile">Mobile</option>-->
                      <!--  </select>-->
                      <!--</div>-->
                      <!--<div class="form-group col-md-3 col-sm-3 col-12">-->
                      <!--  <label>Account No *</label>-->
                      <!--  <select class="form-control" name="accountNo" id="accountNo" required >-->
                      <!--    <option value="">Select One</option>-->
                      <!--  </select>-->
                      <!--</div>-->
                    </div>
                    <input type="hidden" id="slNumber" value="2" required >
                    
                    <div class="row">
                      <table class="table table-bordered table-striped">
                        <thead>
                          <tr>
                            <th style="width: 10%;" >Dr / Cr</th>
                            <th>
                              Particulars
                              <button type="button" class="btn btn-danger btn-sm newLedger" data-toggle="modal" data-target=".bs-example-modal-newLedger" ><i class="fa fa-plus"></i></button>
                            </th>
                            <th style="width: 15%;" >Debit</th>
                            <th style="width: 15%;" >Credit</th>
                            <th style="width: 7%;" >Action</th>
                          </tr>
                        </thead>
                        <tbody id="addMList">
                          <tr>
                            <td>
                              <select class="form-control" name="vptype[]" id='vptype_1' onchange="totaldebitcredit(1)" required >
                                <option value="">Select One</option>
                                <option value="1">Dr</option>
                                <option value="2">Cr</option>
                              </select>
                            </td>  
                            <td>
                              <div style="width: 100%;">
                              <select class="form-control select2" name="account[]" id="caType_1" onchange='totalcurrentbalance(1)' required >
                                <option value="">Select One</option>
                                <?php foreach($caccount as $value){ ?>
                                <option value="<?php echo 'L'.$value->caid; ?>"><?php echo $value->cadetails.' ( '.$value->chMobile.' )'; ?></option>
                                <?php } ?>
                                <?php 
                                    foreach($ledgers as $value){
                                        if($value->caType == 'Cash' || $value->caType == 'Bank'){
                                            continue;
                                        }else{
                                ?>
                                <option value="<?php echo 'G'.$value->satid; ?>"><?php echo $value->caType; ?></option>
                                <?php }} ?>
                                <?php foreach($groups as $value){?>
                                <option value="<?php echo 'M'.$value->matid; ?>"><?php echo $value->scaType; ?></option>
                                <?php } ?>
                              </select>
                              </div>
                              <p style="font-style: italic; margin-left: 20px;" id="acBalance_1" ></p>
                            </td>       
                            <td>
                              <input type="text" class="form-control tDebit" name="dAmount[]" id='dAmount_1' onkeyup='calculatedebit()' value="0" required readonly="" >
                            </td>
                            <td>
                              <input type="text" class="form-control tCredit" name="cAmount[]" id='cAmount_1' onkeyup='calculatecredit()' value="0" required readonly="" >
                            </td>
                            <td>
                              <span class='btn btn-danger btn-sm' onclick='addmoreaccount()'><i class='fa fa-plus'></i></span>
                            </td>
                          </tr>
                        </tbody>
                        <tfoot>
                          <tr>
                            <td colspan="2" align="right" >Total Amount</td>        
                            <td>
                              <input type="text" class="form-control" name="tdAmount" id="tdAmount" value="0" required readonly >
                            </td>
                            <td>
                              <input type="text" class="form-control" name="tcAmount" id="tcAmount" value="0" required readonly >
                            </td>
                            <td></td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                    
                    <div class="row">
                      <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Notes</label>
                        <input type="text" class="form-control" name="note" placeholder="If have any notes" >
                      </div>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-xs-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info" id="rvbutton" disabled="" ><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
                    <a href="<?php echo site_url('rVoucher') ?>" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

    <div id="newLedger" class="modal fade bs-example-modal-newLedger" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-md">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Accounts Ledger Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Voucher/save_child_receive_account'); ?>" method="post">
            <div class="col-md-12 col-sm-12 col-12">
              <div class="row">
                <div class="col-md-6 col-sm-6 col-12">
                  <div class="form-group">
                    <label>Select Ledger Account *</label>
                    <select type="text" class="form-control select2" name="catype" id="catype" required >
                      <option value="">Select Account First</option>
                      <?php foreach($ledgers as $value){ ?>
                      <option value="<?php echo $value->satid; ?>"><?= $value->caType; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Particular Account Type *</label>
                    <input type="text" class="form-control" name="cadetails" placeholder="Child Account Type" required >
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
    
    
<?php $this->load->view('footer/footer'); ?>
    

    <script type="text/javascript">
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
    
    <script type="text/javascript">
      function addmoreaccount()
        {
        var sl = $('#slNumber').val();
        var url = '<?php echo base_url() ?>'+'Voucher/get_voucher_details/';
            //alert(sl); alert(url);
        $.ajax({
          type: 'POST',
          async: false,
          url: url,
          data : {"sl":sl},
          dataType: 'json',
          success: function (data)
            {
            $('#addMList').append(data);
            $(".select2").select2();
            },
          error:function(data){
            alert('ERROR');
            }
          });
        
        var value = parseInt(document.getElementById('slNumber').value, 10);
        value = isNaN(value) ? 0 : value;
        value++;
        document.getElementById('slNumber').value = value;
        }
    </script>
    
    <script type="text/javascript">
      function totaldebitcredit(id){
        var vptype = $('#vptype_'+id).val();
          //alert(vptype); exit();
        var va = 0;
        if(vptype == 1)
          {
          $('#dAmount_'+id).removeAttr('readonly','readonly');
          $('#cAmount_'+id).attr('readonly','readonly');
          
          $('#cAmount_'+id).val(va);
          }
        else if(vptype == 2)
          {
          $('#dAmount_'+id).attr('readonly','readonly');
          $('#cAmount_'+id).removeAttr('readonly','readonly');
          
          $('#dAmount_'+id).val(va);
          }
        else
          {
          $('#dAmount_'+id).attr('readonly','readonly');
          $('#cAmount_'+id).attr('readonly','readonly');
          
          $('#dAmount_'+id).val(va);
          $('#cAmount_'+id).val(va);
          }
          
        calculatedebit();
        calculatecredit();
        }
      
      function calculatedebit()
        {
        var sum=0;
        $(".tDebit").each(function(){
            sum += parseFloat($(this).val());
            });
            //alert(sum);
        $('#tdAmount').val(parseFloat(sum).toFixed(2));
        
        calculatebutton();
        }
      
      function calculatecredit()
        {
        var sum=0;
        $(".tCredit").each(function(){
            sum += parseFloat($(this).val());
            });
            //alert(sum);
        $('#tcAmount').val(parseFloat(sum).toFixed(2));
        
        calculatebutton();
        }
      
      function calculatebutton()
        {
        var tda = $('#tdAmount').val();
        var tca = $('#tcAmount').val();
        
        if(tda == tca)
          {
          $('#rvbutton').removeAttr('disabled','disabled');
          }
        else
          {
          $('#rvbutton').attr('disabled','disabled');
          }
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
    