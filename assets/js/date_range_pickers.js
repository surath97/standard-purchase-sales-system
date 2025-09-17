$(document).ready(function () {
  $(document).on('change', '#erp_date_range_category_select', function () {
    changeErpDateRangePicker(this);
  });
});

function changeErpDateRangePicker(self) {
  var value = $(self).val();
  var from, to;
  var today  = new Date();
  var today2 = new Date();

  var dd = today.getDate();
  if (dd < 10)
  dd = '0' + dd;

  var mm = today.getMonth() + 1;
  var yyyy = today.getFullYear();

  today_date = yyyy + '-' + mm + '-' + dd;
  if (value == "All") { // ok
    from = "1990-01-01";
    to = today_date;
  }
  if (value == "Today") { // ok
    from = today_date;
    to = today_date;
  }
  if (value == "default") { 
    from = today_date;
    var day = today.getDay();
    var nxt = today.getDate() + 45;
    var x = new Date(today.setDate(nxt));
    to = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
  }
  if (value == "This Month") {
    from = yyyy + '-' + mm + '-01';
    var last_day = new Date(yyyy, mm, 0).getDate();
    to = yyyy + '-' + (mm) + '-' + last_day;
  }
  if (value == "This Week") {
    var day = today.getDay();
    var diff = today.getDate() - day;
    var x = new Date(today.setDate(diff));
    from = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + (x.getDate()+1);
    to = today_date;
  }
  if (value == "Last Week") {
    var day = today.getDay();
    var diff = today.getDate() - day + (day == 0 ? -12 : -6);
    var diff2 = today.getDate() - day + (day == 0 ? -6 : 0);
    var x = new Date(today.setDate(diff));
    var y = new Date(today2.setDate(diff2));
    from = x.getFullYear() + '-' + (x.getMonth() + 1) + '-' + x.getDate();
    to = y.getFullYear() + '-' + (y.getMonth() + 1) + '-' + y.getDate();
  }
  if (value == "Last Month") {
    from = yyyy + '-' + (mm - 1) + '-01';
    var last_day = new Date(yyyy, mm - 1, 0).getDate();
    to = yyyy + '-' + (mm - 1) + '-' + last_day;
  }
  if (value == "This Financial Year") {

    if(mm>=4){
      from = yyyy + '-04-01';
      to = (yyyy + 1) + '-03-31';
    }else{
      from = (yyyy - 1) + '-04-01';
      to = (yyyy ) + '-03-31';
    }

  }
  if (value == "Last Financial Year") {
    from = (yyyy - 1) + '-04-01';
    to = (yyyy) + '-03-31';

    if(mm>=4){
      from = (yyyy - 1) + '-04-01';
      to = (yyyy) + '-03-31';
    }else{
      from = (yyyy - 2) + '-04-01';
      to = (yyyy-1 ) + '-03-31';
    }
  }
  $('.erpDatePickerFrom').val(from);
  $('.erpDatePickerTo').val(to);


  $('.erpDatePickerFrom').datepicker('setDate', $('.erpDatePickerFrom').val());
  $('.erpDatePickerTo').datepicker('setDate', $('.erpDatePickerTo').val());
}
