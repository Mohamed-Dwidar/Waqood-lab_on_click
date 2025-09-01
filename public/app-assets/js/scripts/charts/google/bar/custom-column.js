/*=========================================================================================
    File Name: column.js
    Description: google column bar chart
    ----------------------------------------------------------------------------------------
    Item Name: Robust - Responsive Admin Template
    Version: 2.1
    Author: PIXINVENT
    Author URL: http://www.themeforest.net/user/pixinvent
==========================================================================================*/

// Column chart
// ------------------------------

// Load the Visualization API and the corechart package.
google.load('visualization', '1.0', {'packages':['corechart']});

// Set a callback to run when the Google Visualization API is loaded.
google.setOnLoadCallback(drawColumn);

// Callback that creates and populates a data table, instantiates the pie chart, passes in the data and draws it.
function drawColumn() {

    // Create the data table.
    var data = google.visualization.arrayToDataTable([
        ['Year', '', ''],
        ['Crown',  880,      250],
        ['Wax Up',  730,      300],
        ['Bridge',  960,      450],
        ['Night Card',  1340,     430],
        ['Other',  1560,     540]
    ]);


    // Set chart options
    var options_column = {
        
        height: 250,
        fontSize: 10,
        width:'100%',
        colors:['#11A5BF','#ACC1C6'],
        chartArea: {
            left: '19%',
            top: '10%',
            width: '80%',
            height: 150
        },
        vAxis: {
            gridlines:{
                color: '#F7F9FA',
                count: 5,
            },
            minValue: 0
        },
       
      
    };

    // Instantiate and draw our chart, passing in some options.
    var bar = new google.visualization.ColumnChart(document.getElementById('column-chart'));
    bar.draw(data, options_column);

}


// Resize chart
// ------------------------------

$(function () {

    // Resize chart on menu width change and window resize
    $(window).on('resize', resize);
    $(".menu-toggle").on('click', resize);

    // Resize function
    function resize() {
        drawColumn();
    }
});