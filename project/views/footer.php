    </div>
  </div>
</body>
</html>

<!-- JavaScript for Bootstrap Validation -->
<script>
    (function () {
        'use strict';

        // Get all forms with Bootstrap validation
        const forms = document.querySelectorAll('.needs-validation');

        // Apply validation to each form
        Array.from(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {

                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add('was-validated');

            }, false);
        });

    })();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery + DataTables (Bootstrap 5 styling, Buttons, Excel export) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/v/bs5/jszip-3.10.1/dt-2.1.8/b-3.2.0/b-html5-3.2.0/datatables.min.js"></script>
<script>
    // Every table with class "datatable" gets searching, sorting, pagination and an Excel button.
    // Columns marked "no-sort" cannot be sorted; columns marked "no-export" are left out of the Excel file.
    $(function () {
        $('table.datatable').each(function () {
            const table = $(this);
            const descColumn = table.data('order-desc');

            table.DataTable({
                order: descColumn !== undefined ? [[descColumn, 'desc']] : [],
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
                columnDefs: [
                    { targets: 'no-sort', orderable: false, searchable: false }
                ],
                layout: {
                    topStart: {
                        buttons: [{
                            extend: 'excelHtml5',
                            text: '<i class="bi bi-file-earmark-excel me-1"></i>Export to Excel',
                            className: 'btn btn-success btn-sm',
                            title: table.data('export-title') || 'SentraCam',
                            exportOptions: { columns: ':not(.no-export)' }
                        }]
                    },
                    topEnd: ['pageLength', 'search']
                },
                language: {
                    emptyTable: 'No records found',
                    search: '',
                    searchPlaceholder: 'Search...'
                }
            });
        });
    });
</script>
