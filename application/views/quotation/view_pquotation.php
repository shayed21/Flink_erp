<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Raw Material Requisition</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Raw Material Requisition</li>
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
                <h3 class="card-title">Raw Material Requisition Information</h3>
              </div>

              <div class="card-body">
                <div class="invoice p-3 mb-3">
                  <div id="print">
                    <div class="row">
                      <div class="col-md-6 col-sm-6 col-12">
                        <h4>
                          <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height:auto; width:100%;"><?php } ?>
                        </h4>
                      </div>
                      <div class="col-md-6 col-sm-6 col-12 text-right">
                        <h5>
                          <br><?php if($company){ ?><?php echo $company->com_address; ?><?php } ?><br>
                        <!--</h5>-->
                        <!--<h6>-->
                          <?php if($company){ ?><?php echo $company->com_email; ?><?php } ?><br>
                          Contact No : <?php if($company){ ?><?php echo $company->com_mobile; ?><?php } ?><br>
                        </h5>
                      </div>
                    </div>
                    <hr>
                    <div class="row invoice-info">
                      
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
                      
                      $emp = $this->db->select("empCode,empName")->FROM('employees')->where('empid',$quotation['instructedFor'])->get()->row();
                        if($emp)
                          {
                          $empname = $emp->empName;
                          }
                        else
                          {
                          $empname = 'N/A';
                          }
                      ?>
                      <div class="col-sm-4 col-4 invoice-col">
                        <table class="table table-bordered">
                            <tr>
                                <td><h5><b>Instructed By : </b></h5></td>
                                <td><h5><b><?php echo $quotation['empName']; ?></b></h5></td>
                            </tr>
                            <tr>
                                <td><h5><b>Instructed For : </b></h5></td>
                                <td><h5><b><?php echo $empname; ?></b></h5></td>
                            </tr>
                        </table>
                      </div>
                      <div class="col-sm-4 col-4 invoice-col">
                      </div>
                      <div class="col-sm-4 col-4 invoice-col">
                          <table class="table table-bordered">
                            <tr>
                                <td><h5><b>Invoice No. : </b></h5></td>
                                <td><h5><b><?php echo $quotation['pqCode']; ?></b></h5></td>
                            </tr>
                            <tr>
                                <td><h5><b>Requisition Date : </b></h5></td>
                                <td><h5><b><?php echo date('d-m-Y', strtotime($quotation['pqDate'])); ?></b></h5></td>
                            </tr>
                        </table>
                        
                      </div>
                    </div>
                    
                    <div class="row">
                      <div class="col-sm-12 col-md-12 col-12">
                        <h3 style="text-align: center;"><b>Raw Material Requisition</b></h3>
                      </div>
                      <div class="col-md-12 col-sm-12 col-12">
                        <table class="table table-bordered">
                          <thead class="btn-default">
                            <tr>
                              <th style="width: 5%;"><h5><b>#SN.</b></h5></th>
                              <th><h5><b>Product</b></h5></th>
                              <th><h5><b>Req. Quantity</b></h5></th>
                              <th><h5><b>Dev. Quantity</b></h5></th>
                              <th><h5><b>Unit Price</b></h5></th>
                              <th><h5><b>Total Price</b></h5></th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $i = 0;
                            foreach($pquotation as $value){
                            $i++;
                            ?>
                            <tr>
                              <td><h5><b><?php echo $i; ?></b></h5></td>
                              <td><h5><b><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></b></h5></td>
                              <td><h5><b><?php echo $value['quantity']; ?></b></h5></td>
                              <td><h5><b><?php echo 'TBA'; ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['sprice'], 2); ?></b></h5></td>
                              <td><h5><b><?php echo number_format($value['tprice'], 2); ?></b></h5></td>
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="4" align="right" ><h5><b>Total Price</b></h5></td>
                              <td><h5><b><?php echo number_format($quotation['tAmount'], 2); ?></b></h5></td>
                            </tr>
                          </tbody>
                          <tbody style="text-align: center;">
                            <tr>
                              <?php $twa = round(abs($quotation['tAmount'])); ?>
                              <td colspan="5"><h5><b>( In Words&nbsp;&nbsp;:&nbsp;&nbsp;<?php echo convertNumber($twa); ?> )</b></h5></td>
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
                    <a href="<?php echo site_url('Requisition') ?>" class="btn btn-danger" ><i class="fas fa-arrow-left"></i> Back</a>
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