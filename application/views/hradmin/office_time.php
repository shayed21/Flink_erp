<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Office Time Setup</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Office Time Setup</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <?php
    $exception=$this->session->userdata('exception');
    if(isset($exception))
    {
    echo $exception;
    $this->session->unset_userdata('exception');
    } ?>
    
    <section class="content">
      <div class="container">
        <div class="row">
          <div class="col-md-8 col-sm-8 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Office Time List</h3>
              </div>
              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Office Type</th>
                      <th>Start Time</th>
                      <th>End Time</th>
                      <th>Status</th>
                      <th style="width: 15%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($offtime as $value) {
                    $i++;
                    ?>
                    <tr class="gradeX">
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value['ot_category']; ?></td>
                      <td><?php echo $value['off_start']; ?></td>
                      <td><?php echo $value['off_end']; ?></td>
                      <td>
                        <?php if($value['status'] == 1){ ?>
                        <?php echo 'Active'; ?>
                        <?php } else { ?>
                        <?php echo 'In-Active'; ?>
                        <?php } ?>
                      </td>
                      <td>
                        <?php if($_SESSION['edit_fbouns'] == 1){ ?>
                        <button type="button" class="btn btn-success btn-sm euser" data-toggle="modal" data-target=".bs-example-modal-euser" data-id="<?php echo $value['ot_id']; ?>" id="<?php echo $value['ot_id']; ?>" onclick="document.getElementById('euser').style.display='block'" ><i class="fa fa-edit"></i></button>
                        <?php } if($_SESSION['delete_fbouns'] == 1){ ?>
                        <a class="btn btn-danger btn-sm" href="<?php echo site_url('Hradmin/delete_office_time').'/'.$value['ot_id'] ?>" onclick="return confirm('Are you sure you want to delete this Office Time ?');" ><i class="fa fa-trash"></i></a>
                        <?php } ?>
                      </td>
                    </tr>   
                    <?php } ?> 
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        <?php if($_SESSION['new_fbouns'] == 1){ ?>
          <div class="col-md-4 col-sm-4 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Office Time Setup</h3>
              </div>
              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Hradmin/save_office_time") ?>">
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Office Type Name</label>
                    <input type="text" name="offType" class="form-control" placeholder="Office Type" required >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Office Start</label>
                    <input type="text" name="offstart" class="form-control" placeholder="00:00:00" required >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Office End</label>
                    <input type="text" name="offend" class="form-control" placeholder="00:00:00" required >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Status</label>
                    <div>
                      <input type="radio" name="status" value="1" required >&nbsp;&nbsp;Active&nbsp;&nbsp;&nbsp;&nbsp;
                      <input type="radio" name="status" value="2" required checked>&nbsp;&nbsp;In-Active
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12" >
                    <button type="submit" class="form-control btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        <?php } ?>
        </div>
      </div>
    </section>
  </div>

    <div class="modal fade bs-example-modal-euser" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content" >
          <div class="modal-header">
            <h4 class="modal-title">Festival Bonus Info.</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Hradmin/update_office_time');?>" method="post">
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Office Type Name</label>
              <input type="text" name="offType" id="offType" class="form-control" placeholder="Office Type" required >
            </div>
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Office Start</label>
              <input type="text" name="offstart" id="offstart" class="form-control" placeholder="00:00:00" required >
            </div>
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Office End</label>
              <input type="text" name="offend" id="offend" class="form-control" placeholder="00:00:00" required >
            </div>
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Status</label>
              <select class="form-control" name="status" id="status" required>
                <option value="1">Active</option>
                <option value="2">In-Active</option>
              </select>
            </div>
            <input type="hidden" name="ltid" id="ltid" class="form-control" required >
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>

<?php $this->load->view('footer/footer'); ?>

    <script type="text/javascript">
      $(document).ready(function(){
        $(document).on('click','.euser',function(){
          var catid = $(this).attr("id");
          //alert(l_id);
          $('input[name="ltid"]').val(catid);
          });

        $(document).on('click','.euser',function(){
          var id = $(this).attr('id');
              //alert(id);
          var url = '<?php echo base_url() ?>Hradmin/get_office_time_data';
              //alert(url);
          $.ajax({
            method: 'POST',
            url     : url,
            dataType: 'json',
            data    : {'id' : id},
            success:function(data){ 
                //alert(data);
              var HTML = data['ot_category'];
              var HTML2 = data['off_start'];
              var HTML3 = data['off_end'];
              var HTML4 = data['status'];
                //alert(HTML);
              $("#offType").val(HTML);
              $("#offstart").val(HTML2);
              $("#offend").val(HTML3);
              $("#status").val(HTML4);
              },
              error:function(){
              alert('error');
              }
            });
        });
      });
    </script>