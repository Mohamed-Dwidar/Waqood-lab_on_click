@php
$diagnostic_data = [] ;
$arr_categories_options = [] ;
if($action == 'edit'){
foreach ($order->orderServices as $one_service) {
if($one_service->service_id != 1) continue ;
$diagnostic_data = $one_service;
$arr_categories_options = json_decode($diagnostic_data->categories_options,true);
}

// print_r($diagnostic_data);
// exit;
// print_r($one_service);
// exit;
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
                                        name="services[1][enclosed_with][impressions][]"
                                        id="diagnostic_enclose_impressions_upper" @if($action=='edit' &&
                                        !empty($diagnostic_data->impressions) &&
                                    in_array('upper',explode(',',$diagnostic_data->impressions))) checked
                                    @endif>
                                    <label for="diagnostic_enclose_impressions_upper">Upper</label>
                                </div>
                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="lower"
                                        name="services[1][enclosed_with][impressions][]"
                                        id="diagnostic_impressions_lower" @if($action=='edit' &&
                                        !empty($diagnostic_data->impressions) &&
                                    in_array('lower',explode(',',$diagnostic_data->impressions))) checked @endif
                                    >
                                    <label for="diagnostic_impressions_lower">Lower</label>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <label class="sub_label col-md-4">Study Models</label>
                            <div class="custom-control custom-checkbox col-md-8">

                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="upper"
                                        name="services[1][enclosed_with][study_model][]"
                                        id="diagnostic_enclose_study_model_upper" @if($action=='edit' &&
                                        !empty($diagnostic_data->study_models) &&
                                    in_array('upper',explode(',',$diagnostic_data->study_models))) checked
                                    @endif>
                                    <label for="diagnostic_enclose_study_model_upper">Upper</label>
                                </div>
                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="lower"
                                        name="services[1][enclosed_with][study_model][]"
                                        id="diagnostic_enclose_study_model_lower" @if($action=='edit' &&
                                        !empty($diagnostic_data->study_models) &&
                                    in_array('lower',explode(',',$diagnostic_data->study_models))) checked
                                    @endif>
                                    <label for="diagnostic_enclose_study_model_lower">Lower</label>
                                </div>

                            </div>
                        </div>
                        <div class="row skin skin-square">
                            <div class="col-md-1">
                                <input type="checkbox" value="1" name="services[1][enclosed_with][bite]"
                                    id="diagnostic_enclose_bite" @if($action=='edit' &&
                                    !empty($diagnostic_data->have_bite) && $diagnostic_data->have_bite ==
                                1) checked @endif>
                            </div>
                            <label class="sub_label col-md-4" for="diagnostic_enclose_bite">Bite</label>
                        </div>
                        <div class="row skin skin-square custom_input">
                            <div class="col-md-1">
                                <input type="checkbox" value="1" name="services[1][enclosed_with][other_check]"
                                    id="diagnostic_enclose_other_check" @if($action=='edit' &&
                                    !empty($diagnostic_data->other_info) && $diagnostic_data->other_info !=
                                null)
                                checked
                                @endif>
                            </div>
                            <label class="sub_label col-md-4" for="diagnostic_enclose_other_check">Other</label>

                            <div class="col-md-7 form-control-enclose-other" style="margin: 0">
                                <input type="text" name="services[1][enclosed_with][other]" class="form-control"
                                    value="@if($action == 'edit' &&
                                    !empty($diagnostic_data->other_info) && $diagnostic_data->other_info != null){{$diagnostic_data->other_info}}@endif">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card diagnostic_further">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body">
                <div class="form-group">
                    <h5>Further
                        <a class="clear_textarea" data-clearId="diagnostic_further">Clear</a>
                    </h5>

                    <div class="controls">
                        <textarea name="services[1][further]" id="diagnostic_further"
                            class="textarea-fur">@if($action == 'edit' && 
                            !empty($diagnostic_data->further) && $diagnostic_data->further != null){{$diagnostic_data->further}}@endif</textarea>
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


                        <div class="upload_diagnostic_upload_name"></div>
                        <div id="drag-and-drop-zone" class="dm-uploader" onclick="performClick('diagnostic_upload');">
                            <div class="btn btn-block">
                                <input class="field" id="diagnostic_upload" name="services[1][files][]" multiple
                                    type="file">
                                <p><img src="{{url('images/plus.svg')}}"></p>
                                <p class="drag text-muted"></p>
                            </div>
                        </div>
                        <div>
                            @if(!empty($diagnostic_data))
                            @if(!empty($diagnostic_data->serviceFiles()))
                            @foreach ($diagnostic_data->serviceFiles()->get() as $fil)
                            <li>- <a href="{{ url('/uploads/orders/'.$order->id.'/s1/'.$fil->file) }}"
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

                <div class="row">
                    <div class="col-md-6">
                        <div class="row dental-charting" id="diagnostic_teeth" style="display: none">
                            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12" id="diagnostic_chart">
                                @include('dent.order.dental_arche_tab1')
                                <input type="hidden"
                                    value="@if($action == 'edit' && is_array($arr_categories_options) && array_key_exists(2, $arr_categories_options) && is_array($arr_categories_options[2]['teeth'])){{implode(',',$arr_categories_options[2]['teeth'])}}@endif"
                                    name="services[1][cat][2]" id="waxup_tooth" />
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 diagnostic_teeth_list"
                                id="diagnostic_teeth_list">

                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="service-category-btn diagnostic-category-btn active">
                            <a href="#" id="diagnostic_study_model_item" class="active"
                                data-divId="diagnostic_study_model_div"> Study Model
                                <span></span>
                            </a>
                        </div>
                        <div class="service-category-btn diagnostic-category-btn">
                            <a href="#" id="diagnostic_study_waxup_item" data-divId="diagnostic_waxup_div"> Wax Up
                                <span></span>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div id="diagnostic_study_model_div" class="options-div diagnostic_study_model_options_div">

                            @if(in_array(1,$active_options))
                            <div class="skin skin-square display-block">
                                <input type="checkbox" value="1" name="services[1][cat][1][]"
                                    id="diagnostic_study_model_upper" class="diagnostic_study_model_options_check"
                                    label="Upper" @if($action=='edit' && array_key_exists(1, $arr_categories_options) &&
                                    in_array(1,$arr_categories_options[1])) checked @endif>
                                <label for="diagnostic_study_model_upper" class="display-inline"
                                    $arr_categories_options>Upper</label>
                            </div>
                            @endif

                            @if(in_array(2,$active_options))
                            <div class="skin skin-square display-block">
                                <input type="checkbox" value="2" name="services[1][cat][1][]"
                                    id="diagnostic_study_model_lower" class="diagnostic_study_model_options_check"
                                    label="Lower" @if($action=='edit' && array_key_exists(1, $arr_categories_options) &&
                                    in_array(2,$arr_categories_options[1])) checked @endif>
                                <label for="diagnostic_study_model_lower" class="display-inline">Lower</label>
                            </div>
                            @endif
                        </div>

                        <div id="diagnostic_waxup_div" style="display: none" class="options-div"></div>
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
            //load  ui
            var tooth_selected = $('#waxup_tooth').val().split(',');
            $('#waxup_tooth').val('');
            tooth_selected.forEach(function (select_tooth_number) {
                diagnostic_tooth_load(select_tooth_number);
            });
            <?php } ?>
        });
</script>

@endpush