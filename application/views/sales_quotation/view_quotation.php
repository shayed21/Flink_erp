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
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>SalesQuotation">Quotations</a></li>
              <li class="breadcrumb-item active">View</li>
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
                <div class="float-right">
                  <?php if($prints['status'] != 'Converted' && $prints['status'] != 'Rejected'){ ?>
                  <a href="<?php echo base_url().'convertQuotation/'.$prints['sqid']; ?>" 
                     class="btn btn-success btn-sm"
                     onclick="return confirm('Are you sure you want to convert this quotation to a Sales Invoice? Stock will be reduced for products.');">
                    <i class="fas fa-arrow-right"></i> Convert to Sale
                  </a>
                  <a href="<?php echo base_url().'editSalesQuotation/'.$prints['sqid']; ?>" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <?php } ?>
                  <?php if($prints['status'] == 'Converted' && $prints['converted_sale_id']){ ?>
                  <a href="<?php echo base_url().'viewSale/'.$prints['converted_sale_id']; ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-file-invoice"></i> View Sale Invoice
                  </a>
                  <?php } ?>
                </div>
              </div>

              <div class="card-body">

                <style id="quotationPrintStyles">
                  @page {
                    size: A4;
                    margin: 10mm 10mm 12mm 10mm;
                  }
                  .df-invoice-wrapper {
                    background: #ffffff;
                    padding: 8px;
                  }
                  .df-invoice {
                    background: #ffffff;
                    border: none;
                    border-radius: 0;
                    padding: 8px 8px 36px;
                    color: #111111;
                    font-size: 12px;
                    font-family: "Segoe UI", Arial, sans-serif;
                  }
                  .df-logo {
                    display: block;
                    max-height: 96px;
                    width: auto;
                  }
                  .df-invoice-header {
                    border-bottom: none;
                    padding-bottom: 6px;
                    margin-bottom: 10px;
                  }
                  .df-header-left,
                  .df-header-right {
                    border: none;
                    border-radius: 0;
                    padding: 0;
                    min-height: auto;
                  }
                  .df-company-name {
                    font-size: 18px;
                    font-weight: 700;
                    margin-bottom: 2px;
                  }
                  .df-company-meta {
                    font-size: 12px;
                    color: #6b7280;
                    line-height: 1.4;
                  }
                  .df-invoice-title {
                    font-size: 24px;
                    font-weight: 700;
                    margin-bottom: 6px;
                    color: #2563eb;
                  }
                  .df-kv {
                    display: flex;
                    justify-content: flex-end;
                    gap: 8px;
                    margin-bottom: 2px;
                  }
                  .df-kv .label {
                    font-size: 12px;
                    color: #111111;
                    font-weight: 700;
                  }
                  .df-kv .value {
                    font-size: 12px;
                    font-weight: 600;
                    color: #111111;
                  }
                  .df-box {
                    border: none;
                    border-radius: 0;
                    padding: 0;
                    margin-bottom: 10px;
                  }
                  .df-box-title {
                    font-weight: 700;
                    margin-bottom: 4px;
                  }
                  .df-invoice-table {
                    margin-top: 6px;
                  }
                  .df-invoice-table thead th {
                    background: #ffffff;
                    color: #111111;
                    border: 1px solid #7a7a7a;
                    font-size: 12px;
                    font-weight: 700;
                    padding: 4px 6px;
                  }
                  .df-invoice-table td,
                  .df-invoice-table tfoot td {
                    border: 1px solid #7a7a7a;
                    padding: 4px 6px;
                  }
                  .df-right-summary {
                    border: none;
                    border-radius: 0;
                    padding: 0;
                    margin-top: 10px;
                  }
                  .df-right-summary table td {
                    font-size: 12px;
                    padding: 2px 4px;
                    border-top: 1px solid #7a7a7a;
                  }
                  .df-right-summary .label {
                    text-align: right;
                    color: #111111;
                  }
                  .df-right-summary .value {
                    text-align: right;
                    font-weight: 700;
                    color: #111111;
                  }
                  .df-sign-line {
                    border-top: 1px dashed #111111;
                    padding-top: 4px;
                    display: inline-block;
                    min-width: 300px;
                    text-align: center;
                    font-weight: 600;
                  }
                  .df-sign-wrap {
                    margin-top: 20px;
                    min-height: 72px;
                  }
                  .df-status-stamp {
                    margin-top: 14px;
                    margin-bottom: 12px;
                    display: inline-block;
                    font-size: 36px;
                    font-weight: 800;
                    line-height: 1;
                    padding: 2px 14px;
                    transform: rotate(-8deg);
                    letter-spacing: 2px;
                  }
                  .df-status-draft { border: 4px solid #6b7280; color: #6b7280; }
                  .df-status-sent { border: 4px solid #0891b2; color: #0891b2; }
                  .df-status-accepted { border: 4px solid #16a34a; color: #16a34a; }
                  .df-status-rejected { border: 4px solid #dc2626; color: #dc2626; }
                  .df-status-converted { border: 4px solid #2563eb; color: #2563eb; }
                  .df-status-expired { border: 4px solid #d97706; color: #d97706; }
                  .df-footer-row {
                    margin-top: 18px;
                    font-size: 12px;
                  }
                  .df-footer-line {
                    border-top: 1px solid #111111;
                    margin-top: 8px;
                    padding-top: 5px;
                  }
                  .df-quotation-notice {
                    background: #f0f9ff;
                    border: 1px solid #0891b2;
                    border-radius: 4px;
                    padding: 8px 12px;
                    margin-bottom: 10px;
                    font-size: 11px;
                    color: #0c4a6e;
                  }
                  .quotation-toolbar {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: 8px;
                    flex-wrap: wrap;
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
                    .df-logo {
                      -webkit-print-color-adjust: exact;
                      print-color-adjust: exact;
                    }
                    .df-invoice-table thead th,
                    .df-invoice-table td,
                    .df-invoice-table tfoot td {
                      border: 1px solid #000 !important;
                    }
                    .df-footer-fixed {
                      position: fixed;
                      left: 10mm;
                      right: 10mm;
                      bottom: 6mm;
                    }
                  }
                </style>

                <div class="df-invoice-wrapper">
                  <div id="print" class="df-invoice">
                    <?php
                    if($prints['custType'] == 'G') {
                      $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$prints['custid'])->get()->row();
                      if($subaccount) {
                        $pname = $subaccount->caType;
                        $paddress = 'N/A';
                        $pcontact = 'N/A';
                        $pcompany = 'N/A';
                      } else {
                        $pname = 'N/A';
                        $paddress = 'N/A';
                        $pcontact = 'N/A';
                        $pcompany = 'N/A';
                      }
                    } else if($prints['custType'] == 'L') {
                      $chaccount = $this->db->select("cadetails,chAddress,chMobile,chCompany")->FROM('child_atype')->where('caid',$prints['custid'])->get()->row();
                      if($chaccount) {
                        $pname = $chaccount->cadetails;
                        $pcompany = $chaccount->chCompany;
                        $paddress = $chaccount->chAddress;
                        $pcontact = $chaccount->chMobile;
                      } else {
                        $pname = 'N/A';
                        $pcompany = 'N/A';
                        $paddress = 'N/A';
                        $pcontact = 'N/A';
                      }
                    } else {
                      $pname = 'N/A';
                      $paddress = 'N/A';
                      $pcompany = 'N/A';
                      $pcontact = 'N/A';
                    }
                    ?>

                    <?php
                      $companyName = ($company && !empty($company->com_name)) ? $company->com_name : 'N/A';
                      $companyMobile = ($company && !empty($company->com_mobile)) ? $company->com_mobile : 'N/A';
                      $companyAddress = ($company && !empty($company->com_address)) ? $company->com_address : 'N/A';

                      $bankAccountName = ($company && isset($company->bank_account_name) && $company->bank_account_name) ? $company->bank_account_name : 'N/A';
                      $bankAccountNo = ($company && isset($company->bank_account_no) && $company->bank_account_no) ? $company->bank_account_no : 'N/A';
                      $bankBranch = ($company && isset($company->bank_branch) && $company->bank_branch) ? $company->bank_branch : 'N/A';
                      $bankRouting = ($company && isset($company->bank_routing) && $company->bank_routing) ? $company->bank_routing : 'N/A';

                      $subTotal = 0;
                      foreach($quotationp as $value) {
                        $subTotal += $value['tprice'];
                      }
                      $shippingCharge = isset($prints['delivery']) ? (float)$prints['delivery'] : 0;
                      $invoiceTax = (isset($prints['vAmount']) ? (float)$prints['vAmount'] : 0) + (isset($prints['aAmount']) ? (float)$prints['aAmount'] : 0);
                      $grandTotal = isset($prints['tAmount']) ? (float)$prints['tAmount'] : 0;
                    ?>

                    <div class="df-quotation-notice">
                      <strong>QUOTATION</strong> - This is a quotation and not an invoice. Prices and availability are subject to confirmation. 
                      <?php if($prints['validUntil']){ ?>
                      Valid until: <strong><?php echo date('d/m/Y', strtotime($prints['validUntil'])); ?></strong>
                      <?php } ?>
                    </div>

                    <div class="row df-invoice-header">
                      <div class="col-md-7 col-sm-7 col-7">
                        <div class="d-flex align-items-center df-header-left">
                          <?php if($company && $company->com_logo){ ?>
                            <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" class="df-logo" style="margin-right: 10px;">
                          <?php } ?>
                          <div>
                            <div class="df-company-name"><?php echo $companyName; ?></div>
                            <div class="df-company-meta">
                              <?php echo $companyAddress; ?><br>
                              Contact: <?php echo $companyMobile; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-5 col-sm-5 col-5 text-right">
                        <div class="df-header-right">
                          <div class="df-invoice-title">Quotation</div>
                          <div class="df-kv"><span class="label">Quotation No:</span> <span class="value"><?php echo $prints['quotation_no']; ?></span></div>
                          <div class="df-kv"><span class="label">Date:</span> <span class="value"><?php echo date('d/m/Y', strtotime($prints['sqDate'])); ?></span></div>
                          <?php if($prints['validUntil']){ ?>
                          <div class="df-kv"><span class="label">Valid Until:</span> <span class="value"><?php echo date('d/m/Y', strtotime($prints['validUntil'])); ?></span></div>
                          <?php } ?>
                          <div class="df-kv"><span class="label">Print Date:</span> <span class="value"><?php echo date('d-m-Y h:i:s A'); ?></span></div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-7 col-sm-7">
                        <div class="df-box">
                          <div class="df-box-title">Quotation To:</div>
                          <div><strong><?php echo $pcompany && $pcompany != 'N/A' ? $pcompany : $pname; ?></strong></div>
                          <div><?php echo $paddress && $paddress != 'N/A' ? $paddress : $companyAddress; ?></div>
                          <div><?php echo $pcontact && $pcontact != 'N/A' ? $pcontact : $companyMobile; ?></div>
                        </div>
                      </div>
                    </div>

                    <div class="row df-invoice-table">
                      <div class="col-12">
                        <table class="table mb-0">
                          <thead>
                            <tr>
                              <th style="width: 6%;">SL</th>
                              <th>Item</th>
                              <th style="width: 13%;" class="text-right">Quantity</th>
                              <th style="width: 14%;" class="text-right">Price (Tk)</th>
                              <th style="width: 12%;" class="text-right">Tax (Tk)</th>
                              <th style="width: 16%;" class="text-right">Total Amount (Tk)</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $i = 0;
                            $tq = 0;
                            $stotal = 0;
                            foreach ($quotationp as $value){
                            $i++;
                            ?>
                            <tr <?php if($i == 20 || $i == 40 || $i == 60){ ?>style="page-break-after: always;"<?php } ?>>
                              <?php
                                $rowBase = (float)$value['tprice'];
                                $rowTax = ($subTotal > 0) ? (($invoiceTax * $rowBase) / $subTotal) : 0;
                                $rowTotal = $rowBase;
                              ?>
                              <td><?php echo $i; ?></td>
                              <td><?php echo $value['pName']; ?></td>
                              <td class="text-right">
                                <?php echo round($value['quantity']); $tq += $value['quantity']; ?>
                                <?php if(isset($value['untName']) && $value['untName']){ echo ' '.$value['untName']; } else if(isset($value['sUnit'])){ echo ' '.$value['sUnit']; } ?>
                              </td>
                              <td class="text-right"><?php echo number_format($value['sprice'], 2); ?></td>
                              <td class="text-right"><?php echo number_format($rowTax, 2); ?></td>
                              <td class="text-right"><?php echo number_format($rowTotal, 2); $stotal += $rowTotal; ?></td>
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tfoot>
                            <tr>
                              <td colspan="2" class="text-right"><strong>Total</strong></td>
                              <td class="text-right"><strong><?php echo number_format($tq, 2); ?></strong></td>
                              <td class="text-right"></td>
                              <td class="text-right"></td>
                              <td class="text-right"><strong><?php echo number_format($stotal, 2); ?></strong></td>
                            </tr>
                          </tfoot>
                        </table>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6 col-sm-6 mt-2">
                        <div class="df-box">
                          <div><strong>Total Amount In Words</strong></div>
                          <?php $twa = round(abs($grandTotal)); ?>
                          <div><?php echo convertNumber($twa); ?></div>
                        </div>
                        <div class="df-box">
                          <div><strong>Note:</strong> <?php echo $prints['note'] ? $prints['note'] : '-'; ?></div>
                        </div>
                        <?php if($prints['terms']){ ?>
                        <div class="df-box">
                          <div><strong>Terms & Conditions:</strong></div>
                          <div><?php echo nl2br($prints['terms']); ?></div>
                        </div>
                        <?php } ?>
                        <div class="df-box">
                          <div class="df-box-title">Bank Account</div>
                          <div>Account Name: <?php echo $bankAccountName; ?></div>
                          <div>Account No: <?php echo $bankAccountNo; ?></div>
                          <div>Branch: <?php echo $bankBranch; ?></div>
                          <div>Routing: <?php echo $bankRouting; ?></div>
                        </div>
                        <div>
                          <?php
                          $statusClass = 'df-status-draft';
                          switch($prints['status']){
                            case 'Draft': $statusClass = 'df-status-draft'; break;
                            case 'Sent': $statusClass = 'df-status-sent'; break;
                            case 'Accepted': $statusClass = 'df-status-accepted'; break;
                            case 'Rejected': $statusClass = 'df-status-rejected'; break;
                            case 'Converted': $statusClass = 'df-status-converted'; break;
                            case 'Expired': $statusClass = 'df-status-expired'; break;
                          }
                          ?>
                          <span class="df-status-stamp <?php echo $statusClass; ?>"><?php echo strtoupper($prints['status']); ?></span>
                        </div>
                      </div>
                      <div class="col-md-6 col-sm-6 mt-2">
                        <div class="df-right-summary">
                          <table class="table table-borderless mb-0">
                            <tr><td class="label">Sub Total (Tk):</td><td class="value"><?php echo number_format($subTotal, 2); ?></td></tr>
                            <tr><td class="label">Shipping Charge (Tk):</td><td class="value"><?php echo number_format($shippingCharge, 2); ?></td></tr>
                            <tr><td class="label"><strong>Total (Tk):</strong></td><td class="value"><strong><?php echo number_format($grandTotal, 2); ?></strong></td></tr>
                          </table>
                        </div>
                      </div>
                    </div>

                    <div class="row df-sign-wrap">
                      <div class="col-md-6 col-sm-6 text-center">
                        <span class="df-sign-line">Prepared By</span><br>
                        <small><?php echo $prints['name']; ?></small>
                      </div>
                      <div class="col-md-6 col-sm-6 text-center">
                        <span class="df-sign-line">Authorised By</span>
                      </div>
                    </div>

                    <div class="df-footer-row df-footer-fixed">
                      <div>Thank you for your interest. We look forward to serving you.</div>
                      <div class="row df-footer-line">
                        <div class="col-md-4 col-sm-4">Prepared By- <?php echo $prints['name']; ?></div>
                        <div class="col-md-4 col-sm-4 text-center">Print Date: <?php echo date('d-m-Y h:i:s A'); ?></div>
                        <div class="col-md-4 col-sm-4 text-right">Page: 1/1</div>
                      </div>
                    </div>
                  </div>

                  <div class="row no-print">
                    <div class="col-12 quotation-toolbar">
                      <a href="javascript:void(0)" class="btn btn-primary" onclick="printQuotationPage()"><i class="fas fa-print"></i> Print</a>
                      <?php if($prints['status'] != 'Converted' && $prints['status'] != 'Rejected'){ ?>
                      <a href="<?php echo base_url().'convertQuotation/'.$prints['sqid']; ?>" 
                         class="btn btn-success"
                         onclick="return confirm('Are you sure you want to convert this quotation to a Sales Invoice?');">
                        <i class="fas fa-arrow-right"></i> Convert to Sale
                      </a>
                      <?php } ?>
                      <a href="<?php echo site_url('SalesQuotation') ?>" class="btn btn-danger"><i class="fas fa-arrow-left"></i> Back</a>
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

    for($i=0;$i<$number_length;$i++) {    
      $received_number_array[$i] = substr($number,$i,1);    
    }
    
    for($i=9-$number_length,$j=0;$i<9;$i++,$j++) { 
      $number_array[$i] = $received_number_array[$j]; 
    }
    $number_to_words_string = "";

    for($i=0,$j=1;$i<9;$i++,$j++) {
      if($i==0 || $i==2 || $i==4 || $i==7) {
        if($number_array[$j]==0 || $number_array[$i] == "1") {
          $number_array[$j] = intval($number_array[$i])*10+$number_array[$j];
          $number_array[$i] = 0;
        }
      }
    }
    $value = "";
    for($i=0;$i<9;$i++) {
      if($i==0 || $i==2 || $i==4 || $i==7) {    
        $value = $number_array[$i]*10; 
      } else { 
        $value = $number_array[$i];    
      }            
      if($value!=0) {
        $number_to_words_string.= $words["$value"]." ";
      }
      if($i==1 && $value!=0) {
        $number_to_words_string.= "Crores ";
      }
      if($i==3 && $value!=0) {
        $number_to_words_string.= "Lakhs ";
      }
      if($i==5 && $value!=0) {
        $number_to_words_string.= "Thousand ";
      }
      if($i==6 && $value!=0) {
        $number_to_words_string.= "Hundred ";
      }            
    }
    if($number_length>9) {
      $number_to_words_string = "Sorry This does not support more than 99 Crores";
    }
    return ucwords(strtolower($number_to_words_string)." Taka Only.");
  }
?>
<script type="text/javascript">
  function printQuotationPage() {
    var printContent = document.getElementById('print').innerHTML;
    var printStyles = document.getElementById('quotationPrintStyles').innerHTML;
    var printWindow = window.open('', '_blank', 'width=1000,height=700');
    if (!printWindow) {
      alert('Please allow popups to print the quotation.');
      return;
    }
    var html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Quotation Print</title>' +
      '<style>' + printStyles + '</style>' +
      '</head><body>' +
      '<div class="df-invoice-wrapper"><div class="df-invoice">' + printContent + '</div></div>' +
      '</body></html>';
    printWindow.document.open();
    printWindow.document.write(html);
    printWindow.document.close();

    printWindow.onload = function () {
      printWindow.focus();
      printWindow.print();
    };
    printWindow.onafterprint = function () {
      printWindow.close();
    };
  }
</script>
