/////////////////////////////////////////////////
/////////////Diagnostic /////////////////////////
/////////////////////////////////////////////////

//Diagnostic drag and drop
function performClick(elemId) {
    var elem = document.getElementById(elemId);
    if(elem && document.createEvent) {
        var evt = document.createEvent("MouseEvents");
        //evt.initEvent("click", true, false);
        // set onchange event to call callback when user has selected file
        elem.addEventListener('change', handleAction);
        // dispatch a click event to open the file dialog
        //elem.dispatchEvent(evt);
    }
}

function handleAction(e) {
    $('.upload_diagnostic_upload_name').text('');
    for (var i = 0; i <= e.target.files.length - 1; i++) {
        $('.upload_diagnostic_upload_name').append(e.target.files[i].name + "<br>");
    }
}

//Tabs Click for diagnostic categories
$('.diagnostic-category-btn').click(function (e) {
    $('.diagnostic-category-btn').removeClass('active');
    $(this).addClass('active');
});

$('#diagnostic_study_model_item').click(function (e) {

    e.preventDefault();
    $('#diagnostic_teeth').hide();
    $('.changing_div').hide();
    $('.diagnostic_study_model_options_div').show();
    $(this).addClass('active');
    $('#diagnostic_study_model_item').removeClass('active');

    if ($('#' + $(this).attr('data-divId')).text().length > 0) {
        $('#' + $(this).attr('data-divId')).show();
    }

});

$('#diagnostic_study_waxup_item').click(function (e) {

    e.preventDefault();
    $('#diagnostic_teeth').show();
    $('.changing_div').hide();
    $('.diagnostic_study_model_options_div').hide();

    $(this).addClass('active');
    $('#diagnostic_study_model_item').removeClass('active');

    if ($('#' + $(this).attr('data-divId')).text().length > 0) {
        $('#' + $(this).attr('data-divId')).show();
    }

});

///update the button label hint
$(".diagnostic_study_model_options_div input[type=checkbox]").click(function (e) {
    alert(44);
    var labelName = $(this).attr('label');
    var currentHint = $('.diagnostic-category-btn a span').html();
    var newCurrentHint = '';
    if (this.checked) {
        if (currentHint == '') {
            newCurrentHint = labelName;
        } else {
            newCurrentHint = currentHint + "+" + labelName;
        }
    } else {
        newCurrentHint = '+' + currentHint;
        newCurrentHint = newCurrentHint.replace('+' + labelName, '');
        newCurrentHint = newCurrentHint.replace(/^(\+)/, "");
    }
    alert(33);

    $('.diagnostic-category-btn a span').html(newCurrentHint);
});


/////////////////////////////////////////////////
///////////// Crown /////////////////////////
/////////////////////////////////////////////////

//display and hide options
$('#crown_teeth_action_list .crown-category-btn a').click(function (e) {

    e.preventDefault();
    $('#crown_teeth_action_list .crown-category-btn').removeClass('active');
    $('#crown_teeth_action_list .crown-category-btn a').removeClass('active');
    $(this).addClass('active');
    $(this).parent().addClass('active');

    $('#crown_teeth_action_options div.options-div').hide();

    if ($('#' + $(this).attr('data-divId')).text().length > 0) {
        if ($(this).attr('data-divId') == 'crown_material_div') {
            var crown_restorationVal = $("input[name=crown_restoration_option]:checked").val();

            $('.crown-c' + crown_restorationVal).show();
        } else {
            $('#' + $(this).attr('data-divId')).show();
        }
    }

});

//Crown drag and drop
function performClickCrown(elemId) {
    var elem = document.getElementById(elemId);
    if(elem && document.createEvent) {
        var evt = document.createEvent("MouseEvents");
        // set onchange event to call callback when user has selected file
        elem.addEventListener('change', handleActionCrown);
        // dispatch a click event to open the file dialog
        //elem.dispatchEvent(evt);
    }
}
function handleActionCrown(e) {
    $('.upload_crown_upload_name').text('');
    for (var i = 0; i <= e.target.files.length - 1; i++) {
        $('.upload_crown_upload_name').append('<span>' + e.target.files[i].name + '</span><br>');
    }
}


