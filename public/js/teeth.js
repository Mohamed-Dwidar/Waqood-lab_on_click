/*
   ////////////////////////////////////////////////// General Functions for all teeth Chart ///////////////////////////////////
    */

//tooth mouse over function
$("path[class*='tooth-']").mouseover(function () {

    var myClasses = this.classList;
    $('.' + myClasses[0] + '-parent').addClass('teeth_hover');
    $('.' + myClasses[0]).addClass('teeth_hover_noparent');

});

//tooth mouse leave function
$("path[class*='tooth-']").mouseleave(function () {

    var myClasses = this.classList;
    $('.' + myClasses[0] + '-parent').removeClass('teeth_hover');
    $('.' + myClasses[0]).removeClass('teeth_hover_noparent');

});


//tooth card mouse over function
function card_teeth_hover(that) {
    $('.' + $(that).attr('id') + '-parent').addClass('teeth_selected_with_card_action');
    $('.' + $(that).attr('id')).addClass('teeth_selected_with_card_action_noparent');
}

//tooth card mouse leave function
function card_teeth_leave(that) {
    $('.' + $(that).attr('id') + '-parent').removeClass('teeth_selected_with_card_action');
    $('.' + $(that).attr('id')).removeClass('teeth_selected_with_card_action_noparent');
}


/*
////////////////////////////////////////////////// Diagnostic Chart ///////////////////////////////////
 */
//
//diagnostic chart select teeth click action
$("#diagnostic_chart path[class*='tooth-']").click(function (e) {

    var myClasses = this.classList;
    var toothNumber = myClasses[0].replace('tooth-', '', myClasses[0]);


    if ($('#diagnostic_teeth_list #' + myClasses[0]).length == 0) {
        $('#diagnostic_chart .' + myClasses[0] + '-parent').addClass('teeth_selected');
        $('#diagnostic_chart .' + myClasses[0]).addClass('teeth_selected_noparent');
        $('#diagnostic_teeth_list').append('<div class="teeth_box" id="' + myClasses[0] + '" onmouseover="card_teeth_hover(this)" onmouseleave="card_teeth_leave(this)">' + myClasses[0].replace('tooth-', '', myClasses[0]) + '</div>');

        $('#waxup_tooth').val($('#waxup_tooth').val() + ',' + toothNumber);

    } else {

        $('#diagnostic_chart .' + myClasses[0] + '-parent').removeClass('teeth_selected');
        $('#diagnostic_chart .' + myClasses[0]).removeClass('teeth_selected_noparent');
        $('#diagnostic_teeth_list #' + myClasses[0]).remove();

        $('#waxup_tooth').val($('#waxup_tooth').val().replace(',' + toothNumber, ''));

    }

});

function diagnostic_tooth_load(toothNumber) {
    if (toothNumber == '') return false;
    if ($('#diagnostic_teeth #tooth-' + toothNumber).length == 0) {
        $('#diagnostic_chart .tooth-' + toothNumber + '-parent').addClass('teeth_selected');
        $('#diagnostic_chart .tooth-' + toothNumber).addClass('teeth_selected_noparent');
        $('#diagnostic_teeth_list').append('<div class="teeth_box" id="tooth-' + toothNumber + '" onmouseover="card_teeth_hover(this)" onmouseleave="card_teeth_leave(this)">' + toothNumber + '</div>');

        $('#waxup_tooth').val($('#waxup_tooth').val() + ',' + toothNumber);

    } else {

        $('#diagnostic_chart .tooth-' + toothNumber + '-parent').removeClass('teeth_selected');
        $('#diagnostic_chart .tooth-' + toothNumber).removeClass('teeth_selected_noparent');
        $('#diagnostic_teeth #tooth-' + toothNumber).remove();

        $('#waxup_tooth').val($('#waxup_tooth').val().replace(',' + toothNumber, ''));

    }

}

/*
////////////////////////////////////////////////// Crown Chart ///////////////////////////////////
 */
//

//crown chart select teeth click action
$("#crown_chart path[class*='tooth-']").click(function () {

    var myClasses = this.classList;
    var toothNumber = myClasses[0].replace('tooth-', '', myClasses[0]);

    if ($('#crown_teeth_list #' + myClasses[0]).length == 0) {
        $('#crown_chart  .' + myClasses[0] + '-parent').addClass('teeth_selected');
        $('#crown_chart  .' + myClasses[0]).addClass('teeth_selected_noparent');
        $('#crown_teeth_list').append('<div class="teeth_box" id="' + myClasses[0] + '" onmouseover="card_teeth_hover(this)" onmouseleave="card_teeth_leave(this)" onclick="crown_teeth_click(this)">' + myClasses[0].replace('tooth-', '', myClasses[0]) + '</div>');

        New_Case_Crown.add_tooth(toothNumber);

    } else {
        //when click to remove teeth from chart which selected in teeth card
        if ($('#crown_chart .' + myClasses[0] + '-parent').hasClass('teeth_selected_action')) {
            $('#crown_teeth_action_list').hide();
            $('#crown_teeth_action_options').hide();
        }
        $('#crown_chart .' + myClasses[0] + '-parent').removeClass('teeth_selected_action');
        $('#crown_chart .' + myClasses[0]).removeClass('teeth_selected_action_noparent');

        //
        $('#crown_chart .' + myClasses[0] + '-parent').removeClass('teeth_selected');
        $('#crown_chart .' + myClasses[0]).removeClass('teeth_selected_noparent');
        $('#crown_teeth_list #' + myClasses[0]).remove();

        New_Case_Crown.remove_tooth_setting(toothNumber);

        if ($("#crown_teeth_list .teeth_box").length == 0) {

            $('.crown_apply_all').hide();

        }
    }

});

//crown tooth card click action
function crown_teeth_click(that) {
    $('.crown_teeth_action_options').hide();

    $('.crown_apply_all').show();

    $('#crown_teeth_list .teeth_box').removeClass('selected');
    $(that).addClass('selected');


    $('#crown_chart path').removeClass('teeth_selected_action');
    $('#crown_chart path').removeClass('teeth_selected_action_noparent');
    $('#crown_chart .' + $(that).attr('id') + '-parent').addClass('teeth_selected_action');
    $('#crown_chart .' + $(that).attr('id')).addClass('teeth_selected_action_noparent');

    $('#crown_teeth_action_list').show();
    $('#crown_teeth_action_list').attr('data-teeth_id', $(that).text());

    New_Case_Crown.current_teeth = null;
    New_Case_Crown.clear_radios();
    New_Case_Crown.current_teeth = $(that).text();
    New_Case_Crown.load_options_into_radios();

    if (New_Case_Crown.get_option('crown_restoration_option') !== undefined && New_Case_Crown.get_option('crown_material_option') !== undefined && New_Case_Crown.get_option('crown_shade_color_value') !== undefined) {
        if ($(that).find('i').length === 0) {
            $(that).append('<i class="fa fa-check"></i>');
        }

    }

    $('#crown_teeth_action_options').show();
}


