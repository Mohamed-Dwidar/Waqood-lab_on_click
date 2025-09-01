@extends('admin.layouts.main')

@section('content')
<?php  
// print_r(json_encode(array_keys($arrLineGraph)));

// exit;
?>
<div class="app-content content content-reports">
    <div class="content-wrapper background-container">
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-12">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <div class="filters">
                            <a class="mr-half">
                                <label>
                                    <?php
                                        $savedDtVal = "" ;
                                        if(app('request')->input('dt') != null){
                                            $svd_data = app('request')->input('dt');
                                            $arr_svd_data = explode('|',$svd_data);
                                            $arr_dt_rang_format = ['start'=>$arr_svd_data[0],'end'=>$arr_svd_data[1]];
                                            $savedDtVal = json_encode($arr_dt_rang_format);
                                        }
                                    ?>
                                    Date<input id="e4" value='{{$savedDtVal}}'>
                                </label>
                            </a>
                            <a data-toggle="modal" data-target="#sort-destist">Dentist</a>
                            <a data-toggle="modal" data-target="#sort-lab">Laboratories</a>
                            <a data-toggle="modal" data-target="#sort-service">Services</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="content-body">
            <!-- Line Chart -->
            <div class="row">
                <div class="col-sm-12 col-xs-12 col-md-12 col-lg-9">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-3 pl-0 pr-8px">
                            <div class="block-summary bg-gray">
                                <h4>
                                    <img src="../app-assets/images/icons/scale.svg">
                                    <span>Total Sales</span>
                                </h4>
                                <h5>{{ array_sum($arrLineGraph) }} <small>SAR</small></h5>
                                <hr>
                                @if(app('request')->input('dt') == null)
                                <p>Amount of cash through LabOnClick in the last 30 days</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-3 pl-0 pr-8px">
                            <div class="block-summary bg-white">
                                <h4>
                                    <img src="../app-assets/images/icons/lab.svg">
                                    <span>Lab On Click Earnings</span>
                                </h4>
                                <h5>{{ $invoices->sum('loc_fees') }} <small>SAR</small></h5>
                                <hr>
                                @if(app('request')->input('dt') == null)
                                <p>Amount of cash for LabOnClick in the last 30 days</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-3 pl-0 pr-8px">
                            <div class="block-summary bg-gray">
                                <h4>
                                    <img src="../app-assets/images/icons/dentist.svg">
                                    <span>New Dentists</span>
                                </h4>
                                <h5>{{$new_dents}}</h5>
                                <hr>
                                @if(app('request')->input('dt') == null)
                                <p>New registered dentists in the last 30 days</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-3 pl-0 pr-3px">
                            <div class="block-summary bg-white">
                                <h4>
                                    <img src="../app-assets/images/icons/orders.svg">
                                    <span>Orders</span>
                                </h4>
                                <h5>{{ count($orders) }}</h5>
                                <hr>
                                @if(app('request')->input('dt') == null)
                                <p>Number of orders submitted in the last 30 days</p>
                                @endif
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <div class="row main-block">
                                <div class="col-xs-3 col-sm-3 col-md-2 col-lg-2">
                                    <div class="summary">
                                        <div>
                                            <h2>Amount</h2>
                                            <p>{{ array_sum($arrLineGraph) }}<small>SAR</small></p>
                                        </div>
                                        <div>
                                            <h2>Refunded</h2>
                                            <p style="color: #da4453">{{ array_sum($arrLineGraphRefund) }}<small>SAR</small></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-9 col-sm-9 col-md-10 col-lg-10">
                                    <?php
                                    $max_amount = max($arrLineGraph) + 50 ;
                                    $max_yAxes_amount  = round($max_amount,((strlen($max_amount)-1)*-1));
                                    ?>
                                    <canvas id="myChart" width="200" height="60" style="max-width: 700px"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 nopadding">
                            <div class="row table-dentist">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 pr-0">
                                    <div class="card">
                                        <div class="card-header">
                                            <h1>Top Laboratories</h1>
                                            <a class="heading-elements-toggle"><i
                                                    class="fa fa-ellipsis-v font-medium-3"></i></a>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li><a data-toggle="modal" data-target="#modal-result-lab">See
                                                            More</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content">
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Laboratory</th>
                                                            <th>Orders</th>
                                                            <th>Total Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if(!empty($arrTopLabs))
                                                        @foreach ($arrTopLabs as $t=>$top_lab)
                                                        @if($t == 5) @php break @endphp @endif
                                                        <tr>
                                                            <td>{{$top_lab['name']}}</td>
                                                            <td>{{$top_lab['orders']}}</td>
                                                            <td>{{$top_lab['amount']}}<small>SAR</small></td>
                                                        </tr>
                                                        @endforeach
                                                        @endif
                                                    </tbody>

                                                    <tbody id="tpLabsMdl-values" style="display:none">
                                                        @if(!empty($arrTopLabs))
                                                        @foreach ($arrTopLabs as $top_lab)
                                                        <tr>
                                                            <td>{{$top_lab['name']}}</td>
                                                            <td>{{$top_lab['orders']}}</td>
                                                            <td>{{$top_lab['amount']}}<small>SAR</small></td>
                                                        </tr>
                                                        @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h1>Top Dentists</h1>
                                            <a class="heading-elements-toggle"><i
                                                    class="fa fa-ellipsis-v font-medium-3"></i></a>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-toggle="modal" data-target="#modal-result-dentist">See
                                                            More</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content">
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Dentist</th>
                                                            <th>Orders</th>
                                                            <th>Total Amount</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        @if(!empty($arrTopDents))
                                                        @foreach ($arrTopDents as $d=>$top_dent)
                                                        @if($d == 5) @php break @endphp @endif
                                                        <tr>
                                                            <td>{{$top_dent['name']}}</td>
                                                            <td>{{$top_dent['orders']}}</td>
                                                            <td>{{$top_dent['amount']}}<small>SAR</small></td>
                                                        </tr>
                                                        @endforeach
                                                        @endif
                                                    </tbody>

                                                    <tbody id="tpDentsMdl-values" style="display:none">
                                                        @if(!empty($arrTopDents))
                                                        @foreach ($arrTopDents as $top_dent)
                                                        <tr>
                                                            <td>{{$top_dent['name']}}</td>
                                                            <td>{{$top_dent['orders']}}</td>
                                                            <td>{{$top_dent['amount']}}<small>SAR</small></td>
                                                        </tr>
                                                        @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-xs-12 col-md-12 col-lg-3">
                    <div class="row table-dentist table-service">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h1>Top Services</h1>
                                    <a class="heading-elements-toggle"><i
                                            class="fa fa-ellipsis-v font-medium-3"></i></a>
                                    <div class="heading-elements">
                                        <ul class="list-inline mb-0">
                                            <li><a data-toggle="modal" data-target="#modal-result-services">See More</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <div class="table-responsive">
                                        <table class="table table-striped mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Service</th>
                                                    <th>Orders</th>
                                                    <th>Total Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!empty($arrTopServices))
                                                @foreach ($arrTopServices as $d=>$top_srvs)
                                                @if($d == 5) @php break @endphp @endif
                                                <tr>
                                                    <td>{{$top_srvs['name']}}</td>
                                                    <td>{{$top_srvs['total_orders']}}</td>
                                                    <td>{{$top_srvs['total_amount']}}<small>SAR</small></td>
                                                </tr>
                                                @endforeach
                                                @endif
                                            </tbody>

                                            <tbody id="tpSrvsMdl-values" style="display:none">
                                                @if(!empty($arrTopServices))
                                                @foreach ($arrTopServices as $top_srvs)
                                                <tr>
                                                    <td>{{$top_srvs['name']}}</td>
                                                    <td>{{$top_srvs['total_orders']}}</td>
                                                    <td>{{$top_srvs['total_amount']}}<small>SAR</small></td>
                                                </tr>
                                                @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <hr>

                                <?php
                                    $top_services_arr = [] ;
                                    $top_services_arr_bar_chart_labels = [] ;
                                    $top_services_arr_bar_chart_vals = [] ;
                                    $arr_chartColors = ["#bac2c4","#46d2eb","#11a5bf","#f0f0f0","#cce7eb","#fcfcfc"];
                                    // print_r($arrTopServices);
                                    if(!empty($arrTopServices)){
                                        $other_amount = 0 ;
                                        $color_indx = 0 ;
                                        foreach ($arrTopServices as $ts => $top_srvs){
                                            if($ts < 5){
                                                $top_services_arr[] = [
                                                    'y'=> intval($top_srvs['total_amount']),
                                                    'label'=> $top_srvs['name'],
                                                    'color'=> $arr_chartColors[$color_indx]
                                                ];
                                                $top_services_arr_bar_chart_labels[] = $top_srvs['name'];
                                                $top_services_arr_bar_chart_vals[] = intval($top_srvs['total_amount']);

                                                $color_indx++ ;
                                            }else{
                                                $other_amount = $other_amount + intval($top_srvs['total_amount']);
                                            }
                                        }
                                        if($other_amount > 0){
                                            $top_services_arr[] = ['y'=> $other_amount,'label'=> "Other",'color'=> $arr_chartColors[$color_indx]];
                                        }
                                    }
                                ?>



                                @if(count($top_services_arr_bar_chart_labels) == 0)
                                <div class="height-400 align-center" style="text-align:center">
                                    <div id="chartContainer" style="display:none"></div>
                                    <canvas id="bar-chart" style="display:none"></canvas>
                                    No Data Found
                                </div>
                                @else
                                <div id="chartContainer" style="height: 130px; width: 100%;"></div>
                                <div class="height-400">
                                    <canvas id="bar-chart"></canvas>
                                </div>
                                @endif




                            </div>
                        </div>
                    </div>
                </div>

            </div>



            <!-- // Google line charts section end -->
        </div>
    </div>

