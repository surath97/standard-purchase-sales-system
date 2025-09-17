var convertTableToExcel = (function () {
    var uri = 'data:application/vnd.ms-excel;base64,'
        , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
        , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
        , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
    return function (table, name, filename,cols) {
        if (!table.nodeType) table = document.getElementById(table)

        var comHeading  =   "<tr><td colspan='"+cols+"'>"+"<center><span style='color:#000;font-size: 17px;font-weight: bold'>"+comInfo["companyName"]+"</span><br/>" +
                            "<span>Address : "+comInfo["address"]+" || Mobile : "+comInfo["mobile"]+" || Email : "+comInfo["email"]+"</span><br/>"+
                                "</center></td></tr>";


        $("#newtbl").html( comHeading);
        $("#newtbl").append( table.innerHTML);

        var tblCol	=	"";
        if(cols>0){
            for(var f=0;f<=cols;f++){
                tblCol	+=	'<col style="width:auto;" />';
            }
        }


        $("#newtbl").append(tblCol);
        $("#newtbl .remove").remove();
        $("#newtbl .remove").remove();
        $("#newtbl td").css('border','thin solid #000');
        $("#newtbl th").css('border','thin solid #000');
        table   =   "newtbl";
        if (!table.nodeType) table = document.getElementById(table)
        var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML }

        document.getElementById("dlink").href = uri + base64(format(template, ctx));
        document.getElementById("dlink").download = filename;
        document.getElementById("dlink").click();

    }
})()

$(document).on('click','.excel-export',function () {
    var tableName   =   $(this).data('table');
    var tableCols   =   $(this).data('table-cols');
    var exportName  =   $(this).data('table-export-name');
    convertTableToExcel(tableName,tableName,exportName+".xls",tableCols);
    //alert($(this).closest('form').attr("action"));

})
$(document).on('click','.pdf-export',function () {
    var tableName   =   $(this).data('table');
    var tableCols   =   $(this).data('table-cols');
    var exportName  =   $(this).data('table-export-name');
    convertTableToPDF(tableName,exportName,tableCols);
    //alert($(this).closest('form').attr("action"));

})

function convertTableToPDF(tblName,title,cols)
{

    $("#newtbl").html( $("#"+tblName).html());

    var tblCol	=	"";
    if(cols>0){
        for(var f=0;f<=cols;f++){
            tblCol	+=	'<col style="width:auto;" />';
        }
    }


    $("#newtbl").append(tblCol);
    $("#newtbl .remove").remove();
    $("#newtbl .remove").remove();
    $("#newtbl td").css('border','thin solid #000');
    $("#newtbl th").css('border','thin solid #000');

    tblName     =   "newtbl";

    var com		=	""+comInfo["companyName"]+"";
    var com2	=	"Address : "+comInfo["address"]+" || Mobile : "+comInfo["mobile"]+" || Email : "+comInfo["email"]+"";

    var doc = new jsPDF();
    doc.setFontSize(18);

    var textWidth = doc.getStringUnitWidth(com) * doc.internal.getFontSize() / doc.internal.scaleFactor;
    var textOffset = (doc.internal.pageSize.width - textWidth) / 2;
    doc.text(textOffset,12,com);
    doc.setFontSize(9);

    var textWidth = doc.getStringUnitWidth(com2) * doc.internal.getFontSize() / doc.internal.scaleFactor;
    var textOffset = (doc.internal.pageSize.width - textWidth) / 2;
    doc.text(textOffset,18,com2);


    doc.setFontSize(14);

    var textWidth = doc.getStringUnitWidth(title) * doc.internal.getFontSize() / doc.internal.scaleFactor;
    var textOffset = (doc.internal.pageSize.width - textWidth) / 2;

    doc.text(textOffset,25, title);

    var elem =   document.getElementById("newtbl");
    var data = doc.autoTableHtmlToJson(elem);

    doc.autoTable({
        startY:30,
        html: '#'+tblName
        ,createdCell(cell) {
        if(cell.cell.raw.attributes!=null){
            if(cell.cell.raw.attributes.style!=null){
                var style_content   =   (cell.cell.raw.attributes.style.value);
                if(style_content.indexOf("text-align: center;")>-1){
                    cell.cell.styles.halign    =   "center";
                }
                if(style_content.indexOf("text-align: right;")>-1){
                    cell.cell.styles.halign    =   "right";
                }
                if(style_content.indexOf("text-align: left;")>-1){
                    cell.cell.styles.halign    =   "left";
                }
            }
        }
        if(cell.cell.raw.firstChild!=null){
            if(cell.cell.raw.firstChild.localName=="b"){
                cell.cell.styles.fontStyle    =   "bold";
            }
            if(cell.cell.raw.firstChild.localName=="center"){
                cell.cell.styles.halign    =   "center";
            }
        }
}

    });


//return;
    doc.save(title+'.pdf');

}

function convertTableToPrint(title,header,tableDiv)
{
    var mywindow = window.open('', 'PRINT', 'height=400,width=600');

    mywindow.document.write('<html><head><title>' + title  + '</title>');
    mywindow.document.write('<link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />');
    mywindow.document.write('<style>tr td .remove{display:none;}tr th .remove{display:none;}</style>');
    mywindow.document.write('</head><body >');

    mywindow.document.write($("#"+header).html());
    mywindow.document.write($("#"+tableDiv).html());
    mywindow.document.write("<script>window.print();<\/script><\/body><\/html>");

    mywindow.document.close();
    mywindow.focus();

    return true;
}