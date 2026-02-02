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
                <h3 class="card-title">Update Receipt Voucher Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo site_url('Voucher/update_received_voucher') ?>">
                  <div class="row">
                    <input type="hidden" name="vuid" value="<?php echo $voucher['vuid']; ?>" required >
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Voucher Date *</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo date('m/d/Y', strtotime($voucher['vuDate'])); ?>" required >
                    </div>
                    <!--<div class="form-group col-md-4 col-sm-4 col-12">-->
                    <!--  <label>Account Type *</label>-->
                    <!--  <select class="form-control" name="accountType" id="accountType" required >-->
                    <!--    <option value="">Select One</option>-->
                    <!--    <option <?php echo ($voucher['accountType'] == 'Cash')?'selected':''?> value="Cash">Cash</option>-->
                    <!--    <option <?php echo ($voucher['accountType'] == 'Bank')?'selected':''?> value="Bank">Bank</option>-->
                    <!--    <option <?php echo ($voucher['accountType'] == 'Mobile')?'selected':''?> value="Mobile">Mobile</option>-->
                    <!--  </select>-->
                    <!--</div>-->
                    <!--<div class="form-group col-md-4 col-sm-4 col-12">-->
                    <!--  <label>Account No *</label>-->
                    <!--  <select class="form-control" name="accountNo" id="accountNo" required >-->
                    <!--    <option value="">Select One</option>-->
                    <!--  </select>-->
                    <!--</div>-->
                  </div>
                  <input type="hidden" id="slNumber" value="22" required >
                  
                  <div class="row">
                    <table class="table table-bordered table-striped">
                        <thead>
                          <tr>
                            <th style="width: 10%;" >Dr / Cr</th>
                            <th>Particulars</th>
                            <th style="width: 15%;" >Debit</th>
                            <th style="width: 15%;" >Credit</th>
                            <th style="width: 7%;" >Action</th>
                          </tr>
                        </thead>
                        <tbody id="addMList">
                          <?php 
                          $i=0;
                          foreach($pvoucher as $value){ 
                          $i++;
                          ?>
                          <tr>
                            <td>
                              <select class="form-control select2" name="vptype[]"  id='vptype_<?php echo $i ?>' onchange="totaldebitcredit(<?php echo $i ?>)" required >
                                <option value="">Select One</option>
                                <option <?php echo ($value['vptype'] == 1)?'selected':''?> value="1">Debit</option>
                                <option <?php echo ($value['vptype'] == 2)?'selected':''?> value="2">Credit</option>
                              </select>
                            </td>  
                            <td>
                              <div style="width: 100%;">
                              <select class="form-control select2" name="account[]" id="caType_<?php echo $i ?>" onchange='totalcurrentbalance(<?php echo $i ?>)' required >
                                <option value="">Select One</option>
                                <?php foreach($caccount as $cvalue){ ?>
                                <option <?php echo ($value['catype'].''.$value['caid'] == 'L'.$cvalue->caid)?'selected':''?> value="<?php echo 'L'.$cvalue->caid; ?>"><?php echo $cvalue->cadetails.' ( '.$cvalue->chMobile.' )'; ?></option>
                                <?php } ?>
                                <?php foreach($ledgers as $gvalue){?>
                                <option <?php echo ($value['catype'].''.$value['caid'] == 'G'.$gvalue->satid)?'selected':''?> value="<?php echo 'G'.$gvalue->satid; ?>"><?php echo $gvalue->caType; ?></option>
                                <?php } ?>
                                <?php foreach($groups as $mvalue){?>
                                <option <?php echo ($value['catype'].''.$value['caid'] == 'M'.$mvalue->matid)?'selected':''?> value="<?php echo 'M'.$mvalue->matid; ?>"><?php echo $mvalue->scaType; ?></option>
                                <?php } ?>
                              </select>
                              </div>
                              <?php 
                              $atid = $value['catype'].''.$value['caid'];
                              $camount = $this->pm->account_current_balance($atid);
                              $chamount = ' CR. BL. # '.$camount;
                              ?>
                              <p style="font-style: italic; margin-left: 20px;" id="acBalance_<?php echo $i; ?>" ><?php echo $chamount; ?></p>
                              
                              <!--<select class="form-control select2" name="account[]" required >-->
                              <!--  <option value="">Select One</option>-->
                              <!--  <?php foreach($caccount as $cvalue){ ?>-->
                              <!--  <option <?php echo ($value['caid'] == $cvalue->caid)?'selected':''?> value="<?php echo $cvalue->caid; ?>"><?php echo $cvalue->cadetails; ?></option>-->
                              <!--  <?php } ?>-->
                              <!--</select>-->
                            </td>
                            <td>
                              <input type="text" class="form-control tDebit" name="dAmount[]" id='dAmount_<?php echo $i ?>' onkeyup='calculatedebit()' value="<?php echo $value['dAmount']; ?>" required <?php if($value['vptype'] == 2){ ?>readonly="readonly"<?php } ?> >
                            </td>
                            <td>
                              <input type="text" class="form-control tCredit" name="cAmount[]" id='cAmount_<?php echo $i ?>' onkeyup='calculatecredit()' value="<?php echo $value['cAmount']; ?>" required <?php if($value['vptype'] == 1){ ?>readonly="readonly"<?php } ?> >
                            </td>
                            <td>
                              <?php if($i == 1){ ?>
                              <span class='btn btn-danger btn-sm' onclick='addmoreaccount()'><i class='fa fa-plus'></i></span>
                              <?php } else{ ?>
                              <span class='item_remove btn btn-danger btn-sm' onClick='$(this).parent().parent().remove();'><i class='fa fa-trash'></i></span>
                              <?php } ?>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                        <tfoot>
                          <tr>
                            <td colspan="2" align="right" >Total Amount</td>        
                            <td>
                              <input type="text" class="form-control" name="tdAmount" id="tdAmount" value="<?php echo $voucher['tdAmount']; ?>" required readonly >
                            </td>
                            <td>
                              <input type="text" class="form-control" name="tcAmount" id="tcAmount" value="<?php echo $voucher['tcAmount']; ?>" required readonly >
                            </td>
                            <td></td>
                          </tr>
                        </tfoot>
                    </table>
                  </div>
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Notes</label>
                      <input type="text" class="form-control" name="note" value="<?php echo $voucher['notes']; ?>" >
                    </div>
                  </div>
                  
                  <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info" id="rvbutton" <?php if($voucher['tdAmount'] != $voucher['tcAmount']){ ?>disabled="disabled"<?php } ?> ><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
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

<?php $this->load->view('footer/footer'); ?>

    <script type="text/javascript">
      $(document).ready(function(){
        var value = $("#accountType").val();
        $('#accountNo').empty();
        getAccountNo(value, '#accountNo');
        $('#accountNo').val("<?php echo $voucher['accountNo']; ?>");
        });

      var url = '<?php echo site_url('Voucher')?>';

      $('#accountType').on('change',function(){
        var value = $(this).val();
        $('#accountNo').empty();
        getAccountNo(value,'#accountNo');
        });

      function getAccountNo(value,place){
        $(place).empty();
        if (value != ''){
          $.ajax({
            url: url+'/getAccountNo',
            async: false,
            dataType: "json",
            data: 'id=' + value,
            type: "POST",
            success: function (data){               
              $(place).append(data);
              $(place).trigger("chosen:updated");
            }
          });

          }else {
            $.alert({
              title: 'Alert!',
              content: 'Please Select Account Type',
              type: "red",
              icon: 'fa fa-warning',
              theme: "material",
              });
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