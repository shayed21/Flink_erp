<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Product Stock Report</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item active">Stock Report</li>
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
              <h3 class="card-title">Product Stock Report</h3>
            </div>

            <div class="card-body">
              <div class="row">
                <div class="col-md-7 col-sm-7 col-xs-12">
                  <form action="<?php echo base_url(); ?>stockReport" method="get">
                    <div class="row">
                      <input type="hidden" class="form-control" name="sType" value="1" required>
                      <div class="form-group col-md-5 col-sm-5 col-xs-12">
                        <label>Select Category *</label>
                        <select class="form-control select2" name="category" id="category" required>
                          <option value="">Select One</option>
                          <?php foreach($category as $value) { ?>
                          <option value="<?php echo $value['catid']; ?>"><?php echo $value['catName']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Select Sub Category</label>
                        <select class="form-control" name="scategory" id="scategory">
                          <option value="All">All Sub Category</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3 col-sm-3 col-xs-12">
                        <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i
                            class="fa fa-search-plus"></i>&nbsp;Search</button>
                      </div>
                    </div>
                  </form>
                </div>

                <div class="col-md-5 col-sm-5 col-xs-12">
                  <form action="<?php echo base_url(); ?>stockReport" method="get">
                    <div class="row">
                      <input type="hidden" class="form-control" name="sType" value="2" required>
                      <div class="form-group col-md-8 col-sm-8 col-xs-12">
                        <label>Select Product Type *</label>
                        <select class="form-control select2" name="ptype" required>
                          <option value="">Select One</option>
                          <option value="3">TLM Product</option>
                          <option value="1">Raw Product</option>
                          <option value="2">Finish Goods</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3 col-sm-3 col-xs-12">
                        <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i
                            class="fa fa-search-plus"></i>&nbsp;Search</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>

              <div id="">
                <div class="col-md-12 col-sm-12 col-12">
                  <?php if(isset($_GET['search'])){ ?>
                  <div class="box-header no-print" style="text-align: center;">
                    <h3 class="box-title"><b>Product Category : <?php echo $cat['catName']; ?></b></h3>
                  </div>
                  <?php }  ?>
                </div>
                <div class="col-md-12 col-sm-12 col-12">
                  <table id="example" class="table table-bordered" style="width:100%;">
                    <thead>
                      <tr>
                        <th style="width: 5%;">#SN.</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Opening</th>
                        <th>Own Production</th>
                        <th>Vendor Production</th>
                        <th>In Qty</th>
                        <th>Out Qty</th>
                        <th>Stock</th>
                        <th>D-Stock</th>
                        <th>Sale Price</th>
                        <th style="width: 10%;">Purchase Price</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 0;
                      $tpiq = 0;
                      $tpoq = 0;
                      $tpsq = 0;
                      $tpsp = 0;
                      $tppp = 0;
                      $tdpsq = 0;
                      
                      $tom = 0;
                      
                      $tvm = 0;
                      
                      $tStore = 0;
                      
                      foreach ($stock as $result){
                      $i++;
                      $pid = $result->pid;
                      $cid = $result->compid;
                      
                      $company = $this->db->select("compName")
                                       ->from('company')
                                       ->where('compid',$cid)
                                       ->get()
                                       ->row();
                                       
                      $store = $this->db->select("SUM(quantity) as tstore")
                                       ->from('store_product')
                                       ->where('pid',$pid)
                                       ->where('compid',$cid)
                                       ->get()
                                       ->row();
                                       
                      if($store->tstore > 0){
                          $sPro = $store->tstore;
                      }else{
                          $sPro = 0;
                      }
                        
                    // 1 is Own Manufactor, 2 is Vendor Manufacture, 3 is Receive/Partial Manufacture
                    // rm is raw materials, fm is finish materials
                        
                      $rm1 = $this->db->select("SUM(manufacturer_product.quantity) as rm1q,manufacturer.compid")
                                    ->from('manufacturer_product')
                                    ->join('manufacturer','manufacturer.mfid = manufacturer_product.mfid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                      if($rm1->rm1q > 0){
                          $total_raw1 = $rm1->rm1q;
                      }else{
                          $total_raw1 = '0';
                      }
                                    
                      $fm1 = $this->db->select("SUM(manufacturer_mproduct.quantity) as fm1q,m_manufacturer.compid")
                                    ->from('manufacturer_mproduct')
                                    ->join('m_manufacturer','m_manufacturer.mfid = manufacturer_mproduct.mfid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                      if($fm1->fm1q > 0){
                          $total_finish1 = $fm1->fm1q;
                      }else{
                          $total_finish1 = '0';
                      }
                      
                      $tom += ($total_raw1 + $total_finish1);
                                    
                      $rm2 = $this->db->select("SUM(o_manufacturer_product.quantity) as rm2q,o_manufacturer.compid")
                                    ->from('o_manufacturer_product')
                                    ->join('o_manufacturer','o_manufacturer.mfid = o_manufacturer_product.mfid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                     
                     if($rm2->rm2q > 0){
                          $total_raw2 = $rm2->rm2q;
                      }else{
                          $total_raw2 = '0';
                      }
                                    
                      $fm2 = $this->db->select("SUM(o_manufacturer_mproduct.quantity) as fm2q,o_manufacturer.compid")
                                    ->from('o_manufacturer_mproduct')
                                    ->join('o_manufacturer','o_manufacturer.mfid = o_manufacturer_mproduct.mfid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                     
                     if($fm2->fm2q > 0){
                          $total_finish2 = $fm2->fm2q;
                      }else{
                          $total_finish2 = '0';
                      }
                      
                      $tvm += ($total_raw2 + $total_finish2);
                                    
                      $pp = $this->db->select("SUM(purchase_product.quantity) as tpq,purchase.compid")
                                    ->from('purchase_product')
                                    ->join('purchase','purchase.puid = purchase_product.puid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();

                      $spp = $this->db->select("SUM(sale_product.quantity) as tsq,sales.compid")
                                    ->from('sale_product')
                                    ->join('sales','sales.said = sale_product.said','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                      
                      $rp = $this->db->select("SUM(returns_product.quantity) as trq,returns.compid")
                                    ->from('returns_product')
                                    ->join('returns','returns.srid = returns_product.srid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                      
                      $rpp = $this->db->select("SUM(preturns_product.quantity) as trq,preturns.compid")
                                    ->from('preturns_product')
                                    ->join('preturns','preturns.prid = preturns_product.prid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();

                      ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $result->pName.' ('.$result->pCode.')'; ?></td>
                        <td><?= $company->compName; ?></td>
                        <td><?= $sPro; $tStore += $sPro;?></td>
                        <td>
                          <?php
                                if($result->ptid == 1){
                                    echo $total_raw1;
                                }elseif($result->ptid == 2){
                                    echo $total_finish1;
                                }else{
                                    echo '0';
                                }    
                            ?>
                        </td>
                        <td>
                          <?php
                                if($result->ptid == 1){
                                    echo $total_raw2;
                                }elseif($result->ptid == 2){
                                    echo $total_finish2;
                                }else{
                                    echo '0';
                                }    
                            ?>
                        </td>
                        <td>
                          <?php if($pp && $rpp){ ?>
                          <?php echo ($pp->tpq - $rpp->trq); $tpiq += ($pp->tpq - $rpp->trq); ?>
                          <?php } else if($pp && !$rpp){ ?>
                          <?php echo ($pp->tpq); $tpiq += ($pp->tpq); ?>
                          <?php } else{ ?>
                          <?php echo '0'; $tpiq += '0'; ?>
                          <?php } ?>
                        </td>
                        <td>
                          <?php if($spp && $rp){ ?>
                          <?php echo ($spp->tsq-$rp->trq); $tpoq += ($spp->tsq-$rp->trq); ?>
                          <?php } else if($spp && !$rp){ ?>
                          <?php echo ($spp->tsq); $tpoq += ($spp->tsq); ?>
                          <?php } else{ ?>
                          <?php echo '0'; $tpoq += '0'; ?>
                          <?php } ?>
                        </td>
                        <td><?php echo $result->tquantity; $tpsq += $result->tquantity; ?></td>
                        <td><?php echo $result->dtquantity; $tdpsq += $result->dtquantity; ?></td>
                        <td>
                          <?php echo number_format(($result->tquantity*$result->sprice), 2); $tpsp += ($result->tquantity*$result->sprice); ?>
                        </td>
                        <td>
                          <?php echo number_format(($result->tquantity*$result->pprice), 2); $tppp += ($result->tquantity*$result->pprice); ?>
                        </td>
                      </tr>
                      <?php } ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th colspan="3" style="text-align: right;">Total</th>
                        <th><?php echo $tStore; ?></th>
                        <th><?php echo $tom; ?></th>
                        <th><?php echo $tvm; ?></th>
                        <th><?php echo $tpiq; ?></th>
                        <th><?php echo $tpoq; ?></th>
                        <th><?php echo $tpsq; ?></th>
                        <th><?php echo $tdpsq; ?></th>
                        <th><?php echo number_format($tpsp, 2); ?></th>
                        <th><?php echo number_format($tppp, 2); ?></th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div><br>
              <div id="print">
                <div class="row" id="header" style="display: none">
                  <div class="col-sm-12 col-md-12 col-12">
                    <div class="col-sm-12 col-md-12 col-12" style="text-align:center;">
                      <img src="<?php echo base_url().'upload/company/'.$wcompany->com_logo; ?>" style="width: 50%;">
                    </div>
                  </div><br>
                  <div class="col-sm-12 col-md-12 col-12" style="text-align:center;">
                    <h2>Stock Report</h2>
                  </div>

                  <div class="col-md-12 col-sm-12 col-12">
                    <?php if(isset($_GET['search'])){ ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Product Category : <?php echo $cat['catName']; ?></b></h3>
                    </div>
                    <?php }  ?>
                  </div>
                  <div class="col-md-12 col-sm-12 col-12">
                    <table id="example" class="table table-bordered" style="width:100%;">
                      <thead>
                        <tr>
                          <th style="width: 5%;">#SN.</th>
                          <th>Name</th>
                          <th>Location</th>
                          <th>Opening</th>
                          <th>Own Production</th>
                          <th>Vendor Production</th>
                          <th>In Qty</th>
                          <th>Out Qty</th>
                          <th>Stock</th>
                          <th>D-Stock</th>
                          <th>Sale Price</th>
                          <th style="width: 10%;">Purchase Price</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                      $i = 0;
                      $tpiq = 0;
                      $tpoq = 0;
                      $tpsq = 0;
                      $tpsp = 0;
                      $tppp = 0;
                      $tdpsq = 0;
                      
                      $tom = 0;
                      
                      $tvm = 0;
                      
                      $tStore = 0;
                      
                      foreach ($stock as $result){
                      $i++;
                      $pid = $result->pid;
                      $cid = $result->compid;
                      
                      $company = $this->db->select("compName")
                                       ->from('company')
                                       ->where('compid',$cid)
                                       ->get()
                                       ->row();
                                       
                      $store = $this->db->select("SUM(quantity) as tstore")
                                       ->from('store_product')
                                       ->where('pid',$pid)
                                       ->where('compid',$cid)
                                       ->get()
                                       ->row();
                                       
                      if($store->tstore > 0){
                          $sPro = $store->tstore;
                      }else{
                          $sPro = 0;
                      }
                        
                    // 1 is Own Manufactor, 2 is Vendor Manufacture, 3 is Receive/Partial Manufacture
                    // rm is raw materials, fm is finish materials
                        
                      $rm1 = $this->db->select("SUM(manufacturer_product.quantity) as rm1q,manufacturer.compid")
                                    ->from('manufacturer_product')
                                    ->join('manufacturer','manufacturer.mfid = manufacturer_product.mfid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                      if($rm1->rm1q > 0){
                          $total_raw1 = $rm1->rm1q;
                      }else{
                          $total_raw1 = '0';
                      }
                                    
                      $fm1 = $this->db->select("SUM(manufacturer_mproduct.quantity) as fm1q,m_manufacturer.compid")
                                    ->from('manufacturer_mproduct')
                                    ->join('m_manufacturer','m_manufacturer.mfid = manufacturer_mproduct.mfid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                      if($fm1->fm1q > 0){
                          $total_finish1 = $fm1->fm1q;
                      }else{
                          $total_finish1 = '0';
                      }
                      
                      $tom += ($total_raw1 + $total_finish1);
                                    
                      $rm2 = $this->db->select("SUM(o_manufacturer_product.quantity) as rm2q,o_manufacturer.compid")
                                    ->from('o_manufacturer_product')
                                    ->join('o_manufacturer','o_manufacturer.mfid = o_manufacturer_product.mfid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                     
                     if($rm2->rm2q > 0){
                          $total_raw2 = $rm2->rm2q;
                      }else{
                          $total_raw2 = '0';
                      }
                                    
                      $fm2 = $this->db->select("SUM(o_manufacturer_mproduct.quantity) as fm2q,o_manufacturer.compid")
                                    ->from('o_manufacturer_mproduct')
                                    ->join('o_manufacturer','o_manufacturer.mfid = o_manufacturer_mproduct.mfid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                     
                     if($fm2->fm2q > 0){
                          $total_finish2 = $fm2->fm2q;
                      }else{
                          $total_finish2 = '0';
                      }
                      
                      $tvm += ($total_raw2 + $total_finish2);
                                    
                      $pp = $this->db->select("SUM(purchase_product.quantity) as tpq,purchase.compid")
                                    ->from('purchase_product')
                                    ->join('purchase','purchase.puid = purchase_product.puid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();

                      $spp = $this->db->select("SUM(sale_product.quantity) as tsq,sales.compid")
                                    ->from('sale_product')
                                    ->join('sales','sales.said = sale_product.said','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                      
                      $rp = $this->db->select("SUM(returns_product.quantity) as trq,returns.compid")
                                    ->from('returns_product')
                                    ->join('returns','returns.srid = returns_product.srid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                      
                      $rpp = $this->db->select("SUM(preturns_product.quantity) as trq,preturns.compid")
                                    ->from('preturns_product')
                                    ->join('preturns','preturns.prid = preturns_product.prid','left')
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();

                      ?>
                        <tr>
                          <td><?php echo $i; ?></td>
                          <td><?php echo $result->pName.' ('.$result->pCode.')'; ?></td>
                          <td><?= $company->compName; ?></td>
                          <td><?= $sPro; $tStore += $sPro;?></td>
                          <td>
                            <?php
                                if($result->ptid == 1){
                                    echo $total_raw1;
                                }elseif($result->ptid == 2){
                                    echo $total_finish1;
                                }else{
                                    echo '0';
                                }    
                            ?>
                          </td>
                          <td>
                            <?php
                                if($result->ptid == 1){
                                    echo $total_raw2;
                                }elseif($result->ptid == 2){
                                    echo $total_finish2;
                                }else{
                                    echo '0';
                                }    
                            ?>
                          </td>
                          <td>
                            <?php if($pp && $rpp){ ?>
                            <?php echo ($pp->tpq - $rpp->trq); $tpiq += ($pp->tpq - $rpp->trq); ?>
                            <?php } else if($pp && !$rpp){ ?>
                            <?php echo ($pp->tpq); $tpiq += ($pp->tpq); ?>
                            <?php } else{ ?>
                            <?php echo '0'; $tpiq += '0'; ?>
                            <?php } ?>
                          </td>
                          <td>
                            <?php if($spp && $rp){ ?>
                            <?php echo ($spp->tsq-$rp->trq); $tpoq += ($spp->tsq-$rp->trq); ?>
                            <?php } else if($spp && !$rp){ ?>
                            <?php echo ($spp->tsq); $tpoq += ($spp->tsq); ?>
                            <?php } else{ ?>
                            <?php echo '0'; $tpoq += '0'; ?>
                            <?php } ?>
                          </td>
                          <td><?php echo $result->tquantity; $tpsq += $result->tquantity; ?></td>
                          <td><?php echo $result->dtquantity; $tdpsq += $result->dtquantity; ?></td>
                          <td>
                            <?php echo number_format(($result->tquantity*$result->sprice), 2); $tpsp += ($result->tquantity*$result->sprice); ?>
                          </td>
                          <td>
                            <?php echo number_format(($result->tquantity*$result->pprice), 2); $tppp += ($result->tquantity*$result->pprice); ?>
                          </td>
                        </tr>
                        <?php } ?>
                      </tbody>
                      <tfoot>
                        <tr>
                          <th colspan="3" style="text-align: right;">Total</th>
                          <th><?php echo $tStore; ?></th>
                          <th><?php echo $tom; ?></th>
                          <th><?php echo $tvm; ?></th>
                          <th><?php echo $tpiq; ?></th>
                          <th><?php echo $tpoq; ?></th>
                          <th><?php echo $tpsq; ?></th>
                          <th><?php echo $tdpsq; ?></th>
                          <th><?php echo number_format($tpsp, 2); ?></th>
                          <th><?php echo number_format($tppp, 2); ?></th>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                </div><br>
              </div><br>
              <div class="form-group col-md-12" style="text-align: center;margin-top: 20px">
                <a href="javascript:void(0)" style="width: 100px;" value="Print" onclick="printDiv('print')"
                  class="btn btn-primary"><i class="fa fa-print"> </i> Print</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php $this->load->view('footer/footer'); ?>

<script type="text/javascript">
  $(document).ready(function() {
    $('#category').change(function() {
      var id = $('#category').val();
      var url = "<?php echo base_url(); ?>Product/get_subcategory_data";
      // alert(url);alert(id);
      $.ajax({
        method: "POST",
        url: url,
        dataType: 'json',
        data: {
          "id": id
        },
        success: function(data) {
          console.log(data);
          $('#scategory').removeAttr("disabled")
          var HTML = "<option value='All'>All Sub Category</option>";
          for (var key in data) {
            if (data.hasOwnProperty(key)) {
              HTML += "<option value='" + data[key]["scatid"] + "'>" + data[key]["scatName"] +
              "</option>";
            }
          }
          $("#scategory").html(HTML);
        },
        error: function(data) {
          alert('error');
        }
      });
    });
  });
</script>