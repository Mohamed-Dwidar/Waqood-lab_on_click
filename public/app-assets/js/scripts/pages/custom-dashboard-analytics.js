/*=========================================================================================
    File Name: dashboard-analytics.js
    Description: Analytics Dashboard
    ----------------------------------------------------------------------------------------
    Item Name: Robust - Responsive Admin Theme
    Version: 1.2
    Author: GeeksLabs
    Author URL: http://www.themeforest.net/user/geekslabs
==========================================================================================*/
(function(window, document, $) {
    'use strict';

    $('#audience-list-scroll').perfectScrollbar({
        wheelPropagation: true
    });

    $("#sp-bar-total-cost").sparkline([5,6,7,8,9,10,12,13,15,14,13,12,10,9,8,10,12,14,15,16,17,14,12,11,10,8], {
        type: 'bar',
        width: '100%',
        height: '30px',
        barWidth: 2,
        barSpacing: 4,
        barColor: '#FF5722'
    });

    $("#sp-tristate-bar-total-revenue").sparkline([1,1,0,1,-1,-1,1,-1,0,0,1,1,0,-1,1,-1], {
        type: 'tristate',
        height: '30',
        posBarColor: '#00BCD4',
        negBarColor: '#E91E63',
        barWidth: 4,
        barSpacing: 5,
        zeroAxis: false
    });

    /***********************************************************
    *               New User - Page Visist Stats               *
    ***********************************************************/
    //Get the context of the Chart canvas element we want to select
    // var ctx2 = document.getElementById("visitors-graph").getContext("2d");
    // var ctx2 = document.getElementById("visitors-graph").getContext("2d");

    //Get the context of the Chart canvas element we want to select
    var ctx = $("#visitors-graph");

    // Chart Options
    var chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        legend: {
            display: false
        },
        hover: {
            mode: 'label'
        },
        scales: {
            xAxes: [{
                display: true,
                gridLines: {
                    color: "#f3f3f3",
                    drawTicks: false,
                }
            }],
            yAxes: [{
                display: true,
                gridLines: {
                    color: "#f3f3f3",
                    drawTicks: false,
                },
                ticks: {
                    display: true,
                    maxTicksLimit: 5
                }
            }]
        },
        title: {
            display: false,
        }
    };

    // Chart Data
    var chartData = {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "June", "Jul" , "Aug", "Sep" , "Oct" , "Nov" , "Des"],
        datasets: [{
            label: "My First dataset",
            data: [5, 40, 35, 94,98 , 60, 70, 40, 56 , 25, 60 , 40 , 18 ],
            fill: false,
            borderColor: "#ACC1C6",
            pointBorderColor: "#ACC1C6",
            pointBackgroundColor: "#ACC1C6",
            pointBorderWidth: 0,
            pointHoverBorderWidth: 0,
            pointRadius: 0,
        }, {
            label: "My Second dataset",
            data: [20, 50, 28, 90, 88, 60, 80, 35, 65 , 18, 80 , 35 , 14 ],
            fill: false,
            borderColor: "rgba(229, 229, 229, 0.5)",
            pointBorderColor: "rgba(229, 229, 229, 0.5)",
            pointBackgroundColor: "rgba(229, 229, 229, 0.5)",
            pointBorderWidth: 0,
            pointHoverBorderWidth: 0,
            pointRadius: 0,
        }]
    };

    var config = {
        type: 'line',

        // Chart Options
        options : chartOptions,

        data : chartData
    };

    // Create the chart
    var lineChart = new Chart(ctx, config);


   

})(window, document, jQuery);