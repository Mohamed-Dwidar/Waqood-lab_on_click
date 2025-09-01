@php
$crown_data = [] ;
if($action == 'edit'){

foreach ($order->orderServices as $one_service) {
if($one_service->service_id != 2) continue ;
$crown_data = $one_service;
$arr_categories_options = json_decode($crown_data->categories_options,true);
// print_r($crown_data);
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
                                        name="services[2][enclosed_with][impressions][]"
                                        id="crown_enclose_impressions_upper" @if($action=='edit' &&
                                        !empty($crown_data->impressions) &&
                                    in_array('upper',explode(',',$crown_data->impressions))) checked
                                    @endif>
                                    <label for="crown_enclose_impressions_upper">Upper</label>
                                </div>
                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="lower"
                                        name="services[2][enclosed_with][impressions][]" id="crown_impressions_lower"
                                        @if($action=='edit' && !empty($crown_data->impressions) &&
                                    in_array('lower',explode(',',$crown_data->impressions)))
                                    checked @endif
                                    >
                                    <label for="crown_impressions_lower">Lower</label>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <label class="sub_label col-md-4">Study Models</label>
                            <div class="custom-control custom-checkbox col-md-8">

                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="upper"
                                        name="services[2][enclosed_with][study_model][]"
                                        id="crown_enclose_study_model_upper" @if($action=='edit' &&
                                        !empty($crown_data->study_models) &&
                                    in_array('upper',explode(',',$crown_data->study_models))) checked
                                    @endif>
                                    <label for="crown_enclose_study_model_upper">Upper</label>
                                </div>
                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="lower"
                                        name="services[2][enclosed_with][study_model][]"
                                        id="crown_enclose_study_model_lower" @if($action=='edit' &&
                                        !empty($crown_data->study_models) &&
                                    in_array('lower',explode(',',$crown_data->study_models))) checked
                                    @endif>
                                    <label for="crown_enclose_study_model_lower">Lower</label>
                                </div>

                            </div>
                        </div>
                        <div class="row skin skin-square">
                            <div class="col-md-1">
                                <input type="checkbox" value="1" name="services[2][enclosed_with][bite]"
                                    id="crown_enclose_bite" @if($action=='edit' && isset($crown_data->have_bite) &&
                                $crown_data->have_bite ==
                                1) checked @endif>
                            </div>
                            <label class="sub_label col-md-4" for="crown_enclose_bite">Bite</label>
                        </div>
                        <div class="row skin skin-square custom_input">
                            <div class="col-md-1">
                                <input type="checkbox" value="1" name="services[2][enclosed_with][other_check]"
                                    id="crown_enclose_other_check" @if($action=='edit' && isset($crown_data->other_info)
                                && $crown_data->other_info !=
                                null)
                                checked
                                @endif>
                            </div>
                            <label class="sub_label col-md-4" for="crown_enclose_other_check">Other</label>

                            <div class="col-md-7 form-control-enclose-other" style="margin: 0">
                                <input type="text" name="services[2][enclosed_with][other]" class="form-control"
                                    value="@if($action == 'edit' && isset($crown_data->other_info) && $crown_data->other_info != null){{$crown_data->other_info}}@endif">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card crown_further">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body">
                <div class="form-group">
                    <h5>Further
                        <a class="clear_textarea" data-clearId="crown_further">Clear</a>
                    </h5>

                    <div class="controls">
                        <textarea name="services[2][further]" id="crown_further"
                            class="textarea-fur">@if($action == 'edit' && isset($crown_data->further) && $crown_data->further != null){{$crown_data->further}}@endif</textarea>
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


                        <div class="upload_crown_upload_name"></div>
                        <div id="drag-and-drop-zone" class="dm-uploader" onclick="performClickCrown('crown_upload')">
                            <div class="btn btn-block">
                                <input class="field" id="crown_upload" name="services[2][files][]" multiple type="file">
                                <p><img src="{{url('images/plus.svg')}}"></p>
                                <p class="drag text-muted"></p>
                            </div>
                        </div>
                        <div>

                            @if(!empty($diagnostic_data))
                            @if(!empty($diagnostic_data->serviceFiles()))
                            @foreach ($crown_data->serviceFiles()->get() as $fil)
                            <li>- <a href="{{ url('/uploads/orders/'.$order->id.'/s2/'.$fil->file) }}"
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

                <div style="display:block" id="crownServOrderInputs">
                    <input type="hidden" name="services[2][order]" id="crownServOrder"
                        value="@if($action == 'edit' && isset($arr_categories_options) && is_array($arr_categories_options['teeth'])){{json_encode($arr_categories_options['teeth'])}}@endif" />
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="row dental-charting" id="crown_teeth">
                            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12" id="crown_chart">
                                @include('dent.order.dental_arche_tab1')
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12" style="text-align: center">
                                <a href="#" class="crown_apply_all">Apply to all</a>
                                <div class="crown_teeth_list" id="crown_teeth_list"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" id="crown_teeth_action_list" style="display: none">
                        <div class="service-category-btn crown-category-btn active">
                            <a href="#" id="crown_type_restoration_item" class="active"
                                data-divId="crown_type_restoration_div"> Type of restoration*
                                <span></span>
                            </a>
                        </div>

                        <div class="service-category-btn crown-category-btn">
                            <a href="#" id="crown_material_item" data-divId="crown_material_div"> Material* </a>
                        </div>

                        <div class="service-category-btn crown-category-btn">
                            <a href="#" id="crown_shade_color_item" data-divId="crown_shade_color_div"> Shade
                                Color* </a>
                        </div>

                        <div class="service-category-btn crown-category-btn">
                            <a href="#" id="crown_margin_design_item" data-divId="crown_margin_design_div"> Margin
                                Design </a>
                        </div>

                    </div>


                    <div class="col-md-3" id="crown_teeth_action_options" style="display: none">
                        <div id="crown_type_restoration_div" class="options-div">
                            @php
                            $crown_restoration_categories = \App\ServiceCategory::where('service_id',2)->get();
                            @endphp

                            @if(!empty($crown_restoration_categories))
                            @foreach ($crown_restoration_categories as $cat)
                            <div class="skin skin-square">
                                <input class="crown_restoration_option" type="radio" value="{{$cat->id}}"
                                    name="crown_restoration_option">
                                <label class="display-inline">{{$cat->name}}</label>
                            </div>
                            @endforeach
                            @endif
                        </div>


                        <!-- crown_material_div-->
                        @if(!empty($crown_restoration_categories))
                        @foreach ($crown_restoration_categories as $cat)
                        <div id="crown_material_div" style="display: none" class="options-div crown-c{{$cat->id}}">

                            @php
                            $cat_options = \App\ServiceOption::where('service_category_id',$cat->id)
                            ->where('is_available', 1)
                            ->get();
                            @endphp

                            @if(!empty($cat_options))
                            @foreach ($cat_options as $one_options)
                            <div class="skin skin-square">
                                <input type="radio" name="crown_material_option" value="{{$one_options->id}}"
                                    class="crown_material_option">
                                <label class="display-inline">{{$one_options->name}}</label>
                            </div>
                            @endforeach
                            @endif

                        </div>

                        @endforeach
                        @endif

                        <div id="crown_shade_color_div" style="display: none" class="options-div">
                            <input type="text" id="" name="crown_shade_color_value" class="crown_shade_color_value">
                        </div>

                        <div id="crown_margin_design_div" style="display: none" class="options-div">
                            <div class="skin skin-square">
                                <input type="radio" value="Show no metal 360" name="crown_margin_design_option"
                                    class="crown_margin_design_option">
                                <label class="display-inline">Show no metal 360</label>
                            </div>
                            <div class="skin skin-square">
                                <input type="radio" value="All Porcelain Shoulder 360" name="crown_margin_design_option"
                                    class="crown_margin_design_option">
                                <label class="display-inline">All Porcelain Shoulder 360</label>
                            </div>
                            <div class="skin skin-square">
                                <input type="radio" value="Metal Collar 360" name="crown_margin_design_option"
                                    class="crown_margin_design_option">
                                <label class="display-inline">Metal Collar 360</label>
                            </div>
                            <div class="skin skin-square">
                                <input type="radio" value="Facial porcelain shoulder 180"
                                    name="crown_margin_design_option" class="crown_margin_design_option">
                                <label class="display-inline">Facial porcelain shoulder 180</label>
                            </div>
                            <div class="skin skin-square">
                                <input type="radio" value="Lingual metal collar (traditional)"
                                    name="crown_margin_design_option" class="crown_margin_design_option">
                                <label class="display-inline">Lingual metal collar (traditional)</label>
                            </div>
                            <div class="skin skin-square">
                                <input type="radio" value="Metal or Zirconia occlusal" name="crown_margin_design_option"
                                    class="crown_margin_design_option">
                                <label class="display-inline">Metal or Zirconia occlusal</label>
                            </div>
                            <div class="skin skin-square">
                                <input type="radio" value="Metal or Zirconia lingual" name="crown_margin_design_option"
                                    class="crown_margin_design_option">
                                <label class="display-inline">Metal or Zirconia lingual</label>
                            </div>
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
        //load Edit JSON
        if($('#crownServOrder').val() != '') {
            New_Case_Crown.load_tooth_setting(JSON.parse($('#crownServOrder').val()));

            //load  ui
            var all_toothNumbers = [11, 12, 13, 14, 15, 16, 17, 18, 21, 22, 23, 24, 25, 26, 27, 28, 41, 42, 43, 44, 45, 46, 47, 48, 31, 32, 33, 34, 35, 36, 37, 38]

            all_toothNumbers.forEach(function (toothNumber) {

                if (New_Case_Crown.tooth_setting_exists(toothNumber) == true) {
                    $("#crown_chart path[class*='tooth-" + toothNumber + "-parent']").trigger("click");
                }
            });

            New_Case_Crown.load_options_into_radios();
        }
        <?php } ?>
    });
</script>

@endpush