<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>


  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Leave Application</h1>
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

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Leave Application Information</h3>
              </div>

              <div class="card-body">
                <div id="print">
                  <div class="col-md-12 col-sm-12 col-12">
                    <div class="row">
                      <div class="col-md-12 col-sm-12 col-12 text-center">
                        <h4>
                        <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height:100px; width:auto;"><?php } ?>
                        </h4>
                      </div>
                      <!--<div class="col-md-2 col-sm-2 col-12"></div>-->
                      <!--<div class="col-md-6 col-sm-6 col-12 text-right">-->
                      <!--  <h6>-->
                      <!--    <br><?php if($company){ ?><?php echo $company->com_address; ?><?php } ?><br>-->
                      <!--    <?php if($company){ ?><?php echo $company->com_email; ?><?php } ?><br>-->
                      <!--    Contact No : <?php if($company){ ?><?php echo $company->com_mobile; ?><?php } ?><br>-->
                      <!--  </h6>-->
                      <!--</div>-->
                      <div class="col-md-12 col-sm-12 col-12 text-center">
                          <h4><b>ছুটির আবেদন</b></h4>
                      </div>
                       <div class="col-md-4 col-sm-4 col-4 text-left">
                           ক্রঃ নং <?=$leave->leaveCode; ?>
                       </div>
                       <div class="col-md-4 col-sm-4 col-4 text-center"></div>
                       <div class="col-md-4 col-sm-4 col-4 text-right">
                           তারিখঃ<?= ' '.date('d-m-Y', strtotime($leave->regdate))?>
                       </div>
                    </div>
                    
                    <hr>

                    <div class="row">
                      <div class="col-sm-12 col-12 invoice-col">
                        <table class="table table-striped table-bordered">
                          <tbody>
                            <tr>
                              <td><b>নাম</b></td>
                              <td><b>পদবী</b></td>
                              <td><b>বিভাগ</b></td>
                            </tr>
                            <tr>
                              <td><?php echo $leave->empName; ?></td>
                              <td><?php echo $leave->dsName; ?></td>
                              <td><?php echo $leave->dptName; ?></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-sm-12 col-12 invoice-col">
                        <p>ছুটিকালীন সময়ঃ  <u><?php echo date('d-m-Y',strtotime($leave->fdate)); ?></u> ইং তারিখ হতে <u> <?php echo date('d-m-Y',strtotime($leave->tdate)); ?></u> ইং তারিখ পর্যন্ত। ছুটির কারনঃ <u><?php echo $leave->lapplication; ?></u>।</p>
                        <!---->
                        <?php if($leave->note){ ?>
                        <p><b>Notes </b><?php echo $leave->note; ?></p>
                        <?php } ?>
                        <p>যোগাযোগের নম্বরঃ<u> <?php echo $leave->phone; ?></u></p>
                      </div>
                    </div>
                    
                  
                    
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-12" >
                          <div class="row">
                            <div class="col-md-6 col-sm-6 col-6 text-right"></div>
                            <div class="col-md-6 col-sm-6 col-6 text-right">
                              <p>................................................</p>
                              <p style="margin-right: 25px;">আবেদনকারীর স্বাক্ষর</p>
                            </div>
                          </div>
                        </div>
                    </div>
                    <hr style="border:1px dashed black;">
                  </div>
                  
                    <div class="col-md-12 col-sm-12 col-12">
                      <div class="row">
                        <div class="col-md-5 col-sm-5 col-5" style="display: -webkit-box;">
                          ছুটির স্ট্যাটাস  
                        <table class="table table-bordered" style="width:60%;">
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>তারিখে <br> 
                        
                        </div>
                       <div class="col-md-6 col-sm-6 col-6"></div><br> 
                       <div class="col-md-6 col-sm-6 col-6">
                        শুধুমাত্র এইচ আর এর ব্যবহারের জন্য<br>
                          <table class="table table-bordered">
                            <thead class="btn-default">
                              <tr style="line-height: 6px !important;" >
                                <th></th>
                                <?php  foreach($leaveType as $value){ ?>
                                <th><b><?php echo $value['leaveType']; ?></b></th>
                                <?php } ?>
                              </tr>
                            </thead>
                            <tbody>
                              <tr style="line-height: 6px !important;" >
                                <td><b>মোট ছুটি</b></td>
                                <?php foreach($leaveType as $value){ ?>
                                <td><?php echo $value['leaveDays']; ?></td>
                                <?php } ?>
                              </tr>
                              <tr style="line-height: 6px !important;" >
                                <td><b>ভোগকৃত</b></td>
                             <?php 
                              $tla = 0;
                             foreach($leaveType as $value){
                                $tleave = $this->db->select('SUM(approve_day) as tl')
                                                   ->from('leave_apply')
                                                   ->where('status','Approve')
                                                   ->where('ltid',$value['ltid'])
                                                   ->where('empid',$leave->empid)
                                                   ->get()
                                                   ->row();
                                
                                if($tleave->tl > 0){
                                    $str=$tleave->tl;
                                }
                                else{
                                    $str=0;
                                }
                                ?>
                                <td><?php echo $str; $tla += $str; ?></td>
                                <?php } ?>
                              </tr>
                              <tr style="line-height: 6px !important;" >
                                <td><b>পাওনা ছুটি</b></td>
                                <?php  foreach($leaveType as $value){
                                // var_dump($tla);
                                ?>
                                <td><?php echo ($value['leaveDays']-$tla); ?></td>
                                <?php } ?>
                              </tr>
                              <!--<tr style="line-height: 6px !important;" >-->
                                <!--<td><b>পাওনা ছুটি</b></td>-->
                                <?php 
                                    // echo '<pre>';
                                    // print_r($leaveType);
                                //     foreach($leaveType as $value){
                                //         $test = $this->db->select('leave_left, ltid')
                                //                          ->from('leave_apply')
                                //                          ->where('ltid', $value['ltid'])
                                //                          ->where('empid', $leave->empid)
                                //                          ->get()
                                //                          ->row();
                                    
                                // echo '<pre>';
                                // print_r($test);
                                ?>
                                <!--<td><?php echo ($test->leave_left); ?></td>-->
                                <?php //} ?>
                              <!--</tr>-->
                            </tbody>
                          </table>
                        </div>
                        <div class="col-md-5 col-sm-5 col-5" style="display: -webkit-box;height:10px;width:10px;">
                          <?php $lleave = $this->db->select('atdate')->from('leave_apply')->where('status','Approve')->where('empid',$leave->empid)->where('laid <',$leave->laid)->order_by('laid','DESC')->get()->row();?>
                          <!--<p>-->
                            <!--ছুটি শেষে যোগদানের তারিখঃ <u> <?php echo date('d-m-Y',strtotime($lleave->atdate)); ?></u>-->
                          <!--</p>-->
                          ছুটি শেষে যোগদানের তারিখ
                          <table class="table table-bordered" style="width:50%;">
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-12 col-sm-12 col-12" >
                          <div class="row">
                            <div class="col-md-6 col-sm-6 col-6 text-right"></div>
                            <div class="col-md-6 col-sm-6 col-6 text-right">
                              <p>................................................</p>
                              <p style="margin-right: 35px;">প্রশাসন বিভাগ</p>
                            </div>
                            <!--<div class="col-md-6 col-sm-6 col-6 text-center">-->
                            <!--  <p>........................</p>-->
                            <!--  <p>Accepted By</p>-->
                            <!--</div>-->
                          </div>
                        </div>
                    </div>
                    <hr style="border:1px dashed black;">
                     </div>
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-6"><br>
                            আমার অনুপস্থিতিতে নিম্নোক্ত ব্যাক্তি দায়িত্ব পালন করবেন । <br>
                           <br> নামঃ ...................................................................................................................<br><br>
                            পদবীঃ .................................................................................................................<br>
                        </div>
                        <div class="col-md-6 col-sm-6 col-6">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-12 text-right">
                                    ছুটির অনুমোদন <button>হ্যাঁ</button>  <button>না</button>
                                 </div>
                                 <br><br><br>
                                <div class="text-right" style="width:50%;">
                                  <p>.............................................</p>
                                  <p style="margin-right: 35px;">হেড অব অপারেশন</p>
                                </div>
                                <div class="text-right" style="width:50%;">
                                  <p>.............................................</p>
                                  <p style="margin-right: 35px;">পরিচালক</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <br>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-12" >
                          <div class="row">
                            <!--<div class="col-md-6 col-sm-6 col-6 text-right"></div>-->
                            <div class="col-md-6 col-sm-6 col-6 text-left">
                              <p>.........................................................</p>
                              <p style="margin-left: 25px;">দায়িত্ব পালনকারীর স্বাক্ষর</p>
                            </div>
                            <div class="col-md-6 col-sm-6 col-6 text-right">
                              <p>.................................................................</p>
                              <p style="margin-right: 35px;">ব্যবস্থাপনা পরিচালক মহোদয়</p>
                            </div>
                          </div>
                        </div>
                    </div>
                     <hr style="border:1px dashed black;">
                    <div class="row">
                        <div class="col-md-4 col-sm-4 col-12"></div>
                        <div class="col-md-4 col-sm-4 col-12 text-center">
                            <?php if($company){ ?><img src="<?php echo base_url().'upload/company/'.$company->com_logo; ?>" style="height:50%; width:auto;"><?php } ?>
                         </div>
                        <div class="col-md-4 col-sm-4 col-12"></div>
                        <div class="col-md-12 col-sm-12 col-12">
                               <h5><b>ছুটি মঞ্জুর</b></h5><br>
                        </div>
                        <div class="col-md-6 col-sm-6 col-12">
                            নামঃ ....................................................................................................................<br><br>
                            পদবীঃ .................................................................................................................<br>
                        </div>
                        <div class="col-md-6 col-sm-6 col-12">
                            ছুটি শুরুঃ ............................................................................................................. <br><br>
                            ছুটি শেষঃ ............................................................................................................. <br>
                        </div>
                        <div class="col-md-12 col-sm-12 col-12 text-center">
                          <br><br>   বিঃ দ্রঃ আবেদনকারীর ছুটির আগের অথবা পরের দিন সরকারী ছুটি থাকলে তা উল্লেখ করে দিতে হবে।
                        </div>
                    </div>
                  
                </div> <!--print div-->
                
                
                <div class="row no-print">
                  <div class="col-12" style="text-align: center;">
                    <a href="javascript:void(0)" class="btn btn-primary" onclick="printDiv('print')"><i class="fas fa-print"></i> Print</a>
                    <a href="<?php echo site_url('lApplylist') ?>" class="btn btn-danger"><i class="fas fa-arrow-left"></i> Back</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?php $this->load->view('footer/footer'); ?>
<script type="text/javascript">
      function printDiv(divName){
        // $('#header').show();
        
        const style = document.createElement('style')
    
        style.innerHTML = `
            
            @media print{
                .table-bordered td, .table-bordered th {
                    border: 2px solid #000 !important;
                }
                body{
                    font-weight:300;
                    font-size:18px;
                }
            }
        `;
    
        document.head.appendChild(style);
        
        var printContents = document.getElementById(divName).innerHTML;
        // var mail = document.getElementById('mail');
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        // document.mail.style.textTransform = 'lowercase';
        // document.body.style.textTransform = 'uppercase';
        window.print();
        document.body.innerHTML = originalContents;
        // document.body.style.textTransform = 'none';
        window.location.reload();
        }
</script>