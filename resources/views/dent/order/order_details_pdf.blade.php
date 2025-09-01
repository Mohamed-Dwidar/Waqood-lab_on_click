<html>

<head>
    <style type="text/css" media="all">
        .clearfix:after {
            content: "";
            display: table;
            clear: both;
        }

        a {
            color: #5D6975;
            text-decoration: underline;
        }

        body {
            position: relative;
            width: 18.5cm;
            height: 29.7cm;
            /* margin: 0 auto; */
            color: #0b313b;
            background: #FFFFFF;
            font-size: 12px;
            font-family: Arial;
            padding: 0;
            margin: 0;
        }

        header {
            padding: 10px 0;
            margin-bottom: 30px;
        }

        h1 {
            font-size: 25px;
            line-height: 1.4em;
            font-weight: bold;
            text-align: left;
            margin: 0;
            /* page-break-before: always;
            break-before: always; */
        }

        footer {
            color: #5D6975;
            width: 100%;
            height: 30px;
            position: absolute;
            bottom: 0;
            border-top: 1px solid #C1CED9;
            padding: 8px 0;
            text-align: center;
        }

        .full {
            padding: 5px 0;
        }


        .order {}

        .order label {
            text-align: left;
            /* width: 150px; */
            margin-right: 10px;
            font-size: 15px;
        }

        .order span {
            text-align: left;
            font-weight: bold;
            /* margin-right: 10px; */
            /* display: inline-block; */
            font-size: 14px;
        }

        #company {
            float: left;
            text-align: left;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: 20px;
        }

        table tr:nth-child(2n-1) td {
            background: #F5F5F5;
        }

        table th,
        table td {
            text-align: left;
        }

        table th {
            padding: 5px 20px;
            border-bottom: 1px solid #C1CED9;
            white-space: nowrap;
            font-weight: bold;
        }

        table .service,
        table .desc {
            text-align: left;
        }

        table td {
            padding: 20px 10px;
            text-align: left;
        }

        table td.service,
        table td.desc {
            vertical-align: top;
        }

        table td.unit,
        table td.qty,
        table td.total {
            font-size: 1.2em;
        }

        table td.grand {
            border-top: 1px solid #5D6975;
            ;
        }

        .order .half {
            padding: 7px 0;
        }

        table#service_list td span {
            font-size: 12px;
            color: #6b7375;
        }
    </style>
</head>

