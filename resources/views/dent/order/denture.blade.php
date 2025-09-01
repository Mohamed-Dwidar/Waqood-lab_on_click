@php
    $denture_data = [] ;
    if($action == 'edit'){

    foreach ($order->orderServices as $one_service) {
    if($one_service->service_id != 4) continue ;
    $denture_data = $one_service;
    $arr_categories_options = json_decode($denture_data->categories_options,true);
    // print_r($denture_data->categories_options);
    // print_r($arr_categories_options);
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
                                           name="services[4][enclosed_with][impressions][]"
                                           id="denture_enclose_impressions_upper" @if($action=='edit' &&
                                        !empty($denture_data->impressions) &&
                                    in_array('upper',explode(',',$denture_data->impressions))) checked
                                            @endif>
                                    <label for="denture_enclose_impressions_upper">Upper</label>
                                </div>
                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="lower"
                                           name="services[4][enclosed_with][impressions][]"
                                           id="denture_impressions_lower"
                                           @if($action=='edit' && !empty($denture_data->impressions) &&
                                       in_array('lower',explode(',',$denture_data->impressions)))
                                           checked @endif
                                    >
                                    <label for="denture_impressions_lower">Lower</label>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <label class="sub_label col-md-4">Study Models</label>
                            <div class="custom-control custom-checkbox col-md-8">

                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="upper"
                                           name="services[4][enclosed_with][study_model][]"
                                           id="denture_enclose_study_model_upper" @if($action=='edit' &&
                                        !empty($denture_data->study_models) &&
                                    in_array('upper',explode(',',$denture_data->study_models))) checked
                                            @endif>
                                    <label for="denture_enclose_study_model_upper">Upper</label>
                                </div>
                                <div class="skin skin-square checkbox_inline">
                                    <input type="checkbox" value="lower"
                                           name="services[4][enclosed_with][study_model][]"
                                           id="denture_enclose_study_model_lower" @if($action=='edit' &&
                                        !empty($denture_data->study_models) &&
                                    in_array('lower',explode(',',$denture_data->study_models))) checked
                                            @endif>
                                    <label for="denture_enclose_study_model_lower">Lower</label>
                                </div>

                            </div>
                        </div>
                        <div class="row skin skin-square">
                            <div class="col-md-1">
                                <input type="checkbox" value="1" name="services[4][enclosed_with][bite]"
                                       id="denture_enclose_bite" @if($action=='edit' && isset($denture_data->have_bite) &&
                                $denture_data->have_bite ==
                                1) checked @endif>
                            </div>
                            <label class="sub_label col-md-4" for="denture_enclose_bite">Bite</label>
                        </div>
                        <div class="row skin skin-square custom_input">
                            <div class="col-md-1">
                                <input type="checkbox" value="1" name="services[4][enclosed_with][other_check]"
                                       id="denture_enclose_other_check" @if($action=='edit' &&
                                    isset($denture_data->other_info) && $denture_data->other_info !=
                                null)
                                       checked
                                        @endif>
                            </div>
                            <label class="sub_label col-md-4" for="denture_enclose_other_check">Other</label>

                            <div class="col-md-7 form-control-enclose-other" style="margin: 0">
                                <input type="text" name="services[4][enclosed_with][other]" class="form-control"
                                       value="@if($action == 'edit' && isset($denture_data->other_info) && $denture_data->other_info != null){{$denture_data->other_info}}@endif">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card denture_further">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body">
                <div class="form-group">
                    <h5>Further
                        <a class="clear_textarea" data-clearId="denture_further">Clear</a>
                    </h5>

                    <div class="controls">
                        <textarea name="services[4][further]" id="denture_further"
                                  class="textarea-fur">@if($action == 'edit' && isset($denture_data->further) && $denture_data->further != null){{$denture_data->further}}@endif</textarea>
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


                        <div class="upload_denture_upload_name"></div>
                        <div id="drag-and-drop-zone" class="dm-uploader"
                             onclick="performClickDenture('denture_upload')">
                            <div class="btn btn-block">
                                <input class="field" id="denture_upload" name="services[4][files][]" multiple
                                       type="file">
                                <p><img src="{{url('images/plus.svg')}}"></p>
                                <p class="drag text-muted"></p>
                            </div>
                        </div>
                        <div>
                            @if(!empty($denture_data))
                                @if(!empty($denture_data->serviceFiles()))
                                    @foreach ($denture_data->serviceFiles()->get() as $fil)
                                        <li>- <a href="{{ url('/uploads/orders/'.$order->id.'/s4/'.$fil->file) }}"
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
            <div style="display:block" id="bridgeServOrderInputs">
                {{-- @if($action == 'edit' && isset($denture_data->categories_options) && $denture_data->categories_options != null){{$denture_data->categories_options}}@endif
                --}}
                <input type="hidden" name="services[4][order]" id="dentureServOrder"
                       value="@if($action == 'edit' && isset($denture_data->categories_options) && $denture_data->categories_options != null){{$denture_data->categories_options}}@endif"/>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <h5>Order</h5>
                </div>

                <div class="row left-tabs">
                    <ul class="nav nav-tabs no-hover-bg nav-underline justify-content-end">
                        <li class="nav-item">
                            <a class="nav-link active show" id="base-tab31" data-toggle="tab" aria-controls="tab31"
                               href="#tab31">Complete</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="base-tab32" data-toggle="tab" aria-controls="tab32"
                               href="#tab32">Partials</a>
                        </li>
                    </ul>


                    <div class="tab-content col-md-12">

                        <!-- Complete TAB -->
                        <div role="tabpanel" class="tab-pane active show" id="tab31" aria-expanded="true"
                             aria-labelledby="base-tab31">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row dental-charting" id="denture_complete_teeth">
                                        <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12" id="denture_complete_chart">
                                            @include('dent.order.dental_arche_tab1')
                                            <a href="#" class="btn btn-outline-info complete_maxillary">Maxillary</a>
                                            <a href="#" class="btn btn-outline-info complete_mandibular">Mandibular</a>
                                            <input type="hidden" name="denture_complete_choose_maxillary"
                                                   id="denture_complete_choose_maxillary" value="0">
                                            <input type="hidden" name="denture_complete_choose_mandibular"
                                                   id="denture_complete_choose_mandibular" value="0">
                                            <!--<label style="display: none" class="denture_complete_teeth_select_label">Select Teeth</label>-->
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12"></div>
                                    </div>
                                </div>

                                <div class="col-md-3" id="denture_complete_teeth_action_list" style="display: none">
                                    <div class="service-category-btn denture_complete-category-btn"
                                         style="display: none">
                                        <a href="#" id="denture_complete_arch_item"
                                           data-divId="denture_complete_arch_div"> Arch
                                        </a>
                                    </div>

                                    <div class="service-category-btn denture_complete-category-btn active">
                                        <a href="#" id="denture_complete_order_item" class="active"
                                           data-divId="denture_complete_order_div"> Order </a>
                                    </div>

                                    <div class="service-category-btn denture_complete-category-btn">
                                        <a href="#" id="denture_complete_teeth_selection_item"
                                           data-divId="denture_complete_teeth_selection_div">
                                            Teeth Selection </a>
                                    </div>

                                </div>

                                <div class="col-md-3" id="denture_complete_teeth_action_options" style="display: none">

                                    <div id="denture_complete_arch_div" class="options-div" style="display: none">
                                        @php
                                            $denture_complete_arch_options =
                                            \App\ServiceOption::where('service_category_id',12)->get();
                                        @endphp

                                        @foreach ($denture_complete_arch_options as $one_options)
                                            @if(in_array($one_options->id,$active_options))
                                                <div class="skin skin-square">
                                                    <input type="checkbox" name="denture_complete_arch_option"
                                                           value="{{$one_options->id}}"
                                                           class="denture_complete_arch_option">
                                                    <label class="display-inline">{{$one_options->name}}</label>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>

                                    <div id="denture_complete_order_div" class="options-div" style="display: none">
                                        <div class="skin skin-square">
                                            <input class="denture_complete_order_option" type="checkbox"
                                                   value="Custom tray" name="denture_complete_order_option">
                                            <label class="display-inline">Custom tray</label>
                                        </div>
                                        <div class="skin skin-square">
                                            <input class="denture_complete_order_option" type="checkbox"
                                                   value="Base plate and Bite rim" name="denture_complete_order_option">
                                            <label class="display-inline">Base plate and Bite rim</label>
                                        </div>
                                        <div class="skin skin-square">
                                            <input class="denture_complete_order_option" type="checkbox"
                                                   value="Set-up(Try-in)" name="denture_complete_order_option">
                                            <label class="display-inline">Set-up(Try-in)</label>
                                        </div>
                                        <div class="skin skin-square">
                                            <input class="denture_complete_order_option" type="checkbox"
                                                   value="Immediate/ Surgical Denture"
                                                   name="denture_complete_order_option">
                                            <label class="display-inline">Immediate/ Surgical Denture</label>
                                        </div>
                                        <div class="skin skin-square">
                                            <input class="denture_complete_order_option" type="checkbox"
                                                   value="Finishing" name="denture_complete_order_option">
                                            <label class="display-inline">Finishing</label>
                                        </div>
                                    </div>

                                    <div id="denture_complete_teeth_selection_div" class="options-div"
                                         style="display: none;border: none">
                                        <label class="radio_label">Teeth material</label>

                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_complete_night_teeth_material_option" type="radio"
                                                   value="Acrylic" name="denture_complete_night_teeth_material_option">
                                            <label class="display-inline">Acrylic</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_complete_night_teeth_material_option" type="radio"
                                                   value="Porcelain"
                                                   name="denture_complete_night_teeth_material_option">
                                            <label class="display-inline">Porcelain</label>
                                        </div>

                                        <label class="radio_label">Anterior teeth <a class="clear_textarea"
                                                                                     data-clearId="denture_complete_anterior_teeth_value">Clear</a></label>
                                        <div class="sub_radio_padding">
                                            <input type="text" id="denture_complete_anterior_teeth_value"
                                                   name="denture_complete_anterior_teeth_value"
                                                   class="denture_complete_anterior_teeth_value">
                                        </div>

                                        <label class="radio_label">Posterior teeth</label>

                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_complete_posterior_teeth_material_option" type="radio"
                                                   value="Anatomic 33"
                                                   name="denture_complete_posterior_teeth_material_option">
                                            <label class="display-inline">Anatomic 33</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_complete_posterior_teeth_material_option" type="radio"
                                                   value="Semi anatomic 20"
                                                   name="denture_complete_posterior_teeth_material_option">
                                            <label class="display-inline">Semi anatomic 20</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_complete_posterior_teeth_material_option" type="radio"
                                                   value="Nonanatomic 0"
                                                   name="denture_complete_posterior_teeth_material_option">
                                            <label class="display-inline">Nonanatomic 0</label>
                                        </div>
                                    </div>


                                </div>

                            </div>

                        </div>

                        <!-- Partials TAB -->
                        <div class="tab-pane" id="tab32" aria-labelledby="base-tab32">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row dental-charting" id="denture_partial_teeth">
                                        <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12" id="denture_partial_chart">
                                            @include('dent.order.dental_arche_tab1')
                                            <a href="#" class="btn btn-outline-info partial_maxillary">Maxillary</a>
                                            <a href="#" class="btn btn-outline-info partial_mandibular">Mandibular</a>
                                            <input type="hidden" name="denture_partial_choose_maxillary"
                                                   id="denture_partial_choose_maxillary" value="0">
                                            <input type="hidden" name="denture_partial_choose_mandibular"
                                                   id="denture_partial_choose_mandibular" value="0">
                                            <label style="display: none"
                                                   class="denture_partial_teeth_select_label">Select
                                                Missing Teeth</label>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12" style="text-align: center">
                                            <div class="denture_partial_teeth_list" id="denture_partial_teeth_list">
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" id="denture_partial_teeth_action_list" style="display: none">
                                    <div class="service-category-btn denture_partial-category-btn"
                                         style="display: none">
                                        <a href="#" id="denture_partial_arch_item"
                                           data-divId="denture_partial_arch_div"> Arch
                                        </a>
                                    </div>

                                    <div class="service-category-btn denture_partial-category-btn active">
                                        <a href="#" id="denture_partial_order_item" class="active"
                                           data-divId="denture_partial_order_div"> Order </a>
                                    </div>

                                    <div class="service-category-btn denture_partial-category-btn">
                                        <a href="#" id="denture_base_material_item"
                                           data-divId="denture_base_material_div"> Denture Base Material *</a>
                                    </div>

                                    <div class="service-category-btn denture_partial-category-btn">
                                        <a href="#" id="denture_partial_teeth_selection_item"
                                           data-divId="denture_partial_teeth_selection_div">
                                            Teeth Selection </a>
                                    </div>

                                    <div class="service-category-btn denture_partial-category-btn">
                                        <a href="#" id="denture_component_design_item"
                                           data-divId="denture_component_design_div"> Components Design </a>
                                    </div>

                                </div>

                                <div class="col-md-3" id="denture_partial_teeth_action_options" style="display: none">

                                    <div id="denture_partial_arch_div" class="options-div" style="display: none">
                                        <div class="skin skin-square">
                                            <input class="denture_partial_arch_option" type="checkbox" value="Upper"
                                                   name="denture_partial_arch_option">
                                            <label class="display-inline">Upper</label>
                                        </div>
                                        <div class="skin skin-square">
                                            <input class="denture_partial_arch_option" type="checkbox" value="Lower"
                                                   name="denture_partial_arch_option">
                                            <label class="display-inline">Lower</label>
                                        </div>
                                    </div>

                                    <div id="denture_partial_order_div" class="options-div" style="display: none">
                                        <div class="skin skin-square">
                                            <input class="denture_partial_order_option" type="checkbox"
                                                   value="Custom tray" name="denture_partial_order_option">
                                            <label class="display-inline">Custom tray</label>
                                        </div>
                                        <div class="skin skin-square">
                                            <input class="denture_partial_order_option" type="checkbox"
                                                   value="Base plate and Bite rim" name="denture_partial_order_option">
                                            <label class="display-inline">Base plate and Bite rim</label>
                                        </div>
                                        <div class="skin skin-square">
                                            <input class="denture_partial_order_option" type="checkbox"
                                                   value="Set-up(Try-in)" name="denture_partial_order_option">
                                            <label class="display-inline">Set-up(Try-in)</label>
                                        </div>
                                        <div class="skin skin-square">
                                            <input class="denture_partial_order_option" type="checkbox"
                                                   value="Immediate/ Surgical Denture"
                                                   name="denture_partial_order_option">
                                            <label class="display-inline">Immediate/ Surgical Denture</label>
                                        </div>
                                        <div class="skin skin-square">
                                            <input class="denture_partial_order_option" type="checkbox"
                                                   value="Finishing" name="denture_partial_order_option">
                                            <label class="display-inline">Finishing</label>
                                        </div>
                                    </div>

                                    <div id="denture_partial_teeth_selection_div" class="options-div"
                                         style="display: none;border: none">
                                        <label class="radio_label">Teeth material</label>

                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_teeth_material_option" type="radio"
                                                   value="Acrylic" name="denture_partial_teeth_material_option">
                                            <label class="display-inline">Acrylic</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_teeth_material_option" type="radio"
                                                   value="Porcelain" name="denture_partial_teeth_material_option">
                                            <label class="display-inline">Porcelain</label>
                                        </div>

                                        <label class="radio_label">Anterior teeth <a class="clear_textarea"
                                                                                     data-clearId="denture_partial_anterior_teeth_value">Clear</a></label>
                                        <div class="sub_radio_padding">
                                            <input type="text" id="denture_partial_anterior_teeth_value"
                                                   name="denture_partial_anterior_teeth_value"
                                                   class="denture_partial_anterior_teeth_value">
                                        </div>

                                        <label class="radio_label">Posterior teeth</label>

                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_posterior_teeth_material_option" type="radio"
                                                   value="Anatomic 33"
                                                   name="denture_partial_posterior_teeth_material_option">
                                            <label class="display-inline">Anatomic 33</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_posterior_teeth_material_option" type="radio"
                                                   value="Semi anatomic 20"
                                                   name="denture_partial_posterior_teeth_material_option">
                                            <label class="display-inline">Semi anatomic 20</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_posterior_teeth_material_option" type="radio"
                                                   value="Nonanatomic 0"
                                                   name="denture_partial_posterior_teeth_material_option">
                                            <label class="display-inline">Nonanatomic 0</label>
                                        </div>
                                    </div>

                                    <div id="denture_base_material_div" class="options-div" style="display: none;">
                                        @php
                                            $denture_partial_base_material_options =
                                            \App\ServiceOption::where('service_category_id',13)->get();
                                        @endphp

                                        @foreach ($denture_partial_base_material_options as $one_options)
                                            @if(in_array($one_options->id,$active_options))
                                                <div class="skin skin-square">
                                                    <input type="radio" name="denture_partial_base_material_option"
                                                           value="{{$one_options->id}}"
                                                           class="denture_partial_base_material_option">
                                                    <label class="display-inline">{{$one_options->name}}</label>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>

                                    <div id="denture_component_design_div" class="options-div"
                                         style="display: none;border: none">
                                        <label class="radio_label">Upper Major connector</label>

                                        <!--<div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_upper_connector_component_design_option"
                                                type="radio" value="Lingual bar"
                                                name="denture_partial_upper_connector_component_design_option">
                                            <label class="display-inline">Lingual bar</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_upper_connector_component_design_option"
                                                type="radio" value="Labial bar"
                                                name="denture_partial_upper_connector_component_design_option">
                                            <label class="display-inline">Labial bar</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_upper_connector_component_design_option"
                                                type="radio" value="Lingual plate"
                                                name="denture_partial_upper_connector_component_design_option">
                                            <label class="display-inline">Lingual plate</label>
                                        </div>-->
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_upper_connector_component_design_option"
                                                   type="radio" value="Palatal bar"
                                                   name="denture_partial_upper_connector_component_design_option">
                                            <label class="display-inline">Palatal bar</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_upper_connector_component_design_option"
                                                   type="radio" value="Palatal strap"
                                                   name="denture_partial_upper_connector_component_design_option">
                                            <label class="display-inline">Palatal strap</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_upper_connector_component_design_option"
                                                   type="radio" value="U-shaped connector"
                                                   name="denture_partial_upper_connector_component_design_option">
                                            <label class="display-inline">U-shaped connector</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_upper_connector_component_design_option"
                                                   type="radio" value="Anterior posterior palatal strap"
                                                   name="denture_partial_upper_connector_component_design_option">
                                            <label class="display-inline">Anterior posterior palatal strap</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_upper_connector_component_design_option"
                                                   type="radio" value="Complete palatal plate"
                                                   name="denture_partial_upper_connector_component_design_option">
                                            <label class="display-inline">Complete palatal plate</label>
                                        </div>


                                        <div class="row" style="margin: 0;">
                                            <label class="radio_label col-md-5" style="margin: 0;padding-left: 0">Rest
                                                seat </label>
                                            <div class="col-md-7 seat_textbox">
                                                <input type="text" name="denture_partial_seat_component_text"
                                                       class="form-control">
                                            </div>
                                        </div>

                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_seat_component_design_option" type="checkbox"
                                                   value="Occlusal rest"
                                                   name="denture_partial_seat_component_design_option">
                                            <label class="display-inline">Occlusal rest</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_seat_component_design_option" type="checkbox"
                                                   value="Lingual rest"
                                                   name="denture_partial_seat_component_design_option">
                                            <label class="display-inline">Lingual rest</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_seat_component_design_option" type="checkbox"
                                                   value="Incisal rest"
                                                   name="denture_partial_seat_component_design_option">
                                            <label class="display-inline">Incisal rest</label>
                                        </div>

                                        <label class="radio_label">Lower Major connector</label>

                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_lower_connector_component_design_option"
                                                   type="radio" value="Lingual bar"
                                                   name="denture_partial_lower_connector_component_design_option">
                                            <label class="display-inline">Lingual bar</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_lower_connector_component_design_option"
                                                   type="radio" value="Labial bar"
                                                   name="denture_partial_lower_connector_component_design_option">
                                            <label class="display-inline">Labial bar</label>
                                        </div>
                                        <div class="skin skin-square sub_radio_padding">
                                            <input class="denture_partial_lower_connector_component_design_option"
                                                   type="radio" value="Lingual plate"
                                                   name="denture_partial_lower_connector_component_design_option">
                                            <label class="display-inline">Lingual plate</label>
                                        </div>

                                    </div>

                                </div>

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


            if ($('#dentureServOrder').val() != '') {
                //load Edit JSON
                New_Case_Denture_Partial.load_tooth_setting(JSON.parse($('#dentureServOrder').val()));

                //load complete values ui
                if (New_Case_Denture_Partial.tooth_setting_exists('complete') == true && New_Case_Denture_Partial.denture_settings['complete'].maxillary == true) {
                    $(".complete_maxillary").trigger("click");
                }
                if (New_Case_Denture_Partial.tooth_setting_exists('complete') == true && New_Case_Denture_Partial.denture_settings['complete'].mandibular == true) {
                    $(".complete_mandibular").trigger("click");
                }


                if (New_Case_Denture_Partial.tooth_setting_exists('complete') == true && New_Case_Denture_Partial.denture_settings['complete'].denture_complete_arch_option !== undefined) {
                    New_Case_Denture_Partial.denture_settings['complete'].denture_complete_arch_option.forEach(function (entry) {
                        $('.denture_complete_arch_option:checkbox[name=denture_complete_arch_option][value="' + entry + '"]').iCheck('check');

                    });
                }

                if (New_Case_Denture_Partial.tooth_setting_exists('complete') == true && New_Case_Denture_Partial.denture_settings['complete'].denture_complete_night_teeth_material_option !== undefined) {
                    $('.denture_complete_night_teeth_material_option:radio[name=denture_complete_night_teeth_material_option][value="' + New_Case_Denture_Partial.denture_settings['complete'].denture_complete_night_teeth_material_option + '"]').iCheck('check');
                }
                if (New_Case_Denture_Partial.tooth_setting_exists('complete') == true && New_Case_Denture_Partial.denture_settings['complete'].denture_complete_posterior_teeth_material_option !== undefined) {
                    $('.denture_complete_posterior_teeth_material_option:radio[name=denture_complete_posterior_teeth_material_option][value="' + New_Case_Denture_Partial.denture_settings['complete'].denture_complete_posterior_teeth_material_option + '"]').iCheck('check');
                }
                if (New_Case_Denture_Partial.tooth_setting_exists('complete') == true && New_Case_Denture_Partial.denture_settings['complete'].denture_complete_anterior_teeth_value !== undefined) {
                    $('.denture_complete_anterior_teeth_value').val(New_Case_Denture_Partial.denture_settings['complete'].denture_complete_anterior_teeth_value);
                }

                teeth_selected_up = [];teeth_selected_down=[];
                if (New_Case_Denture_Partial.tooth_setting_exists('partial_up') == true
                    && New_Case_Denture_Partial.denture_settings['partial_up'].selected_teeth != undefined){

                     teeth_selected_up = New_Case_Denture_Partial.denture_settings['partial_up'].selected_teeth;
                }

                if (New_Case_Denture_Partial.tooth_setting_exists('partial_down') == true
                    && New_Case_Denture_Partial.denture_settings['partial_down'].selected_teeth != undefined){

                    teeth_selected_down = New_Case_Denture_Partial.denture_settings['partial_down'].selected_teeth;
                }


                //load partial values ui
                var max_tooth_exsit = false;
                teeth_selected_up.forEach(function (toothNumber) {

                        if (max_tooth_exsit == false) {
                            $(".partial_maxillary").trigger("click");
                            max_tooth_exsit = true;
                        }

                        $("#denture_partial_chart path[class*='tooth-" + toothNumber + "-parent']").trigger("click", [true]);
                });

                var man_tooth_exsit = false;
                teeth_selected_down.forEach(function (toothNumber) {
                        if (man_tooth_exsit == false) {
                            $(".partial_mandibular").trigger("click");
                            man_tooth_exsit = true;
                        }

                        $("#denture_partial_chart path[class*='tooth-" + toothNumber + "-parent']").trigger("click", [true]);
                });

                New_Case_Denture_Partial.load_options_into_radios_up();
                New_Case_Denture_Partial.load_options_into_radios_down();
            }
            <?php } ?>
        });
    </script>

@endpush