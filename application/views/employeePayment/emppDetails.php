<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>


<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Staff / Employee Payments</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Staff / Employee Payments</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <?php
    $exception = $this->session->userdata('exception');
    if(isset($exception))
    {
    echo $exception;
    $this->session->unset_userdata('exception');
    } ?>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Staff / Employee Payment Information</h3>
                        </div>

                        <div class="card-body">
                            <div id="print" style="background-color:#fdfdfd;">
                                 <div class="col-sm-12 col-md-12 col-12">
                        <?php if($company){ ?>
                        <div class="row">
                          <div class="col-md-12 col-sm-12 col-12 text-center">
                            <h5>
                              <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height:60px; width:auto;" ><?php } ?>
                            </h5>
                          </div>
                        </div>
                        <?php } ?>
                        <hr>
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <h3 style="text-align: center;"><b>Employee Salary Slip</b></h3>

                                </div>
                                <hr style="height:2px;border-width:0;color:gray;background-color:gray">

                                <div class="row">
                                    <div class="col-md-2 col-sm-2 col-xs-2"></div>
                                    <div class="col-md-6 col-sm-6 col-xs-6" style="text-align:left; margin-left:-170px;"><h5><b>Payment Receipt
                                            No.&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo $empp['empPid']; ?></b></h5></div>
                                    <div class="col-md-4 col-sm-4 col-xs-4" style="text-align:right; margin-left:90px;">
                                        <h5><b>Date&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo date('d-m-Y', strtotime($empp['regdate'])); ?></b></h5>
                                    </div>
                                </div><br>

                                
                                <table class="table table-bordered" >
                                    <tr style="line-height:6px;">
                                      <td class="border border-dark" style="background-color: #b2cdf1 !important;border: 2px solid black !important;"><h5><b>EMPLOYEE UID</b></h5></td>
                                      <td class="border border-dark" style=" border: 1px solid black !important;"><h5><b><?php echo  $empp['empCode']; ?></b></h5></td>
                                      <td class="dark border border-dark" style="background-color: #b2cdf1 !important;border: 2px solid black !important;"><h5><b>MONTH</b></h5></td>
                                      <td class="border border-dark" style=" border: 1px solid black !important;"><h5><b><?php  $monthNum= $empp['month']; 
                                      $monthName = date('F', mktime(0, 0, 0, $monthNum, 10)); echo $monthName; // March
                                      ?></b></h5></td>
                                    </tr>
                                    <tr style="line-height:6px;">
                                      <td class="dark border border-dark" style="background-color: #cedae9 !important;border: 2px solid black !important;"><h5><b>EMPLOYEE NAME</b></h5></td>
                                      <td class="border border-dark" style=" border: 1px solid black !important;"><h5><b><?php echo $empp['empName']; ?></b></h5></td>
                                      <td class="dark border border-dark" style="background-color: #cedae9 !important;border: 2px solid black !important;"><h5><b>YEAR</b></h5></td>
                                      <td class="border border-dark" style=" border: 1px solid black !important;"><h5><b> <?php echo  $empp['year']; ?></b></h5></td>
                                    </tr>
                                    <tr style="line-height:6px;">
                                      <td class="dark border border-dark" style="background-color: #b2cdf1 !important; border: 2px solid black !important;"><h5><b>DEPARTMENT</b></h5></td>
                                      <td colspan="3" class="border border-dark" style=" border: 1px solid black !important;"><h5><b><?php echo $empp['dptName'];?></b></h5></td>
                                    </tr>
                                    <!--<tr style="line-height:6px;">-->
                                    <!--  <td class="dark border border-dark" style="background-color: #cedae9 !important; border: 2px solid black !important;"><b>COMPANY NAME</b></td>-->
                                    <!--  <td colspan="3" class="border border-dark" style=" border: 1px solid black !important;"><?php echo $empp['com_name']; ?></td>-->
                                    <!--</tr>-->
                                    </table>
                                    <table class="table table-bordered">
                                    <tr style="line-height:6px;">
                                      <td colspan="2" class="dark border border-dark" style="background-color: #b2cdf1 !important;border: 2px solid black !important; "><h5><b>DETAILS</b></h5></td>
                                      <td colspan="2" class="dark border border-dark" style="background-color: #b2cdf1 !important;border: 2px solid black !important; "><h5><b>AMOUNT</b></h5></td>

                                    </tr>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="border border-dark" style=" border: 1px solid black !important;"><h5><b>Salary </b></h5></td>
                                      <td colspan="1" class="border border-dark" style=" border: 1px solid black !important;"><h5><b><?php echo number_format($empp['salary'], 2); ?></b></h5></td>

                                    </tr>
                                    <?php if($empp['fBonus']) {?>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b>Festival Bonus</b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b><?php echo number_format($empp['fBonus'], 2); ?></b></h5></td>
                                    </tr>
                                    <?php } ?>  
                                    <?php if($empp['cAllowance']) {?>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b>Child Allowance</b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b><?php echo number_format($empp['cAllowance'], 2); ?></b></h5></td>
                                    </tr>
                                    <?php } ?>  
                                    <?php if($empp['wAllowance']) {?>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b>Weekend Allowance * <?php echo $empp['wAllowance']; ?></b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b><?php echo number_format($empp['waAmount'], 2); ?></b></h5></td>
                                    </tr>
                                    <?php } ?>  
                                    <?php if($empp['hAllowance']) {?>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b>Holiday Allowance * <?php echo $empp['hAllowance']?></b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b><?php echo number_format($empp['haAmount'], 2); ?></b></h5></td>
                                    </tr>
                                    <?php } ?>
                                    <?php if($empp['pFund']) {?>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b>Provident</b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b><?php echo number_format($empp['pFund'], 2); ?></b></h5></td>
                                    </tr>
                                    <?php } ?>  
                                    <?php if($empp['aPayment']) {?>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b>Advance</b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b><?php echo number_format($empp['aPayment'], 2); ?></b></h5></td>
                                    </tr>
                                    <?php } ?>  
                                    <?php if($empp['lfAmount']) {?>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b>Late Fee</b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b><?php echo number_format($empp['lfAmount'], 2); ?></b></h5></td>
                                    </tr>
                                    <?php } ?> 
                                    <?php if($empp['afAmount']) {?>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b>Absent Fee</b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b><?php echo number_format($empp['afAmount'], 2); ?></b></h5></td>
                                    </tr>
                                    <?php } ?>
                                    <?php if($empp['uLeave']) {?>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b>Unauthorize Leave * <?php echo $empp['uLeave']?></b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b><?php echo number_format($empp['lAmount'], 2); ?></b></h5></td>
                                    </tr>
                                    <?php } ?> 
                                    <?php if($empp['bAmount']) {?>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b>Bonus</b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b><?php echo number_format($empp['bAmount'], 2); ?></b></h5></td>
                                    </tr>
                                    <?php } ?> 
                                    <?php if($empp['ddAmount']) {?>
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b>Deduct</b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="border: 2px solid black !important; "><h5><b><?php echo number_format($empp['ddAmount'], 2); ?></b></h5></td>
                                    </tr>
                                    <?php } ?> 
                                    
                                    <tr style="line-height:6px;">
                                      <td colspan="3" class="dark border border-dark" style="background-color: #cedae9 !important;border: 2px solid black !important; "><h5><b>TOTAL AMOUNT</b></h5></td>
                                      <td colspan="1" class="dark border border-dark" style="background-color: #cedae9 !important;border: 2px solid black !important; "><h5><b><?php echo number_format($empp['tPayment'], 2); ?></b></h5></td>

                                    </tr>
                                </table>

                  <div class="row" >
                    <div class="col-md-2 col-sm-2 col-xs-2" style="text-align:left; margin-left:-170px;"></div>
                    <?php $twa = abs(round($empp['tPayment'])); ?>
                    <div class="col-md-10 col-sm-10 col-xs-10"><h5><b>In Words&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo convertNumberToWordsForIndia($twa); ?></b></h5></div>
                  </div><br>

                        <div class="col-md-12 col-12" style="text-align: center; margin-top: 40px;">
                        <div class="row">
                          <div class="col-md-4 col-sm-4 col-4">
                            <p><h5 style="text-decoration:underline;" ><b>Prepared By</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-4 col-4">                         
                            <p><h5 style="text-decoration:underline;" ><b>Accounts</b></h5></p>
                          </div>
                          <div class="col-md-4 col-sm-4 col-4">                         
                            <p><h5 style="text-decoration:underline;"><b>Received By</b></h5></p>
                          </div>
                        </div>
                    </div>
                    </div>
                    <div class="col-sm-12 col-md-12 col-xs-12" style="text-align: center; margin-top: 20px;">
                        <a href="javascript:void(0)" onclick="printDiv('print')"
                            class="btn btn-primary"><i class="fa fa-print"></i> Print</a>
                        <a href="<?php echo site_url('empPayment') ?>" class="btn btn-danger"><i
                                class="fa fa-arrow-left"></i> Back</a>
                    </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php $this->load->view('footer/footer'); ?>

