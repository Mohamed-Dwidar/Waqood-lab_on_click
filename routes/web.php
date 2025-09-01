<?php

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('/', 'Dent\Auth\AuthController@loginForm');
Route::get('/logout', 'Auth\LoginController@logout');

Route::get('order/create/{view}', 'OrderController@createOrder');
Route::get('/terms', 'Admin\SettingsController@termsView')->name('admin.settings.termsView');

////Admin////
Route::group(['prefix' => 'admin'], function () {
    Route::get('/login', 'Admin\Auth\AuthController@loginForm');
    Route::post('/login', 'Admin\Auth\AuthController@login');
    Route::get('/logout', 'Admin\Auth\AuthController@logout');

    Route::post('password/email', 'Admin\Auth\ForgotPasswordController@sendResetLinkEmail')->name('admin.password.email');
    Route::get('password/reset', 'Admin\Auth\ForgotPasswordController@showLinkRequestForm')->name('admin.password.reset');
    Route::get('password/reset/{token}', 'Admin\Auth\ResetPasswordController@showResetForm')->name('admin.password.reset.token');
    Route::post('password/reset', 'Admin\Auth\ResetPasswordController@reset')->name('admin.password.update');

    Route::get('/', 'Admin\ReportsController@showReports');
    Route::get('/dashboard', 'Admin\ReportsController@showReports')->name('admin.dashboard');

    Route::get('/orders', 'Admin\OrdersController@listOrders')->name('admin.orders.list_orders');
    Route::post('/orders/updateStatus', 'Admin\OrdersController@updateStatusAjax');
    Route::get('/orders/updateStatus/{order_id}/{status_id}', 'Admin\OrdersController@updateStatus')->name('lab.orders.update_status');
    Route::post('/orders/chatHistory', 'Admin\OrdersController@getChatHistoryAjax');
    Route::post('/orders/orderLogs', 'Admin\OrdersController@getOrderLogsAjax');

    Route::get('/dentists', 'Admin\DentistsController@listDentists')->name('admin.dentists.list_dentists');
    Route::post('/dentists/add', 'Admin\DentistsController@add')->name('admin.dentists.add');
    Route::post('/dentists/update', 'Admin\DentistsController@update')->name('admin.dentists.update');
    Route::post('/dentists/updateStatus', 'Admin\DentistsController@updateStatusAjax');
    Route::post('/dentists/updateStatusMulti', 'Admin\DentistsController@updateStatusMultiAjax');

    Route::get('/labs', 'Admin\LabsController@listLabs')->name('admin.labs.list_labs');
    Route::get('/labs/add', 'Admin\LabsController@add')->name('admin.labs.add');
    Route::post('/labs/store', 'Admin\LabsController@store')->name('admin.labs.store');
    Route::get('/labs/edit', 'Admin\LabsController@edit')->name('admin.labs.edit');
    Route::post('/labs/update', 'Admin\LabsController@update')->name('admin.labs.update');
    Route::post('/labs/updateStatus', 'Admin\LabsController@updateStatusAjax');
    Route::post('/labs/updateStatusMulti', 'Admin\LabsController@updateStatusMultiAjax');

    Route::get('/settings/account', 'Admin\SettingsController@account')->name('admin.settings.account');
    Route::post('/settings/updateAccount', 'Admin\SettingsController@updateAccount')->name('admin.settings.updateAccount');
    Route::post('/settings/account/validateMobile', 'Admin\SettingsController@validateMobileAjax');
    Route::post('/settings/account/sendVCode', 'Admin\SettingsController@sendVCodeAjax');
    Route::post('/settings/account/verifyNumber', 'Admin\SettingsController@verifyNumberAjax');
    Route::post('/settings/account/updateMobileNumber', 'Admin\SettingsController@updateMobileNumberAjax');
    Route::get('/settings/admins', 'Admin\SettingsController@admins')->name('admin.settings.admins');
    Route::post('/settings/addAdmin', 'Admin\SettingsController@addAdmin')->name('admin.settings.addAdmin');
    Route::post('/settings/updateAdmin', 'Admin\SettingsController@updateAdmin')->name('admin.settings.updateAdmin');
    Route::post('/settings/deleteAdmin', 'Admin\SettingsController@deleteAdmin')->name('admin.settings.deleteAdmin');
    Route::get('/settings/services', 'Admin\SettingsController@services')->name('admin.settings.services');
    Route::post('/settings/updateServiceAvailabilty', 'Admin\SettingsController@updateServiceAvailabilty');
    Route::post('/settings/addNewService', 'Admin\SettingsController@addNewService')->name('admin.settings.addNewService');
    Route::post('/settings/update_services', 'Admin\SettingsController@update_services')->name('admin.settings.update_services');
    Route::post('/settings/uploadServicesTemplate', 'Admin\SettingsController@uploadServicesTemplate')->name('admin.settings.uploadServicesTemplate');
    Route::get('/settings/bank_account', 'Admin\SettingsController@bank_account')->name('admin.settings.bank_account');
    Route::post('/settings/update_bank_account', 'Admin\SettingsController@update_bank_account')->name('admin.settings.update_bank_account');
    Route::get('/settings/promo_code', 'Admin\SettingsController@promo_code')->name('admin.settings.promo_code');
    Route::post('/settings/addPromoCode', 'Admin\SettingsController@addPromoCode')->name('admin.settings.addPromoCode');
    Route::post('/settings/updatePromoCode', 'Admin\SettingsController@updatePromoCode')->name('admin.settings.updatePromoCode');
    Route::post('/settings/deletePromoCode', 'Admin\SettingsController@deletePromoCode')->name('admin.settings.deletePromoCode');
    Route::get('/settings/terms', 'Admin\SettingsController@terms')->name('admin.settings.terms');
    Route::post('/settings/updateTerms', 'Admin\SettingsController@updateTerms')->name('admin.settings.updateTerms');
    Route::get('/settings/tax', 'Admin\SettingsController@tax')->name('admin.settings.tax');
    Route::post('/settings/updateTax', 'Admin\SettingsController@updateTax')->name('admin.settings.updateTax');

    Route::get('/payments', 'Admin\PaymentsController@listPayments')->name('admin.payments.list_payments');
    Route::get('/payments/history', 'Admin\PaymentsController@listHistory')->name('admin.payments.list_history');
    Route::get('/payments/pay', 'Admin\PaymentsController@makePaymentToLab')->name('admin.payments.makePaymentToLab');
    Route::post('/payments/getLabInvoices', 'Admin\PaymentsController@getLabInvoicesAjax');
    Route::post('/payments/payInvoices', 'Admin\PaymentsController@payInvoicesAjax');

    
    Route::get('/reports', 'Admin\ReportsController@showReports')->name('admin.reports.show_reports');
});


