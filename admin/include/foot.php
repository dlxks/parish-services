<!-- Bootstrap JQuery -->
<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

<!-- Datatable -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.13.4/b-2.3.6/b-colvis-2.3.6/b-html5-2.3.6/b-print-2.3.6/cr-1.6.2/r-2.4.1/sc-2.1.1/sl-1.6.2/datatables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/plug-ins/1.11.5/range_filter/dateRange.js"></script>

<!-- CK Editor -->
<script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>

<!-- Datepicker -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>

<!-- Custom JS -->
<script type="text/javascript" src="assets/js/main.js"></script>
<script type="text/javascript" src="assets/js/datatable.js"></script>

<!-- Datatable Selector -->
<script>
    $(document).ready(function() {
        $('#announcementTable').DataTable({ // ID From dataTable 
            buttons: [
                'colvis',
                {
                    extend: 'excelHtml5',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'csvHtml5',
                    titleAttr: 'CSV',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdfHtml5',
                    titleAttr: 'PDF',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
            ],
            responsive: true,
            columnDefs: [{
                targets: [2], // Define the column indexes you want to hide on load
                visible: false
            }],
            dom: 'Bf<t>lp',
            colVis: {
                buttonText: 'Column Visibility',
                overlayFade: 0,
                align: 'right'
            }
        });

        $('#eventTable').DataTable({ // ID From dataTable 
            buttons: [
                'colvis',
                {
                    extend: 'excelHtml5',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'csvHtml5',
                    titleAttr: 'CSV',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdfHtml5',
                    titleAttr: 'PDF',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
            ],
            responsive: true,
            columnDefs: [{
                targets: [2], // Define the column indexes you want to hide on load
                visible: false
            }],
            dom: 'Bf<t>lp',
            colVis: {
                buttonText: 'Column Visibility',
                overlayFade: 0,
                align: 'right'
            }
        });

        $('#dataTableHover').DataTable({ // ID From dataTable with Hover
            dom: 'Bf<t>lp',
            buttons: [
                'colvis',
                {
                    extend: 'excelHtml5',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'csvHtml5',
                    titleAttr: 'CSV',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdfHtml5',
                    titleAttr: 'PDF',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
            ],
            responsive: true,
        });
    });
</script>

<!-- Loader JS -->
<script>
    // Loader
    function onReady(callback) {
        var intervalID = window.setInterval(checkReady, 1000);

        function checkReady() {
            if (document.getElementsByTagName('body')[0] !== undefined) {
                window.clearInterval(intervalID);
                callback.call(this);
            }
        }
    }

    function show(id, value) {
        document.getElementById(id).style.display = value ? 'block' : 'none';
    }

    onReady(function() {
        show('page', true);
        show('loading', false);
    });

    // Set Alert Timeout
    setTimeout(function() {
        $('.alert').alert('close');
    }, 7200);
</script>