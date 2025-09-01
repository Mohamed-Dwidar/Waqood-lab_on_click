// popup calender report
$(function() {
	$("#e4").daterangepicker({
presetRanges: [{
text: 'Today',
dateStart: function() { return moment() },
dateEnd: function() { return moment() }
}, {
text: 'Yesterday',
dateStart: function() { return moment().subtract( 1 , 'days') },
dateEnd: function() { return moment().subtract(1 , 'days') }
}, {
text: 'This Week',
	dateStart: function() { return moment().startOf('week') },
	dateEnd: function() { return moment().endOf('week') }
}, {
text: 'Last Week',
	dateStart: function() { return moment().subtract('weeks', 1).startOf('week') },
	dateEnd: function() { return moment().subtract('weeks', 1).endOf('week') }
}, {
	text: 'This Month',
	dateStart: function() { return moment().startOf('month') },
	dateEnd: function() { return moment().endOf('month') }
}, {
text: 'Last Month',
	dateStart: function() { return moment().subtract(1, 'month').startOf('month') },
	dateEnd: function() { return moment().subtract(1, 'month').endOf('month') }
}, 
],
applyOnMenuSelect: false,
navigationAsDateFormat: true,
onClose: function () {
$('footer , nav , .main-menu , .app-content').removeClass('blur');
},
datepickerOptions: {
minDate: '-1969/12/31',
maxDate: null,
numberOfMonths : 2


}
});

});

$(document).ready(function(){
	    //blur body when open calender report
		$('.comiseo-daterangepicker-triggerbutton').click(function(){
			$('footer , nav , .main-menu , .app-content').toggleClass('blur')
		});
});