////Lab////
Route::group(['prefix' => 'lab'], function () {
    Route::get('/', 'Lab\OrdersController@listOrders');

    Route::get('/login', 'Lab\Auth\AuthController@loginForm');
    Route::post('/login', 'Lab\Auth\AuthController@login');
    Route::get('/logout', 'Lab\Auth\AuthController@logout');

    Route::post('password/email', 'Lab\Auth\ForgotPasswordController@sendResetLinkEmail')->name('lab.password.email');
    Route::get('password/reset', 'Lab\Auth\ForgotPasswordController@showLinkRequestForm')->name('lab.password.reset');
    Route::get('password/reset/{token}', 'Lab\Auth\ResetPasswordController@showResetForm')->name('lab.password.reset.token');
    Route::post('password/reset', 'Lab\Auth\ResetPasswordController@reset')->name('lab.password.update');
    
    Route::get('/orders', 'Lab\OrdersController@listOrders')->name('lab.orders.list_orders');
    Route::get('/orders/readNotifi/{order_id}', 'Lab\OrdersController@readNotifi')->name('lab.orders.read_notifi');
    Route::post('/orders/updateStatus', 'Lab\OrdersController@updateStatusAjax');
    Route::post('/orders/assignTech', 'Lab\OrdersController@assignTechAjax');
    // Route::get('/orders/assignTech', 'Lab\OrdersController@assignTechAjax');
    Route::get('/orders/updateStatus/{order_id}/{status_id}', 'Lab\OrdersController@updateStatus')->name('lab.orders.update_status');
    Route::post('/orders/chatHistory', 'Lab\OrdersController@getChatHistoryAjax');
    
    Route::get('/settings/account', 'Lab\SettingsController@account')->name('lab.settings.account');
    Route::post('/settings/updateAccount', 'Lab\SettingsController@updateAccount')->name('lab.settings.updateAccount');
    Route::post('/settings/account/validateMobile', 'Lab\SettingsController@validateMobileAjax');
    Route::post('/settings/account/sendVCode', 'Lab\SettingsController@sendVCodeAjax');
    Route::post('/settings/account/verifyNumber', 'Lab\SettingsController@verifyNumberAjax');
    Route::post('/settings/account/updateMobileNumber', 'Lab\SettingsController@updateMobileNumberAjax');
    Route::get('/settings/technicians', 'Lab\SettingsController@technicians')->name('lab.settings.technicians');
    Route::post('/settings/addTechnician', 'Lab\SettingsController@addTechnician')->name('lab.settings.addTechnician');
    Route::post('/settings/updateTechnician', 'Lab\SettingsController@updateTechnician')->name('lab.settings.updateTechnician');
    Route::post('/settings/deleteTechnician', 'Lab\SettingsController@deleteTechnician')->name('lab.settings.deleteTechnician');
    Route::get('/settings/services', 'Lab\SettingsController@services')->name('lab.settings.services');
    Route::post('/settings/update_services', 'Lab\SettingsController@update_services')->name('lab.settings.update_services');
    Route::post('/settings/uploadServicesTemplate', 'Lab\SettingsController@uploadServicesTemplate')->name('lab.settings.uploadServicesTemplate');
    Route::get('/settings/payment_method', 'Lab\SettingsController@payment_method')->name('lab.settings.payment_method');
    Route::post('/settings/update_payment_method', 'Lab\SettingsController@update_payment_method')->name('lab.settings.update_payment_method');
    Route::get('/settings/location', 'Lab\SettingsController@location')->name('lab.settings.location');
    Route::post('/settings/update_location', 'Lab\SettingsController@update_location')->name('lab.settings.update_location');
    Route::get('/settings/promo_code', 'Lab\SettingsController@promo_code')->name('lab.settings.promo_code');
    Route::post('/settings/addPromoCode', 'Lab\SettingsController@addPromoCode')->name('lab.settings.addPromoCode');
    Route::post('/settings/updatePromoCode', 'Lab\SettingsController@updatePromoCode')->name('lab.settings.updatePromoCode');
    Route::post('/settings/deletePromoCode', 'Lab\SettingsController@deletePromoCode')->name('lab.settings.deletePromoCode');

    Route::get('/invoices', 'Lab\InvoicesController@listInvoices')->name('lab.invoices.list_invoices');
    Route::get('/reports', 'Lab\ReportsController@showReports')->name('lab.reports.show_reports');
});


