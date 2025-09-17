var companyLogoBase64 = '';
var companyLogoBase64Type = '';
var pdfLayoutStyle = 'portrait';
var pdfHeaderStyle = 1;
var exportDataLoadUrl = '';
var exportPreviewDataLoadUrl = '';
var pdfPageSize;
$(document).ready(function () {
  getCompanyLogoB64();
  $('.showExportPdfPreview').click(function () {
    exportPreviewDataLoadUrl = $(this).data('preview-url');
    exportDataLoadUrl = $(this).data('export-url');
    console.log(exportPreviewDataLoadUrl);
    getDataExcelExportPreview();
  });


  $(document).on('click', '#customize_export_reports_modal_form_export_pdf', function () {
    getDataToExport();
  });

  $(document).on('change', '.thCheckbox', function () {
    if ($(this).is(":checked")) {
      $('#th_'+$(this).attr('id')).removeClass('hide');
      $('.td_'+$(this).attr('id')).removeClass('hide');
    }else {
      $('#th_'+$(this).attr('id')).addClass('hide');
      $('.td_'+$(this).attr('id')).addClass('hide');
    }
  });
});

function getCompanyLogoB64() {
  if (companyLogoBase64) {
    return;
  }
  $.ajax({
    url: baseUrl+'Mycompany_controll/get_company_default_logo_b64',
    type: "GET",
    dataType: "JSON",
    success: function(result){
      if (result.status) {
        companyLogoBase64 = result.image;
        companyLogoBase64Type = result.image_type;
      }
    },
    complete: function (result) {
      //stopLoadingAnim();
    }
  });
}

function getDataToExport() {
  $.ajax({
    url: exportDataLoadUrl,
    type: "POST",
    dataType: "json",
    data: {
      data: JSON.stringify($('#customize_export_reports_modal_form').serializeControls()),
      with_logo: companyLogoBase64 ? false: true,
    },
    success: function(result){
      if (result.status === true) {
        export_pdf(result);
      }
      showAjaxResponseStatusNotificaion(result);
    },
    complete: function (result) {
      //stopLoadingAnim();
    }
  });
}

function getDataExcelExportPreview() {
  //startLoadingAnim(true);
  $.ajax({
    url: exportPreviewDataLoadUrl,
    type: "POST",
    dataType: "json",
    success: function(result){
      handleExportDataPreviewresult(result);
    },
    complete: function (result) {
      //stopLoadingAnim();
    }
  });
}

function handleExportDataPreviewresult(result) {
  if (result.status === true) {
    var company = result.company;
    var headerLeft = $('#customize_export_reports_modal').find('.header-left');
    headerLeft.html('');
    if (company.name) {
      headerLeft.append('<h3 class="m-0 company-name">'+company.name+'</h3>');
    }
    if (company.address) {
      headerLeft.append('<span class="mt-0 company-address">'+company.address+'</span>');
    }

    if (company.mobile || company.email) {
      headerLeft.append('<span class="mt-0 company-contact">'+(company.phone ? 'Telephone : '+company.phone: '')+(company.phone && company.email ? ' | ': '')+(company.email ? 'Email : '+company.email: '')+'</span>');
    }

    if (result.title) {
      headerLeft.append('<h4 class="m-0" class="company-contact">'+result.title+'</h4>');
    }

    var fieldList = $('.customize_exports_fields .fields');
    fieldList.html('');

    for (const [key, value] of Object.entries(result.fields)) {
      fieldList.append(
        '<div class="col-sm-3">'
        +'<div class="checkbox">'
        +'<label>'
        +'<input type="checkbox" class="control-success thCheckbox" id="'+key+'" '+(value['value'] === true ? 'checked="checked"': '')+' name="fields['+key+']">'
        +value['name']
        +'</label>'
        +'</div>'
        +'</div>'
      );
    }
    styleCheckBox();
    $('#customize_export_reports_modal').modal({backdrop: 'static', keyboard: false, show:true});
  }
  showAjaxResponseStatusNotificaion(result);
}

