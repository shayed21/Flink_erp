<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Damage Report</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Damage Report</li>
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
                <h3 class="card-title">Damage Report</h3>
                <!--<a class="btn btn-primary" href="<?php echo site_url('Product/stock_product_export'); ?>" style="float: right" ><i class="far fa-file-excel"></i> Export Excel</a>-->
              </div>

              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 col-sm-6 col-xs-12">
                  <form action="<?php echo base_url(); ?>damageStock" method="get">
                    <div class="row">
                    <input type="hidden" class="form-control" name="sType" value="1" required >
                      <div class="form-group col-md-8 col-sm-8 col-xs-12">
                        <label>Select Category *</label>
                        <select class="form-control select2" name="category" required >
                          <option value="">Select One</option>
                          <?php foreach($category as $value) { ?>
                          <option value="<?php echo $value['catid']; ?>"><?php echo $value['catName']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="form-group col-md-3 col-sm-3 col-xs-12">
                        <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                      </div>
                    </div>
                  </form>
                  </div>
                  
                  <div class="col-md-6 col-sm-6 col-xs-12">
                  <form action="<?php echo base_url(); ?>damageStock" method="get">
                    <div class="row">
                      <input type="hidden" class="form-control" name="sType" value="2" required >
                      <div class="form-group col-md-8 col-sm-8 col-xs-12">
                        <label>Select Product Type *</label>
                        <select class="form-control select2" name="ptype" required >
                            <option value="">Select One</option>
                            <option value="1">Raw Product</option>
                            <option value="2">Finish Product</option>
                            <option value="3">TLM Product</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3 col-sm-3 col-xs-12">
                        <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                      </div>
                    </div>
                  </form>
                  </div>
                </div>
                
                <div id="print">
                  <table id="example" class="table table-responsive table-bordered" style="width:100%;">
                    <thead>
                      <tr>
                        <th style="width: 5%;">#SN.</th>
                        <th>Product Code</th>
                        <th>Name</th>
                        <th>Stock</th>
                        <th>Damage</th>
                        <th>Current Stock</th>
                        <th>Remarks</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 0;
                      $tpsq = 0;
                      $tdpsq = 0;
                      $trpsq = 0;
                      foreach ($stock as $result){
                      $i++;
                      $pid = $result->pid;
                      $cid = $result->compid;

                      $pp = $this->db->select("SUM(quantity) as tpq")
                                    ->from('purchase_product')
                                    ->where('pid',$pid)
                                    ->get()
                                    ->row();

                      $spp = $this->db->select("SUM(quantity) as tsq")
                                    ->from('sale_product')
                                    ->where('pid',$pid)
                                    ->get()
                                    ->row();
                      
                      $rp = $this->db->select("SUM(quantity) as trq")
                                    ->from('returns_product')
                                    ->where('pid',$pid)
                                    ->get()
                                    ->row();
                      
                      $rpp = $this->db->select("SUM(quantity) as trq")
                                    ->from('preturns_product')
                                    ->where('pid',$pid)
                                    ->get()
                                    ->row();
                    $cur = ($pp->tpq + $rp->trq) - ($spp->tsq + $rpp->trq)

                      ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $result->pCode; ?></td>
                        <td><?php echo $result->pName; ?></td>
                        <td><?php echo $cur; $tpsq += ($cur); ?></td>
                        <td><?php echo $result->quantity; $tdpsq += $result->quantity; ?></td>
                        <td><?php echo $cur - $result->quantity; $trpsq += ($cur - $result->quantity); ?></td>
                        <td><?php echo $result->remark; ?></td>
                      </tr>
                      <?php } ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th colspan="3" style="text-align: right;" >Total</th>
                        <th><?php echo $tpsq; ?></th>
                        <th><?php echo $tdpsq; ?></th>
                        <th><?php echo $trpsq; ?></th>
                        <th></th>
                      </tr>
                    </tfoot>
                  </table>
                </div><br>
                <div class="form-group col-md-12" style="text-align: center;margin-top: 20px">
                  <a href="javascript:void(0)" style="width: 100px;" value="Print" onclick="printDiv('print')" class="btn btn-primary"><i class="fa fa-print"> </i>  Print</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>