<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6 payroll-header">
            <h1>New Staff / Employee Payment</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right payroll-breadcrumb">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Staff / Employee Payments</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card payroll-card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title">Staff / Employee Payment Information</h3>
              </div>

              <div class="card-body">
                <form action="<?php echo base_url('Employee_payment/save_employee_payment'); ?>" method="POST">
                  <div class="form-row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Employee *</label>
                      <select class="form-control select2" name="employee" id="employee" >
                        <option value="0">All Employee</option>
                        <?php foreach($employees as $value){ ?>
                        <option value="<?php echo $value['empid']; ?>"><?php echo $value['empName']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-xs-12">
                      <label>Select Month *</label>
                      <select class="form-control" name="month" id="smonth" required >
                        <option value="">Select One</option>
                        <option value="01">January</option>
                        <option value="02">February</option>
                        <option value="03">March</option>
                        <option value="04">April</option>
                        <option value="05">May</option>
                        <option value="06">June</option>
                        <option value="07">July</option>
                        <option value="08">August</option>
                        <option value="09">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-xs-12">
                      <label>Select Year *</label>
                      <select class="form-control" name="year" id="syear" required >
                        <?php $d = date("Y"); ?>
                        <option value="">Select One</option>
                        <?php for ($x = 2020; $x <= $d; $x++) { ?>
                        <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-12 col-sm-12 col-xs-12" style="margin-top:20px" >
                    <div class="table-responsive payroll-responsive">
                    <table id="empdata" class="table table-striped payroll-table" style="overflow-x: auto;" >
                      <thead>
                        <tr style="background: #000; color: #fff;">
                          <!--<th><input type="checkbox" id="select-all" ></th>-->
                          <th>Employee</th>
                          <th>Basic</th>              
                          <th>House Rent</th>
                          <th>Medical</th>
                          <th>Conveyance</th>
                          <th>Gross Salary</th>
                          <th>Weekend Allowance</th>              
                          <th>Holiday Allowance</th>
                          <th>Provident</th>
                          <th>Advance</th>
                          <th>Late Fee</th>              
                          <th>Absent Fee</th>
                          <th>Unauthorize Leave</th>
                          <th>Bonus</th>
                          <th>Deduct</th>
                          <th>Payment</th>
                        </tr>
                      </thead>
                      <tbody id="empsalary">
                      
                      </tbody>
                    </table>
                    </div>

                  <div class="row" style="margin-top:20px" >
                    <!--<div class="form-group col-md-4 col-sm-6 col-xs-12">-->
                    <!--  <label>Account Type *</label>                        -->
                    <!--  <select class="form-control" name="accountType" id="accountType" required >-->
                    <!--    <option value="">Select One</option>-->
                    <!--    <option value="Cash">Cash</option>-->
                    <!--    <option value="Bank">Bank</option>-->
                    <!--    <option value="Mobile">Mobile</option>-->
                    <!--  </select>-->
                    <!--</div>-->
                    <!--<div class="form-group col-md-4 col-sm-6 col-xs-12">-->
                    <!--  <label>Account No *</label>                        -->
                    <!--  <select class="form-control" name="accountNo" id="accountNo" required >-->
                    <!--    <option value="">Select One</option>-->
                    <!--  </select>-->
                    <!--</div>-->
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Select Account *</label>
                      <select class="form-control select2" name="accountNo" required >
                        <option value="">Select One</option>
                        <?php foreach($account as $value){ ?>
                        <option value="<?php echo $value->caid; ?>"><?php echo $value->cadetails; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-6 col-xs-12">
                      <label>Note</label>                        
                      <input type="text" class="form-control" placeholder="if have any Note" name="note">
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-xs-12" style="margin-top:20px; text-align: center;" >
                    <button type="submit" class="btn btn-payroll btn-lg"><i class="fa fa-save" ></i> Submit</button>
                    <a href="<?php echo site_url('empPayment')?>" class="btn btn-secondary btn-lg" ><i class="fa fa-arrow-left" ></i> Back</a>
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
        $('#syear').change(function(){
          var url = "<?php echo base_url(); ?>Employee_payment/get_emp_salary_data";
          var id = $('#syear').val();
          var id2 = $('#smonth').val();
          var id3 = $('#employee').val();
            // alert(id);alert(id2);
          $.ajax({
            method: "POST",
            url     : url,
            dataType: 'json',
            data    : {'id':id,'id2':id2,'id3':id3},
            success:function(data){ 
            //   console.log(data);
              //var jsondata = JSON.parse(data);
              $("#empsalary").html(data);
              },
            error:function(data){
              alert('error');
              }
            });
          });
        });
    </script>
    
 <script type="text/javascript">
  function totalSalary(id) {
    var basic = $('#basic_'+id).val();
    var salary = $('#salary_'+id).val();
    //var bonus = $('#fBonus_'+id).val();
    //var childNo = $('#cAllowance_'+id).data('child-no'); // get the child number from data attribute
    //var child = $('#cAllowance_'+id).val() * childNo; // multiply the child allowance with the child number
    var week = $('#wAllowance_'+id).val();
    var holiday = $('#hAllowance_'+id).val();
    var fund = $('#pFund_'+id).val();
    var advance = $('#aPayment_'+id).val();
    var late = $('#lfAmount_'+id).val();
    var absent = $('#afAmount_'+id).val();
    var leave = $('#lAmount_'+id).val();
    var eba = $('#bAmount_'+id).val();
    var dda = $('#ddAmount_'+id).val();
    //alert(basic);alert(salary);//alert(bonus);//alert(childNo);
    //alert(child);alert(week);alert(holiday);alert(fund);
    //alert(advance);alert(late);alert(absent);alert(leave);
    //alert(eba);alert(dda);
    var waa = ((basic/26)*week);
    var haa = (((basic/26)*holiday)*1.5);
    var ala = (((basic/26)*leave)*1.5);
    
    var ta = +salary + +waa + +haa + +eba;
    var tp = +fund + +advance + +late + +absent + +ala + +dda;
    var tPrice = ta-tp;
    
    $('#payment_'+id).val(parseFloat(tPrice).toFixed(2));
  }
</script>

    <script type="text/javascript">
      $('#select-all').click(function(event){   
        if(this.checked){
          $(':checkbox').each(function(){
            this.checked = true;                        
            });
          }
        else
          {
          $(':checkbox').each(function(){
            this.checked = false;                       
            });
          }
        });
    </script>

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
      $(document).ready(function(){
        $('#empdata').DataTable({
          "scrollX": true
          });
        });
    </script>