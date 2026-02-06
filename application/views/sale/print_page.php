<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
  
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Sales</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Sales</li>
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
                <h3 class="card-title">Sale Information</h3>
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
                    <div class="row" style="margin-right: 5px;">
                      <div class="col-md-4 col-sm-4 col-4" >
                        <h5><b>Bill Create By&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo $prints['name']; ?></b></h5>
                      </div>
                      <div class="col-md-4 col-sm-4 col-4" style="text-align: center">
                         <h3><b>Sales Invoice</b></h3>
                      </div>
                    </div>
                        <?php
                        if($prints['custType'] == 'G')
                          {
                          $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$prints['custid'])->get()->row();
                          if($subaccount)
                            {
                            $pname = $subaccount->caType;
                            $paddress = 'N/A';
                            $pcontact = 'N/A';
                            $pcompany = 'N/A';
                            }
                          else
                            {
                            $pname = 'N/A';
                            $paddress = 'N/A';
                            $pcontact = 'N/A';
                            $pcompany = 'N/A';
                            }
                          }
                        else if($prints['custType'] == 'L')
                          {
                          $chaccount = $this->db->select("cadetails,chAddress,chMobile,chCompany")->FROM('child_atype')->where('caid',$prints['custid'])->get()->row();
                          if($chaccount)
                            {
                            $pname = $chaccount->cadetails;
                            $pcompany = $chaccount->chCompany;
                            $paddress = $chaccount->chAddress;
                            $pcontact = $chaccount->chMobile;
                            }
                          else
                            {
                            $pname = 'N/A';
                            $pcompany = 'N/A';
                            $paddress = 'N/A';
                            $pcontact = 'N/A';
                            }
                          }
                        else
                          {
                          $pname = 'N/A';
                          $paddress = 'N/A';
                          $pcompany = 'N/A';
                          $pcontact = 'N/A';
                          }
                        
                        if($prints['slType'] == 'M')
                          {
                          $mainaccount = $this->db->select("scaType")->FROM('major_atype')->where('matid',$prints['sLegder'])->get()->row();
                          if($mainaccount)
                            {
                            $slname = $mainaccount->scaType;
                            }
                          else
                            {
                            $slname = 'N/A';
                            }
                          }
                        else if($prints['slType'] == 'G')
                          {
                          $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$prints['sLegder'])->get()->row();
                          if($subaccount)
                            {
                            $slname = $subaccount->caType;
                            }
                          else
                            {
                            $slname = 'N/A';
                            }
                          }
                        else if($prints['slType'] == 'L')
                          {
                          $chaccount = $this->db->select("cadetails")->FROM('child_atype')->where('caid',$prints['sLegder'])->get()->row();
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
                        
                    <div class="row invoice-info" style="margin-right: 5px;">
                      <div class="col-sm-8 col-8 invoice-col">
                        <div class="col-md-12 col-sm-12 col-12" >
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 20%"><h5><b>Invoice No.</b></h5></div>
                            <div style="width: 80%" ><h5><b>: <?php echo $prints['invoice']; ?></b></h5></div>
                          </div>
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 20%"><h5><b>Party Name</b></h5></div>
                            <div style="width: 80%" ><h5><b>: <?php echo $pname; ?></b></h5></div>
                          </div>
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 20%"><h5><b>Organization</b></h5></div>
                            <div style="width: 80%" ><h5><b>: <?php echo $pcompany; ?></b></h5></div>
                          </div>
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 20%"><h5><b>Sale Method</b></h5></div>
                            <div style="width: 80%" >
                                <h5><b>: 
                                <?php if($prints['sMethod'] == 3){ ?>
                                Direct Sale
                                <?php } else if($prints['sMethod'] == 4){ ?>
                                Vpp Challan
                                <?php } else if($prints['sMethod'] == 5){ ?>
                                Condition Challan
                                <?php } else { ?>
                                Credit/Due Challan
                                <?php } ?></b></h5></div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-4 col-4 invoice-col">
                        <div class="col-md-12 col-sm-12 col-12" >
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 35%"><h5><b>Date</b></h5></div>
                            <div style="width: 65%" ><h5><b>: <?php echo date('d-m-Y', strtotime($prints['saDate'])); ?></b></h5></div>
                          </div>
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 35%"><h5><b>Sales Type</b></h5></div>
                            <div style="width: 65%" ><h5><b>: <?php if($prints['scType'] == 1){ ?>Retail Sale<?php } else { ?>Whole Sale<?php } ?></b></h5></div>
                          </div>
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 35%"><h5><b>Contact</b></h5></div>
                            <div style="width: 65%" ><h5><b>: <?php echo $pcontact; ?></b></h5></div>
                          </div>
                          <div class="row" style="margin-top: 5px;" >
                            <div style="width: 35%"><h5><b><?php if($prints['sMethod'] == 5){ ?>Courier<?php } else { ?>Post Code<?php } ?></b></h5></div>
                            <div style="width: 65%" ><h5><b>: <?php if($prints['sMethod'] == 5){ ?><?php echo $prints['courier']; ?><?php } else { ?><?php echo $prints['postCode']; ?><?php } ?></b></h5></div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12 col-sm-12 col-12" >
                        <div class="row" style="margin-top: 5px; margin-left: 1px; " >
                            <div style="width: 14%"><h5><b>Address&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: </b></h5></div>
                            <div style="width: 86%" ><h5><b><?php echo $paddress; ?></b></h5></div>
                          </div>
                        </div>
                    </div>

                    <div class="row" style="margin-right: 5px; margin-top: 15px;">
                      <div class="col-12">
                        <table class="table table-striped table-bordered">
                          <thead>
                            <tr>
                              <th style="width: 5%"><h5><b>SN</b></h5></th>
                              <th><h5><b>PRODUCTS</b></h5></th>
                              <th><h5><b>BRAND</b></h5></th>
                              <th style="width: 8%" ><h5><b>QUANTITY</b></h5></th>
                              <th style="width: 7%" ><h5><b>MRP</b></h5></th>
                              <th style="width: 13%" ><h5><b>SUB TOTAL</b></h5></th>
                              <th style="width: 8%" ><h5><b>DISCOUNT</b></h5></th>
                              <th style="width: 8%" ><h5><b>AMOUNT</b></h5></th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $i = 0;
                            $tq = 0;
                            $stotal = 0;
                            foreach ($salesp as $value){
                            $i++;
                            ?>
                            <tr <?php if($i == 20 || $i == 40 || $i == 60){ ?>style="page-break-after: always;"<?php } ?>>
                              <td><h5><b><?php echo $i; ?></b></h5></td>
                              <td><h5><b><?php echo $value['pName']; ?></b></h5></td>
                              <td><h5><b><?php echo isset($value['brand_name']) && $value['brand_name'] ? $value['brand_name'] : '-'; ?></b></h5></td>
                              <td><h5><b><?php echo round($value['quantity']); $tq += $value['quantity']; ?> <?php if($value['untName']){ echo $value['untName'];} else { echo $value['sUnit']; } ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['sprice'], 2); ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['sprice'] * $value['quantity'], 2); ?></b></h5></td>
                              <td><h5><b><?php echo $value['pdiscount'].'%'; ?></b></h5></td>
                              <td class="text-right"><h5><b><?php echo number_format($value['tprice'], 2); $stotal += $value['tprice']; ?></b></h5></td>
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="7" class="text-right" ><h5><b>Sub Total :</b></h5></td>
                              <td class="text-right"><h5><b><?php echo number_format($stotal, 2); ?></b></h5></td>
                            </tr>
                            <?php if($prints['disAmount'] > 0 || $prints['discount'] > 0) { ?>
                            <tr>
                              <td colspan="7" class="text-right"><h5><b>Regular Discount</b></h5></td>
                              <td class="text-right"><h5><b><?php echo number_format($prints['disAmount'], 2); ?></b></h5></td>
                            </tr>
                            <?php } if($prints['sdisAmount'] > 0 || $prints['sdiscount'] > 0) { ?>
                            <tr>
                              <td colspan="7" class="text-right"><h5><b>Special Discount</b></h5></td>
                              <td class="text-right">
                                  <h5><?php 
                                    if($prints['sdisAmount'] > 0){

                                        echo number_format($prints['sdisAmount'], 2); 
                                    }else{
                                        echo '0'; 
                                    }
                                    
                                  ?></h5>
                              </td>
                            </tr>
                            <?php } if($prints['delivery'] > 0) { ?>
                            <tr>
                              <td colspan="7" class="text-right"><h5><b>Delivery Charge</b></h5></td>
                              <td class="text-right"><h5><b><?php echo number_format($prints['delivery'], 2); ?></b></h5></td>
                            </tr>
                            <?php } ?>
                            <tr>
                              <td colspan="7" class="text-right" ><h5><b>Grand Total :</b></h5></td>
                              <td class="text-right"><h5><b><?php echo number_format(round($prints['tAmount']), 2); ?></b></h5></td>
                            </tr>
                            <tr style="text-align: center;">
                              <?php $twa = round(abs($prints['tAmount'])); ?>
                              <td colspan="8"><h5><b>( In Words&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo convertNumber($twa); ?> )</b></h5></td>
                            </tr>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="8" ><h5><b>Note / Remarks : </b></h5></td>
                            </tr>
                            <tr>
                              <td colspan="8" ><h6><b><?php echo $prints['note']; ?></b></h6></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    
                    <div class="row" id="header" style="display: none">
                      <div class="col-md-12 col-12" style="text-align: center; position: fixed; bottom: 0;">
                        <div class="row">
                          <div class="col-md-3 col-sm-3 col-3">                         
                            <p><h5 style="text-decoration:underline;"><b>Received By</b></h5></p>
                          </div>
                          <div class="col-md-6 col-sm-6 col-6">   
                          </div>
                          <div class="col-md-3 col-sm-3 col-3">                        
                            <p ><h5 ><b><?php echo $prints['name']; ?></b></h5></p>
                            <p><h5 style="text-decoration:underline;"><b>Prepared By</b></h5></p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row no-print" >
                    <div class="col-12" style="text-align: center;">
                      <a href="javascript:void(0)" class="btn btn-primary" onclick="printDiv('print')" ><i class="fas fa-print"></i> Print</a>
                      <a href="<?php echo site_url('Sale') ?>" class="btn btn-danger" ><i class="fas fa-arrow-left"></i> Back</a>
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

    <script type="text/javascript">
      function printpDiv(divName){
        $('#pprint').show();
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
        }
    </script>