<?php
      function convertNumberToWordsForIndia($number){
        $words = array(
          '0'=> '' ,'1'=> 'one' ,'2'=> 'two' ,'3' => 'three','4' => 'four','5' => 'five','6' => 'six','7' => 'seven','8' => 'eight','9' => 'nine','10' => 'ten','11' => 'eleven','12' => 'twelve','13' => 'thirteen','14' => 'fouteen','15' => 'fifteen','16' => 'sixteen','17' => 'seventeen','18' => 'eighteen','19' => 'nineteen','20' => 'twenty','30' => 'thirty','40' => 'fourty','50' => 'fifty','60' => 'sixty','70' => 'seventy','80' => 'eighty','90' => 'ninty');
    
        $number_length = strlen($number);
        $number_array = array(0,0,0,0,0,0,0,0,0);        
        $received_number_array = array();
    
        for($i=0;$i<$number_length;$i++){    
          $received_number_array[$i] = substr($number,$i,1);    
          }

        for($i=9-$number_length,$j=0;$i<9;$i++,$j++){ 
          $number_array[$i] = $received_number_array[$j]; 
          }
        $number_to_words_string = "";

        for($i=0,$j=1;$i<9;$i++,$j++){
          if($i==0 || $i==2 || $i==4 || $i==7){
            if($number_array[$j]==0 || $number_array[$i] == "1"){
              $number_array[$j] = intval($number_array[$i])*10+$number_array[$j];
              $number_array[$i] = 0;
              }
            }
          }
        $value = "";
        for($i=0;$i<9;$i++){
          if($i==0 || $i==2 || $i==4 || $i==7){    
            $value = $number_array[$i]*10; 
            }
          else{ 
            $value = $number_array[$i];    
            }            
          if($value!=0){$number_to_words_string.= $words["$value"]." ";}
          if($i==1 && $value!=0){$number_to_words_string.= "Crores ";}
          if($i==3 && $value!=0){$number_to_words_string.= "Lakhs ";}
          if($i==5 && $value!=0){$number_to_words_string.= "Thousand ";}
          if($i==6 && $value!=0){$number_to_words_string.= "Hundred ";}
          }
        if($number_length>9){ $number_to_words_string = "Sorry This does not support more than 99 Crores"; }
        return ucwords(strtolower($number_to_words_string)." Taka Only.");
        }
    ?>