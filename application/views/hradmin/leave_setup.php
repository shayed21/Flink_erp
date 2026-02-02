<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Leave Days Setup</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Leave Days Setup</li>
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
                <h3 class="card-title">Leave Days List</h3>
              </div>
              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Leave Type</th>
                      <th>Leave Days</th>
                      <th style="width: 15%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($leaveType as $value) {
                    $i++;
                    ?>
                    <tr class="gradeX">
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value['leaveType']; ?></td>
                      <td><?php echo $value['leaveDays']; ?></td>
                      <td>
                        <?php if($_SESSION['edit_leave_day'] == 1){ ?>
                        <button type="button" class="btn btn-success btn-sm euser" data-toggle="modal" data-target=".bs-example-modal-euser" data-id="<?php echo $value['ltid']; ?>" id="<?php echo $value['ltid']; ?>" onclick="document.getElementById('euser').style.display='block'" ><i class="fa fa-edit"></i></button>
                        <?php } if($_SESSION['delete_leave_day'] == 1){ ?>
                        <a class="btn btn-danger btn-sm" href="<?php echo site_url('Hradmin/delete_leave_type').'/'.$value['ltid'] ?>" onclick="return confirm('Are you sure you want to delete this Leave Type ?');" ><i class="fa fa-trash"></i></a>
                        <?php } ?>
                      </td>
                    </tr>   
                    <?php } ?> 
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        
        <?php if($_SESSION['new_leave_day'] == 1){ ?>
          <div class="col-md-4 col-sm-4 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Leave Days Setup</h3>
              </div>
              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Hradmin/save_leave_type") ?>">
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Leave Type</label>
                    <input type="text" name="LeaveType" class="form-control" placeholder="Leave Type" required >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Leave Days</label>
                    <input type="number" name="leaveDays" class="form-control" placeholder="Leave Days" required >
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
            <h4 class="modal-title">Leave Type Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Hradmin/update_leave_type');?>" method="post">
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Leave Type</label>
              <input type="text" name="LeaveType" id="LeaveType" class="form-control" placeholder="Leave Type" required >
            </div>
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Leave Days</label>
              <input type="number" name="leaveDays" id="leaveDays" class="form-control" placeholder="Leave Days" required >
            </div>
            <input type="hidden" name="ltid" id="ltid" class="form-control" required >
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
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
          var url = '<?php echo base_url() ?>Hradmin/get_leave_type_data';
              //alert(url);
          $.ajax({
            method: 'POST',
            url     : url,
            dataType: 'json',
            data    : {'id' : id},
            success:function(data){ 
                //alert(data);
              var HTML = data['leaveType'];
              var HTML2 = data['leaveDays'];
                //alert(HTML);
              $("#LeaveType").val(HTML);
              $("#leaveDays").val(HTML2);
              },
              error:function(){
              alert('error');
              }
            });
        });
      });
    </script>