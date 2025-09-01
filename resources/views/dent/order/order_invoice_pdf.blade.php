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

        .des {
            font-size: 12px;
            color: #6b7375;
        }
    </style>
</head>

<body>
    <header>
        <h1>INVOICE</h1>
    </header>
    <h1>#{{$order->order_nu}}</h1>
    <div class="full order">

        <table>
            <tr style="">
                <td style="background: #FFFFFF;width:50%;border-bottom: 2px solid #f0f0f0;vertical-align: top;">
                    <div class="half">
                        <label>Bill To :</label>
                        <span>{{$order->Lab->first_name}} {{$order->Lab->last_name}}</span>
                    </div>
                </td>
                <td style="background: #FFFFFF;width:50%;border-bottom: 2px solid #f0f0f0;vertical-align: top;">
                    <div class="half">
                        <label>Date :</label>
                        <span>{{date("d/m/Y",strtotime($order->created_at))}}</span>
                    </div>

                    <div class="half">
                        <label>Doctor :</label>
                        <span>{{$order->Dentist->first_name}} {{$order->Dentist->last_name}}</span>
                    </div>

                    <div class="half">
                        <label>Patient :</label>
                        <span>{{$order->patient_f_name}} {{$order->patient_l_name}}</span>
                    </div>

                    <div class="half">
                        <label>Order N. :</label>
                        <span>#{{$order->order_nu}}</span>
                    </div>

                </td>
            </tr>
        </table>
    </div>


    <div style="padding:20px 0">
        <table id="service_list">
            <thead>
                <tr>
                    <th style="text-align:center">Tooth #</th>
                    <th>Item</th>
                    <th>Price</th>
                </tr>
            </thead>

            @if(!empty($order))
            {{-- @php
            $invoice = $order->invoice ;
            $invoice->inv_date = date("d-m-Y",strtotime($invoice->created_at));
            @endphp --}}

            <tbody id="inv-items-val-{{$order->id}}">
                @if(!empty($order->orderServices))
                @foreach ($order->orderServices as $orderService)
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
                    <td>&nbsp;</td>
                    <td>
                        {{$orderService->serviceInfo->name}} -
                        {{App\ServiceCategory::where('id', $category_id)->first()['name']}}
                        <p class="des">
                            {{App\ServiceOption::where('id', $option)->first()['name']}}
                        </p>
                    </td>
                    {{-- <td>SAR 800.00</td>
                                    <td>1.00</td> --}}
                    <td style="vertical-align:top">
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
                    <td>&nbsp;</td>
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
                    <td style="vertical-align:top">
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
                    <td style="text-align:center">{{$tooth}}</td>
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
                    <td style="vertical-align:top">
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
                <tr style="text-align:center">
                    <td style="text-align:center">{{$tooth}}</td>
                    <td>
                        {{$orderService->serviceInfo->name}}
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
                    <td style="vertical-align:top">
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
                    <td>&nbsp;</td>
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
                    <td style="vertical-align:top">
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

                <?php
                // print_r($tooth);
                // exit;
                ?>
                <tr>
                    <td style="text-align:center">
                        {{-- {{$tooth}} --}}
                    </td>
                    <td>
                        {{$orderService->serviceInfo->name}} - [Partial]
                        <p class="des">

                            @if(array_key_exists('denture_partial_arch_option',$options) &&
                            !empty($options['denture_partial_arch_option']))
                            Arch
                            [ {{implode(' | ',$options['denture_partial_arch_option'])}} ]
                            <br />
                            @endif

                            @if(array_key_exists('selected_teeth',$options) &&
                            !empty($options['selected_teeth']))
                            Missing Teeth
                            [ {{implode(' | ',$options['selected_teeth'])}} ]
                            <br />
                            @endif

                            @if(array_key_exists('denture_partial_order_option',$options) &&
                            !empty($options['denture_partial_order_option']))
                            Order
                            [ {{implode(' | ', array_unique($options['denture_partial_order_option']))}} ]
                            <br />
                            @endif


                            @if(array_key_exists('denture_partial_teeth_material_option',$options))
                            Teeth Material
                            [ {{$options['denture_partial_teeth_material_option']}} ]
                            <br />
                            @endif

                            @if(array_key_exists('denture_partial_anterior_teeth_value',$options))
                            Anterior teeth
                            [ {{$options['denture_partial_anterior_teeth_value']}} ]
                            <br />
                            @endif

                            @if(array_key_exists('denture_partial_posterior_teeth_material_option',$options))
                            Posterior teeth
                            [ {{$options['denture_partial_posterior_teeth_material_option']}} ]
                            <br />
                            @endif


                            @if(array_key_exists('denture_partial_base_material_option',$options))
                            Denture Base Material
                            [
                            {{App\ServiceOption::where('id', $options['denture_partial_base_material_option'])->first()['name']}}
                            ]
                            <br />
                            @endif

                            @if(array_key_exists('denture_partial_upper_connector_component_design_option',$options))
                            Upper Major connector
                            [ {{$options['denture_partial_upper_connector_component_design_option']}} ]
                            <br />
                            @endif

                            @if(array_key_exists('denture_partial_seat_component_design_option',$options))
                            Rest seat
                            [ {{implode(' | ',$options['denture_partial_seat_component_design_option'])}} ]
                            <br />
                            @endif

                            @if(array_key_exists('denture_partial_lower_connector_component_design_option',$options))
                            Lower Major connector
                            [ {{$options['denture_partial_lower_connector_component_design_option']}} ]
                            <br />
                            @endif


                        </p>
                    </td>
                    {{-- <td>SAR 800.00</td>
                                        <td>1.00</td> --}}
                    <td style="vertical-align:top">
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

                <?php //print_r($arr_categories_options) ; exit; ?>
                @foreach ($arr_categories_options as $cat_name => $options)
                <tr>
                    <td>&nbsp;</td>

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
                    <td style="vertical-align:top">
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
            @endif
        </table>
    </div>
    <div style="padding:20px 0;text-align:center">
        VAT Registration # 310236822800003
    </div>
    <div style="padding:20px 0;text-align:center">
        <table>
            <tr style="">
                <td style="background: #FFFFFF;width:50%;vertical-align: top;">
                    <div style="padding-bottom:30px">
                        <h4 style="margin:0px 0 5px">{{$order->Lab->first_name}} {{$order->Lab->last_name}}</h4>
                        <small>{{$order->Lab->address}}</small>
                        <br>
                        <small>{{$order->Lab->user->mobile}}</small>
                    </div>
                    <div style="width:50%;border-bottom: 2px solid #042b32">
                        &nbsp;
                    </div>
                    <div>
                        <h4 style="margin-bottom:5px">Terms & Condition</h4>
                        <small>
                            Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor
                            invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam
                            et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus
                        </small>
                    </div>
                </td>


                <td style="background: #FFFFFF;width:40%;vertical-align: top;">
                    <table style="border-bottom: 2px solid #F5F5F5;padding-bottom: 20px;">
                        <tr>
                            <td style="background: #FFFFFF;vertical-align: top;padding: 0;text-align: right;">
                                <small>Sub Total</small>
                            </td>
                            <td style="background: #FFFFFF;vertical-align: top;padding: 0;text-align: right;">
                                <small>SAR {{$order->amount}}</small>
                            </td>
                        </tr>
                        <tr>
                            <td style="background: #FFFFFF;vertical-align: top;padding: 20px 0;text-align: right;">
                                <small>Tax</small>
                            </td>
                            <td style="background: #FFFFFF;vertical-align: top;padding: 20px 0;text-align: right;">
                                <small>SAR {{$order->tax}}</small>
                            </td>
                        </tr>
                        <tr>
                            <?php 
                            $dis_perc = $order->promo_desc_val * 100 / $order->amount ;
                            $dis_amount = $order->amount * $dis_perc / 100 ;
                            ?>
                            <td style="background: #FFFFFF;vertical-align: top;padding: 20px 0;text-align: right;">
                                <small>Discount</small>
                            </td>
                            <td style="background: #FFFFFF;vertical-align: top;padding: 20px 0;text-align: right;">
                                <small>- SAR {{$dis_amount}} ({{$dis_perc}}%)</small>
                            </td>
                        </tr>
                    </table>
                    <table>
                        <tr>
                            <td style="background: #FFFFFF;vertical-align: top;padding: 0px 0;text-align: right;">
                                <h4>Invoice Total</h4>
                            </td>
                            <td style="background: #FFFFFF;vertical-align: top;padding: 0px 0;text-align: right;">
                                <h4>SAR {{$order->total_amount}}</h4>
                            </td>
                        </tr>

                        <tr>
                            <td style="background: #FFFFFF;vertical-align: top;padding: 20px 0 0;text-align: center;"
                                colspan="2">
                                {{-- <div style="width:50%;border-bottom: 2px solid #042b32">
                                    &nbsp;
                                </div> --}}
                                <h5>Authorised Sign</h5>
                            </td>
                        </tr>
                    </table>






                </td>

                <td style="background: #FFFFFF;width:10%">&nbsp;</td>
            </tr>
        </table>
    </div>

</body>

</html>