var New_Case_Crown = {
    prepare_events: function () {

        $('.crown_apply_all').click(function (e) {
            e.preventDefault();
            var selectedTeeth = [];
            $('#crown_teeth_list div').each(function (key, value) {
                New_Case_Crown.clone_tooth_settings(New_Case_Crown.current_teeth, $(value).text());
            });

            //New_Case_Crown.dump_crown_settings();

            if ($('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).find('i').length !== 0) {
                //$('.teeth_box').append('<i class="fa fa-check"></i>');
                //apend if not exist
                $('#crown_teeth_list .teeth_box').each(function (key, value) {
                    if ($(value).find('i').length === 0) {
                        $(value).append('<i class="fa fa-check"></i>');
                        //$('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).removeClass("required-field");
                    } else {
                        //$('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).addClass("required-field");
                    }
                });
            } else {
                $('#crown_teeth_list .teeth_box').each(function (key, value) {
                    $(value).find('i').remove();
                });
            }
        });

        //teeth select option json
        $(".crown_restoration_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".crown_restoration_option").change(function (evt) {
            New_Case_Crown.add_tooth_setting($(this).attr('name'), $(this).attr('value'));

            if (New_Case_Crown.get_option('crown_restoration_option') !== undefined && New_Case_Crown.get_option('crown_material_option') !== undefined && New_Case_Crown.get_option('crown_shade_color_value') !== undefined) {
                if ($('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).find('i').length === 0) {
                    $('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).append('<i class="fa fa-check"></i>');
                    //$('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).removeClass("required-field");
                } else {
                    //$('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).addClass("required-field");
                }

            }

            //check if "Cast Post & Core" is checked then enable option inside material called "Non-Precious Cast Post & Core"
            if ($(this).attr('value') == '9') {

                $('#diable_option').iCheck('enable');

            } else {

                $('#diable_option').iCheck('disable');
            }
        });

        $(".crown_material_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".crown_material_option").change(function (evt) {
            New_Case_Crown.add_tooth_setting($(this).attr('name'), $(this).attr('value'));

            if (New_Case_Crown.get_option('crown_restoration_option') !== undefined && New_Case_Crown.get_option('crown_material_option') !== undefined && New_Case_Crown.get_option('crown_shade_color_value') !== undefined) {
                if ($('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).find('i').length === 0) {
                    $('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).append('<i class="fa fa-check"></i>');
                    //$('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).removeClass("required-field");
                } else {
                    //$('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).addClass("required-field");
                }

            }
        });

        $(".crown_shade_color_value").change(function (evt) {
            New_Case_Crown.add_tooth_setting($(this).attr('name'), $(this).val());

            if (New_Case_Crown.get_option('crown_restoration_option') !== undefined && New_Case_Crown.get_option('crown_material_option') !== undefined && New_Case_Crown.get_option('crown_shade_color_value') !== undefined) {
                if ($('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).find('i').length === 0) {
                    $('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).append('<i class="fa fa-check"></i>');
                    //$('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).removeClass("required-field");
                }
            } else {
                //$('#crown_teeth_list #tooth-' + New_Case_Crown.current_teeth).addClass("required-field");
            }
        });

        $(".crown_margin_design_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".crown_margin_design_option").change(function (evt) {
            New_Case_Crown.add_tooth_setting($(this).attr('name'), $(this).attr('value'));
        });
    },
    crown_settings: {},
    current_teeth: null,
    tooth_setting_exists: function (tooth_id) {
        return this.crown_settings.hasOwnProperty(tooth_id);
    },
    tooth_option_exists: function (option_name) {
        if (!this.tooth_setting_exists(this.current_teeth)) {
            return false;
        }

        return this.crown_settings[this.current_teeth].hasOwnProperty(option_name);
    },
    add_tooth_setting: function (setting_key, setting_value) {
        if (this.current_teeth == null) {
            return false;
        }

        var tooth_object = {};
        if (this.tooth_setting_exists(this.current_teeth)) {
            tooth_object = this.crown_settings[this.current_teeth];
        }
        tooth_object[setting_key] = setting_value;
        this.crown_settings[this.current_teeth] = tooth_object;

        //update the input
        $('#crownServOrder').val(JSON.stringify(this.crown_settings));
    },
    add_tooth: function (tooth_id) {
        if (!this.tooth_setting_exists(tooth_id)) {
            this.crown_settings[tooth_id] = {};

            //update the input
            $('#crownServOrder').val(JSON.stringify(this.crown_settings));
        }
    },
    remove_tooth_setting: function (tooth) {

        if (this.tooth_setting_exists(tooth)) {
            delete this.crown_settings[tooth];

            //update the input
            $('#crownServOrder').val(JSON.stringify(this.crown_settings));
        }
    },
    get_option: function (setting_name) {
        if (this.tooth_option_exists(setting_name)) {
            return this.crown_settings[this.current_teeth][setting_name];
        }
    },
    clone_tooth_settings: function (source, target) {
        if (this.tooth_setting_exists(source)) {
            this.crown_settings[target] = JSON.parse(JSON.stringify(this.crown_settings[source]));

            //update the input
            $('#crownServOrder').val(JSON.stringify(this.crown_settings));
        } else {
            this.crown_settings[target] = {};

            //update the input
            $('#crownServOrder').val(JSON.stringify(this.crown_settings));
        }
    },
    load_tooth_setting: function (edit_json) {
        this.crown_settings = edit_json;
    },
    dump_crown_settings: function () {
        console.log(this.crown_settings);
    },
    clear_radios: function () {
        $('.crown_margin_design_option:radio[name=crown_margin_design_option]').iCheck('uncheck');
        $('.crown_shade_color_value').val('');
        $('.crown_restoration_option:radio[name=crown_restoration_option]').iCheck('uncheck');
        $('.crown_material_option:radio[name=crown_material_option]').iCheck('uncheck');
        $('#diable_option').iCheck('disable');
        $('#diable_option').iCheck('uncheck');

    },
    load_options_into_radios: function () {
        if (this.get_option('crown_restoration_option') !== undefined) {
            $('.crown_restoration_option:radio[name=crown_restoration_option][value="' + this.get_option('crown_restoration_option') + '"]').iCheck('check');
        }
        if (this.get_option('crown_material_option') !== undefined) {
            $('.crown_material_option:radio[name=crown_material_option][value="' + this.get_option('crown_material_option') + '"]').iCheck('check');
        }
        if (this.get_option('crown_shade_color_value') !== undefined) {
            $('.crown_shade_color_value').val(this.get_option('crown_shade_color_value'));
        }
        if (this.get_option('crown_margin_design_option') !== undefined) {
            $('.crown_margin_design_option:radio[name=crown_margin_design_option][value="' + this.get_option('crown_margin_design_option') + '"]').iCheck('check');
        }
    }
};


New_Case_Crown.prepare_events();


/*
////////////////////////////////////////////////// Bridge Chart ///////////////////////////////////
 */
//

//bridge chart select teeth click action
$("#bridge_chart path[class*='tooth-']").click(function (e, flagEdit = false) {

    var myClasses = this.classList;
    var toothNumber = myClasses[0].replace('tooth-', '', myClasses[0]);

    if ($('#bridge_teeth_list #' + myClasses[0]).length == 0) {

        //check it is missing teeth or not

        New_Case_Bridge.add_tooth(toothNumber);

        if ($('.pontic_off').hasClass('pontic_on')) { //check if button is  already selected
            $('#bridge_chart  .' + myClasses[0] + '-parent').addClass('teeth_selected');
            $('#bridge_chart  .' + myClasses[0]).addClass('teeth_selected_noparent');
            $('#bridge_teeth_list').append('<div class="teeth_box on" id="' + myClasses[0] + '" onmouseover="card_teeth_hover(this)" onmouseleave="card_teeth_leave(this)" onclick="bridge_teeth_click(this)">' + myClasses[0].replace('tooth-', '', myClasses[0]) + '</div>');
            New_Case_Bridge.add_tooth_setting_specific_teeth('pontic', 'on', toothNumber);
            if (!flagEdit) {
                New_Case_Bridge.add_tooth_setting_specific_teeth('bridge_restoration_option', '11', toothNumber);
            } else {
                $('.bridge-c10').hide();
                $('.bridge-c11').hide();

            }

            $('#bridge_margin_design_item').text('Pontic Design');

        } else {
            $('#bridge_chart  .' + myClasses[0] + '-parent').addClass('teeth_selected_missing');
            $('#bridge_chart  .' + myClasses[0]).addClass('teeth_selected_missing_noparent');
            $('#bridge_teeth_list').append('<div class="teeth_box off" id="' + myClasses[0] + '" onmouseover="card_teeth_hover(this)" onmouseleave="card_teeth_leave(this)" onclick="bridge_teeth_click(this)">' + myClasses[0].replace('tooth-', '', myClasses[0]) + '</div>');
            New_Case_Bridge.add_tooth_setting_specific_teeth('pontic', 'off', toothNumber);
            if (!flagEdit) {
                New_Case_Bridge.add_tooth_setting_specific_teeth('bridge_restoration_option', '10', toothNumber);
            } else {
                $('.bridge-c10').hide();
                $('.bridge-c11').hide();
            }

            $('#bridge_margin_design_item').text('Margin Design');
        }

        if (flagEdit) {
            //check if "Cast Post & Core" is checked then enable option inside material called "Non-Precious Cast Post & Core"

            if (New_Case_Bridge.bridge_settings[toothNumber].bridge_restoration_option == '10') {

                $('.disable_option_abutments').iCheck('enable');
                $('.disable_option_abutments').parent().parent('div.skin').show();
            } else {

                $('.disable_option_abutments').iCheck('disable');
                $('.disable_option_abutments').parent().parent('div.skin').hide();
            }

            if (New_Case_Bridge.bridge_settings[toothNumber].bridge_restoration_option == '11') {

                $('.disable_option_pontic').iCheck('enable');
                $('.disable_option_pontic').parent().parent('div.skin').show();
            } else {
                $('.disable_option_pontic').iCheck('disable');
                $('.disable_option_pontic').parent().parent('div.skin').hide();

            }


        }


    } else {
        //when click to remove teeth from chart which selected in teeth card
        if ($('#bridge_chart .' + myClasses[0] + '-parent').hasClass('teeth_selected_action')) {
            $('#bridge_teeth_action_list').hide();
            $('#bridge_teeth_action_options').hide();
        }
        $('#bridge_chart .' + myClasses[0] + '-parent').removeClass('teeth_selected_action');
        $('#bridge_chart .' + myClasses[0]).removeClass('teeth_selected_action_noparent');

        //
        $('#bridge_chart .' + myClasses[0] + '-parent').removeClass('teeth_selected');
        $('#bridge_chart .' + myClasses[0]).removeClass('teeth_selected_noparent');
        $('#bridge_chart .' + myClasses[0] + '-parent').removeClass('teeth_selected_missing');
        $('#bridge_chart .' + myClasses[0]).removeClass('teeth_selected_missing_noparent');
        $('#bridge_teeth_list #' + myClasses[0]).remove();

        New_Case_Bridge.remove_tooth_setting(toothNumber);

    }

    if ($("#bridge_teeth_list .teeth_box").length == 0) {

        $(".bridge_teeth_select_label").text('');
        $('.bridge_teeth_select_label').hide();
        $('.bridge_apply_all').hide();

    } else {
        $(".bridge_teeth_select_label").text('Pontics ');
        flagexist = false;
        $("#bridge_teeth_list .teeth_box").each(function (index) {
            if ($(this).hasClass('on')) {
                $('.bridge_teeth_select_label').append($(this).text() + ' , ');
                $('.bridge_teeth_select_label').show();
                flagexist = true;
            }
        });
        if (flagexist == false) {
            $(".bridge_teeth_select_label").text('');
            $('.bridge_teeth_select_label').hide();
        }
    }

});

//bridge tooth card click action
function bridge_teeth_click(that) {

    $('.bridge_apply_all').show();

    $('#bridge_teeth_list .teeth_box').removeClass('selected');
    $(that).addClass('selected');

    if ($(that).hasClass('on')) {
        $('#bridge_margin_design_item').text('Pontic Design');
    } else {
        $('#bridge_margin_design_item').text('Margin Design');
    }

    $('#bridge_chart path').removeClass('teeth_selected_action');
    $('#bridge_chart path').removeClass('teeth_selected_action_noparent');
    $('#bridge_chart .' + $(that).attr('id') + '-parent').addClass('teeth_selected_action');
    $('#bridge_chart .' + $(that).attr('id')).addClass('teeth_selected_action_noparent');

    $('#bridge_teeth_action_list').show();
    $('#bridge_teeth_action_list').attr('data-teeth_id', $(that).text());

    New_Case_Bridge.current_teeth = null;
    New_Case_Bridge.clear_radios();
    New_Case_Bridge.current_teeth = $(that).text();
    New_Case_Bridge.load_options_into_radios();

    if (New_Case_Bridge.get_option('bridge_restoration_option') !== undefined && New_Case_Bridge.get_option('bridge_material_option') !== undefined && New_Case_Bridge.get_option('bridge_shade_color_value') !== undefined) {
        if ($(that).find('i').length === 0) {
            $(that).append('<i class="fa fa-check"></i>');
        }

    }

    $('#bridge_teeth_action_options').show();
}


var New_Case_Bridge = {
    prepare_events: function () {

        $('.pontic_off').click(function (e) {
            e.preventDefault();

            if ($(this).hasClass('pontic_on')) { //check if button is  already selected
                $(this).removeClass('pontic_on');
                $(this).addClass('without_pontic_on');
                $(this).text('Pontic Off');
            } else {
                $(this).addClass('pontic_on');
                $(this).removeClass('without_pontic_on');
                $(this).text('Pontic On');
            }

        })

        $('.bridge_apply_all').click(function (e) {
            e.preventDefault();
            var selectedTeeth = [];
            $('#bridge_teeth_list div').each(function (key, value) {
                New_Case_Bridge.clone_tooth_settings(New_Case_Bridge.current_teeth, $(value).text());
                //after clone return pontic on or off
                if ($(value).hasClass('off')) {
                    New_Case_Bridge.add_tooth_setting_specific_teeth('pontic', 'off', $(value).text());
                    New_Case_Bridge.add_tooth_setting_specific_teeth('bridge_restoration_option', '10', $(value).text());
                } else {
                    New_Case_Bridge.add_tooth_setting_specific_teeth('pontic', 'on', $(value).text());
                    New_Case_Bridge.add_tooth_setting_specific_teeth('bridge_restoration_option', '11', $(value).text());
                }
            });

            //New_Case_Bridge.dump_bridge_settings();

            if ($('#bridge_teeth_list #tooth-' + New_Case_Bridge.current_teeth).find('i').length !== 0) {
                //$('.teeth_box').append('<i class="fa fa-check"></i>');
                //apend if not exist
                $('#bridge_teeth_list .teeth_box').each(function (key, value) {
                    if ($(value).find('i').length === 0) {
                        $(value).append('<i class="fa fa-check"></i>');
                    }
                });
            } else {
                $('#bridge_teeth_list .teeth_box').each(function (key, value) {
                    $(value).find('i').remove();
                });
            }
        });

        //teeth select option json
        $(".bridge_restoration_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".bridge_restoration_option").change(function (evt) {
            New_Case_Bridge.add_tooth_setting($(this).attr('name'), $(this).attr('value'));

            if (New_Case_Bridge.get_option('bridge_restoration_option') !== undefined && New_Case_Bridge.get_option('bridge_material_option') !== undefined && New_Case_Bridge.get_option('bridge_shade_color_value') !== undefined) {
                if ($('#bridge_teeth_list #tooth-' + New_Case_Bridge.current_teeth).find('i').length === 0) {
                    $('#bridge_teeth_list #tooth-' + New_Case_Bridge.current_teeth).append('<i class="fa fa-check"></i>');
                }

            }

            //enable margin option depending on this selected option
            //check if "Cast Post & Core" is checked then enable option inside material called "Non-Precious Cast Post & Core"

            $('.bridge_margin_design_option').iCheck('disable');
            $('.bridge_margin_design_option').parent().parent('div.skin').hide();


            $('.disable_option_' + $(this).attr('id')).iCheck('enable');
            $('.disable_option_' + $(this).attr('id')).parent().parent('div.skin').show();


            // if ($(this).attr('id') == 'bridge_abutments') {
            //     $('.disable_option_abutments').iCheck('enable');
            //     $('.disable_option_abutments').parent().parent('div.skin').show();
            // } else {
            //     $('.disable_option_abutments').iCheck('disable');
            //     $('.disable_option_abutments').parent().parent('div.skin').hide();
            // }

            // if ($(this).attr('id') == 'bridge_pontic') {
            //     $('.disable_option_pontic').iCheck('enable');
            //     $('.disable_option_pontic').parent().parent('div.skin').show();
            // } else {
            //     $('.disable_option_pontic').iCheck('disable');
            //     $('.disable_option_pontic').parent().parent('div.skin').hide();

            // }

        });

        $(".bridge_material_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".bridge_material_option").change(function (evt) {
            New_Case_Bridge.add_tooth_setting($(this).attr('name'), $(this).attr('value'));

            if (New_Case_Bridge.get_option('bridge_restoration_option') !== undefined && New_Case_Bridge.get_option('bridge_material_option') !== undefined && New_Case_Bridge.get_option('bridge_shade_color_value') !== undefined) {
                if ($('#bridge_teeth_list #tooth-' + New_Case_Bridge.current_teeth).find('i').length === 0) {
                    $('#bridge_teeth_list #tooth-' + New_Case_Bridge.current_teeth).append('<i class="fa fa-check"></i>');
                }

            }
        });

        $(".bridge_shade_color_value").change(function (evt) {
            New_Case_Bridge.add_tooth_setting($(this).attr('name'), $(this).val());

            if (New_Case_Bridge.get_option('bridge_restoration_option') !== undefined && New_Case_Bridge.get_option('bridge_material_option') !== undefined && New_Case_Bridge.get_option('bridge_shade_color_value') !== undefined) {
                if ($('#bridge_teeth_list #tooth-' + New_Case_Bridge.current_teeth).find('i').length === 0) {
                    $('#bridge_teeth_list #tooth-' + New_Case_Bridge.current_teeth).append('<i class="fa fa-check"></i>');
                }

            }
        });

        $(".bridge_margin_design_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".bridge_margin_design_option").change(function (evt) {
            New_Case_Bridge.add_tooth_setting($(this).attr('name'), $(this).attr('value'));
        });
    },
    bridge_settings: {},
    current_teeth: null,
    tooth_setting_exists: function (tooth_id) {
        return this.bridge_settings.hasOwnProperty(tooth_id);
    },
    tooth_option_exists: function (option_name) {
        if (!this.tooth_setting_exists(this.current_teeth)) {
            return false;
        }

        return this.bridge_settings[this.current_teeth].hasOwnProperty(option_name);
    },
    add_tooth_setting: function (setting_key, setting_value) {
        if (this.current_teeth == null) {
            return false;
        }

        var tooth_object = {};
        if (this.tooth_setting_exists(this.current_teeth)) {
            tooth_object = this.bridge_settings[this.current_teeth];
        }
        tooth_object[setting_key] = setting_value;
        this.bridge_settings[this.current_teeth] = tooth_object;

        //update the input
        $('#bridgeServOrder').val(JSON.stringify(this.bridge_settings));
    },
    add_tooth_setting_specific_teeth: function (setting_key, setting_value, tooth_id) {

        var tooth_object = {};
        if (this.tooth_setting_exists(tooth_id)) {
            tooth_object = this.bridge_settings[tooth_id];
        }
        tooth_object[setting_key] = setting_value;
        this.bridge_settings[tooth_id] = tooth_object;

        //update the input
        $('#bridgeServOrder').val(JSON.stringify(this.bridge_settings));
    },
    add_tooth: function (tooth_id) {
        if (!this.tooth_setting_exists(tooth_id)) {
            this.bridge_settings[tooth_id] = {};

            //update the input
            $('#bridgeServOrder').val(JSON.stringify(this.bridge_settings));
        }
    },
    remove_tooth_setting: function (tooth) {

        if (this.tooth_setting_exists(tooth)) {
            delete this.bridge_settings[tooth];

            //update the input
            $('#bridgeServOrder').val(JSON.stringify(this.bridge_settings));
        }
    },
    get_option: function (setting_name) {
        if (this.tooth_option_exists(setting_name)) {
            return this.bridge_settings[this.current_teeth][setting_name];
        }
    },
    load_tooth_setting: function (edit_json) {
        this.bridge_settings = edit_json;
    },
    clone_tooth_settings: function (source, target) {

        if (this.tooth_setting_exists(source)) {
            this.bridge_settings[target] = JSON.parse(JSON.stringify(this.bridge_settings[source]));
        } else {
            this.bridge_settings[target] = {};
        }


        //update the input
        $('#bridgeServOrder').val(JSON.stringify(this.bridge_settings));
    },
    dump_bridge_settings: function () {
        console.log(this.bridge_settings);
    },
    clear_radios: function () {
        $('.bridge_margin_design_option:radio[name=bridge_margin_design_option]').iCheck('uncheck');
        $('.bridge_shade_color_value').val('');
        $('.bridge_restoration_option:radio[name=bridge_restoration_option]').iCheck('uncheck');
        $('.bridge_material_option:radio[name=bridge_material_option]').iCheck('uncheck');
        $('.disable_option_pontic').iCheck('disable');
        $('.disable_option_abutments').iCheck('disable');
    },
    load_options_into_radios: function () {
        if (this.get_option('bridge_restoration_option') !== undefined) {
            $('.bridge_restoration_option:radio[name=bridge_restoration_option][value="' + this.get_option('bridge_restoration_option') + '"]').iCheck('check');
        }
        if (this.get_option('bridge_material_option') !== undefined) {
            $('.bridge_material_option:radio[name=bridge_material_option][value="' + this.get_option('bridge_material_option') + '"]').iCheck('check');
        }
        if (this.get_option('bridge_shade_color_value') !== undefined) {
            $('.bridge_shade_color_value').val(this.get_option('bridge_shade_color_value'));
        }
        if (this.get_option('bridge_margin_design_option') !== undefined) {
            $('.bridge_margin_design_option:radio[name=bridge_margin_design_option][value="' + this.get_option('bridge_margin_design_option') + '"]').iCheck('check');
        }
    }
};


New_Case_Bridge.prepare_events();


/*
////////////////////////////////////////////////// Denture Chart ///////////////////////////////////
 */
//
//complete maxillary click action
$(".complete_maxillary").click(function (e) {

    e.preventDefault();
    var toothNumbers = [11, 12, 13, 14, 15, 16, 17, 18, 21, 22, 23, 24, 25, 26, 27, 28];

    if ($(this).hasClass('choose')) {
        $(this).removeClass('choose');
        $(this).addClass('without_choose');
        $(this).text('Maxillary');
        $('#denture_complete_choose_maxillary').val('0');
        toothNumbers.forEach(function (toothNumber) {
            {
                $('#denture_complete_chart  .tooth-' + toothNumber + '-parent').removeClass('teeth_selected_action');
                $('#denture_complete_chart  .tooth-' + toothNumber).removeClass('teeth_selected_action_noparent');
            }

        });

        $('.denture_complete_arch_option:checkbox[name=denture_complete_arch_option][value="59"]').iCheck('uncheck');

        New_Case_Denture_Partial.add_tooth_setting_specific_teeth('maxillary', false, 'complete');

        if ($('.complete_mandibular').hasClass('choose') == false) {
            $('#denture_complete_teeth_action_list').hide();
            $('#denture_complete_teeth_action_options').hide();
            New_Case_Denture_Partial.remove_tooth_setting('complete');
        }

    } else {
        $(this).addClass('choose');
        $(this).removeClass('without_choose');
        $(this).text('Cancel Max');
        $('#denture_complete_choose_maxillary').val('1');
        toothNumbers.forEach(function (toothNumber) {
            {
                $('#denture_complete_chart  .tooth-' + toothNumber + '-parent').addClass('teeth_selected_action');
                $('#denture_complete_chart  .tooth-' + toothNumber).addClass('teeth_selected_action_noparent');
            }

        });

        $('.denture_complete_arch_option:checkbox[name=denture_complete_arch_option][value="59"]').iCheck('check');


        $('#denture_complete_teeth_action_list').show();
        $('#denture_complete_teeth_action_options').show();

        New_Case_Denture_Partial.add_tooth_setting_specific_teeth('maxillary', true, 'complete');

    }

});

//complete maxillary click action
$(".complete_mandibular").click(function (e) {

    e.preventDefault();
    var toothNumbers = [41, 42, 43, 44, 45, 46, 47, 48, 31, 32, 33, 34, 35, 36, 37, 38];

    if ($(this).hasClass('choose')) {
        $(this).removeClass('choose');
        $(this).addClass('without_choose');
        $(this).text('Mandibular');
        $('#denture_complete_choose_mandibular').val('0');
        toothNumbers.forEach(function (toothNumber) {
            {
                $('#denture_complete_chart  .tooth-' + toothNumber + '-parent').removeClass('teeth_selected_action');
                $('#denture_complete_chart  .tooth-' + toothNumber).removeClass('teeth_selected_action_noparent');
            }

        });

        $('.denture_complete_arch_option:checkbox[name=denture_complete_arch_option][value="60"]').iCheck('uncheck');

        New_Case_Denture_Partial.add_tooth_setting_specific_teeth('mandibular', false, 'complete');

        if ($('.complete_maxillary').hasClass('choose') == false) {
            $('#denture_complete_teeth_action_list').hide();
            $('#denture_complete_teeth_action_options').hide();
            New_Case_Denture_Partial.remove_tooth_setting('complete');
        }


    } else {
        $(this).addClass('choose');
        $(this).removeClass('without_choose');
        $(this).text('Cancel Man');
        $('#denture_complete_choose_mandibular').val('1');
        toothNumbers.forEach(function (toothNumber) {
            {
                $('#denture_complete_chart  .tooth-' + toothNumber + '-parent').addClass('teeth_selected_action');
                $('#denture_complete_chart  .tooth-' + toothNumber).addClass('teeth_selected_action_noparent');
            }

        });

        $('.denture_complete_arch_option:checkbox[name=denture_complete_arch_option][value="60"]').iCheck('check');

        $('#denture_complete_teeth_action_list').show();
        $('#denture_complete_teeth_action_options').show();

        New_Case_Denture_Partial.add_tooth_setting_specific_teeth('mandibular', true, 'complete');

    }

});

////
//teeth select option json//////CHECKBOX
$(".denture_complete_arch_option").on('ifChecked', function (e) {
    $(this).trigger("change", e);
});
$(".denture_complete_arch_option").on('ifUnchecked', function (e) {
    $(this).trigger("change", e);
});

$(".denture_complete_arch_option").change(function (evt) {

    var checked_items = [];
    $(".denture_complete_arch_option:checked").each(function () {
        checked_items.push($(this).attr('value'));

    });

    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), checked_items, 'complete');

});

