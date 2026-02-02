<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Product Details Report</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Stock Details Report</li>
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
                <h3 class="card-title">Product Stock Details Report</h3>
                <!--<a class="btn btn-primary" href="<?php echo site_url('Product/stock_product_export'); ?>" style="float: right" ><i class="far fa-file-excel"></i> Export Excel</a>-->
              </div>

              <div class="card-body">
                <div class="row">
                  <div class="col-md-7 col-sm-7 col-xs-12">
                  <form action="<?php echo base_url(); ?>stockDetailsReport" method="get">
                    <div class="row">
                    <input type="hidden" class="form-control" name="sType" value="1" required >
                      <div class="form-group col-md-5 col-sm-5 col-xs-12">
                        <label>Select Category *</label>
                        <select class="form-control select2" name="category" id="category" required >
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
                        <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                      </div>
                    </div>
                  </form>
                  </div>
                  
                  <div class="col-md-5 col-sm-5 col-xs-12">
                  <form action="<?php echo base_url(); ?>stockDetailsReport" method="get">
                    <div class="row">
                      <input type="hidden" class="form-control" name="sType" value="2" required >
                      <div class="form-group col-md-8 col-sm-8 col-xs-12">
                        <label>Select Product Type *</label>
                        <select class="form-control select2" name="ptype" required >
                            <option value="">Select One</option>
                            <option value="3">TLM Product</option>
                            <option value="1">Raw Product</option>
                            <option value="2">Finish Goods</option>
                        </select>
                      </div>
                      <div class="form-group col-md-3 col-sm-3 col-xs-12">
                        <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                      </div>
                    </div>
                  </form>
                  </div>
                </div>
                
                <div id="">
                    
                    <div class="row" id="header" style="display: none">
                      <div class="col-sm-12 col-md-12 col-12">
                        <div class="col-sm-12 col-md-12 col-12" style="text-align:center;">
                          <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="width: 50%;">
                        </div>
                      </div><br>
                      <div class="col-sm-12 col-md-12 col-12" style="text-align:center;">
                        <h2>Stock Report</h2>
                      </div>
                    </div><br>
                    <div class="col-md-12 col-sm-12 col-12">
                    <?php if(isset($_GET['search'])){ ?>
                    <div class="box-header no-print" style="text-align: center;">
                      <h3 class="box-title"><b>Product Category : <?php echo $cat['catName']; ?></b></h3>
                    </div>
                    <?php }  ?>
                    </div>
                    <div class="col-sm-12 col-md-12 col-12">
                    <table id="table1" class="table table-bordered" style="width:100%;">
                    <thead>
                      <tr>
                        <th style="width: 3%;">#SN.</th>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th>Showroom Stock</th>
                        <th>Store Stock</th>
                        <th>Total Stock</th>
                        <th>MRP</th>
                        <th>Total Amount (MRP)</th>
                        <th>Wholesale Price</th>
                        <th>Total Amount (Wholesale)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 0;
                      $TshowRoomStock = 0;
                      $TstoreStock = 0;
                      $showRoomStock = 0;
                      $storeStock = 0;
                      $totalMRP = 0;
                      $Tmrp = 0;
                      $totalW = 0;
                      $Tw = 0;
                      $tom = 0;
                      
                      $tvm = 0;
                      
                      $tStore = 0;
                      
                      $totalStock = 0;
                      $TtotalStock = 0;
                      
                      foreach ($stock as $result){
                      $i++;
                      $pid = $result->pid;
                      $cid = $result->compid;
                      
                      if($cid == 6){ //showroom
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
                            }
                           else{
                              $sPro = 0;
                            }
                            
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
                            $fdel = $this->db->select("SUM(delivery_product.quantity) as tfdq,delivery.compid,delivery.reqType")
                                    ->from('delivery_product')
                                    ->join('delivery','delivery.did = delivery_product.did','left')
                                    ->where('reqType',2)
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                            $rdel = $this->db->select("SUM(delivery_product.quantity) as tfdq,delivery.compid,delivery.reqType")
                                    ->from('delivery_product')
                                    ->join('delivery','delivery.did = delivery_product.did','left')
                                    ->where('reqType',1)
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                                    
                            if($fdel){
                                $totalFReq = $fdel->tfdq;
                            }else{
                                $totalFReq = 0;
                            }
                            if($rdel){
                                $totalRReq = $rdel->tfdq;
                            }else{
                                $totalRReq = 0;
                            }
                            
                            
                            if($pp){
                                $totalPurchase = $pp->tpq;
                            }else{
                                $totalPurchase = 0;
                            }
                            if($spp){
                                $totalSale = $spp->tsq;
                            }else{
                                $totalSale = 0;
                            }
                            if($rp){
                                $totalSaleReturn = $rp->trq;
                            }else{
                                $totalSaleReturn = 0;
                            }
                            if($rpp){
                                $totalPurReturn = $rpp->trq;
                            }else{
                                $totalPurReturn = 0;
                            }
                            
                            $showRoomStock = $result->showStock + ($sPro + $totalPurchase + $totalSaleReturn) - ($totalSale + $totalPurReturn);
                            
                          }
                      elseif($cid == 4 || $cid == 7){ //store raw & finish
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
                            }
                           else{
                              $sPro = 0;
                            }
                            
                            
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
                            $fdel = $this->db->select("SUM(delivery_product.quantity) as tfdq,delivery.compid,delivery.reqType")
                                    ->from('delivery_product')
                                    ->join('delivery','delivery.did = delivery_product.did','left')
                                    ->where('reqType',2)
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                            $rdel = $this->db->select("SUM(delivery_product.quantity) as tfdq,delivery.compid,delivery.reqType")
                                    ->from('delivery_product')
                                    ->join('delivery','delivery.did = delivery_product.did','left')
                                    ->where('reqType',1)
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                                    
                            if($fdel){
                                $totalFReq = $fdel->tfdq;
                            }else{
                                $totalFReq = 0;
                            }
                            if($rdel){
                                $totalRReq = $rdel->tfdq;
                            }else{
                                $totalRReq = 0;
                            }
                            
                            
                            if($pp){
                                $totalPurchase = $pp->tpq;
                            }else{
                                $totalPurchase = 0;
                            }
                            if($spp){
                                $totalSale = $spp->tsq;
                            }else{
                                $totalSale = 0;
                            }
                            if($rp){
                                $totalSaleReturn = $rp->trq;
                            }else{
                                $totalSaleReturn = 0;
                            }
                            if($rpp){
                                $totalPurReturn = $rpp->trq;
                            }else{
                                $totalPurReturn = 0;
                            }
                            
                            $storeStock = ($sPro + $totalPurchase + $totalSaleReturn) - ($totalSale + $totalPurReturn);
                            
                          }
                    //   else{
                    //       $company = $this->db->select("compName")
                    //                   ->from('company')
                    //                   ->where('compid',$cid)
                    //                   ->get()
                    //                   ->row();
                      
                                       
                    //   $store = $this->db->select("SUM(quantity) as tstore")
                    //                   ->from('store_product')
                    //                   ->where('pid',$pid)
                    //                   ->where('compid',$cid)
                    //                   ->get()
                    //                   ->row();
                                       
                    //   if($store->tstore > 0){
                    //       $sPro = $store->tstore;
                    //   }else{
                    //       $sPro = 0;
                    //   }
                                    
                    //   $pp = $this->db->select("SUM(purchase_product.quantity) as tpq,purchase.compid")
                    //                 ->from('purchase_product')
                    //                 ->join('purchase','purchase.puid = purchase_product.puid','left')
                    //                 ->where('pid',$pid)
                    //                 ->where('compid',$cid)
                    //                 ->get()
                    //                 ->row();

                    //   $spp = $this->db->select("SUM(sale_product.quantity) as tsq,sales.compid")
                    //                 ->from('sale_product')
                    //                 ->join('sales','sales.said = sale_product.said','left')
                    //                 ->where('pid',$pid)
                    //                 ->where('compid',$cid)
                    //                 ->get()
                    //                 ->row();
                      
                    //   $rp = $this->db->select("SUM(returns_product.quantity) as trq,returns.compid")
                    //                 ->from('returns_product')
                    //                 ->join('returns','returns.srid = returns_product.srid','left')
                    //                 ->where('pid',$pid)
                    //                 ->where('compid',$cid)
                    //                 ->get()
                    //                 ->row();
                      
                    //   $rpp = $this->db->select("SUM(preturns_product.quantity) as trq,preturns.compid")
                    //                 ->from('preturns_product')
                    //                 ->join('preturns','preturns.prid = preturns_product.prid','left')
                    //                 ->where('pid',$pid)
                    //                 ->where('compid',$cid)
                    //                 ->get()
                    //                 ->row();
                    //   }
                      
                      $totalStock = $showRoomStock + $storeStock;

                      ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $result->pCode; ?></td>
                        <td><?php echo $result->pName; ?></td>
                        <td><?php echo $showRoomStock;$TshowRoomStock += $showRoomStock;?></td>
                        <td><?php echo $storeStock;$TstoreStock += $storeStock;?></td>
                        <td><?php echo $totalStock;$TtotalStock += $totalStock;?></td>
                        <td><?= ($result->rprice > 0)? $tmrp = $result->rprice:$tmrp = 0;$totalMRP += $tmrp;?></td>
                        <td><?= number_format((intval($totalStock) * floatval($tmrp)), 2);$Tmrp += (intval($totalStock) * floatval($tmrp));?></td>
                        <td><?= ($result->sprice > 0)? $tw = $result->sprice:$tw = 0;$totalW += $tw;?></td>
                        <td><?= number_format((intval($totalStock) * floatval($tw)), 2);$Tw += (intval($totalStock) * floatval($tw));?></td>
                      </tr>
                      <?php } ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th colspan="3" style="text-align: right;" >Total</th>
                        <th><?php echo $TshowRoomStock; ?></th>
                        <th><?php echo $TstoreStock; ?></th>
                        <th><?php echo $TtotalStock; ?></th>
                        <th><?php echo number_format($totalMRP, 2); ?></th>
                        <th><?php echo number_format($Tmrp, 2); ?></th>
                        <th><?php echo number_format($totalW, 2); ?></th>
                        <th><?php echo number_format($Tw, 2); ?></th>
                      </tr>
                    </tfoot>
                  </table>
                    </div>
                </div><br>
                
                <div id="print">
                    
                    <div class="row" id="header" style="display: none">
                      <div class="col-sm-12 col-md-12 col-12">
                        <div class="col-sm-12 col-md-12 col-12" style="text-align:center;">
                          <img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="width: 50%;">
                        </div>
                      </div><br>
                      <div class="col-sm-12 col-md-12 col-12" style="text-align:center;">
                        <h2>Stock Report</h2>
                      </div><br>
                    <div class="col-md-12 col-sm-12 col-12">
                    <?php if(isset($_GET['search'])){ ?>
                    <div class="box-header" style="text-align: center;">
                      <h3 class="box-title"><b>Product Category : <?php echo $cat['catName']; ?></b></h3>
                    </div>
                    <?php }  ?>
                    </div>
                    <div class="col-sm-12 col-md-12 col-12">
                    <table id="table1" class="table table-bordered" style="width:100%;">
                    <thead>
                      <tr>
                        <th style="width: 3%;">#SN.</th>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th>Showroom Stock</th>
                        <th>Store Stock</th>
                        <th>Total Stock</th>
                        <th>MRP</th>
                        <th>Total Amount (MRP)</th>
                        <th>Wholesale Price</th>
                        <th>Total Amount (Wholesale)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 0;
                      $TshowRoomStock = 0;
                      $TstoreStock = 0;
                      $showRoomStock = 0;
                      $storeStock = 0;
                      $totalMRP = 0;
                      $Tmrp = 0;
                      $totalW = 0;
                      $Tw = 0;
                      $tom = 0;
                      
                      $tvm = 0;
                      
                      $tStore = 0;
                      
                      $totalStock = 0;
                      $TtotalStock = 0;
                      
                      foreach ($stock as $result){
                      $i++;
                      $pid = $result->pid;
                      $cid = $result->compid;
                      
                      if($cid == 6){ //showroom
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
                            }
                           else{
                              $sPro = 0;
                            }
                            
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
                            $fdel = $this->db->select("SUM(delivery_product.quantity) as tfdq,delivery.compid,delivery.reqType")
                                    ->from('delivery_product')
                                    ->join('delivery','delivery.did = delivery_product.did','left')
                                    ->where('reqType',2)
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                            $rdel = $this->db->select("SUM(delivery_product.quantity) as tfdq,delivery.compid,delivery.reqType")
                                    ->from('delivery_product')
                                    ->join('delivery','delivery.did = delivery_product.did','left')
                                    ->where('reqType',1)
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                                    
                            if($fdel){
                                $totalFReq = $fdel->tfdq;
                            }else{
                                $totalFReq = 0;
                            }
                            if($rdel){
                                $totalRReq = $rdel->tfdq;
                            }else{
                                $totalRReq = 0;
                            }
                            
                            
                            if($pp){
                                $totalPurchase = $pp->tpq;
                            }else{
                                $totalPurchase = 0;
                            }
                            if($spp){
                                $totalSale = $spp->tsq;
                            }else{
                                $totalSale = 0;
                            }
                            if($rp){
                                $totalSaleReturn = $rp->trq;
                            }else{
                                $totalSaleReturn = 0;
                            }
                            if($rpp){
                                $totalPurReturn = $rpp->trq;
                            }else{
                                $totalPurReturn = 0;
                            }
                            
                            $showRoomStock = $result->showStock + ($sPro + $totalPurchase + $totalSaleReturn) - ($totalSale + $totalPurReturn);
                            
                          }
                      elseif($cid == 4 || $cid == 7){ //store raw & finish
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
                            }
                           else{
                              $sPro = 0;
                            }
                            
                            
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
                            $fdel = $this->db->select("SUM(delivery_product.quantity) as tfdq,delivery.compid,delivery.reqType")
                                    ->from('delivery_product')
                                    ->join('delivery','delivery.did = delivery_product.did','left')
                                    ->where('reqType',2)
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                            $rdel = $this->db->select("SUM(delivery_product.quantity) as tfdq,delivery.compid,delivery.reqType")
                                    ->from('delivery_product')
                                    ->join('delivery','delivery.did = delivery_product.did','left')
                                    ->where('reqType',1)
                                    ->where('pid',$pid)
                                    ->where('compid',$cid)
                                    ->get()
                                    ->row();
                                    
                            if($fdel){
                                $totalFReq = $fdel->tfdq;
                            }else{
                                $totalFReq = 0;
                            }
                            if($rdel){
                                $totalRReq = $rdel->tfdq;
                            }else{
                                $totalRReq = 0;
                            }
                            
                            
                            if($pp){
                                $totalPurchase = $pp->tpq;
                            }else{
                                $totalPurchase = 0;
                            }
                            if($spp){
                                $totalSale = $spp->tsq;
                            }else{
                                $totalSale = 0;
                            }
                            if($rp){
                                $totalSaleReturn = $rp->trq;
                            }else{
                                $totalSaleReturn = 0;
                            }
                            if($rpp){
                                $totalPurReturn = $rpp->trq;
                            }else{
                                $totalPurReturn = 0;
                            }
                            
                            $storeStock = ($sPro + $totalPurchase + $totalSaleReturn) - ($totalSale + $totalPurReturn);
                            
                          }
                    //   else{
                    //       $company = $this->db->select("compName")
                    //                   ->from('company')
                    //                   ->where('compid',$cid)
                    //                   ->get()
                    //                   ->row();
                      
                                       
                    //   $store = $this->db->select("SUM(quantity) as tstore")
                    //                   ->from('store_product')
                    //                   ->where('pid',$pid)
                    //                   ->where('compid',$cid)
                    //                   ->get()
                    //                   ->row();
                                       
                    //   if($store->tstore > 0){
                    //       $sPro = $store->tstore;
                    //   }else{
                    //       $sPro = 0;
                    //   }
                                    
                    //   $pp = $this->db->select("SUM(purchase_product.quantity) as tpq,purchase.compid")
                    //                 ->from('purchase_product')
                    //                 ->join('purchase','purchase.puid = purchase_product.puid','left')
                    //                 ->where('pid',$pid)
                    //                 ->where('compid',$cid)
                    //                 ->get()
                    //                 ->row();

                    //   $spp = $this->db->select("SUM(sale_product.quantity) as tsq,sales.compid")
                    //                 ->from('sale_product')
                    //                 ->join('sales','sales.said = sale_product.said','left')
                    //                 ->where('pid',$pid)
                    //                 ->where('compid',$cid)
                    //                 ->get()
                    //                 ->row();
                      
                    //   $rp = $this->db->select("SUM(returns_product.quantity) as trq,returns.compid")
                    //                 ->from('returns_product')
                    //                 ->join('returns','returns.srid = returns_product.srid','left')
                    //                 ->where('pid',$pid)
                    //                 ->where('compid',$cid)
                    //                 ->get()
                    //                 ->row();
                      
                    //   $rpp = $this->db->select("SUM(preturns_product.quantity) as trq,preturns.compid")
                    //                 ->from('preturns_product')
                    //                 ->join('preturns','preturns.prid = preturns_product.prid','left')
                    //                 ->where('pid',$pid)
                    //                 ->where('compid',$cid)
                    //                 ->get()
                    //                 ->row();
                    //   }
                      
                      $totalStock = $showRoomStock + $storeStock;

                      ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $result->pCode; ?></td>
                        <td><?php echo $result->pName; ?></td>
                        <td><?php echo $showRoomStock;$TshowRoomStock += $showRoomStock;?></td>
                        <td><?php echo $storeStock;$TstoreStock += $storeStock;?></td>
                        <td><?php echo $totalStock;$TtotalStock += $totalStock;?></td>
                        <td><?= ($result->rprice > 0)? $tmrp = $result->rprice:$tmrp = 0;$totalMRP += $tmrp;?></td>
                        <td><?= number_format((intval($totalStock) * floatval($tmrp)), 2);$Tmrp += (intval($totalStock) * floatval($tmrp));?></td>
                        <td><?= ($result->sprice > 0)? $tw = $result->sprice:$tw = 0;$totalW += $tw;?></td>
                        <td><?= number_format((intval($totalStock) * floatval($tw)), 2);$Tw += (intval($totalStock) * floatval($tw));?></td>
                      </tr>
                      <?php } ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th colspan="3" style="text-align: right;" >Total</th>
                        <th><?php echo $TshowRoomStock; ?></th>
                        <th><?php echo $TstoreStock; ?></th>
                        <th><?php echo $TtotalStock; ?></th>
                        <th><?php echo number_format($totalMRP, 2); ?></th>
                        <th><?php echo number_format($Tmrp, 2); ?></th>
                        <th><?php echo number_format($totalW, 2); ?></th>
                        <th><?php echo number_format($Tw, 2); ?></th>
                      </tr>
                    </tfoot>
                  </table>
                    </div>
                    </div>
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
<script>
        $('#table1').DataTable( {
            dom: 'Bfrtip',
            buttons: [
                'copy',
                {
                    extend: 'excel',
                    messageTop: null
                },
                {
                    extend: 'print',
                    title: '',
                    messageTop: $('#header').html(),
                    messageBottom: null
                }
            ],
            // Enable tfoot
            "tfoot": true
        } );
</script>

      <script type="text/javascript">
        $(document).ready(function(){
          $('#category').change(function(){
            var id = $('#category').val();
            var url = "<?php echo base_url(); ?>Product/get_subcategory_data";
                  // alert(url);alert(id);
              $.ajax({
                method: "POST",
                url     : url,
                dataType: 'json',
                data    : {"id" : id},
                success:function(data){ 
                    console.log(data);
                  $('#scategory').removeAttr("disabled")
                  var HTML = "<option value='All'>All Sub Category</option>";
                  for (var key in data) 
                    {
                    if(data.hasOwnProperty(key))
                      {
                      HTML +="<option value='"+data[key]["scatid"]+"'>" + data[key]["scatName"]+"</option>";
                    }}
                  $("#scategory").html(HTML);
                  },
                error:function(data){
                  alert('error');
                  }
                });
            });
          });
      </script>