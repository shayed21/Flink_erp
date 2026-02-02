<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Costing</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Costing</li>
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
                <h3 class="card-title">Costing List</h3>
                <?php if($_SESSION['new_costing'] == 1){ ?>
                <a href="<?php echo site_url('newQuotation'); ?>" class="btn btn-primary" style="float: right;" ><i class="fa fa-plus"></i>&nbsp;New Costing</a>
                <?php } ?>
              </div>

              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered" >
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Q No.</th>
                      <th>Date</th>
                      <th>Party</th>
                      <th>Book</th>
                      <th>Quantity</th>
                      <th>Amount</th>
                      <th style="width: 10%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($quotation as $value) {
                    $id = $value['qutid'];
                    $i++;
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
                      $chaccount = $this->db->select("cadetails")->FROM('child_atype')->where('caid',$value['custid'])->get()->row();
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
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value['qinvoice']; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($value['qutDate'])) ?></td>
                      <td><?php echo $pname; ?></td>
                      <td><?php echo $value['pName']; ?></td>
                      <td><?php echo $value['bQuantity']; ?></td>
                      <td><?php echo number_format($value['tAmount'], 2) ?></td>
                      <td>
                        <a class="btn btn-info btn-xs" href="<?php echo site_url().'viewQuotation/'.$id; ?>"><i class="fa fa-eye"></i></a>
                        <?php if($value['status'] == 0){ ?>
                        <?php if($_SESSION['edit_costing'] == 1){ ?>
                        <a class="btn btn-success btn-xs" href="<?php echo site_url().'editQuotation/'.$id; ?>"><i class="fa fa-edit"></i></a>
                        <?php } if($_SESSION['delete_costing'] == 1){ ?>
                        <a class="btn btn-danger btn-xs" href="<?php echo site_url('Quotation/delete_quotation').'/'.$id; ?>" onclick="return confirm('Are you sure you want to Delete this Costing ?');" ><i class="fa fa-trash"></i></a>
                        <?php } if($_SESSION['approve_costing'] == 1){ ?>
                        <a class="btn btn-warning btn-xs" href="<?php echo site_url().'Quotation/approve_quotation/'.$id; ?>" onclick="return confirm('Are you sure you want to Approve this Costing ?');" ><i class="fa fa-check"></i></a>
                        <?php } } ?>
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