//////CHECKBOX
$(".denture_complete_order_option").on('ifChecked', function (e) {
    $(this).trigger("change", e);
});
$(".denture_complete_order_option").on('ifUnchecked', function (e) {
    $(this).trigger("change", e);
});

$(".denture_complete_order_option").change(function (evt) {
    var checked_items = [];
    $(".denture_complete_order_option:checked").each(function () {
        if ($(this).attr('value') == 'Finishing' || $(this).attr('value') == 'Immediate/ Surgical Denture') {
            checked_items.push('Custom tray');
            checked_items.push('Set-up(Try-in)');
            checked_items.push('Base plate and Bite rim');
        }
        checked_items.push($(this).attr('value'));

    });
    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), checked_items, 'complete');

    if (New_Case_Denture_Partial.tooth_setting_exists('complete') == true && New_Case_Denture_Partial.denture_settings['complete'].denture_complete_order_option !== undefined) {
        New_Case_Denture_Partial.denture_settings['complete'].denture_complete_order_option.forEach(function (entry) {
            $('.denture_complete_order_option:checkbox[name=denture_complete_order_option][value="' + entry + '"]').iCheck('check');

        });
    }
});

$(".denture_complete_night_teeth_material_option").on('ifChecked', function (e) {
    $(this).trigger("change", e);
});
$(".denture_complete_night_teeth_material_option").change(function (evt) {
    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'complete');
});

