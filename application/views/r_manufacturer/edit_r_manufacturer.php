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
              <li class="breadcrumb-item active">Manufacturer</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Manufacturer Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo site_url("R_manufacturer/save") ?>">
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>DATE *</label>
                      <input type="text" name="date" class="form-control datepicker" value="<?php echo $service['r_date'] ?>" required >
                      <input type="hidden" name="mfid" class="form-control datepicker" value="<?php echo $service['mfid'] ?>" required >
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Manufacturer Type *</label>
                     <select class="form-control select2" name="mType" id="mType" >
                          <option value="">Select Manufacturer Type</option>
                          <option value="Own" <?=$title=="Own"?'selected':null?>>Own Manufacturer</option>
                          <option value="Vendor" <?=$title=="Vendor"?'selected':null?>>Vendor Manufacturer</option>
                          <option value="Others" <?=$title=="Others"?'selected':null?>>Others Manufacturer</option>
                          
                        </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Invoice *</label>
                     <select class="form-control select2" name="mCode" id="invoice" >
                          <option value="<?= $service['mCode']?>"><?= $service['mCode']?></option>
                        </select>
                    </div>
                    
                  </div>

                  <div class="row" >
                    <div class="col-md-12 col-sm-6 col-12">
                      <table id="mtable" class="table table-bordered table-striped">
                        <thead class="btn-default">
                           <tr>
                              <th>Raw Material</th>
                              <th width="10%">R-Quantity</th>
                              <th width="10%">C-Quantity</th>
                              <th>Finish Goods</th>
                              <th width="10%">F-Quantity</th>
                              <th width="10%">Receive</th>
                            </tr>
                        </thead>
                        <?php 
                        if($title=="Own"){
                        $mp = $this->db->select('manufacturer_mproduct.quantity,manufacturer_mproduct.r_item,manufacturer_mproduct.pid,products.pName,products.pCode')
                                  ->from('manufacturer_mproduct')
                                  ->join('products','products.pid = manufacturer_mproduct.pid','left')
                                  ->where('mfid',$service['mfid'])
                                  ->get()
                                  ->result();

                         $mnp = $this->db->select('manufacturer_product.quantity,manufacturer_product.c_item,manufacturer_product.pid,products.pName,products.pCode')
                                  ->from('manufacturer_product')
                                  ->join('products','products.pid = manufacturer_product.pid','left')
                                  ->where('mfid',$service['mfid'])
                                  ->get()
                                  ->result();
                        }elseif($title=="Vendor"){
                          $mp = $this->db->select('m_manufacturer_mproduct.quantity,m_manufacturer_mproduct.r_item,m_manufacturer_mproduct.pid,products.pName,products.pCode')
                                  ->from('m_manufacturer_mproduct')
                                  ->join('products','products.pid = m_manufacturer_mproduct.pid','left')
                                  ->where('mfid',$service['mfid'])
                                  ->get()
                                  ->result();

                         $mnp = $this->db->select('m_manufacturer_product.quantity,m_manufacturer_product.c_item,m_manufacturer_product.pid,products.pName,products.pCode')
                                  ->from('m_manufacturer_product')
                                  ->join('products','products.pid = m_manufacturer_product.pid','left')
                                  ->where('mfid',$service['mfid'])
                                  ->get()
                                  ->result();  
                        }elseif($title=="Others"){
                            $mp = $this->db->select('o_manufacturer_mproduct.quantity,o_manufacturer_mproduct.r_item,o_manufacturer_mproduct.pid,products.pName,products.pCode')
                                  ->from('o_manufacturer_mproduct')
                                  ->join('products','products.pid = o_manufacturer_mproduct.pid','left')
                                  ->where('mfid',$service['mfid'])
                                  ->get()
                                  ->result();

                         $mnp = $this->db->select('o_manufacturer_product.quantity,o_manufacturer_product.c_item,o_manufacturer_product.pid,products.pName,products.pCode')
                                  ->from('o_manufacturer_product')
                                  ->join('products','products.pid = o_manufacturer_product.pid','left')
                                  ->where('mfid',$service['mfid'])
                                  ->get()
                                  ->result();  
                        }
                        ?>
                        <tbody>
                            <tr>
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
                                    <input type='number' name='cItem[]' value="<?php echo $p->c_item; ?>" class='form-control'><input type='hidden' name='ppid[]' value='<?php echo $p->pid; ?>' class='form-control'>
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
                                    <input type='number' name='rItem[]' value="<?php echo $p->r_item; ?>" class='form-control'><input type='hidden' name='mpid[]' value='<?php echo $p->pid; ?>' class='form-control'>
                                    <?php } ?>
                                </td>
                            </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  
                  <div class="row" >
                    <div class="form-group col-md-4 col-sm-4 col-12">
                      <label>Notes</label>
                      <input type="text" class="form-control" name="note" value="<?= $service['r_note']?>" placeholder="If have any note">
                    </div>
                  </div>

                  <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;SUBMIT</button>
                    <a href="<?php echo site_url() ?>RManufacturer" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;BACK</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
<?php $this->load->view('footer/footer'); ?>