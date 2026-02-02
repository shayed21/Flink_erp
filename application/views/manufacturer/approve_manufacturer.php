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
                <h3 class="card-title">Approve Manufacturer Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Manufacturer/save_approve_manufacturer") ?>">
                  <input type="hidden" name="mfid" value="<?php echo $service['mfid']; ?>" required >
              
                  <div class="row" >
                    <div class="col-md-6 col-sm-6 col-12">
                      <div class="form-group col-md-12 col-sm-12 col-12">
                        <label>Select Raw Materials *</label>
                        <select class="form-control select2" id="productID" >
                          <option value="">Select One</option>
                          <?php foreach($rproduct as $value){ ?>
                          <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>
                          <?php } ?>
                        </select>
                      </div>

                      <table id="mtable" class="table table-bordered table-striped">
                        <thead class="btn-default">
                          <tr>
                            <th>Product</th>
                            <th>Stock</th>
                            <th>Quantity</th> 
                            <th>Action</th>                       
                          </tr>
                        </thead>
                        <tbody id="tbody">
                          <?php
                          foreach($sservice as $value){
                              $stock = $this->db->select('*')
                                                ->from('stock')
                                                ->where('compid', $_SESSION['compid'])
                                                ->where('pid', $value['pid'])
                                                ->get()
                                                ->row();
                                                
                              if($stock){
                                  $stk = $stock->tquantity;
                              }else{
                                  $stk = 0;
                              }
                          $id = $value['pid'];
                          ?>
                          <tr>
                            <td>
                              <?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?>
                              <input type='hidden' name='product[]' value="<?php echo $id; ?>" required >
                            </td>    
                            <td><?= $stk;?></td>
                            <td>
                              <input type='text' class="form-control" onkeyup='totalPrice(<?php echo $id ?>)' name='pices[]' id='pices_<?php echo $id ?>' value="<?php echo $value['quantity']; ?>" required >
                            </td>
                            <td>
                              <span class='item_remove btn btn-danger' onclick='deleteProduct(this)' >x</span>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </div>

                    <div class="col-md-6 col-sm-6 col-12">
                      <div class="form-group col-md-12 col-sm-12 col-12">
                        <label>Select Finish Goods *</label>
                        <select class="form-control select2" id="newProduct" >
                          <option value="">Select One</option>
                          <?php foreach($fproduct as $value){ ?>
                          <option value="<?php echo $value['pid']; ?>"><?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?></option>
                          <?php } ?>
                        </select>
                      </div>

                      <table id="" class="table table-bordered table-striped">
                        <thead class="btn-default">
                          <tr>
                            <th>Product</th>
                            <th>Stock</th>
                            <th>Quantity</th> 
                            <th>Action</th>                       
                          </tr>
                        </thead>
                        <tbody id="mnProduct">
                          <?php
                          foreach($mproduct as $value){
                              $stock = $this->db->select('*')
                                                ->from('stock')
                                                ->where('compid', $_SESSION['compid'])
                                                ->where('pid', $value['pid'])
                                                ->get()
                                                ->row();
                                                
                              if($stock){
                                  $stk = $stock->tquantity;
                              }else{
                                  $stk = 0;
                              }
                            $pid = $value['pid'];
                            
                          ?>
                          <tr>
                            <td>
                              <?php echo $value['pName'].' ( '.$value['pCode'].' )'; ?>
                              <input type='hidden' name='nproduct[]' value="<?php echo $pid; ?>" required >
                            </td>   
                            <td><?= $stk;?></td>
                            <td>
                              <input type='text' class="form-control" onkeyup='totalPrice(<?php echo $pid ?>)' name='quantity[]' id='pices_<?php echo $pid ?>' value="<?php echo $value['quantity']; ?>" required >
                            </td>
                            <td>
                              <span class='item_remove btn btn-danger' onclick='deleteProduct(this)' >x</span>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <div class="form-group col-md-12 col-sm-12 col-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info" <?= ($stk > 0)?'':'disabled'; ?>><i class="far fa-save"></i>&nbsp;&nbsp;Approve</button>
                    <a href="<?php echo site_url() ?>Manufacturer" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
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

    <script type="text/javascript">
      $(document).ready(function(){
        $('#productID').change(function(){ 
          var id = $('#productID option:selected').val();
          var info = {'id':id};
          var url = '<?php echo base_url() ?>'+'Manufacturer/get_manufacturer_details/';
            //alert(id);alert(info);alert(url);
          $.ajax({
            type: 'POST',
            async: false,
            url: url,
            data:info,
            dataType: 'json',
            success: function (data)
              {                            
              $('#mtable tbody').append(data);
              }
            });
          });
        });
    </script>

    <script type="text/javascript">
      $(document).ready(function(){
        $('#newProduct').change(function(){ 
          var id = $('#newProduct option:selected').val();
          var info = {'id':id};
          var url = '<?php echo base_url() ?>'+'Manufacturer/get_manufacturer_ndetails/';
            //alert(id);alert(url);
          $.ajax({
            type: 'POST',
            async: false,
            url: url,
            data:info,
            dataType: 'json',
            success: function (data)
              {    
              //alert(data);                        
              $('#mnProduct').append(data);
              }
            });
          });
        });
    </script>

    <script type="text/javascript" >
      function deleteProduct(o) {
        var p=o.parentNode.parentNode;
        p.parentNode.removeChild(p);
        }
    </script>