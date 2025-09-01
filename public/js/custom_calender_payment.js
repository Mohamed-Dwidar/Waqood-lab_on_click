//calender input date payment
var date = new Date();
var today = new Date(date.getFullYear(), date.getMonth(), date.getDate());
var optSimple = {
  format: 'yyyy-mm-dd',
  todayHighlight: true,
  orientation: 'bottom auto',
  autoclose: true,
  container: '#sandbox'
};

var optComponent = {
  format: 'yyyy-mm-dd',
  container: '#datePicker',
  orientation: 'auto bottom',
  todayHighlight: true,
  autoclose: true
};
$( '#simple' ).datepicker( optSimple );
$( '#datePicker' ).datepicker( optComponent );
$( '#datepicker1' ).datepicker({
  format: "yyyy : mm : dd",
  todayHighlight: true,
  autoclose: true,
  container: '#box1',
  orientation: 'top right'
});

$( '#datepicker2' ).datepicker({
  format: 'yyyy \\ mm \\ dd',
  todayHighlight: true,
  autoclose: true,
  container: '#box2',
  orientation: 'top right'
});