$(".denture_complete_posterior_teeth_material_option").on('ifChecked', function (e) {
    $(this).trigger("change", e);
});
$(".denture_complete_posterior_teeth_material_option").change(function (evt) {
    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'complete');
});

$(".denture_complete_anterior_teeth_value").change(function (evt) {
    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).val(), 'complete');
});
/////


//denture_partial chart select teeth click action
var teeth_selected_up = [];
var teeth_selected_down = [];

$("#denture_partial_chart path[class*='tooth-']").click(function (e, editFlag = false) {

    var maxillary_toothNumbers = ["11", "12", "13", "14", "15", "16", "17", "18", "21", "22", "23", "24", "25", "26", "27", "28"];

    var myClasses = this.classList;
    var toothNumber = myClasses[0].replace('tooth-', '', myClasses[0]);

    New_Case_Denture_Partial.current_teeth = toothNumber;


    //check tooth selected in maxillary or maninbular

    if (maxillary_toothNumbers.indexOf(toothNumber) !== -1) {

        //check maxillary button selected
        if ($('#denture_partial_choose_maxillary').val() == '0') {
            return false;
        }

    } else {

        //check mandibular button selected
        if ($('#denture_partial_choose_mandibular').val() == '0') {
            return false;
        }

    }

    if ($('#denture_partial_teeth_list #' + myClasses[0]).length == 0) {

        //check it is missing teeth or not

        if (!editFlag) {
            if (maxillary_toothNumbers.indexOf(toothNumber) !== -1) {
                checked_item = ['Upper'];
                New_Case_Denture_Partial.add_tooth('partial_up');
                New_Case_Denture_Partial.add_tooth_setting_specific_teeth('denture_partial_arch_option', checked_item, 'partial_up');
                teeth_selected_up.push(toothNumber);

            } else {
                checked_item = ['Lower'];
                New_Case_Denture_Partial.add_tooth('partial_down');
                New_Case_Denture_Partial.add_tooth_setting_specific_teeth('denture_partial_arch_option', checked_item, 'partial_down');
                teeth_selected_down.push(toothNumber);
            }
        }

        $('#denture_partial_chart  .' + myClasses[0] + '-parent').removeClass('teeth_selected_missing');
        $('#denture_partial_chart  .' + myClasses[0]).removeClass('teeth_selected_missing_noparent');

        $('#denture_partial_chart  .' + myClasses[0] + '-parent').addClass('teeth_selected');
        $('#denture_partial_chart  .' + myClasses[0]).addClass('teeth_selected_noparent');
        $('#denture_partial_teeth_list').append('<div class="teeth_box" id="' + myClasses[0] + '" onmouseover="card_teeth_hover(this)" onmouseleave="card_teeth_leave(this)" onclick="denture_partial_teeth_click(this)">' + myClasses[0].replace('tooth-', '', myClasses[0]) + '</div>');

        $('.denture_partial_teeth_select_label').text('Missing teeth ');
        $("#denture_partial_teeth_list .teeth_box").each(function (index) {
            $('.denture_partial_teeth_select_label').append($(this).text() + ' , ');
        });


    } else {
        $('#denture_partial_chart  .' + myClasses[0] + '-parent').addClass('teeth_selected_missing');
        $('#denture_partial_chart  .' + myClasses[0]).addClass('teeth_selected_missing_noparent');

        //when click to remove teeth from chart which selected in teeth card
        if ($('#denture_partial_chart .' + myClasses[0] + '-parent').hasClass('teeth_selected_action')) {
            $('#denture_partial_teeth_action_list').hide();
            $('#denture_partial_teeth_action_options').hide();
        }
        $('#denture_partial_chart .' + myClasses[0] + '-parent').removeClass('teeth_selected_action');
        $('#denture_partial_chart .' + myClasses[0]).removeClass('teeth_selected_action_noparent');

        //
        $('#denture_partial_chart .' + myClasses[0] + '-parent').removeClass('teeth_selected');
        $('#denture_partial_chart .' + myClasses[0]).removeClass('teeth_selected_noparent');
        $('#denture_partial_teeth_list #' + myClasses[0]).remove();

        //New_Case_Denture_Partial.remove_tooth_setting(toothNumber);

        if ($("#denture_partial_teeth_list .teeth_box").length > 0) {
            $(".denture_partial_teeth_select_label").text('Missing teeth ');
        } else {
            $(".denture_partial_teeth_select_label").text('Select Missing Teeth');
        }
        $("#denture_partial_teeth_list .teeth_box").each(function (index) {
            $('.denture_partial_teeth_select_label').append($(this).text() + ' , ');

            teeth_selected_up = [];
            teeth_selected_down = [];
            if (maxillary_toothNumbers.indexOf($(this).text()) !== -1) {
                teeth_selected_up.push($(this).text());
            } else {
                teeth_selected_down.push($(this).text());
            }
        });
    }

    if (teeth_selected_up.length > 0) {
        New_Case_Denture_Partial.add_tooth_setting_specific_teeth('selected_teeth', teeth_selected_up, 'partial_up');
    } else {
        New_Case_Denture_Partial.remove_tooth_setting('partial_up');
    }
    if (teeth_selected_down.length > 0) {
        New_Case_Denture_Partial.add_tooth_setting_specific_teeth('selected_teeth', teeth_selected_down, 'partial_down');
    } else {
        New_Case_Denture_Partial.remove_tooth_setting('partial_down');
    }

    $('#denture_partial_teeth_action_list').show();
    $('#denture_partial_teeth_action_options').show();

});

