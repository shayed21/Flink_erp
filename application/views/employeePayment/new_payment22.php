<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Employee Payments</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Employee Payments</li>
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
                <h3 class="card-title">Employee Payment Information</h3>
              </div>

              <div class="card-body">
                <form action="<?php echo base_url('Employee_payment/save_employee_payment'); ?>" method="POST">
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-xs-12">
                      <label>Select Month *</label>
                      <select class="form-control" name="month" id="month" required >
                        <option value="">Select One</option>
                        <option value="1">January</option>
                        <option value="2">February</option>
                        <option value="3">March</option>
                        <option value="4">April</option>
                        <option value="5">May</option>
                        <option value="6">June</option>
                        <option value="7">July</option>
                        <option value="8">August</option>
                        <option value="9">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-xs-12">
                      <label>Select Year *</label>
                      <select class="form-control" name="year" id="year" required >
                        <?php $d = date("Y"); ?>
                        <option value="">Select One</option>
                        <?php for ($x = 2020; $x <= $d; $x++) { ?>
                        <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-xs-12">
                      <label>Select Employee *</label>
                      <select class="form-control" name="employee" id="employee" required >
                        <option value="">Select One</option>
                        <?php foreach($employees as $value){ ?>
                        <option value="<?php echo $value['empid']; ?>"><?php echo $value['empName'].' ( '.$value['empCode'].' )'; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-6 col-xs-12">
                      <label>Salary *</label>                        
                      <input type="text" class="form-control" name="salary" id="salary" placeholder="Amount" required readonly >
                    </div>
                    <div class="form-group col-md-4 col-sm-6 col-xs-12">
                      <label>Festival Bonus</label>                        
                      <input type="text" class="form-control" name="fBonus" id="fBonus" onkeyup="calculate_payment()" placeholder="Amount"  >
                    </div>
                    <div class="form-group col-md-4 col-sm-6 col-xs-12">
                      <label>Performance Bonus</label>                        
                      <input type="text" class="form-control" name="pBonus" id="pBonus" onkeyup="calculate_payment()" placeholder="Amount"  >
                    </div>
                    <div class="form-group col-md-4 col-sm-6 col-xs-12">
                      <label>Leave Payment</label>                        
                      <input type="text" class="form-control" name="lPayment" id="lPayment" onkeyup="calculate_payment()" placeholder="Amount"  >
                    </div>
                    <div class="form-group col-md-4 col-sm-6 col-xs-12">
                      <label>Overtime Payment</label>                        
                      <input type="text" class="form-control" name="oPayment" id="oPayment" onkeyup="calculate_payment()" placeholder="Amount"  >
                    </div>
                    <div class="form-group col-md-4 col-sm-6 col-xs-12">
                      <label>Payment Amount *</label>                        
                      <input type="text" class="form-control" name="tAmount" id="tAmount" placeholder="Amount" required readonly >
                    </div>
                    <div class="form-group col-md-4 col-sm-6 col-xs-12">
                      <label>Note</label>                        
                      <input type="text" class="form-control" name="notes" placeholder="if have any Note" >
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-xs-12" style="margin-top:20px; text-align: center;" >
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save" ></i> Submit</button>
                    <a href="<?php echo site_url('empPayment')?>" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i> Back</a>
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
          $('#employee').change(function(){
            var url = "<?php echo base_url(); ?>Employee_payment/get_emp_salary_data";
            var id = $('#employee').val();
            var id2 = $('#month').val();
            var id3 = $('#year').val();
              //alert(id);alert(id2);
            $.ajax({
              method: "POST",
              url     : url,
              dataType: 'json',
              data    : {'id':id,'id2':id2,'id3':id3},
              success:function(data){ 
                //alert(data);
                var HTML = data["salary"];
                
                $("#salary").val(HTML);
                $("#tAmount").val(HTML);
                },
              error:function(data){
              alert('error');
              }
            });
          });
        });
    </script>
    
    <script type="text/javascript">
      function calculate_payment()
        {
        var salary = $('#salary').val();
        var fb = $('#fBonus').val();
            //alert(total); alert(tsa);
        if(fb)
          {
          var fba = fb;
          }
        else
          {
          var fba = 0;
          }
        var pb = $('#pBonus').val();
            //alert(total); alert(tsa);
        if(pb)
          {
          var pba = pb;
          }
        else
          {
          var pba = 0;
          }
        
        var lp = $('#lPayment').val();
            //alert(total); alert(tsa);
        if(lp)
          {
          var lpa = lp;
          }
        else
          {
          var lpa = 0;
          }
        var op = $('#oPayment').val();
            //alert(total); alert(tsa);
        if(op)
          {
          var opa = op;
          }
        else
          {
          var opa = 0;
          }
          
        var tpa = ((+salary + +fba + +pba + +opa)-lpa);
        
        $('#tAmount').val(parseFloat(tpa).toFixed(2));
        }
    </script>
