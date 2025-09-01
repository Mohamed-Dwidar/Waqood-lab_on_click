@extends('lab.layouts.main')

@section('content')


<div class="app-content content content-orders content-invoice">
    <div class="content-wrapper background-container">
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-12 ">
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
                            <a class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">Status</a>
                            <div class="dropdown-menu arrow dropdown-status">
                                <input type="hidden" id="fltr_status_val" value="@if(app('request')->input('st')
                                != null){{app('request')->input('st')}}@endif" />
                                <button class="dropdown-item filter-status" type="button" data-stid="0">All</button>
                                <button class="dropdown-item filter-status" type="button" data-stid="2">Paid</button>
                                <button class="dropdown-item filter-status" type="button" data-stid="1">Unpaid</button>
                            </div>

                            <a data-toggle="modal" data-target="#sort-by">
                                <img src="{{ asset('app-assets/images/icons/sort.png') }}">
                            </a>

                            <a id="export-excel" style="margin-left:5px">
                                <img class="small" src="{{ asset('app-assets/images/icons/excel.png') }}">
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="content-body">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-9">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0 table-invoice">
                            <thead>
                                <tr>
                                    {{-- <th width="0"></th> --}}
                                    <th>Invoice N.</th>
                                    <th>Invoice Date</th>
                                    <th width="90%">Dentist Name</th>
                                    <th width="20%">Payment Date</th>
                                    <th width="20%">Amount</th>
                                    <th width="20%">Settlement Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($invoices))
                                @foreach ($invoices as $invoice)
                                @php
                                $invoice->inv_date = date("d-m-Y",strtotime($invoice->created_at));
                                @endphp

                            <tbody id="inv-items-val-{{$invoice->order->id}}" style="display:none">
                                @if(!empty($invoice->order->orderServices))
                                @foreach ($invoice->order->orderServices as $orderService)
                                @php
                                $arr_categories_options = json_decode($orderService->categories_options,true);
                                $arr_options_prices = json_decode($orderService->options_prices,true);
                                // print_r($arr_options_prices);
                                // exit;
                                @endphp

                                @if($orderService->service_id == 1) {{-- Diagnostic --}}
                                @foreach ($arr_categories_options as $category_id => $options)
                                @if($category_id == 1) {{-- Diagnostic/Study Model --}}
                                @foreach ($options as $option)
                                <tr>
                                    <th scope="row">&nbsp;</th>
                                    <td>
                                        {{$orderService->serviceInfo->name}} -
                                        {{App\ServiceCategory::where('id', $category_id)->first()['name']}}
                                        <p class="des">
                                            {{App\ServiceOption::where('id', $option)->first()['name']}}
                                        </p>
                                    </td>
                                    {{-- <td>SAR 800.00</td>
                                                <td>1.00</td> --}}
                                    <td>
                                        @if(!empty($arr_options_prices))
                                        @foreach ($arr_options_prices as $arr_prices)
                                        @if($arr_prices['id'] == $option)
                                        SAR {{$arr_prices['price']}}
                                        @endif
                                        @endforeach
                                        @endif

                                        {{-- SAR 800.00 --}}
                                    </td>
                                </tr>
                                @endforeach

                                @elseif($category_id == 2) {{-- Diagnostic/WaxUp --}}
                                <tr>
                                    <th scope="row">&nbsp;</th>
                                    <td>
                                        {{$orderService->serviceInfo->name}} -
                                        {{App\ServiceCategory::where('id', $category_id)->first()['name']}}
                                        <p class="des">
                                            Teeth :
                                            {{implode(' | ',$options['teeth'])}}
                                        </p>
                                    </td>
                                    {{-- <td>SAR 800.00</td>
                                                    <td>1.00</td> --}}
                                    <td>
                                        @if(!empty($arr_options_prices))
                                        @foreach ($arr_options_prices as $arr_prices)
                                        @if($arr_prices['id'] == 3)
                                        SAR {{$arr_prices['price']}}
                                        @endif
                                        @endforeach
                                        @endif
                                        {{-- SAR 800.00 --}}
                                    </td>
                                </tr>
                                @endif
                                @endforeach

                                @elseif($orderService->service_id == 2) {{-- Crown --}}
                                @php
                                $arr_crown_restoration =
                                ["3"=>"Crown","4"=>"Endo Crown","5"=>"Veneer","6"=>"Inlay","7"=>"Onlay","8"=>"Maryland
                                Bridge","9"=>"Cast Post & Core"] ;
                                @endphp
                                @foreach ($arr_categories_options['teeth'] as $tooth => $options)
                                <tr>
                                    <th scope="row">{{$tooth}}</th>
                                    <td>
                                        {{$orderService->serviceInfo->name}}
                                        <p class="des">
                                            Type of restoration :
                                            {{$arr_crown_restoration[$options['crown_restoration_option']]}}
                                            <br />
                                            Material:
                                            {{App\ServiceOption::where('id', $options['crown_material_option'])->first()['name']}}
                                            <br />

                                            @if(array_key_exists('crown_shade_color_value',$options))
                                            Shade Color :
                                            {{$options['crown_shade_color_value']}}
                                            <br />
                                            @endif

                                            @if(array_key_exists('crown_margin_design_option',$options))
                                            Margin Design :
                                            {{$options['crown_margin_design_option']}}
                                            <br />
                                            @endif
                                        </p>
                                    </td>
                                    {{-- <td>SAR 800.00</td>
                                                <td>1.00</td> --}}
                                    <td>
                                        @if(!empty($arr_options_prices))
                                        @foreach ($arr_options_prices as $arr_prices)
                                        @if($arr_prices['id'] == $options['crown_material_option'])
                                        SAR {{$arr_prices['price']}}
                                        @break
                                        @endif
                                        @endforeach
                                        @endif
                                    </td>
                                </tr>
                                @endforeach

                                @elseif($orderService->service_id == 3) {{-- Brigde --}}
                                @php
                                // print_r($arr_categories_options);
                                // exit;
                                $arr_bridge_restoration = ["10"=>"Bridge Abutments", "11"=>"Bridge Pontic"] ;
                                @endphp
                                @foreach ($arr_categories_options['teeth'] as $tooth => $options)
                                <tr>
                                    <th scope="row">{{$tooth}}</th>
                                    <td>
                                        {{$orderService->serviceInfo->name}} [Pontic
                                        {{$options['pontic']}}]
                                        <p class="des">
                                            Type of restoration :
                                            {{$arr_bridge_restoration[$options['bridge_restoration_option']]}}
                                            <br />
                                            Material:
                                            {{App\ServiceOption::where('id', $options['bridge_material_option'])->first()['name']}}
                                            <br />

                                            @if(array_key_exists('bridge_shade_color_value',$options))
                                            Shade Color :
                                            {{$options['bridge_shade_color_value']}}
                                            <br />
                                            @endif

                                            @if(array_key_exists('bridge_margin_design_option',$options))
                                            Margin Design :
                                            {{$options['bridge_margin_design_option']}}
                                            <br />
                                            @endif


                                        </p>
                                    </td>
                                    {{-- <td>SAR 800.00</td>
                                                <td>1.00</td> --}}
                                    <td>
                                        @if(!empty($arr_options_prices))
                                        @foreach ($arr_options_prices as $arr_prices)
                                        @if($arr_prices['id'] == $options['bridge_material_option'])
                                        SAR {{$arr_prices['price']}}
                                        @break
                                        @endif
                                        @endforeach
                                        @endif
                                    </td>
                                </tr>
                                @endforeach

                                @elseif($orderService->service_id == 4) {{-- Denture --}}
                                @php
                                // print_r($arr_categories_options);
                                // exit;
                                @endphp

                                @foreach ($arr_categories_options as $tooth => $options)

                                @if($tooth == 'complete') {{-- Complete --}}
                                <tr>
                                    <th scope="row">&nbsp;</th>
                                    <td>
                                        {{$orderService->serviceInfo->name}} - [Complete]
                                        @if(array_key_exists('maxillary',$options) && $options['maxillary'] ==1)
                                        [Maxillary] @endif
                                        @if(array_key_exists('mandibular',$options) && $options['mandibular'] ==1)
                                        [Mandibular] @endif

                                        <p class="des">
                                            @if(!empty($options['denture_complete_arch_option']))
                                            Arch
                                            @php
                                            $arr_complete_arch_names = [] ;
                                            @endphp
                                            @foreach ($options['denture_complete_arch_option'] as $arch_option_id)
                                            @php
                                            $arr_complete_arch_names[] = App\ServiceOption::where('id',
                                            $arch_option_id)->first()['name'] ;
                                            @endphp
                                            @endforeach
                                            [ {{implode(' | ',$arr_complete_arch_names)}} ]
                                            <br />
                                            @endif

                                            @if(!empty($options['denture_complete_order_option']))
                                            Order
                                            [ {{implode(' | ',$options['denture_complete_order_option'])}} ]
                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_complete_night_teeth_material_option',$options))
                                            Teeth material
                                            [{{$options['denture_complete_night_teeth_material_option']}}]
                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_complete_anterior_teeth_value',$options))
                                            Anterior teeth
                                            [{{$options['denture_complete_anterior_teeth_value']}}]
                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_complete_posterior_teeth_material_option',$options))
                                            Posterior teeth
                                            <br />
                                            [{{$options['denture_complete_posterior_teeth_material_option']}}]
                                            @endif
                                        </p>

                                    </td>
                                    {{-- <td>SAR 800.00</td>
                                                    <td>1.00</td> --}}
                                    <td>
                                        @php
                                        $comp_price = 0 ;
                                        @endphp
                                        @if(!empty($arr_options_prices))
                                        @foreach ($arr_options_prices as $arr_prices)
                                        @if(in_array($arr_prices['id'],$options['denture_complete_arch_option']))
                                        @php
                                        $comp_price += $arr_prices['price'] ;
                                        @endphp
                                        @endif
                                        @endforeach
                                        @endif
                                        SAR {{$comp_price}}
                                    </td>
                                </tr>
                                @else {{-- Partial --}}

                                <tr>
                                    <th scope="row">{{$tooth}}</th>
                                    <td>
                                        {{$orderService->serviceInfo->name}} - [Partial]
                                        <p class="des">

                                            @if(array_key_exists('denture_partial_arch_option',$options) &&
                                            !empty($options['denture_partial_arch_option']))
                                            Arch
                                            [ {{implode(' | ',$options['denture_partial_arch_option'])}} ]
                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_partial_order_option',$options) &&
                                            !empty($options['denture_partial_order_option']))
                                            Order
                                            [ {{implode(' | ', array_unique($options['denture_partial_order_option']))}}
                                            ]
                                            <br />
                                            @endif


                                            @if(array_key_exists('denture_partial_teeth_material_option',$options))
                                            Teeth Material
                                            [ {{$options['denture_partial_teeth_material_option']}} ]
                                            &nbsp; &nbsp;
                                            @endif

                                            @if(array_key_exists('denture_partial_anterior_teeth_value',$options))
                                            Anterior teeth
                                            [ {{$options['denture_partial_anterior_teeth_value']}} ]
                                            &nbsp; &nbsp;
                                            @endif

                                            @if(array_key_exists('denture_partial_posterior_teeth_material_option',$options))
                                            Posterior teeth
                                            [ {{$options['denture_partial_posterior_teeth_material_option']}} ]
                                            &nbsp; &nbsp;
                                            @endif

                                            <br />


                                            @if(array_key_exists('denture_partial_base_material_option',$options))
                                            Denture Base Material
                                            [
                                            {{App\ServiceOption::where('id', $options['denture_partial_base_material_option'])->first()['name']}}
                                            ]
                                            &nbsp; &nbsp;
                                            @endif
                                            <br />

                                            @if(array_key_exists('denture_partial_upper_connector_component_design_option',$options))
                                            Upper Major connector
                                            [ {{$options['denture_partial_upper_connector_component_design_option']}} ]
                                            &nbsp; &nbsp;
                                            @endif

                                            @if(array_key_exists('denture_partial_seat_component_design_option',$options))
                                            Rest seat
                                            [ {{$options['denture_partial_seat_component_design_option']}} ]
                                            &nbsp; &nbsp;
                                            @endif

                                            @if(array_key_exists('denture_partial_lower_connector_component_design_option',$options))
                                            Lower Major connector
                                            [ {{$options['denture_partial_lower_connector_component_design_option']}} ]
                                            &nbsp; &nbsp;
                                            @endif
                                            <br />


                                        </p>
                                    </td>
                                    {{-- <td>SAR 800.00</td>
                                                    <td>1.00</td> --}}
                                    <td>
                                        @if(!empty($arr_options_prices))
                                        @foreach ($arr_options_prices as $arr_prices)
                                        @if($arr_prices['id'] == $options['denture_partial_base_material_option'])
                                        SAR {{$arr_prices['price']}}
                                        @break
                                        @endif
                                        @endforeach
                                        @endif
                                    </td>
                                </tr>
                                @endif

                                @endforeach

                                @elseif($orderService->service_id == 5) {{-- Additional --}}

                                @foreach ($arr_categories_options as $cat_name => $options)
                                <tr>
                                    <th scope="row">&nbsp;</th>

                                    <td>
                                        {{$cat_name}}
                                        <p class="des">
                                            @if(array_key_exists('option',$options) && !empty($options['option']))
                                            @php
                                            $arr_options = [] ;
                                            @endphp

                                            @foreach ($options['option'] as $option_id)
                                            @php
                                            $arr_options[] = App\ServiceOption::where('id',
                                            $option_id)->first()['name'] ;
                                            @endphp
                                            @endforeach
                                            {{implode(' | ',$arr_options)}}
                                            <br />
                                            @endif

                                            @if(array_key_exists('material',$options) && !empty($options['material']))
                                            {{$options['material'][0]}}
                                            @endif
                                        </p>

                                    </td>
                                    {{-- <td>SAR 800.00</td>
                                        <td>1.00</td> --}}
                                    <td>
                                        @php
                                        $comp_price = 0 ;
                                        @endphp
                                        @if(!empty($arr_options_prices))
                                        @foreach ($arr_options_prices as $arr_prices)
                                        @if(in_array($arr_prices['id'],$options['option']))
                                        @php
                                        $comp_price += $arr_prices['price'] ;
                                        @endphp
                                        @endif
                                        @endforeach
                                        @endif
                                        SAR {{$comp_price}}
                                    </td>
                                </tr>
                                @endforeach
                                @endif

                                @endforeach
                                @endif
                            </tbody>


                            <tr>
                                {{-- <th>
                                    <fieldset class="right-checkbox">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" name="customCheckRight"
                                                id="customCheckRight1">
                                            <label class="custom-control-label w-100" for="customCheckRight1"></label>
                                        </div>
                                    </fieldset>
                                </th> --}}
                                <td class="show-inv-info" data-toggle="modal" data-target="#invoice"
                                    data-invinfo="{{json_encode($invoice)}}"
                                    data-orderinfo="{{json_encode($invoice->order)}}"
                                    data-labinfo="{{json_encode($invoice->order->lab)}}"
                                    data-dentinfo="{{json_encode($invoice->order->dentist)}}"
                                    data-labuserinfo="{{json_encode($invoice->order->lab->user)}}">
                                    #{{$invoice->order->order_nu}}</td>
                                <td>{{date("d-m-Y",strtotime($invoice->created_at))}}</td>
                                <td>{{$invoice->order->dentist->first_name . ' ' . $invoice->order->dentist->last_name}}
                                </td>
                                <td>
                                    @if($invoice->invoice_status_id == 1) --- @else
                                    {{date("d-m-Y",strtotime($invoice->pay_date))}} @endif
                                </td>
                                <td>{{$invoice->total_amount}}<small>SAR</small></td>
                                <td>{{$invoice->net_amount}}<small>SAR</small></td>
                                <td class="status">@if($invoice->invoice_status_id == 1) {{'Unpaid'}} @else
                                    {{'Paid'}} @endif
                                </td>
                            </tr>
                            @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-3">
                    <div class="summary-table">
                        <div>
                            <h3>Pending Invoices</h3>
                            <p>{{$invoices->where('invoice_status_id',1)->count()}}<span>invoices</span></p>
                        </div>
                        <div>
                            <h3>Settled Invoices</h3>
                            <p>{{$invoices->where('invoice_status_id',2)->count()}}<span>invoices</span></p>
                        </div>
                        <hr>
                        <div>
                            <h3>Total Settled Amount</h3>
                            <p>{{$invoices->sum('net_amount')}}<span>SAR</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>