////Dentist////
Route::group(['prefix' => 'dent'], function () {
    Route::get('/login', 'Dent\Auth\AuthController@loginForm')->name('dent.login');
    Route::post('/login', 'Dent\Auth\AuthController@login');
    Route::get('/logout', 'Dent\Auth\AuthController@logout')->name('dent.logout');

    Route::get('/pilotLogin/{jwtToken}', 'Dent\Auth\AuthController@pilotLogin');
    

    Route::get('password/reset', 'Dent\Auth\ForgotPasswordController@showLinkRequestForm')->name('dent.password.reset');
    Route::post('password/email', 'Dent\Auth\ForgotPasswordController@sendResetLinkEmail')->name('dent.password.email');
    Route::get('password/reset/{token}', 'Dent\Auth\ResetPasswordController@showResetForm')->name('dent.password.reset.token');
    Route::post('password/reset', 'Dent\Auth\ResetPasswordController@reset')->name('dent.password.update');

    // Route::get('/', 'Dent\DashboardController@index');
    Route::get('/', 'Dent\OrderController@createNew');
    Route::get('/dashboard', 'Dent\DashboardController@index');

    Route::get('order/chooseProfile', 'Dent\OrderController@chooseProfile')->name('dent.order.chooseProfile');
    Route::post('order/initOrder', 'Dent\OrderController@initOrder')->name('dent.order.initOrder');
    Route::get('order/create', 'Dent\OrderController@createNew')->name('dent.order.create');
    Route::post('order/save', 'Dent\OrderController@store')->name('dent.order.save');

    Route::get('order/edit/{order_id}/{serviceName?}', 'Dent\OrderController@edit')->name('dent.order.edit');

    Route::post('order/update', 'Dent\OrderController@update')->name('dent.order.update');
    Route::get('order/showInfo/{order_id}', 'Dent\OrderController@showOrderDetails')->name('dent.order.showInfo');
    Route::get('order/chooseLab/{order_id}', 'Dent\OrderController@chooseLab')->name('dent.order.chooseLab');
    Route::post('order/saveLab', 'Dent\OrderController@assignLab')->name('dent.order.saveLab');
    Route::get('order/selectLocation/{order_id}', 'Dent\OrderController@selectLocation')->name('dent.order.selectLocation');
    Route::post('order/saveLocation', 'Dent\OrderController@setDelivery')->name('dent.order.saveLocation');

    Route::get('order/payments/{order_id}', 'Dent\OrderController@payments')->name('dent.order.payments');

    Route::post('order/savePayment', 'Dent\OrderController@savePayment')->name('dent.order.savePayment');
    Route::get('order/summary/{order_id}', 'Dent\OrderController@summary')->name('dent.order.summary');
    Route::post('order/applyPromoCode', 'Dent\OrderController@applyPromoCodeAjax');
    Route::get('order/hyperpay/{order_id}', 'Dent\OrderController@hyperpay')->name('dent.order.hyperpay');
    Route::get('order/pay/{order_id}', 'Dent\OrderController@pay')->name('dent.order.pay');
    Route::get('order/completed/{data}', 'Dent\OrderController@completed')->name('dent.order.completed');
    Route::get('order/deleteService/{order_id}/{order_service_id}', 'Dent\OrderController@deleteService')->name('dent.order.deleteService');
});

Route::group(['prefix' => 'payment'], function () {

    Route::get('test', 'Dent\PaymentController@test')->name('payment.test');
    Route::post('do', 'Dent\PaymentController@do')->name('payment.do');
    Route::get('result', 'Dent\PaymentController@result')->name('payment.result');

});

////Technician////
// Route::group(['prefix' => 'tech'], function () {
//     Route::get('/login', 'Auth\LoginController@showTechLoginForm')->name('techLogin');
//     Route::post('/login', 'Auth\LoginController@techLogin');
//     Route::get('/register', 'Auth\RegisterController@showTechRegisterForm');
//     Route::post('/register', 'Auth\RegisterController@createTech');
//     Route::post('/logout', 'Auth\LoginController@logoutTech')->name('techLogout');
//     Route::get('/dashboard', 'Tech\DashboardController@index')->name('techDashboard');
// });