<body>
    <header>
        <h1>ORDER DETAILS</h1>
    </header>

    <div class="full order">

        <table>
            <tr style="">
                <td style="background: #FFFFFF;width:50%;border-bottom: 2px solid #f0f0f0;">
                    <div class="half">
                        <label>Order Number</label>
                        <span>#{{$order->order_nu}}</span>
                    </div>

                    <div class="half">
                        <label>Dentist Name</label>
                        <span>{{$order->dentist->first_name}} {{$order->dentist->last_name}}</span>
                    </div>

                    <div class="half">
                        <label>Date of <br />Submission</label>
                        <span>{{date("d/m/Y",strtotime($order->created_at))}}</span>
                    </div>
                </td>
                <td style="background: #FFFFFF;width:50%;border-bottom: 2px solid #f0f0f0;">
                    <div class="half">
                        <label>Lab Name</label>
                        <span>{{$order->Lab->name}}</span>
                    </div>


                    <div class="half">
                        <label>Phone</label>
                        <span>{{$order->Dentist->User->mobile}}</span>
                    </div>


                    <div class="half">
                        <label>Location</label>
                        <span>{{$order->Lab->address}}</span>
                    </div>

                </td>
            </tr>
            <tr>
                <td style="background: #FFFFFF;width:50%" colspan="2">
                    <div class="half">
                        <label>Technican Name</label>
                        <span>
                            @php
                            echo (!empty($order->Technician)) ? $order->Technician->full_name : 'Not Assigned'
                            @endphp
                        </span>
                    </div>

                    <div class="half">
                        <label>Due Date</label>
                        <span>{{date("d/m/Y",strtotime($order->due_date))}}</span>
                    </div>
                </td>
            </tr>
        </table>
    </div>


    <div style="padding:20px 0">
        <table id="service_list">
            <thead>
                <tr>
                    <th class="service">Chart</th>
                    <th class="desc">Type</th>
                    <th style="text-align:center">Tooth #</th>
                    <th>Item</th>
                    <th>&nbsp;</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($order->orderServices as $orderService)


                @php
                $arr_categories_options = json_decode($orderService->categories_options, true);
                // print_r($arr_categories_options);
                @endphp

                @if($orderService->service_id == 1)
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        {{$orderService->serviceInfo->name}}
                    </td>
                    <td></td>
                    <td colspan="2" style="text-align:left">
                        <b>Enclosed with</b>
                        <br />
                        &nbsp;&nbsp; <u>Impressions</u> : @if(!empty($orderService->impressions)) {!! str_replace(',','
                        | ' , $orderService->impressions) !!} @else --- @endif
                        <br />
                        &nbsp;&nbsp; <u>Study Models</u> : @if(!empty($orderService->study_models)) {!!
                        str_replace(',',' | ' , $orderService->study_models) !!} @else --- @endif
                        <br />
                        &nbsp;&nbsp; <u>Have Bite</u> : @if($orderService->have_bite == 1) Yes @else No @endif
                        @if(!empty($orderService->other_info))
                        <br />
                        &nbsp;&nbsp; <u>Other</u> : {{$orderService->other_info}}
                        @endif

                        <br /><br />
                        <b>Further</b>
                        <br />
                        &nbsp;&nbsp; @if(!empty($orderService->further)) {{$orderService->further}} @else --- @endif

                        <br /><br />
                        <b>Attachments</b>
                        <br />
                        @if(count($orderService->serviceFiles) < 1)
                        &nbsp;&nbsp;  ---
                        @else
                        @foreach ($orderService->serviceFiles as $fil)
                        &nbsp;&nbsp;  - <a href="{{ url('/uploads/orders/'.$order->id.'/s1/'.$fil->file) }}"
                            target="_blank">{{$fil->file}}</a>
                        <br />
                        @endforeach
                        @endif
                    </td>
                </tr>
                @foreach ($arr_categories_options as $category_id => $options)
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        {{$orderService->serviceInfo->name}}
                    </td>
                    <td style="text-align:center">
                        @if($category_id == 1)
                        @php
                        $arr_diag_opts = [];
                        @endphp
                        @foreach ($options as $option)
                        @php
                        $arr_diag_opts[] = App\ServiceOption::where('id', $option)->first()['name'] ;
                        @endphp
                        @endforeach

                        {!! implode(' <br /> ',$arr_diag_opts); !!}
                        @endif

                        @if($category_id == 2)
                        {!! implode(' , ',$options['teeth']); !!}
                        @endif
                    </td>
                    <td>
                        {{App\ServiceCategory::where('id', $category_id)->first()['name']}}
                    </td>
                    <td>___</td>
                </tr>
                @endforeach





                @elseif($orderService->service_id == 2)
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        {{$orderService->serviceInfo->name}}
                    </td>
                    <td></td>
                    <td colspan="2" style="text-align:left">
                        <b>Enclosed with</b>
                        <br />
                        &nbsp;&nbsp; <u>Impressions</u> : @if(!empty($orderService->impressions)) {!! str_replace(',','
                        | ' , $orderService->impressions) !!} @else --- @endif
                        <br />
                        &nbsp;&nbsp; <u>Study Models</u> : @if(!empty($orderService->study_models)) {!!
                        str_replace(',',' | ' , $orderService->study_models) !!} @else --- @endif
                        <br />
                        &nbsp;&nbsp; <u>Have Bite</u> : @if($orderService->have_bite == 1) Yes @else No @endif
                        @if(!empty($orderService->other_info))
                        <br />
                        &nbsp;&nbsp; <u>Other</u> : {{$orderService->other_info}}
                        @endif

                        <br /><br />
                        <b>Further</b>
                        <br />
                        &nbsp;&nbsp; @if(!empty($orderService->further)) {{$orderService->further}} @else --- @endif

                        <br /><br />
                        <b>Attachments</b>
                        <br />
                        @if(count($orderService->serviceFiles) < 1)
                        &nbsp;&nbsp;  ---
                        @else
                        @foreach ($orderService->serviceFiles as $fil)
                        &nbsp;&nbsp;  - <a href="{{ url('/uploads/orders/'.$order->id.'/s2/'.$fil->file) }}"
                            target="_blank">{{$fil->file}}</a>
                        <br />
                        @endforeach
                        @endif
                    </td>
                </tr>
                @php
                $arr_crown_restoration =
                \App\ServiceCategory::where('service_id',2)->get()->pluck('name','id')->toArray();
                @endphp
                @foreach ($arr_categories_options['teeth'] as $tooth => $options)
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        {{$orderService->serviceInfo->name}}
                    </td>
                    <td style="text-align:center">
                        {{$tooth}}
                    </td>
                    <td>
                        Type of restoration :
                        <span>{{$arr_crown_restoration[$options['crown_restoration_option']]}}</span>
                        <br />
                        Material:
                        <span>{{App\ServiceOption::where('id', $options['crown_material_option'])->first()['name']}}</span>
                        <br />

                        @if(array_key_exists('crown_shade_color_value',$options))
                        Shade Color :
                        <span>{{$options['crown_shade_color_value']}}</span>
                        <br />
                        @endif

                        @if(array_key_exists('crown_margin_design_option',$options))
                        Margin Design :
                        <span>{{$options['crown_margin_design_option']}}</span>
                        <br />
                        @endif
                    </td>
                    <td>___</td>
                </tr>
                @endforeach





                @elseif($orderService->service_id == 3)
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        {{$orderService->serviceInfo->name}}
                    </td>
                    <td></td>
                    <td colspan="2" style="text-align:left">
                        <b>Enclosed with</b>
                        <br />
                        &nbsp;&nbsp; <u>Impressions</u> : @if(!empty($orderService->impressions)) {!! str_replace(',','
                        | ' , $orderService->impressions) !!} @else --- @endif
                        <br />
                        &nbsp;&nbsp; <u>Study Models</u> : @if(!empty($orderService->study_models)) {!!
                        str_replace(',',' | ' , $orderService->study_models) !!} @else --- @endif
                        <br />
                        &nbsp;&nbsp; <u>Have Bite</u> : @if($orderService->have_bite == 1) Yes @else No @endif
                        @if(!empty($orderService->other_info))
                        <br />
                        &nbsp;&nbsp; <u>Other</u> : {{$orderService->other_info}}
                        @endif

                        <br /><br />
                        <b>Further</b>
                        <br />
                        &nbsp;&nbsp; @if(!empty($orderService->further)) {{$orderService->further}} @else --- @endif

                        <br /><br />
                        <b>Attachments</b>
                        <br />
                        @if(count($orderService->serviceFiles) < 1)
                        &nbsp;&nbsp;  ---
                        @else
                        @foreach ($orderService->serviceFiles as $fil)
                        &nbsp;&nbsp;  - <a href="{{ url('/uploads/orders/'.$order->id.'/s3/'.$fil->file) }}"
                            target="_blank">{{$fil->file}}</a>
                        <br />
                        @endforeach
                        @endif
                    </td>
                </tr>
                @php
                $arr_bridge_restoration =
                \App\ServiceCategory::where('service_id',3)->get()->pluck('name','id')->toArray();
                @endphp
                @foreach ($arr_categories_options['teeth'] as $tooth=>$options)
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        {{$orderService->serviceInfo->name}}
                    </td>
                    <td style="text-align:center">
                        {{$tooth}}
                    </td>
                    <td>
                        Type of restoration :
                        <span>{{$arr_bridge_restoration[$options['bridge_restoration_option']]}}</span>
                        <br />
                        Material:
                        <span>{{App\ServiceOption::where('id', $options['bridge_material_option'])->first()['name']}}</span>
                        <br />

                        @if(array_key_exists('bridge_shade_color_value',$options))
                        Shade Color :
                        <span>{{$options['bridge_shade_color_value']}}</span>
                        <br />
                        @endif

                        @if(array_key_exists('bridge_margin_design_option',$options))
                        Margin Design :
                        <span>{{$options['bridge_margin_design_option']}}</span>
                        <br />
                        @endif
                    </td>
                    <td>___</td>
                </tr>
                @endforeach




                @elseif($orderService->service_id == 4)
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        {{$orderService->serviceInfo->name}}
                    </td>
                    <td></td>
                    <td colspan="2" style="text-align:left">
                        <b>Enclosed with</b>
                        <br />
                        &nbsp;&nbsp; <u>Impressions</u> : @if(!empty($orderService->impressions)) {!! str_replace(',','
                        | ' , $orderService->impressions) !!} @else --- @endif
                        <br />
                        &nbsp;&nbsp; <u>Study Models</u> : @if(!empty($orderService->study_models)) {!!
                        str_replace(',',' | ' , $orderService->study_models) !!} @else --- @endif
                        <br />
                        &nbsp;&nbsp; <u>Have Bite</u> : @if($orderService->have_bite == 1) Yes @else No @endif
                        @if(!empty($orderService->other_info))
                        <br />
                        &nbsp;&nbsp; <u>Other</u> : {{$orderService->other_info}}
                        @endif

                        <br /><br />
                        <b>Further</b>
                        <br />
                        &nbsp;&nbsp; @if(!empty($orderService->further)) {{$orderService->further}} @else --- @endif

                        <br /><br />
                        <b>Attachments</b>
                        <br />
                        @if(count($orderService->serviceFiles) < 1)
                        &nbsp;&nbsp;  ---
                        @else
                        @foreach ($orderService->serviceFiles as $fil)
                        &nbsp;&nbsp;  - <a href="{{ url('/uploads/orders/'.$order->id.'/s4/'.$fil->file) }}"
                            target="_blank">{{$fil->file}}</a>
                        <br />
                        @endforeach
                        @endif
                    </td>
                </tr>
                @foreach ($arr_categories_options as $tooth => $options)
                @if($tooth == 'complete')

                <tr>
                    <td>&nbsp;</td>
                    <td>
                        {{$orderService->serviceInfo->name}}
                    </td>
                    <td style="text-align:center">
                        Complete
                    </td>
                    <td>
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
                        <span>[ {{implode(' | ',$arr_complete_arch_names)}} ]</span>
                        <br />
                        @endif

                        @if(!empty($options['denture_complete_order_option']))
                        Order
                        <span>[ {{implode(' | ',$options['denture_complete_order_option'])}} ]</span>
                        <br />
                        @endif

                        @if(array_key_exists('denture_complete_night_teeth_material_option',$options))
                        Teeth material
                        <span>[{{$options['denture_complete_night_teeth_material_option']}}]</span>
                        <br />
                        @endif

                        @if(array_key_exists('denture_complete_anterior_teeth_value',$options))
                        Anterior teeth
                        <span>[{{$options['denture_complete_anterior_teeth_value']}}]</span>
                        <br />
                        @endif

                        @if(array_key_exists('denture_complete_posterior_teeth_material_option',$options))
                        Posterior teeth
                        <span>[{{$options['denture_complete_posterior_teeth_material_option']}}]</span>
                        <br />
                        @endif
                    </td>
                    <td>___</td>
                </tr>

                @else {{-- Partial --}}

                <tr>
                    <td>&nbsp;</td>
                    <td>
                        Partial
                    </td>
                    <td style="text-align:center">
                        
                    </td>
                    <td>
                        @if(array_key_exists('denture_partial_arch_option',$options) &&
                        !empty($options['denture_partial_arch_option']))
                        Arch
                        <span>[ {{implode(' | ',$options['denture_partial_arch_option'])}} ]</span>
                        <br />
                        @endif

                        @if(array_key_exists('selected_teeth',$options) &&
                        !empty($options['selected_teeth']))
                        Missing Teeth
                        <span>[ {{implode(' | ',$options['selected_teeth'])}} ]</span>
                        <br />
                        @endif
                        
                        @if(array_key_exists('denture_partial_order_option',$options) &&
                        !empty($options['denture_partial_order_option']))
                        Order
                        <span>[ {{implode(' | ', array_unique($options['denture_partial_order_option']))}} ]</span>
                        <br />
                        @endif


                        @if(array_key_exists('denture_partial_teeth_material_option',$options))
                        Teeth Material
                        <span>[ {{$options['denture_partial_teeth_material_option']}} ]</span>
                        <br />
                        @endif

                        @if(array_key_exists('denture_partial_anterior_teeth_value',$options))
                        Anterior teeth
                        <span>[ {{$options['denture_partial_anterior_teeth_value']}} ]</span>
                        <br />
                        @endif

                        @if(array_key_exists('denture_partial_posterior_teeth_material_option',$options))
                        Posterior teeth
                        <span>[ {{$options['denture_partial_posterior_teeth_material_option']}} ]</span>
                        <br />
                        @endif

                        @if(array_key_exists('denture_partial_base_material_option',$options))
                        Denture Base Material
                        <span>[
                            {{App\ServiceOption::where('id', $options['denture_partial_base_material_option'])->first()['name']}}
                            ]</span>
                        <br />
                        @endif

                        @if(array_key_exists('denture_partial_upper_connector_component_design_option',$options))
                        Upper Major connector
                        <span>[ {{$options['denture_partial_upper_connector_component_design_option']}} ]</span>
                        <br />
                        @endif

                        @if(array_key_exists('denture_partial_seat_component_design_option',$options))
                        Rest seat
                        <span>[ {{implode(' | ',$options['denture_partial_seat_component_design_option'])}} ]</span>
                        <br />
                        @endif

                        @if(array_key_exists('denture_partial_lower_connector_component_design_option',$options))
                        Lower Major connector
                        <span>[ {{$options['denture_partial_lower_connector_component_design_option']}} ]</span>
                        <br />
                        @endif
                    </td>
                    <td>___</td>
                </tr>

                @endif

                @endforeach




                @elseif($orderService->service_id == 5)
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        {{$orderService->serviceInfo->name}}
                    </td>
                    <td></td>
                    <td colspan="2" style="text-align:left">
                        <b>Enclosed with</b>
                        <br />
                        &nbsp;&nbsp; <u>Impressions</u> : @if(!empty($orderService->impressions)) {!! str_replace(',','
                        | ' , $orderService->impressions) !!} @else --- @endif
                        <br />
                        &nbsp;&nbsp; <u>Study Models</u> : @if(!empty($orderService->study_models)) {!!
                        str_replace(',',' | ' , $orderService->study_models) !!} @else --- @endif
                        <br />
                        &nbsp;&nbsp; <u>Have Bite</u> : @if($orderService->have_bite == 1) Yes @else No @endif
                        @if(!empty($orderService->other_info))
                        <br />
                        &nbsp;&nbsp; <u>Other</u> : {{$orderService->other_info}}
                        @endif

                        <br /><br />
                        <b>Further</b>
                        <br />
                        &nbsp;&nbsp; @if(!empty($orderService->further)) {{$orderService->further}} @else --- @endif

                        <br /><br />
                        <b>Attachments</b>
                        <br />
                        @if(count($orderService->serviceFiles) < 1)
                        &nbsp;&nbsp;  ---
                        @else
                        @foreach ($orderService->serviceFiles as $fil)
                        &nbsp;&nbsp;  - <a href="{{ url('/uploads/orders/'.$order->id.'/s5/'.$fil->file) }}"
                            target="_blank">{{$fil->file}}</a>
                        <br />
                        @endforeach
                        @endif
                    </td>
                </tr>
                
                @foreach ($arr_categories_options as $cat_name => $options)

                <tr>
                    <td>&nbsp;</td>
                    <td>
                        {{$orderService->serviceInfo->name}}
                    </td>
                    <td>

                    </td>
                    <td>
                        {{$cat_name}}
                        <br />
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
                        <span>{{implode(' | ',$arr_options)}}</span>
                        <br />
                        @endif

                        @if(array_key_exists('material',$options) && !empty($options['material']))
                        <span>{{$options['material'][0]}}</span>
                        @endif
                    </td>
                    <td>___</td>
                </tr>
                @endforeach
                @endif



                @endforeach

            </tbody>
        </table>
    </div>
</body>

</html>