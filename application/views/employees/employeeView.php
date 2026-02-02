<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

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
                    <?php if($company){ ?>
                    <div class="row" style="margin-right: 5px;">
                      <div class="col-md-12 col-sm-12 col-12" style="text-align: center">
                        <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height: 60px; width: auto;" ><?php } ?>
                      </div>
                    </div><hr>
                    <?php } ?>
                    </div>
                    <br>
                    <table class="table table-bordered table-striped">
                      <tr>
                        <td><h5><b>Name</b></h5></td>
                        <td><h5><b><?php echo $employee['empName'];?></b></h5></td>
                        <td colspan="2" rowspan="3" class="text-center" style="width:10px;">
                          <?php if($employee['photo']) { ?>
                          <img src="<?php echo base_url().'/upload/employee/'.$employee['photo']; ?>" style="height: 2.1in; width: auto;" alt="<?= $employee['empName'] ?>">
                          <?php } else { ?>
                          <img src="<?php echo base_url().'/assets/dist/img/kkml.png'; ?>" style="height: 2.1in; width: auto;" alt="<?= $employee['empName'] ?>">
                          <?php } ?>
                        </td>
                      </tr>
                      <tr>
                        <td><h5><b>Contact No.:</b></h5></td>
                        <td><h5><b><?php echo $employee['phone'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Email:</b></h5></td>
                        <td><h5><b><?php echo $employee['email'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Present Address:</b></h5></td>
                        <td colspan="3"><h5><b><?php echo $employee['empaddress'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Permanent Address:</b></h5></td>
                        <td colspan="3"><h5><b><?php echo $employee['pAddress'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Department:</b></h5></td>
                        <td><h5><b><?php echo $employee['dept_name'];?></b></h5></td>
                        <td><h5><b>Employee Type</b></h5></td>
                        <td><h5><b><?php if($employee['empType']==1){echo "Permanent";} else if($employee['empType']==2){echo "Contractual";}
                        else if($employee['empType']==3){echo "Daily Basis";}
                        ;?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Designation:</b></h5></td>
                        <td><h5><b><?php echo $employee['dsName'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>NID:</b></h5></td>
                        <td><h5><b><?php echo $employee['nid'];?></b></h5></td>
                        <td><h5><b>Birth ID</b></h5></td>
                        <td><h5><b><?php echo $employee['bid'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Blood:</b></h5></td>
                        <td><h5><b><?php echo $employee['blood'];?></b></h5></td>
                        <td><h5><b>Marital Status</b></h5></td>
                        <td><h5><b><?php if($employee['mStatus']==1){echo "Married";} else if($employee['mStatus']==2){echo "Unmarried";}
                        else if($employee['mStatus']==3){echo "Widow";} else if($employee['mStatus']==4){echo "Others";}
                        ;?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Academic:</b></h5></td>
                        <td colspan="3"><h5><b><?php echo $employee['aStatus'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Experience:</b></h5></td>
                        <td><h5><b><?php echo $employee['experience'];?></b></h5></td>
                        <td><h5><b>Gender</b></h5></td>
                        <td><h5><b><?php if($employee['gender']==1){echo "Male";} else if($employee['gender']==2){echo "Female";}
                        else if($employee['gender']==3){echo "Other";} ?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Father's Name:</b></h5></td>
                        <td colspan="3"><h5><b><?php echo $employee['fName'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Father's NID:</b></h5></td>
                        <td><h5><b><?php echo $employee['fNid'];?></b></h5></td>
                        <td><h5><b>Father's Mobile</b></h5></td>
                        <td><h5><b><?php echo $employee['fPhone'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Mother's Name:</b></h5></td>
                        <td colspan="3"><h5><b><?php echo $employee['mName'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Mother's NID:</b></h5></td>
                        <td><h5><b><?php echo $employee['mNid'];?></b></h5></td>
                        <td><h5><b>Mother's Mobile</b></h5></td>
                        <td><h5><b><?php echo $employee['mPhone'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Spouse's Name:</b></h5></td>
                        <td><h5><b><?php echo $employee['sName'];?></b></h5></td>
                        <td><h5><b>No. of Child</b></h5></td>
                        <td><h5><b><?php echo $employee['childNo'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Spouse's NID:</b></h5></td>
                        <td><h5><b><?php echo $employee['sNid'];?></b></h5></td>
                        <td><h5><b>Spouse's Mobile</b></h5></td>
                        <td><h5><b><?php echo $employee['sPhone'];?></b></h5></td>
                      </tr>
                      <tr>
                        <td><h5><b>Joining Date:</b></h5></td>
                        <td><h5><b><?php echo $employee['joiningDate'];?></b></h5></td>
                        <td><h5><b>Salary</b></h5></td>
                        <td><h5><b><?php echo $employee['salary'];?></b></h5></td>
                      </tr>
                      <tr class="no-print">
                        <td colspan="2"><h5><b>NOC</b></h5></td>
                        <td colspan="2"><a href="<?php echo base_url().'/upload/employee/'.$employee['noc']; ?>" download><?php echo $employee['noc'];?></a></td>
                      </tr>
                      <tr class="no-print">
                        <td colspan="2"><h5><b>Chairman/Commissioner Certificate</b></h5></td>
                        <td colspan="2">
                          <a href="<?php echo base_url().'/upload/employee/'.$employee['cCertificate']; ?>" download ><?php echo $employee['cCertificate'];?></a>
                        </td>
                      </tr>
                      <tr class="no-print">
                        <td colspan="2"><h5><b>Documents</b></h5></td>
                        <td colspan="2"><a href="<?php echo base_url().'/upload/employee/'.$employee['documents']; ?>" download><?php echo $employee['documents'];?></a></td>
                      </tr>
                    </table>
                    
                    <div class="col-md-12 col-sm-12 col-12" style="text-align: center;">
                        <div class="row">
                          <div class="col-md-6 col-sm-6 col-6">                        
                            <p><h5 style="text-decoration:underline;" ><b>Hr Admin</b></h5></p>
                          </div>
                          <div class="col-md-6 col-sm-6 col-6">
                            <p><h5 style="text-decoration:underline;" ><b>Prepared By</b></h5></p>
                          </div>
                          
                        </div>
                    </div>
                  </div><br>
                  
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