</div>





@push('scripts')
<script>
    $(document).ready(function () {
        $('#tpDentsMdl').html($('#tpDentsMdl-values').html());
        $('#tpLabsMdl').html($('#tpLabsMdl-values').html());
        $('#tpSrvsMdl').html($('#tpSrvsMdl-values').html());

        $('.order-sort-filter-btn').click(function(){
            var sortFilterParams = collectSortFilterParams();
            document.location.href = '{{url("admin/dashboard")}}' + sortFilterParams;

        });

        $("#e4").on('change', function() { 
            var sortFilterParams = collectSortFilterParams();
            document.location.href = '{{url("admin/dashboard")}}' + sortFilterParams;
        });

        function collectSortFilterParams(){
            ////sort////
            var sortVal =  $("input[name='sort_by']:checked").val();
            var sortParam = sortVal != null ? "s=" + sortVal : "";
            /////////////

            ///////Date////
            if($("#e4").val() != ''){
                var selectedDateRange = JSON.parse($("#e4").val()) ;
                var fromDate = selectedDateRange.start ;
                var toDate = selectedDateRange.end ;
                var dateRangeParam = "dt=" + fromDate   + '|' + toDate;
            }else{
                var dateRangeParam = "";
            }
            ///////////////

            /////dent////
            var dents = [];
            $.each($("input[name='filter-dents']:checked"), function(){
                dents.push($(this).val());
            });
            var dentParam = dents.length > 0 ? "d=" + dents.join(",") : "";
            /////////////

            /////Labs////
            var labs = [];
            $.each($("input[name='filter-labs']:checked"), function(){
                labs.push($(this).val());
            });
            var labParam = labs.length > 0 ? "l=" + labs.join(",") : "";
            /////////////

            /////Services////
            var servs = [];
            $.each($("input[name='filter-srvs']:checked"), function(){
                servs.push($(this).val());
            });
            var servParam = servs.length > 0 ? "sr=" + servs.join(",") : "";
            /////////////
           
            var finalParams = "";
            if(sortParam != ""){
                finalParams += (sortParam + "&") ;
            }
            if(dateRangeParam != ""){
                finalParams += (dateRangeParam + "&") ;
            }
            if(dentParam != ""){
                finalParams += (dentParam + "&") ;
            }
            if(labParam != ""){
                finalParams += (labParam + "&") ;
            }
            if(servParam != ""){
                finalParams += (servParam + "&") ;
            }


            finalParams = finalParams.replace(/&\s*$/, "");     //remove the last (&)
            return finalParams != "" ? "?" + finalParams : "" ;
        }


        //////////////Orders Line Chart/////////////////
        var ctx = document.getElementById('myChart').getContext('2d');
        var myLineChart = new Chart(ctx, {
            // The type of chart we want to create
            type: 'line',
            responsive: true,

            // The data for our dataset
            data: {
                // labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'June', 'July', 'Agu', 'Sep', 'Oct', 'Nov', 'Dec'],
                labels :  {!! json_encode(array_keys($arrLineGraph)) !!},
                datasets: [
                        {
                            //label: "Data1",
                            //fill:false,
                            backgroundColor: 'transparent',
                            borderColor: '#acc1c6',
                            // data: [0, 30, 2000, 4550, 40, 60, 50, 40, 50, 60, 50, 100]
                            data:{!! json_encode(array_values($arrLineGraph)) !!}
                        },
                        {
                            //label: "Data2",
                            //fill:false,
                            backgroundColor: 'transparent',
                            borderColor: '#da4453',
                            //data: [0, 30, 2000, 4550, 40, 60, 50, 40, 50, 60, 50, 100]
                            data:{!! json_encode(array_values($arrLineGraphRefund)) !!}
                        },
                ]
                
            },
            // Configuration options go here
            options: {
                tooltips: {
                    // yAlign: 'bottom',
                    custom: function (tooltip) {
                        if (!tooltip) return;
                        tooltip.displayColors = false;
                    },
                    callbacks: {
                        label: function (tooltipItem, data) {
                            var value = data.datasets[tooltipItem.datasetIndex].data[tooltipItem.index];
                            return ' SAR ' + value.toFixed(2);
                        },
                        labelTextColor: function (tooltipItem, chart) {
                            return '#ffffff'
                        }
                    },
                    backgroundColor: '#11a5bf',
                    mode: 'point',
                    yPadding: 5,
                    xPadding: 30,
                    caretPadding: 5,
                    titleFontSize: 12,
                    titleFontColor: "#ffffff",
                    titleSpacing: 10,
        
                },
                // elements: { point: { radius: 0 } },
                legend: {
                    display: false
                },
                scales: {
                    xAxes: [{
                        gridLines: {
                            display: false,
                        },

                        ticks: {
                            fontColor: "#bac2c4",
                            fontSize: 10

                        }
                    }],
                    yAxes: [{
                        gridLines: {
                            color: '#f0f5f7',
                            display: true,
                            zeroLineColor: '#f0f5f7',
                            lineWidth: 0.5
                        },
                        ticks: {
                            fontColor: "#bac2c4",
                            stepSize: ({{$max_yAxes_amount}}/4),
                            fontSize: 9,
                            callback: function (value, index, values) {
                                return 'SAR' + value;
                            },
                            beginAtZero:true
                        }

                    }]
                }
            }
        });
        //////////////////////////////////////////////


    });

 
    window.onload = function () {

    //////////////Services Chart/////////////////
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
            dataPoints:{!! json_encode($top_services_arr) !!}
        }]
    });
    chart.render();
    /////////////////////////////////////////////


    //////////////Services Bar Chart/////////////////
    var ctx = $("#bar-chart");
    // Chart Options
    var chartOptions = {
        elements: {
            rectangle: {
                borderWidth: 2,
                borderColor: 'rgb(0, 255, 0)',
                borderSkipped: 'bottom'
            }
        },
        responsive: true,
        maintainAspectRatio: false,
        responsiveAnimationDuration:500,
        legend: {
            position: false,
        },
        scales: {
            xAxes: [{
                display: true,
                gridLines: {
                    color: "#f3f3f3",
                    drawTicks: false,
                },
                scaleLabel: {
                    display: true,
                },
                ticks: {
                    fontSize: 9,
                    fontColor: '#BCC4C6',
                    maxRotation:0,
                }
            }],
            yAxes: [{
                display: true,
                gridLines: {
                    color: "#f3f3f3",
                    drawTicks: false,
                },
                scaleLabel: {
                    display: true,
                }
            }]
        },
        title: {
            display: true,
            text: ''
        }
    };
    // Chart Data
    var chartData = {
        labels: {!! json_encode($top_services_arr_bar_chart_labels) !!},
        datasets: [{
            //label: "My First dataset",
            data: {!! json_encode($top_services_arr_bar_chart_vals) !!},
            backgroundColor: "#46d2eb",
            hoverBackgroundColor: "#a5e0eb",
            borderColor: "transparent"
        }]
    };
    var config = {
        type: 'bar',
        // Chart Options
        options : chartOptions,
        data : chartData,
        plugins: [{
            beforeInit: function (chart) {
                chart.data.labels.forEach(function (value, index, array) {
                    var words = value.trim().split(" ");
                    array[index] = words;
                })
            }
        }]
    };
    // Create the chart
    var lineChart = new Chart(ctx, config);
    ////////////////////////////////
 }

</script>

@endpush

@endsection