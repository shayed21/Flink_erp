<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>
    
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Product</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
              <li class="breadcrumb-item active">Product</li>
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
                <h3 class="card-title">Product Information</h3>
              </div>

              <div class="card-body">
                <div class="col-md-12 col-sm-12 col-12">
                  <?php $id = $product[0]['pid']; ?>
                  <form action="<?php echo base_url().'pQrcode/'.$id; ?>" method="get">
                    <div class="row">
                      <div class="form-group col-md-4 col-sm-4 col-xs-12">
                        <label>Number of Print *</label>
                        <input type="text" class="form-control" name="nopack" placeholder="Number of Print" required >
                      </div>
                      <div class="form-group col-md-2 col-sm-2 col-xs-12">
                        <button type="submit" name="search" class="btn btn-info" style="margin-top: 30px;"><i class="fa fa-search-plus" ></i>&nbsp;Search</button>
                      </div>
                    </div>
                  </form>
                </div>
                
                <?php if(isset($_GET['search'])) { ?>
                <div class="col-sm-12 col-md-12 col-12" >
                  <div id="printArea" >
                  <div class="row"  >
                    <?php for($i = 0; $i < $nopack; $i++){ ?>
                    <div class="col-sm-2 col-md-2 col-3" style="text-align: right;" >
                      <div class="col-sm-12 col-md-12 col-12">
                        <?php 
                        $qrdata = 'https://khoshrozltd.com/';
                        $this->load->library('ciqrcode');
                        $params['data'] = $qrdata;
                        $params['level'] = 'H';
                        $params['size'] = 10;
                        $params['savename'] = FCPATH.'upload/qrcode/'.$product[0]['pCode'].'_mReciept'.'.png';
                        $this->ciqrcode->generate($params);
                        ?>
                      </div>
                      <div class="col-sm-12 col-md-12 col-12">
                        <img src="<?php echo base_url().'upload/qrcode/'.$product[0]['pCode'].'_mReciept'.'.png'; ?>" style="height: 200px; width: auto;" alert="qrcode">
                      </div>
                    </div>
                    <!--<div class="col-sm-10 col-md-10 col-9" >-->
                    <!--  <div class="col-sm-12 col-md-12 col-12">-->
                    <!--    <h4><b><?php echo $product[0]['pName']; ?></b></h4>-->
                    <!--  </div>-->
                    <!--  <div class="col-sm-12 col-md-12 col-12">-->
                    <!--    <h4><b><?php echo $product[0]['pCode']; ?></b></h4>-->
                    <!--  </div>-->
                    <!--</div>-->
                    <?php } ?>
                  </div>
                  </div>
                  
                  <div class="form-group col-sm-12 col-md-12 col-xs-12" style="text-align: center; margin-top: 20px">      
                    <a href="javascript:void(0)" value="Print" onclick="printDiv('printArea')" class="btn btn-primary"><i class="fa fa-print"> </i> Print</a>
                  </div>
                </div>
                <?php } ?>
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
        $('#header').show();
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
        
        window.location.reload();
        }
    </script>