<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Payment Voucher</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Voucher</li>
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
                <h3 class="card-title">Payment Voucher Information</h3>
              </div>

              <div class="card-body">
                <div id="print">
                  <div class="col-sm-12 col-md-12 col-12">
                    <?php if($company){ ?>
                    <div class="row" style="margin-right: 5px;">
                      <div class="col-md-12 col-sm-12 col-12" style="text-align: center">
                        <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height: 60px; width: auto;" ><?php } ?>
                        <h5><b><?php if($company){ ?><?php echo $company->com_address; ?><?php } ?></b></h5>
                        <h5><b><i class="fa fa-envelope"></i> <?php if($company){ ?><?php echo $company->com_email; ?><?php } ?>, <i class="fa fa-phone" style="transform: rotate(90deg);" ></i> <?php if($company){ ?><?php echo $company->com_mobile; ?><?php } ?></b></h5>
                        <h5><b><i class="fa fa-globe"></i> <?php if($company){ ?><?php echo $company->com_web; ?><?php } ?></b></h5>
                      </div>
                    </div><hr>
                    <?php } ?>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <div style="text-align: center;"><h3><b><?php echo 'Payment Voucher'; ?></b></h3></div>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <div class="row" style="margin-bottom: 5px;">
                        <div class="col-md-6 col-sm-6 col-6">
                          <h5><b>Voucher No.&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo $voucher['vuCode']; ?></b></h5>
                        </div>
                        <div class="col-md-6 col-sm-6 col-6 text-right">
                          <h5><b>Date&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo date('d-m-Y',strtotime($voucher['vuDate'])); ?></b></h5>
                        </div>
                      </div>
                      
                      <div class="col-md-12 col-sm-12 col-12">
                        <table class="table table-bordered table-striped">
                          <thead>
                            <tr>
                              <th style="width: 5%;"><h5><b>#SN.</b></h5></th>
                              <th><h5><b>Debit / Credit</b></h5></th>
                              <th><h5><b>Particulars</b></h5></th>
                              <th style="width: 10%;"><h5><b>Debit</b></h5></th>
                              <th style="width: 10%;"><h5><b>Credit</b></h5></th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $i = 0;
                            foreach ($pvoucher as $value) {
                            $i++;
                            
                            if($value['catype'] == 'L')
                              {
                              $account = $this->db->select("cadetails")
                                            ->FROM('child_atype')
                                            ->WHERE('caid',$value['caid'])
                                            ->get()
                                            ->row();
                              $actype = $account->cadetails;
                              }
                            else if($value['catype'] == 'G')
                              {
                              $account = $this->db->select("caType")
                                            ->FROM('sub_atype')
                                            ->WHERE('satid',$value['caid'])
                                            ->get()
                                            ->row();
                              $actype = $account->caType;
                              }
                            else if($value['catype'] == 'M')
                              {
                              $account = $this->db->select("scaType")
                                            ->FROM('major_atype')
                                            ->WHERE('matid',$value['caid'])
                                            ->get()
                                            ->row();
                              $actype = $account->scaType;
                              }
                            else
                              {
                              $actype = 'N/A';
                              }
                            ?>
                            <tr>
                              <td><h5><b><?php echo $i; ?></b></h5></td>
                              <td>
                                <h5><b><?php if($value['vptype'] == 1){ ?>
                                <?php echo 'Debit'; ?>
                                <?php } else{ ?>
                                <?php echo 'Credit'; ?>
                                <?php } ?></b></h5>
                              </td>
                              <td><h5><b><?php echo $value['cadetails']; ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['dAmount'], 2); ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['cAmount'], 2); ?></b></h5></td>
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="3" align="right" ><h5><b>Total Amount</b></h5></td>
                              <td><h5><b><?php echo number_format($voucher['tdAmount'], 2); ?></b></h5></td>
                              <td><h5><b><?php echo number_format($voucher['tcAmount'], 2); ?></b></h5></td>
                            </tr>
                          </tbody>
                          <tbody>
                            <tr style="text-align: center;">
                              <?php $twa = round(abs($voucher['tdAmount'])); ?>
                              <?php $tcwa = round(abs($voucher['tcAmount'])); ?>
                              <td colspan="5"><h5><b>( In Words&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo convertNumber($twa); ?> )</b></h5></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                      </div><br>
                      <div class="col-md-12 col-sm-12 col-12">
                        <h5><b>Notes&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo $voucher['notes']; ?></b></h5>
                      </div>
                    </div><br>

                    <div class="col-md-12 col-sm-12 col-12" style="text-align: center;">
                        <div class="row">
                          <div class="col-md-4 col-sm-4 col-4">
                            <p><h5 style="text-decoration:underline;" ><b>Authorised By</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-4 col-4">                         
                            <p><h5  style="text-decoration:underline;" ><b>Accounts</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-4 col-4">                        
                            <p><h5  style="text-decoration:underline;" ><b>Signature</b></h5></p>
                          </div>
                          <br>
                        </div>
                    </div>
                  </div>
                </div>

                <div class="form-group col-md-12 col-sm-12 col-12" style="text-align: center; margin-top: 20px">
                  <a href="javascript:void(0)" onclick="printDiv('print')" class="btn btn-primary"><i class="fa fa-print"></i> Print</a>
                  <a href="<?php echo site_url('pVoucher') ?>" class="btn btn-danger" ><i class="fa fa-arrow-left"></i> Back</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>

    <?php
      function convertNumber($number){
        $words = array(
          '0'=> '' ,'1'=> 'one' ,'2'=> 'two' ,'3' => 'three','4' => 'four','5' => 'five','6' => 'six','7' => 'seven','8' => 'eight','9' => 'nine','10' => 'ten','11' => 'eleven','12' => 'twelve','13' => 'thirteen','14' => 'fouteen','15' => 'fifteen','16' => 'sixteen','17' => 'seventeen','18' => 'eighteen','19' => 'nineteen','20' => 'twenty','30' => 'thirty','40' => 'fourty','50' => 'fifty','60' => 'sixty','70' => 'seventy','80' => 'eighty','90' => 'ninty');
    
        $number_length = strlen($number);

        $number_array = array(0,0,0,0,0,0,0,0,0);        
        $received_number_array = array();
    
        for($i=0;$i<$number_length;$i++)
          {    
          $received_number_array[$i] = substr($number,$i,1);    
          }
        
        for($i=9-$number_length,$j=0;$i<9;$i++,$j++)
          { 
          $number_array[$i] = $received_number_array[$j]; 
          }
        $number_to_words_string = "";

        for($i=0,$j=1;$i<9;$i++,$j++)
          {
          if($i==0 || $i==2 || $i==4 || $i==7)
            {
            if($number_array[$j]==0 || $number_array[$i] == "1")
              {
              $number_array[$j] = intval($number_array[$i])*10+$number_array[$j];
              $number_array[$i] = 0;
              }
            }
          }
        $value = "";
        for($i=0;$i<9;$i++)
          {
          if($i==0 || $i==2 || $i==4 || $i==7)
            {    
            $value = $number_array[$i]*10; 
            }
          else
            { 
            $value = $number_array[$i];    
            }            
          if($value!=0)
            {
            $number_to_words_string.= $words["$value"]." ";
            }
          if($i==1 && $value!=0)
            {
            $number_to_words_string.= "Crores ";
            }
          if($i==3 && $value!=0)
            {
            $number_to_words_string.= "Lakhs ";
            }
          if($i==5 && $value!=0)
            {
            $number_to_words_string.= "Thousand ";
            }
          if($i==6 && $value!=0)
            {
            $number_to_words_string.= "Hundred ";
            }            
          }
        if($number_length>9)
          {
          $number_to_words_string = "Sorry This does not support more than 99 Crores";
          }
        return ucwords(strtolower($number_to_words_string)." Taka Only.");
        }
    ?>