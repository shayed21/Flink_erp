<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Manufacturer</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active"><?=$title?></li>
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
                <h3 class="card-title"><?=$title?> List</h3>
                <a href="<?php echo site_url(); ?>RManufacturer" class="btn btn-info ml-3">&nbsp;Own Manufacturer List</a>
                <a href="<?php echo site_url('R_manufacturer/others_manufacturer'); ?>" class="btn btn-success ml-3">&nbsp;Others Manufacturer List</a>
                <?php if($_SESSION['new_mreceive'] == 1){ ?>
                <a href="<?php echo site_url(); ?>newRManufacturer" class="btn btn-primary" style="float: right;" ><i class="fa fa-plus"></i>&nbsp;New <?=$title?></a>
                <?php } ?>
              </div>

              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered" >
                   <thead>
                    <tr>
                      <th style="width: 5%;">SN</th>
                      <th>Date</th>
                      <th>Invoice</th>
                      <th>Raw Material</th>
                      <th>R-Qty</th>
                      <th>C-Qty</th>
                      <th>Finish Goods</th>
                      <th>F-Qty</th>
                      <th>R-Qty</th>
                      <th>Notes</th>
                      <th style="width: 13%;">ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach($manufacturer as $value){
                    $id = $value['mfid'];
                    $i++;
                    
                    $mp = $this->db->select('m_manufacturer_mproduct.quantity,m_manufacturer_mproduct.r_item,products.pName,products.pCode')
                                  ->from('m_manufacturer_mproduct')
                                  ->join('products','products.pid = m_manufacturer_mproduct.pid','left')
                                  ->where('mfid',$id)
                                  ->get()
                                  ->result();

                    $mnp = $this->db->select('m_manufacturer_product.quantity,m_manufacturer_product.c_item,products.pName,products.pCode')
                                  ->from('m_manufacturer_product')
                                  ->join('products','products.pid = m_manufacturer_product.pid','left')
                                  ->where('mfid',$id)
                                  ->get()
                                  ->result();
                    if($value['r_date']!=null){
                   
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo date('d-m-Y',strtotime($value['r_date'])) ?></td>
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
                        <?php foreach($mnp as $p){ ?>
                        <?php echo $p->c_item; ?><br>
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
                      <td>
                        <?php foreach($mp as $p){ ?>
                        <?php echo $p->r_item; ?><br>
                        <?php } ?>
                      </td>
                      <td><?php echo $value['r_note']; ?></td>
                      <td>
                        <a class="btn btn-warning btn-xs <?=$value['status']=='stop'?'disabled':null?>" href="<?php echo site_url().'R_manufacturer/status/'.$id.'/2'; ?>"><i class="fa fa-ban" aria-hidden="true"></i></a>
                        <a class="btn btn-info btn-xs" href="<?php echo site_url().'R_manufacturer/viewRManufacturer/'.$id.'/2'; ?>"><i class="fa fa-eye"></i></a>
                        <?php if($_SESSION['edit_mreceive'] == 1){ ?>
                        <a class="btn btn-success btn-xs" href="<?php echo site_url().'R_manufacturer/editRManufacturer/'.$id.'/2'; ?>"><i class="fa fa-edit"></i></a>
                        <?php } if($_SESSION['delete_mreceive'] == 1){ ?>
                        <a class="btn btn-danger btn-xs" href="<?php echo site_url('R_manufacturer/delete').'/'.$id.'/2'; ?>" onclick="return confirm('Are you sure you want to Delete this Manufacturer ?');" ><i class="fa fa-trash"></i></a>
                        <?php } ?>
                      </td>
                    </tr>
                    <?php } }?>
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