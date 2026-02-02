<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Performance Bonus Setup</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Performance Bonus Setup</li>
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
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Performance Bonus List</h3>
                <?php if($_SESSION['new_pbouns'] == 1){ ?>
                <button type="button" class="btn btn-primary add_customer" data-toggle="modal" data-target=".bs-example-modal-add_customer" style="float: right;" ><i class="fa fa-plus"></i> New Performance Bonus</button>
                <?php } ?>
              </div>
              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Employee</th>
                      <th>Month</th>
                      <th>Year</th>
                      <th>Bonus</th>
                      <th>Notes</th>
                      <th style="width: 10%;">Action</th>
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
                      <td><?php echo $value['empName'].' ( '.$value['empCode'].' )'; ?></td>
                      <td>
                        <?php
                        $month = $value['month'];
                        if($month == 1)
                          {
                          $name = 'January';
                          }
                        elseif($month == 2)
                          {
                          $name = 'February';
                          }
                        elseif($month == 3)
                          {
                          $name = 'March';
                          }
                        elseif($month == 4)
                          {
                          $name = 'April';
                          }
                        elseif($month == 5)
                          {
                          $name = 'May';
                          }
                        elseif($month == 6)
                          {
                          $name = 'June';
                          }
                        elseif($month == 7)
                          {
                          $name = 'July';
                          }
                        elseif($month == 8)
                          {
                          $name = 'August';
                          }
                        elseif($month == 9)
                          {
                          $name = 'September';
                          }
                        elseif($month == 10)
                          {
                          $name = 'October';
                          }
                        elseif($month == 11)
                          {
                          $name = 'November';
                          }
                        else
                          {
                          $name = 'December';
                          }
                        ?>
                        <?php echo $name; ?>
                      </td>
                      <td><?php echo $value['year']; ?></td>
                      <td><?php echo $value['bonus']; ?></td>
                      <td><?php echo $value['note']; ?></td>
                      <td>
                        <?php if($_SESSION['edit_pbouns'] == 1){ ?>
                        <button type="button" class="btn btn-success btn-sm euser" data-toggle="modal" data-target=".bs-example-modal-euser" data-id="<?php echo $value['pfid']; ?>" id="<?php echo $value['pfid']; ?>" onclick="document.getElementById('euser').style.display='block'" ><i class="fa fa-edit"></i></button>
                        <?php } if($_SESSION['delete_pbouns'] == 1){ ?>
                        <a class="btn btn-danger btn-sm" href="<?php echo site_url('Hradmin/delete_performance_bonus').'/'.$value['pfid'] ?>" onclick="return confirm('Are you sure you want to delete this Performance Bonus ?');" ><i class="fa fa-trash"></i></a>
                        <?php } ?>
                      </td>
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

    <div class="modal fade bs-example-modal-add_customer" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-md">
        <div class="modal-content" >
          <div class="modal-header">
            <h4 class="modal-title">Performance Bonus Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Hradmin/save_performance_bonus');?>" method="post">
            <div class="col-md-12 col-sm-12 col-12">
              <div class="row">
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Select Month *</label>
                  <select class="form-control" name="month" required >
                    <option value="">Select One</option>
                    <option value="1">January</option>
                    <option value="2">February</option>
                    <option value="3">March</option>
                    <option value="4">April</option>
                    <option value="5">May</option>
                    <option value="6">June</option>
                    <option value="7">July</option>
                    <option value="8">August</option>
                    <option value="9">September</option>
                    <option value="10">October</option>
                    <option value="11">November</option>
                    <option value="12">December</option>
                  </select>
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Select Year *</label>
                  <select class="form-control" name="year" required >
                    <?php $d = date("Y"); ?>
                    <option value="">Select One</option>
                    <?php for ($x = 2020; $x <= $d; $x++) { ?>
                    <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Select Employee *</label>
                  <select class="form-control" name="employee" required >
                    <option value="">Select One</option>
                    <?php foreach($employee as $value){ ?>
                    <option value="<?php echo $value['empid']; ?>"><?= $value['empName'].' ( '.$value['empCode'].' )'; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Bonus Amount *</label>
                  <input type="text" name="bonus" class="form-control" placeholder="Bonus" required >
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Notes</label>
                  <input type="text" name="note" class="form-control" placeholder="If Have any Notes" >
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade bs-example-modal-euser" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-md">
        <div class="modal-content" >
          <div class="modal-header">
            <h4 class="modal-title">Performance Bonus Info.</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Hradmin/update_performance_bonus');?>" method="post">
            <div class="col-md-12 col-sm-12 col-12">
              <div class="row">
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Select Month *</label>
                  <select class="form-control" name="month" id="month" required >
                    <option value="">Select One</option>
                    <option value="1">January</option>
                    <option value="2">February</option>
                    <option value="3">March</option>
                    <option value="4">April</option>
                    <option value="5">May</option>
                    <option value="6">June</option>
                    <option value="7">July</option>
                    <option value="8">August</option>
                    <option value="9">September</option>
                    <option value="10">October</option>
                    <option value="11">November</option>
                    <option value="12">December</option>
                  </select>
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Select Year *</label>
                  <select class="form-control" name="year" id="year" required >
                    <?php $d = date("Y"); ?>
                    <option value="">Select One</option>
                    <?php for ($x = 2020; $x <= $d; $x++) { ?>
                    <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Select Employee *</label>
                  <select class="form-control" name="employee" id="employee" required >
                    <option value="">Select One</option>
                    <?php foreach($employee as $value){ ?>
                    <option value="<?php echo $value['empid']; ?>"><?= $value['empName'].' ( '.$value['empCode'].' )'; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Bonus Amount*</label>
                  <input type="text" name="bonus" id="bonus" class="form-control" placeholder="Bonus" required >
                </div>
                <div class="form-group col-md-6 col-sm-6 col-12">
                  <label>Notes</label>
                  <input type="text" name="note" id="notes" class="form-control" placeholder="If Have any Notes" >
                </div>
              </div>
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
          var url = '<?php echo base_url() ?>Hradmin/get_performance_bonus_data';
              //alert(url);
          $.ajax({
            method: 'POST',
            url     : url,
            dataType: 'json',
            data    : {'id' : id},
            success:function(data){ 
                //alert(data);
              var HTML = data['empid'];
              var HTML2 = data['year'];
              var HTML3 = data['month'];
              var HTML4 = data['bonus'];
              var HTML5 = data['note'];
                //alert(HTML);
              $("#employee").val(HTML);
              $("#year").val(HTML2);
              $("#month").val(HTML3);
              $("#bonus").val(HTML4);
              $("#notes").val(HTML5);
              },
              error:function(){
              alert('error');
              }
            });
        });
      });
    </script>