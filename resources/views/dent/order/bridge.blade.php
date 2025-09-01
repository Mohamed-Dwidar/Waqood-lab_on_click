@php
$bridge_data = [] ;
if($action == 'edit'){

foreach ($order->orderServices as $one_service) {
if($one_service->service_id != 3) continue ;
$bridge_data = $one_service;
$arr_categories_options = json_decode($bridge_data->categories_options,true);
// print_r($arr_categories_options['teeth']);
// exit;
}
}
@endphp
<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12" id="left-form">
    <div class="card">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body enclose-with">
                <div class="form-group">
                    <h5>Enclosed with</h5>

                    <div class="controls">
                        <div class="row">
                            <label class="sub_label col-md-4">Impressions</label>
                            <div class="custom-control custom-checkbox col-md-8">
                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="upper"
                                        name="services[3][enclosed_with][impressions][]"
                                        id="bridge_enclose_impressions_upper" @if($action=='edit' &&
                                        !empty($bridge_data->impressions) &&
                                    in_array('upper',explode(',',$bridge_data->impressions))) checked
                                    @endif>
                                    <label for="bridge_enclose_impressions_upper">Upper</label>
                                </div>
                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="lower"
                                        name="services[3][enclosed_with][impressions][]" id="bridge_impressions_lower"
                                        @if($action=='edit' && !empty($bridge_data->impressions) &&
                                    in_array('lower',explode(',',$bridge_data->impressions)))
                                    checked @endif
                                    >
                                    <label for="bridge_impressions_lower">Lower</label>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <label class="sub_label col-md-4">Study Models</label>
                            <div class="custom-control custom-checkbox col-md-8">

                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="upper"
                                        name="services[3][enclosed_with][study_model][]"
                                        id="bridge_enclose_study_model_upper" @if($action=='edit' &&
                                        !empty($bridge_data->study_models) &&
                                    in_array('upper',explode(',',$bridge_data->study_models))) checked
                                    @endif>
                                    <label for="bridge_enclose_study_model_upper">Upper</label>
                                </div>
                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="lower"
                                        name="services[3][enclosed_with][study_model][]"
                                        id="bridge_enclose_study_model_lower" @if($action=='edit' &&
                                        !empty($bridge_data->study_models) &&
                                    in_array('lower',explode(',',$bridge_data->study_models))) checked
                                    @endif>
                                    <label for="bridge_enclose_study_model_lower">Lower</label>
                                </div>

                            </div>
                        </div>
                        <div class="row skin skin-square">
                            <div class="col-md-1">
                                <input type="checkbox" value="1" name="services[3][enclosed_with][bite]"
                                    id="bridge_enclose_bite" @if($action=='edit' && isset($bridge_data->have_bite) &&
                                $bridge_data->have_bite ==
                                1) checked @endif>
                            </div>
                            <label class="sub_label col-md-4" for="bridge_enclose_bite">Bite</label>
                        </div>
                        <div class="row skin skin-square custom_input">
                            <div class="col-md-1">
                                <input type="checkbox" value="1" name="services[3][enclosed_with][other_check]"
                                    id="bridge_enclose_other_check" @if($action=='edit' &&
                                    isset($bridge_data->other_info) && $bridge_data->other_info !=
                                null)
                                checked
                                @endif>
                            </div>
                            <label class="sub_label col-md-4" for="bridge_enclose_other_check">Other</label>

                            <div class="col-md-7 form-control-enclose-other" style="margin: 0">
                                <input type="text" name="services[3][enclosed_with][other]" class="form-control"
                                    value="@if($action == 'edit' && isset($bridge_data->other_info) && $bridge_data->other_info != null){{$bridge_data->other_info}}@endif">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card bridge_further">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body">
                <div class="form-group">
                    <h5>Further
                        <a class="clear_textarea" data-clearId="bridge_further">Clear</a>
                    </h5>

                    <div class="controls">
                        <textarea name="services[3][further]" id="bridge_further"
                            class="textarea-fur">@if($action == 'edit' && isset($bridge_data->further) && $bridge_data->further != null){{$bridge_data->further}}@endif</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body">
                <div class="form-group">
                    <h5>Upload</h5>

                    <div class="controls">


                        {{-- <div action="#" class="dropzone dropzone-area" id="dpz-multiple-files">
                            <div class="dz-message">Drop Files Here To Upload</div>
                        </div> --}}


                        <div class="upload_bridge_upload_name"></div>
                        <div id="drag-and-drop-zone" class="dm-uploader" onclick="performClickBridge('bridge_upload')">
                            <div class="btn btn-block">
                                <input class="field" id="bridge_upload" name="services[3][files][]" multiple
                                    type="file">
                                <p><img src="{{url('images/plus.svg')}}"></p>
                                <p class="drag text-muted"></p>
                            </div>
                        </div>
                        <div>
                            @if(!empty($bridge_data))
                            @if(!empty($bridge_data->serviceFiles()))
                            @foreach ($bridge_data->serviceFiles()->get() as $fil)
                            <li>- <a href="{{ url('/uploads/orders/'.$order->id.'/s3/'.$fil->file) }}"
                                    target="_blank">{{$fil->file}}</a></li>
                            @endforeach
                            @endif
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12" id="right-form">

    <div class="card">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body">
                <div class="form-group">
                    <h5>Order</h5>
                </div>

                <div style="display:block" id="bridgeServOrderInputs">
                    {{-- @if($action == 'edit' && isset($arr_categories_options) && is_array($arr_categories_options['teeth'])){{json_encode($arr_categories_options['teeth'])}}@endif
                    --}}
                    <input type="hidden" name="services[3][order]" id="bridgeServOrder"
                        value="@if($action == 'edit' && isset($arr_categories_options) && is_array($arr_categories_options['teeth'])){{json_encode($arr_categories_options['teeth'])}}@endif" />
                </div>


                <div class="row">
                    <div class="col-md-6">
                        <div class="row dental-charting" id="bridge_teeth" style="position: relative">
                            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12" id="bridge_chart">
                                @include('dent.order.dental_arche_tab1')
                                <a href="#" class="btn btn-outline-info pontic_off">Pontic Off</a>
                                <label style="display: none" class="bridge_teeth_select_label">Pontics</label>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12" style="text-align: center">
                                <a href="#" class="bridge_apply_all">Apply to all</a>

                                <div class="bridge_teeth_list" id="bridge_teeth_list"></div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" id="bridge_teeth_action_list" style="display: none">
                        <div class="service-category-btn bridge-category-btn active">
                            <a href="#" id="bridge_type_restoration_item" class="active"
                                data-divId="bridge_type_restoration_div"> Type of restoration*
                                <span></span>
                            </a>
                        </div>

                        <div class="service-category-btn bridge-category-btn">
                            <a href="#" id="bridge_material_item" data-divId="bridge_material_div"> Material* </a>
                        </div>

                        <div class="service-category-btn bridge-category-btn">
                            <a href="#" id="bridge_shade_color_item" data-divId="bridge_shade_color_div"> Shade
                                Color* </a>
                        </div>

                        <div class="service-category-btn bridge-category-btn">
                            <a href="#" id="bridge_margin_design_item" data-divId="bridge_margin_design_div"> Margin
                                Design </a>
                        </div>

                    </div>

                    <div class="col-md-3" id="bridge_teeth_action_options" style="display: none">
                        <div id="bridge_type_restoration_div" class="options-div">
                            {{-- <div class="skin skin-square">
                                <input class="bridge_restoration_option" type="radio" value="10" id="bridge_abutments"
                                    name="bridge_restoration_option">
                                <label class="display-inline">Bridge Abutments</label>
                            </div>
                            <div class="skin skin-square">
                                <input class="bridge_restoration_option" type="radio" value="11" id="bridge_pontic"
                                    name="bridge_restoration_option">
                                <label class="display-inline">Bridge Pontic</label>
                            </div> --}}
                            @php
                            $bridge_restoration_categories = \App\ServiceCategory::where('service_id',3)->get();
                            @endphp

                            @if(!empty($bridge_restoration_categories))
                            @foreach ($bridge_restoration_categories as $cat)
                            <div class="skin skin-square">
                                <input class="bridge_restoration_option" type="radio" value="{{$cat->id}}"
                                    id="{{$cat->id}}" name="bridge_restoration_option">
                                <label class="display-inline">{{$cat->name}}</label>
                            </div>
                            @endforeach
                            @endif
                        </div>

                        <!-- bridge_material_div-->
                        @if(!empty($bridge_restoration_categories))
                        @foreach ($bridge_restoration_categories as $cat)
                        <div id="bridge_material_div" style="display: none" class="options-div bridge-c{{$cat->id}}">

                            @php
                            $cat_options = \App\ServiceOption::where('service_category_id',$cat->id)
                            ->where('is_available', 1)
                            ->get();
                            @endphp

                            @if(!empty($cat_options))
                            @foreach ($cat_options as $one_options)
                            <div class="skin skin-square">
                                <input type="radio" name="bridge_material_option" value="{{$one_options->id}}"
                                    class="bridge_material_option">
                                <label class="display-inline">{{$one_options->name}}</label>
                            </div>
                            @endforeach
                            @endif

                        </div>

                        @endforeach
                        @endif





                        {{-- <div id="bridge_material_div" style="display: none" class="options-div bridge-c10">
                            @php
                            $bridge_butments_options = \App\ServiceOption::where('service_category_id',10)->get();
                            @endphp

                            @foreach ($bridge_butments_options as $one_options)
                            @if(in_array($one_options->id,$active_options))
                            <div class="skin skin-square">
                                <input type="radio" name="bridge_material_option" value="{{$one_options->id}}"
                        class="bridge_material_option">
                        <label class="display-inline">{{$one_options->name}}</label>
                    </div>
                    @endif
                    @endforeach
                </div>

                <div id="bridge_material_div" style="display: none" class="options-div bridge-c11">
                    @php
                    $bridge_butments_options = \App\ServiceOption::where('service_category_id',11)->get();
                    @endphp

                    @foreach ($bridge_butments_options as $one_options)
                    <div class="skin skin-square">
                        <input type="radio" name="bridge_material_option" value="{{$one_options->id}}"
                            class="bridge_material_option">
                        <label class="display-inline">{{$one_options->name}}</label>
                    </div>
                    @endforeach
                </div> --}}
                <!--/ bridge_material_div-->

                <div id="bridge_shade_color_div" style="display: none" class="options-div">
                    <input type="text" id="" name="bridge_shade_color_value" class="bridge_shade_color_value">
                </div>



                <div id="bridge_margin_design_div" style="display: none" class="options-div bridge-margin-dv">
                    @if(!empty($bridge_restoration_categories))
                    @foreach ($bridge_restoration_categories as $cat)
                    @if($cat->id == 10)
                    <div class="skin skin-square">
                        <input type="radio" value="Show no metal 360" name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">Show no metal 360</label>
                    </div>
                    <div class="skin skin-square">
                        <input type="radio" value="All Porcelain Shoulder 360" name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">All Porcelain Shoulder 360</label>
                    </div>
                    <div class="skin skin-square">
                        <input type="radio" value="Metal Collar 360" name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">Metal Collar 360</label>
                    </div>
                    <div class="skin skin-square">
                        <input type="radio" value="Facial porcelain shoulder 180" name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">Facial porcelain shoulder 180 </label>
                    </div>
                    <div class="skin skin-square">
                        <input type="radio" value="Lingual metal collar (traditional)"
                            name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">Lingual metal collar (traditional)</label>
                    </div>
                    <div class="skin skin-square">
                        <input type="radio" value="Metal or Zirconia occlusal" name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">Metal or Zirconia occlusal</label>
                    </div>
                    <div class="skin skin-square">
                        <input type="radio" value="Metal or Zirconia lingual" name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">Metal or Zirconia lingual</label>
                    </div>

                    @else

                    <div class="skin skin-square">
                        <input type="radio" value="Modified ridge-lap Pontic" name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">Modified ridge-lap Pontic</label>
                    </div>
                    <div class="skin skin-square">
                        <input type="radio" value="Saddle-Ridge-Lab Pontic" name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">Saddle-Ridge-Lab Pontic</label>
                    </div>
                    <div class="skin skin-square">
                        <input type="radio" value="Hygienic Pontic" name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">Hygienic Pontic</label>
                    </div>
                    <div class="skin skin-square">
                        <input type="radio" value="Conical Pontic" name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">Conical Pontic</label>
                    </div>
                    <div class="skin skin-square">
                        <input type="radio" value="Oval Pontic" name="bridge_margin_design_option"
                            class="bridge_margin_design_option disable_option_{{$cat->id}} bridge-margin-option-{{$cat->id}}"
                            disabled="disabled">
                        <label class="display-inline">Oval Pontic</label>
                    </div>
                    @endif


                    @endforeach
                    @endif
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
            <?php if($action == 'edit'){ ?>

            if($('#bridgeServOrder').val() != '') {
                //load Edit JSON
                New_Case_Bridge.load_tooth_setting(JSON.parse($('#bridgeServOrder').val()));

                //load  ui
                var all_toothNumbers = [11, 12, 13, 14, 15, 16, 17, 18, 21, 22, 23, 24, 25, 26, 27, 28, 41, 42, 43, 44, 45, 46, 47, 48, 31, 32, 33, 34, 35, 36, 37, 38]

                all_toothNumbers.forEach(function (toothNumber) {

                    if (New_Case_Bridge.tooth_setting_exists(toothNumber) == true) {

                        if (New_Case_Bridge.bridge_settings[toothNumber].pontic == 'on') {
                            $('.pontic_off').trigger('click');
                            $("#bridge_chart path[class*='tooth-" + toothNumber + "-parent']").trigger("click" ,[true]);
                            $('.pontic_off').trigger('click');
                        } else {
                            $("#bridge_chart path[class*='tooth-" + toothNumber + "-parent']").trigger("click" ,[true]);
                        }


                    }
                });

                New_Case_Bridge.load_options_into_radios();
            }
            <?php } ?>
        });
</script>

@endpush