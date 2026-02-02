<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Manufacturer</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Manufacturer</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Manufacturer Information</h3>
              </div>

              <div class="card-body">
                <div class="col-md-12 col-sm-12 col-12">

                  <div id="print">
                    <div class="row">
                      <div class="col-md-4 col-sm-4 col-12">
                        <h4>
                          <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height:80px; width:auto;"><?php } ?>
                        </h4>
                      </div>
                      <div class="col-md-2 col-sm-2 col-12"></div>
                      <div class="col-md-6 col-sm-6 col-12 text-right">
                        <h6>
                          <br><?php if($company){ ?><?php echo $company->com_address; ?><?php } ?><br>
                        <!--</h5>-->
                        <!--<h6>-->
                          <?php if($company){ ?><?php echo $company->com_email; ?><?php } ?><br>
                          Contact No : <?php if($company){ ?><?php echo $company->com_mobile; ?><?php } ?><br>
                        </h6>
                      </div>
                    </div>
                    <hr>
                    <div class="row invoice-info">
                      <div class="col-sm-4 col-4 invoice-col">
                        <div class="col-sm-12 col-12">
                        <!--    <table class="table table-bordered">-->
                        <!--    <tr>-->
                        <!--        <td><b>Invoice No.: </b></td>-->
                        <!--        <td><?php echo $quotation['empName']; ?></td>-->
                        <!--    </tr>-->
                        <!--    <tr>-->
                        <!--        <td><b>Instructed For : </b></td>-->
                        <!--        <td><?php echo $empname; ?></td>-->
                        <!--    </tr>-->
                        <!--</table>-->
                          <h3>Manufacturer Invoice</h3>
                          <p style="font-size: 22px;"><b>Invoice No. # </b><?php echo $service['mCode']; ?><br>
                          <b>Billing Date #</b> <?php echo date('d-m-Y', strtotime($service['r_date'])); ?><br>
                          </p>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6 col-sm-6 col-12">
                        <h3>Raw Materials</h3>
                        <table class="table table-striped">
                          <thead>
                            <tr>
                              <th>Sl No</th>
                              <th>Item Name</th>
                              <th>R Qty</th>
                              <th>C Qty</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $i = 0;
                            $stotal = 0;
                            $stotalc = 0;
                            foreach ($sservice as $value){
                            $i++;
                            ?>
                            <tr>
                              <td><?php echo $i; ?></td>
                              <td><?php echo $value['pName']; ?></td>
                              <td><?php echo round($value['quantity']); $stotal += $value['quantity']; ?></td>
                              <td><?php echo round($value['c_item']); $stotalc += $value['c_item']; ?></td>
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="2" align="right">Total Quantity</td>
                              <td><?php echo $stotal; ?></td>
                              <td><?php echo $stotalc; ?></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>

                      <div class="col-md-6 col-sm-6 col-12">
                        <h3>Finish Goods</h3>
                        <table class="table table-striped">
                          <thead>
                            <tr>
                              <th>Sl No</th>
                              <th>Item Name</th>
                              <th>F Qty</th>
                              <th>R Qty</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $i = 0;
                            $stotal = 0;
                            $stotalr = 0;
                            foreach ($mproduct as $value){
                            $i++;
                            ?>
                            <tr>
                              <td><?php echo $i; ?></td>
                              <td><?php echo $value['pName']; ?></td>
                              <td><?php echo round($value['quantity']); $stotal += $value['quantity']; ?></td>
                              <td><?php echo round($value['r_item']); $stotalr += $value['r_item']; ?></td>
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="2" align="right">Total Quantity</td>
                              <td><?php echo $stotal; ?></td>
                              <td><?php echo $stotalr; ?></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    
                    <div class="row">
                      <p class="lead"><b>Notes&nbsp;:&nbsp;</b></p>
                      <p class="lead"><?php echo $service['r_note']; ?></p>
                    </div>
     
                  </div>

                  <div class="row no-print" >
                    <div class="col-12" style="text-align: center;">
                      <a href="javascript:void(0)" class="btn btn-primary" onclick="printDiv('print')" ><i class="fas fa-print"></i> PRINT</a>
                      <a href="<?php echo site_url() ?>Manufacturer" class="btn btn-danger" ><i class="fas fa-arrow-left"></i> BACK</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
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