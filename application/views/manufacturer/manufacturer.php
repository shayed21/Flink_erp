<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Own Manufacturer</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Own Manufacturer</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <?php
    $exception = $this->session->userdata('exception');
    if(isset($exception))
    {
    echo $exception;
    $this->session->unset_userdata('exception');
    } ?>

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Own Manufacturer List</h3>
                <?php if($_SESSION['new_manufacture'] == 1){ ?>
                <a href="<?php echo site_url(); ?>newManufacturer" class="btn btn-primary" style="float: right;" ><i class="fa fa-plus"></i>&nbsp;Create</a>
                <?php } ?>
              </div>

              <div class="card-body">
                <table id="example" class="table table-striped table-bordered" >
                  <thead>
                    <tr>
                      <th style="width: 5%;">SN</th>
                      <th>Date</th>
                      <th>Invoice</th>
                      <th>Raw Material</th>
                      <th>R-Quantity</th>
                      <th>Finish Goods</th>
                      <th>F-Quantity</th>
                      <th>Notes</th>
                      <th>Status</th>
                      <th style="width: 10%;">ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach($manufacturer as $value){
                    $id = $value['mfid'];
                    $i++;

                    $mp = $this->db->select('manufacturer_mproduct.quantity,products.pName,products.pCode')
                                  ->from('manufacturer_mproduct')
                                  ->join('products','products.pid = manufacturer_mproduct.pid','left')
                                  ->where('mfid',$id)
                                  ->get()
                                  ->result();

                    $mnp = $this->db->select('manufacturer_product.quantity,products.pName,products.pCode')
                                  ->from('manufacturer_product')
                                  ->join('products','products.pid = manufacturer_product.pid','left')
                                  ->where('mfid',$id)
                                  ->get()
                                  ->result();
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo date('d-m-Y',strtotime($value['mDate'])) ?></td>
                      <td><?php echo $value['mCode']; ?></td>
                      <td>
                        <?php foreach($mnp as $p){ ?>
                        <?php echo $p->pName.'-'.$p->pCode; ?><br>
                        <?php } ?>
                      </td>
                      <td>
                        <?php foreach($mnp as $p){ ?>
                        <?php echo $p->quantity; ?><br>
                        <?php } ?>
                      </td>
                      <td>
                        <?php foreach($mp as $p){ ?>
                        <?php echo $p->pName.'-'.$p->pCode; ?><br>
                        <?php } ?>
                      </td>
                      <td>
                        <?php foreach($mp as $p){ ?>
                        <?php echo $p->quantity; ?><br>
                        <?php } ?>
                      </td>
                      <td><?php echo $value['note']; ?></td>
                      <td><?php echo $value['status']; ?></td>
                      <td>
                        <a class="btn btn-info btn-xs" href="<?php echo site_url().'viewManufacturer/'.$id; ?>"><i class="fa fa-eye"></i></a>
                        <?php if($value['status'] == 'Pending'){ ?>
                        <?php if($_SESSION['edit_manufacture'] == 1){ ?>
                        <a class="btn btn-success btn-xs" href="<?php echo site_url().'editManufacturer/'.$id; ?>"><i class="fa fa-edit"></i></a>
                        <?php } if($_SESSION['delete_manufacture'] == 1){ ?>
                        <a class="btn btn-danger btn-xs" href="<?php echo site_url('Manufacturer/delete_manufacturer').'/'.$id; ?>" onclick="return confirm('Are you sure you want to Delete this Manufacturer ?');" ><i class="fa fa-trash"></i></a>
                        <?php } if($_SESSION['approve_manufacture'] == 1){ ?>
                        <a class="btn btn-warning btn-xs" href="<?php echo site_url().'approveManufacturer/'.$id; ?>" onclick="return confirm('Are you sure you want to Approve this Manufacturer ?');" ><i class="fa fa-check"></i></a>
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
    </div>
  </div>
    
<?php $this->load->view('footer/footer'); ?>