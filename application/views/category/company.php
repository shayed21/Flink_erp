<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Location</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Location</li>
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
                <h3 class="card-title">Location List</h3>
                <?php if($_SESSION['new_location'] == 1){ ?>
                <button type="button" class="btn btn-primary btn-sm newCompany" data-toggle="modal" data-target=".bs-example-modal-newCompany" style="float: right; margin-left: 10px;"  ><i class="fa fa-plus"></i> New Location</button>
                <?php } ?>
              </div>

              <div class="card-body">
                <table id="example" class="table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Name</th>
                      <th>Company</th>
                      <th>Mobile</th>
                      <th>Email</th>
                      <th>Address</th>
                      <th style="width: 8%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($company as $key => $value) { 
                    $i++;
                    ?>
                    <tr class="gradeX">      
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value['compName']; ?></td>
                      <td><?php echo $value['com_name']; ?></td>
                      <td><?php echo $value['compMobile']; ?></td>     
                      <td><?php echo $value['compEmail']; ?></td>
                      <td><?php echo $value['compAddress']; ?></td>
                      <td>
                        <?php if($_SESSION['edit_location'] == 1){ ?>
                        <button type="button" class="btn btn-success btn-xs editCompany" data-toggle="modal" data-target=".bs-example-modal-editCompany" data-id="<?php echo $value['compid']; ?>" ><i class="fa fa-edit"></i></button>
                        <?php } if($_SESSION['delete_location'] == 1){ ?>
                        <a class="btn btn-danger btn-xs" href="<?php echo site_url('Category/delete_company').'/'.$value['compid']; ?>" onclick="return confirm('Are you sure you want to Delete this Location ?');" ><i class="far fa-trash-alt"></i></a>
                        <?php } ?>
                      </td>
                    </tr>   
                    <?php } ?> 
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          
          <div class="modal fade bs-example-modal-newCompany" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-sm">
              <div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title">Location Information</h4>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>
                <form action="<?php echo base_url('Category/save_company'); ?>" method="post">
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Location Name *</label>
                    <input type="text" class="form-control" name="compName" placeholder="Location Name" required >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Select Company *</label>
                    <select class="form-control" name="company" required >
                      <option value="">Select One</option>
                      <?php foreach($warehouse as $value) { ?>
                      <option value="<?php echo $value['com_pid']; ?>"><?php echo $value['com_name']; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Mobile *</label>
                    <input type="text" class="form-control" name="compMobile" placeholder="Mobile Number" required >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Email</label>
                    <input type="email" class="form-control" name="compEmail" placeholder="Email" >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Location Address *</label>
                    <input type="text" class="form-control" name="compAddress" placeholder="Location Address" required >
                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          
          <div class="modal fade bs-example-modal-editCompany" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-sm">
              <div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title">Location Information</h4>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>
                <form action="<?php echo base_url('Category/update_company'); ?>" method="post">
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Location Name *</label>
                    <input type="text" class="form-control" name="compName" id="compName" placeholder="Location Name" required >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Select Company *</label>
                    <select class="form-control" name="company" id="company" required >
                      <option value="">Select One</option>
                      <?php foreach($warehouse as $value) { ?>
                      <option value="<?php echo $value['com_pid']; ?>"><?php echo $value['com_name']; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Mobile *</label>
                    <input type="text" class="form-control" name="compMobile" id="compMobile" placeholder="Mobile Number" required >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Email</label>
                    <input type="email" class="form-control" name="compEmail" id="compEmail" placeholder="Email" >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Location Address *</label>
                    <input type="text" class="form-control" name="compAddress" id="compAddress" placeholder="Location Address" required >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Status</label>
                    <select class="form-control" name="status" id="status" >
                      <option value="Active">Active</option>
                      <option value="Inactive">Inactive</option>
                    </select>
                  </div>
                  <input type="hidden" id="compid" name="compid" required >
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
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
      $(document).ready(function(){
        $(".editCompany").click(function(){
          var catid = $(this).data('id');
            //alert(l_id);
          $('input[name="compid"]').val(catid);
          });

        $('.editCompany').click(function(){
          var id = $(this).data('id');
          var url = '<?php echo base_url() ?>Category/get_company_data';
            //alert(url);
            $.ajax({
              method: 'POST',
              url     : url,
              dataType: 'json',
              data    : {'id' : id},
              success:function(data){ 
              //alert(data);
              var HTML = data["compName"];
              var HTML1 = data["com_pid"];
              var HTML2 = data["compMobile"];
              var HTML3 = data["compEmail"];
              var HTML4 = data["compAddress"];
              var HTML5 = data["status"];
              //alert(HTML);
              $("#compName").val(HTML);
              $("#company").val(HTML1);
              $("#compMobile").val(HTML2);
              $("#compEmail").val(HTML3);
              $("#compAddress").val(HTML4);
              $("#status").val(HTML5);
              },
            error:function(){
              alert('error');
              }
            });
          });
        });
    </script>