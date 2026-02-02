<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Product Reports</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Product Reports</li>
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
                <h3 class="card-title">Product Reports</h3>
              </div>

              <div class="card-body" style="overflow-x: scroll;">
                <table id="exam2ple" class="table table-striped table-bordered" >
                  <thead>
                    <tr>
                      <th colspan="5" style="text-align: center;" >Product Description</th>
                      <th colspan="3" style="text-align: center;" >Opening Balance</th>
                      <th colspan="15" style="text-align: center;" >Inward</th>
                      <th colspan="23" style="text-align: center;" >Outward</th>
                      <th colspan="3" style="text-align: center;" >Closing Balance</th>
                    </tr>
                    <tr>
                      <th rowspan="2" >#SN.</th>
                      <th rowspan="2" >Code</th>
                      <th rowspan="2" >Name</th>
                      <th rowspan="2" >MRP</th>
                      <th rowspan="2" >Whole Sale Price</th>
                      <th rowspan="2" >Quantity</th>
                      <th rowspan="2" >Rate</th>
                      <th rowspan="2" >Value</th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Purchase</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Production Inward</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Godown Inward</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Purchase Return</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Total</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Production Outward</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Sales</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Sales return</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Godown Outward</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Consumption</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" >
                        <table>
                          <tr>
                            <th>Profit</th>
                          </tr>
                          <tr>
                            <th>Taka</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2">
                        <table>
                          <tr>
                            <th style="text-align: center;" >Profit %</th>
                          </tr>
                          <tr>
                            <th>%</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Damage</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" colspan="3" >
                        <table>
                          <tr>
                            <th colspan="3" style="text-align: center;" >Total</th>
                          </tr>
                          <tr>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Value</th>
                          </tr>
                        </table>
                      </th>
                      <th rowspan="2" >Quantity</th>
                      <th rowspan="2" >Rate</th>
                      <th rowspan="2" >Value</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    $st = 0;
                    $dst = 0;
                    foreach($product as $value){
                    $i++;
                    
                    $ostock = $this->db->select('SUM(quantity) as total')
                                    ->from('store_product')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($ostock)
                      {
                      $ost = $ostock->total;
                      }
                    else
                      {
                      $ost = 0;
                      }
                    
                    $purchase = $this->db->select('SUM(quantity) as total')
                                    ->from('purchase_product')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($purchase)
                      {
                      $pst = $purchase->total;
                      }
                    else
                      {
                      $pst = 0;
                      }
                    
                    $manufactur = $this->db->select('SUM(quantity) as total')
                                    ->from('manufacturer_product')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($manufactur)
                      {
                      $mst = $manufactur->total;
                      }
                    else
                      {
                      $mst = 0;
                      }
                    
                    $vmanufactur = $this->db->select('SUM(quantity) as total')
                                    ->from('m_manufacturer_product')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($vmanufactur)
                      {
                      $vmst = $vmanufactur->total;
                      }
                    else
                      {
                      $vmst = 0;
                      }
                    
                    $omanufactur = $this->db->select('SUM(quantity) as total')
                                    ->from('o_manufacturer_product')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($omanufactur)
                      {
                      $omst = $omanufactur->total;
                      }
                    else
                      {
                      $omst = 0;
                      }
                    $tmst = $mst+$vmst+$omst;
                    
                    
                      
                    $preturn = $this->db->select('SUM(quantity) as total')
                                    ->from('preturns_product')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($preturn)
                      {
                      $prst = $preturn->total;
                      }
                    else
                      {
                      $prst = 0;
                      }
                    
                    $m2anufactur = $this->db->select('SUM(quantity) as total')
                                    ->from('manufacturer_mproduct')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($m2anufactur)
                      {
                      $m2st = $m2anufactur->total;
                      }
                    else
                      {
                      $m2st = 0;
                      }
                    
                    $v2manufactur = $this->db->select('SUM(quantity) as total')
                                    ->from('m_manufacturer_mproduct')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($v2manufactur)
                      {
                      $v2mst = $v2manufactur->total;
                      }
                    else
                      {
                      $v2mst = 0;
                      }
                    
                    $o2manufactur = $this->db->select('SUM(quantity) as total')
                                    ->from('o_manufacturer_mproduct')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($o2manufactur)
                      {
                      $o2mst = $o2manufactur->total;
                      }
                    else
                      {
                      $o2mst = 0;
                      }
                    $t2mst = $m2st+$v2mst+$o2mst;
                    
                    $sale = $this->db->select('SUM(quantity) as total')
                                    ->from('sale_product')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($sale)
                      {
                      $sst = $sale->total;
                      }
                    else
                      {
                      $sst = 0;
                      }
                    
                    $return = $this->db->select('SUM(quantity) as total')
                                    ->from('returns_product')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($return)
                      {
                      $srst = $return->total;
                      }
                    else
                      {
                      $srst = 0;
                      }
                      
                    $delivery = $this->db->select('SUM(quantity) as total')
                                    ->from('delivery_product')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($delivery)
                      {
                      $dst = $delivery->total;
                      }
                    else
                      {
                      $dst = 0;
                      }
                      
                    $dmage = $this->db->select('SUM(quantity) as total')
                                    ->from('ds_product')
                                    ->where('pid',$value->pid)
                                    ->get()
                                    ->row();

                    if($dmage)
                      {
                      $dpst = $dmage->total;
                      }
                    else
                      {
                      $dpst = 0;
                      }
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value->pCode; ?></td>
                      <td><?php echo $value->pName; ?></td>
                      <td><?php echo number_format($value->rprice, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format($ost, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*$ost), 2); ?></td>
                      <td><?php echo number_format($pst, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*$pst), 2); ?></td>
                      <td><?php echo number_format($tmst, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*$tmst), 2); ?></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td><?php echo number_format($prst, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*$prst), 2); ?></td>
                      <td><?php echo number_format($ost+$pst+$tmst+$prst, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*($ost+$pst+$tmst+$prst)), 2); ?></td>
                      
                      <td><?php echo number_format($t2mst, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*$t2mst), 2); ?></td>
                      <td><?php echo number_format($sst, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*$sst), 2); ?></td>
                      <td><?php echo number_format($srst, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*$srst), 2); ?></td>
                      <td><?php echo number_format($dst, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*$dst), 2); ?></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td><?php echo number_format($dpst, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*$dpst), 2); ?></td>
                      <td><?php echo number_format($t2mst+$sst+$srst+$dst+$dpst, 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*($t2mst+$sst+$srst+$dst+$dpst)), 2); ?></td>
                      <td><?php echo number_format((($ost+$pst+$tmst+$prst)-($t2mst+$sst+$srst+$dst+$dpst)), 2); ?></td>
                      <td><?php echo number_format($value->sprice, 2); ?></td>
                      <td><?php echo number_format(($value->sprice*(($ost+$pst+$tmst+$prst)-($t2mst+$sst+$srst+$dst+$dpst))), 2); ?></td>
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

    <script type="text/javascript">
      $(function(){
        $("#exam2ple").DataTable({
          });
        });
    </script>
