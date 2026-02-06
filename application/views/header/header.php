<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $title; ?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url(); ?>assets/dist/img/favicon.jpg">

    <!-- Font Awesome -->
    <!--<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/fontawesome-free/css/all.min.css">-->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/fontawesome-free/fontawesome6/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

    <!-- date picker -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/devflink-app.css">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/select2/css/select2.min.css">
    <!-- Include PDF.js library -->
    <script src="https://mozilla.github.io/pdf.js/build/pdf.js"></script>
  </head>
  <style>
        #kkml{
          color: white;
      }
      #kkml:hover{
          color: gold;
      }
      .dropdown-menu{
     background-color: #c4ebfa;
}
.dropdown-divider
{
    border-top: 1px solid blue;
}
    .datepicker {
      z-index: 9999 !important;
    }
    .select2-container {
        box-sizing: border-box;
        display: inline-block;
        margin: 0;
        position: relative;
        vertical-align: middle;
        width:inherit !important;
    }
    .select2-container .select2-selection--single {
        box-sizing: border-box;
        cursor: pointer;
        display: block;
        height: calc(2.25rem + 2px);;
        user-select: none;
        -webkit-user-select: none;
    }
    .input-group-append{
        margin-left:-32px;
    }
    .input-group-append button{
        position: absolute; 
        height: -webkit-fill-available;
    }
    #example_wrapper{
        margin-top:20px;
        display:flex;
        flex-direction:column;
    }
    /*button.dt-button, div.dt-button, a.dt-button, input.dt-button {*/
    /*    padding: 0.5em 1em;*/
    /*    border: 1px solid rgba(0, 0, 0, 0.3);*/
    /*    border-radius: 2px;*/
    /*    cursor: pointer;*/
   
    /*}*/
     .dt-buttons .dt-button{
        background-color: #bed6ff;
        color:black;
    }
    
    .dt-button :hover{
        color:  #6400ff;
    }
    .datepicker {
      z-index: 9999 !important;
      padding: 5px !important;
    }
    table.table-bordered.dataTable th:last-child, table.table-bordered.dataTable th:last-child, table.table-bordered.dataTable td:last-child, table.table-bordered.dataTable td:last-child {
        border-right-width: 0px;
    }
    table.table-bordered.dataTable tbody th, table.table-bordered.dataTable tbody td {
        border-bottom-width: 0px;
    }
    table.table-bordered.dataTable th, table.table-bordered.dataTable td {
        border-left-width: 0px;
    }
    /*.table-bordered td, .table-bordered th {*/
    /*    border: 1px solid #000;*/
    /*}*/
    .table td, .table th {
        padding: .75rem;
        vertical-align: top;
        border-top: 1px solid #000;
    }

</style>

  <style>
    .h5, h5 {
      margin-bottom: .2rem !important;
      line-height: 0.7 !important;
      }
    @media print {
      .h5, h5 {
        margin-bottom: .2rem !important;
        line-height: 0.7 !important;
        }
      }
  </style>