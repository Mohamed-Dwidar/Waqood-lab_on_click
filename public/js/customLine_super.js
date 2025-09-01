
var ctx = document.getElementById('myChart').getContext('2d');
var  myLineChart = new Chart(ctx, {
    // The type of chart we want to create
    type: 'line',
    responsive : true,

    // The data for our dataset
    // data: {
    //     labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'June', 'July' ,'Agu' , 'Sep' , 'Oct' , 'Nov', 'Dec'],
    //     datasets: [{
    //         label: 'My First dataset',
    //         backgroundColor: 'transparent',
    //         borderColor: '#acc1c6',
    //         data: [0, 30, 20, 50, 40, 60, 50,40,50,60,40,18] 
    //     },
    //     {
    //         label: 'My second dataset',
    //         backgroundColor: 'transparent',
    //         borderColor: '#f7f9fa',
    //         data: [5, 20, 10, 40, 45, 65, 40,55,50,59,60,10]
    //     }
    // ]
    // },


    // Configuration options go here
    options: {
        tooltips: {
            yAlign: 'bottom',
            custom: function(tooltip) {
                if (!tooltip) return;
                tooltip.displayColors = false;
              },
              callbacks: {
                label: function(tooltipItem, data) {
                    var value = data.datasets[0].data[tooltipItem.index];
                    return 'SAR' + value ;
                    },
                labelTextColor: function(tooltipItem, chart) {
                    return '#ffffff'
                }
            },
    backgroundColor: '#11a5bf',
    mode: 'point',
    yPadding:5,
    xPadding:20,
    titleFontSize:12,
    titleFontColor:"#ffffff",
    titleSpacing:10
        },
        // elements: { point: { radius: 0 } },
        legend: {
             display: false 
            },
        scales : {
        xAxes : [ {
            gridLines : {
                display : false,
            },
            ticks: {
              fontColor: "#bac2c4",
              fontSize:10
           }
         } ],
        yAxes : [ {
            gridLines : {
                color:'#f0f5f7',
                display : true,
                zeroLineColor: '#f0f5f7',
                lineWidth: 0.5
            },
          
            ticks: {
                fontColor: "#bac2c4",
                stepSize: 20,
                 fontSize:9,
                 max: 100,
                 callback: function(value, index, values) {
                  return 'SAR' + value;
              }
             }
          } ] 
      }
      }
  });
