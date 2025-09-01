<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12" id="left-form">
    <div class="card">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body">
                <div class="form-group">
                    <h5><strong>Enclosed with Case</strong></h5>

                    <div class="controls">
                        <div class="row">
                            <label class="sub_label col-md-4">Impressions</label>
                            <div class="custom-control custom-checkbox col-md-8">

                                <div class="skin skin-flat checkbox_inline">
                                    <input type="checkbox" value=""
                                           name="diagnostic_impressions_upper"
                                           id="diagnostic_impressions_upper">
                                    <label for="diagnostic_impressions_upper">Upper</label>
                                </div>
                                <div class="skin skin-flat checkbox_inline">
                                    <input type="checkbox" value=""
                                           name="diagnostic_impressions_lower"
                                           id="diagnostic_impressions_lower">
                                    <label for="diagnostic_impressions_lower">Lower</label>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <label class="sub_label col-md-4">Study Models</label>
                            <div class="custom-control custom-checkbox col-md-8">

                                <div class="skin skin-flat checkbox_inline">
                                    <input type="checkbox" value=""
                                           name="diagnostic_study_model_upper"
                                           id="diagnostic_study_model_upper">
                                    <label for="diagnostic_study_model_upper">Upper</label>
                                </div>
                                <div class="skin skin-flat checkbox_inline">
                                    <input type="checkbox" value=""
                                           name="diagnostic_study_model_lower"
                                           id="diagnostic_study_model_lower">
                                    <label for="diagnostic_study_model_lower">Lower</label>
                                </div>

                            </div>
                        </div>


                        <div class="skin skin-flat checkbox_inline">
                            <input type="checkbox" value=""
                                   name="diagnostic_bite"
                                   id="diagnostic_bite">
                            <label for="diagnostic_bite">Bite</label>
                        </div>


                        <div class="skin skin-flat custom_input" style="margin: 0">
                            <div class="row" style="    margin-left: 0px;">
                                <div class="col-md-5">
                                    <input type="checkbox" value=""
                                           name="diagnostic_other_check"
                                           id="diagnostic_other_check">
                                    <label for="diagnostic_other_check">Other</label>
                                </div>
                                <div class="col-md-7 form-control-parent" style="margin: 0">
                                    <input type="text" name="diagnostic_other" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body">
                <div class="form-group">
                    <h5><strong>Further</strong> <a class="clear_textarea"
                                                    data-clearId="diagnostic_futher_textarea">Clear</a>
                    </h5>

                    <div class="controls">
                                                        <textarea name="diagnostic_futher"
                                                                  id="diagnostic_futher_textarea"
                                                                  class="form-control"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body">
                <div class="form-group">
                    <h5><strong>Upload</strong></h5>

                    <div class="controls">

                        <div class="upload_diagnostic_upload_name"></div>

                        <div id="drag-and-drop-zone" class="dm-uploader"
                             onclick="$('#diagnostic_upload').click()">

                            <div class="btn btn-block">
                                <input class="field" id="diagnostic_upload"
                                       name="diagnostic_upload" type="file"/>

                                <p><img src="{{url('public/images/plus.svg')}}"></p>
                                <p class="drag text-muted"></p>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12" id="right-form">

    <div class="card">
        <div class="card-content collapse show validation-wrapper">
            <div class="card-body">
                <div class="form-group">
                    <h5><strong>Order</strong></h5>
                </div>

                <div class="row">
                    <div class="col-md-6">

                        <div class="row dental-charting" id="diagnostic_teeth" style="display: none">

                            <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12" id="diagnostic_chart">
                                @include('dent.order.dental_arche_tab1')
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12" id="diagnostic_teeth_list">
                            </div>


                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="teeth_option_menu">
                            <a href="#" id="diagnostic_study_model_item" class="active"
                               data-divId="diagnostic_study_model_div"> Study Model </a>
                        </div>
                        <div class="teeth_option_menu">
                            <a href="#" id="diagnostic_study_waxup_item" data-divId="diagnostic_waxup_div"> Wax Up </a>
                        </div>
                    </div>

                    <div class="col-md-3 diagnostic_changing_div">
                        <div id="diagnostic_study_model_div" class="changing_div">
                            <div class="skin skin-flat checkbox_inline">
                                <input type="checkbox" value=""
                                       name="diagnostic_study_model_upper"
                                       id="diagnostic_study_model_upper">
                                <label for="diagnostic_study_model_upper">Upper</label>
                            </div>
                            <div class="skin skin-flat checkbox_inline">
                                <input type="checkbox" value=""
                                       name="diagnostic_study_model_lower"
                                       id="diagnostic_study_model_lower">
                                <label for="diagnostic_study_model_lower">Lower</label>
                            </div>
                        </div>

                        <div id="diagnostic_waxup_div" style="display: none" class="changing_div"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>