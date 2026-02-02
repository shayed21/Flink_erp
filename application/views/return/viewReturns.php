<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Return</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Return</li>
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
                <h3 class="card-title">Return Information</h3>
              </div>

              <div class="card-body">
                <div class="invoice p-3 mb-3">
                  <div id="print">
                    <div class="row" style="margin-right: 5px;">
                      <div class="col-md-12 col-sm-12 col-12" style="text-align: center">
                        <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height: 60px; width: auto;" ><?php } ?>
                        <h5><b><?php if($company){ ?><?php echo $company->com_address; ?><?php } ?></b></h5>
                        <h5><b><i class="fa fa-envelope"></i> <?php if($company){ ?><?php echo $company->com_email; ?><?php } ?>, <i class="fa fa-phone" style="transform: rotate(90deg);" ></i> <?php if($company){ ?><?php echo $company->com_mobile; ?><?php } ?></b></h5>
                        <h5><b><i class="fa fa-globe"></i> <?php if($company){ ?><?php echo $company->com_web; ?><?php } ?></b></h5>
                      </div>
                    </div><hr>
                    
                    <div class="row invoice-info">
                      
                      <?php
                        if($returns['custType'] == 'G')
                          {
                          $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$returns['custid'])->get()->row();
                          if($subaccount)
                            {
                            $pname = $subaccount->caType;
                            }
                          else
                            {
                            $pname = 'N/A';
                            }
                          }
                        else if($returns['custType'] == 'L')
                          {
                          $chaccount = $this->db->select("cadetails")->FROM('child_atype')->where('caid',$returns['custid'])->get()->row();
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
                        
                        if($returns['slType'] == 'M')
                          {
                          $mainaccount = $this->db->select("scaType")->FROM('major_atype')->where('matid',$returns['sLegder'])->get()->row();
                          if($mainaccount)
                            {
                            $slname = $mainaccount->scaType;
                            }
                          else
                            {
                            $slname = 'N/A';
                            }
                          }
                        else if($returns['slType'] == 'G')
                          {
                          $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$returns['sLegder'])->get()->row();
                          if($subaccount)
                            {
                            $slname = $subaccount->caType;
                            }
                          else
                            {
                            $slname = 'N/A';
                            }
                          }
                        else if($returns['slType'] == 'L')
                          {
                          $chaccount = $this->db->select("cadetails")->FROM('child_atype')->where('caid',$returns['sLegder'])->get()->row();
                          if($chaccount)
                            {
                            $slname = $chaccount->cadetails;
                            }
                          else
                            {
                            $slname = 'N/A';
                            }
                          }
                        else
                          {
                          $slname = 'N/A';
                          }
                        ?>
                        
                      <div class="col-md-12 col-sm-12 col-12" style="text-align: center">
                        <h3><b>Sales Return Invoice</b></h3>
                      </div>
                      <div class="col-sm-8 col-8 invoice-col">
                        <div class="col-md-12 col-sm-12 col-12" >
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 20%"><h5><b>Invoice No.</b></h5></div>
                            <div style="width: 80%" ><h5><b>: <?php echo $returns['srCode']; ?></b></h5></div>
                          </div>
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 20%"><h5><b>Party Name</b></h5></div>
                            <div style="width: 80%" ><h5><b>: <?php echo $pname; ?></b></h5></div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-4 col-4 invoice-col">
                        <div class="col-md-12 col-sm-12 col-12" >
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 40%"><h5><b>Return Date</b></h5></div>
                            <div style="width: 60%" ><h5><b>: <?php echo date('d-m-Y', strtotime($returns['srDate'])); ?></b></h5></div>
                          </div>
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 40%"><h5><b>Sale Inv. No.</b></h5></div>
                            <div style="width: 60%" ><h5><b>: <?php echo $returns['invoice']; ?></b></h5></div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row" style="margin-top: 20px;">
                      <div class="col-md-12 col-sm-12 col-12">
                        <table class="table table-striped table-bordered">
                          <thead>
                            <tr>
                              <th><h5><b>SN</b></h5></th>
                              <th><h5><b>Product</b></h5></th>
                              <th><h5><b>Quantity</b></h5></th>
                              <th><h5><b>Unit Price</b></h5></th>
                              <th><h5><b>Sub Total</b></h5></th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $i = 0;
                            $tq = 0;
                            $stotal = 0;
                            foreach ($rproduct as $value) {
                            $i++;
                            ?>
                            <tr style="min-height: 200px;">
                              <td><h5><b><?php echo $i; ?></b></h5></td>
                              <td><h5><b><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></b></h5></td>
                              <td><h5><b><?php echo round($value['quantity']); $tq += $value['quantity']; ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['sprice'], 2); ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['tprice'], 2); $stotal += $value['tprice']; ?></b></h5></td>
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="2" align="right" ><h5><b>Sub Total : </b></h5></td>
                              <td><h5><b><?php echo $tq; ?></td>
                              <td></td>
                              <td><h5><b><?php echo number_format($stotal, 2); ?></b></h5></td>
                            </tr>
                            <tr>
                              <td colspan="2" align="right"><h5><b>Service Charge : </b></h5></td>
                              <td colspan="2"></td>
                              <td><h5><b><?php echo number_format($returns['scAmount'], 2); ?></b></h5></td>
                            </tr>
                            <tr>
                              <td colspan="2" align="right"><h5><b>Total : </b></h5></td>
                              <td colspan="2"></td>
                              <td><h5><b><?php echo number_format($returns['pAmount'], 2); ?></b></h5></td>
                            </tr>
                          </tbody>
                          <tbody style="text-align: center;">
                            <tr>
                              <?php $twa = round(abs($returns['pAmount'])); ?>
                              <td colspan="5"><h5><b>( In Words&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo convertNumber($twa); ?> )</b></h5></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  
                    <?php if($returns['note'] != null){ ?>
                    <div class="row">
                      <p class="lead"><h5><b>Note / Remarks&nbsp;:&nbsp;</b></h5></p>
                      <p class="lead"><h5><b><?php echo $returns['note']; ?></b></h5></p>
                    </div>
                    <?php } ?>
                    <div class="row">
                      <div class="col-md-12 col-12" style="text-align: center; margin-top: 50px;">
                        <div class="row">
                          <div class="col-md-4 col-sm-4 col-4">
                            <p><h5><b><?php echo $returns['name']; ?></b></h5></p>
                            <p><h5 style="text-decoration:underline;" ><b>Store Man</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-4 col-4">                         
                            <p><h5 style="text-decoration:underline;" ><b>Accounts</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-4 col-4">                         
                            <p><h5 style="text-decoration:underline;" ><b>AGM (KKML)</b></h5></p>
                          </div>
                        </div>
                    </div>
                    </div>
                  </div>
                  <div class="row no-print" >
                    <div class="col-12" style="text-align: center;">
                      <a href="javascript:void(0)" class="btn btn-primary" onclick="printDiv('print')" ><i class="fas fa-print"></i> Print</a>
                      <a href="<?php echo site_url('Return') ?>" class="btn btn-danger" ><i class="fas fa-arrow-left"></i> Back</a>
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