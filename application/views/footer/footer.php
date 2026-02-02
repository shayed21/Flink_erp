  <footer class="main-footer" style="background-color: #001e91; ">
    <?php $company = $this->pm->company_details(); ?>
    <strong>Copyright &copy; <?php echo date("Y"); ?> <a id="kkml" href="<?php echo $company->com_web; ?>" target="_blank" ><?php echo $company->com_name; ?></a> .</strong> All rights reserved.
  </footer>
</div>

    <!-- jQuery -->
    <script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="<?php echo base_url(); ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables -->
  <script type="text/javascript"
    src="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.12.1/b-2.2.3/b-colvis-2.2.3/b-html5-2.2.3/b-print-2.2.3/datatables.min.js">
  </script>
   <!--<script src="<?php echo base_url(); ?>assets/plugins/datatables/jquery.dataTables.min.js"></script> -->
   <script src="https://cdn.datatables.net/rowgroup/1.1.4/js/dataTables.rowGroup.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>


    <!-- date-picker -->
    <script src="<?php echo base_url(); ?>assets/plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
    
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/chosen/chosen.min.css">
    <script src="<?php echo base_url(); ?>assets/chosen/chosen.jquery.min.js"></script>
    
    <!-- AdminLTE App -->
    <script src="<?php echo base_url(); ?>assets/dist/js/adminlte.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="<?php echo base_url(); ?>assets/plugins/chart.js/Chart.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/dist/js/demo.js"></script>
    <script src="<?php echo base_url(); ?>assets/dist/js/pages/dashboard3.js"></script>
    <script src="<?php echo base_url(); ?>assets/dist/js/canvasjs.js"></script>
    <!-- page script -->
    <!-- ck editor -->
    <script src="<?php echo base_url(); ?>assets/ckeditor/ckeditor.js"></script>

    <script src="<?php echo base_url(); ?>assets/plugins/select2/js/select2.min.js"></script>
    
    <script type="text/javascript">
      function googleTranslateElementInit() {
        new google.translate.TranslateElement({
          pageLanguage: 'en',
          includedLanguages: 'en,bn',
          layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
          autoDisplay: false,
          exclude: ['.notranslate'],
          multilanguagePage: true
          }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    
    <script type="text/javascript">
      function printDiv(divName){
        $('#header').show();
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        
        // Create a <style> element and append the print media CSS to it
        var style = document.createElement('style');
        style.innerHTML = `
            @media print {
                /* Landscape orientation */
                @page {
                    size:;
                }
                a{
                    color:#000 !important;
                }
                table.table-bordered.dataTable th:last-child,
                table.table-bordered.dataTable th:last-child,
                table.table-bordered.dataTable td:last-child,
                table.table-bordered.dataTable td:last-child {
                    border-right-width: 1px !important;
                }
                table.table-bordered.dataTable tbody th,
                table.table-bordered.dataTable tbody td {
                    border-bottom-width: 1px !important;
                    font-size:10px;
                }
                table.table-bordered.dataTable th,
                table.table-bordered.dataTable td {
                    border-left-width: 1px !important;
                    font-size:10px;
                }
                .table-bordered td,
                .table-bordered th {
                    border: 1px solid #000 !important;
                    font-size:10px;
                }
                .table td,
                .table th {
                    padding: .75rem;
                    vertical-align: top;
                    border-top: 1px solid #000 !important;
                    font-size:10px;
                }
                /* Prevent table rows from breaking across pages */
                table.table-bordered.dataTable tbody {
                    page-break-inside: avoid;
                }
        
                /* Allow large cells to break in the middle */
                table.table-bordered.dataTable td {
                    word-wrap: break-word;
                    max-width: 50%; /* Adjust this value to control how large cells break */
                }
                table.table-bordered tfoot {
            display: table-row-group;
        }

            } 
        `;
    
        document.head.appendChild(style);
        
        window.print();
        document.body.innerHTML = originalContents;
        window.location.reload();
        }
      function printDiv2(divName){
        $('#header').show();
        $('#signs').show();
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        
        // Create a <style> element and append the print media CSS to it
        var style = document.createElement('style');
        style.innerHTML = `
            @media print {
                /* Landscape orientation */
                @page {
                    size: landscape;
                }
                a{
                    color:#000 !important;
                }
                table.table-bordered.dataTable th:last-child,
                table.table-bordered.dataTable th:last-child,
                table.table-bordered.dataTable td:last-child,
                table.table-bordered.dataTable td:last-child {
                    border-right-width: 1px !important;
                }
                table.table-bordered.dataTable tbody th,
                table.table-bordered.dataTable tbody td {
                    border-bottom-width: 1px !important;
                    font-size:10px;
                }
                table.table-bordered.dataTable th,
                table.table-bordered.dataTable td {
                    border-left-width: 1px !important;
                    font-size:10px;
                }
                .table-bordered td,
                .table-bordered th {
                    border: 1px solid #000 !important;
                    font-size:10px;
                }
                .table td,
                .table th {
                    padding: .75rem;
                    vertical-align: top;
                    border-top: 1px solid #000 !important;
                    font-size:10px;
                }
                /* Prevent table rows from breaking across pages */
                table.table-bordered.dataTable tbody {
                    page-break-inside: avoid;
                }
        
                /* Allow large cells to break in the middle */
                table.table-bordered.dataTable td {
                    word-wrap: break-word;
                    max-width: 50%; /* Adjust this value to control how large cells break */
                }
                table.table-bordered tfoot {
            display: table-row-group;
        }

            } 
        `;
    
        document.head.appendChild(style);
        
        window.print();
        document.body.innerHTML = originalContents;
        window.location.reload();
        }
    </script>

    
    <script type="text/javascript" >
      CKEDITOR.replace('editor');
    </script>

    <script type="text/javascript">
    //   $(function(){
    //     $("#example").DataTable({
    //       "responsive": true,
    //       "autoWidth": false,
    //       });
    //     });
    </script>
    <script type="text/javascript">
        // $(function() {
        //   $("#example").DataTable({
        //     dom: "Bfrtip",
        //     buttons: ["print", "excel"],
        //     "responsive": true,
        //     "autoWidth": false,
        //     "pagingType": "full_numbers",
        //   });
        // });
      </script>
      
      <script>
    $(document).ready(function() {
      $('#example').DataTable({
        "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
        "StateSave": true,
        // dom: 'lBfrtip',
        dom: '<"row"<"col-md-3"l><"col-md-6"B><"col-md-3"f>><"table-responsive"t><"row"<"col-md-6"i><"col-md-6"p>>', 
        buttons: [
          {
            extend: 'copyHtml5',
            text: '<i class="fas fa-copy"></i> Copy',
            className: 'btn btn-default'
          },
          {
            extend: 'excelHtml5',
            text: '<i class="fas fa-file-excel"></i> Excel',
            className: 'btn btn-default'
          },
          {
            extend: 'csvHtml5',
            text: '<i class="fas fa-file-csv"></i> CSV',
            className: 'btn btn-default'
          },
          {
            extend: 'pdfHtml5',
            text: '<i class="fas fa-file-pdf"></i> PDF',
            className: 'btn btn-default'
          },
          {
            orientation:  "landscape",
            extend: 'print',
            text: '<i class="fas fa-print"></i> Print',
            className: 'btn btn-default'
          },
        //   {
        //         extend: 'colvis',
        //         collectionLayout: 'fixed columns',
        //         collectionTitle: 'Columns'
        //     }
        ]
      });
    });
  </script>

    <script type="text/javascript">
      function isNumberKey(evt)
        {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
        return true;
        }
    </script>
    
    <script type="text/javascript">
      $(function(){
        $('.datepicker').datepicker({
          autoclose: true,
          todayHighlight: true
          });
        });
    </script>
    
    <script type="text/javascript">
      $(function(){
        $(".select2").select2();
      });
    </script>
    
    <script type="text/javascript">
      $(function(){
        $("#select2").select2();
      });
    </script>
    
    <script type="text/javascript" >
      (function(){
        $(".chosen").chosen({
          width: "100%"
          });
        });
    </script>

  </body>
</html>