<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Sale Return</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Sale Return</li>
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
                <h3 class="card-title">Sale Return List</h3>
                <?php if($_SESSION['new_sreturn'] == 1){ ?>
                <a href="<?php echo site_url('newReturn') ?>" class="btn" style="float: right;background-color:#a700b2; color: white;" ><i class="fa fa-plus" style="margin-right:10px;"></i>Create</a>
                <?php } ?>
              </div>

              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered" >
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Date</th>
                      <th>R-Inv. No.</th>
                      <th>Inv. No.</th>
                      <th>Party Name</th>
                      <th>Return Ledger</th>
                      <th>Total</th>
                      <th>Charge</th>
                      <th>Paid</th>
                      <th style="width: 10%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($return as $value) {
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
                    <tr class="gradeX" style="border: 1px solid #000;">
                      <td><?php echo $i; ?></td>
                      <td><?php echo date('d-m-Y',strtotime($value['srDate'])); ?></td>
                      <td><?php echo $value['srCode']; ?></td>
                      <td><?php echo $value['invoice']; ?></td>
                      <td><?php echo $pname; ?></td>
                      <td><?php echo $slname; ?></td>
                      <td><?php echo number_format($value['tAmount'], 2); ?></td>
                      <td><?php echo number_format($value['scAmount'], 2); ?></td>
                      <td><?php echo number_format($value['pAmount'], 2); ?></td>
                      <td>
                        <a class="btn btn-info btn-xs" href="<?php echo site_url('viewReturn').'/'.$value['srid'] ?>"><i class="fa fa-eye"></i></a>
                        <?php if($_SESSION['delete_sreturn'] == 1){ ?>
                        <!--<a class=" btn btn-success btn-xs" href="<?php echo site_url('editReturn').'/'.$value['srid'] ?>"><i class="fa fa-edit"></i></a>-->
                        <a class="btn btn-danger btn-xs" href="<?php echo site_url('Returns/delete_returns').'/'.$value['srid'].'/'.$value['srCode']; ?>" onclick="return confirm('Are you sure you want to Delete this Returns ?');" ><i class="fa fa-trash"></i></a>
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