//denture_partial tooth card click action
function denture_partial_teeth_click(that) {

    $('.denture_partial_apply_all').show();

    $('#denture_partial_teeth_list .teeth_box').removeClass('selected');
    $(that).addClass('selected');


    $('#denture_partial_chart path').removeClass('teeth_selected_action');
    $('#denture_partial_chart path').removeClass('teeth_selected_action_noparent');
    $('#denture_partial_chart .' + $(that).attr('id') + '-parent').addClass('teeth_selected_action');
    $('#denture_partial_chart .' + $(that).attr('id')).addClass('teeth_selected_action_noparent');

    $('#denture_partial_teeth_action_list').show();
    $('#denture_partial_teeth_action_list').attr('data-teeth_id', $(that).text());

    New_Case_Denture_Partial.current_teeth = null;
    New_Case_Denture_Partial.clear_radios();
    New_Case_Denture_Partial.current_teeth = $(that).text();
    var maxillary_toothNumbers = ["11", "12", "13", "14", "15", "16", "17", "18", "21", "22", "23", "24", "25", "26", "27", "28"];
    if (maxillary_toothNumbers.indexOf($(that).text()) !== -1) {
        New_Case_Denture_Partial.load_options_into_radios_up();
    } else {
        New_Case_Denture_Partial.load_options_into_radios_down();
    }


    $('#denture_partial_teeth_action_options').show();
}

