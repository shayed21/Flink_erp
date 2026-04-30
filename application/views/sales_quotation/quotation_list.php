<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Sales Quotations</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Quotations</li>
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
                <h3 class="card-title">Quotation List</h3>
                <a href="<?php echo base_url(); ?>newSalesQuotation" class="btn btn-primary btn-sm float-right">
                  <i class="fas fa-plus"></i> New Quotation
                </a>
              </div>

              <div class="card-body">
                <?php if(isset($_SESSION['exception'])){ echo $_SESSION['exception']; unset($_SESSION['exception']);} ?>
                <style>
                  .sq-actions {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 4px;
                    justify-content: center;
                    min-width: 250px;
                  }
                  .sq-actions .btn {
                    min-width: 34px;
                  }
                  .sq-actions .btn-convert {
                    min-width: 92px;
                  }
                  .sq-actions .btn-sale {
                    min-width: 70px;
                  }
                </style>
                
                <div class="table-responsive">
                  <table id="mDataTable" class="table table-bordered table-striped table-hover">
                    <thead class="btn-primary">
                      <tr>
                        <th>SL</th>
                        <th>Quotation No</th>
                        <th>Date</th>
                        <th>Valid Until</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                      $i = 0;
                      if(isset($quotations) && !empty($quotations)){
                        foreach($quotations as $row){ 
                          $i++;
                          
                          if($row['custType'] == 'L'){
                            $customer = $this->db->select("cadetails,chMobile")->from('child_atype')->where('caid',$row['custid'])->get()->row();
                            $custName = $customer ? $customer->cadetails : 'N/A';
                          } else {
                            $customer = $this->db->select("caType")->from('sub_atype')->where('satid',$row['custid'])->get()->row();
                            $custName = $customer ? $customer->caType : 'N/A';
                          }
                          
                          $statusClass = '';
                          switch($row['status']){
                            case 'Draft': $statusClass = 'badge-secondary'; break;
                            case 'Sent': $statusClass = 'badge-info'; break;
                            case 'Accepted': $statusClass = 'badge-success'; break;
                            case 'Rejected': $statusClass = 'badge-danger'; break;
                            case 'Converted': $statusClass = 'badge-primary'; break;
                            case 'Expired': $statusClass = 'badge-warning'; break;
                            default: $statusClass = 'badge-secondary';
                          }
                      ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><strong><?php echo $row['quotation_no']; ?></strong></td>
                        <td><?php echo date('d/m/Y', strtotime($row['sqDate'])); ?></td>
                        <td>
                          <?php 
                          if($row['validUntil']){
                            $validDate = strtotime($row['validUntil']);
                            $today = strtotime(date('Y-m-d'));
                            $isExpired = $validDate < $today && $row['status'] != 'Converted';
                            echo date('d/m/Y', $validDate);
                            if($isExpired && $row['status'] != 'Expired') {
                              echo ' <span class="badge badge-warning">Expired</span>';
                            }
                          } else {
                            echo 'N/A';
                          }
                          ?>
                        </td>
                        <td><?php echo $custName; ?></td>
                        <td class="text-right"><?php echo number_format($row['tAmount'], 2); ?></td>
                        <td><span class="badge <?php echo $statusClass; ?>"><?php echo $row['status']; ?></span></td>
                        <td><?php echo $row['name']; ?></td>
                        <td class="text-center">
                          <div class="sq-actions">
                            <a href="<?php echo base_url().'viewSalesQuotation/'.$row['sqid']; ?>" class="btn btn-info btn-sm" title="View">
                              <i class="fas fa-eye"></i>
                            </a>
                            
                            <?php if($row['status'] != 'Converted' && $row['status'] != 'Rejected'){ ?>
                            <a href="<?php echo base_url().'editSalesQuotation/'.$row['sqid']; ?>" class="btn btn-warning btn-sm" title="Edit">
                              <i class="fas fa-edit"></i>
                            </a>
                            <?php } ?>
                            
                            <a href="<?php echo base_url().'duplicateSalesQuotation/'.$row['sqid']; ?>" class="btn btn-secondary btn-sm" title="Duplicate">
                              <i class="fas fa-copy"></i>
                            </a>
                            
                            <?php if($row['status'] != 'Converted'){ ?>
                            <div class="btn-group" title="Change Status">
                              <button type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-expanded="false" title="Change Status">
                                <i class="fas fa-exchange-alt"></i>
                              </button>
                              <div class="dropdown-menu">
                                <h6 class="dropdown-header">Change Status</h6>
                                <?php if($row['status'] != 'Draft'){ ?>
                                <a class="dropdown-item" href="<?php echo base_url().'quotationStatus/'.$row['sqid'].'/Draft'; ?>">
                                  <span class="badge badge-secondary">Draft</span>
                                </a>
                                <?php } ?>
                                <?php if($row['status'] != 'Sent'){ ?>
                                <a class="dropdown-item" href="<?php echo base_url().'quotationStatus/'.$row['sqid'].'/Sent'; ?>">
                                  <span class="badge badge-info">Sent</span>
                                </a>
                                <?php } ?>
                                <?php if($row['status'] != 'Accepted'){ ?>
                                <a class="dropdown-item" href="<?php echo base_url().'quotationStatus/'.$row['sqid'].'/Accepted'; ?>">
                                  <span class="badge badge-success">Accepted</span>
                                </a>
                                <?php } ?>
                                <?php if($row['status'] != 'Rejected'){ ?>
                                <a class="dropdown-item" href="<?php echo base_url().'quotationStatus/'.$row['sqid'].'/Rejected'; ?>">
                                  <span class="badge badge-danger">Rejected</span>
                                </a>
                                <?php } ?>
                              </div>
                            </div>
                            <?php } ?>
                            
                            <?php if($row['status'] != 'Converted' && $row['status'] != 'Rejected'){ ?>
                            <a href="<?php echo base_url().'convertQuotation/'.$row['sqid']; ?>" 
                               class="btn btn-success btn-sm btn-convert" 
                               title="Convert to Sale"
                               onclick="return confirm('Are you sure you want to convert this quotation to a Sales Invoice? Stock will be reduced for products.');">
                              <i class="fas fa-arrow-right"></i> Convert
                            </a>
                            <?php } ?>
                            
                            <?php if($row['status'] == 'Converted' && $row['converted_sale_id']){ ?>
                            <a href="<?php echo base_url().'viewSale/'.$row['converted_sale_id']; ?>" class="btn btn-primary btn-sm btn-sale" title="View Sale">
                              <i class="fas fa-file-invoice"></i> Sale
                            </a>
                            <?php } ?>
                            
                            <?php if($row['status'] != 'Converted'){ ?>
                            <a href="<?php echo base_url().'deleteSalesQuotation/'.$row['sqid']; ?>" 
                               class="btn btn-danger btn-sm" 
                               title="Delete"
                               onclick="return confirm('Are you sure you want to delete this quotation?');">
                              <i class="fas fa-trash"></i>
                            </a>
                            <?php } ?>
                          </div>
                        </td>
                      </tr>
                      <?php }} ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>
