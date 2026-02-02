<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Salary Structure Setup</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Salary Structure Setup</li>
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
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Salary Structure Infromation</h3>
              </div>
              <div class="card-body">
              <form method="POST" action="<?php echo site_url("Hradmin/save_salary_structure") ?>" onsubmit="updateChart(); return true;">
                <div class="row">
                <div class="col-md-7 col-sm-7 col-7">
                  <div id="chart-data">
                  <div class="row">
                    <div class="col-md-3 col-sm-3 col-3 text-right">
                      <label>Basic Salary %</label>
                    </div>
                    <div class="col-md-3 col-sm-3 col-3">
                      <input type="text" class="form-control" name="basic" id="basic" value="<?php if($sstructure){echo $sstructure['basic']; }?>" placeholder="Basic Salary %" required >
                    </div>
                    
                    <div class="col-md-3 col-sm-3 col-3">
                      <input type="text" class="form-control" name="remain" id="remain" required>
                    </div>
                  </div></br>
                  <div class="row">
                    <div class="col-md-4 col-sm-4 col-4 text-right">
                      <label>House Rent %</label>
                    </div>
                    <div class="col-md-4 col-sm-4 col-4">
                      <input type="text" class="form-control" name="hrent" id="hrent" value="<?php if($sstructure){echo $sstructure['hrent']; }?>" placeholder="House Rent %" required >
                    </div>
                  </div></br>
                  <div class="row">
                    <div class="col-md-4 col-sm-4 col-4 text-right">
                      <label>Medical %</label>
                    </div>
                    <div class="col-md-4 col-sm-4 col-4">
                      <input type="text" class="form-control" name="medical" id="medical" value="<?php if($sstructure){echo $sstructure['medical']; }?>" placeholder="Medical %" required >
                    </div>
                  </div></br>
                  <div class="row">
                    <div class="col-md-4 col-sm-4 col-4 text-right">
                      <label>Transport %</label>
                    </div>
                    <div class="col-md-4 col-sm-4 col-4">
                      <input type="text" class="form-control" name="transport" id="transport" value="<?php if($sstructure){echo $sstructure['transport']; }?>" placeholder="Transport %" required >
                    </div>
                  </div>
                </div>
                </div>
                <div class="col-md-5 col-sm-5 col-5" style="padding-right: 30px;">
                     <h4 style="color: blue;"><b>Leaves</b></h4> 
                     <hr>
                     <div class="row">
                        <div class="col-md-6 col-sm-6 col-6">
                          <label>Casual Leave (CL)</label>
                        </div>
                        <div class="col-md-6 col-sm-6 col-6">
                          <input type="text" class="form-control" name="cl" id="cl" value="<?php if($sstructure){echo $sstructure['cl']; }?>" placeholder="CL" required >
                        </div>
                      </div></br>
                      <!--<div class="row">-->
                      <!--  <div class="col-md-6 col-sm-6 col-6">-->
                      <!--    <label>Earned Leave (EL)</label>-->
                      <!--  </div>-->
                      <!--  <div class="col-md-6 col-sm-6 col-6">-->
                      <!--    <input type="text" class="form-control" name="el" id="el" value="<?php if($sstructure){echo $sstructure['el']; }?>" placeholder="EL" required >-->
                      <!--  </div>-->
                      <!--</div></br>-->
                      <div class="row">
                        <div class="col-md-6 col-sm-6 col-6">
                          <label>Medical Leave (ML)</label>
                        </div>
                        <div class="col-md-6 col-sm-6 col-6">
                          <input type="text" class="form-control" name="ml" id="ml" value="<?php if($sstructure){echo $sstructure['ml']; }?>" placeholder="ML" required >
                        </div>
                      </div>
                </div>
                </div>
                <div class="form-group col-md-12 col-sm-12 col-12 text-center"  >
                  <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
                </div>
                </form>
                <div class="row">
                    <div class="col-md-4 col-sm-4 col-4 ">
                      
                    </div>
                    <div class="col-md-4 col-sm-4 col-4 ">
                       <canvas id="salary-chart"></canvas>
                    </div>
                    <div class="col-md-4 col-sm-4 col-4 ">
                      
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>
<script>
  $(document).ready(function() {
    // Get the values of basic, house, medical and transport input fields
    var basic = $('#basic');
    var house = $('#hrent');
    var medical = $('#medical');
    var transport = $('#transport');
    var remain = $('#remain');

    // Calculate the total percentage
    var total = parseFloat(basic.val()) + parseFloat(house.val()) + parseFloat(medical.val()) + parseFloat(transport.val());

    // Set the initial value of the "Remaining %" input field
    remain.val(100 - total);

    // Add a keyup event listener to all input fields
    basic.add(house).add(medical).add(transport).on('keyup', function() {
      // Calculate the new total percentage
      total = parseFloat(basic.val()) + parseFloat(house.val()) + parseFloat(medical.val()) + parseFloat(transport.val());

      // Update the value of the "Remaining %" input field
    remain.val('Remaining: ' + (100 - total) + '%');
    });
  });
</script>
<script>
// Get the values from the form fields
var basic = document.getElementById('basic').value;
var hrent = document.getElementById('hrent').value;
var medical = document.getElementById('medical').value;
var transport = document.getElementById('transport').value;

// Create the data array for the chart
var data = [
  {
    label: 'Basic Salary',
    value: basic,
    color: '#EA8FEA'
  },
  {
    label: 'House Rent',
    value: hrent,
    color: '#95BDFF'
  },
  {
    label: 'Medical',
    value: medical,
    color: '#FEDEFF'
  },
  {
    label: 'Transport',
    value: transport,
    color: '#B9F3E4'
  }
];

// Create the chart
new Chart(document.getElementById("salary-chart"), {
  type: 'pie',
  data: {
    labels: data.map(function(d) { return d.label; }),
    datasets: [
      {
        data: data.map(function(d) { return d.value; }),
        backgroundColor: data.map(function(d) { return d.color; })
      }
    ]
  },
  options: {
    title: {
      display: true,
      text: 'Salary Breakdown'
    }
  }
});
</script>

