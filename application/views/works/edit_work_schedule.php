<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Work Schedule</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Work Schedule</li>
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
                <h3 class="card-title">Work Schedule Information</h3>
              </div>

              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Workschedule/update_work_schedule") ?>">
                  <input type="hidden" name="wsid" value="<?php echo $voucher['wsid']; ?>" required >
                  <div class="col-md-12 col-sm-12 col-12">
                    <div class="row">
                      <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Work Schedule Date *</label>
                        <input type="text" name="wsDate" class="form-control datepicker" value="<?php echo date('m/d/Y', strtotime($voucher['wsDate'])) ?>" required >
                      </div>
                      <div class="form-group col-md-4 col-sm-4 col-12">
                        <label>Work Schedule Title *</label>
                        <input type="text" class="form-control" name="wsTitle" value="<?php echo $voucher['wsTitle']; ?>" placeholder="Work Schedule Title" required >
                      </div>
                    </div>
                    
                    <div class="row" style="overflow-x: auto;" >
                      <table class="table table-bordered table-striped">
                        <thead>
                          <tr>
                            <th>Particulars</th>
                            <th>Printing Quantity</th>
                            <th>Paper Quantity</th>
                            <th>Paper Press Date</th>
                            <th>Press Name</th>
                            <th>Printing End Date</th>
                            <th>Forma Date</th>
                            <th>Bainding Name</th>
                            <th>Delivery Date</th>
                            <th>Receive Quantity</th>
                            <th>Left Quantity</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody id="tbody">
                          <?php
                          $i = 0;
                          foreach($pvoucher as $value){
                          $i++;
                          ?>
                          <tr>
                            <td>
                              <input type="text" class="form-control" name="wDetails[]" value="<?php echo $value['wDetails']; ?>" placeholder="Work Details" required >
                            </td>
                            <td>
                              <input type="text" class="form-control" name="pQuantity[]" value="<?php echo $value['pQuantity']; ?>" placeholder="Printing Quantity" required >
                            </td>
                            <td>
                              <input type="text" class="form-control" name="kQuantity[]" value="<?php echo $value['kQuantity']; ?>" placeholder="Paper Quantity" required >
                            </td>
                            <td>
                              <input type="text" class="form-control datepicker" name="psDate[]" value="<?php if($value['psDate']){ echo date('m/d/Y',strtotime($value['psDate'])); } ?>" placeholder="Send Paper Press Date" >
                            </td>
                            <td>
                              <input type="text" class="form-control" name="psName[]" value="<?php echo $value['psName']; ?>" placeholder="Press Name" >
                            </td>
                            <td>
                              <input type="text" class="form-control datepicker" name="peDate[]" value="<?php if($value['peDate']){ echo date('m/d/Y',strtotime($value['peDate'])); } ?>" placeholder="Printing End Date" >
                            </td>
                            <td>
                              <input type="text" class="form-control datepicker" name="fsDate[]" value="<?php if($value['fsDate']){ echo date('m/d/Y',strtotime($value['fsDate'])); } ?>" placeholder="Forma Send Date" >
                            </td>
                            <td>
                              <input type="text" class="form-control" name="bfName[]" value="<?php echo $value['bfName']; ?>" placeholder="Bainding Name" >
                            </td>
                            <td>
                              <input type="text" class="form-control datepicker" name="rdDate[]" value="<?php if($value['rdDate']){ echo date('m/d/Y',strtotime($value['rdDate'])); } ?>" placeholder="Delivery Date" >
                            </td>
                            <td>
                              <input type="text" class="form-control" name="rQuantity[]" value="<?php echo $value['rQuantity']; ?>" placeholder="Receive Quantity" >
                            </td>
                            <td>
                              <input type="text" class="form-control" name="lQuantity[]" value="<?php echo $value['lQuantity']; ?>" placeholder="Left Quantity" >
                            </td>
                            <td>
                              <?php if($i == 1){ ?>
                              <span class='btn btn-danger btn-sm' onclick='addmoreaccount()'><i class='fa fa-plus'></i></span>
                              <?php } else { ?>
                              <span class="item_remove btn btn-danger btn-sm" onClick="$(this).parent().parent().remove();"><i class="fa fa-trash"></i></span>
                              <?php } ?>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-xs-12" style="margin-top:20px; text-align: center;">
                    <button type="submit" class="btn btn-info" ><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
                    <a href="<?php echo site_url() ?>Workschedule" class="btn btn-danger" ><i class="fa fa-arrow-left" ></i>&nbsp;&nbsp;Back</a>
                  </div>
                </form>    
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>
    

    <script type="text/javascript">
      function addmoreaccount()
        {
        var url = '<?php echo base_url() ?>' + 'Workschedule/get_work_schedule_data';
            // alert(base_url);
        $.ajax({
          type: 'GET',
          url: url,
          dataType: 'text',
          success: function(data)
            {
            var jsondata = JSON.parse(data);
            $('#tbody').append(jsondata);
            $('.datepicker').datepicker({});
            }
          });
        }
    </script>
    
    