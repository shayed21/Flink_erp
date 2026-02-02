<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Finish Goods Delivery</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Finish Goods Delivery</li>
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
                <h3 class="card-title">Finish Goods Delivery Information</h3>
              </div>

              <div class="card-body">
                <div class="invoice p-3 mb-3">
                  <div id="print">
                    <div class="row">
                      <div class="col-12">
                        <h4>
                          <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height:50px; width:auto;"><?php } ?>
                        </h4>
                      </div>
                    </div>
                    <div class="row invoice-info">
                      <div class="col-sm-4 col-4 invoice-col">
                        <h5><b>From
                        <address>
                          Address : <?php if($company){ ?><?php echo $company->com_address; ?><?php } ?><br>
                          Mobile : <?php if($company){ ?><?php echo $company->com_mobile; ?><?php } ?><br>
                          Email : <?php if($company){ ?><?php echo $company->com_email; ?><?php } ?><br>
                        </address></b></h5>
                      </div>
                      <div class="col-sm-4 col-4 invoice-col">
                        <h5><b>To
                        <address>
                          Employee : <?php echo $prints['name']; ?><br>
                          Mobile : <?php echo $prints['mobile']; ?><br>
                        </address></b></h5>
                      </div>
                      <div class="col-sm-4 col-4 invoice-col">
                        <h5><b>Req. No. # <?php echo $prints['rInvoice']; ?></b></h5>
                        <h5><b>Date : <?php echo date('d-m-Y', strtotime($prints['dDate'])); ?></b></h5>
                        <!--<b>Reference # <?php echo $prints['reference']; ?></b><br>-->
                      </div>
                      <div class="col-sm-12 col-md-12 col-12">
                        <h3 style="text-align:center;"><b>Finish Goods Delivery</b></h3>
                      </div>
                    </div><br>

                    <div class="row">
                      <div class="col-12 table-responsive">
                        <table class="table table-bordered table-striped">
                          <thead>
                            <tr>
                              <th><h5><b>SN</b></h5></th>
                              <th><h5><b>Product</b></h5></th>
                              <th><h5><b>Req. Quantity</b></h5></th>
                              <th><h5><b>Dev. Quantity</b></h5></th>
                              <th><h5><b>Unit</b></h5></th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $i = 0;
                            $tq = 0;
                            $tdq = 0;
                            foreach ($dproduct as $value){
                            $i++;
                            $mp = $this->db->select('SUM(pquotation_product.quantity) as total,pquotation.pqCode')
                                      ->from('pquotation_product')
                                      ->join('pquotation','pquotation.pqid = pquotation_product.pqid','left')
                                      ->where('pid',$value['pid'])
                                      ->where('pqCode',$value['rInvoice'])
                                      ->get()
                                      ->row();
                            if($mp)
                              {
                              $tdqnt = $mp->total;
                              }
                            else
                              {
                              $tdqnt = 0;
                              }
                            ?>
                            <tr>
                              <td><h5><b><?php echo $i; ?></b></h5></td>
                              <td><h5><b><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></b></h5></td>
                              <td><h5><b><?php echo round($tdqnt); $tdq += $tdqnt;  ?></b></h5></td>
                              <td><h5><b><?php echo round($value['quantity']); $tq += $value['quantity']; ?></b></h5></td>
                              <td><h5><b><?php echo $value['untName']; ?></b></h5></td>   
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="2" align="right"><h5><b>Total </b></h5></td>
                              <td><h5><b><?php echo $tdq; ?></b></h5></td>
                              <td><h5><b><?php echo $tq; ?></b></h5></td>
                              <td></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    
                    <div class="row">
                      <p class="lead"><h5><b>Note / Remarks&nbsp;:&nbsp;</b></h5></p>
                      <p class="lead"><h5><b><?php echo $prints['notes']; ?></b></h5></p>
                    </div>

                    <div class="row">
                      <div class="col-md-12 col-12" >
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
                  
                  <div class="row no-print" >
                    <div class="col-12" style="text-align: center;">
                      <a href="javascript:void(0)" class="btn btn-primary" onclick="printDiv('print')" ><i class="fas fa-print"></i> Print</a>
                      <a href="<?php echo site_url('finish_delivery') ?>" class="btn btn-danger" ><i class="fas fa-arrow-left"></i> Back</a>
                    </div>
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
    