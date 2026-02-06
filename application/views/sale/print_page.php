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

                <!-- Clean & Professional Invoice Styles (scoped to this page) -->
                <style>
                  .df-invoice-wrapper {
                    background: #f5f7fb;
                    padding: 16px;
                  }
                  .df-invoice {
                    background: #ffffff;
                    border-radius: 8px;
                    border: 1px solid #e0e6f1;
                    padding: 24px 28px;
                    color: #1f2933;
                    font-size: 13px;
                  }
                  .df-invoice-header {
                    border-bottom: 1px solid #e0e6f1;
                    padding-bottom: 16px;
                    margin-bottom: 16px;
                  }
                  .df-invoice-company-name {
                    font-size: 20px;
                    font-weight: 700;
                    color: #0b1f4b;
                    letter-spacing: 0.03em;
                  }
                  .df-invoice-company-meta {
                    font-size: 12px;
                    color: #6b7280;
                    line-height: 1.5;
                  }
                  .df-invoice-title {
                    font-size: 22px;
                    font-weight: 700;
                    text-transform: uppercase;
                    color: #0b1f4b;
                    letter-spacing: 0.08em;
                  }
                  .df-invoice-badge {
                    display: inline-block;
                    font-size: 11px;
                    padding: 2px 10px;
                    border-radius: 999px;
                    background: #e5f0ff;
                    color: #0b1f4b;
                    margin-left: 6px;
                    text-transform: uppercase;
                    letter-spacing: 0.08em;
                  }
                  .df-invoice-meta {
                    font-size: 12px;
                    margin-top: 6px;
                  }
                  .df-invoice-meta-row {
                    display: flex;
                    justify-content: flex-end;
                    gap: 8px;
                    line-height: 1.4;
                  }
                  .df-invoice-meta-label {
                    color: #9ca3af;
                  }
                  .df-invoice-section-title {
                    font-size: 12px;
                    font-weight: 600;
                    text-transform: uppercase;
                    letter-spacing: 0.08em;
                    color: #6b7280;
                    margin-bottom: 4px;
                  }
                  .df-invoice-section-box {
                    border: 1px solid #e0e6f1;
                    border-radius: 6px;
                    padding: 10px 12px;
                    background: #f9fafb;
                    margin-bottom: 12px;
                  }
                  .df-invoice-section-box strong {
                    font-weight: 600;
                    color: #111827;
                  }
                  .df-invoice-label {
                    font-size: 12px;
                    color: #6b7280;
                  }
                  .df-invoice-value {
                    font-size: 13px;
                    color: #111827;
                  }
                  .df-invoice-table {
                    margin-top: 10px;
                  }
                  .df-invoice-table thead th {
                    background: #0b1f4b;
                    color: #ffffff;
                    border-color: #0b1f4b;
                    font-size: 12px;
                    text-transform: uppercase;
                    letter-spacing: 0.06em;
                  }
                  .df-invoice-table tbody td {
                    vertical-align: middle;
                    font-size: 12px;
                  }
                  .df-invoice-table tfoot td {
                    font-size: 12px;
                  }
                  .df-invoice-summary-label {
                    text-align: right;
                    font-weight: 600;
                    color: #374151;
                  }
                  .df-invoice-summary-value {
                    text-align: right;
                    font-weight: 600;
                    color: #111827;
                  }
                  .df-invoice-note {
                    font-size: 12px;
                    color: #4b5563;
                    margin-top: 8px;
                  }
                  .df-invoice-signature-row {
                    margin-top: 40px;
                    font-size: 12px;
                  }
                  .df-invoice-signature-row .col-md-3,
                  .df-invoice-signature-row .col-md-6 {
                    text-align: center;
                  }
                  .df-invoice-signature-label {
                    display: inline-block;
                    padding-top: 28px;
                    border-top: 1px solid #d1d5db;
                    font-weight: 600;
                    color: #374151;
                    min-width: 120px;
                  }
                  .df-invoice-signature-name {
                    font-weight: 600;
                    color: #111827;
                    margin-bottom: 2px;
                  }
                  @media print {
                    body {
                      background: #ffffff !important;
                    }
                    .main-header,
                    .main-sidebar,
                    .main-footer,
                    .content-header,
                    .no-print {
                      display: none !important;
                    }
                    .content-wrapper {
                      margin: 0 !important;
                    }
                    .df-invoice-wrapper {
                      padding: 0 !important;
                      background: #ffffff !important;
                    }
                    .df-invoice {
                      border: none;
                      padding: 0;
                    }
                  }
                </style>

                <div class="df-invoice-wrapper">
                  <div id="print" class="df-invoice">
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

                    <!-- Header: Company + Invoice Meta -->
                    <div class="row df-invoice-header">
                      <div class="col-md-7 col-sm-7 col-7">
                        <div class="d-flex align-items-center">
                          <?php if($company && $company->com_logo){ ?>
                            <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height: 52px; width: auto; margin-right: 12px;">
                          <?php } ?>
                          <div>
                            <div class="df-invoice-company-name">
                              <?php if($company){ echo $company->com_name; } ?>
                            </div>
                            <div class="df-invoice-company-meta">
                              <?php if($company){ echo $company->com_address; } ?><br>
                              <?php if($company){ ?>
                                <?php if($company->com_email){ ?><i class="fa fa-envelope"></i> <?php echo $company->com_email; } ?>
                                <?php if($company->com_mobile){ ?> &nbsp;&nbsp;<i class="fa fa-phone" style="transform: rotate(90deg);"></i> <?php echo $company->com_mobile; } ?>
                                <?php if($company->com_web){ ?> &nbsp;&nbsp;<i class="fa fa-globe"></i> <?php echo $company->com_web; } ?>
                              <?php } ?>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-5 col-sm-5 col-5 text-right">
                        <div class="df-invoice-title">
                          SALES INVOICE
                          <span class="df-invoice-badge"><?php echo ($prints['scType'] == 1) ? 'Retail' : 'Wholesale'; ?></span>
                        </div>
                        <div class="df-invoice-meta">
                          <div class="df-invoice-meta-row">
                            <span class="df-invoice-meta-label">Invoice No:</span>
                            <strong><?php echo $prints['invoice']; ?></strong>
                          </div>
                          <div class="df-invoice-meta-row">
                            <span class="df-invoice-meta-label">Invoice Date:</span>
                            <strong><?php echo date('d M Y', strtotime($prints['saDate'])); ?></strong>
                          </div>
                          <div class="df-invoice-meta-row">
                            <span class="df-invoice-meta-label">Created By:</span>
                            <strong><?php echo $prints['name']; ?></strong>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Party & Invoice Info -->
                    <div class="row">
                      <div class="col-md-6 col-sm-6">
                        <div class="df-invoice-section-title">Bill To</div>
                        <div class="df-invoice-section-box">
                          <div class="df-invoice-value" style="font-weight: 600;"><?php echo $pname; ?></div>
                          <?php if($pcompany && $pcompany != 'N/A'){ ?>
                          <div class="df-invoice-label">Organization</div>
                          <div class="df-invoice-value"><?php echo $pcompany; ?></div>
                          <?php } ?>
                          <div class="df-invoice-label mt-1">Address</div>
                          <div class="df-invoice-value"><?php echo $paddress; ?></div>
                          <div class="df-invoice-label mt-1">Contact</div>
                          <div class="df-invoice-value"><?php echo $pcontact; ?></div>
                        </div>
                      </div>
                      <div class="col-md-6 col-sm-6">
                        <div class="df-invoice-section-title">Invoice Details</div>
                        <div class="df-invoice-section-box">
                          <div class="row">
                            <div class="col-5 df-invoice-label">Invoice No</div>
                            <div class="col-7 df-invoice-value"><?php echo $prints['invoice']; ?></div>
                          </div>
                          <div class="row">
                            <div class="col-5 df-invoice-label">Sale Method</div>
                            <div class="col-7 df-invoice-value">
                              <?php
                              if($prints['sMethod'] == 3){
                                echo 'Direct Sale';
                              } else if($prints['sMethod'] == 4){
                                echo 'VPP Challan';
                              } else if($prints['sMethod'] == 5){
                                echo 'Condition Challan';
                              } else {
                                echo 'Credit / Due Challan';
                              }
                              ?>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-5 df-invoice-label">Sales Type</div>
                            <div class="col-7 df-invoice-value">
                              <?php echo ($prints['scType'] == 1) ? 'Retail Sale' : 'Wholesale Sale'; ?>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-5 df-invoice-label">
                              <?php echo ($prints['sMethod'] == 5) ? 'Courier' : 'Post Code'; ?>
                            </div>
                            <div class="col-7 df-invoice-value">
                              <?php
                              if($prints['sMethod'] == 5){
                                echo $prints['courier'];
                              } else {
                                echo $prints['postCode'];
                              }
                              ?>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-5 df-invoice-label">Ledger</div>
                            <div class="col-7 df-invoice-value"><?php echo $slname; ?></div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Products Table -->
                    <div class="row df-invoice-table">
                      <div class="col-12">
                        <table class="table table-bordered table-striped mb-0">
                          <thead>
                            <tr>
                              <th style="width: 5%;">SN</th>
                              <th>Product</th>
                              <th>Brand</th>
                              <th style="width: 10%;">Quantity</th>
                              <th style="width: 10%;">MRP</th>
                              <th style="width: 13%;">Sub Total</th>
                              <th style="width: 8%;">Discount</th>
                              <th style="width: 12%;">Amount</th>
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
                              <td><?php echo $i; ?></td>
                              <td><?php echo $value['pName']; ?></td>
                              <td><?php echo isset($value['brand_name']) && $value['brand_name'] ? $value['brand_name'] : '-'; ?></td>
                              <td>
                                <?php echo round($value['quantity']); $tq += $value['quantity']; ?>
                                <?php if($value['untName']){ echo ' '.$value['untName']; } else { echo ' '.$value['sUnit']; } ?>
                              </td>
                              <td><?php echo number_format($value['sprice'], 2); ?></td>
                              <td><?php echo number_format($value['sprice'] * $value['quantity'], 2); ?></td>
                              <td><?php echo $value['pdiscount'].'%'; ?></td>
                              <td class="text-right"><?php echo number_format($value['tprice'], 2); $stotal += $value['tprice']; ?></td>
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="7" class="df-invoice-summary-label">Sub Total</td>
                              <td class="df-invoice-summary-value"><?php echo number_format($stotal, 2); ?></td>
                            </tr>
                            <?php if($prints['disAmount'] > 0 || $prints['discount'] > 0) { ?>
                            <tr>
                              <td colspan="7" class="df-invoice-summary-label">Regular Discount</td>
                              <td class="df-invoice-summary-value"><?php echo number_format($prints['disAmount'], 2); ?></td>
                            </tr>
                            <?php } if($prints['sdisAmount'] > 0 || $prints['sdiscount'] > 0) { ?>
                            <tr>
                              <td colspan="7" class="df-invoice-summary-label">Special Discount</td>
                              <td class="df-invoice-summary-value">
                                <?php 
                                  if($prints['sdisAmount'] > 0){
                                      echo number_format($prints['sdisAmount'], 2); 
                                  }else{
                                      echo '0'; 
                                  }
                                ?>
                              </td>
                            </tr>
                            <?php } if($prints['delivery'] > 0) { ?>
                            <tr>
                              <td colspan="7" class="df-invoice-summary-label">Delivery Charge</td>
                              <td class="df-invoice-summary-value"><?php echo number_format($prints['delivery'], 2); ?></td>
                            </tr>
                            <?php } ?>
                            <tr>
                              <td colspan="7" class="df-invoice-summary-label">Grand Total</td>
                              <td class="df-invoice-summary-value"><?php echo number_format(round($prints['tAmount']), 2); ?></td>
                            </tr>
                            <tr style="text-align: center;">
                              <?php $twa = round(abs($prints['tAmount'])); ?>
                              <td colspan="8" class="text-left">
                                <span class="df-invoice-label">In Words:</span>
                                <strong><?php echo convertNumber($twa); ?></strong>
                              </td>
                            </tr>
                          </tbody>
                          <tbody>
                            <tr>
                              <td colspan="8" class="df-invoice-note">
                                <strong>Note / Remarks:</strong><br>
                                <?php echo $prints['note']; ?>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>

                    <!-- Signature Area -->
                    <div class="row df-invoice-signature-row">
                      <div class="col-md-3 col-sm-3 col-3">
                        <span class="df-invoice-signature-label">Received By</span>
                      </div>
                      <div class="col-md-6 col-sm-6 col-6">
                      </div>
                      <div class="col-md-3 col-sm-3 col-3">
                        <div class="df-invoice-signature-name"><?php echo $prints['name']; ?></div>
                        <span class="df-invoice-signature-label">Prepared By</span>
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