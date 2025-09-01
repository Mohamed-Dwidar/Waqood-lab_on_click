@extends('admin.layouts.main')

@section('content')

<div class="app-content content content-orders">
    <div class="content-wrapper background-container">
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-12 mb-half">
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
                                    Date<input id="e4" value="{{$savedDtVal}}">
                                </label>
                            </a>

                            <a data-toggle="modal" data-target="#sort-destist">Dentist</a>
                            <a data-toggle="modal" data-target="#sort-lab">Laboratories</a>

                            <a data-toggle="modal" data-target="#sort-by">
                                <img src="{{asset('/app-assets/images/icons/sort.png')}}">
                            </a>
                            <a id="export-excel" style="margin-left:3px">
                                <img class="small" src="{{ asset('app-assets/images/icons/excel.png') }}">
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
        <div class="content-body">
            <!-- Card drag area section start -->
            <section id="drag-area">

                <div class="row drag-order">

                    <div class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <h2 class="header">Recived By Lab <span class="color-blue bg-blue">Request</span></h2>
                    </div>
                    <div class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <h2 class="header">On Process</h2>
                    </div>
                    <div class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <h2 class="header">Completed</h2>
                    </div>
                    <div class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <h2 class="header">Delivered</h2>
                    </div>
                    <div class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <h2 class="header">Approved</h2>
                    </div>
                    <div class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <h2 class="header">Refunded</h2>
                    </div>

                </div>

                <div id="sortable-div" class="row">
                    <div class="padLR10"></div>

                    <div id="dragdrop" class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <div class="sortable-list row" data-status-id="1">
                            @if(!empty($orders))
                            @foreach ($orders as $order)
                            @if(in_array($order->status_id,array(1,2,3)))

                            @php
                            $tech_name = ($order->technician != null) ? $order->technician->full_name : "Select a
                            technician"
                            @endphp
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="{{$order->id}}">
                                <div class="card dropdown-item" data-toggle="modal" data-target="#order-info"
                                    data-orderinfo="{{json_encode($order)}}" data-techname="{{$tech_name}}"
                                    data-labname="{{$order->lab->name}}"
                                    data-dentname="{{$order->dentist->first_name . ' ' . $order->dentist->last_name}}">
                                    <input id="{{$order->id}}-techid" style="display: none"
                                        value="{{$order->technician_id}}">
                                    <input id="{{$order->id}}-orderstatus" style="display: none"
                                        value="{{$order->status_id}}">
                                    <input class="status-order" style="display: none" value="progress">
                                    <div class="card-content collapse show text-center">
                                        <div class="card-body">
                                            <h2>
                                                #<span>{{$order->order_nu}}</span>
                                                <span
                                                    class="tuition-fees">{{date("d-m-Y",strtotime($order->created_at))}}</span>
                                            </h2>
                                            <p class="light" id="assignedTechName-{{$order->id}}">
                                                {{$tech_name}}
                                            </p>
                                            <div class="text-center progress-bar-val" id="example-caption-1">20%</div>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    aria-valuenow="30" aria-valuemin="30" aria-valuemax="100"
                                                    style="width:20%" aria-describedby="example-caption-2"></div>
                                            </div>
                                            @if(Carbon\Carbon::parse($order->created_at)->isPast())
                                            <p class="days-left bg-red color-red">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Ago
                                            </p>
                                            @else
                                            <p class="days-left bg-black color-black">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Left
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @endif

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="0">
                                <input class="status-order" style="display: none" value="progress">
                                <div class="border-dotted">
                                    <p>Move Card</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="dragdrop" class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <div class="sortable-list row" data-status-id="4">
                            @if(!empty($orders))
                            @foreach ($orders as $order)
                            @if($order->status_id == 4)
                            @php
                            $tech_name = ($order->technician != null) ? $order->technician->full_name : "Select a
                            technician"
                            @endphp

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="{{$order->id}}">
                                <div class="card dropdown-item" data-toggle="modal" data-target="#order-info"
                                    data-orderinfo="{{json_encode($order)}}" data-techname="{{$tech_name}}"
                                    data-labname="{{$order->lab->name}}"
                                    data-dentname="{{$order->dentist->first_name . ' ' . $order->dentist->last_name}}">
                                    <input id="{{$order->id}}-techid" style="display: none"
                                        value="{{$order->technician_id}}">
                                    <input id="{{$order->id}}-orderstatus" style="display: none"
                                        value="{{$order->status_id}}">
                                    <input class="status-order" style="display: none" value="progress">
                                    <div class="card-content collapse show text-center">
                                        <div class="card-body">
                                            <h2>
                                                #<span>{{$order->order_nu}}</span>
                                                <span
                                                    class="tuition-fees">{{date("d-m-Y",strtotime($order->created_at))}}</span>
                                            </h2>
                                            <p class="light">
                                                @if($order->technician != null)
                                                {{$order->technician->full_name}}
                                                @else
                                                {{"Select a technician"}}
                                                @endif
                                            </p>
                                            <div class="text-center progress-bar-val" id="example-caption-1">40%</div>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    aria-valuenow="30" aria-valuemin="30" aria-valuemax="100"
                                                    style="width:40%" aria-describedby="example-caption-2"></div>
                                            </div>

                                            @if(!empty($order->rejection_reason))
                                            <span class="rejected-label">Rejected</span>
                                            @endif

                                            @if(Carbon\Carbon::parse($order->created_at)->isPast())
                                            <p class="days-left bg-red color-red">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Ago
                                            </p>
                                            @else
                                            <p class="days-left bg-black color-black">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Left
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @endif

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="0">
                                <input class="status-order" style="display: none" value="progress">
                                <div class="border-dotted">
                                    <p>Move Card</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="dragdrop" class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <div class="sortable-list row" data-status-id="5">
                            @if(!empty($orders))
                            @foreach ($orders as $order)
                            @if($order->status_id == 5)
                            @php
                            $tech_name = ($order->technician != null) ? $order->technician->full_name : "Select a
                            technician"
                            @endphp

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="{{$order->id}}">
                                <div class="card dropdown-item" data-toggle="modal" data-target="#order-info"
                                    data-orderinfo="{{json_encode($order)}}" data-techname="{{$tech_name}}"
                                    data-labname="{{$order->lab->name}}"
                                    data-dentname="{{$order->dentist->first_name . ' ' . $order->dentist->last_name}}">
                                    <input id="{{$order->id}}-techid" style="display: none"
                                        value="{{$order->technician_id}}">
                                    <input id="{{$order->id}}-orderstatus" style="display: none"
                                        value="{{$order->status_id}}">
                                    <input class="status-order" style="display: none" value="progress">
                                    <div class="card-content collapse show text-center">
                                        <div class="card-body">
                                            <h2>
                                                #<span>{{$order->order_nu}}</span>
                                                <span
                                                    class="tuition-fees">{{date("d-m-Y",strtotime($order->created_at))}}</span>
                                            </h2>
                                            <p class="light">
                                                @if($order->technician != null)
                                                {{$order->technician->full_name}}
                                                @else
                                                {{"Select a technician"}}
                                                @endif
                                            </p>
                                            <div class="text-center progress-bar-val" id="example-caption-1">60%</div>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    aria-valuenow="30" aria-valuemin="30" aria-valuemax="100"
                                                    style="width:60%" aria-describedby="example-caption-2"></div>
                                            </div>

                                            @if(Carbon\Carbon::parse($order->created_at)->isPast())
                                            <p class="days-left bg-red color-red">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Ago
                                            </p>
                                            @else
                                            <p class="days-left bg-black color-black">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Left
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @endif

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="0">
                                <input class="status-order" style="display: none" value="progress">
                                <div class="border-dotted">
                                    <p>Move Card</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="dragdrop" class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <div class="sortable-list row" data-status-id="6">
                            @if(!empty($orders))
                            @foreach ($orders as $order)
                            @if($order->status_id == 6)
                            @php
                            $tech_name = ($order->technician != null) ? $order->technician->full_name : "Select a
                            technician"
                            @endphp

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="{{$order->id}}">
                                <div class="card dropdown-item" data-toggle="modal" data-target="#order-info"
                                    data-orderinfo="{{json_encode($order)}}" data-techname="{{$tech_name}}"
                                    data-labname="{{$order->lab->name}}"
                                    data-dentname="{{$order->dentist->first_name . ' ' . $order->dentist->last_name}}">
                                    <input id="{{$order->id}}-techid" style="display: none"
                                        value="{{$order->technician_id}}">
                                    <input id="{{$order->id}}-orderstatus" style="display: none"
                                        value="{{$order->status_id}}">
                                    <input class="status-order" style="display: none" value="progress">
                                    <div class="card-content collapse show text-center">
                                        <div class="card-body">
                                            <h2>
                                                #<span>{{$order->order_nu}}</span>
                                                <span
                                                    class="tuition-fees">{{date("d-m-Y",strtotime($order->created_at))}}</span>
                                            </h2>
                                            <p class="light">
                                                @if($order->technician != null)
                                                {{$order->technician->full_name}}
                                                @else
                                                {{"Select a technician"}}
                                                @endif
                                            </p>
                                            <div class="text-center progress-bar-val" id="example-caption-1">80%</div>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    aria-valuenow="30" aria-valuemin="30" aria-valuemax="100"
                                                    style="width:80%" aria-describedby="example-caption-2"></div>
                                            </div>

                                            @if(Carbon\Carbon::parse($order->created_at)->isPast())
                                            <p class="days-left bg-red color-red">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Ago
                                            </p>
                                            @else
                                            <p class="days-left bg-black color-black">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Left
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @endif

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="0">
                                <input class="status-order" style="display: none" value="progress">
                                <div class="border-dotted">
                                    <p>Move Card</p>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div id="dragdrop" class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <div class="sortable-list row" data-status-id="7">
                            @if(!empty($orders))
                            @foreach ($orders as $order)
                            @if($order->status_id == 7)
                            @php
                            $tech_name = ($order->technician != null) ? $order->technician->full_name : "Select a
                            technician"
                            @endphp

                            @php
                            $invoice_status_id = ($order->invoice) ? $order->invoice->invoice_status_id : 0 ;
                            @endphp                        

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="{{$order->id}}">
                                <div class="card dropdown-item" data-toggle="modal" data-target="#order-info"
                                    data-orderinfo="{{json_encode($order)}}" data-techname="{{$tech_name}}"
                                    data-labname="{{$order->lab->name}}"
                                    data-dentname="{{$order->dentist->first_name . ' ' . $order->dentist->last_name}}">
                                    <input id="{{$order->id}}-techid" style="display: none"
                                        value="{{$order->technician_id}}">
                                    <input id="{{$order->id}}-invoicestatus" style="display: none"
                                        value="{{$invoice_status_id}}">
                                    <input id="{{$order->id}}-orderstatus" style="display: none"
                                        value="{{$order->status_id}}">
                                    <input class="status-order" style="display: none" value="progress">
                                    <div class="card-content collapse show text-center">
                                        <div class="card-body">
                                            <h2>
                                                #<span>{{$order->order_nu}}</span>
                                                <span
                                                    class="tuition-fees">{{date("d-m-Y",strtotime($order->created_at))}}</span>
                                            </h2>
                                            <p class="light">
                                                @if($order->technician != null)
                                                {{$order->technician->full_name}}
                                                @else
                                                {{"Select a technician"}}
                                                @endif
                                            </p>
                                            <div class="text-center progress-bar-val" id="example-caption-1">100%</div>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    aria-valuenow="30" aria-valuemin="30" aria-valuemax="100"
                                                    style="width:100%" aria-describedby="example-caption-2"></div>
                                            </div>

                                            @if(Carbon\Carbon::parse($order->created_at)->isPast())
                                            <p class="days-left bg-red color-red">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Ago
                                            </p>
                                            @else
                                            <p class="days-left bg-black color-black">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Left
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @endif

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="0">
                                <input class="status-order" style="display: none" value="progress">
                                <div class="border-dotted">
                                    <p>Move Card</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="dragdrop" class="col-lg-2dot4 col-md-6 col-sm-6 col-xs-12">
                        <div class="sortable-list row" data-status-id="9">
                            @if(!empty($orders))
                            @foreach ($orders as $order)
                            @if($order->status_id == 9)
                            @php
                            $tech_name = ($order->technician != null) ? $order->technician->full_name : "Select a
                            technician"
                            @endphp

                            @php
                            $invoice_status_id = ($order->invoice) ? $order->invoice->invoice_status_id : 0 ;
                            @endphp

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="{{$order->id}}"
                                data-invoicestatus="{{$invoice_status_id}}">
                                <div class="card dropdown-item" data-toggle="modal" data-target="#order-info"
                                    data-orderinfo="{{json_encode($order)}}" data-techname="{{$tech_name}}"
                                    data-labname="{{$order->lab->name}}"
                                    data-dentname="{{$order->dentist->first_name . ' ' . $order->dentist->last_name}}">
                                    <input id="{{$order->id}}-techid" style="display: none"
                                        value="{{$order->technician_id}}">
                                    <input id="{{$order->id}}-orderstatus" style="display: none"
                                        value="{{$order->status_id}}">
                                    <input class="status-order" style="display: none" value="progress">
                                    <div class="card-content collapse show text-center">
                                        <div class="card-body">
                                            <h2>
                                                #<span>{{$order->order_nu}}</span>
                                                <span
                                                    class="tuition-fees">{{date("d-m-Y",strtotime($order->created_at))}}</span>
                                            </h2>
                                            <p class="light">
                                                @if($order->technician != null)
                                                {{$order->technician->full_name}}
                                                @else
                                                {{"Select a technician"}}
                                                @endif
                                            </p>
                                            <div class="text-center progress-bar-val" id="example-caption-1">100%</div>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    aria-valuenow="30" aria-valuemin="30" aria-valuemax="100"
                                                    style="width:100%" aria-describedby="example-caption-2"></div>
                                            </div>

                                            @if(Carbon\Carbon::parse($order->created_at)->isPast())
                                            <p class="days-left bg-red color-red">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Ago
                                            </p>
                                            @else
                                            <p class="days-left bg-black color-black">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{Carbon\Carbon::parse($order->created_at)->diffForHumans(null, true)}}
                                                Left
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @endif

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="0">
                                <input class="status-order" style="display: none" value="progress">
                                <div class="border-dotted">
                                    <p>Move Card</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </section>
            <!-- // Card drag area section end -->

        </div>
    </div>
