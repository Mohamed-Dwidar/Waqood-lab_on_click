
window.onload = function () {
 
    var chart = new CanvasJS.Chart("chartContainer", {
        animationEnabled: true,
        title:{
            text: "",
            horizontalAlign: ""
        },
        data: [{
            type: "doughnut",
            startAngle: 60,
            innerRadius: "55%",
            indexLabelLineDashType: "solid",
            indexLabelFontSize: 10,
            indexLabelFontColor:'#bac2c4',
            indexLabel: "{label} - #percent%",
            toolTipContent: "<b>{label}:</b> {y} (#percent%)",
            dataPoints: [
               
                { y: 10, label: "Others", color: " #fcfcfc"},
                { y: 40, label: "Wax up" , color: "#46d2eb"},
                { y: 28, label: "Crown", color: "#11a5bf" },
                { y: 20, label: "Crown + Full Zirconia", color: "#f0f0f0" },
                { y: 20, label: "Badge", color: "#cce7eb"},
                { y: 15, label: "Night gard", color: "#bac2c4"}
    
            ]
        }]
    });
    chart.render();
    
    
    
    }
    