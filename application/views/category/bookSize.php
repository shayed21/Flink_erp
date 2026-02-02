<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Book Size</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Book Size</li>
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
          <div class="col-md-8 col-sm-8 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Book Size List</h3>
              </div>

              <div class="card-body">
                <table id="example" class="table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Size</th>
                      <th>Status</th>
                      <th style="width: 13%;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    foreach ($booksize as $key => $value) { 
                    $i++;
                    ?>
                    <tr class="gradeX">      
                      <td><?php echo $i; ?></td>
                      <td><?php echo $value['bsName']; ?></td>
                      <td><?php echo $value['status']; ?></td>
                      <td>
                        <?php if($_SESSION['edit_book_size'] == 1){ ?>
                        <button type="button" class="btn btn-success btn-xs editCompany" data-toggle="modal" data-target=".bs-example-modal-editCompany" data-id="<?php echo $value['bsid']; ?>" ><i class="fa fa-edit"></i></button>
                        <?php } if($_SESSION['delete_book_size'] == 1){ ?>
                        <a class="btn btn-danger btn-xs" href="<?php echo site_url('Category/delete_size').'/'.$value['bsid']; ?>" onclick="return confirm('Are you sure you want to Delete this size ?');" ><i class="far fa-trash-alt"></i></a>
                        <?php } ?>
                      </td>
                    </tr>   
                    <?php } ?> 
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="modal fade bs-example-modal-editCompany" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-sm">
              <div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title">Book Size Information</h4>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>
                <form action="<?php echo base_url('Category/update_size'); ?>" method="post">
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Size *</label>
                    <input type="text" class="form-control" name="bsName" id="bsName" placeholder="Size" required >
                  </div>
                  
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Status</label>
                    <select class="form-control" name="status" id="status" >
                      <option value="Active">Active</option>
                      <option value="Inactive">Inactive</option>
                    </select>
                  </div>
                  <input type="hidden" id="bsid" name="bsid" required >
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Update</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          
          <?php if($_SESSION['new_book_size'] == 1){ ?>
          <div class="col-md-4 col-sm-4 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Book Size Information</h3>
              </div>
              <div class="card-body">
                <form method="POST" action="<?php echo base_url() ?>Category/save_size" >
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Size *</label>
                    <input type="text" class="form-control" name="bsName" placeholder="Size *" required >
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

<?php $this->load->view('footer/footer'); ?>

    
    <script type="text/javascript">
      $(document).ready(function(){
        $(".editCompany").click(function(){
          var catid = $(this).data('id');
            //alert(l_id);
          $('input[name="bsid"]').val(catid);
          });

        $('.editCompany').click(function(){
          var id = $(this).data('id');
          var url = '<?php echo base_url() ?>Category/get_book_size_data';
            //alert(url);
            $.ajax({
              method: 'POST',
              url     : url,
              dataType: 'json',
              data    : {'id' : id},
              success:function(data){ 
              //alert(data);
              var HTML = data["bsName"];
              var HTML5 = data["status"];
              //alert(HTML);
              $("#bsName").val(HTML);
              $("#status").val(HTML5);
              },
            error:function(){
              alert('error');
              }
            });
          });
        });
    </script>