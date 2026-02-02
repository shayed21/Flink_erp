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
            </div>

            <div class="card-body">
              <table id="example" class="table table-responsive table-bordered">
                <thead>
                  <tr>
                    <th style="width: 5%;">#SN.</th>
                    <th>Apply Code</th>
                    <th>Apply Date</th>
                    <th>Leave Type</th>
                    <th>Apply By</th>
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
                    <td><?php echo $value['name']; ?></td>
                    <td><?php echo $value['leave_left']; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($value['fdate'])); ?></td>
                    <td><?php echo date('d-m-Y', strtotime($value['tdate'])); ?></td>
                    <td><?php echo $value['apply_day']; ?></td>
                    <td><?php echo $value['approve_day']; ?></td>
                    <td><?php echo $value['note']; ?></td>
                    <td><?php echo $value['status']; ?></td>
                    <td>
                      <!--<button type="button" class="btn btn-success btn-xs user_edit" data-toggle="modal" data-target=".bs-example-modal-euser" data-id="<?php echo $value['laid']; ?>" id="<?php echo $value['laid']; ?>" onclick="document.getElementById('user_edit').style.display='block'" ><i class="fa fa-eye"></i>&nbsp;</button>-->
                      <a class="btn btn-success btn-xs" href="<?php echo site_url().'viewLeave/'.$value['laid']; ?>"><i class="fa fa-eye"></i></a>
                      <?php if($value['status'] == 'Pending'){ ?>
                      <?php if($_SESSION['approve_leave'] == 1){ ?>
                      <button type="button" class="btn btn-info btn-xs lapprove" data-toggle="modal" data-target=".bs-example-modal-lapprove" data-id="<?php echo $value['laid']; ?>" id="<?php echo $value['laid']; ?>" onclick="document.getElementById('lapprove').style.display='block'" ><i class="far fa-check-circle"></i>&nbsp;</button>
                      <button type="button" class="btn btn-danger btn-xs lcancel" data-toggle="modal" data-target=".bs-example-modal-lcancel" data-id="<?php echo $value['laid']; ?>" id="<?php echo $value['laid']; ?>" onclick="document.getElementById('lcancel').style.display='block'" ><i class="far fa-window-close"></i>&nbsp;</button>
                      <?php } } ?> 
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

    <div class="modal fade bs-example-modal-lapprove" tabindex="-1" role="dialog" aria-hidden="true">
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
                  Apply Date : <span id="reg2date"></span>
                </div>
                <div class="form-group">
                  Leave Type : <span id="leave2Type"></span>
                </div>
                <div class="form-group">
                  Apply Date : <span id="f2date"></span> - <span id="t2date"></span>
                </div>
                <div class="form-group">
                  Apply Day : <span id="apply2day"></span>
                </div>
                <div class="form-group">
                  Leave Left : <span id="leave2left"></span>
                </div>
              </div>

              <div class="col-md-6 col-sm-6 col-12">
                <div class="form-group">
                  <p id="subject2"></p>
                </div>
                <div class="form-group">
                  <p id="application2"></p>
                </div>
              </div>
            </div>
          </div>
          <form action="<?php echo base_url('Hradmin/approve_leave_application');?>" method="post">
            <div class="col-md-12 col-sm-12 col-12">
              <div class="row">
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>Leave From Date *</label>
                  <input type="text" name="sdate" class="form-control datepicker" id="start_date"  placeholder="From Date" required >
                </div>
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>Leave To Date *</label>
                  <input type="text" name="edate" class="form-control datepicker" id="end_date" placeholder="To Date" required >
                </div>
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>Number of Days *</label>
                  <input type="text" class="form-control" id="days_l" name="adays" value="0" readonly required >
                </div>
                <div class="form-group col-md-4 col-sm-4 col-12">
                  <label>Notes</label>
                  <input type="text" class="form-control" name="note" placeholder="If Have Any Notes" >
                </div>
              </div>
            </div>
            <input type="hidden" class="form-control" name="empid" id="empid" required >
            <input type="hidden" class="form-control" name="lt_id" id="lt_id" required >
            <input type="hidden" class="form-control" name="lleft" id="lleft" required >
            <input type="hidden" class="form-control" name="la_id" id="laid" required >
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary"><i class="far fa-save"></i>&nbsp;&nbsp;Submit</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i>&nbsp;&nbsp;Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade bs-example-modal-lcancel" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content" >
          <div class="modal-header">
            <h4 class="modal-title">Cancel Leave Apply</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          </div>
          <form action="<?php echo base_url('Hradmin/cancel_leave_application');?>" method="post">
            <div class="col-md-12 col-sm-12 col-12">
              <div class="form-group">
                <label>Cancel Notes *</label>
                <input type="text" class="form-control" name="notes" placeholder="notes" required >
              </div>
              <input type="hidden" class="form-control" name="la_id" id="la_id" required >
            </div>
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
        $(document).on('click','.user_edit',function(){
          var id = $(this).attr("id");
            //alert(id);
          var url = '<?php echo base_url() ?>Hradmin/get_user_lapply_data';
          //alert(url);
          $.ajax({
            method: 'POST',
            url     : url,
            dataType: 'json',
            data    : {'id' : id},
            success:function(data){ 
          //alert(data);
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

    <script type="text/javascript">
      $(document).ready(function(){
        $(document).on('click','.lapprove',function(){
          var catid = $(this).attr("id");
          $('input[name="la_id"]').val(catid);
          });

        $(document).on('click','.lapprove',function(){
          var id = $(this).attr("id");
            //alert(id);
          var url = '<?php echo base_url() ?>Hradmin/get_user_lapply_data/'+id;
          //alert(url);
          $.ajax({
            method: 'POST',
            url     : url,
            dataType: 'json',
            // data    : {'id' : id},
            success:function(data){ 
          //alert(data);
            //var rd = data["regdate"];
            //var rdate = Date.parse(rd);
            var fdate = new Date(data["fdate"]);
            var tdate = new Date(data["tdate"]);
            // alert(fdate.toLocaleDateString());
            var HTML = '<span>'+data["regdate"]+'</span>';
            var HTML2 = '<span>'+data["leaveType"]+'</span>';
            var HTML3 = '<span>'+data["fdate"]+'</span>';
            var HTML4 = '<span>'+data["tdate"]+'</span>';
            var HTML5 = '<span>'+data["leave_left"]+'</span>';
            var HTML6 = data["regby"];
            var HTML7 = '<span>'+data["apply_day"]+'</span>';
            var HTML8 = data["lt_id"];
            var HTML9 = data["leave_left"];
            var HTML11 = '<span>'+data["lsubject"]+'</span>';            
            var HTML12 = '<span>'+data["lapplication"]+'</span>';
              //alert(rd); alert(rdate);
            //$("#regdate").text(rdate.toString('dd-MM-yyyy'));
            $("#reg2date").html(HTML);
            $("#leave2Type").html(HTML2);
            $("#f2date").html(HTML3);
            $("#start_date").val(fdate.toLocaleDateString());
            $("#t2date").html(HTML4);
            $("#end_date").val(tdate.toLocaleDateString());
            $("#t2date").html(HTML4);
            $("#leave2left").html(HTML5);
            $("#empid").val(HTML6);
            $("#apply2day").html(HTML7);
            $("#lt_id").val(HTML8);
            $("#lleft").val(HTML9);
            $("#subject2").html(HTML11);
            $("#application2").html(HTML12)
            },
            error:function(){
            alert('error');
            }
          });
        });
      });
    </script>

    <script type="text/javascript">
      $(document).ready(function(){       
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
        $(document).on('click','.lcancel',function(){
          var catid = $(this).attr("id");
          $('input[name="la_id"]').val(catid);
          });
        });
    </script>