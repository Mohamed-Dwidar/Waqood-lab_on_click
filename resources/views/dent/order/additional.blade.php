@php
$additional_data = [] ;
if($action == 'edit'){

foreach ($order->orderServices as $one_service) {
if($one_service->service_id != 5) continue ;
$additional_data = $one_service;
$arr_categories_options = json_decode($additional_data->categories_options,true);
// print_r($arr_categories_options['Bleaching Tray']);
// return 11;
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
                                        name="services[5][enclosed_with][impressions][]"
                                        id="additional_enclose_impressions_upper" @if($action=='edit' &&
                                        !empty($additional_data->impressions) &&
                                    in_array('upper',explode(',',$additional_data->impressions))) checked
                                    @endif>
                                    <label for="additional_enclose_impressions_upper">Upper</label>
                                </div>
                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="lower"
                                        name="services[5][enclosed_with][impressions][]"
                                        id="additional_impressions_lower" @if($action=='edit' &&
                                        !empty($additional_data->impressions) &&
                                    in_array('lower',explode(',',$additional_data->impressions)))
                                    checked @endif
                                    >
                                    <label for="additional_impressions_lower">Lower</label>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <label class="sub_label col-md-4">Study Models</label>
                            <div class="custom-control custom-checkbox col-md-8">

                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="upper"
                                        name="services[5][enclosed_with][study_model][]"
                                        id="additional_enclose_study_model_upper" @if($action=='edit' &&
                                        !empty($additional_data->study_models) &&
                                    in_array('upper',explode(',',$additional_data->study_models))) checked
                                    @endif>
                                    <label for="additional_enclose_study_model_upper">Upper</label>
                                </div>
                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="lower"
                                        name="services[5][enclosed_with][study_model][]"
                                        id="additional_enclose_study_model_lower" @if($action=='edit' &&
                                        !empty($additional_data->study_models) &&
                                    in_array('lower',explode(',',$additional_data->study_models))) checked
                                    @endif>
                                    <label for="additional_enclose_study_model_lower">Lower</label>
                                </div>

                            </div>
                        </div>
                        <div class="row skin skin-square">
                            <div class="col-md-1">
                                <input type="checkbox" value="1" name="services[5][enclosed_with][bite]"
                                    id="additional_enclose_bite" @if($action=='edit' &&
                                    isset($additional_data->have_bite) && $additional_data->have_bite ==
                                1) checked @endif>
                            </div>
                            <label class="sub_label col-md-4" for="additional_enclose_bite">Bite</label>
                        </div>
                        <div class="row skin skin-square custom_input">
                            <div class="col-md-1">
                                <input type="checkbox" value="1" name="services[5][enclosed_with][other_check]"
                                    id="additional_enclose_other_check" @if($action=='edit' &&
                                    isset($additional_data->other_info) &&
                                $additional_data->other_info
                                !=
                                null)
                                checked
                                @endif>
                            </div>
                            <label class="sub_label col-md-4" for="additional_enclose_other_check">Other</label>

                            <div class="col-md-7 form-control-enclose-other" style="margin: 0">
                                <input type="text" name="services[5][enclosed_with][other]" class="form-control"
                                    value="@if($action == 'edit' && isset($additional_data->other_info) && $additional_data->other_info != null){{$additional_data->other_info}}@endif">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card additional_further">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body">
                <div class="form-group">
                    <h5>Further
                        <a class="clear_textarea" data-clearId="additional_further">Clear</a>
                    </h5>

                    <div class="controls">
                        <textarea name="services[5][further]" id="additional_further"
                            class="textarea-fur">@if($action == 'edit' && isset($additional_data->further) && $additional_data->further != null){{$additional_data->further}}@endif</textarea>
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


                        <div class="upload_additional_upload_name"></div>
                        <div id="drag-and-drop-zone" class="dm-uploader"
                            onclick="performClickAddtional('additional_upload')">
                            <div class="btn btn-block">
                                <input class="field" id="additional_upload" name="services[5][files][]" multiple
                                    type="file">
                                <p><img src="{{url('images/plus.svg')}}"></p>
                                <p class="drag text-muted"></p>
                            </div>
                        </div>
                        <div>
                            @if(!empty($additional_data))
                            @if(!empty($additional_data->serviceFiles()))
                            @foreach ($additional_data->serviceFiles()->get() as $fil)
                            <li>- <a href="{{ url('/uploads/orders/'.$order->id.'/s5/'.$fil->file) }}"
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
            <div style="display:block" id="additionalServOrderInputs">
                <input type="hidden" value="" name="services[5][order]" />
            </div>
            <div class="card-body">
                <div class="form-group">
                    <h5>Order</h5>
                </div>

                <div class="row">
                    <div class="col-md-6">
                    </div>

                    <div class="col-md-3" id="additional_teeth_action_list">
                        <div class="service-category-btn additional-category-btn active">
                            <a href="#" id="additional_bleaching_tray_item" class="active"
                                data-divId="additional_bleaching_tray_div"> Bleaching Tray
                            </a>
                        </div>

                        <div class="service-category-btn additional-category-btn">
                            <a href="#" id="additional_night_guard_item" data-divId="additional_night_guard_div"> Night
                                Guard </a>
                        </div>


                    </div>

                    <div class="col-md-3" id="additional_teeth_action_options">

                        <div id="additional_bleaching_tray_div" class="options-div">
                            @php
                            $additonal_bleaching_options = \App\ServiceOption::where('service_category_id',14)->get();
                            @endphp

                            @foreach ($additonal_bleaching_options as $one_options)
                            @if(in_array($one_options->id,$active_options))
                            <div class="skin skin-square">
                                <input class="additional_bleaching_tray_option" type="checkbox"
                                    value="{{$one_options->id}}" name="services[5][order][Bleaching Tray][option][]"
                                    @if($action=='edit' && isset($arr_categories_options) && array_key_exists('Bleaching Tray', $arr_categories_options) &&
                                    in_array($one_options->id,$arr_categories_options["Bleaching Tray"]['option']))
                                checked
                                @endif>
                                <label class="display-inline">{{$one_options->name}}</label>
                            </div>
                            @endif
                            @endforeach
                        </div>

                        <div id="additional_night_guard_div" class="options-div" style="display: none">
                            @php
                            $additonal_bleaching_options = \App\ServiceOption::where('service_category_id',15)->get();
                            @endphp

                            @foreach ($additonal_bleaching_options as $one_options)
                            @if(in_array($one_options->id,$active_options))
                            <div class="skin skin-square">
                                <input class="additional_night_guard_option" type="checkbox"
                                    value="{{$one_options->id}}" name="services[5][order][Night Guard][option][]"
                                    @if($action=='edit' && isset($arr_categories_options) && array_key_exists('Night Guard', $arr_categories_options) &&
                                    in_array($one_options->id,$arr_categories_options['Night Guard']['option'])) checked
                                @endif>
                                <label class="display-inline">{{$one_options->name}}</label>
                            </div>
                            @endif
                            @endforeach

                            <label class="radio_label">Material type</label>

                            <div class="skin skin-square sub_radio_padding">
                                <input class="additional_night_guard_material_option" type="radio" value="Soft"
                                    name="services[5][order][Night Guard][material][]" @if($action=='edit' &&
                                    isset($arr_categories_options) && array_key_exists('Night Guard', $arr_categories_options) && array_key_exists('material',
                                    $arr_categories_options['Night Guard']) &&
                                    in_array('Soft',$arr_categories_options['Night Guard']['material'])) checked @endif>
                                <label class="display-inline">Soft</label>
                            </div>
                            <div class="skin skin-square sub_radio_padding">
                                <input class="additional_night_guard_material_option" type="radio" value="Hard"
                                    name="services[5][order][Night Guard][material][]" @if($action=='edit' &&
                                    isset($arr_categories_options) && array_key_exists('Night Guard', $arr_categories_options) && array_key_exists('material',
                                    $arr_categories_options['Night Guard']) &&
                                    in_array('Hard',$arr_categories_options['Night Guard']['material'])) checked @endif>
                                <label class="display-inline">Hard</label>
                            </div>
                            <div class="skin skin-square sub_radio_padding">
                                <input class="additional_night_guard_material_option" type="radio" value="Soft/Hard"
                                    name="services[5][order][Night Guard][material][]" @if($action=='edit' &&
                                    isset($arr_categories_options) && array_key_exists('Night Guard', $arr_categories_options) && array_key_exists('material',
                                    $arr_categories_options['Night Guard']) &&
                                    in_array('Soft/Hard',$arr_categories_options['Night Guard']['material'])) checked
                                    @endif>
                                <label class="display-inline">Soft/Hard</label>
                            </div>
                            <div class="skin skin-square sub_radio_padding">
                                <input class="additional_night_guard_material_option" type="radio" value="Bite plane"
                                    name="services[5][order][Night Guard][material][]" @if($action=='edit' &&
                                    isset($arr_categories_options) && array_key_exists('Night Guard', $arr_categories_options) && array_key_exists('material',
                                    $arr_categories_options['Night Guard']) && in_array('Bite
                                    plane',$arr_categories_options['Night Guard']['material'])) checked @endif>
                                <label class="display-inline">Bite plane</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>