/////////////////////////////////////////////////
///////////// Bridge /////////////////////////
/////////////////////////////////////////////////

//display and hide options
$('#bridge_teeth_action_list .bridge-category-btn a').click(function (e) {

    e.preventDefault();
    $('#bridge_teeth_action_list .bridge-category-btn').removeClass('active');
    $('#bridge_teeth_action_list .bridge-category-btn a').removeClass('active');
    $(this).addClass('active');
    $(this).parent().addClass('active');

    $('#bridge_teeth_action_options div.options-div').hide();

    // if ($('#' + $(this).attr('data-divId')).text().length > 0) {
    //     $('#' + $(this).attr('data-divId')).show();
    // }

    if ($('#' + $(this).attr('data-divId')).text().length > 0) {
        if ($(this).attr('data-divId') == 'bridge_material_div') {
            var bridge_restorationVal = $("input[name=bridge_restoration_option]:checked").val();

            $('.bridge-c' + bridge_restorationVal).show();
        } else {
            $('#' + $(this).attr('data-divId')).show();
        }
    }



});

//bridge drag and drop
function performClickBridge(elemId) {
    var elem = document.getElementById(elemId);
    if(elem && document.createEvent) {
        var evt = document.createEvent("MouseEvents");
        // set onchange event to call callback when user has selected file
        elem.addEventListener('change', handleActionBridge);
        // dispatch a click event to open the file dialog
        //elem.dispatchEvent(evt);
    }
}
function handleActionBridge(e) {
    $('.upload_bridge_upload_name').text('');
    for (var i = 0; i <= e.target.files.length - 1; i++) {
        $('.upload_bridge_upload_name').append('<span>' + e.target.files[i].name + '</span><br>');
    }
}

/////////////////////////////////////////////////
///////////// Denture /////////////////////////
/////////////////////////////////////////////////

//display and hide options
$('#denture_complete_teeth_action_list .denture_complete-category-btn a').click(function (e) {

    e.preventDefault();
    $('#denture_complete_teeth_action_list .denture_complete-category-btn').removeClass('active');
    $('#denture_complete_teeth_action_list .denture_complete-category-btn a').removeClass('active');
    $(this).addClass('active');
    $(this).parent().addClass('active');

    $('#denture_complete_teeth_action_options div.options-div').hide();

    if ($('#' + $(this).attr('data-divId')).text().length > 0) {
        $('#' + $(this).attr('data-divId')).show();
    }

});

$('#denture_partial_teeth_action_list .denture_partial-category-btn a').click(function (e) {

    e.preventDefault();
    $('#denture_partial_teeth_action_list .denture_partial-category-btn').removeClass('active');
    $('#denture_partial_teeth_action_list .denture_partial-category-btn a').removeClass('active');
    $(this).addClass('active');
    $(this).parent().addClass('active');

    $('#denture_partial_teeth_action_options div.options-div').hide();

    if ($('#' + $(this).attr('data-divId')).text().length > 0) {
        $('#' + $(this).attr('data-divId')).show();
    }

});

//denture drag and drop
function performClickDenture(elemId) {
    var elem = document.getElementById(elemId);
    if(elem && document.createEvent) {
        var evt = document.createEvent("MouseEvents");
        // set onchange event to call callback when user has selected file
        elem.addEventListener('change', handleActionDenture);
        // dispatch a click event to open the file dialog
        //elem.dispatchEvent(evt);
    }
}
function handleActionDenture(e) {
    $('.upload_denture_upload_name').text('');
    for (var i = 0; i <= e.target.files.length - 1; i++) {
        $('.upload_denture_upload_name').append('<span>' + e.target.files[i].name + '</span><br>');
    }
}

/////////////////////////////////////////////////
///////////// Additional /////////////////////////
/////////////////////////////////////////////////

