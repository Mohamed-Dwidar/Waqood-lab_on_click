

google.load("visualization", "1", {packages:["corechart"]});
google.setOnLoadCallback(drawCharts);
function drawCharts() {
  
  
  // actual bar chart data
  var barData = google.visualization.arrayToDataTable([
    ['', '', ''],
    ['Crown ', 100,   150],
    ['Wax up',  550,     540],
    ['Bridge', 200,       450],
    ['Night gard',  500,      540],
    ['Crown + Full Zirconia ',  100,      500]
  ]);
  // set bar chart options
  var barOptions = {
    focusTarget: 'category',
    backgroundColor: 'transparent',
    colors: ['#46d2eb', '#a5e0eb'],
    fontName: 'Open Sans',
    chartArea: {
      left: 30,
      top: 60,
      width: '100%',
      height: '60%'
    },
    bar: {
      groupWidth: '30%'
    },
    
    hAxis: {
      textStyle: {
        fontSize: 8,
        color:'#bac2c4'
      }
    },
    vAxis: {
      minValue: 0,
      maxValue: 550,
      baselineColor: '#f0f5f7',
      gridlines: {
        color: '#f0f5f7',
        count: 4
      },
     
      textStyle: {
        fontSize: 8,
        color:'#bac2c4'
      }
    },
    animation: {
      duration: 1200,
      easing: 'out',
			startup: true
    }
  };
  // draw bar chart twice so it animates
  var barChart = new google.visualization.ColumnChart(document.getElementById('bar-chart'));
  //barChart.draw(barZeroData, barOptions);
  barChart.draw(barData, barOptions);








 
 
  var ctx = document.getElementById('canvas').getContext('2d');
  window.myBar = new Chart(ctx, {
    type: 'bar',
    data: barChartData,
    options: {
      title: {
        display: true,
        text: 'Chart.js Bar Chart - Stacked'
      },
      tooltips: {
        mode: 'index',
        intersect: false
      },
      responsive: true,
      scales: {
        xAxes: [{
          stacked: true,
          ticks: {
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return '$' + value;
            }
          }
        }],
        yAxes: [{
          stacked: true
        }]
      }
    }
  });
  







  
  // BEGIN LINE GRAPH
  
  function randomNumber(base, step) {
    return Math.floor((Math.random()*step)+base);
  }
  function createData(year, start1, start2, step, offset) {
    var ar = [];
    for (var i = 0; i < 12; i++) {
      ar.push([new Date(year, i), randomNumber(start1, step)+offset, randomNumber(start2, step)+offset]);
    }
    return ar;
  }
  var randomLineData = [
    ['Year', 'Page Views', 'Unique Views']
  ];
  for (var x = 0; x < 7; x++) {
    var newYear = createData(2007+x, 10000, 5000, 4000, 800*Math.pow(x,2));
    for (var n = 0; n < 12; n++) {
      randomLineData.push(newYear.shift());
    }
  }
  var lineData = google.visualization.arrayToDataTable(randomLineData);

  var lineOptions = {

    backgroundColor: 'transparent',
    colors: ['cornflowerblue', 'tomato'],
    fontName: 'Open Sans',
    focusTarget: 'category',
    scales: {
      vAxis: [{
          ticks: {
            callback: function(value, index, values) {
              return value + "%";
          }
          },
          minValue: 0,
          maxValue: 50000,
          baselineColor: '#DDD',
          gridlines: {
            color: '#DDD',
            count: 4
          },
          textStyle: {
            fontSize: 11
          }
      }]
  },
    chartArea: {
      left: 50,
      top: 10,
      width: '100%',
      height: '70%'
    },
    hAxis: {
      //showTextEvery: 12,
      textStyle: {
        fontSize: 11
      },
      baselineColor: 'transparent',
      gridlines: {
        color: 'transparent'
      }
    },

    legend: {
      position: 'bottom',
      textStyle: {
        fontSize: 12
      }
    },
    animation: {
      duration: 1200,
      easing: 'out',
			startup: true
    }
  };

  var lineChart = new google.visualization.LineChart(document.getElementById('line-chart'));
  //lineChart.draw(zeroLineData, lineOptions);
  lineChart.draw(lineData, lineOptions);

}


 

