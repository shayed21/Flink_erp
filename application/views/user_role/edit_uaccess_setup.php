<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Access Setup</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Access Setup</li>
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
                <h3 class="card-title">Access Setup Information</h3>
              </div>

              <div class="card-body">
        		<div class="row">
        		  <div class="col-md-12 col-sm-12 col-12">
              		<table>
              		  <tbody>
                        <tr>
                          <td>User Type</td>
                          <td>: <?= $user[0]['lavelName']; ?></td>
                        </tr>
                        <tr>
                          <td>Status</td>
                          <td>: <?= $user[0]['status']; ?></td>
                        </tr>
                      </tbody>
    				</table>
                  </div>
            
            	  <div class="col-md-12 col-sm-12 col-12">
                    <div class="box-header">
                      <h3 class="box-title">List of Pages And Functions</h3>
                    </div>
                    <div class="box-body">
                      <form action="<?= base_url().'Access_setup/setup_user_access/'.$user[0]['ax_id']; ?>" method="post">
                        <div class="row">
                          <div class="col-md-4 col-sm-4 col-12">
                            <h5 style="background-color: #007bff; color: #fff; padding-left: 20px; border-radius: 10px;padding: 10px;">
                              <input type="checkbox" name="inventory" value="1" <?php if($master[0]['inventory'] == '1'){ ?>checked<?php } ?> > Inventory
                            </h5>
                            <div class="page_box" >
                              <div class="col-md-12 col-sm-12 col-12">
                                <table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th style="width: 40%;">Page</th>
                                      <th style="width: 60%;">Function</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="product" value="1" <?php if($page[0]['product'] == '1'){ ?>checked<?php } ?>> Products</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_product" value="1" <?php if($function[0]['new_product'] == '1'){ ?>checked<?php } ?>> New Product</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_product" value="1" <?php if($function[0]['edit_product'] == '1'){ ?>checked<?php } ?>> Edit Product</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_product" value="1" <?php if($function[0]['delete_product'] == '1'){ ?>checked<?php } ?>> Delete Product</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="store_product" value="1" <?php if($function[0]['store_product'] == '1'){ ?>checked<?php } ?>> Store Product</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="service" value="1" <?php if($page[0]['service'] == '1'){ ?>checked<?php } ?>> Services</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_service" value="1" <?php if($function[0]['new_service'] == '1'){ ?>checked<?php } ?>> New Service</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_service" value="1" <?php if($function[0]['edit_service'] == '1'){ ?>checked<?php } ?>> Edit Service</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_service" value="1" <?php if($function[0]['delete_service'] == '1'){ ?>checked<?php } ?>> Delete Service</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="purchase" value="1" <?php if($page[0]['purchase'] == '1'){ ?>checked<?php } ?>> Purchases</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_purchase" value="1" <?php if($function[0]['all_purchase'] == '1'){ ?>checked<?php } ?>> All Purchase List</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_purchase" value="1" <?php if($function[0]['new_purchase'] == '1'){ ?>checked<?php } ?>> New Purchase</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_purchase" value="1" <?php if($function[0]['edit_purchase'] == '1'){ ?>checked<?php } ?>> Edit Purchase</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_purchase" value="1" <?php if($function[0]['delete_purchase'] == '1'){ ?>checked<?php } ?>> Delete Purchase</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="approve_purchase" value="1" <?php if($function[0]['approve_purchase'] == '1'){ ?>checked<?php } ?>> Approve Purchase</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="sales" value="1" <?php if($page[0]['sales'] == '1'){ ?>checked<?php } ?>> Sales</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_sale" value="1" <?php if($function[0]['all_sale'] == '1'){ ?>checked<?php } ?>> All Sale List</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_sale" value="1" <?php if($function[0]['new_sale'] == '1'){ ?>checked<?php } ?>> New Sale</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_sale" value="1" <?php if($function[0]['edit_sale'] == '1'){ ?>checked<?php } ?>> Edit Sale</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_sale" value="1" <?php if($function[0]['delete_sale'] == '1'){ ?>checked<?php } ?>> Delete Sale</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="approve_sale" value="1" <?php if($function[0]['approve_sale'] == '1'){ ?>checked<?php } ?>> Approve Sale</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="possale" value="1" <?php if($page[0]['possale'] == '1'){ ?>checked<?php } ?>> Pos Sales</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="sreturn" value="1" <?php if($page[0]['sreturn'] == '1'){ ?>checked<?php } ?>> Sales Return</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_sreturn" value="1" <?php if($function[0]['all_sreturn'] == '1'){ ?>checked<?php } ?>> All Sales Return</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_sreturn" value="1" <?php if($function[0]['new_sreturn'] == '1'){ ?>checked<?php } ?>> New Sales Return</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_sreturn" value="1" <?php if($function[0]['edit_sreturn'] == '1'){ ?>checked<?php } ?>> Edit Sales Return</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_sreturn" value="1" <?php if($function[0]['delete_sreturn'] == '1'){ ?>checked<?php } ?>> Delete Sales Return</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="preturn" value="1" <?php if($page[0]['preturn'] == '1'){ ?>checked<?php } ?>> Purchase Return</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_preturn" value="1" <?php if($function[0]['all_preturn'] == '1'){ ?>checked<?php } ?>> All Purchase Return</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_preturn" value="1" <?php if($function[0]['new_preturn'] == '1'){ ?>checked<?php } ?>> New Purchase Return</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_preturn" value="1" <?php if($function[0]['edit_preturn'] == '1'){ ?>checked<?php } ?>> Edit Purchase Return</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_preturn" value="1" <?php if($function[0]['delete_preturn'] == '1'){ ?>checked<?php } ?>> Delete Purchase Return</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>
                          
                          <div class="col-md-4 col-sm-4 col-12">
                            <h5 style="background-color: #007bff; color: #fff; padding-left: 20px; border-radius: 10px;padding: 10px;">
                              <input type="checkbox" name="requisition" value="1" <?php if($master[0]['requisition'] == '1'){ ?>checked<?php } ?> > Requisition
                            </h5>
                            <div class="page_box" >
                              <div class="col-md-12 col-sm-12 col-12">
                                <table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th style="width: 40%;">Page</th>
                                      <th style="width: 60%;">Function</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="rmrequisition" value="1" <?php if($page[0]['rmrequisition'] == '1'){ ?>checked<?php } ?>> Raw Material Requisition</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_requisition" value="1" <?php if($function[0]['all_requisition'] == '1'){ ?>checked<?php } ?>> All Requisition</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_requisition" value="1" <?php if($function[0]['new_requisition'] == '1'){ ?>checked<?php } ?>> New Requisition</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_requisition" value="1" <?php if($function[0]['edit_requisition'] == '1'){ ?>checked<?php } ?>> Edit Requisition</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_requisition" value="1" <?php if($function[0]['delete_requisition'] == '1'){ ?>checked<?php } ?>> Delete Requisition</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="approve_requisition" value="1" <?php if($function[0]['approve_requisition'] == '1'){ ?>checked<?php } ?>> Approve Requisition</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="rmdelivery" value="1" <?php if($page[0]['rmdelivery'] == '1'){ ?>checked<?php } ?>> Raw Delivery</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_rmdelivery" value="1" <?php if($function[0]['all_rmdelivery'] == '1'){ ?>checked<?php } ?>> All Delivery</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_rmdelivery" value="1" <?php if($function[0]['new_rmdelivery'] == '1'){ ?>checked<?php } ?>> New Delivery</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_rmdelivery" value="1" <?php if($function[0]['edit_rmdelivery'] == '1'){ ?>checked<?php } ?>> Edit Delivery</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_rmdelivery" value="1" <?php if($function[0]['delete_rmdelivery'] == '1'){ ?>checked<?php } ?>> Delete Delivery</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="fgrequisition" value="1" <?php if($page[0]['fgrequisition'] == '1'){ ?>checked<?php } ?>> Finish Goods Requisition</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_fgrequisition" value="1" <?php if($function[0]['new_fgrequisition'] == '1'){ ?>checked<?php } ?>> All Requisition</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_fgrequisition" value="1" <?php if($function[0]['new_fgrequisition'] == '1'){ ?>checked<?php } ?>> New Requisition</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_fgrequisition" value="1" <?php if($function[0]['edit_fgrequisition'] == '1'){ ?>checked<?php } ?>> Edit Requisition</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_fgrequisition" value="1" <?php if($function[0]['delete_fgrequisition'] == '1'){ ?>checked<?php } ?>> Delete Requisition</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="approve_fgrequisition" value="1" <?php if($function[0]['approve_fgrequisition'] == '1'){ ?>checked<?php } ?>> Approve Requisition</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="fgdelivery" value="1" <?php if($page[0]['fgdelivery'] == '1'){ ?>checked<?php } ?>> Finish Delivery</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_fgdelivery" value="1" <?php if($function[0]['all_fgdelivery'] == '1'){ ?>checked<?php } ?>> All Delivery</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_fgdelivery" value="1" <?php if($function[0]['new_fgdelivery'] == '1'){ ?>checked<?php } ?>> New Delivery</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_fgdelivery" value="1" <?php if($function[0]['edit_fgdelivery'] == '1'){ ?>checked<?php } ?>> Edit Delivery</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_fgdelivery" value="1" <?php if($function[0]['delete_fgdelivery'] == '1'){ ?>checked<?php } ?>> Delete Delivery</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="squotation" value="1" <?php if($page[0]['squotation'] == '1'){ ?>checked<?php } ?>> Quotation</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_squotation" value="1" <?php if($function[0]['all_squotation'] == '1'){ ?>checked<?php } ?>> All Quotation</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_squotation" value="1" <?php if($function[0]['new_squotation'] == '1'){ ?>checked<?php } ?>> New Quotation</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_squotation" value="1" <?php if($function[0]['edit_squotation'] == '1'){ ?>checked<?php } ?>> Edit Quotation</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_squotation" value="1" <?php if($function[0]['delete_squotation'] == '1'){ ?>checked<?php } ?>> Delete Quotation</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>
                          
                          <div class="col-md-4 col-sm-4 col-12">
                            <h5 style="background-color: #007bff; color: #fff; padding-left: 20px; border-radius: 10px;padding: 10px;">
                              <input type="checkbox" name="manufacturer" value="1" <?php if($master[0]['manufacturer'] == '1'){ ?>checked<?php } ?> > Manufacture
                            </h5>
                            <div class="page_box" >
                              <div class="col-md-12 col-sm-12 col-12">
                                <table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th style="width: 40%;">Page</th>
                                      <th style="width: 60%;">Function</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="omanufacturer" value="1" <?php if($page[0]['omanufacturer'] == '1'){ ?>checked<?php } ?>> Own Manufacture</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_manufacture" value="1" <?php if($function[0]['all_manufacture'] == '1'){ ?>checked<?php } ?>> All Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_manufacture" value="1" <?php if($function[0]['new_manufacture'] == '1'){ ?>checked<?php } ?>> New Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_manufacture" value="1" <?php if($function[0]['edit_manufacture'] == '1'){ ?>checked<?php } ?>> Edit Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_manufacture" value="1" <?php if($function[0]['delete_manufacture'] == '1'){ ?>checked<?php } ?>> Delete Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="approve_manufacture" value="1" <?php if($function[0]['approve_manufacture'] == '1'){ ?>checked<?php } ?>> Approve Manufacture</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="vmanufacturer" value="1" <?php if($page[0]['vmanufacturer'] == '1'){ ?>checked<?php } ?>> Vendor Manufacture</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_vmanufacture" value="1" <?php if($function[0]['all_vmanufacture'] == '1'){ ?>checked<?php } ?>> All Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_vmanufacture" value="1" <?php if($function[0]['new_vmanufacture'] == '1'){ ?>checked<?php } ?>> New Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_vmanufacture" value="1" <?php if($function[0]['edit_vmanufacture'] == '1'){ ?>checked<?php } ?>> Edit Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_vmanufacture" value="1" <?php if($function[0]['delete_vmanufacture'] == '1'){ ?>checked<?php } ?>> Delete Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="approve_vmanufacture" value="1" <?php if($function[0]['approve_vmanufacture'] == '1'){ ?>checked<?php } ?>> Approve Manufacture</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="otmanufacturer" value="1" <?php if($page[0]['otmanufacturer'] == '1'){ ?>checked<?php } ?>> Other Manufacture</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_omanufacture" value="1" <?php if($function[0]['all_omanufacture'] == '1'){ ?>checked<?php } ?>> All Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_omanufacture" value="1" <?php if($function[0]['new_omanufacture'] == '1'){ ?>checked<?php } ?>> New Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_omanufacture" value="1" <?php if($function[0]['edit_omanufacture'] == '1'){ ?>checked<?php } ?>> Edit Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_omanufacture" value="1" <?php if($function[0]['delete_omanufacture'] == '1'){ ?>checked<?php } ?>> Delete Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="approve_omanufacture" value="1" <?php if($function[0]['approve_omanufacture'] == '1'){ ?>checked<?php } ?>> Approve Manufacture</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="vendor" value="1" <?php if($page[0]['vendor'] == '1'){ ?>checked<?php } ?>> Vendor</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_vendor" value="1" <?php if($function[0]['new_vendor'] == '1'){ ?>checked<?php } ?>> New Vendor</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_vendor" value="1" <?php if($function[0]['edit_vendor'] == '1'){ ?>checked<?php } ?>> Edit Vendor</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_vendor" value="1" <?php if($function[0]['delete_vendor'] == '1'){ ?>checked<?php } ?>> Delete Vendor</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="rmanufacturer" value="1" <?php if($page[0]['rmanufacturer'] == '1'){ ?>checked<?php } ?>> Receive Manufacture</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_mreceive" value="1" <?php if($function[0]['new_mreceive'] == '1'){ ?>checked<?php } ?>> New Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_mreceive" value="1" <?php if($function[0]['edit_mreceive'] == '1'){ ?>checked<?php } ?>> Edit Manufacture</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_mreceive" value="1" <?php if($function[0]['delete_mreceive'] == '1'){ ?>checked<?php } ?>> Delete Manufacture</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="costing" value="1" <?php if($page[0]['costing'] == '1'){ ?>checked<?php } ?>> Costing</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="all_costing" value="1" <?php if($function[0]['all_costing'] == '1'){ ?>checked<?php } ?>> All Costing</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_costing" value="1" <?php if($function[0]['new_costing'] == '1'){ ?>checked<?php } ?>> New Costing</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_costing" value="1" <?php if($function[0]['edit_costing'] == '1'){ ?>checked<?php } ?>> Edit Costing</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_costing" value="1" <?php if($function[0]['delete_costing'] == '1'){ ?>checked<?php } ?>> Delete Costing</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="approve_costing" value="1" <?php if($function[0]['approve_costing'] == '1'){ ?>checked<?php } ?>> Approve Costing</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>

                          <div class="col-md-4 col-sm-4 col-12">
                            <h5 style="background-color: #007bff; color: #fff; padding-left: 20px; border-radius: 10px;padding: 10px;">
                              <input type="checkbox" name="voucher" value="1" <?php if($master[0]['voucher'] == '1'){ ?>checked<?php } ?> > Vouchers
                            </h5>
                            <div class="page_box" >
                              <div class="col-md-12 col-sm-12 col-12">
                                <table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th style="width: 40%;">Page</th>
                                      <th style="width: 60%;">Function</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="rvoucher" value="1" <?php if($page[0]['rvoucher'] == '1'){ ?>checked<?php } ?>> Receive Voucher</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_rvoucher" value="1" <?php if($function[0]['new_rvoucher'] == '1'){ ?>checked<?php } ?>> New Receive Voucher</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_rvoucher" value="1" <?php if($function[0]['edit_rvoucher'] == '1'){ ?>checked<?php } ?>> Edit Receive Voucher</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_rvoucher" value="1" <?php if($function[0]['delete_rvoucher'] == '1'){ ?>checked<?php } ?>> Delete Receive Voucher</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="pvoucher" value="1" <?php if($page[0]['pvoucher'] == '1'){ ?>checked<?php } ?>> Payment Voucher</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_pvoucher" value="1" <?php if($function[0]['new_pvoucher'] == '1'){ ?>checked<?php } ?>> New Payment Voucher</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_pvoucher" value="1" <?php if($function[0]['edit_pvoucher'] == '1'){ ?>checked<?php } ?>> Edit Payment Voucher</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_pvoucher" value="1" <?php if($function[0]['delete_pvoucher'] == '1'){ ?>checked<?php } ?>> Delete Payment Voucher</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="cvoucher" value="1" <?php if($page[0]['cvoucher'] == '1'){ ?>checked<?php } ?>> Contra Voucher</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_cvoucher" value="1" <?php if($function[0]['new_cvoucher'] == '1'){ ?>checked<?php } ?>> New Contra Voucher</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_cvoucher" value="1" <?php if($function[0]['edit_cvoucher'] == '1'){ ?>checked<?php } ?>> Edit Contra Voucher</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_cvoucher" value="1" <?php if($function[0]['delete_cvoucher'] == '1'){ ?>checked<?php } ?>> Delete Contra Voucher</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="jvoucher" value="1" <?php if($page[0]['jvoucher'] == '1'){ ?>checked<?php } ?>> Journal Voucher</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_jvoucher" value="1" <?php if($function[0]['new_jvoucher'] == '1'){ ?>checked<?php } ?>> New Journal Voucher</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_jvoucher" value="1" <?php if($function[0]['edit_jvoucher'] == '1'){ ?>checked<?php } ?>> Edit Journal Voucher</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_jvoucher" value="1" <?php if($function[0]['delete_jvoucher'] == '1'){ ?>checked<?php } ?>> Delete Journal Voucher</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>

                          <div class="col-md-4 col-sm-4 col-12">
                            <h5 style="background-color: #007bff; color: #fff; padding-left: 20px; border-radius: 10px;padding: 10px;">
                              <input type="checkbox" name="accounting" value="1" <?php if($master[0]['accounting'] == '1'){ ?>checked<?php } ?> > Accounting
                            </h5>
                            <div class="page_box" >
                              <div class="col-md-12 col-sm-12 col-12">
                                <table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th style="width: 40%;">Page</th>
                                      <th style="width: 60%;">Function</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="groups" value="1" <?php if($page[0]['groups'] == '1'){ ?>checked<?php } ?>> Groups</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_group" value="1" <?php if($function[0]['new_group'] == '1'){ ?>checked<?php } ?>> New Group</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_group" value="1" <?php if($function[0]['edit_group'] == '1'){ ?>checked<?php } ?>> Edit Group</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_group" value="1" <?php if($function[0]['delete_group'] == '1'){ ?>checked<?php } ?>> Delete Group</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="ledgers" value="1" <?php if($page[0]['ledgers'] == '1'){ ?>checked<?php } ?>> Ledgers</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_ledger" value="1" <?php if($function[0]['new_ledger'] == '1'){ ?>checked<?php } ?>> New Ledger</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_ledger" value="1" <?php if($function[0]['edit_ledger'] == '1'){ ?>checked<?php } ?>> Edit Ledger</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_ledger" value="1" <?php if($function[0]['delete_ledger'] == '1'){ ?>checked<?php } ?>> Delete Ledger</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="particulars" value="1" <?php if($page[0]['particulars'] == '1'){ ?>checked<?php } ?>> Particulars</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_particular" value="1" <?php if($function[0]['new_particular'] == '1'){ ?>checked<?php } ?>> New Particular</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_particular" value="1" <?php if($function[0]['edit_particular'] == '1'){ ?>checked<?php } ?>> Edit Particular</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_particular" value="1" <?php if($function[0]['delete_particular'] == '1'){ ?>checked<?php } ?>> Delete Particular</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="chart_account" value="1" <?php if($page[0]['chart_account'] == '1'){ ?>checked<?php } ?>> Chart of Account</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="balance_sheet" value="1" <?php if($page[0]['balance_sheet'] == '1'){ ?>checked<?php } ?>> Balance Sheet</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="profit_account" value="1" <?php if($page[0]['profit_account'] == '1'){ ?>checked<?php } ?>> Profit / Loss A/C</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="trail_balance" value="1" <?php if($page[0]['trail_balance'] == '1'){ ?>checked<?php } ?>> Trail Balance</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="general_ledger" value="1" <?php if($page[0]['general_ledger'] == '1'){ ?>checked<?php } ?>> General Ledger</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="voucher_ledger" value="1" <?php if($page[0]['voucher_ledger'] == '1'){ ?>checked<?php } ?>> Voucher Ledger</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>

                          <div class="col-md-4 col-sm-4 col-12">
                            <h5 style="background-color: #007bff; color: #fff; padding-left: 20px; border-radius: 10px;padding: 10px;">
                              <input type="checkbox" name="users" value="1" <?php if($master[0]['users'] == '1'){ ?>checked<?php } ?> > Users
                            </h5>
                            <div class="page_box" >
                              <div class="col-md-12 col-sm-12 col-12">
                                <table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th style="width: 40%;">Page</th>
                                      <th style="width: 60%;">Function</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="employee" value="1" <?php if($page[0]['employee'] == '1'){ ?>checked<?php } ?>> Employee</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_employee" value="1" <?php if($function[0]['new_employee'] == '1'){ ?>checked<?php } ?>> New Employee</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_employee" value="1" <?php if($function[0]['edit_employee'] == '1'){ ?>checked<?php } ?>> Edit Employee</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_employee" value="1" <?php if($function[0]['delete_employee'] == '1'){ ?>checked<?php } ?>> Delete Employee</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="user" value="1" <?php if($page[0]['user'] == '1'){ ?>checked<?php } ?>> User</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_user" value="1" <?php if($function[0]['new_user'] == '1'){ ?>checked<?php } ?>> New User</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_user" value="1" <?php if($function[0]['edit_user'] == '1'){ ?>checked<?php } ?>> Edit User</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_user" value="1" <?php if($function[0]['delete_user'] == '1'){ ?>checked<?php } ?>> Delete User</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>

                          <div class="col-md-4 col-sm-4 col-12">
                            <h5 style="background-color: #007bff; color: #fff; padding-left: 20px; border-radius: 10px;padding: 10px;">
                              <input type="checkbox" name="payroll" value="1" <?php if($master[0]['payroll'] == '1'){ ?>checked<?php } ?> > Payroll
                            </h5>
                            <div class="page_box" >
                              <div class="col-md-12 col-sm-12 col-12">
                                <table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th style="width: 40%;">Page</th>
                                      <th style="width: 60%;">Function</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="salarystructure" value="1" <?php if($page[0]['salarystructure'] == '1'){ ?>checked<?php } ?>> Salary Structure</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_sstructure" value="1" <?php if($function[0]['new_sstructure'] == '1'){ ?>checked<?php } ?>> New Structure</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_sstructure" value="1" <?php if($function[0]['edit_sstructure'] == '1'){ ?>checked<?php } ?>> Edit Structure</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_sstructure" value="1" <?php if($function[0]['delete_sstructure'] == '1'){ ?>checked<?php } ?>> Delete Structure</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="emp_payment" value="1" <?php if($page[0]['emp_payment'] == '1'){ ?>checked<?php } ?>> Employee Payment</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_payment" value="1" <?php if($function[0]['new_payment'] == '1'){ ?>checked<?php } ?>> New Payment</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_payment" value="1" <?php if($function[0]['edit_payment'] == '1'){ ?>checked<?php } ?>> Edit Payment</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_payment" value="1" <?php if($function[0]['delete_payment'] == '1'){ ?>checked<?php } ?>> Delete Payment</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="emp_attendance" value="1" <?php if($page[0]['emp_attendance'] == '1'){ ?>checked<?php } ?>> Employee Attendance</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_attendance" value="1" <?php if($function[0]['new_attendance'] == '1'){ ?>checked<?php } ?>> New Attendance</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="out_attendance" value="1" <?php if($function[0]['out_attendance'] == '1'){ ?>checked<?php } ?>> Out Attendance</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_attendance" value="1" <?php if($function[0]['delete_attendance'] == '1'){ ?>checked<?php } ?>> Delete Attendance</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="leave_day" value="1" <?php if($page[0]['leave_day'] == '1'){ ?>checked<?php } ?>> Leave Day Setup</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_leave_day" value="1" <?php if($function[0]['new_leave_day'] == '1'){ ?>checked<?php } ?>> New Leave Day</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_leave_day" value="1" <?php if($function[0]['edit_leave_day'] == '1'){ ?>checked<?php } ?>> Edit Leave Day</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_leave_day" value="1" <?php if($function[0]['delete_leave_day'] == '1'){ ?>checked<?php } ?>> Delete Leave Day</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="leave_apply" value="1" <?php if($page[0]['leave_apply'] == '1'){ ?>checked<?php } ?>> Leave Apply</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_lapply" value="1" <?php if($function[0]['new_lapply'] == '1'){ ?>checked<?php } ?>> New Leave Apply</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_lapply" value="1" <?php if($function[0]['edit_lapply'] == '1'){ ?>checked<?php } ?>> Edit Leave Apply</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_lapply" value="1" <?php if($function[0]['delete_lapply'] == '1'){ ?>checked<?php } ?>> Delete Leave Apply</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="leave_list" value="1" <?php if($page[0]['leave_list'] == '1'){ ?>checked<?php } ?>> Leave Apply List</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="approve_leave" value="1" <?php if($function[0]['approve_leave'] == '1'){ ?>checked<?php } ?>> Approve Leave</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="festival_bonus" value="1" <?php if($page[0]['festival_bonus'] == '1'){ ?>checked<?php } ?>> Festival Bonus</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_fbouns" value="1" <?php if($function[0]['new_fbouns'] == '1'){ ?>checked<?php } ?>> New Festival Bonus</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_fbouns" value="1" <?php if($function[0]['edit_fbouns'] == '1'){ ?>checked<?php } ?>> Edit Festival Bonus</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_fbouns" value="1" <?php if($function[0]['delete_fbouns'] == '1'){ ?>checked<?php } ?>> Delete Festival Bonus</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="performance_bonus" value="1" <?php if($page[0]['performance_bonus'] == '1'){ ?>checked<?php } ?>> Performance Bonus</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_pbouns" value="1" <?php if($function[0]['new_pbouns'] == '1'){ ?>checked<?php } ?>> New Performance Bonus</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_pbouns" value="1" <?php if($function[0]['edit_pbouns'] == '1'){ ?>checked<?php } ?>> Edit Performance Bonus</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_pbouns" value="1" <?php if($function[0]['delete_pbouns'] == '1'){ ?>checked<?php } ?>> Delete Performance Bonus</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="working_day" value="1" <?php if($page[0]['working_day'] == '1'){ ?>checked<?php } ?>> Working Day Setup</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_wday" value="1" <?php if($function[0]['new_wday'] == '1'){ ?>checked<?php } ?>> New Working Day</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_wday" value="1" <?php if($function[0]['edit_wday'] == '1'){ ?>checked<?php } ?>> Edit Working Day</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_wday" value="1" <?php if($function[0]['delete_wday'] == '1'){ ?>checked<?php } ?>> Delete Working Day</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="office_time" value="1" <?php if($page[0]['office_time'] == '1'){ ?>checked<?php } ?>> Office Time Setup</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_otime" value="1" <?php if($function[0]['new_otime'] == '1'){ ?>checked<?php } ?>> New Office Time</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_otime" value="1" <?php if($function[0]['edit_otime'] == '1'){ ?>checked<?php } ?>> Edit Office Time</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_otime" value="1" <?php if($function[0]['delete_otime'] == '1'){ ?>checked<?php } ?>> Delete Office Time</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>

                          <div class="col-md-4 col-sm-4 col-12">
                            <h5 style="background-color: #007bff; color: #fff; padding-left: 20px; border-radius: 10px;padding: 10px;">
                              <input type="checkbox" name="reports" value="1" <?php if($master[0]['reports'] == '1'){ ?>checked<?php } ?> > Reports
                            </h5>
                            <div class="page_box" >
                              <div class="col-md-12 col-sm-12 col-12">
                                <table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th style="width: 70%;">Page</th>
                                      <th style="width: 30%;">Function</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="sales_report" value="1" <?php if($page[0]['sales_report'] == '1'){ ?>checked<?php } ?>> Sales Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="purchase_report" value="1" <?php if($page[0]['purchase_report'] == '1'){ ?>checked<?php } ?>> Purchase Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="journal_report" value="1" <?php if($page[0]['journal_report'] == '1'){ ?>checked<?php } ?>> Journal Ledger Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="stock_report" value="1" <?php if($page[0]['stock_report'] == '1'){ ?>checked<?php } ?>> Stock Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="closing_inventory" value="1" <?php if($page[0]['closing_inventory'] == '1'){ ?>checked<?php } ?>> Closing Inventory</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="straight_report" value="1" <?php if($page[0]['straight_report'] == '1'){ ?>checked<?php } ?>> Straight Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="reducing_report" value="1" <?php if($page[0]['reducing_report'] == '1'){ ?>checked<?php } ?>> Reducing Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="equity_report" value="1" <?php if($page[0]['equity_report'] == '1'){ ?>checked<?php } ?>> Equity Statement Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="attendance_report" value="1" <?php if($page[0]['attendance_report'] == '1'){ ?>checked<?php } ?>> Attendance Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="emp_pay_report" value="1" <?php if($page[0]['emp_pay_report'] == '1'){ ?>checked<?php } ?>> Employee Payment Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="saletype_report" value="1" <?php if($page[0]['saletype_report'] == '1'){ ?>checked<?php } ?>> Sale Type Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="bestsale_report" value="1" <?php if($page[0]['bestsale_report'] == '1'){ ?>checked<?php } ?>> Best Sale Products</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="itemsale_report" value="1" <?php if($page[0]['itemsale_report'] == '1'){ ?>checked<?php } ?>> Item Wise Sale Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="alert_report" value="1" <?php if($page[0]['alert_report'] == '1'){ ?>checked<?php } ?>> Stock Alert Reports</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>

                          <div class="col-md-4 col-sm-4 col-12">
                            <h5 style="background-color: #007bff; color: #fff; padding-left: 20px; border-radius: 10px;padding: 10px;">
                              <input type="checkbox" name="settings" value="1" <?php if($master[0]['settings'] == '1'){ ?>checked<?php } ?> > Settings
                            </h5>
                            <div class="page_box" >
                              <div class="col-md-12 col-sm-12 col-12">
                                <table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th style="width: 40%;">Page</th>
                                      <th style="width: 60%;">Function</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="category" value="1" <?php if($page[0]['category'] == '1'){ ?>checked<?php } ?>> Category</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_category" value="1" <?php if($function[0]['new_category'] == '1'){ ?>checked<?php } ?>> New Category</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_category" value="1" <?php if($function[0]['edit_category'] == '1'){ ?>checked<?php } ?>> Edit Category</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_category" value="1" <?php if($function[0]['delete_category'] == '1'){ ?>checked<?php } ?>> Delete Category</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="sub_category" value="1" <?php if($page[0]['sub_category'] == '1'){ ?>checked<?php } ?>> Sub-Category</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_sub_category" value="1" <?php if($function[0]['new_sub_category'] == '1'){ ?>checked<?php } ?>> New Sub-Category</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_sub_category" value="1" <?php if($function[0]['edit_sub_category'] == '1'){ ?>checked<?php } ?>> Edit Sub-Category</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_sub_category" value="1" <?php if($function[0]['delete_sub_category'] == '1'){ ?>checked<?php } ?>> Delete Sub-Category</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="units" value="1" <?php if($page[0]['units'] == '1'){ ?>checked<?php } ?>> Unit</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_unit" value="1" <?php if($function[0]['new_unit'] == '1'){ ?>checked<?php } ?>> New Unit</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_unit" value="1" <?php if($function[0]['edit_unit'] == '1'){ ?>checked<?php } ?>> Edit Unit</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_unit" value="1" <?php if($function[0]['delete_unit'] == '1'){ ?>checked<?php } ?>> Delete Unit</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="user_type" value="1" <?php if($page[0]['user_type'] == '1'){ ?>checked<?php } ?>> User Type</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_utype" value="1" <?php if($function[0]['new_utype'] == '1'){ ?>checked<?php } ?>> New User Type</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_utype" value="1" <?php if($function[0]['edit_utype'] == '1'){ ?>checked<?php } ?>> Edit User Type</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_utype" value="1" <?php if($function[0]['delete_utype'] == '1'){ ?>checked<?php } ?>> Delete User Type</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="location" value="1" <?php if($page[0]['location'] == '1'){ ?>checked<?php } ?>> Location</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_location" value="1" <?php if($function[0]['new_location'] == '1'){ ?>checked<?php } ?>> New Location</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_location" value="1" <?php if($function[0]['edit_location'] == '1'){ ?>checked<?php } ?>> Edit Location</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_location" value="1" <?php if($function[0]['delete_location'] == '1'){ ?>checked<?php } ?>> Delete Location</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="department" value="1" <?php if($page[0]['department'] == '1'){ ?>checked<?php } ?>> Department</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_department" value="1" <?php if($function[0]['new_department'] == '1'){ ?>checked<?php } ?>> New Department</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_department" value="1" <?php if($function[0]['edit_department'] == '1'){ ?>checked<?php } ?>> Edit Department</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_department" value="1" <?php if($function[0]['delete_department'] == '1'){ ?>checked<?php } ?>> Delete Department</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="designation" value="1" <?php if($page[0]['designation'] == '1'){ ?>checked<?php } ?>> Designation</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_designation" value="1" <?php if($function[0]['new_designation'] == '1'){ ?>checked<?php } ?>> New Designation</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_designation" value="1" <?php if($function[0]['edit_designation'] == '1'){ ?>checked<?php } ?>> Edit Designation</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_designation" value="1" <?php if($function[0]['delete_designation'] == '1'){ ?>checked<?php } ?>> Delete Designation</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="book_size" value="1" <?php if($page[0]['book_size'] == '1'){ ?>checked<?php } ?>> Book Size</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_book_size" value="1" <?php if($function[0]['new_book_size'] == '1'){ ?>checked<?php } ?>> New Book Size</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_book_size" value="1" <?php if($function[0]['edit_book_size'] == '1'){ ?>checked<?php } ?>> Edit Book Size</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_book_size" value="1" <?php if($function[0]['delete_book_size'] == '1'){ ?>checked<?php } ?>> Delete Book Size</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="warehouse" value="1" <?php if($page[0]['warehouse'] == '1'){ ?>checked<?php } ?>> Warehouse</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_warehouse" value="1" <?php if($function[0]['new_warehouse'] == '1'){ ?>checked<?php } ?>> New Warehouse</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_warehouse" value="1" <?php if($function[0]['edit_warehouse'] == '1'){ ?>checked<?php } ?>> Edit Warehouse</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_warehouse" value="1" <?php if($function[0]['delete_warehouse'] == '1'){ ?>checked<?php } ?>> Delete Warehouse</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="comprofile" value="1" <?php if($page[0]['comprofile'] == '1'){ ?>checked<?php } ?>> Company Profile</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                        </ul>
                                      </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>
                          
                          <div class="col-md-4 col-sm-4 col-12">
                            <h5 style="background-color: #007bff; color: #fff; padding-left: 20px; border-radius: 10px;padding: 10px;">
                              <input type="checkbox" name="workschedule" value="1" <?php if($master[0]['workschedule'] == '1'){ ?>checked<?php } ?> > Work Schedule
                            </h5>
                            <div class="page_box" >
                              <div class="col-md-12 col-sm-12 col-12">
                                <table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th style="width: 40%;">Page</th>
                                      <th style="width: 60%;">Function</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="schedule" value="1" <?php if($page[0]['schedule'] == '1'){ ?>checked<?php } ?>> Work Schedule</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;">
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="new_schedule" value="1" <?php if($function[0]['new_schedule'] == '1'){ ?>checked<?php } ?>> New Work Schedule</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="edit_schedule" value="1" <?php if($function[0]['edit_schedule'] == '1'){ ?>checked<?php } ?>> Edit Work Schedule</label>
                                            </div>
                                          </li>
                                          <li>
                                            <div class="checkbox">
                                              <label><input type="checkbox" name="delete_schedule" value="1" <?php if($function[0]['delete_schedule'] == '1'){ ?>checked<?php } ?>> Delete Work Schedule</label>
                                            </div>
                                          </li>
                                        </ul>
                                      </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>

                          <div class="col-md-4 col-sm-4 col-12">
                            <h5 style="background-color: #007bff; color: #fff; padding-left: 20px; border-radius: 10px;padding: 10px;">
                              <input type="checkbox" name="access_setup" value="1" <?php if($master[0]['access_setup'] == '1'){ ?>checked<?php } ?> > Access Setup
                            </h5>
                            <div class="page_box" >
                              <div class="col-md-12 col-sm-12 col-12">
                                <table class="table table-bordered table-striped">
                                  <thead>
                                    <tr>
                                      <th style="width: 50%;">Page</th>
                                      <th style="width: 50%;">Function</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="checkbox">
                                          <label><input type="checkbox" name="access_setup" value="1" <?php if($master[0]['access_setup'] == '1'){ ?>checked<?php } ?> > Access Setup</label>
                                        </div>
                                      </td>
                                      <td>
                                        <ul style="list-style-type: none; margin-left: -40px;"></ul>
                                      </td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>
                          
						</div>
	              		<div class="col-md-12 col-sm-12 col-12" style="text-align: center;">
                    	  <button type="submit" class="btn btn-info"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
                          <a href="<?php echo site_url('userAccess') ?>" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
                    	</div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer');?>