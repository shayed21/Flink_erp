<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Leave Applicaton</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Leave Application</li>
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
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Leave Application List</h3>
              <?php if($_SESSION['new_lapply'] == 1){ ?>
              <button type="button" class="btn btn-primary add_customer" data-toggle="modal" data-target=".bs-example-modal-add_customer" style="float: right;" ><i class="fa fa-plus"></i> New Application</button>
              <?php } ?>
            </div>

            <div class="card-body">
              <table id="example" class="table table-responsive table-bordered">
                <thead>
                  <tr>
                    <th style="width: 5%;">#SN.</th>
                    <th>Apply Code</th>
                    <th>Apply Date</th>
                    <th>Leave Type</th>
                    <th>Leave Left</th>
                    <th>From Days</th>
                    <th>To Days</th>
                    <th>Apply Days</th>
                    <th>Aprove Days</th>
                    <th>Notes</th>
                    <th>Status</th>
                    <th style="width: 10%;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 0;
                  foreach ($leave as $value) {
                  $i++;
                  ?>
                  <tr class="gradeX">
                    <td><?php echo $i; ?></td>
                    <td><?php echo $value['leaveCode']; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($value['regdate'])); ?></td>
                    <td><?php echo $value['leaveType']; ?></td>
                    <td><?php echo $value['leave_left']; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($value['fdate'])); ?></td>
                    <td><?php echo date('d-m-Y', strtotime($value['tdate'])); ?></td>
                    <td><?php echo $value['apply_day']; ?></td>
                    <td><?php echo $value['approve_day']; ?></td>
                    <td><?php echo $value['note']; ?></td>
                    <td><?php echo $value['status']; ?></td>
                    <td>
                        <a class="btn btn-success btn-xs" href="<?php echo site_url().'viewLeave/'.$value['laid']; ?>"><i class="fa fa-eye"></i></a>
                      <!--<button type="button" class="btn btn-success btn-sm user_edit" data-toggle="modal" data-target=".bs-example-modal-euser" data-id="<?php echo $value['laid']; ?>" id="<?php echo $value['laid']; ?>" onclick="document.getElementById('user_edit').style.display='block'" ><i class="fa fa-eye"></i>&nbsp;View</button>-->
                    </td>
                  </tr>   
                  <?php } ?> 
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

    <div class="modal fade bs-example-modal-add_customer" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content" >
          <div class="modal-header">
            <h4 class="modal-title">Leave Application Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Hradmin/save_leave_application');?>" method="post">
            <div class="col-md-12 col-sm-12 col-12">
              <div class="row">
                <?php if($_SESSION['role'] > 2){ ?>
                <input type="hidden" class="form-control" name="empid" value="<?php echo $_SESSION['empid']; ?>" required >
                <?php } else { ?>
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>Select Employee *</label>
                  <select type="text" class="form-control" name="empid" required >
                    <option value="">Select One</option>
                    <?php foreach($employee as $value) { ?>
                    <option value="<?php echo $value['empid']; ?>"><?= $value['empName']; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <?php } ?>
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>Leave Type *</label>
                  <select type="text" class="form-control" name="ltype" id="ltype" required >
                    <option value="">Select One</option>
                    <?php foreach ($leaveType as $value) { ?>
                    <option value="<?php echo $value['ltid']; ?>"><?= $value['leaveType']; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>Leave Left *</label>
                  <input type="text" class="form-control" name="leaveleft" id="leaveleft" style="color: red;" readonly required >
                </div>
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>Leave Limit *</label>
                  <input type="text" class="form-control" name="leavelimit" id="leavelimit" style="color: red;" readonly required >
                </div>
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>From Date *</label>
                  <input type="text" class="form-control datepicker" name="from_days" id="start_date" value="<?php echo date('m/d/Y') ?>" placeholder="From Date" required >
                </div>
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>To Date *</label>
                  <input type="text" class="form-control pull-right datepicker" name="to_days" id="end_date" value="<?php echo date('m/d/Y') ?>" placeholder="To Date" required >
                </div>
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>Number of Days *</label>
                  <input type="text" class="form-control" name="apply_days" id="days_l" value="0" readonly required >
                </div>
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>Subject *</label>
                  <input type="text" class="form-control" name="subject" placeholder="Application Subject" required >
                </div>
                <div class="form-group col-md-8 col-sm-8 col-12">
                  <label>Application Message *</label>
                  <textarea name="application" class="form-control" placeholder="Application Message" required rows="6"></textarea>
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
      <div class="modal-dialog modal-lg">
        <div class="modal-content" >
          <div class="modal-header">
            <h4 class="modal-title">Leave Application Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <div class="col-md-12 col-sm-12 col-12">
            <div class="row">
              <div class="col-md-6 col-sm-6 col-12">

                <div class="form-group">
                  Apply Date : <span id="regdate"></span>
                </div>
                <div class="form-group">
                  Leave Type : <span id="leaveType"></span>
                </div>
                <div class="form-group">
                  Apply Date : <span id="fdate"></span> - <span id="tdate"></span>
                </div>
                <div class="form-group">
                  Approve Date : <span id="afdate"></span> - <span id="atdate"></span>
                </div>
                <div class="form-group">
                  Apply Day : <span id="apply_day"></span>
                </div>
                <div class="form-group">
                  Approve Day : <span id="approve_day"></span>
                </div>
                <div class="form-group">
                  Notes : <span id="note"></span>
                </div>
                <div class="form-group">
                  Status : <span id="status"></span>
                </div>
              </div>

              <div class="col-md-6 col-sm-6 col-12">
                <div class="form-group">
                  <p id="subject"></p>
                </div>
                <div class="form-group">
                  <p id="application"></p>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
          </div>
        </div>
      </div>
    </div>

<?php $this->load->view('footer/footer'); ?>

    <script type="text/javascript">
      $(document).ready(function(){
        $('#ltype').change(function(){
          var url = '<?= base_url('Hradmin/get_leave_days_total');?>';
          var id = $('#ltype').val();
            // alert(url);alert(id);
          $.ajax({
            method: 'POST',
            url     : url,
            dataType: 'json',
            data    : {'id' : id},
            success:function(data){        
              var HTML =  data['leave_left'];
              var HTML2 =  data['leave_limit'];
              // alert(day);
              $('#leaveleft').val(HTML);
              $('#leavelimit').val(HTML2);
              },
            error:function(data){
              alert('error');
              }
            });
          });
       
        $('#start_date').change(function(){
          var start = new Date($('#start_date').val());
          var end = new Date($('#end_date').val());
            //alert(start); alert(end);
          var diff = new Date(end - start);
              //alert(diff);
          days = diff/1000/60/60/24;
          var rdays = (Math.round(days)) + 1;
            //alert(rdays);
          $('#days_l').val(rdays);
          });

        $('#end_date').change(function(){
          var start = new Date($('#start_date').val());
          var end = new Date($('#end_date').val());
          var diff = new Date(end - start);
            //alert(diff);
          days = diff/1000/60/60/24;
          var rdays = (Math.round(days)) + 1;
            //alert(rdays);
          $('#days_l').val(rdays);
          });
        });
    </script>

    <script type="text/javascript">
      $(document).ready(function(){
        $(document).on('click','.user_edit',function(){
          var id = $(this).attr("id");
            // alert(id);
          var url = '<?php echo base_url() ?>Hradmin/get_user_lapply_data/'+id;
        //   alert(url);
          $.ajax({
            method  : 'POST',
            url     : url,
            dataType: 'json',
            // data    : {'id': id},
            success:function(data){ 
        //   cos(data);
            //var rd = data["regdate"];
            //var rdate = Date.parse(rd);
            var HTML = '<span>'+data["regdate"]+'</span>';
            var HTML2 = '<span>'+data["leaveType"]+'</span>';
            var HTML3 = '<span>'+data["fdate"]+'</span>';
            var HTML4 = '<span>'+data["tdate"]+'</span>';
            var HTML5 = '<span>'+data["afdate"]+'</span>';
            var HTML6 = '<span>'+data["atdate"]+'</span>';
            var HTML7 = '<span>'+data["apply_day"]+'</span>';
            var HTML8 = '<span>'+data["approve_day"]+'</span>';
            var HTML9 = '<span>'+data["note"]+'</span>';
            var HTML10 = '<span>'+data["status"]+'</span>';
            var HTML11 = '<span>'+data["lsubject"]+'</span>';            
            var HTML12 = '<span>'+data["lapplication"]+'</span>';

              //alert(rd); alert(rdate);

            //$("#regdate").text(rdate.toString('dd-MM-yyyy'));
            $("#regdate").html(HTML);
            $("#leaveType").html(HTML2);
            $("#fdate").html(HTML3);
            $("#tdate").html(HTML4);
            $("#afdate").html(HTML5);
            $("#atdate").html(HTML6);
            $("#apply_day").html(HTML7);
            $("#approve_day").html(HTML8);
            $("#note").html(HTML9);
            $("#status").html(HTML10);
            $("#subject").html(HTML11);
            $("#application").html(HTML12)
            },
            error:function(){
            alert('error');
            }
          });
        });
      });
    </script>