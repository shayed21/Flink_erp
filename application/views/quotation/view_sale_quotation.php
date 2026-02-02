<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Quotation</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Quotation</li>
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
                <h3 class="card-title">Quotation Information</h3>
              </div>

              <div class="card-body">
                <div class="invoice p-3 mb-3">
                  <div id="print">
                    <div class="row">
                      <div class="col-md-6 col-sm-6 col-12">
                        <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height: auto; width: 100%; margin-top: 30px;"><?php } ?>
                      </div>
                      <div class="col-md-6 col-sm-6 col-12 text-right">
                        <h5>
                          <b><?php if($company){ ?><?php echo $company->com_name; ?><?php } ?><br>
                          <?php if($company){ ?><?php echo $company->com_address; ?><?php } ?><br>
                          <?php if($company){ ?><?php echo $company->com_email; ?><?php } ?><br>
                          Contact No : <?php if($company){ ?><?php echo $company->com_mobile; ?><?php } ?><br></b>
                        </h5>
                      </div>
                    </div>
                    <hr>
                    <?php
                      if($quotation['custType'] == 'G')
                        {
                        $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$quotation['custid'])->get()->row();
                        if($subaccount)
                          {
                          $pname = $subaccount->caType;
                          }
                        else
                          {
                          $pname = 'N/A';
                          }
                        }
                      else if($quotation['custType'] == 'L')
                        {
                        $chaccount = $this->db->select("cadetails")->FROM('child_atype')->where('caid',$quotation['custid'])->get()->row();
                        if($chaccount)
                          {
                          $pname = $chaccount->cadetails;
                          }
                        else
                          {
                          $pname = 'N/A';
                          }
                        }
                      else
                        {
                        $pname = 'N/A';
                        }
                      ?>
                    <div class="row invoice-info">
                      <div class="col-sm-4 col-4 invoice-col">
                        <table class="table table-bordered">
                          <tr>
                            <td><h5><b>Party Name : </b></h5></td>
                            <td><h5><b><?php echo $pname; ?></b></h5></td>
                          </tr>
                          <tr>
                            <td><h5><b>Quotation No. : </b></h5></td>
                            <td><h5><b><?php echo $quotation['sqCode']; ?></b></h5></td>
                          </tr>
                          <tr>
                            <td><h5><b>Quotation Date : </b></h5></td>
                            <td><h5><b><?php echo date('d-m-Y', strtotime($quotation['sqDate'])); ?></b></h5></td>
                          </tr>
                        </table>
                      </div>
                    </div>
                    
                    <div class="row">
                      <div class="col-sm-12 col-md-12 col-12">
                        <h3 style="text-align: center;"><b>Quotation Invoice</b></h3>
                      </div>
                      <div class="col-md-12 col-sm-12 col-12">
                        <table class="table table-bordered">
                          <thead class="btn-default">
                            <tr>
                              <th style="width: 5%;"><h5><b>#SN.</b></h5></th>
                              <th><h5><b>Product</b></h5></th>
                              <th><h5><b>Quantity</b></h5></th>      
                              <th><h5><b>Unit Price</b></h5></th>
                              <th><h5><b>Total Price</b></h5></th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $j = 0;
                            foreach($squotation as $value){
                            $j++;
                            ?>
                            <tr>
                              <td><h5><b><?php echo $j; ?></b></h5></td>
                              <td><h5><b><?php echo $value['pName']; ?></b></h5></td>
                              <td><h5><b><?php echo $value['quantity']; ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['sprice'], 2); ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['tprice'], 2); ?></b></h5></td>
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="4" align="right" ><h5><b>Total Amount</b></h5></td>
                              <td><h5><b><?php echo number_format($quotation['tAmount'], 2); ?></b></h5></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                        
                    <div class="row">
                      <div class="col-md-12 col-sm-12 col-12">
                        <div class="form-group col-md-12 col-sm-12 col-12">
                          <h5><b>Note / Remarks</b></h5>
                        </div>
                        <div class="form-group col-md-12 col-sm-12 col-xs-12">
                          <h5><b><?php echo $quotation['note']; ?></b></h5>
                        </div>
                      </div>
                    </div>
                        
                    <div class="col-md-12 col-sm-12 col-12" style="text-align: center;">
                      <div class="col-md-12 col-12" style="text-align: center;">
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
                  <div class="form-group col-md-12" style="text-align: center;margin-top: 20px">
                    <a href="javascript:void(0)" onclick="printDiv('print')" class="btn btn-primary"><i class="fa fa-print"> </i> Print</a>
                    <a href="<?php echo site_url('SQuotation') ?>" class="btn btn-danger" ><i class="fas fa-arrow-left"></i> Back</a>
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
