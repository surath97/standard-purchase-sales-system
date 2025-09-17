<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html><title>QBL:Item list</title>
    <head>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.13/css/jquery.dataTables.min.css"/>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.2.4/css/buttons.dataTables.min.css"/>
        <script src="//code.jquery.com/jquery-1.12.4.js"></script>
        <script src="https://cdn.datatables.net/1.10.13/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.2.4/js/dataTables.buttons.min.js"></script>
        <script src="//cdn.datatables.net/buttons/1.2.4/js/buttons.flash.min.js"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
        <script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.24/build/pdfmake.min.js"></script>
        <script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.24/build/vfs_fonts.js"></script>
        <script src="//cdn.datatables.net/buttons/1.2.4/js/buttons.html5.min.js"></script>
        <script src="//cdn.datatables.net/buttons/1.2.4/js/buttons.print.min.js"></script>
    </head>
    <body>
        <table id="example" class="display nowrap" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th>Item Name</th>
                <th>Description</th>
                <th>Type</th>
                <th>Barcode</th>
                <th>Unit Of Measure</th>
<!--                <th>Color</th>
                <th>Batch</th>-->
                <th>Class</th>
                <th>Site</th>
                <th>Cost</th>
                <th>Sales Price</th>
            </tr>
        </thead>
<!--        <tfoot>
            <tr>
                <th>Name</th>
                <th>Position</th>
                <th>Office</th>
                <th>Age</th>
                <th>Start date</th>
                <th>Salary</th>
            </tr>
        </tfoot>-->
        <tbody>
            <?php 
            foreach ($tabledata as $data) { ?>
            <tr>
                <td><?php echo $data->subName2; ?></td>
                <td><?php echo $data->perDescription; ?></td>
                <td><?php echo $data->itemType; ?></td>
                <td><?php echo $data->manuPatNo; ?></td>
                <td><?php echo $data->unitOfMesher; ?></td>
<!--                <td><?php echo $data->color; ?></td>
                <td><?php echo $data->batch; ?></td>-->
                <td><?php echo $data->class; ?></td>
                <td><?php echo $data->site; ?></td>
                <td style="text-align: right"><?php echo $data->percost; ?></td>
                <td style="text-align: right"><?php echo $data->salesPrice; ?></td>
            </tr>
                
           <?php }
            ?>
        </tbody>
    </table>
    </body>
    <script>
    $(document).ready(function() {
    $('#example').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'excel', 'print'
        ]
    } );
} );


//    $(document).ready(function() {
//     //document.title = "Gate Pass Report";
//    $('#example').DataTable( {
//        dom: 'Bfrtip',
//        buttons: [
//             {
//                extend: 'pdf',
//                title: 'Gate Pass Report'
//            },{
//                 extend: 'excel',
//                title: 'Gate Pass Report'
//            },
//              'print'
//        ]
//    } );
//} );

</script>
</html>
