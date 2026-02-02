<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
  
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Purchase</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Purchase</li>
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
                <h3 class="card-title">Purchase Information</h3>
              </div>

              <div class="card-body">
                <div class="invoice p-3 mb-3">
                  <div id="print">
                    <div class="row">
                      <div class="col-md-12 col-sm-12 col-12" style="text-align: center;">
                        <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height: 60px; width:auto;"><?php } ?>
                        <h3><b>Purchase Invoice</b></h3>
                      </div>
                      <!--<div class="col-md-6 col-sm-6 col-12 text-right">-->
                      <!--  <h3>-->
                      <!--    <h3><b><?php if($company){ ?><?php echo $company->com_name; ?><?php } ?></b></h3>-->
                      <!--    <b><?php if($company){ ?><?php echo $company->com_address; ?><?php } ?><br>-->
                      <!--    <?php if($company){ ?><?php echo $company->com_email; ?><?php } ?><br>-->
                      <!--    Contact No : <?php if($company){ ?><?php echo $company->com_mobile; ?><?php } ?><br></b>-->
                      <!--  </h3>-->
                      <!--</div>-->
                    </div>
                    <hr>
                    <div class="row invoice-info">
                      <div class="col-sm-8 col-8 invoice-col">
                        
                        <?php
                        if($purchase['supType'] == 'G')
                          {
                          $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$purchase['supid'])->get()->row();
                          if($subaccount)
                            {
                            $pname = $subaccount->caType;
                            }
                          else
                            {
                            $pname = 'N/A';
                            }
                          }
                        else if($purchase['supType'] == 'L')
                          {
                          $chaccount = $this->db->select("cadetails")->FROM('child_atype')->where('caid',$purchase['supid'])->get()->row();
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
                        
                        if($purchase['slType'] == 'M')
                          {
                          $mainaccount = $this->db->select("scaType")->FROM('major_atype')->where('matid',$purchase['sLegder'])->get()->row();
                          if($mainaccount)
                            {
                            $slname = $mainaccount->scaType;
                            }
                          else
                            {
                            $slname = 'N/A';
                            }
                          }
                        else if($purchase['slType'] == 'G')
                          {
                          $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$purchase['sLegder'])->get()->row();
                          if($subaccount)
                            {
                            $slname = $subaccount->caType;
                            }
                          else
                            {
                            $slname = 'N/A';
                            }
                          }
                        else if($purchase['slType'] == 'L')
                          {
                          $chaccount = $this->db->select("cadetails")->FROM('child_atype')->where('caid',$purchase['sLegder'])->get()->row();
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
                        <div class="col-md-12 col-sm-12 col-12" style="">
                            <div class="row" >
                              <div style="width: 20%"><h5><b>Invoice No.</b></h5></div>
                              <div style="width: 80%" ><h5><b>: <?php echo $purchase['challan']; ?></b></h5></div>
                            </div>
                            <div class="row" >
                                <div style="width: 20%"><h5><b>Party Name</b></h5></div>
                                <div style="width: 80%" ><h5><b>: <?php echo $pname; ?></b></h5></div>
                            </div>
                        </div>
                      </div>
                      <div class="col-sm-4 col-4 invoice-col">
                        <div class="col-md-12 col-sm-12 col-12" style="">
                            <div class="row" >
                              <div style="width: 25%"><h5><b>Date</b></h5></div>
                              <div style="width: 75%" ><h5><b>: <?php echo date('d-m-Y', strtotime($purchase['puDate'])); ?></b></h5></div>
                            </div>
                            <div class="row" >
                                <div style="width: 25%"><h5><b>Location</b></h5></div>
                                <div style="width: 75%" ><h5><b>: <?php echo $purchase['compName']; ?></b></h5></div>
                            </div>
                        </div>
                      </div>
                    </div>

                    <div class="row" style="margin-top: 15px;" >
                      <div class="col-12">
                        <table class="table table-striped table-bordered">
                          <thead>
                            <tr>
                              <th style="width: 3%;" ><h5><b>SN</b></h5></th>
                              <th><h5><b>Product</b></h5></th>
                              <th style="width: 8%;" ><h5><b>Quantity</b></h5></th>
                              <th style="width: 15%;" ><h5><b>Unit Price</b></h5></th>
                              <th style="width: 15%;" ><h5><b>Sub Total</b></h5></th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $i = 0;
                            $tq = 0;
                            $tpa = 0;
                            foreach($pproduct as $value){
                            $i++;
                            ?>
                            <tr style="min-height: 200px;">
                              <td><h5><b><?php echo $i; ?></b></h5></td>
                              <td><h5><b><?php echo $value['pName']; ?></b></h5></td>
                              <td><h5><b><?php echo round($value['quantity']); $tq += $value['quantity']; ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['pprice'], 2); ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['tprice'], 2); $tpa += $value['tprice']; ?></b></h5></td>
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="2" align="right"><h5><b>Total</b></h5></td>
                              <td><h5><b><?php echo $tq; ?></b></h5></td>
                              <td></td>
                              <td><h5><b><?php echo number_format($tpa, 2); ?></b></h5></td>
                            </tr>
                            <tr>
                              <td colspan="4" align="right"><h5><b>Tax (<?php echo $purchase['tax']; ?>) : </b></h5></td>
                              <td><h5><b><?php echo number_format($purchase['txAmount'], 2); ?></b></h5></td>
                            </tr>
                            <tr>
                              <td colspan="4" align="right"><h5><b>Net Amount : </b></h5></td>
                              <td><h5><b><?php echo number_format($purchase['tAmount'], 2); ?></b></h5></td>
                            </tr>
                          </tbody>
                          <tbody style="text-align: center;">
                            <tr>
                              <?php $twa = round(abs($purchase['tAmount'])); ?>
                              <td colspan="5"><h5><b>( In Words&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo convertNumber($twa); ?> )</b></h5></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    
                    <div class="row" style="padding: 5px 10px;">
                      <b><p class="">Note / Remarks&nbsp;:&nbsp;</p>
                      <p class=""><?php echo $purchase['note']; ?></p></b>
                    </div>

                    <div class="row">
                      <div class="col-md-12 col-12" style="text-align: center;">
                        <div class="row">
                          <div class="col-md-4 col-sm-4 col-4">
                            <p><h5 style="text-decoration: underline;"><b>General Manager (B D)</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-3 col-3">
                            <p><h5 style="text-decoration: underline;"><b>Accounts</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-4 col-4">                        
                            <p><h5><b><?php echo $purchase['name']; ?></b></h5></p>
                            <p><h5 style="text-decoration: underline;" ><b>Prepared By</b></h5></p>
                          </div>
                          <br><br><br><br>
                
                          <div class="col-md-12 col-sm-12 col-12" style="text-align:center;">
                            <p><h5 style="text-decoration: underline;" ><b>Hon'ble MD Sir</b></h5></p>
                          </div>
                        </div>
                    </div>
                    </div>
                  </div>
                  <div class="row no-print" >
                    <div class="col-12" style="text-align: center;">
                      <a href="javascript:void(0)" class="btn btn-primary" onclick="printDiv('print')" ><i class="fas fa-print"></i> Print</a>
                      <a href="<?php echo site_url('Purchase') ?>" class="btn btn-danger" ><i class="fas fa-arrow-left"></i> Back</a>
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