//display and hide options
$('#additional_teeth_action_list .additional-category-btn a').click(function (e) {

    e.preventDefault();
    $('#additional_teeth_action_list .additional-category-btn').removeClass('active');
    $('#additional_teeth_action_list .additional-category-btn a').removeClass('active');
    $(this).addClass('active');
    $(this).parent().addClass('active');

    $('#additional_teeth_action_options div.options-div').hide();

    if ($('#' + $(this).attr('data-divId')).text().length > 0) {
        $('#' + $(this).attr('data-divId')).show();
    }

});

//a drag and drop
function performClickAddtional(elemId) {
    var elem = document.getElementById(elemId);
    if(elem && document.createEvent) {
        var evt = document.createEvent("MouseEvents");
        // set onchange event to call callback when user has selected file
        elem.addEventListener('change', handleActionAddtional);
        // dispatch a click event to open the file dialog
        //elem.dispatchEvent(evt);
    }
}
function handleActionAddtional(e) {
    $('.upload_additional_upload_name').text('');
    for (var i = 0; i <= e.target.files.length - 1; i++) {
        $('.upload_additional_upload_name').append('<span>' + e.target.files[i].name + '</span><br>');
    }
}


/////////////////////////////////////////////////
///////////// General /////////////////////////
/////////////////////////////////////////////////

//Remove Default Main Menu
$(document).ready(function () {
    $('.main-menu:first').remove();

    //Form Validation
    'use strict';

    // Input, Select, Textarea validations except submit button
    $("input,select,textarea").not("[type=submit]").jqBootstrapValidation();

    // Square Checkbox & Radio
    $('.skin-square input').iCheck({
        checkboxClass: 'icheckbox_minimal-aero',
        radioClass: 'iradio_square-aero',
        increaseArea: '100%' // optional
    });


});


//Tabs Click
$('.new_case_menu li a').click(function (e) {

    e.preventDefault();
    $('.content_menu').hide();
    $('.new_case_menu li').removeClass('active');
    $(this).parent('li').addClass('active');
    $('#content_menu_' + $(this).parent('li').index()).show();

    if($('.d-md-none').is(":visible")) {
        $('.vertical-layout').removeClass('menu-open');
        $('.vertical-layout').addClass('menu-hide');
    }

});


//Clear input
$('.clear_textarea').click(function (e) {
    e.preventDefault();
    var clearedId = $(this).attr('data-clearId');
    $('#' + clearedId).val('');
});

$('.pickadate-short-string-due').pickadate({
    weekdaysShort: ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'],
    format: 'd mmmm yyyy',
    formatSubmit: 'yyyy-mm-dd',
    showMonthsShort: true,
    min: 5,
    today: false,
    close: false,
    clear: false,
    onSet: function (context) {
        if (new Date(context.select) != '') {
            enable_order();
        } else {
            alert('Due Date required');
        }
    }
});

$('.pickadate-short-string').pickadate({
    weekdaysShort: ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'],
    format: 'd mmmm yyyy',
    formatSubmit: 'yyyy-mm-dd',
    showMonthsShort: true,
    min: Date.now(),
    today: false,
    close: false,
    clear: false,
});

$('#req_1').change(function (e) {
    enable_order(e);
});
$('#req_2').change(function (e) {
    enable_order(e);
});
$('#req_3').change(function (e) {
    enable_order(e);
});

$('input:radio[name=patient_gender]').change(function () {
    enable_order(e);
});

function enable_order(e) {
    if ($('#req_1').val() != '' && $('#req_2').val() != '' && $('#req_3').val() != '' && $('#req_4').val() != '' && $('input:radio[name=patient_gender]') != '') {
        $('.new_case_tabs').removeClass('disable_tab');
        $('.new_case_menu .main-menu-content ul li.nav-item').removeClass('disable_tab');
    } else {
        $('.new_case_tabs').addClass('disable_tab');
        $('.new_case_menu .main-menu-content ul li.nav-item').addClass('disable_tab');
    }

}
////////////Submit popup///////