Array.prototype.contains = function (obj) {
    var i = this.length;
    while (i--) {
        if (this[i] === obj) {
            return true;
        }
    }
    return false;
}


var New_Case_Denture_Partial = {
    prepare_events: function () {

        var maxillary_toothNumbers = ["11", "12", "13", "14", "15", "16", "17", "18", "21", "22", "23", "24", "25", "26", "27", "28"];

        //partial maxillary click action
        $(".partial_maxillary").click(function (e) {

            e.preventDefault();
            var toothNumbers = [11, 12, 13, 14, 15, 16, 17, 18, 21, 22, 23, 24, 25, 26, 27, 28];

            if ($(this).hasClass('choose')) {
                $(this).removeClass('choose');
                $(this).addClass('without_choose');
                $(this).text('Maxillary');
                $('#denture_partial_choose_maxillary').val('0');
                toothNumbers.forEach(function (toothNumber) {
                    {
                        $('#denture_partial_chart  .tooth-' + toothNumber + '-parent').removeClass('teeth_selected_missing');
                        $('#denture_partial_chart  .tooth-' + toothNumber).removeClass('teeth_selected_missing_noparent');

                        $('#denture_partial_chart  .tooth-' + toothNumber + '-parent').removeClass('teeth_selected_action');
                        $('#denture_partial_chart  .tooth-' + toothNumber).removeClass('teeth_selected_action_noparent');
                        $('#denture_partial_chart  .tooth-' + toothNumber + '-parent').removeClass('teeth_selected');
                        $('#denture_partial_chart  .tooth-' + toothNumber).removeClass('teeth_selected_noparent');
                        $('#denture_partial_teeth_list #tooth-' + toothNumber).remove();
                        //New_Case_Denture_Partial.remove_tooth_setting(toothNumber);
                        New_Case_Denture_Partial.remove_tooth_setting('partial_up');
                        teeth_selected_up = [];

                    }

                });
                if ($('#denture_partial_choose_mandibular').val() == 0) {
                    $('#denture_partial_teeth_action_list').hide();
                    $('#denture_partial_teeth_action_options').hide();

                }

                if ($("#denture_partial_teeth_list .teeth_box").length == 0) {

                    $(".denture_partial_teeth_select_label").text('Select Missing Teeth');
                    $('.denture_partial_teeth_select_label').hide();
                } else {
                    $(".denture_partial_teeth_select_label").text('Missing teeth ');

                    $("#denture_partial_teeth_list .teeth_box").each(function (index) {
                        $('.denture_partial_teeth_select_label').append($(this).text() + ' , ');
                    });
                }


            } else {
                $(this).addClass('choose');
                $(this).removeClass('without_choose');
                $(this).text('Cancel Max');
                $('#denture_partial_choose_maxillary').val('1');
                toothNumbers.forEach(function (toothNumber) {
                    {
                        $('#denture_partial_chart  .tooth-' + toothNumber + '-parent').addClass('teeth_selected_missing');
                        $('#denture_partial_chart  .tooth-' + toothNumber).addClass('teeth_selected_missing_noparent');
                    }

                });

                $('.denture_partial_teeth_select_label').show();

            }

        });

        //partial maxillary click action
        $(".partial_mandibular").click(function (e) {

            e.preventDefault();
            var toothNumbers = [41, 42, 43, 44, 45, 46, 47, 48, 31, 32, 33, 34, 35, 36, 37, 38];

            if ($(this).hasClass('choose')) {
                $(this).removeClass('choose');
                $(this).addClass('without_choose');
                $(this).text('Mandibular');
                $('#denture_partial_choose_mandibular').val('0');
                toothNumbers.forEach(function (toothNumber) {
                    {
                        $('#denture_partial_chart  .tooth-' + toothNumber + '-parent').removeClass('teeth_selected_missing');
                        $('#denture_partial_chart  .tooth-' + toothNumber).removeClass('teeth_selected_missing_noparent');

                        $('#denture_partial_chart  .tooth-' + toothNumber + '-parent').removeClass('teeth_selected_action');
                        $('#denture_partial_chart  .tooth-' + toothNumber).removeClass('teeth_selected_action_noparent');
                        $('#denture_partial_chart  .tooth-' + toothNumber + '-parent').removeClass('teeth_selected');
                        $('#denture_partial_chart  .tooth-' + toothNumber).removeClass('teeth_selected_noparent');
                        $('#denture_partial_teeth_list #tooth-' + toothNumber).remove();
                        //New_Case_Denture_Partial.remove_tooth_setting(toothNumber);
                        New_Case_Denture_Partial.remove_tooth_setting('partial_down');
                        teeth_selected_down = [];


                    }

                });

                if ($("#denture_partial_teeth_list .teeth_box").length == 0) {

                    $(".denture_partial_teeth_select_label").text('Select Missing Teeth');
                    $('.denture_partial_teeth_select_label').hide();

                } else {
                    $(".denture_partial_teeth_select_label").text('Missing teeth ');

                    $("#denture_partial_teeth_list .teeth_box").each(function (index) {
                        $('.denture_partial_teeth_select_label').append($(this).text() + ' , ');
                    });
                }

                if ($('#denture_partial_choose_maxillary').val() == 0) {
                    $('#denture_partial_teeth_action_list').hide();
                    $('#denture_partial_teeth_action_options').hide();
                }

            } else {
                $(this).addClass('choose');
                $(this).removeClass('without_choose');
                $(this).text('Cancel Man');
                $('#denture_partial_choose_mandibular').val('1');
                toothNumbers.forEach(function (toothNumber) {
                    {
                        $('#denture_partial_chart  .tooth-' + toothNumber + '-parent').addClass('teeth_selected_missing');
                        $('#denture_partial_chart  .tooth-' + toothNumber).addClass('teeth_selected_missing_noparent');
                    }

                });

                $('.denture_partial_teeth_select_label').show();
            }

        });

        //teeth select option json//////CHECKBOX
        $(".denture_partial_arch_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".denture_partial_arch_option").on('ifUnchecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".denture_partial_arch_option").change(function (evt) {

            var checked_items = [];
            $(".denture_partial_arch_option:checked").each(function () {
                if ($(this).attr('value') == "Upper") {
                    checked_item = ['Upper'];
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), checked_item, 'partial_up');

                } else {
                    checked_item = ['Lower'];
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), checked_item, 'partial_down');

                }

            });

        });

        //////CHECKBOX
        $(".denture_partial_order_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".denture_partial_order_option").on('ifUnchecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".denture_partial_order_option").change(function (evt) {

            var current_teeth = New_Case_Denture_Partial.current_teeth;

            var checked_items = [];
            if(current_teeth != null) {
                if (maxillary_toothNumbers.indexOf(current_teeth) !== -1) {
                    if (New_Case_Denture_Partial.denture_settings['partial_up'] !== undefined) {
                        if (New_Case_Denture_Partial.denture_settings['partial_up'].denture_partial_order_option !== undefined) {
                            checked_items = New_Case_Denture_Partial.denture_settings['partial_up'].denture_partial_order_option;
                        }
                    }
                } else {
                    if (New_Case_Denture_Partial.denture_settings['partial_down'] !== undefined) {
                        if (New_Case_Denture_Partial.denture_settings['partial_down'].denture_partial_order_option !== undefined) {
                            checked_items = New_Case_Denture_Partial.denture_settings['partial_down'].denture_partial_order_option;
                        }
                    }
                }
            }


            $(".denture_partial_order_option:checked").each(function () {
                if (checked_items.contains($(this).attr('value')) == false) {
                    checked_items.push($(this).attr('value'));
                }
                if ($(this).attr('value') == 'Finishing' || $(this).attr('value') == 'Immediate/ Surgical Denture') {

                    if (checked_items.contains("Custom tray") == false) {
                        checked_items.push('Custom tray');
                    }
                    if (checked_items.contains("Set-up(Try-in)") == false) {
                        checked_items.push('Set-up(Try-in)');
                    }
                    if (checked_items.contains("Base plate and Bite rim") == false) {
                        checked_items.push('Base plate and Bite rim');
                    }
                }

            });

            if(current_teeth != null) {
                if (maxillary_toothNumbers.indexOf(current_teeth) !== -1) {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), checked_items, 'partial_up');

                } else {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), checked_items, 'partial_down');

                }
            }

        });

        //////CHECKBOX
        $(".denture_partial_base_material_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".denture_partial_base_material_option").change(function (evt) {

            //New_Case_Denture_Partial.add_tooth_setting($(this).attr('name'), $(this).attr('value'));
            var current_teeth = New_Case_Denture_Partial.current_teeth;
            if(current_teeth != null) {
                if (maxillary_toothNumbers.indexOf(current_teeth) !== -1) {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'partial_up');

                } else {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'partial_down');

                }
            }

        });


        $(".denture_partial_anterior_teeth_value").change(function (evt) {

            //New_Case_Denture_Partial.add_tooth_setting($(this).attr('name'), $(this).val());
            var current_teeth = New_Case_Denture_Partial.current_teeth;
            if(current_teeth != null) {
                if (maxillary_toothNumbers.indexOf(current_teeth) !== -1) {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).val(), 'partial_up');

                } else {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).val(), 'partial_down');

                }
            }
        });

        $(".denture_partial_teeth_material_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".denture_partial_teeth_material_option").change(function (evt) {


            //New_Case_Denture_Partial.add_tooth_setting($(this).attr('name'), $(this).attr('value'));
            var current_teeth = New_Case_Denture_Partial.current_teeth;
            if(current_teeth != null) {
                if (maxillary_toothNumbers.indexOf(current_teeth) !== -1) {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'partial_up');

                } else {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'partial_down');

                }
            }
        });

        $(".denture_partial_seat_component_design_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".denture_partial_seat_component_design_option").on('ifUnchecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".denture_partial_seat_component_design_option").change(function (evt) {

            var checked_items = [];
            $(".denture_partial_seat_component_design_option:checked").each(function () {
                checked_items.push($(this).attr('value'));
            });

            var current_teeth = New_Case_Denture_Partial.current_teeth;
            if(current_teeth != null) {
                if (maxillary_toothNumbers.indexOf(current_teeth) !== -1) {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), checked_items, 'partial_up');
                } else {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), checked_items, 'partial_down');
                }
            }
        });

        $(".denture_partial_upper_connector_component_design_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".denture_partial_upper_connector_component_design_option").change(function (evt) {
            //New_Case_Denture_Partial.add_tooth_setting($(this).attr('name'), $(this).attr('value'));
            var current_teeth = New_Case_Denture_Partial.current_teeth;
            if(current_teeth != null) {
                if (maxillary_toothNumbers.indexOf(current_teeth) !== -1) {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'partial_up');

                } else {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'partial_down');

                }
            }
        });

        $(".denture_partial_lower_connector_component_design_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".denture_partial_lower_connector_component_design_option").change(function (evt) {
            //New_Case_Denture_Partial.add_tooth_setting($(this).attr('name'), $(this).attr('value'));
            var current_teeth = New_Case_Denture_Partial.current_teeth;
            if(current_teeth != null) {
                if (maxillary_toothNumbers.indexOf(current_teeth) !== -1) {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'partial_up');

                } else {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'partial_down');

                }
            }
        });

        $(".denture_partial_posterior_teeth_material_option").on('ifChecked', function (e) {
            $(this).trigger("change", e);
        });
        $(".denture_partial_posterior_teeth_material_option").change(function (evt) {
            //New_Case_Denture_Partial.add_tooth_setting($(this).attr('name'), $(this).attr('value'));
            var current_teeth = New_Case_Denture_Partial.current_teeth;
            if(current_teeth != null) {
                if (maxillary_toothNumbers.indexOf(current_teeth) !== -1) {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'partial_up');

                } else {
                    New_Case_Denture_Partial.add_tooth_setting_specific_teeth($(this).attr('name'), $(this).attr('value'), 'partial_down');

                }
            }
        });


    }


    ,
    denture_settings: {},
    current_teeth: null,
    tooth_setting_exists: function (tooth_id) {
        return this.denture_settings.hasOwnProperty(tooth_id);
    },
    tooth_option_exists: function (option_name) {
        if (!this.tooth_setting_exists(this.current_teeth)) {
            return false;
        }

        return this.denture_settings[this.current_teeth].hasOwnProperty(option_name);
    },
    add_tooth_setting: function (setting_key, setting_value) {
        if (this.current_teeth == null) {
            return false;
        }

        var tooth_object = {};
        if (this.tooth_setting_exists(this.current_teeth)) {
            tooth_object = this.denture_settings[this.current_teeth];
        }
        tooth_object[setting_key] = setting_value;
        this.denture_settings[this.current_teeth] = tooth_object;

        //update the input
        $('#dentureServOrder').val(JSON.stringify(this.denture_settings));
    },
    add_tooth_setting_specific_teeth: function (setting_key, setting_value, tooth_id) {

        var tooth_object = {};
        if (this.tooth_setting_exists(tooth_id)) {
            tooth_object = this.denture_settings[tooth_id];
        }
        tooth_object[setting_key] = setting_value;
        this.denture_settings[tooth_id] = tooth_object;

        //update the input
        $('#dentureServOrder').val(JSON.stringify(this.denture_settings));
    },
    add_tooth: function (tooth_id) {
        if (!this.tooth_setting_exists(tooth_id)) {
            this.denture_settings[tooth_id] = {};

            //update the input
            $('#dentureServOrder').val(JSON.stringify(this.denture_settings));
        }
    },
    remove_tooth_setting: function (tooth) {

        if (this.tooth_setting_exists(tooth)) {
            delete this.denture_settings[tooth];

            //update the input
            $('#dentureServOrder').val(JSON.stringify(this.denture_settings));
        }
    },
    load_tooth_setting: function (edit_json) {
        this.denture_settings = edit_json;
    },
    get_option: function (setting_name) {
        if (this.tooth_option_exists(setting_name)) {
            return this.denture_settings[this.current_teeth][setting_name];
        }
    },
    clone_tooth_settings: function (source, target) {
        if (this.tooth_setting_exists(source)) {
            this.denture_settings[target] = JSON.parse(JSON.stringify(this.denture_settings[source]));
        } else {
            this.denture_settings[target] = {};
        }

        //update the input
        $('#dentureServOrder').val(JSON.stringify(this.denture_settings));
    },
    dump_denture_settings: function () {
        console.log(this.denture_settings);
    },
    clear_radios: function () {

        $('.denture_partial_arch_option:checkbox[name=denture_partial_arch_option]').iCheck('uncheck');
        $('.denture_partial_order_option:checkbox[name=denture_partial_order_option]').iCheck('uncheck');
        $('.denture_partial_teeth_material_option:radio[name=denture_partial_teeth_material_option]').iCheck('uncheck');
        $('.denture_partial_seat_component_design_option:checkbox[name=denture_partial_seat_component_design_option]').iCheck('uncheck');
        $('.denture_partial_upper_connector_component_design_option:radio[name=denture_partial_upper_connector_component_design_option]').iCheck('uncheck');
        $('.denture_partial_lower_connector_component_design_option:radio[name=denture_partial_lower_connector_component_design_option]').iCheck('uncheck');
        $('.denture_partial_posterior_teeth_material_option:radio[name=denture_partial_posterior_teeth_material_option]').iCheck('uncheck');
        $('.denture_partial_base_material_option:radio[name=denture_partial_base_material_option]').iCheck('uncheck');
        $('.denture_partial_anterior_teeth_value').val('');

    },
    load_options_into_radios_up: function () {

        if (this.denture_settings['partial_up'] !== undefined) {

            if (this.denture_settings['partial_up'].denture_partial_arch_option !== undefined) {
                this.denture_settings['partial_up'].denture_partial_arch_option.forEach(function (entry) {
                    $('.denture_partial_arch_option:checkbox[name=denture_partial_arch_option][value="' + entry + '"]').iCheck('check');
                });
            }
            if (this.denture_settings['partial_up'].denture_partial_order_option !== undefined) {
                this.denture_settings['partial_up'].denture_partial_order_option.forEach(function (entry) {
                    $('.denture_partial_order_option:checkbox[name=denture_partial_order_option][value="' + entry + '"]').iCheck('check');
                });
            }
            if (this.denture_settings['partial_up'].denture_partial_teeth_material_option !== undefined) {
                $('.denture_partial_teeth_material_option:radio[name=denture_partial_teeth_material_option][value="' + this.denture_settings['partial_up'].denture_partial_teeth_material_option + '"]').iCheck('check');
            }
            if (this.denture_settings['partial_up'].denture_partial_seat_component_design_option !== undefined) {
                this.denture_settings['partial_up'].denture_partial_seat_component_design_option.forEach(function (entry) {
                    $('.denture_partial_seat_component_design_option:checkbox[name=denture_partial_seat_component_design_option][value="' + entry + '"]').iCheck('check');

                });
            }
            if (this.denture_settings['partial_up'].denture_partial_upper_connector_component_design_option !== undefined) {
                $('.denture_partial_upper_connector_component_design_option:radio[name=denture_partial_upper_connector_component_design_option][value="' + this.denture_settings['partial_up'].denture_partial_upper_connector_component_design_option + '"]').iCheck('check');
            }
            if (this.denture_settings['partial_up'].denture_partial_lower_connector_component_design_option !== undefined) {
                $('.denture_partial_lower_connector_component_design_option:radio[name=denture_partial_lower_connector_component_design_option][value="' + this.denture_settings['partial_up'].denture_partial_lower_connector_component_design_option + '"]').iCheck('check');
            }
            if (this.denture_settings['partial_up'].denture_partial_posterior_teeth_material_option !== undefined) {
                $('.denture_partial_posterior_teeth_material_option:radio[name=denture_partial_posterior_teeth_material_option][value="' + this.denture_settings['partial_up'].denture_partial_posterior_teeth_material_option + '"]').iCheck('check');
            }
            if (this.denture_settings['partial_up'].denture_partial_base_material_option !== undefined) {
                $('.denture_partial_base_material_option:radio[name=denture_partial_base_material_option][value="' + this.denture_settings['partial_up'].denture_partial_base_material_option + '"]').iCheck('check');
            }
            if (this.denture_settings['partial_up'].denture_partial_anterior_teeth_value !== undefined) {
                $('.denture_partial_anterior_teeth_value').val(this.denture_settings['partial_up'].denture_partial_anterior_teeth_value);
            }
        }
    },
    load_options_into_radios_down: function () {

        if (this.denture_settings['partial_down'] !== undefined) {

            if (this.denture_settings['partial_down'].denture_partial_arch_option !== undefined) {
                this.denture_settings['partial_down'].denture_partial_arch_option.forEach(function (entry) {
                    $('.denture_partial_arch_option:checkbox[name=denture_partial_arch_option][value="' + entry + '"]').iCheck('check');
                });
            }
            if (this.denture_settings['partial_down'].denture_partial_order_option !== undefined) {
                this.denture_settings['partial_down'].denture_partial_order_option.forEach(function (entry) {
                    $('.denture_partial_order_option:checkbox[name=denture_partial_order_option][value="' + entry + '"]').iCheck('check');
                });
            }
            if (this.denture_settings['partial_down'].denture_partial_teeth_material_option !== undefined) {
                $('.denture_partial_teeth_material_option:radio[name=denture_partial_teeth_material_option][value="' + this.denture_settings['partial_down'].denture_partial_teeth_material_option + '"]').iCheck('check');
            }
            if (this.denture_settings['partial_down'].denture_partial_seat_component_design_option !== undefined) {
                this.denture_settings['partial_down'].denture_partial_seat_component_design_option.forEach(function (entry) {
                    $('.denture_partial_seat_component_design_option:checkbox[name=denture_partial_seat_component_design_option][value="' + entry + '"]').iCheck('check');

                });
            }
            if (this.denture_settings['partial_down'].denture_partial_upper_connector_component_design_option !== undefined) {
                $('.denture_partial_upper_connector_component_design_option:radio[name=denture_partial_upper_connector_component_design_option][value="' + this.denture_settings['partial_down'].denture_partial_upper_connector_component_design_option + '"]').iCheck('check');
            }
            if (this.denture_settings['partial_down'].denture_partial_lower_connector_component_design_option !== undefined) {
                $('.denture_partial_lower_connector_component_design_option:radio[name=denture_partial_lower_connector_component_design_option][value="' + this.denture_settings['partial_down'].denture_partial_lower_connector_component_design_option + '"]').iCheck('check');
            }
            if (this.denture_settings['partial_down'].denture_partial_posterior_teeth_material_option !== undefined) {
                $('.denture_partial_posterior_teeth_material_option:radio[name=denture_partial_posterior_teeth_material_option][value="' + this.denture_settings['partial_down'].denture_partial_posterior_teeth_material_option + '"]').iCheck('check');
            }
            if (this.denture_settings['partial_down'].denture_partial_base_material_option !== undefined) {
                $('.denture_partial_base_material_option:radio[name=denture_partial_base_material_option][value="' + this.denture_settings['partial_down'].denture_partial_base_material_option + '"]').iCheck('check');
            }
            if (this.denture_settings['partial_down'].denture_partial_anterior_teeth_value !== undefined) {
                $('.denture_partial_anterior_teeth_value').val(this.denture_settings['partial_down'].denture_partial_anterior_teeth_value);
            }
        }
    }
};


New_Case_Denture_Partial.prepare_events();
