var exportDataLoadUrl;
var exportPreviewDataLoadUrl;

$(document).ready(function () {
  $('.showExportExcelPreview').click(function () {
    exportPreviewDataLoadUrl = $(this).data('preview-url');
    exportDataLoadUrl = $(this).data('export-url');
    getDataExportPreview();
  });

  $(document).on('click', '#customize_excel_export_reports_modal_form_export', function () {
    getDataToExcelExport();
  });
});

function getDataExportPreview() {

  $.ajax({
    url: exportPreviewDataLoadUrl,
    type: "POST",
    dataType: "json",
    success: function(result){
      handleExportDataPreviewExcel(result);
    },
    complete: function (result) {

    }
  });
}

function getDataToExcelExport() {
  $.ajax({
    url: exportDataLoadUrl,
    type: "POST",
    dataType: "json",
    data: {
      data: JSON.stringify($('#customize_excel_export_reports_modal_form').serializeControls()),
      with_logo: companyLogoBase64 ? false: true,
    },
    success: function(result){
      if (result.status === true) {
        export_excel(result);
      }
      showAjaxResponseStatusNotificaion(result);
    },
    complete: function (result) {
      //stopLoadingAnim();
    }
  });
}

function handleExportDataPreviewExcel(result) {
  if (result.status === true) {
    var company = result.company;
    var headerLeft = $('#customize_excel_export_reports_modal').find('.header-left');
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
    var tableHeader = $('#customize_excel_export_reports_modal_table thead tr');
    tableHeader.html('');
    var tableBody = $('#customize_excel_export_reports_modal_table tbody');
    tableBody.html('');
    for (var i = 0; i < result.data.length; i++) {
      tableBody.append('<tr class="row_'+i+'"></tr>');
    }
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
      tableHeader.append(
        '<th class="text-center '+(value['value'] !== true? 'hide': '')+'" id="th_'+key+'">'+value['name']+'</th>'
      );
      for (var i = 0; i < result.data.length; i++) {
        tableBody.find('.row_'+i).append(
          '<td class="td_'+key+'">'+result.data[i][key]+'</td>'
        );
      }
    }
    styleCheckBox();
    $('#customize_excel_export_reports_modal').modal({backdrop: 'static', keyboard: false, show:true});
  }
  showAjaxResponseStatusNotificaion(result);
}

var export_excel = (function () {
  var uri = 'data:application/vnd.ms-excel;base64,'
  , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
  , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
  , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
  return function (data) {
    console.log(data);
    if (!data.status) {
      return;
    }
    var totalCols = data.thead.length;
    var reportTable = '';
    var reportHeadding =
    '<tr>'
    +'<td style="border: thin solid #000" colspan="'+totalCols+'">'
    +'<center><span style="color: #000; font-size: 16px; font-weight: bold;">'+data.company.comName+'</span></center>'
    +'<center><span style="color: #000; font-size: 15px;">'+data.company.address+' | Mobile: '+data.company.phone+' | Email: '+data.company.email+'</span></center>'
    +'<center><span style="color: #000; font-size: 18px; font-weight: bold;">'+data.title+'</span></center>'
    +'</td>'
    +'</tr>';
    reportTable += reportHeadding;

    var reportTableHeader = '<tr>'
    // console.log(data.thead);return ;
    $.each( data.thead, function( key, value ) {
      reportTableHeader += '<th style="border: thin solid #000;"><center><b>'+value.header+'<b><center></th>'
    });
    reportTableHeader += '</tr>';
    reportTable += reportTableHeader;

    reportTbody = '';
    $.each( data.tbody, function( key, tbody_row ) {
      reportTbody += '<tr>'
      $.each( data.thead, function( index, thead_obj ) {
        reportTbody += '<td style="border: thin solid #000;';
        if (data.col_style[thead_obj.dataKey]) {
          $.each( data.col_style[thead_obj.dataKey], function( style_key, style ) {
              reportTbody += (style_key == 'halign' ? 'text-align: '+style: '');
          });
        }
        reportTbody += '">'+tbody_row[thead_obj.dataKey]+'</td>';
      });
      reportTbody += '</tr>'
    });
    reportTable += reportTbody;

    var ctx = { worksheet: 'Worksheet', table: reportTable}
    $('#excel_download_link').attr('href', uri + base64(format(template, ctx)));
    document.getElementById("excel_download_link").download = data.export_name+'.xls';
    document.getElementById("excel_download_link").click()
    $('#excel_download_link').click();
    return true;
  }
})()
