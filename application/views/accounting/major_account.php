<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Groups Account Type</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Groups Account Type</li>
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
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-8 col-sm-8 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Groups Account Type List</h3>
              </div>
              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Account</th>
                      <th>Groups Account</th>
                      <th>Code</th>
                      <th style="width: 15%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach($caccount as $value) {
                    $i++;
                    ?>
                    <tr class="gradeX">
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value['catName']; ?></td>
                      <td><?php echo $value['scaType']; ?></td>
                      <td><?php echo $value['mCode']; ?></td>
                      <td>
                        <?php if($_SESSION['edit_group'] == 1){ ?>
                        <button type="button" class="btn btn-success btn-xs euser" data-toggle="modal" data-target=".bs-example-modal-euser" data-id="<?php echo $value['matid']; ?>" id="<?php echo $value['matid']; ?>" onclick="document.getElementById('euser').style.display='block'" ><i class="fa fa-edit"></i></button>
                        <?php } if($_SESSION['delete_group'] == 1){ ?>
                        <!--<a class="btn btn-danger btn-xs" href="<?php echo site_url('Chartofaccounting/delete_major_account_type').'/'.$value['matid'] ?>" onclick="return confirm('Are you sure you want to delete this Sub Account Type ?');" ><i class="fa fa-trash"></i></a>-->
                        <?php } ?>
                      </td>
                    </tr>   
                    <?php } ?> 
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        <?php if($_SESSION['new_group'] == 1){ ?>
          <div class="col-md-4 col-sm-4 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Groups Account Type</h3>
              </div>
              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Chartofaccounting/save_major_account_type") ?>">
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Select Account *</label>
                    <select type="text" class="form-control select2" name="catid" required >
                      <option value="">Select One</option>
                      <?php foreach ($atype as $value) { ?>
                      <option value="<?php echo $value['catid']; ?>"><?= $value['catName']; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Groups Account Type *</label>
                    <input type="text" class="form-control" name="scaType" placeholder="Groups Account Type" required >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Groups Account Code *</label>
                    <input type="text" class="form-control" name="mCode"  value="0" required >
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
            <h4 class="modal-title">Groups Account Type</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Chartofaccounting/update_major_account_type');?>" method="post">
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Select Account *</label>
              <select type="text" class="form-control" name="catid" id="catid" required >
                <option value="">Select One</option>
                <?php foreach ($atype as $value) { ?>
                <option value="<?php echo $value['catid']; ?>"><?= $value['catName']; ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Groups Account Type *</label>
              <input type="text" class="form-control" name="scaType" id="scaType"required >
            </div>
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Groups Account Code *</label>
              <input type="text" class="form-control" name="mCode" id="mCode" required >
            </div>
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Status</label>
              <select class="form-control" name="status" id="status" >
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>
            <input type="hidden" name="matid" id="matid" required >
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
          var matid = $(this).attr("id");
          //alert(l_id);
          $('input[name="matid"]').val(matid);
          });

        $(document).on('click','.euser',function(){
          var id = $(this).attr('id');
          var url = '<?php echo base_url() ?>Chartofaccounting/get_major_account_type_data';
              //alert(url);
          $.ajax({
            method: 'POST',
            url     : url,
            dataType: 'json',
            data    : {'id' : id},
            success:function(data){ 
              //alert(data);
              var HTML = data['catid'];
              var HTML2 = data['scaType'];
              var HTML3 = data['mCode'];
                //alert(HTML);
              $("#catid").val(HTML);
              $("#scaType").val(HTML2);
              $("#mCode").val(HTML3);
              },
            error:function(){
              alert('error');
              }
            });
          });
        });
    </script>