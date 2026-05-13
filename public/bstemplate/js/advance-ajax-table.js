
    function updatedatatable(id){
      var table = $('#'+id).DataTable({
        responsive: true,
        lengthChange: true,
        autoWidth: false,
        buttons: ["copy", "csv", "excel", "pdf", "print"]
    });

    table.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    }

//, "colvis"