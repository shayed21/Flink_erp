<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Payment Voucher</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Voucher</li>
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
                <h3 class="card-title">Payment Voucher List</h3>
                <?php if($_SESSION['new_pvoucher'] == 1){ ?>
                <a href="<?php echo site_url('newPVoucher') ?>" class="btn btn-outline-success" style="float: right;" ><i class="fa fa-plus" style="margin-right:10px;"></i>Create</a>
                <?php } ?>
              </div>

              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered" >
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Invoice</th>
                      <th>Date</th>
                      <th>Account</th>
                      <th>Debit</th>
                      <th>Credit</th>
                      <th>Narration</th>
                      <th style="width: 10%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($vaucher as $value) {
                    $i++;
                    $pvoucher = $this->db->select("catype,caid")
                                        ->FROM('voucher_particular')
                                        ->WHERE('vuid',$value['vuid'])
                                        ->get()
                                        ->result();
                    ?>
                    <tr class="gradeX">
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value['vuCode']; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($value['vuDate'])); ?></td>
                      <td>
                        <?php foreach($pvoucher as $pvalue){
                        if($pvalue->catype == 'L')
                          {
                          $account = $this->db->select("cadetails")
                                        ->FROM('child_atype')
                                        ->WHERE('caid',$pvalue->caid)
                                        ->get()
                                        ->row();
                          if($account)
                            {
                            $actype = $account->cadetails;
                            }
                          else
                            {
                            $actype = 'N/A';
                            }
                          }
                        else if($pvalue->catype == 'G')
                          {
                          $account = $this->db->select("caType")
                                        ->FROM('sub_atype')
                                        ->WHERE('satid',$pvalue->caid)
                                        ->get()
                                        ->row();
                          if($account)
                            {
                            $actype = $account->caType;
                            }
                          else
                            {
                            $actype = 'N/A';
                            }
                          }
                        else if($pvalue->catype == 'M')
                          {
                          $account = $this->db->select("scaType")
                                        ->FROM('major_atype')
                                        ->WHERE('matid',$pvalue->caid)
                                        ->get()
                                        ->row();
                          if($account)
                            {
                            $actype = $account->scaType;
                            }
                          else
                            {
                            $actype = 'N/A';
                            }
                          }
                        else
                          {
                          $actype = 'N/A';
                          }
                        ?>
                        <?php echo $actype; ?><br>
                        <?php } ?>
                      </td>
                      <td><?php echo number_format($value['tdAmount'], 2); ?></td>
                      <td><?php echo number_format($value['tcAmount'], 2); ?></td>
                      <td><?php echo $value['notes']; ?></td>
                      <td>
                        <a class="btn btn-info btn-xs" href="<?php echo site_url().'viewPVoucher/'.$value['vuid']; ?>"><i class="fa fa-eye"></i></a>
                        <?php if($_SESSION['edit_pvoucher'] == 1){ ?>
                        <a class="btn btn-success btn-xs" href="<?php echo site_url().'editPVoucher/'.$value['vuid']; ?>"><i class="fa fa-edit"></i></a>
                        <?php } if($_SESSION['delete_pvoucher'] == 1){ ?>
                        <a class="btn btn-danger btn-xs" href="<?php echo site_url('Voucher/payment_voucher_delete').'/'.$value['vuid']; ?>" onclick="return confirm('Are you sure you want to delete this Voucher ?');" ><i class="fa fa-trash"></i></a>
                        <?php } ?>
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