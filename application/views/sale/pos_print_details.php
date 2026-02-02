<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title></title>
    <base href="" />
    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="pragma" content="no-cache" />
    <link rel="shortcut icon" href="assets/images/icon.png" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/assets/styles/theme.css" type="text/css" />
    <style type="text/css" media="all">
    body {
        color: #000;
    }

    #wrapper {
        max-width: 480px;
        margin: 0 auto;
        padding-top: 20px;
    }

    .btn {
        border-radius: 0;
        margin-bottom: 5px;
    }

    .bootbox .modal-footer {
        border-top: 0;
        text-align: center;
    }

    h3 {
        margin: 5px 0;
    }

    .order_barcodes img {
        float: none !important;
        margin-top: 5px;
    }

    @media print {
        .no-print {
            display: none;
        }

        #wrapper {
            max-width: 480px;
            width: 100%;
            min-width: 250px;
            margin: 0 auto;
        }

        .no-border {
            border: none !important;
        }

        .border-bottom {
            border-bottom: 1px solid #ddd !important;
        }

        table tfoot {
            display: table-row-group;
        }
    }
    </style>
</head>
<?php
                        if($sales->custType == 'G')
                          {
                          $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$sales->custid)->get()->row();
                          if($subaccount)
                            {
                            $pname = $subaccount->caType;
                            }
                          else
                            {
                            $pname = 'N/A';
                            }
                          }
                        else if($sales->custType == 'L')
                          {
                          $chaccount = $this->db->select("cadetails")->FROM('child_atype')->where('caid',$sales->custid)->get()->row();
                          if($chaccount)
                            {
                            $pname = $chaccount->cadetails;
                            }
                          else
                            {
                            $pname = 'N/A';
                            }
                          }
                        else
                          {
                          $pname = 'N/A';
                          }
                        
                        if($sales->slType == 'M')
                          {
                          $mainaccount = $this->db->select("scaType")->FROM('major_atype')->where('matid',$sales->sLegder)->get()->row();
                          if($mainaccount)
                            {
                            $slname = $mainaccount->scaType;
                            $contact = 'N/A';
                            }
                          else
                            {
                            $slname = 'N/A';
                            $contact = 'N/A';
                            }
                          }
                        else if($sales->slType == 'G')
                          {
                          $subaccount = $this->db->select("caType")->FROM('sub_atype')->where('satid',$sales->sLegder)->get()->row();
                          if($subaccount)
                            {
                            $slname = $subaccount->caType;
                            $contact = 'N/A';
                            }
                          else
                            {
                            $slname = 'N/A';
                            $contact = 'N/A';
                            }
                          }
                        else if($sales->slType == 'L')
                          {
                          $chaccount = $this->db->select("cadetails,chMobile")->FROM('child_atype')->where('caid',$sales->sLegder)->get()->row();
                          if($chaccount)
                            {
                            $slname = $chaccount->cadetails;
                            $contact = $chaccount->chMobile;
                            }
                          else
                            {
                            $slname = 'N/A';
                            $contact = 'N/A';
                            }
                          }
                        else
                          {
                          $slname = 'N/A';
                          $contact = 'N/A';
                          }
                        ?>

<body>
    <div id="wrapper">
        <div id="receiptData">
            <div class="no-print">
            </div>
            <div id="receipt-data">
                <div class="text-center">
                    <!--<img src="http://localhost/pos_ok/assets/uploads/logos/Sunshine_Logo.png" alt="">-->
                    <span
                        style="text-transform: uppercase; font-size: 18px;"><b><?php echo $company->com_name; ?></b></span>
                    <p><?php echo $company->com_address; ?> <br>Tel: <?php echo $company->com_mobile; ?><br><span
                            style='text-transform: uppercase; font-size: 18px;'>Invoice<span> </p>
                </div>
                Date: <?php echo date('d-m-Y', strtotime($sales->saDate )); ?><br>
                Invoice No:<?php echo $sales->invoice; ?><br>
                Party Name : <?php echo $pname; ?><br>
                Sales Ledger : <?php echo $slname; ?><br>
                Contact No. : <?php echo $contact; ?>
                
                        
                <!--<p>-->
                <!--    <h3><b>Party Name : <?php echo $pname; ?></b></h3>-->
                <!--    <h3><b>Sales Ledger : <?php echo $slname; ?></b></h3>-->
                <!--</p>-->
                <div style="clear:both;"></div>
                <table class="table table-condensed">
                    <thead>
                        <tr>
                            <th class="no-border border-bottom">SN</th>
                            <th class="no-border border-bottom">ITEM</th>
                            <th class="no-border border-bottom">QTY</th>
                            <th class="no-border border-bottom">AMOUNT</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                          $i = 0;
                          $st = 0;
                          foreach ($salesp as $value){
                          $i++;
                          ?>
                        <tr>
                            <td class="no-border border-bottom"><?php echo $i; ?></td>
                            <td class="no-border border-bottom"><?php echo $value->pName.' ( '.$value->pCode.' )'; ?></td>
                            <td class="no-border border-bottom"><?php echo $value->quantity; ?></td>
                            <td class="no-border border-bottom"><?php echo number_format($value->tprice, 1); $st += $value->tprice; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="no-border border-bottom" style="text-align: right;">Sub Total :</th>
                            <td class="no-border border-bottom"><?php echo number_format($st, 2); ?></td>
                        </tr>
                        <tr>
                            <th colspan="3" class="no-border border-bottom" style="text-align: right;">VAT Amount (+):</th>
                            <td class="no-border border-bottom"><?php echo number_format($sales->vAmount, 2); ?></td>
                        </tr>
                        <tr>
                            <th colspan="3" class="no-border border-bottom" style="text-align: right;">AIT Amount (+):</th>
                            <td class="no-border border-bottom"><?php echo number_format($sales->aAmount, 2); ?></td>
                        </tr>
                        <tr>
                            <th colspan="3" class="no-border border-bottom" style="text-align: right;">Discount (-):
                            </th>
                            <td class="no-border border-bottom"><?php echo number_format($sales->disAmount, 2); ?>
                            </td>
                        </tr>
                        <tr>
                            <th colspan="3" class="no-border border-bottom" style="text-align: right;">Net Amount :</th>
                            <td class="no-border border-bottom">
                                <?php echo number_format($sales->tAmount, 2); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
                <p class="text-center">ধন্যবাদ আবার আসবেন @ <?php echo $company->com_name; ?></p>
            </div>
            <div id="buttons" style="padding-top:10px; text-transform:uppercase;" class="no-print">
                <hr>
                <span class="pull-right col-xs-12">
                    <button onclick="window.print();" class="btn btn-block btn-primary">Print</button> </span>
                <span class="col-xs-12">
                    <a class="btn btn-block btn-warning" href="<?=base_url('posSales')?>">Back to POS</a>
                </span>
                <div style="clear:both;"></div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/assets/js/jquery-2.0.3.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/assets/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/assets/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/assets/js/custom.js"></script>
    <script type="text/javascript">
    $(window).load(function() {
        window.print();
        return false;
    });
    </script>
</body>

</html>
