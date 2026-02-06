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
                  <h3 class="card-title df-card-title">Sales List</h3>
                  <div class="df-card-actions">
                    <?php if($_SESSION['new_sale'] == 1){ ?>
                    <a href="<?php echo site_url('newSale') ?>" class="btn btn-primary"><i class="fa fa-plus"></i> New Sale</a>
                    <?php } ?>
                  </div>
                </div>
              </div>

              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered" >
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Invoice</th>
                      <th>Date</th>
                      <th>Party Name</th>
                      <!--<th>Sales Ledger</th>-->
                      <th>Bill Carete</th>
                      <th>Total</th>            
                      <!--<th>Paid</th>-->
                      <!--<th>Discount</th>-->
                      <!--<th>Due</th>-->
                      <th>Sale Type</th>
                      <th>Status</th>
                      <th style="width: 10%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($sales as $value){
                    $i++;
                    
                    $sp = $this->db->select('sale_product.quantity,products.pName,products.pCode,sale_product.sprice')
                                  ->from('sale_product')
                                  ->join('products','products.pid = sale_product.pid','left')
                                  ->where('said',$value['said'])
                                  ->get()
                                  ->result();
                    if($value['custType'] == 'G')
                      {
                      $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$value['custid'])->get()->row();
                      if($subaccount)
                        {
                        $pname = $subaccount->caType;
                        }
                      else
                        {
                        $pname = 'N/A';
                        }
                      }
                    else if($value['custType'] == 'L')
                      {
                      $chaccount = $this->db->select("cadetails,chMobile")->FROM('child_atype')->where('caid',$value['custid'])->get()->row();
                      if($chaccount)
                        {
                        $pname = $chaccount->cadetails.' ( '.$chaccount->chMobile.' )';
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
                    <tr style="background:<?= ($value['sstatus'] == 0)? '#f100002b':'';?>;">
                      <td><?php echo $i; ?></td>
                      <td><a href="<?php echo site_url().'viewSale/'.$value['said']; ?>"><?php echo $value['invoice']; ?></a></td>
                      <td><?php echo date('d-m-Y',strtotime($value['saDate'])); ?></td>
                      <td><?php echo $pname; ?></td>
                      <!--<td><?php echo $slname; ?></td>-->
                      <!--<td>-->
                      <!--  <?php foreach($sp as $p){ ?>-->
                      <!--  <?php echo $p->pName.'-'.$p->pCode; ?><br>-->
                      <!--  <?php } ?>-->
                      <!--</td>-->
                      <td><?php echo $value['name']; ?></td>
                      <td><?php echo number_format($value['tAmount'], 2); ?></td>
                      <!--<td><?php echo number_format($value['pAmount'], 2); ?></td>-->
                      <!--<td><?php echo number_format($value['disAmount'], 2); ?></td>-->
                      <!--<td><?php echo number_format($value['dAmount'], 2); ?></td>-->
                      <td>
                        <?php
                        if($value['status'] == 1){
                          echo '<span style="color:green">General</span>';
                        }else{
                          echo '<span style="color:blue">POS</span>';
                        } ?>
                      </td>
                      <?php if($value['sstatus'] == 1){ 
                            echo '<td style="color:green;">'.'Delivered'.'</td>'; 
                        } 
                        else{
                            echo '<td style="color:red;">'.'Pending'.'</td>';
                        }
                    
                        ?>
                      <td>
                        <div class="df-actions">
                          <?php if($value['status'] == 1){ ?>
                          <a class="df-action df-action--view" href="<?php echo site_url().'viewSale/'.$value['said']; ?>" title="View"><i class="fa fa-eye"></i></a>
                          <?php } else { ?>
                          <a class="df-action df-action--view" href="<?php echo site_url().'printPSale/'.$value['said']; ?>" title="Print"><i class="fa fa-eye"></i></a>
                          <?php } ?>
                          <?php if($_SESSION['edit_sale'] == 1 && $value['sstatus']==0){ ?>
                          <a class="df-action df-action--edit" href="<?php echo site_url().'editSale/'.$value['said']; ?>" title="Edit"><i class="fa fa-edit"></i></a>
                          <?php } if($_SESSION['delete_sale'] == 1){ ?>
                          <a class="df-action df-action--delete" href="<?php echo site_url('Sale/delete_sales').'/'.$value['said'].'/'.$value['invoice']; ?>" onclick="return confirm('Are you sure you want to Delete this Sales ?');" title="Delete"><i class="fa fa-trash"></i></a>
                          <?php } if($_SESSION['approve_sale'] == 1 && $value['sstatus'] == 0){ ?>
                          <a class="df-action" href="<?php echo site_url().'approveSale/'.$value['said']; ?>" onclick="return confirm('Are you sure you want to Approve this Order ?');" title="Approve" style="background:rgba(255,236,7,.15);color:#d4af00;"><i class="fa fa-check"></i></a>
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
