function showLoadingWindow() {
    $('#loadingModal').modal('show');
    $('#loadingModal #saving').show();
    $('#loadingModal #succSaved').hide();
}

function showSavedInLoadingWindow(msg = '') {
    $('#loadingModal #saving').hide();
    $('#loadingModal #succSaved').show();
    if(msg != ''){
        $('#loadingModal #succSaved #savedMsg').html(msg);
    }
}

function hideLoadingWindow() {
    $('#loadingModal').modal('hide');
}

function showErrorWindow(msg = '') {
    $('#errorModal').modal('show');
    if(msg != ''){
        $('#errorModal #errMsg').html(msg);
    }
}

function hideErrorWindow() {
    $('#errorModal').modal('hide');
}
