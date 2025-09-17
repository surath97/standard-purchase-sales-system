
<script>
    function printdoc() {
        var x = window.document.getElementById("print").innerHTML;
        var body = document.body.innerHTML;
        document.body.innerHTML = x;
        window.print();
        document.body.innerHTML = body;
    }
</script>
<div class="container">
    <button onclick="printdoc();" type="button" style="width: 120px;padding:10px;border:none;background: #37805f;color:#FFF">Print</button><br/><br/>
    <div  id="print" style="width: 210mm">

        <style>
            /* Styles go here */
            .text-center{
                text-align: center;
            }
            .text-right{
                text-align: right;
            }
            .text-left{
                text-align: left;
            }
            body{
                font-family: "Times New Roman";
            }
            h3{
                margin:3px;
                font-size: 32px;
                font-weight: 300;
            }

            h4{
                margin:3px;
                font-size: 24px;
                font-weight: 300;
            }

            h2{
                margin:3px;
            }

            h1{
                margin:3px;
            }


            .col-sm-3{
                width: 24.8%;
                float:left;
                display: inline;
            }
            .col-sm-4{
                width: 33.3333%;
                float:left;
                display: inline;
            }

            .col-sm-6{
                width: 49.3333%;
                float:left;
                display: inline;
            }
            .page-header {
                height: 100px;
            }


            .page-footer, .page-footer-space {
                height: 100px;


            }
            .table{
                width: 100%;
                table-layout: fixed;

                border-collapse: collapse;
            }

            .table thead{
                background: #dfdfe0;
                color:#000;
            }
            .table tr th{
                padding: 5px;
                border: 1px solid black;
            }
            .table tr td:not(:last-child):not(.no-show-border){
                border-right: 1px solid black;
            }
            .table .show-border{
                border: 1px solid black;
            }

            .table tr:not(.no-show-border){
                border-left: 1px solid black;
                border-right: 1px solid black;
            }

            .table tr td{
               word-break: break-all;
            }

            .page-footer {
                position: relative;
                bottom: 0;
                width: 100%;
                border-top: 1px solid black; /* for demo */

            }

            .page-header {
                position: relative;
                top: 0mm;
                width: 100%;
                border-bottom: 1px solid black; /* for demo */

            }

            .page {
                page-break-after: always;
            }

            @page {
                margin: 0mm
            }

            @media print {
                thead {display: table-header-group;}
                tfoot {display: table-footer-group;}

                button {display: none;}

                body {margin: 0px;}
                .page-footer {
                    position: fixed;
                }
                .page-header {
                    position: fixed;
                    top: 4mm;
                }

                .grid-table{
                    min-height: 600px;
                }
                .page-header-space {
                    height: 120px;
                }
            }
        </style>
        <?php

        $this->print_footer   =   '<span style="font-size:9px;float:left;margin-top:8px;width:100%;text-align:left">'.
                'Printed By : '.$_SESSION['session_user_data']['userName'].'&nbsp;&nbsp;&nbsp;&nbsp;'.
                'Printed At : '.date("Y-m-d H:i:s").'&nbsp;&nbsp;&nbsp;&nbsp;'.
               '<span style="float:right">Powered By S.Chathuranga</span></span>';

        ?>