@push('scripts')

<script>
    $(document).ready(function () {
        $("#e4").on('change', function() { 
            var sortFilterParams = collectSortFilterParams();
            document.location.href = '{{url("lab/invoices")}}' + sortFilterParams;
        });

        $('.filter-status').click(function(event){
            event.preventDefault();
            var e = $(this);
            $('#fltr_status_val').val(e.data('stid'));

            var sortFilterParams = collectSortFilterParams();
            document.location.href = '{{url("lab/invoices")}}' + sortFilterParams;
        });

        $('.order-sort-filter-btn').click(function(){
            var sortFilterParams = collectSortFilterParams();
            // alert('{{url("lab/invoices")}}' + sortFilterParams);
            document.location.href = '{{url("lab/invoices")}}' + sortFilterParams;
        });

        $('#export-excel').click(function(){
            var sortFilterParams = collectSortFilterParams();
            // alert('{{url("lab/invoices")}}' + sortFilterParams);
            if(sortFilterParams != ''){
                document.location.href = '{{url("lab/invoices")}}' + sortFilterParams + '&export=yes';
            }else{
                document.location.href = '{{url("lab/invoices")}}' + '?export=yes';
            }

        }); 

        function collectSortFilterParams(){
            ////sort////
            var sortVal =  $("input[name='sort_by']:checked").val();
            var sortParam = sortVal != null ? "s=" + sortVal : "";
            //////////

            /////dent////
            var dents = [];
            $.each($("input[name='filter-dents']:checked"), function(){
                dents.push($(this).val());
            });
            var dentParam = dents.length > 0 ? "d=" + dents.join(",") : "";
            /////////////

            ////Status////
            var statustVal =  $("#fltr_status_val").val();
            var statusParam = statustVal != 0 ? "st=" + statustVal : "";
            //////////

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
            if(statusParam != ""){
                finalParams += (statusParam + "&") ;
            }
            if(dateRangeParam != ""){
                finalParams += (dateRangeParam + "&") ;
            }

            finalParams = finalParams.replace(/&\s*$/, "");     //remove the last (&)
            return finalParams != "" ? "?" + finalParams : "" ;
        }

        $('.show-inv-info').click(function(event){
                event.preventDefault();
                var e = $(this);
            // alert(e.data('orderinfo').order_nu);
                $('#invoice #orderNu').html('#' + e.data('orderinfo').order_nu);
                $('#invoice #labName').html(e.data('labinfo').first_name + ' ' + e.data('labinfo').last_name);
                $('#invoice #labAddress').html(e.data('labinfo').address);
                $('#invoice #invDate').html(e.data('invinfo').inv_date);
                $('#invoice #dentName').html(e.data('dentinfo').first_name + ' ' + e.data('dentinfo').last_name);
                $('#invoice #patientName').html(e.data('orderinfo').patient_f_name + ' ' + e.data('orderinfo').patient_l_name);
                $('#invoice #orderNu').html('#' + e.data('orderinfo').order_nu);
                // $('#invoice #invTerms').html(e.data('invinfo').terms);

                $('#invoice #labName').html(e.data('labinfo').first_name + ' ' + e.data('labinfo').last_name);
                $('#invoice #labMob').html(e.data('labuserinfo').mobile);

                $('#invoice #orderSubTotal').html(e.data('orderinfo').amount + ' <span>SAR</span>');
                $('#invoice #ordertax').html(e.data('orderinfo').tax + ' <span>SAR</span>');
                var dis_perc = (e.data('orderinfo').promo_desc_val * 100) / e.data('orderinfo').amount ;
                $('#invoice #orderdisc').html('-' +  (e.data('orderinfo').amount * dis_perc / 100).toFixed(2) + '<span>SAR</span> (' + dis_perc + '<span>%</span>)');
                $('#invoice #orderTotalAmount').html('SAR ' + e.data('orderinfo').total_amount);

                $('#invoice #inv-items').html($('#inv-items-val-' + e.data('orderinfo').id).html());

                var str_download_btn_dv = $('#invoice-template .download-btn-dv').html();
                var baseURL = "{{url('uploads/orders')}}" ;
                $("#invoice-template .download-btn-dv .btn").attr("onclick","window.open('"+baseURL+"/"+e.data('orderinfo').id+"/order_invoice_"+e.data('orderinfo').id+".pdf')");   
        });
    });

    
</script>

@endpush



@endsection