function export_pdf(data)
{
  if (data.company_logo) {
    companyLogoBase64 = data.company_logo;
  }

  var com		=	data.company.comName;
  var com2	=	data.company.address;
  var com_contact = (data.company.phone ? "Mobile : "+data.company.phone : '')+(data.company.phone && data.company.email ? ' | ': '')+(data.company.email ? "Email : "+data.company.email: '');

  if (!data.page_size) {
    data.page_size = pdfPageSize;
  }

  if (!data.page_layout) {
    data.page_layout = pdfLayoutStyle;
  }

 var landspace  = $(".pageLayoutRadio:checked").val();
 var exportpagesize  = $(".pdfExportageSizeRadio:checked").val();
  if(landspace=="landspace"){
      var doc = new jsPDF("l", 'mm', exportpagesize);

  }else{
      var doc = new jsPDF("p" ,'mm', exportpagesize);

  }

  var docWidth = doc.internal.pageSize.getWidth();

  doc.setFontSize(18);

  doc.setFont('Times');

  var startPositionY = 10;
  //PDF Header style
  if (pdfHeaderStyle == 2) {
    var linePosition  = startPositionY + 12;
  }else {
    var linePosition  = startPositionY;
  }
  var headers = [];

  headers.push({'linePosition' : linePosition, 'text' : com, 'fontSize': 18});
  linePosition += 5;
  headers.push({'linePosition' : linePosition, 'text' : com2, 'fontSize': 9});

  if (com_contact) {
    linePosition += 4;
    headers.push({'linePosition' : linePosition, 'text' : com_contact, 'fontSize': 9});
  }
  // data.title += '<br>This is second line';
  linePosition  += 6;
  headdingArray = data.title.split('<br>');
  headdingArray.forEach(function(element, i) {
    if (i < 1) {
      var fontSize = 14;
      fontSize = 14;
    }else {
      fontSize = 10;
    }
    headers.push({'linePosition' : linePosition, 'text' : element, 'fontSize': fontSize});
    linePosition += 5;
  });
  linePosition += 2;


  //Header Styoe
  if (pdfHeaderStyle == 2) {
    doc.addImage(companyLogoBase64, companyLogoBase64Type,  20, startPositionY+5, (linePosition-20), linePosition-20);
  }else {
    doc.addImage(companyLogoBase64, companyLogoBase64Type,  20, startPositionY, (linePosition - startPositionY), linePosition - startPositionY);
  }


  headers.forEach(function (element) {
    //console.log(element);
    // Header Style

      doc.setFontSize(element.fontSize);
      var textWidth = doc.getStringUnitWidth(element['text']) * element.fontSize / doc.internal.scaleFactor;
      var textOffset = (docWidth - textWidth) / 2;
      console.log('Offset: '+textOffset +' textWidth: '+textWidth+' Doc width: '+ docWidth);
      console.log(element['linePosition']);
      doc.text(textOffset,element['linePosition']+5,element['text']);

  });

  // return ;

  linePosition += 5;

  let height = doc.internal.pageSize.getHeight();

  doc.setDrawColor(0, 0, 0, 100);
  doc.setFillColor(0, 0, 0, 100);

  const totalPagesExp = '{total_pages_count_string}';

  const footer = function(data) {
    let str = 'Page No : '+ data.pageCount;
    //
    if (typeof doc.putTotalPages === 'function') {
      str = str + ' / ' + totalPagesExp;
      str += ' | Printed At : ' + moment().format('LLLL').toString()+" | Powered By : QBL ERP Lanka (PVT) Ltd.";
    }
    doc.setFontSize(5);
    doc.text(str, 14, height - 5, {
      styles: { fontSize: 5 },
    });
  };

  doc.autoTable({
    didDrawPage: footer,
    startY:linePosition,
    columnStyles: data.col_style,
    headStyles:{
      valign: 'middle',
      halign : 'center',
      lineWidth: 0.02,
      lineColor: [255, 255, 255]
    },
    // columnStyles: {europe: {halign: 'center'}}, // European countries centered
    body: data.tbody,
    columns: data.thead,
  });

  /**
  * Do not delete following code its for cell styling
  * @param  {[type]} typeof [description]
  * @return {[type]}        [description]
  */
  // createdCell(cell) {
  //   if(cell.cell.raw!=undefined){
  //     // console.log(cell);return;
  //     console.log(cell.row);
  //     if (cell.row.raw.site_name == 'Test Site') {
  //       $.each(cell.row.cells, function (key, value) {
  //         cell.row.cells[key].styles.fillColor = [239, 154, 154];
  //       })
  //       // $(cell.row.cells).find().styles.fillColor = [239, 154, 154];
  //     }
  //   }},


  if (typeof doc.putTotalPages === 'function') {
    doc.putTotalPages(totalPagesExp);
  }

  doc.save(data.export_name+'.pdf');

}

function showAjaxResponseStatusNotificaion(data){
    if (!data.status) {
        alert(data.message);
    }
}
