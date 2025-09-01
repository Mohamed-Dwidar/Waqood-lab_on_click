@extends('dent.layouts.main')

@section('content')
<div class="row order-details">
    <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
        &nbsp;
    </div>

    <div class="col-lg-6 col-md-4 col-sm-12 col-xs-12">
        <div class="card">
            <div class="card-content collapse show validation-wrapper">
                <div class="card-body enclose-with">
                    <div class="form-group">
                        <h5><strong>Order Details</strong></h5>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 services-list" style="float:left">
                            @foreach ($order->orderServices as $orderService)

                            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 one-service float-left">
                                <div class="service-name">
                                    <strong>{{$orderService->serviceInfo->name}}</strong>
                                </div>
                                <div class="service-options">
                                    @php
                                    $arr_categories_options = json_decode($orderService->categories_options, true);
                                    // print_r($arr_categories_options);
                                    // exit;
                                    @endphp

                                    @if($orderService->service_id == 1)

                                    @foreach ($arr_categories_options as $category_id => $options)
                                    <div style="margin-left:30px">
                                        <b>{{App\ServiceCategory::where('id', $category_id)->first()['name']}}</b>
                                        <br />
                                        <div style="margin-left:15px">
                                            @if($category_id == 1)
                                            @php
                                            $arr_diag_opts = [];
                                            @endphp
                                            @foreach ($options as $option)
                                            @php
                                            $arr_diag_opts[] = App\ServiceOption::where('id', $option)->first()['name']
                                            ;
                                            @endphp
                                            @endforeach

                                            {!! implode(' | ',$arr_diag_opts); !!}
                                            @endif

                                            @if($category_id == 2)
                                            Teeth : [ {!! implode(' , ',$options['teeth']); !!} ]
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach

                                    @elseif($orderService->service_id == 2)
                                    @php
                                    $arr_crown_restoration =
                                    \App\ServiceCategory::where('service_id',2)->get()->pluck('name','id')->toArray();
                                    @endphp

                                    @foreach ($arr_categories_options['teeth'] as $tooth=>$options)
                                    <div style="margin-left:30px">
                                        <b>Tooth : {{$tooth}}</b>
                                        <br />
                                        Type of restoration :
                                        {{$arr_crown_restoration[$options['crown_restoration_option']]}}
                                        <br />
                                        Material :
                                        {{App\ServiceOption::where('id', $options['crown_material_option'])->first()['name']}}
                                        <br />

                                        @if(array_key_exists('crown_shade_color_value',$options))
                                        Shade Color : {{$options['crown_shade_color_value']}}
                                        <br />
                                        @endif

                                        @if(array_key_exists('crown_margin_design_option',$options))
                                        Margin Design : {{$options['crown_margin_design_option']}}
                                        <br />
                                        @endif
                                        <br />
                                    </div>
                                    @endforeach


                                    @elseif($orderService->service_id == 3)
                                    @php
                                    $arr_bridge_restoration =
                                    \App\ServiceCategory::where('service_id',3)->get()->pluck('name','id')->toArray();
                                    @endphp

                                    @foreach ($arr_categories_options['teeth'] as $tooth=>$options)
                                    <div style="margin-left:30px">
                                        <b>Tooth : {{$tooth}}</b>
                                        <br />
                                        Type of restoration :
                                        {{$arr_bridge_restoration[$options['bridge_restoration_option']]}}
                                        <br />
                                        Material :
                                        {{App\ServiceOption::where('id', $options['bridge_material_option'])->first()['name']}}
                                        <br />

                                        @if(array_key_exists('bridge_shade_color_value',$options))
                                        Shade Color : {{$options['bridge_shade_color_value']}}
                                        <br />
                                        @endif

                                        @if(array_key_exists('bridge_margin_design_option',$options))
                                        Margin Design : {{$options['bridge_margin_design_option']}}
                                        <br />
                                        @endif
                                        <br />
                                    </div>
                                    @endforeach

                                    @elseif($orderService->service_id == 4)
                                    <div style="margin-left:30px">
                                        @php
                                        $complete_set = false;
                                        $partial_set = false;
                                        @endphp

                                        @foreach ($arr_categories_options as $cats_name => $cats)
                                        @if($cats_name == 'complete' && $complete_set == false)

                                        @php
                                        $complete_set = true;
                                        @endphp

                                        <br />
                                        <b>Complete</b>

                                        @elseif($cats_name != 'complete' && $partial_set == false)
                                        @php
                                        $partial_set = true;
                                        @endphp

                                        <b>Partial</b>
                                        @endif
                                        <br />


                                        @if($cats_name == 'complete')
                                        <div style="margin-left:15px">
                                            @if(!empty($cats['denture_complete_arch_option']))
                                            Arch :
                                            @php
                                            $arr_complete_arch_names = [] ;
                                            @endphp
                                            @foreach ($cats['denture_complete_arch_option'] as $arch_option_id)
                                            @php
                                            $arr_complete_arch_names[] = App\ServiceOption::where('id',
                                            $arch_option_id)->first()['name'] ;
                                            @endphp
                                            @endforeach
                                            {{implode(' | ',$arr_complete_arch_names)}}
                                            <br />
                                            @endif

                                            @if(!empty($cats['denture_complete_order_option']))
                                            Order : {{implode(' | ',$cats['denture_complete_order_option'])}}
                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_complete_night_teeth_material_option',$cats))
                                            Teeth material : {{$cats['denture_complete_night_teeth_material_option']}}
                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_complete_anterior_teeth_value',$cats))
                                            Anterior teeth : {{$cats['denture_complete_anterior_teeth_value']}}
                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_complete_posterior_teeth_material_option',$cats))
                                            Posterior teeth :
                                            {{$cats['denture_complete_posterior_teeth_material_option']}}
                                            <br />
                                            @endif
                                        </div>

                                        @endif
                                        @if($cats_name != 'complete')
                                        <div style="margin-left:15px">

                                            {{-- <b>{{$cats_name}} </b>
                                            <br /> --}}

                                            @if(array_key_exists('denture_partial_arch_option',$cats) &&
                                            !empty($cats['denture_partial_arch_option']))
                                            Arch : <b>{{implode(' | ',$cats['denture_partial_arch_option'])}}</b>
                                            <br />
                                            @endif

                                            @if(array_key_exists('selected_teeth',$cats) &&
                                            !empty($cats['selected_teeth']))
                                            Missing Teeth : <b>{{implode(' | ',$cats['selected_teeth'])}}</b>
                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_partial_order_option',$cats) &&
                                            !empty($cats['denture_partial_order_option']))
                                            Order :
                                            {{implode(' | ', array_unique($cats['denture_partial_order_option']))}}
                                            <br />
                                            @endif


                                            @if(array_key_exists('denture_partial_teeth_material_option',$cats))
                                            Teeth Material : {{$cats['denture_partial_teeth_material_option']}}
                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_partial_anterior_teeth_value',$cats))
                                            Anterior teeth : {{$cats['denture_partial_anterior_teeth_value']}}
                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_partial_posterior_teeth_material_option',$cats))
                                            Posterior teeth :
                                            {{$cats['denture_partial_posterior_teeth_material_option']}}

                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_partial_base_material_option',$cats))
                                            Denture Base Material :
                                            {{App\ServiceOption::where('id', $cats['denture_partial_base_material_option'])->first()['name']}}

                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_partial_upper_connector_component_design_option',$cats))
                                            Upper Major connector :
                                            {{$cats['denture_partial_upper_connector_component_design_option']}}

                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_partial_seat_component_design_option',$cats))
                                            Rest seat :
                                            {{implode(' | ',$cats['denture_partial_seat_component_design_option'])}}

                                            <br />
                                            @endif

                                            @if(array_key_exists('denture_partial_lower_connector_component_design_option',$cats))
                                            Lower Major connector :
                                            {{$cats['denture_partial_lower_connector_component_design_option']}}

                                            <br />
                                            @endif

                                        </div>
                                        @endif
                                        @endforeach
                                    </div>


                                    @elseif($orderService->service_id == 5)
                                    <div style="margin-left:30px">
                                        @foreach ($arr_categories_options as $cat_name => $cat_options)

                                        @php
                                        if(empty($cat_options['option'])) continue;
                                        @endphp

                                        <b>{{$cat_name}}</b>
                                        <br />

                                        @if(array_key_exists('option',$cat_options) && !empty($cat_options['option']))
                                        @php
                                        $arr_options = [] ;
                                        @endphp

                                        @foreach ($cat_options['option'] as $option_id)
                                        @php
                                        $arr_options[] = App\ServiceOption::where('id',
                                        $option_id)->first()['name'] ;
                                        @endphp
                                        @endforeach
                                        <span>{{implode(' | ',$arr_options)}}</span>
                                        <br />
                                        @endif

                                        @if(array_key_exists('material',$cat_options) &&
                                        !empty($cat_options['material']))
                                        <span>{{$cat_options['material'][0]}}</span>
                                        @endif
                                        <br />
                                        @endforeach
                                    </div>
                                    @endif


                                </div>
                            </div>
                            <div
                                class="col-lg-2 col-md-2 col-sm-12 col-xs-12 one-service-actions float-right align-right">
                                <a
                                    href="{{route('dent.order.edit', ['order_id' => $orderService->order_id, 'serviceName' => $orderService->serviceInfo->name])}}">Edit</a>
                                <br />
                                <a href="{{url('dent/order/deleteService/'.$orderService->order_id.'/'.$orderService->id)}}"
                                    onclick="return confirm('Are you sure you want to delete the ( {{$orderService->serviceInfo->name}} ) service?')">Delete</a>
                            </div>
                            @endforeach
                        </div>


                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center float-left"
                            style="margin-bottom:30px">
                            <a href="{{Route('dent.order.edit',$order->id)}}"
                                class="btn btn-outline-primary btn-sm submit_button">Back</a>
                            <a href="{{Route('dent.order.chooseLab',$order->id)}}"
                                class="btn btn-primary btn-sm checkout_button">Next</a>
                        </div>

                    </div>
                </div>
            </div>


        </div>
    </div>


    <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
        &nbsp;
    </div>

</div>




@endsection