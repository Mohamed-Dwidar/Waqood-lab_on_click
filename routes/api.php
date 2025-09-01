<?php

Route::get('/termsConditions', 'Api\PublicController@terms');

////////CRON//////
Route::group(['prefix' => 'cron'], function () {
    Route::get('/approveExpOders', 'Api\DentistController@ApproveExpOrdersCRON');    
});

////////Dentist//////
Route::group(['prefix' => 'dent'], function () {
    Route::post('/checkMobileNu', 'Api\DentistController@checkMobileNu');
    Route::post('/signUp', 'Api\DentistController@signUp');
    Route::post('/signIn', 'Api\DentistController@signIn');
    Route::post('/removeDent', 'Api\DentistController@removeDent');

    Route::post('/forgotPassword', 'Api\DentistController@forgotPassword');
    Route::post('/checkPassVcode', 'Api\DentistController@checkPassVcode');
    Route::post('/setNewPassword', 'Api\DentistController@setNewPassword');

    Route::get('/mainReports', 'Api\DentistController@mainReports');
});

Route::group(['prefix' => 'dent', 'middleware' => 'auth:api'], function () {
    Route::get('/logOut', 'Api\DentistController@signOut');
    Route::post('/updateAccount', 'Api\DentistController@updateAccount');
    Route::post('/updateMobile', 'Api\DentistController@updateMobile');
    Route::post('/refreshPushToken', 'Api\DentistController@refreshPushToken');
    Route::post('/resetPassword', 'Api\DentistController@resetPassword');
    Route::get('/listProfiles', 'Api\DentistController@listProfiles');
    Route::get('/getInfo', 'Api\DentistController@getInfo');

    Route::post('/addProfile', 'Api\DentistController@addProfile');
    Route::post('/updateProfile', 'Api\DentistController@updateProfile');
    Route::post('/updateProfile', 'Api\DentistController@updateProfile');
    Route::post('/removeProfile', 'Api\DentistController@removeProfile');
    Route::get('/profileInfo/{id}', 'Api\DentistController@getProfileInfo');
    Route::post('/activeDeactiveProfile', 'Api\DentistController@activeDeactiveProfile');
    Route::post('/addPaymentCard', 'Api\DentistController@addPaymentCard');
    Route::get('/getPaymentCards', 'Api\DentistController@getPaymentCards');
    Route::post('/removePaymentCard', 'Api\DentistController@removePaymentCard');


    Route::post('/addPaymentMethod', 'Api\DentistController@addPaymentMethod');
    Route::get('/listPaymentMethods', 'Api\DentistController@listPaymentMethods');
    Route::post('/removePaymentMethod', 'Api\DentistController@removePaymentMethod');

    Route::post('/listOrders', 'Api\DentistController@listOrders');
    Route::get('/orderDetails/{id}', 'Api\DentistController@orderDetails');
    Route::post('/ordersSearch', 'Api\DentistController@ordersSearch');
    Route::post('/ordersFilter', 'Api\DentistController@ordersFilter');
    Route::post('/approveOrder', 'Api\DentistController@approveOrder');
    Route::post('/rejectOrder', 'Api\DentistController@rejectOrder');

    Route::get('/listStatuses', 'Api\DentistController@listStatuses');
    Route::get('/listLabs', 'Api\DentistController@listLabs');
    Route::get('/listServicesOptions', 'Api\DentistController@listServicesOptions');

    Route::post('/mainReports', 'Api\DentistController@mainReports');
    Route::post('/labReport', 'Api\DentistController@labReport');
    Route::get('/setOptionsPrices', 'Api\DentistController@setOptionsPrices');      //will delete
    
    Route::post('/chatNotifi', 'Api\DentistController@chatNotifi');
    Route::post('/chatAttachment', 'Api\DentistController@chatAttachment');
});
//////////////////////


////////Technician//////
Route::group(['prefix' => 'tech'], function () {
    // Route::post('/checkMobileNu', 'Api\TechnicianController@checkMobileNu');
    Route::post('/signUp', 'Api\TechnicianController@signUp');
    Route::post('/signIn', 'Api\TechnicianController@signIn');
    Route::post('/forgotPassword', 'Api\TechnicianController@forgotPassword');
    Route::post('/checkPassVcode', 'Api\TechnicianController@checkPassVcode');
    Route::post('/resetPassword', 'Api\TechnicianController@resetPassword');

    Route::post('/testNotification', 'Api\TechnicianController@testNotification');
});

Route::group(['prefix' => 'tech', 'middleware' => 'auth:api'], function () {
    Route::get('/logOut', 'Api\TechnicianController@signOut');
    Route::post('/refreshPushToken', 'Api\TechnicianController@refreshPushToken');
    Route::post('/setPassword', 'Api\TechnicianController@setPassword');

    Route::post('/listOrders', 'Api\TechnicianController@listOrders');
    Route::get('/orderDetails/{id}', 'Api\TechnicianController@orderDetails');
    Route::post('/completeOrder', 'Api\TechnicianController@completeOrder');

    Route::get('/listStatuses', 'Api\TechnicianController@listStatuses');
    Route::get('/listDentists', 'Api\TechnicianController@listDentists');
    
    Route::post('/chatNotifi', 'Api\TechnicianController@chatNotifi');
    Route::post('/chatAttachment', 'Api\TechnicianController@chatAttachment');

    
});
//////////////////////

Route::post('/get-result', 'Api\PaymentAPIController@getResult');

Route::get('/get-store-checkout-id', 'Api\PaymentAPIController@getStoreDataStandAlone');
Route::get('/get-shopper-result-url', 'Api\PaymentAPIController@getShopperResultURL');
Route::get('/get-checkout-id', 'Api\PaymentAPIController@getCheckoutId');

Route::get('/delete', 'Api\PaymentAPIController@delete');
