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
                <div class="df-card-header">
                  <h3 class="card-title df-card-title">Purchase List</h3>
                  <div class="df-card-actions">
                    <?php if($_SESSION['new_purchase'] == 1){ ?>
                    <a href="<?php echo site_url('newPurchase'); ?>" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp;New Purchase</a>
                    <?php } ?>
                  </div>
                </div>
              </div>

              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered" >
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>P-No</th>
                      <th>Date</th>
                      <th>Party Name</th>
                      <th>Sales Ledger</th>
                      <th>Products</th>
                      <th>Unit Price</th>
                      <th>Quantity</th>
                      <th>Total</th>
                      <th>Paid</th>
                      <th>Due</th>
                      <th>Status</th>
                      <th style="width: 10%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach($purchase as $value){
                    $i++;
                    $pp = $this->db->select('purchase_product.quantity,products.pName,products.pCode,purchase_product.pprice')
                                  ->from('purchase_product')
                                  ->join('products','products.pid = purchase_product.pid','left')
                                  ->where('puid',$value['puid'])
                                  ->get()
                                  ->result();
                    
                    if($value['supType'] == 'G')
                      {
                      $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$value['supid'])->get()->row();
                      if($subaccount)
                        {
                        $pname = $subaccount->caType;
                        }
                      else
                        {
                        $pname = 'N/A';
                        }
                      }
                    else if($value['supType'] == 'L')
                      {
                      $chaccount = $this->db->select("cadetails")->FROM('child_atype')->where('caid',$value['supid'])->get()->row();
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
                    
                    if($value['slType'] == 'M')
                      {
                      $mainaccount = $this->db->select("scaType")->FROM('major_atype')->where('matid',$value['sLegder'])->get()->row();
                      if($mainaccount)
                        {
                        $slname = $mainaccount->scaType;
                        }
                      else
                        {
                        $slname = 'N/A';
                        }
                      }
                    else if($value['slType'] == 'G')
                      {
                      $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$value['sLegder'])->get()->row();
                      if($subaccount)
                        {
                        $slname = $subaccount->caType;
                        }
                      else
                        {
                        $slname = 'N/A';
                        }
                      }
                    else if($value['slType'] == 'L')
                      {
                      $chaccount = $this->db->select("cadetails")->FROM('child_atype')->where('caid',$value['sLegder'])->get()->row();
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
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value['challan']; ?></td>
                      <td><?php echo date('d-m-Y',strtotime($value['puDate'])); ?></td>
                      <td><?php echo $pname; ?></td>
                      <td><?php echo $slname; ?></td>
                      <td>
                        <?php foreach($pp as $p){ ?>
                        <?php echo $p->pName.'-'.$p->pCode; ?><br>
                        <?php } ?>
                      </td>
                      <td>
                        <?php foreach($pp as $p){ ?>
                        <?php echo $p->pprice; ?><br>
                        <?php } ?>
                      </td>
                      <td>
                        <?php foreach($pp as $p){ ?>
                        <?php echo $p->quantity; ?><br>
                        <?php } ?>
                      </td>
                      <td><?php echo number_format($value['tAmount'], 2) ?></td>
                      <td><?php echo number_format($value['pAmount'], 2) ?></td>
                      <td><?php echo number_format($value['dAmount'], 2); ?></td>
                      <?php if($value['status'] == 1){ 
                            echo '<td style="color:green;">'.'Approved'.'</td>'; 
                        } 
                        else{
                            echo '<td style="color:red;">'.'Pending'.'</td>';
                        }
                    
                        ?>
                      <td>
                        <div class="df-actions">
                          <a class="df-action df-action--view" href="<?php echo site_url().'viewPurchase/'.$value['puid']; ?>" title="View"><i class="fa fa-eye"></i></a>
                          <?php if($_SESSION['edit_purchase'] == 1){ ?>
                          <a class="df-action df-action--edit" href="<?php echo site_url().'editPurchase/'.$value['puid']; ?>" title="Edit"><i class="fa fa-edit"></i></a>
                          <?php } if($_SESSION['delete_purchase'] == 1){ ?>
                          <a class="df-action df-action--delete" href="<?php echo site_url('Purchase/delete_purchases').'/'.$value['puid'].'/'.$value['challan']; ?>" onclick="return confirm('Are you sure you want to delete this Purchase ?');" title="Delete"><i class="fa fa-trash"></i></a>
                          <?php } if($_SESSION['approve_purchase'] == 1){ ?>
                          <a class="df-action df-action--barcode" href="<?php echo site_url().'approvePurchase/'.$value['puid']; ?>" onclick="return confirm('Are you sure you want to Approve this Order ?');" title="Approve"><i class="fa fa-check"></i></a>
                          <?php } ?>
                        </div>
                      </td>
                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>
