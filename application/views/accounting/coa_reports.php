<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
<style>

</style>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Chart of Accounting</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Chart of Accounting</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Chart of Account</h3>
                        </div>
                        <div id="print">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-9 col-md-9 col-9">
                                        <?php $s = 0;?>
                                        <?php foreach($heads as $head){
                                            $group = $this->db->select("*")
                                                ->from('major_atype')
                                                ->where('catid',$head['catid'])
                                                ->where('status', 'Active')
                                                ->get()
                                                ->result();
                                        ?>
    
                                        <h4 class="head" style="text-decoration:underline; margin-top: 10px;">
                                            <b><?php echo $head['catName']. ' ('.$head['catid'].')'; ?></b></h4>
                                        <div class="col-sm-12 col-md-12 col-12" style="margin-left: 20px;">
                                            <?php 
                                                foreach($group as $g){
                                                $ledger = $this->db->select("*")
                                                                ->from('sub_atype')
                                                                ->where('matid', $g->matid)
                                                                ->where('status', 'Active')
                                                                ->get()
                                                                ->result();
                                            ?>
                                            <div class="col-sm-12 col-md-12 col-12 group"
                                                style="font-size:20px; color:green;"><b><?php echo $g->scaType. ' ('.$g->matid.')';?></b></div>
                                            <?php foreach($ledger as $l) {
                                                  $particular = $this->db->select("*")
                                                                ->from('child_atype')
                                                                ->where('satid', $l->satid)
                                                                ->where('status', 'Active')
                                                                ->get()
                                                                ->result();
                                                                
                                                // var_dump(sizeof($particular));
                                              
                                              ?>
                                            <div> 
                                                <a class="" data-toggle="collapse" href="#collapseExample<?php echo $s;?>"
                                                role="button" aria-expanded="false"
                                                aria-controls="collapseExample<?php echo $s;?>"
                                                style="color:blue;margin-left: 20px; font-size:18px;<?php echo (sizeof($particular) > 0)? 'text-decoration:underline;':'text-decoration:none;';?>">
                                                
                                                <?php echo $l->caType. ' ('.$l->satid.')';?>
                                                </a>
                                                <!--<div class="col-sm-12 col-md-12 col-12 ledger" style="margin-left: 20px; font-size:16px; color:blue;"><?php echo $l->caType;?></div>-->
                                                <div class="collapse" id="collapseExample<?php echo $s;?>"
                                                    style="margin-left: 60px; font-size:16px;">
                                                    <?php
                                                        $c = 0;
                                                        foreach($particular as $p) {
                                                            $c++;
                                                    ?>
                                                    <!--<div class="col-sm-12 col-md-12 col-12 ledger" style="margin-left: 60px; font-size:13px;"><i><?php echo $p->cadetails;?></i></div>-->
                                                    <?php echo $c.'. '.$p->cadetails. ' ('.$p->caid.')';?><br>
                                                    <?php } $s++; ?>
    
                                                </div>
                                            </div>
    
                                            <?php } ?>
                                            <?php } ?>
                                        </div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-sm-3 col-md-3 col-3">
                                        <h4 class="head" style="text-decoration:underline; margin-top: 10px;">
                                            <b>Nature</b></h4>
                                        <div class="col-sm-12 col-md-12 col-12" style="margin-left: 20px;">
                                            <div class="col-sm-12 col-md-12 col-12 group"
                                                style="font-size:20px; color:green;"><b>Groups (major_atype)</b></div>
                                            <div>
                                                <a class="" style="text-decoration:none;margin-left: 20px; font-size:16px; color:blue;">
                                                Ledgers (sub_atype)
                                                </a>
                                                <div class="" id="collapseExample11111"
                                                    style="margin-left: 60px; font-size:13px;">
                                                    Particulars (child_atype)
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-12 col-sm-12 col-12" style="text-align: center; margin-top: 20px">
                            <a href="javascript:void(0)" onclick="printDiv('print')" class="btn btn-primary"><i
                                    class="fa fa-print"></i> Print</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php $this->load->view('footer/footer'); ?>

<script>
    var coll = document.getElementsByClassName("collapsible");
    var i;
    for (i = 0; i < coll.length; i++) {
        coll[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var content = this.nextElementSibling;
            if (content.style.display === "block") {
                content.style.display = "none";
            } else {
                content.style.display = "block";
            }
        });
    }
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#daily').click(function() {
            $('#dreports').removeAttr('class', 'd-none');
            $('#mreports').attr('class', 'd-none');
            $('#yreports').attr('class', 'd-none');
            $('#sdate').attr('required', 'required');
            $('#edate').attr('required', 'required');
            $('#month').removeAttr('required', 'required');
            $('#year').removeAttr('required', 'required');
            $('#ryear').removeAttr('required', 'required');
        });
        $('#monthly').click(function() {
            $('#mreports').removeAttr('class', 'd-none');
            $('#dreports').attr('class', 'd-none');
            $('#yreports').attr('class', 'd-none');
            $('#sdate').removeAttr('required', 'required');
            $('#edate').removeAttr('required', 'required');
            $('#month').attr('required', 'required');
            $('#year').attr('required', 'required');
            $('#ryear').removeAttr('required', 'required');
        });
        $('#yearly').click(function() {
            $('#yreports').removeAttr('class', 'd-none');
            $('#dreports').attr('class', 'd-none');
            $('#mreports').attr('class', 'd-none');
            $('#sdate').removeAttr('required', 'required');
            $('#edate').removeAttr('required', 'required');
            $('#month').removeAttr('required', 'required');
            $('#year').removeAttr('required', 'required');
            $('#ryear').attr('required', 'required');
        });
    });
</script>