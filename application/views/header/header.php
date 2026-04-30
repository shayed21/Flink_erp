<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $title; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="<?php echo base_url('assets/assets/images/DevFlink-Logo-V3.png'); ?>">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/fontawesome-free/fontawesome6/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <!-- Date picker -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/adminlte.min.css">
    <!-- DevFlink Theme -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/devflink-app.css">
    <!-- Payroll module custom styles -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/payroll.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Select2 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/select2/css/select2.min.css">
    <!-- PDF.js -->
    <script src="https://mozilla.github.io/pdf.js/build/pdf.js"></script>
  </head>

  <style>
    /* ── Clean global overrides ── */
    body.devflink-theme{
      font-family:'Inter','Source Sans Pro',sans-serif;
    }
    .datepicker{z-index:9999!important;padding:5px!important;}
    .select2-container{
      box-sizing:border-box;display:inline-block;margin:0;
      position:relative;vertical-align:middle;width:inherit!important;
    }
    .select2-container .select2-selection--single{
      box-sizing:border-box;cursor:pointer;display:block;
      height:calc(2.25rem + 2px);user-select:none;
    }
    .input-group-append{margin-left:-32px;}
    .input-group-append button{position:absolute;height:-webkit-fill-available;}
    #example_wrapper{margin-top:20px;display:flex;flex-direction:column;}
    .h5,h5{margin-bottom:.2rem!important;line-height:0.7!important;}
    @media print{.h5,h5{margin-bottom:.2rem!important;line-height:0.7!important;}}
  </style>