$(document).ready(function () {
    // alert($('#crownServOrder').val());
    $("#newOrderFrm").on('submit', function () {
        var reqMsg = "<b>Missing required fields in :</b> ";

        /////Crown/////
        var crownReqs = chechCrownReqFields();
        if (crownReqs !== false) { //if found required fields err
            //alert(JSON.stringify(crownReqs));
            for (var cToothNu in crownReqs) {
                reqMsg = reqMsg + " <li>Crown <small>Tooth - " + cToothNu + "</small></li>";
            }
        }
        ////////////

        /////Bridge/////
        var bridgeReqs = chechBridgeReqFields();
        if (bridgeReqs !== false) { //if found required fields err
            //alert(JSON.stringify(bridgeReqs));
            for (var bToothNu in bridgeReqs) {
                reqMsg = reqMsg + " <li>(Bridge <small>Tooth - " + bToothNu + "</small></li>";
            }
        }

        /////Denture/////
        var dentureReqs = chechDentureReqFields();
        if (dentureReqs !== false) { //if found required fields err
            //alert(JSON.stringify(dentureReqs));
            for (var dToothNu in dentureReqs) {
                reqMsg = reqMsg + " <li>(Denture Partials <small>Tooth - " + dToothNu + "</small></li>";
            }
        }
        ////////////

        if (reqMsg != "<b>Missing required fields in :</b> ") {
            $('#is_save').val('save');

            $('#errReqMsg').html(reqMsg);
            $('#errReq').show();
            $('#errReqModal').modal('show'); //show err modal
            return false;
        }
    });


    function chechCrownReqFields() {
        var crownVal = $('#crownServOrder').val();
        if (crownVal != '') {
            var crownObj = JSON.parse(crownVal);
            var reqTeeth = {};
            for (var toothNu in crownObj) {
                var toothReqSet = false;
                $('#crown_teeth_list #tooth-' + toothNu).removeClass("required-field");
                if (crownObj.hasOwnProperty(toothNu)) {
                    var toothOptions = crownObj[toothNu];
                    // alert(toothOptions.crown_restoration_option);
                    // return false;
                    if (!$.isEmptyObject(toothOptions)) {
                        if (!toothOptions.hasOwnProperty('crown_restoration_option')) {
                            if (toothReqSet == false) {
                                reqTeeth[toothNu] = {};
                                toothReqSet = true;
                            }
                            reqTeeth[toothNu][1] = "Type of restoration";
                        }
                        if (!toothOptions.hasOwnProperty('crown_material_option')) {
                            if (toothReqSet == false) {
                                reqTeeth[toothNu] = {};
                                toothReqSet = true;
                            }
                            reqTeeth[toothNu][2] = "Material";
                        }
                        if (!toothOptions.hasOwnProperty('crown_shade_color_value')) {
                            if (toothReqSet == false) {
                                reqTeeth[toothNu] = {};
                                toothReqSet = true;
                            }
                            reqTeeth[toothNu][3] = "Shade Color";
                        }
                    } else {
                        if (toothReqSet == false) {
                            reqTeeth[toothNu] = {};
                            toothReqSet = true;
                        }
                        reqTeeth[toothNu][1] = "All";
                    }
                }
            }

            if (!$.isEmptyObject(reqTeeth)) {
                // alert(JSON.stringify(reqTeeth));
                for (var reqToothNu in reqTeeth) {
                    if (reqTeeth.hasOwnProperty(reqToothNu)) {
                        $('#crown_teeth_list #tooth-' + reqToothNu).addClass("required-field");
                    }
                }
                return reqTeeth;
            }
        }
        return false;
    }

    function chechBridgeReqFields() {
        var bridgeVal = $('#bridgeServOrder').val();
        if (bridgeVal != '') {
            var bridgeObj = JSON.parse(bridgeVal);
            var reqTeeth = {};
            for (var toothNu in bridgeObj) {
                var toothReqSet = false;
                $('#bridge_teeth_list #tooth-' + toothNu).removeClass("required-field");
                if (bridgeObj.hasOwnProperty(toothNu)) {
                    var toothOptions = bridgeObj[toothNu];
                    // alert(toothOptions.bridge_restoration_option);
                    // return false;
                    if (!$.isEmptyObject(toothOptions)) {
                        if (!toothOptions.hasOwnProperty('bridge_restoration_option')) {
                            if (toothReqSet == false) {
                                reqTeeth[toothNu] = {};
                                toothReqSet = true;
                            }
                            reqTeeth[toothNu][1] = "Type of restoration";
                        }
                        if (!toothOptions.hasOwnProperty('bridge_material_option')) {
                            if (toothReqSet == false) {
                                reqTeeth[toothNu] = {};
                                toothReqSet = true;
                            }
                            reqTeeth[toothNu][2] = "Material";
                        }
                        if (!toothOptions.hasOwnProperty('bridge_shade_color_value')) {
                            if (toothReqSet == false) {
                                reqTeeth[toothNu] = {};
                                toothReqSet = true;
                            }
                            reqTeeth[toothNu][3] = "Shade Color";
                        }
                    } else {
                        if (toothReqSet == false) {
                            reqTeeth[toothNu] = {};
                            toothReqSet = true;
                        }
                        reqTeeth[toothNu][1] = "All";
                    }
                }
            }

            if (!$.isEmptyObject(reqTeeth)) {
                // alert(JSON.stringify(reqTeeth));
                for (var reqToothNu in reqTeeth) {
                    if (reqTeeth.hasOwnProperty(reqToothNu)) {
                        $('#bridge_teeth_list #tooth-' + reqToothNu).addClass("required-field");
                    }
                }
                return reqTeeth;
            }
        }
        return false;
    }
    
    function chechDentureReqFields() {
        var dentureVal = $('#dentureServOrder').val();
        if (dentureVal != '') {
            var dentureObj = JSON.parse(dentureVal);
            var reqTeeth = {};
            for (var toothNu in dentureObj) {
                if (toothNu == 'complete')
                    continue;

                var toothReqSet = false;
                $('#denture_partial_teeth_list #tooth-' + toothNu).removeClass("required-field");
                if (dentureObj.hasOwnProperty(toothNu)) {
                    var toothOptions = dentureObj[toothNu];
                    // alert(toothOptions.denture_restoration_option);
                    // return false;
                    if (!$.isEmptyObject(toothOptions)) {
                        if (!toothOptions.hasOwnProperty('denture_partial_base_material_option')) {
                            if (toothReqSet == false) {
                                reqTeeth[toothNu] = {};
                                toothReqSet = true;
                            }
                            reqTeeth[toothNu][1] = "Denture Base Material";
                        }
                    } /*else {
                        if (toothReqSet == false) {
                            reqTeeth[toothNu] = {};
                            toothReqSet = true;
                        }
                        reqTeeth[toothNu][1] = "All";
                    }*/
                }
            }

            if (!$.isEmptyObject(reqTeeth)) {
                // alert(JSON.stringify(reqTeeth));
                for (var reqToothNu in reqTeeth) {
                    if (reqTeeth.hasOwnProperty(reqToothNu)) {
                        $('#denture_partial_teeth_list #tooth-' + reqToothNu).addClass("required-field");
                    }
                }
                return reqTeeth;
            }
        }
        return false;
    }




    // $("#newOrderFrm").on('submit', function () {

    //     $('#saving').show();
    //     $('#succSaved').hide();

    //     $('#submitModal').modal('show');

    //     setTimeout(function () {
    //         $('#saving').hide();
    //         $('#succSaved').show();
    //     }, 2000);
    //     return false;
    // });





});
/////////////////////////////////


document.addEventListener('touchstart', function addtouchclass(e){ // first time user touches the screen
    document.documentElement.classList.add('can-touch') // add "can-touch" class to document root using classList API
    document.removeEventListener('touchstart', addtouchclass, false) // de-register touchstart event
}, false)

$(window).load(function() {
    // When the page has loaded
    $('.navbar-header').fadeIn(2000);
});
