<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
<style>
   /*.print-only {*/
   /*    display : none;*/
   /* }*/
    
   /* @media print {*/
   /*   .print-only {*/
   /*     position: fixed;*/
   /*     top: 0;*/
   /*     left: 0;*/
   /*     width: 100%;*/
   /*     z-index: 9999;*/
   /*   }*/
   /* }*/
   td{
       vertical-align: middle !important;
   }
</style>

<div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Employee Information</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Staff / Employee</li>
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
                <h3 class="card-title">Employee Information</h3>
              </div>

              <div class="card-body">
                  
                <div class="row" id="print">
                    <div id="header" style="display: none;">
                      <div>
                        <?php if($company){ ?>
                            <div  class="row">
                              <div class="col-sm-6 col-md-6 col-6" style="margin-top: 25px;" >
                                <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height:100px; width:auto;">
                              </div>
                              <div class="col-sm-6 col-md-6 col-6 text-right">
                                <div class="col-sm-12 col-md-12 col-xs-12">
                                  <h3><b><?php echo $company->com_name; ?></b></h3>
                                </div>
                                <div class="col-sm-12 col-md-12 col-12">
                                  Address&nbsp;:&nbsp;<?php echo $company->com_address; ?>
                                </div>
                                <div class="col-sm-12 col-md-12 col-12">
                                  Email&nbsp;&nbsp;&nbsp;<?php echo $company->com_email; ?>
                                </div>
                                <div class="col-sm-12 col-md-12 col-12">
                                  Mobile&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<?php echo $company->com_mobile; ?>
                                </div>
                              </div>
                            </div>
                            <?php } ?>
                      </div>
                    </div>
                    <hr>
                    <br>
                    <table class="table table-bordered">
                        <tr>
                            <td><b>Name</b></td>
                            <td><?php echo $employee['empName'];?></td>
                            <td colspan="2" rowspan="3" class="text-center" style="width:10px;"><br>
                            <?php if($employee['img']) { ?>
                                <img src="<?php echo base_url().'/upload/employee/'.$employee['img']; ?>" style="height: 100px; width: 100px;">
                            <?php } else { ?>
                                <img src="<?php echo base_url().'/upload/employee/demo.jpg'; ?>" style="height: 100px; width: 100px;">
                            <?php } ?>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Contact No.:</b></td>
                            <td colspan="3"><?php echo $employee['empMobile'];?></td>
                        </tr>
                        <tr>
                            <td><b>Email:</b></td>
                            <td colspan="3"><?php echo $employee['empEmail'];?></td>
                        </tr>
                        <tr>
                            <td><b>Present Address:</b></td>
                            <td colspan="3"><?php echo $employee['empAddress'];?></td>
                        </tr>
                        <tr>
                            <td><b>Department:</b></td>
                            <td colspan="3"><?php echo $employee['dptName'];?></td>
                            
                        </tr>
                    </table>
                    <div class="col-sm-12 col-md-12 col-12 text-center">
                        <h4><b>Attachments</b></h4>
                    </div>
                </div>
                <br>
                 <div class="row no-print" >
                      <div class="col-12" style="text-align: center;">
                        <a href="javascript:void(0)" class="btn btn-primary" onclick="printDiv('print')" ><i class="fas fa-print"></i> Print</a>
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