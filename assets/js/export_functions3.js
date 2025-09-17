var convertTableToExcelNew = (function () {
  var uri = 'data:application/vnd.ms-excel;base64,'
  , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
  , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
  , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
  return function (table, name, filename,cols,headingName) {
    if (!table.nodeType) table = document.getElementById(table)

    var comHeading  =   "<tr><td colspan='"+cols+"'>"+"<center><span style='color:#000;font-size: 17px;font-weight: bold'>"+comInfo["companyName"]+"</span><br/>" +
    "<span>Address : "+comInfo["address"]+" || Mobile : "+comInfo["mobile"]+" || Email : "+comInfo["email"]+"</span><br/>";

    var excelHeaddingArray = headingName.split('<br>');
    excelHeaddingArray.forEach(function(element, i) {
      if (i < 1) {
        comHeading += "<span style='color:#000;font-size: 17px;font-weight: bold'>"+element+"</span><br/>";
      }else {
        comHeading += "<span style='color:#000;font-size: 14px;font-weight: bold'>"+element+"</span><br/>";
      }
    });
    comHeading += "</center></td></tr>";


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
  var exportheading=   $(this).data('table-export-heading');
  convertTableToExcelNew(tableName,tableName,exportName+".xls",tableCols,exportheading);
  //alert($(this).closest('form').attr("action"));

})

$(document).on('click','.excel-export-1',function () {
  var tableName   =   $(this).data('table');
  var tableCols   =   $(this).data('table-cols');
  var exportName  =   $(this).data('table-export-name');
  var exportheading=   $(this).data('table-export-heading');
  convertTableToExcelNew_1(tableName,tableName,exportName+".xls",tableCols,exportheading);
  //alert($(this).closest('form').attr("action"));

})

$(document).on('click','.pdf-export',function () {
  var tableName   =   $(this).data('table');
  var tableCols   =   $(this).data('table-cols');
  var exportName  =   $(this).data('table-export-name');
  var exportheading=   $(this).data('table-export-heading');
  var landspace  =   $(this).data('table-landspace');
  var width       =   $(this).data('table-width');

  if(width==null){
    width         = '';
  }
  convertTableToPDFNew(tableName,exportName,tableCols,landspace,exportheading,width);
  //alert($(this).closest('form').attr("action"));

})

$(document).on('click','.pdf-export-1',function () {
  var tableName   =   $(this).data('table');
  var tableCols   =   $(this).data('table-cols');
  var exportName  =   $(this).data('table-export-name');
  var exportheading=   $(this).data('table-export-heading');
  var landspace  =   $(this).data('table-landspace');
  var width       =   $(this).data('table-width');

  if(width==null){
    width         = '';
  }
  convertTableToPDFNew_1(tableName,exportName,tableCols,landspace,exportheading,width);
  //alert($(this).closest('form').attr("action"));

})

$(document).on('click','.print-export',function () {
  var tableName   =   $(this).data('table');
  var tableCols   =   $(this).data('table-cols');
  var exportName  =   $(this).data('table-export-name');
  var exportheading=   $(this).data('table-export-heading');
  var landspace  =   $(this).data('table-landspace');
  convertTableToPrintNew(tableName,exportName,tableCols,landspace,exportheading);
  //alert($(this).closest('form').attr("action"));

})
$(document).on('keyup','.search-table',function () {
  var tableName   =   $(this).data('table');
  var tableCols   =   $(this).data('table-cols');
  var searchText  =   $(this).val();

  SearchInText(tableCols,tableName,searchText);
  //alert($(this).closest('form').attr("action"));

})

function convertTableToPDFNew(tblName,title,cols,landspace,headingName,width)
{

  var colWidth    =   [];

  colWidth[0]     =   "auto";
  colWidth[1]     =   "auto";
  colWidth[2]     =   "auto";
  colWidth[3]     =   "auto";
  colWidth[4]     =   "auto";
  colWidth[5]     =   "auto";
  colWidth[6]     =   "auto";
  colWidth[7]     =   "auto";
  colWidth[8]     =   "auto";
  colWidth[9]     =   "auto";
  colWidth[10]     =   "auto";

  var colWidthGroup   =   width.split(",");

  for(var z=0;z<colWidthGroup.length;z++){
      if(z<11){
        if (typeof colWidthGroup[z] !== 'undefined') {
          colWidth[z]    =   parseFloat(colWidthGroup[z]);
        }
      }
  }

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
  var com2	=	"Address : "+comInfo["address"];
  var com_contact = (comInfo['mobile'] ? "Mobile : "+comInfo["mobile"] : '')+(comInfo['mobile'] && comInfo['email'] ? ' | ': '')+(comInfo["email"]? "Email : "+comInfo["email"]: '');

  if(landspace==1){
    var doc = new jsPDF('l');
  }else{
    var doc = new jsPDF();
  }

  doc.setFontSize(18);

  doc.setFont('Times');

  var imgData = ('data:image/jpeg;base64,'+ b64image);

  var linePosition  = 12;

  var textWidth = doc.getStringUnitWidth(com) * doc.internal.getFontSize() / doc.internal.scaleFactor;
  var textOffset = (doc.internal.pageSize.width - textWidth) / 2;
  doc.text(textOffset,linePosition,com);
  doc.setFontSize(9);

  linePosition += 5;//17

  var textWidth = doc.getStringUnitWidth(com2) * doc.internal.getFontSize() / doc.internal.scaleFactor;
  var textOffset = (doc.internal.pageSize.width - textWidth) / 2;
  doc.text(textOffset,linePosition,com2);


  if (comInfo['mobile'] || comInfo["email"]) {
    linePosition += 4;//21
    var textWidth = doc.getStringUnitWidth(com_contact) * doc.internal.getFontSize() / doc.internal.scaleFactor;
    var textOffset = (doc.internal.pageSize.width - textWidth) / 2;
    doc.text(textOffset,linePosition,com_contact);
  }

  linePosition  += 6;//27
  headdingArray = headingName.split('<br>');
  headdingArray.forEach(function(element, i) {
    if (i < 1) {
      doc.setFontSize(14);
    }else {
      doc.setFontSize(10);
    }
    var textWidth = doc.getStringUnitWidth(element) * doc.internal.getFontSize() / doc.internal.scaleFactor;
    var textOffset = (doc.internal.pageSize.width - textWidth) / 2;
    doc.text(textOffset,linePosition, element);
    linePosition += 5;
  });

  console.log(linePosition);

  doc.addImage(imgData, 'JPEG',  20, 5, linePosition-10, linePosition-10);

  var elem =   document.getElementById("newtbl");
  var data = doc.autoTableHtmlToJson(elem);

  const totalPagesExp = '{total_pages_count_string}';
  let height = doc.internal.pageSize.getHeight();

  const footer = function(data) {
    let str = 'Page No : ' + data.pageCount;

    if (typeof doc.putTotalPages === 'function') {
      str = str + ' / ' + totalPagesExp;
      str = str + ' || Printed At : ' + moment().format('LLLL').toString()+" || Powered By : QBL ERP Lanka (Pvt) Ltd";
    }

    doc.setFontSize(5);
    doc.text(str, 5, height - 5, {
      styles: { fontSize: 5 },
    });
  };

  doc.autoTable({
    afterPageContent: footer,
    startY:linePosition,
    html: '#'+tblName
    ,styles: {font: "Times"}
    ,columnStyles: {
      0: {columnWidth: colWidth[0]},
      1: {columnWidth: colWidth[1]},
      2: {columnWidth: colWidth[2]},
      3: {columnWidth: colWidth[3]},
      4: {columnWidth: colWidth[4]},
      5: {columnWidth: colWidth[5]},
      6: {columnWidth: colWidth[6]},
      7: {columnWidth: colWidth[7]},
      8: {columnWidth: colWidth[8]},
      9: {columnWidth: colWidth[9]},
      10: {columnWidth: colWidth[10]},
      // etc
  }
    ,createdCell(cell) {
      if(cell.cell.raw!=undefined){
        console.log();
        if(cell.cell.raw.attributes!=null){
          if(cell.cell.raw.attributes.style!=null){
            var style_content   =   (cell.cell.raw.attributes.style.value);
            cell.cell.styles.fontStyle  =   'Times';
            if(style_content.indexOf("text-align: center;")>-1 || $(cell.cell.raw).hasClass('text-center')){
              cell.cell.styles.halign    =   "center";
            }
            if(style_content.indexOf("text-align: right;")>-1 || $(cell.cell.raw).hasClass('text-right')){
              cell.cell.styles.halign    =   "right";
            }
            if(style_content.indexOf("text-align: left;")>-1 || $(cell.cell.raw).hasClass('text-left')){
              cell.cell.styles.halign    =   "left";
            }
            if(style_content.indexOf("font-weight: bold;")>-1 || $(cell.cell.raw).hasClass('text-bold')){
              cell.cell.styles.fontStyle    =   "bold";
            }
            if(style_content.indexOf("text-decoration: inherit;")>-1 || $(cell.row.raw).hasClass('pdf-header-1')){
              cell.cell.styles.fillColor    =   [0,0,0];
              cell.cell.styles.textColor         =     [255,255,255];
            }
            if(style_content.indexOf("text-decoration: unset;")>-1 || $(cell.row.raw).hasClass('pdf-header-2')){
              cell.cell.styles.fillColor    =   [211,211,211];
            }
          }
        }
        if(cell.cell.raw.firstChild!=null){
          if(cell.cell.raw.firstChild.localName=="b"){
            cell.cell.styles.fontStyle    =   "bold";
          }
          if(cell.cell.raw.firstChild.localName=="u"){


            cell.cell.styles.fontStyle    =   "underline";
          }
          if(cell.cell.raw.firstChild.localName=="center"){
            cell.cell.styles.halign    =   "center";
          }
        }

        if(cell.cell.raw!=undefined){
          cell.text=cell.cell.raw.innerText;
          cell.cell.text=cell.cell.raw.innerText;
        }

      }

    }

  });

  if (typeof doc.putTotalPages === 'function') {
    doc.putTotalPages(totalPagesExp);
  }

  doc.save(title+'.pdf');

}

function convertTableToPrintNew(table, name, filename,cols,headingName)
{
  $("#newtbl").html( $("#"+table).html());

  var tblCol	=	"";
  if(cols>0){
    for(var f=0;f<=cols;f++){
      tblCol	+=	'<col style="width:auto;" />';
    }
  }


  $("#newtbl").append(tblCol);
  $("#newtbl .remove").remove();
  $("#newtbl .remove").remove();
  //  $("#newtbl td").css('border','thin solid #000');
  //  $("#newtbl th").css('border','thin solid #000');

  tblName     =   "newtbl";

  var mywindow = window.open('', 'PRINT', 'height=400,width=600');

  mywindow.document.write('<html><head><title>' + name  + '</title>');
  mywindow.document.write('<link href="'+base_url_new+'assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />');
  mywindow.document.write('<link href="'+base_url_new+'assets/css/AdminLTE.css" rel="stylesheet" type="text/css" />');
  mywindow.document.write('<style>body{padding:10px;}tr{font-size:10pt;}tr td .remove{display:none;}tr th .remove{display:none;}table thead tr th {background-color: #3c8dbc !important;color: #fff;}</style>');
  mywindow.document.write('</head><body >');

  var comHeading  =   "<tr><td colspan='"+cols+"'>"+"<center><span style='color:#000;font-size: 17px;font-weight: bold'>"+comInfo["companyName"]+"</span><br/>" +
  "<span>Address : "+comInfo["address"]+" || Mobile : "+comInfo["mobile"]+" || Email : "+comInfo["email"]+"</span><br/>"+
  "<span style='color:#000;font-size: 17px;font-weight: bold'>"+headingName+"</span><br/>" +
  "</center></td></tr><br/>";


  mywindow.document.write(comHeading);


  mywindow.document.write("<table class=' change_order_items table table-striped table-condensed- table-bordered'>"+$("#"+tblName).html()+"</table>");
  mywindow.document.write("<script>window.onload=function () {window.print();}<\/script><\/body><\/html>");

  mywindow.document.close();
  mywindow.focus();

  return true;
}

function convertTableToPrint(title,header,tableDiv)
{
  var mywindow = window.open('', 'PRINT', 'height=400,width=600');

  mywindow.document.write('<html><head><title>' + title  + '</title>');
  mywindow.document.write('<link href="'+base_url_new+'assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />');
  mywindow.document.write('<style>tr td .remove{display:none;}tr th .remove{display:none;}</style>');
  mywindow.document.write('</head><body >');

  mywindow.document.write($("#"+header).html());
  mywindow.document.write($("#"+tableDiv).html());
  mywindow.document.write("<script>window.print();<\/script><\/body><\/html>");

  mywindow.document.close();
  mywindow.focus();

  return true;
}

function SearchInText(col,tableName,searchText) {
  col = $('#'+tableName+' thead tr th').length;
  var filter, table, tr, td, i, txtValue;
  filter = searchText.toUpperCase();
  table = document.getElementById(tableName);
  tr = $(table).find('tbody tr');
  for (i = 0; i < tr.length; i++) {
    var hideCol =   "";
    for(var z=0;z<=col;z++){
      td = $(tr[i]).find("td, th")[z];
      if (td) {
        txtValue = td.textContent || td.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          hideCol =   "1";
        }
      }
    }
    if(hideCol==""){
      tr[i].style.display = "none";
    }else{
      tr[i].style.display = "";
    }

  }
}







