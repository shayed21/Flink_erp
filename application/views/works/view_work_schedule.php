<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Work Schedule</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Work Schedule</li>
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
                <h3 class="card-title">Work Schedule Information</h3>
              </div>

              <div class="card-body">
                <div id="print" >
                  <div class="col-sm-12 col-md-12 col-12" >
                    <div class="row" >
                      <div class="col-sm-3 col-md-3 col-3">
                      </div>
                      <div class="col-sm-6 col-md-6 col-6 text-center" >
                        <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height: auto; width: 100%;">
                      </div>
                    </div>
                    <hr style="border: 1px solid black;">

                    <div class="row" >
                      <div class="col-md-6 col-sm-6 col-6">
                        <h5>Title : <?php echo $voucher['wsTitle']; ?></h5>
                      </div>
                      <div class="col-md-6 col-sm-6 col-6 text-right">
                        <h5>Date : <?php echo date('d-m-Y',strtotime($voucher['wsDate'])); ?></h5>
                      </div>                
                    </div>
                    
                    <div class="row" >
                      <div class="col-md-12 col-sm-12 col-12">
                        <table class="table table-bordered table-striped">
                          <thead>
                            <tr>
                              <th>#SN</th>
                              <th>Particulars</th>
                              <th>Printing Quantity</th>
                              <th>Paper Quantity</th>
                              <th>Paper Press Date</th>
                              <th>Press Name</th>
                              <th>Printing End Date</th>
                              <th>Forma Date</th>
                              <th>Bainding Name</th>
                              <th>Delivery Date</th>
                              <th>Receive Quantity</th>
                              <th>Left Quantity</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $i = 0;
                            foreach($pvoucher as $value){
                            $i++;
                            ?>
                            <tr>
                              <td><?php echo $i; ?></td>
                              <td><?php echo $value['wDetails']; ?></td>
                              <td><?php echo $value['pQuantity']; ?></td>
                              <td><?php echo $value['kQuantity']; ?></td>
                              <td><?php if($value['psDate']){ echo date('d-m-Y',strtotime($value['psDate'])); } ?></td>
                              <td><?php echo $value['psName']; ?></td>
                              <td><?php if($value['peDate']){ echo date('d-m-Y',strtotime($value['peDate'])); } ?></td>
                              <td><?php if($value['fsDate']){ echo date('d-m-Y',strtotime($value['fsDate'])); } ?></td>
                              <td><?php echo $value['bfName']; ?></td>
                              <td><?php if($value['rdDate']){ echo date('d-m-Y',strtotime($value['rdDate'])); } ?></td>
                              <td><?php echo $value['rQuantity']; ?></td>
                              <td><?php echo $value['lQuantity']; ?></td>
                            </tr>
                            <?php } ?>
                          </tbody>
                        </table>
                      </div>     
                      
                      <div class="col-md-12 col-12" style="text-align: center; margin-top: 50px;">
                        <div class="row">
                          <div class="col-md-3 col-sm-3 col-3">
                            <p style="text-decoration:underline;"><h5><b>Director</b></h5></p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                         
                            <p style="text-decoration:underline;"><h5><b>Group Director</b></h5></p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                         
                            <p style="text-decoration:underline;"><h5><b>General Manager (B D)</b></h5></p>
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                        
                            <p style="text-decoration:underline;"><h5><b>Signature</b></h5></p>
                          </div>
                          <br><br><br><br>
                
                          <div class="col-md-12 col-sm-12 col-12" style="text-align:center;">                          
                            <p style="text-decoration:underline;"><h5><b>Hon'ble MD Sir</b></h5></p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group col-md-12 col-sm-12 col-12" style="text-align: center; margin-top: 20px">
                  <a href="javascript:void(0)" onclick="printDiv('print')" class="btn btn-primary"><i class="fa fa-print"></i> Print</a>
                  <a href="<?php echo site_url() ?>Workschedule" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
                </div>  
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>
    

    