</div>




<div id="loading-dv" style="display:none">
    <div style="text-align:center">
        <img src="{{ asset('app-assets/images/icons/loading.gif') }}" style="width: 60px;height:60px;margin:0px">
    </div>
</div>

<div id="no-messages-dv" style="display:none">
    <div style="text-align:center">
        No Messages Found
    </div>
</div>

<div id="no-logs-dv" style="display:none">
    <div style="text-align:center">
        No Logs Found
    </div>
</div>

<div id="default-img-dv" style="display:none">
    <img src="{{ asset('app-assets/images/icons/invoice.png') }}"
        style="margin:0px;width: 20px !important;height: auto !important;">
</div>





@push('scripts')

<script>
    $(document).ready(function () {
        var actvOrderID = 0 ;

        ///move
        $(".sortable-list").on("sortreceive", function(event, ui){
            var orderID = ui.item[0].id ;
            var isPaid = $('#'+orderID + '-invoicestatus').val();
            var oldStatus = $('#'+orderID + '-orderstatus').val();
             
            var newStatus = $(this).data('status-id') ;
            var techID = $('#'+orderID + '-techid').val();
            // alert(techID);
            // return;
            if(orderID == 0){
                ui.sender.sortable("cancel");
                return false;
            }
            if(techID == 0 || newStatus == 7){
                ui.sender.sortable("cancel");
                return false;
            }

            if(oldStatus == 7 && isPaid == 2){
                alert('Can not move, invoice paid');
                ui.sender.sortable("cancel");
                return false;
            }
            
            $.ajax({
                type:'POST',
                url:'{{url("admin/orders/updateStatus")}}',
                data:{
                    'orderID':orderID, 
                    'status': ((newStatus == 1 && techID > 0) ? 3 : newStatus),
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(data){
                    // alert(data.success);
                    updateProgressBar(orderID,newStatus); 
                },
                error: function(data){
                    // var errors = data.responseJSON;
                    // console.log(errors);
                }
            });
        });

        function updateProgressBar(orderID,newStatus){
            if(newStatus == 1){
                var width = "20%";
            }else if(newStatus == 4 || newStatus == 8){
                var width = "40%";
            }else if(newStatus == 5){
                var width = "60%";
            }else if(newStatus == 6){
                var width = "80%";
            }else if(newStatus == 7 || newStatus == 9){
                var width = "100%";
            }

            $('#' + orderID + ' .progress-bar-val').html(width);
            $('#' + orderID + ' .progress .progress-bar').css('width',width);
        }

        $('.dropdown-item').click(function(event){

                event.preventDefault();
                var e = $(this);

                // alert(e.data('dentname'));
                actvOrderID = e.data('orderinfo').id ;

                $('#o-modal-orderNu').html('#' + e.data('orderinfo').order_nu);

                $('#o-modal-techname').html(e.data('techname'));
                $('#o-modal-labname').html(e.data('labname'));
               
                $('#o-modal-submissiondate').html(e.data('orderinfo').created_at);
                $('#o-modal-dentname').html(e.data('dentname'));
                $('#o-modal-location').html(e.data('orderinfo').delivery_address);
                if(e.data('orderinfo').delivery_lat_lng == '' || e.data('orderinfo').delivery_lat_lng == null){
                    $('#o-modal-deliverymethod').html('<b>Drop-off and Pickup by the Dentist</b>');
                }else{
                    $('#o-modal-deliverymethod').html('<b>Drop-off and Pickup by the Lab</b>');
                }
                $('#o-modal-duedate').html(e.data('orderinfo').due_date);
                $('#o-modal-estinvoice').html(e.data('orderinfo').total_amount);
                $('#o-modal-dateinvoice').html(e.data('orderinfo').created_at);
                $('#o-modal-locpayment').html(e.data('orderinfo').total_amount);
                $('#o-modal-discount').html( ((e.data('orderinfo').promo_desc_val * 100)/e.data('orderinfo').amount) + '<span>%</span>');
                $('#o-modal-discount-amount').html((e.data('orderinfo').amount - e.data('orderinfo').total_amount).toFixed(2) + '<span>SAR</span>');

                if(e.data('orderinfo').rejection_reason != null){
                    $('#reject-dv').show();
                    $('#o-modal-rejection-reason').html(e.data('orderinfo').rejection_reason);
                }else{
                    $('#reject-dv').hide();
                    $('#o-modal-rejection-reason').html('');
                }

                ///// Move to status modal/////
                var updateStatusBaseUrl = "<?php echo url('admin/orders/updateStatus') ?>/" + e.data('orderinfo').id ;

                var prev_status_id = e.data('orderinfo').status_id - 1 ;
                if(prev_status_id < 4){
                    prev_status_id = 1 ;
                }


                $(".modal-change-status").addClass("hide");
                if(prev_status_id == 1 && e.data('orderinfo').technician_id == 0){
                    $('.change-status').hide();
                }else{
                    $('.change-status').show();
                }

                $("#o-modal-on-recived-st").attr("href",  updateStatusBaseUrl + "/2") ;
                $("#o-modal-on-prossess-st").attr("href",  updateStatusBaseUrl + "/4") ;
                $("#o-modal-on-completed-st").attr("href",  updateStatusBaseUrl + "/5") ;
                $("#o-modal-on-deliverd-st").attr("href",  updateStatusBaseUrl + "/6") ;
                // $("#o-modal-on-approved-st").attr("href",  updateStatusBaseUrl + "/7") ;
                $("#o-modal-to-prev-st").attr("href",  updateStatusBaseUrl + "/" + prev_status_id) ;
                //hide prev like if Recived By Lab
                if(e.data('orderinfo').status_id < 4){      //if firt column
                    $("#o-modal-to-prev-st").hide();

                    //$('#o-modal-techname').hide();
                    $('.select-selected').show();
                }else{
                    $("#o-modal-to-prev-st").show();
                    
                    //$('#o-modal-techname').show();
                    $('.select-selected').hide();
                }
                /////////////////////////////////
                
                var str_order_nu = $('.modal-order-info .modal-header').html();
                var baseURL = "{{url('uploads/orders')}}" ;
                $("#o-modal-orderNu").attr("onclick","window.open('"+baseURL+"/"+e.data('orderinfo').id+"/order_info_"+e.data('orderinfo').id+".pdf')");  

                getOrderLogs(); 
                getChatHistory(e.data('orderinfo').profile_id, e.data('orderinfo').technician_id); 
                //$('#logs-list').html($('#orderLogs' + e.data('orderinfo').id).html()) ;
        });

        $('.view-logs').click(function(){
            $('.modal-logs').toggleClass("hide").toggleClass("animated").toggleClass("zoomIn");
        });

        $('.modal-logs .close').click(function(){
            $('.modal-logs').toggleClass("hide");
        });

        function getOrderLogs(){
            var orderID = actvOrderID ;

            ///show loading///
            $('#logs-list .chat-body').html($('#loading-dv').html()) ;
            //////////

            $.ajax({
                type:'POST',
                url:'{{url("admin/orders/orderLogs")}}',
                data:{
                    'orderID':orderID,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(res){
                    var logsHtml = "" ;
                    var arrLogs = $.parseJSON(res);
                    if(arrLogs.length >= 1){
                        $.each(arrLogs, function (k,log) {
                                var rejectReason = "" ;
                            if(log["action"] == 'Rejected'){
                                rejectReason = "<p>Reason : "+log.extra_info+"\n\
                                    </p>" ;
                            }
                            logsHtml =  logsHtml + '<div class="chat-content">\n\
                                                <span class="from-name">Action : '+log["action"]+'</span>\n\
                                                '+ rejectReason +'\n\
                                                <p>By : '+log.by+'\n\
                                                </p>\n\
                                                <h6>At : '+log.at+'</h6>\n\
                                            </div>';
                        });
                        $('#logs-list .chat-body').html(logsHtml) ;
                    }else{
                        ///show no logs///
                        $('#logs-list .chat-body').html($('#no-logs-dv').html()) ;
                        //////////
                    }                    
                },
                error: function(data){
                    ///show no logs///
                    $('#logs-list .chat-body').html($('#no-logs-dv').html()) ;
                    //////////
                
                    // var errors = data.responseJSON;
                    // console.log("ERR ::: ---> " + errors);
                }
            });
        }

        function getChatHistory(profileID, TechID){
            var orderID = actvOrderID ;

            ///show loading///
            $('#chats-list').html($('#loading-dv').html()) ;
            //////////
            $.ajax({
                type:'POST',
                url:'{{url("admin/orders/chatHistory")}}',
                data:{
                    'orderID':orderID, 
                    'profileID':profileID,
                    'TechID':TechID,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(res){
                    var chatHtml = "" ;
                    var arrMsgs = $.parseJSON(res);
                    // console.log(res);
                    if(arrMsgs.length >= 1){
                        $.each(arrMsgs, function (k,msg) {
                            var showInLeft = '';
                            if(k == 0){
                                fromUser = msg.from ;
                            }
                            if(msg.from == fromUser){
                                showInLeft = ' chat-left';
                            }
                            var msg_txt = msg.body ;
                            if(msg.type != 1){
                                msg_txt =  '<a href="'  + msg.media_url + '" target="_blank">'+$('#default-img-dv').html()+'</a>';
                            }

                            // invoice.png
                            chatHtml =  chatHtml + '<div class="chat'+showInLeft+'">\n\
                                                        <div class="chat-body">\n\
                                                            <div class="chat-content">\n\
                                                                <span class="from-name">'+msg.from_name+'</span>\n\
                                                                <p>'+msg_txt+'</p>\n\
                                                                <h6>'+msg.created_at+'</h6>\n\
                                                            </div>\n\
                                                        </div>\n\
                                                    </div>';
                        });  
                        $('#chats-list').html(chatHtml) ;
                    }else{
                        ///show no chats///
                        $('#chats-list').html($('#no-messages-dv').html()) ;
                        //////////
                    }           

                    
                },
                error: function(data){
                     ///show no chats///
                    $('#chats-list').html($('#no-messages-dv').html()) ;
                    //////////
                   
                    // var errors = data.responseJSON;
                    // console.log("ERR ::: ---> " + errors);
                }
            });
        }

        $("#e4").on('change', function() { 
            var sortFilterParams = collectSortFilterParams();
            document.location.href = '{{url("admin/orders")}}' + sortFilterParams;
        });

        $('.order-sort-filter-btn').click(function(){
            var sortFilterParams = collectSortFilterParams();
            // alert('{{url("admin/orders")}}' + sortFilterParams);
            
            document.location.href = '{{url("admin/orders")}}' + sortFilterParams;

        });

        $('#export-excel').click(function(){
            var sortFilterParams = collectSortFilterParams();
            if(sortFilterParams != ''){
                document.location.href = '{{url("admin/orders")}}' + sortFilterParams + '&export=yes';
            }else{
                document.location.href = '{{url("admin/orders")}}' + '?export=yes';
            }
        });

        function collectSortFilterParams(){
            ////sort////
            var sortVal =  $("input[name='sort_by']:checked").val();
            var sortParam = sortVal != null ? "s=" + sortVal : "";
            /////////////

            /////dent////
            var dents = [];
            $.each($("input[name='filter-dents']:checked"), function(){
                dents.push($(this).val());
            });
            var dentParam = dents.length > 0 ? "d=" + dents.join(",") : "";
            /////////////

            /////lab////
            var labs = [];
            $.each($("input[name='filter-labs']:checked"), function(){
                labs.push($(this).val());
            });
            var labParam = labs.length > 0 ? "l=" + labs.join(",") : "";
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
           
            var finalParams = "";
            if(sortParam != ""){
                finalParams += (sortParam + "&") ;
            }
            if(dentParam != ""){
                finalParams += (dentParam + "&") ;
            }
            if(labParam != ""){
                finalParams += (labParam + "&") ;
            }
            if(dateRangeParam != ""){
                finalParams += (dateRangeParam + "&") ;
            }


            finalParams = finalParams.replace(/&\s*$/, "");     //remove the last (&)
            return finalParams != "" ? "?" + finalParams : "" ;
        }

        // $("#o-modal-orderNu").click(function(){
            
           
        // });
        
       

        
    });
</script>

@endpush



@endsection