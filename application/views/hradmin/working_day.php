<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Working Day Setup</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Working Day Setup</li>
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
          <div class="col-md-8 col-sm-8 col-12" >
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Working Day List</h3>
              </div>
              <div class="card-body">
                <table id="example" class="table table-responsive table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 5%;">#SN.</th>
                      <th>Year</th>
                      <th>Month</th>
                      <th>Working Day</th>
                      <th>Notes</th>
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
                      <td><?php echo $value['year']; ?></td>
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
                      <td><?php echo $value['workday']; ?></td>
                      <td><?php echo $value['note']; ?></td>
                      <td>
                        <?php if($_SESSION['edit_wday'] == 1){ ?>
                        <button type="button" class="btn btn-success btn-sm euser" data-toggle="modal" data-target=".bs-example-modal-euser" data-id="<?php echo $value['wd_id']; ?>" id="<?php echo $value['wd_id']; ?>" onclick="document.getElementById('euser').style.display='block'" ><i class="fa fa-edit"></i></button>
                        <?php } if($_SESSION['delete_wday'] == 1){ ?>
                        <a class="btn btn-danger btn-sm" href="<?php echo site_url('Hradmin/delete_working_day').'/'.$value['wd_id'] ?>" onclick="return confirm('Are you sure you want to delete this Working Days ?');" ><i class="fa fa-trash"></i></a>
                        <?php } ?>
                      </td>
                    </tr>   
                    <?php } ?> 
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        <?php if($_SESSION['new_wday'] == 1){ ?>
          <div class="col-md-4 col-sm-4 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Working Day Setup</h3>
              </div>
              <div class="card-body">
                <form method="POST" action="<?php echo site_url("Hradmin/save_working_day") ?>">
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Select Year *</label>
                    <select class="form-control" name="year" required >
                      <?php $d = date("Y"); ?>
                      <option value="">Select One</option>
                      <?php for ($x = 2020; $x <= $d; $x++) { ?>
                      <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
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
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Working Days *</label>
                    <input type="number" name="workday" class="form-control" placeholder="Working Days" required >
                  </div>
                  <div class="form-group col-md-12 col-sm-12 col-12">
                    <label>Notes</label>
                    <input type="text" name="notes" class="form-control" placeholder="If Have Any Notes" >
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
            <h4 class="modal-title">Working Day Info.</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Hradmin/update_working_day');?>" method="post">
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Select Year *</label>
              <select class="form-control" name="year" id="year" required >
                <?php $d = date("Y"); ?>
                <option value="">Select One</option>
                <?php for ($x = 2020; $x <= $d; $x++) { ?>
                <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group col-md-12 col-sm-12 col-12">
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
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Working Days *</label>
              <input type="number" name="workday" id="workday" class="form-control" placeholder="Working Days" required >
            </div>
            <div class="form-group col-md-12 col-sm-12 col-12">
              <label>Notes</label>
              <input type="text" name="notes" id="notes" class="form-control" placeholder="If Have Any Notes" >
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
          var url = '<?php echo base_url() ?>Hradmin/get_working_day_data';
              //alert(url);
          $.ajax({
            method: 'POST',
            url     : url,
            dataType: 'json',
            data    : {'id' : id},
            success:function(data){ 
                //alert(data);
              var HTML = data['year'];
              var HTML2 = data['month'];
              var HTML3 = data['workday'];
              var HTML4 = data['note'];
                //alert(HTML);
              $("#year").val(HTML);
              $("#month").val(HTML2);
              $("#workday").val(HTML3);
              $("#notes").val(HTML4);
              },
              error:function(){
              alert('error');
              }
            });
        });
      });
    </script>