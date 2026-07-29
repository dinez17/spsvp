

             function datatableresult(e){
            var message = e;
              $('#datatable1').DataTable({
                "ordering":false,
      "paging":  false,

      "sDom":"Bfrtp",
       "processing": true,
    buttons: [
            {
                extend: 'copy',
                messageTop: message,
                title: '<?php echo $export_title; ?>',
                exportOptions: {
                columns: [<?php echo $export_column; ?>]
              }
            }, 
            {
                extend: 'csv',
                messageTop: message,
                title: '<?php echo $export_title; ?>',
                exportOptions: {
                columns: [<?php echo $export_column; ?>]
            }
            }
            , 
            {
                extend: 'excelHtml5',
                messageTop: message,
                title: '<?php echo $export_title; ?>',
                exportOptions: {
                columns: [<?php echo $export_column; ?>]
            }
            }
            , 
            {
                extend: 'pdfHtml5',
                title: '<?php echo $export_title; ?>',
                customize: function (doc) {
    doc.content[1].table.widths = 
        Array(doc.content[1].table.body[0].length + 1).join('*').split('');
  },

                exportOptions: {
                columns: [<?php echo $export_column; ?>]
            }
            }
            , {
                extend: 'print',
                messageTop: message,
                title: '<?php echo $export_title; ?>',
                exportOptions: {
                columns: [<?php echo $export_column; ?>]
            }
            }
        ],
  
   
});
    $('#pre_load').hide();
    $('#card-pre').show();


}