function convertTableToPDFNew_1(tblName,title,cols,landspace,headingName,width)
{

  var colWidth    =   [];

  colWidth[0]     =   "auto";
  colWidth[1]     =   "auto";
  colWidth[2]     =   "auto";
  colWidth[3]     =   "auto";
  colWidth[4]     =   "auto";
  colWidth[5]     =   "auto";
  colWidth[6]     =   "auto";
  colWidth[7]     =   "auto";
  colWidth[8]     =   "auto";
  colWidth[9]     =   "auto";
  colWidth[10]     =   "auto";

  var colWidthGroup   =   width.split(",");

  for(var z=0;z<colWidthGroup.length;z++){
      if(z<11){
        if (typeof colWidthGroup[z] !== 'undefined') {
          colWidth[z]    =   parseFloat(colWidthGroup[z]);
        }
      }
  }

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
  // var com2	=	"Address : "+comInfo["address"];
  // var com_contact = (comInfo['mobile'] ? "Mobile : "+comInfo["mobile"] : '')+(comInfo['mobile'] && comInfo['email'] ? ' | ': '')+(comInfo["email"]? "Email : "+comInfo["email"]: '');

  if(landspace==1){
    var doc = new jsPDF('l');
  }else{
    var doc = new jsPDF();
  }

  doc.setFontSize(16);

  doc.setFont('Times');

  // var imgData = ('data:image/jpeg;base64,'+ b64image);

  var linePosition  = 12;

  var textWidth = doc.getStringUnitWidth(com) * doc.internal.getFontSize() / doc.internal.scaleFactor;
  var textOffset = (doc.internal.pageSize.width - textWidth) / 2;
  doc.text(textOffset,linePosition,com);
  doc.setFontSize(7);

  // linePosition += 5;//17

  // var textWidth = doc.getStringUnitWidth(com2) * doc.internal.getFontSize() / doc.internal.scaleFactor;
  // var textOffset = (doc.internal.pageSize.width - textWidth) / 2;
  // doc.text(textOffset,linePosition,com2);


  // if (comInfo['mobile'] || comInfo["email"]) {
  //   linePosition += 4;//21
  //   var textWidth = doc.getStringUnitWidth(com_contact) * doc.internal.getFontSize() / doc.internal.scaleFactor;
  //   var textOffset = (doc.internal.pageSize.width - textWidth) / 2;
  //   doc.text(textOffset,linePosition,com_contact);
  // }

  linePosition  += 6;//27
  headdingArray = headingName.split('<br>');
  headdingArray.forEach(function(element, i) {
    if (i < 1) {
      doc.setFontSize(14);
    }else {
      doc.setFontSize(10);
    }
    var textWidth = doc.getStringUnitWidth(element) * doc.internal.getFontSize() / doc.internal.scaleFactor;
    var textOffset = (doc.internal.pageSize.width - textWidth) / 2;
    doc.text(textOffset,linePosition, element);
    linePosition += 5;
  });

  // console.log(linePosition);

  // doc.addImage(imgData, 'JPEG',  20, 5, linePosition-10, linePosition-10);

  var elem =   document.getElementById("newtbl");
  var data = doc.autoTableHtmlToJson(elem);

  const totalPagesExp = '{total_pages_count_string}';
  let height = doc.internal.pageSize.getHeight();

  const footer = function(data) {
    let str = 'Page No : ' + data.pageCount;

    if (typeof doc.putTotalPages === 'function') {
      str = str + ' / ' + totalPagesExp;
      str = str + ' || Printed At : ' + moment().format('LLLL').toString()+" || Powered By : QBL ERP Lanka (Pvt) Ltd";
    }

    doc.setFontSize(5);
    doc.text(str, 5, height - 5, {
      styles: { fontSize: 5 },
    });
  };

  doc.autoTable({
    afterPageContent: footer,
    startY:linePosition,
    html: '#'+tblName
    ,styles: {font: "Times"}
    ,columnStyles: {
      0: {columnWidth: colWidth[0]},
      1: {columnWidth: colWidth[1]},
      2: {columnWidth: colWidth[2]},
      3: {columnWidth: colWidth[3]},
      4: {columnWidth: colWidth[4]},
      5: {columnWidth: colWidth[5]},
      6: {columnWidth: colWidth[6]},
      7: {columnWidth: colWidth[7]},
      8: {columnWidth: colWidth[8]},
      9: {columnWidth: colWidth[9]},
      10: {columnWidth: colWidth[10]},
      // etc
  }
    ,createdCell(cell) {
      if(cell.cell.raw!=undefined){
        console.log();
        if(cell.cell.raw.attributes!=null){
          if(cell.cell.raw.attributes.style!=null){
            var style_content   =   (cell.cell.raw.attributes.style.value);
            cell.cell.styles.fontStyle  =   'Times';
            if(style_content.indexOf("text-align: center;")>-1 || $(cell.cell.raw).hasClass('text-center')){
              cell.cell.styles.halign    =   "center";
            }
            if(style_content.indexOf("text-align: right;")>-1 || $(cell.cell.raw).hasClass('text-right')){
              cell.cell.styles.halign    =   "right";
            }
            if(style_content.indexOf("text-align: left;")>-1 || $(cell.cell.raw).hasClass('text-left')){
              cell.cell.styles.halign    =   "left";
            }
            if(style_content.indexOf("font-weight: bold;")>-1 || $(cell.cell.raw).hasClass('text-bold')){
              cell.cell.styles.fontStyle    =   "bold";
            }
            if(style_content.indexOf("text-decoration: inherit;")>-1 || $(cell.row.raw).hasClass('pdf-header-1')){
              cell.cell.styles.fillColor    =   [0,0,0];
              cell.cell.styles.textColor         =     [255,255,255];
            }
            if(style_content.indexOf("text-decoration: unset;")>-1 || $(cell.row.raw).hasClass('pdf-header-2')){
              cell.cell.styles.fillColor    =   [211,211,211];
            }
          }
        }
        if(cell.cell.raw.firstChild!=null){
          if(cell.cell.raw.firstChild.localName=="b"){
            cell.cell.styles.fontStyle    =   "bold";
          }
          if(cell.cell.raw.firstChild.localName=="u"){


            cell.cell.styles.fontStyle    =   "underline";
          }
          if(cell.cell.raw.firstChild.localName=="center"){
            cell.cell.styles.halign    =   "center";
          }
        }

        if(cell.cell.raw!=undefined){
          cell.text=cell.cell.raw.innerText;
          cell.cell.text=cell.cell.raw.innerText;
        }

      }

    }

  });

  if (typeof doc.putTotalPages === 'function') {
    doc.putTotalPages(totalPagesExp);
  }

  doc.save(title+'.pdf');

}


var convertTableToExcelNew_1 = (function () {
  var uri = 'data:application/vnd.ms-excel;base64,'
  , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
  , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
  , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
  return function (table, name, filename,cols,headingName) {
    if (!table.nodeType) table = document.getElementById(table)

    // var comHeading  =   "<tr><td colspan='"+cols+"'>"+"<center><span style='color:#000;font-size: 17px;font-weight: bold'>"+comInfo["companyName"]+"</span><br/>" +
    // "<span>Address : "+comInfo["address"]+" || Mobile : "+comInfo["mobile"]+" || Email : "+comInfo["email"]+"</span><br/>";

    var comHeading  = "<tr><td colspan='"+cols+"'>"+"<center><span style='color:#000;font-size: 17px;font-weight: bold'>"+comInfo["companyName"]+"</span><br/>";

    var excelHeaddingArray = headingName.split('<br>');
    excelHeaddingArray.forEach(function(element, i) {
      if (i < 1) {
        comHeading += "<span style='color:#000;font-size: 17px;font-weight: bold'>"+element+"</span><br/>";
      }else {
        comHeading += "<span style='color:#000;font-size: 14px;font-weight: bold'>"+element+"</span><br/>";
      }
    });
    comHeading += "</center></td></tr>";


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