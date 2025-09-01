<?php

namespace App\Http\Controllers\Dent;

use App\DentistPaymentToken;
use Facades\App\Helpers\HyperPayService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use Illuminate\Support\Facades\Log;
use PDF;
use Mail;
use App\Order;
use App\Service;
use App\OrderService;
use App\OrderServiceFile;
use App\LabsService;
use App\Lab;
use App\DentistProfile;
use App\LabInvoice;
use App\Setting;
use function GuzzleHttp\json_encode;
use Illuminate\Filesystem\Filesystem;
use App\Helpers\FcmHelper;
use App\OrderLog;
use App\PromoCode;
use App\PromoCodeDentist;
use App\PromoCodeLab;
use App\ServiceOption;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:dent');
    }

    public function chooseProfile(Request $request)
    {
        $user = Auth::user();

        if ($user->dentist->status_id != 1) return redirect('/dent/logout');

        $profiles = DentistProfile::select('id', 'profile_name')
            ->where('is_active', 1)
            ->where('dentist_id', $user->dentist->id)
            ->get();
        return view('dent.order.choose_profile', compact('profiles'));
    }

    public function initOrder(Request $request)
    {
        $user = Auth::user();
        if ($user->dentist->status_id != 1) return redirect('/dent/logout');

        session()->put('profile_id', $request->profile_id);
        session()->save();
        return redirect()->route('dent.order.create');
    }

    public function createNew()
    {
        $user = Auth::user();
        if ($user->dentist->status_id != 1) return redirect('/dent/logout');

        // session()->get('profile_id');
        if (session()->has('profile_id')) {
            $all_services = Service::get();
            $active_options = ServiceOption::where('is_available', 1)->get()->pluck('id')->toArray();
            return view('dent.order.create', compact('all_services', 'active_options'));
        } else {
            return redirect()->route('dent.order.chooseProfile');
        }
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->dentist->status_id != 1) return redirect('/dent/logout');

        DB::statement("SET foreign_key_checks=0");

        // OrderServiceFile::truncate();
        // OrderService::truncate();
        // Order::truncate();

        // print_r($request->all());
        // exit;

        $user = Auth::user();

        //create the order record with the main data
        $request->validate([
            'patient_nrmber' => 'required',
            'patient_f_name' => 'required',
            'patient_l_name' => 'required',
            'patient_gender' => 'required',
            'due_date_submit' => 'required'
        ]);

        if (!session()->has('profile_id'))
            return redirect()->route('dent.order.chooseProfile');

        $request['order_nu'] = $this->genOrderNu();
        $request['dentist_id'] = $user->dentist->id;
        $request['profile_id'] = session()->get('profile_id');
        $request['lab_id'] = 0;
        $request['technician_id'] = 0;
        $request['patient_id'] = $request->patient_nrmber;
        $request['due_date'] = $request->due_date_submit;
        $request['next_appointment'] = $request->next_appointment_submit;
        $inserted_record = Order::create($request->all());
        $order_id = $inserted_record->id;
        ///////////////////////////////////////////////

        //create the orders folder
        if (!is_dir(public_path('uploads/orders'))) {     //Create the main Ordes folder if not created before
            mkdir(public_path('uploads/orders'));
        }

        if (!is_dir(public_path('uploads/orders/' . $order_id))) {     //Create the order folder if not created before
            mkdir(public_path('uploads/orders/' . $order_id));
        }
        //////////////////////////
        //Collect and save Diagnostic Service
        $diagnostic_have_files = $request->hasFile('services.1.files') ? 1 : 0;         //check if diagnostic service have files or not
        $this->collectSaveDiagnostic($order_id, $request->services[1], $diagnostic_have_files);

        //Collect and save Crown Service
        $crown_have_files = $request->hasFile('services.2.files') ? 1 : 0;         //check if crown service have files or not
        $this->collectSaveCrown($order_id, $request->services[2], $crown_have_files);

        //Collect and save Bridge Service
        $bridge_have_files = $request->hasFile('services.3.files') ? 1 : 0;         //check if bridge service have files or not
        $this->collectSaveBridge($order_id, $request->services[3], $bridge_have_files);

        //Collect and save Denture Service
        $denture_have_files = $request->hasFile('services.4.files') ? 1 : 0;         //check if denture service have files or not
        $this->collectSaveDenture($order_id, $request->services[4], $denture_have_files);

        //Collect and save Additional Services
        $additional_have_files = $request->hasFile('services.5.files') ? 1 : 0;         //check if additional services have files or not
        $this->collectSaveAdditional($order_id, $request->services[5], $additional_have_files);

        $order_services_count = OrderService::where('order_id', $order_id)
            ->count();

        ///Save Log///
        OrderLog::create(['user_id' => $user->id, 'order_id' => $order_id, 'status_id' => 1]);      //new
        /////

        $request->session()->forget('profile_id');
        if ($request->save_checkout == 'save' || $order_services_count <= 0) {
            return redirect()->route('dent.order.edit', $order_id);
        } else {
            return redirect()->route('dent.order.showInfo', $order_id);
        }
    }

    public function edit($orde_id, $serviceName = null)
    {
        $user = Auth::user();
        if ($user->dentist->status_id != 1) return redirect('/dent/logout');

        if ($serviceName == null) {
            $serviceName = 'Diagnostic';
        }
        $all_services = Service::get();
        $active_options = ServiceOption::where('is_available', 1)->get()->pluck('id')->toArray();
        $order = Order::where('id', $orde_id)->get()->first();
        // print_r($order->orderServices[0]->OrderServiceFile);
        // exit;
        return view('dent.order.edit', compact('order', 'all_services', 'serviceName', 'active_options'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if ($user->dentist->status_id != 1) return redirect('/dent/logout');

        $order_id = $request->id;

        //create the orders folder
        if (!is_dir(public_path('uploads/orders'))) {     //Create the main products folder if not created before
            mkdir(public_path('uploads/orders'));
        }

        if (!is_dir(public_path('uploads/orders/' . $order_id))) {     //Create the order folder if not created before
            mkdir(public_path('uploads/orders/' . $order_id));
        }
        //////////////////////////
        // print_r($request->all());
        // exit;
        //////Update////
        $request['patient_id'] = $request->patient_nrmber;
        $request['due_date'] = $request->due_date_submit;
        $request['next_appointment'] = $request->next_appointment_submit;
        //$inserted_record = Order::create($request->all());
        Order::findOrFail($request->id)->update($request->all());
        ///////////////////////////////////////////////


        //Collect and save Diagnostic Service
        $diagnostic_have_files = $request->hasFile('services.1.files') ? 1 : 0;         //check if diagnostic service have files or not
        $this->collectSaveDiagnostic($order_id, $request->services[1], $diagnostic_have_files);

        //Collect and save Crown Service
        $crown_have_files = $request->hasFile('services.2.files') ? 1 : 0;         //check if crown service have files or not
        $this->collectSaveCrown($order_id, $request->services[2], $crown_have_files);

        //Collect and save Bridge Service
        $bridge_have_files = $request->hasFile('services.3.files') ? 1 : 0;         //check if bridge service have files or not
        $this->collectSaveBridge($order_id, $request->services[3], $bridge_have_files);

        //Collect and save Denture Service
        $denture_have_files = $request->hasFile('services.4.files') ? 1 : 0;         //check if denture service have files or not
        $this->collectSaveDenture($order_id, $request->services[4], $denture_have_files);

        //Collect and save Additional Services
        $additional_have_files = $request->hasFile('services.5.files') ? 1 : 0;         //check if additional services have files or not
        $this->collectSaveAdditional($order_id, $request->services[5], $additional_have_files);

        $order_services_count = OrderService::where('order_id', $order_id)
            ->count();

        if ($request->save_checkout == 'save' || $order_services_count <= 0) {
            return redirect()->route('dent.order.edit', $order_id);
        } else {
            return redirect()->route('dent.order.showInfo', $order_id);
        }
    }

    private function collectSaveDiagnostic($order_id, $service_arr, $have_files)
    {
        $service_final_arr = [];

        //////collect and save the study-model category
        if (array_key_exists(1, $service_arr['cat'])) {
            if (!empty($service_arr['cat'][1])) {
                foreach ($service_arr['cat'][1] as $option_id) {
                    $service_final_arr[1][] = $option_id;
                }
            }
        }
        /////////////////////////////////

        //////collect and save the wax-up category
        if (array_key_exists(2, $service_arr['cat'])) {
            $service_arr['cat'][2] = preg_replace('/^,/', '', $service_arr['cat'][2]);

            if ($service_arr['cat'][2] != '') {
                $wax_up_final_arr = [];
                $arr_teeth = explode(',', $service_arr['cat'][2]);
                sort($arr_teeth);         //resort the teeth array
                $wax_up_final_arr['teeth'] = [];
                foreach ($arr_teeth as $tooth) {
                    if (!in_array($tooth, $wax_up_final_arr['teeth'])) {
                        $wax_up_final_arr['teeth'][] = $tooth;
                    }
                }
                $service_final_arr[2] = $wax_up_final_arr;
            }
        }
        /////////////////////////////////

        ///save the service ////
        if (!empty($service_final_arr)) {
            $saved_order_service = OrderService::where('order_id', $order_id)
                ->where('service_id', 1)
                ->first();

            $service_id = (!empty($saved_order_service)) ? $saved_order_service->id : 0;

            $service['order_id'] = $order_id;
            $service['service_id'] = 1;
            $service['impressions'] = isset($service_arr['enclosed_with']['impressions']) ? (implode(',', $service_arr['enclosed_with']['impressions'])) : "";
            $service['study_models'] = isset($service_arr['enclosed_with']['study_model']) ? (implode(',', $service_arr['enclosed_with']['study_model'])) : "";

            $service['have_bite'] = isset($service_arr['enclosed_with']['bite']) ? $service_arr['enclosed_with']['bite'] : 0;
            $service['other_info'] = isset($service_arr['enclosed_with']['other_check']) ? $service_arr['enclosed_with']['other'] : "";
            $service['further'] = $service_arr['further'];
            $service['categories_options'] = json_encode($service_final_arr);

            if ($service_id == 0) {         //add
                $service_record = OrderService::create($service);
                $service_id = $service_record->id;
            } else {                        //edit
                OrderService::where('id', $service_id)
                    ->update(
                        $service
                    );
            }
        } else {
            //Delete the OrderService record
            OrderService::where('order_id', $order_id)
                ->where('service_id', 1)
                ->delete();
            return false;
        }
        ////////////////////

        ///save the files if found ////
        if ($have_files) {            //check if diagnostic files uploaded
            $service_path = 'uploads/orders/' . $order_id . '/s1';
            if (!is_dir(public_path($service_path))) {
                mkdir(public_path($service_path));
            }
            foreach ($service_arr['files'] as $one_file) {
                $imageName = time() . '_' . mt_rand(10, 999) . '.' . $one_file->getClientOriginalExtension();
                $one_file->move(public_path($service_path), $imageName);

                $serviceFile['order_service_id'] = $service_id;
                $serviceFile['file'] = $imageName;
                OrderServiceFile::create($serviceFile);
            }
        }
        ////////////////////////////
    }

    private function collectSaveCrown($order_id, $service_arr, $have_files)
    {

        if ($service_arr['order'] == '' || $service_arr['order'] == '{}') {
            //Delete the OrderService record
            OrderService::where('order_id', $order_id)
                ->where('service_id', 2)
                ->delete();
            return false;
        }

        //////collect and save the teeth
        $crown_final_arr = [];
        $arr_teeth = json_decode($service_arr['order'], true);
        //print_r($arr_teeth);
        // exit;
        // sort($arr_teeth);         //resort the teeth array

        //filter the vaild teeth
        $crown_final_arr['teeth'] = [];
        foreach ($arr_teeth as $tooth_id => $tooth_options) {
            if (empty($tooth_options)) return false;

            if ((array_key_exists('crown_restoration_option', $tooth_options) && array_key_exists('crown_material_option', $tooth_options) && array_key_exists('crown_shade_color_value', $tooth_options)) || $tooth_options['crown_restoration_option'] == 9) {
                if ($tooth_options['crown_restoration_option'] == 9) {
                    $tooth_options['crown_material_option'] = 42;
                }
                $crown_final_arr['teeth'][$tooth_id] = $tooth_options;
            }
        }
        // print_r($crown_final_arr);
        // exit;
        /////////////////////////////////

        ///save the service ////
        if (!empty($crown_final_arr['teeth'])) {
            $saved_order_service = OrderService::where('order_id', $order_id)
                ->where('service_id', 2)
                ->first();

            $service_id = (!empty($saved_order_service)) ? $saved_order_service->id : 0;

            $service['order_id'] = $order_id;
            $service['service_id'] = 2;
            $service['impressions'] = isset($service_arr['enclosed_with']['impressions']) ? (implode(',', $service_arr['enclosed_with']['impressions'])) : "";
            $service['study_models'] = isset($service_arr['enclosed_with']['study_model']) ? (implode(',', $service_arr['enclosed_with']['study_model'])) : "";

            $service['have_bite'] = isset($service_arr['enclosed_with']['bite']) ? $service_arr['enclosed_with']['bite'] : 0;
            $service['other_info'] = isset($service_arr['enclosed_with']['other_check']) ? $service_arr['enclosed_with']['other'] : "";
            $service['further'] = $service_arr['further'];
            $service['categories_options'] = json_encode($crown_final_arr);

            if ($service_id == 0) {         //add
                $service_record = OrderService::create($service);
                $service_id = $service_record->id;
            } else {                        //edit
                OrderService::where('id', $service_id)
                    ->update(
                        $service
                    );
            }
        } else {
            //Delete the OrderService record
            OrderService::where('order_id', $order_id)
                ->where('service_id', 2)
                ->delete();
            return false;
        }
        ////////////////////
        // print_r($service_arr['files']);
        // exit;
        ///save the files if found ////
        if ($have_files) {            //check if diagnostic files uploaded
            $service_path = 'uploads/orders/' . $order_id . '/s2';
            if (!is_dir(public_path($service_path))) {
                mkdir(public_path($service_path));
            }
            foreach ($service_arr['files'] as $one_file) {
                $imageName = time() . '_' . mt_rand(10, 999) . '.' . $one_file->getClientOriginalExtension();
                $one_file->move(public_path($service_path), $imageName);

                $serviceFile['order_service_id'] = $service_id;
                $serviceFile['file'] = $imageName;
                OrderServiceFile::create($serviceFile);
            }
        }
        ////////////////////////////
    }

    private function collectSaveBridge($order_id, $service_arr, $have_files)
    {
        if ($service_arr['order'] == '' || $service_arr['order'] == '{}') {
            //Delete the OrderService record
            OrderService::where('order_id', $order_id)
                ->where('service_id', 3)
                ->delete();
            return false;
        }

        //////collect and save the teeth
        $bridge_final_arr = [];
        $arr_teeth = json_decode($service_arr['order'], true);
        //print_r($arr_teeth);
        // exit;
        // sort($arr_teeth);         //resort the teeth array

        //filter the vaild teeth
        $bridge_final_arr['teeth'] = [];
        foreach ($arr_teeth as $tooth_id => $tooth_options) {
            if (empty($tooth_options)) return false;

            if ((array_key_exists('bridge_restoration_option', $tooth_options) && array_key_exists('bridge_material_option', $tooth_options) && array_key_exists('bridge_shade_color_value', $tooth_options))) {
                $bridge_final_arr['teeth'][$tooth_id] = $tooth_options;
            }
        }
        // print_r($bridge_final_arr['teeth']);
        // exit;
        /////////////////////////////////

        ///save the service ////
        if (!empty($bridge_final_arr['teeth'])) {
            $saved_order_service = OrderService::where('order_id', $order_id)
                ->where('service_id', 3)
                ->first();

            $service_id = (!empty($saved_order_service)) ? $saved_order_service->id : 0;
            $service['order_id'] = $order_id;
            $service['service_id'] = 3;
            $service['impressions'] = isset($service_arr['enclosed_with']['impressions']) ? (implode(',', $service_arr['enclosed_with']['impressions'])) : "";
            $service['study_models'] = isset($service_arr['enclosed_with']['study_model']) ? (implode(',', $service_arr['enclosed_with']['study_model'])) : "";

            $service['have_bite'] = isset($service_arr['enclosed_with']['bite']) ? $service_arr['enclosed_with']['bite'] : 0;
            $service['other_info'] = isset($service_arr['enclosed_with']['other_check']) ? $service_arr['enclosed_with']['other'] : "";
            $service['further'] = $service_arr['further'];
            $service['categories_options'] = json_encode($bridge_final_arr);

            if ($service_id == 0) {         //add
                $service_record = OrderService::create($service);
                $service_id = $service_record->id;
            } else {                        //edit
                OrderService::where('id', $service_id)
                    ->update(
                        $service
                    );
            }
        } else {
            //Delete the OrderService record
            OrderService::where('order_id', $order_id)
                ->where('service_id', 3)
                ->delete();
            return false;
        }
        ////////////////////
        // print_r($service_arr['files']);
        // exit;
        ///save the files if found ////
        if ($have_files) {            //check if diagnostic files uploaded
            $service_path = 'uploads/orders/' . $order_id . '/s3';
            if (!is_dir(public_path($service_path))) {
                mkdir(public_path($service_path));
            }
            foreach ($service_arr['files'] as $one_file) {
                $imageName = time() . '_' . mt_rand(10, 999) . '.' . $one_file->getClientOriginalExtension();
                $one_file->move(public_path($service_path), $imageName);

                $serviceFile['order_service_id'] = $service_id;
                $serviceFile['file'] = $imageName;
                OrderServiceFile::create($serviceFile);
            }
        }
        ////////////////////////////
    }

    private function collectSaveDenture($order_id, $service_arr, $have_files)
    {
        if ($service_arr['order'] == '' || $service_arr['order'] == '{}') {
            OrderService::where('order_id', $order_id)
                ->where('service_id', 4)
                ->delete();
            return false;
        }

        $arr_order = json_decode($service_arr['order'], true);
        ////filter the orders info
        foreach ($arr_order as $cat => $order_info) {
            if ($cat == 'complete') {
                if (in_array($order_info, array('denture_complete_arch_option', 'denture_complete_order_option'))) {
                    if (empty($order_info)) unset($arr_order[$cat][$order_info]);
                } else {
                    if (in_array($order_info, array('maxillary', 'mandibular'))) {
                        if ($order_info == false) unset($arr_order[$cat][$order_info]);
                    } else {
                        if ($order_info == '') unset($arr_order[$cat][$order_info]);
                    }
                }
            } else {        //Partial teeth
                if (in_array($order_info, array('denture_partial_arch_option', 'denture_partial_order_option'))) {
                    if (empty($order_info)) unset($arr_order[$cat][$order_info]);
                } else {
                    if ($order_info == '') unset($arr_order[$cat][$order_info]);
                }
            }
        }
        ///////////////////

        // print_r($arr_order);
        // print_r(json_decode('{"27":{"denture_partial_arch_option":["Upper"],"denture_partial_base_material_option":"86","denture_partial_upper_connector_component_design_option":"Complete palatal plate"}}'),false);
        // exit;

        ///save the service ////
        if (!empty($arr_order)) {
            $saved_order_service = OrderService::where('order_id', $order_id)
                ->where('service_id', 4)
                ->first();

            $service_id = (!empty($saved_order_service)) ? $saved_order_service->id : 0;
            $service['order_id'] = $order_id;
            $service['service_id'] = 4;
            $service['impressions'] = isset($service_arr['enclosed_with']['impressions']) ? (implode(',', $service_arr['enclosed_with']['impressions'])) : "";
            $service['study_models'] = isset($service_arr['enclosed_with']['study_model']) ? (implode(',', $service_arr['enclosed_with']['study_model'])) : "";

            $service['have_bite'] = isset($service_arr['enclosed_with']['bite']) ? $service_arr['enclosed_with']['bite'] : 0;
            $service['other_info'] = isset($service_arr['enclosed_with']['other_check']) ? $service_arr['enclosed_with']['other'] : "";
            $service['further'] = $service_arr['further'];
            $service['categories_options'] = json_encode($arr_order);

            if ($service_id == 0) {         //add
                $service_record = OrderService::create($service);
                $service_id = $service_record->id;
            } else {                        //edit
                OrderService::where('id', $service_id)
                    ->update(
                        $service
                    );
            }
        } else {
            //Delete the OrderService record
            OrderService::where('order_id', $order_id)
                ->where('service_id', 4)
                ->delete();
            return false;
        }
        ////////////////////
        // print_r($service_arr['files']);
        // exit;
        ///save the files if found ////
        if ($have_files) {            //check if diagnostic files uploaded
            $service_path = 'uploads/orders/' . $order_id . '/s4';
            if (!is_dir(public_path($service_path))) {
                mkdir(public_path($service_path));
            }
            foreach ($service_arr['files'] as $one_file) {
                $imageName = time() . '_' . mt_rand(10, 999) . '.' . $one_file->getClientOriginalExtension();
                $one_file->move(public_path($service_path), $imageName);

                $serviceFile['order_service_id'] = $service_id;
                $serviceFile['file'] = $imageName;
                OrderServiceFile::create($serviceFile);
            }
        }
        ////////////////////////////
    }

    private function collectSaveAdditional($order_id, $service_arr, $have_files)
    {
        // print_r($service_arr);
        /////
        $del_service = false;
        if (!array_key_exists('order', $service_arr)) {
            $del_service = true;
        } elseif ($service_arr['order'] == '') {
            $del_service = true;
        }
        //print_r($service_arr);
        // exit;
        if ($del_service == false) {
            if (!array_key_exists('Bleaching Tray', $service_arr['order']) && !array_key_exists('Night Guard', $service_arr['order'])) {
                // print 222;
                $del_service = true;
            }
        }

        if ($del_service == true) {
            // print 333;
            // exit;
            //Delete the OrderService record
            OrderService::where('order_id', $order_id)
                ->where('service_id', 5)
                ->delete();
            return false;
        }
        //print_r($service_arr);
        /////
        if (array_key_exists('Bleaching Tray', $service_arr['order'])) {
            if (!array_key_exists('option', $service_arr['order']['Bleaching Tray']))
                $service_arr['order']['Bleaching Tray']['option'] = [];
        } /*else {
            $service_arr['order']['Bleaching Tray']['option'] = [];
        }*/

        if (array_key_exists('Night Guard', $service_arr['order'])) {
            if (!array_key_exists('option', $service_arr['order']['Night Guard']))
                $service_arr['order']['Night Guard']['option'] = [];
        } /*else {
            $service_arr['order']['Night Guard']['option'] = [];
        }*/


        // print_r($service_arr);
        // exit;
        ///save the service ////
        if (!empty($service_arr)) {
            $saved_order_service = OrderService::where('order_id', $order_id)
                ->where('service_id', 5)
                ->first();

            $service_id = (!empty($saved_order_service)) ? $saved_order_service->id : 0;
            $service['order_id'] = $order_id;
            $service['service_id'] = 5;
            $service['impressions'] = isset($service_arr['enclosed_with']['impressions']) ? (implode(',', $service_arr['enclosed_with']['impressions'])) : "";
            $service['study_models'] = isset($service_arr['enclosed_with']['study_model']) ? (implode(',', $service_arr['enclosed_with']['study_model'])) : "";

            $service['have_bite'] = isset($service_arr['enclosed_with']['bite']) ? $service_arr['enclosed_with']['bite'] : 0;
            $service['other_info'] = isset($service_arr['enclosed_with']['other_check']) ? $service_arr['enclosed_with']['other'] : "";
            $service['further'] = $service_arr['further'];
            $service['categories_options'] = json_encode($service_arr['order']);

            if ($service_id == 0) {         //add
                $service_record = OrderService::create($service);
                $service_id = $service_record->id;
            } else {                        //edit
                OrderService::where('id', $service_id)
                    ->update(
                        $service
                    );
            }
        } else {
            //Delete the OrderService record
            OrderService::where('order_id', $order_id)
                ->where('service_id', 5)
                ->delete();
            return false;
        }
        ////////////////////

        ///save the files if found ////
        if ($have_files) {            //check if diagnostic files uploaded
            $service_path = 'uploads/orders/' . $order_id . '/s5';
            if (!is_dir(public_path($service_path))) {
                mkdir(public_path($service_path));
            }
            foreach ($service_arr['files'] as $one_file) {
                $imageName = time() . '_' . mt_rand(10, 999) . '.' . $one_file->getClientOriginalExtension();
                $one_file->move(public_path($service_path), $imageName);

                $serviceFile['order_service_id'] = $service_id;
                $serviceFile['file'] = $imageName;
                OrderServiceFile::create($serviceFile);
            }
        }
        ////////////////////////////
    }

    private function genOrderNu()
    {
        $latestNumber = Order::max('order_nu');
        if ($latestNumber == null) {
            $new_number = 1000;
        } else {
            $new_number = $latestNumber + 1;
        }
        return $new_number;
    }

    function showOrderDetails($order_id = 0)
    {
        $user = Auth::user();
        $dentist_id = $user->dentist->id;


        $order = Order::where('id', $order_id)
            ->where('dentist_id', $dentist_id)
            ->first();

        ///Gen Order Invoice PDF File
        //  $this->genOrderDetailsPDF($order_id);
        //  return view('dent.order.order_details_pdf', compact('order'));
        // print_r($order);
        // exit;
        if (empty($order)) {
            return redirect()->route('dent.order.chooseProfile')
                ->withErrors(['not_found' => 'Order Not Found, Strat Create new']);
        }
        return view('dent.order.order_details', compact('order'));
    }

    function chooseLab($order_id = 0)
    {
        $user = Auth::user();
        $dentist_id = $user->dentist->id;

        $order = Order::where('id', $order_id)
            ->where('dentist_id', $dentist_id)
            ->first();

        $arr_labs = [];

        if (!empty($order->orderServices)) {
            $labs = Lab::where('status_id', 1)->get();
            foreach ($labs as $lab) {
                // print  $lab->name . '<br>';
                $lab_total_amount = $this->collectLabTotalAmount($lab->id, $order->orderServices);
                //exit;
                if ($lab_total_amount > 0) {
                    // print $lab->name . "<br>" ;
                    $arr_labs[] = [
                        'id' => $lab->id,
                        'name' => $lab->name,
                        'price' => $lab_total_amount,
                        'address' => $lab->address,
                        'have_delivery' => $lab->have_delivery,
                    ];
                }

                //echo $lab_total_amount;
            }
            // exit;
        }

        return view('dent.order.choose_lab', compact('order', 'arr_labs'));
    }

    public function assignLab(Request $request)
    {
        $request->validate([
            'lab_id' => 'required',
            'order_id' => 'required'
        ]);

        $user = Auth::user();
        $dentist_id = $user->dentist->id;
        $order = Order::where('id', $request->order_id)
            ->where('dentist_id', $dentist_id)
            ->first();

        if (empty($order)) {
            return redirect()->route('dent.order.chooseProfile')
                ->withErrors(['not_found' => 'Order Not Found, Strat Create new']);
        }

        $amount = $this->collectLabTotalAmount($request->lab_id, $order->orderServices);
        $tax = Setting::where('id', 1)->first()->tax;
        $tax_fees = $amount * ($tax / 100);
        $total_amount = $amount + $tax_fees;

        //Assign the lab to the order
        DB::statement("SET foreign_key_checks=0");
        Order::where('id', $request->order_id)
            ->update(
                array(
                    'lab_id' => $request->lab_id,
                    'amount' => $amount,
                    'tax' => $tax_fees,
                    'total_amount' => $total_amount,
                )
            );

        $this->setOptionsPrices($request->order_id);

        return redirect()->route('dent.order.selectLocation', $request->order_id)
            ->with('success', 'Service successfully created.');
    }

    private function collectLabTotalAmount($lab_id, $orderServices)
    {
        $lab_ok = true;
        $lab_total_amount = 0;

        foreach ($orderServices as $order_service) {
            if ($order_service->service_id == 1) {        //Diagnostec
                $categories_options = $order_service->categories_options;
                if ($categories_options != '') {
                    $arr_categories_options = json_decode($categories_options, true);
                    foreach ($arr_categories_options as $cat_id => $arr_options) {
                        // print_r($arr_options);
                        if ($cat_id == 1 && $lab_ok == true) {       //Diagnostec -> Study-Model
                            if (!empty($arr_options)) {
                                foreach ($arr_options as $option_id) {
                                    $lab_option_info = LabsService::select('est_time', 'price')
                                        ->where('lab_id', $lab_id)
                                        ->where('is_available', 1)
                                        ->where('service_option_id', $option_id)
                                        ->first();
                                    if (!empty($lab_option_info)) {
                                        $lab_total_amount += $lab_option_info->price;
                                        // print  $option_id . ' ->' . $lab_option_info->price . '<br>';
                                    } else {
                                        $lab_ok = false;
                                        return 0;
                                        break;
                                    }
                                }
                            }
                        }
                        if ($cat_id == 2 && $lab_ok == true) {      //Diagnostec -> Wax-up
                            if (!empty($arr_options['teeth'])) {
                                $lab_option_info = LabsService::select('est_time', 'price')
                                    ->where('lab_id', $lab_id)
                                    ->where('is_available', 1)
                                    ->where('service_option_id', 3)
                                    ->first();
                                if (!empty($lab_option_info)) {
                                    $teeth_count = count($arr_options['teeth']);
                                    $lab_total_amount += $teeth_count * $lab_option_info->price;

                                    // print  ($teeth_count * $lab_option_info->price) . '<br>';
                                } else {
                                    $lab_ok = false;
                                    return 0;
                                    break;
                                }
                            }
                        }
                    }
                }
            } elseif ($order_service->service_id == 2) {        //Crown
                $categories_options = $order_service->categories_options;
                $arr_teeth = json_decode($categories_options, true);

                if (!empty($arr_teeth['teeth'])) {
                    foreach ($arr_teeth['teeth'] as $tooth_id => $tooth_options) {
                        $lab_option_info = LabsService::select('est_time', 'price')
                            ->where('lab_id', $lab_id)
                            ->where('is_available', 1)
                            ->where('service_option_id', $tooth_options['crown_material_option'])
                            ->first();
                        if (!empty($lab_option_info)) {
                            $lab_total_amount += $lab_option_info->price;
                            // print  $tooth_options['crown_material_option'] . ' ->' . $lab_option_info->price . 'q<br>';
                        } else {
                            $lab_ok = false;
                            // return 0;
                            break;
                        }
                    }
                }
            } elseif ($order_service->service_id == 3) {        //Bridge
                $categories_options = $order_service->categories_options;
                $arr_teeth = json_decode($categories_options, true);

                if (!empty($arr_teeth['teeth'])) {
                    foreach ($arr_teeth['teeth'] as $tooth_id => $tooth_options) {
                        $lab_option_info = LabsService::select('est_time', 'price')
                            ->where('lab_id', $lab_id)
                            ->where('is_available', 1)
                            ->where('service_option_id', $tooth_options['bridge_material_option'])
                            ->first();
                        if (!empty($lab_option_info)) {
                            $lab_total_amount += $lab_option_info->price;
                            // print  $tooth_options['bridge_material_option'] . ' ->' . $lab_option_info->price . 'd<br>';
                        } else {
                            $lab_ok = false;
                            return 0;
                            break;
                        }
                    }
                }
            } elseif ($order_service->service_id == 4) {           //Denture
                $categories_options = $order_service->categories_options;

                $arr_order = json_decode($categories_options, true);

                foreach ($arr_order as $cat_name => $cat) {
                    if ($cat_name == 'complete') {
                        if (array_key_exists('denture_complete_arch_option', $cat)) {
                            foreach($cat['denture_complete_arch_option'] as $option_id){
                                $lab_option_info = LabsService::select('est_time', 'price')
                                ->where('lab_id', $lab_id)
                                ->where('is_available', 1)
                                ->where('service_option_id', $option_id)
                                ->first();
                                if (!empty($lab_option_info)) {
                                    $lab_total_amount += $lab_option_info->price;
                                     //print  $option_id . ' ->' . $lab_option_info->price . 'd<br>';
                                } else {
                                    $lab_ok = false;
                                    return 0;
                                    break;
                                }
                            }
                        }
                    } else {
                        if (array_key_exists('denture_partial_base_material_option', $cat)) {
                            $lab_option_info = LabsService::select('est_time', 'price')
                                ->where('lab_id', $lab_id)
                                ->where('is_available', 1)
                                ->where('service_option_id', $cat['denture_partial_base_material_option'])
                                ->first();
                            if (!empty($lab_option_info)) {
                                $lab_total_amount += $lab_option_info->price;
                                // print_r($lab_option_info->price);
                                // exit;
                                //print  $tooth_options['bridge_material_option'] . ' ->' . $lab_option_info->price . 'd<br>';
                            } else {
                                $lab_ok = false;
                                return 0;
                                break;
                            }
                        }
                    }
                }
            } elseif ($order_service->service_id == 5) {            //Additional
                $categories_options = $order_service->categories_options;
                $arr_categories_options = json_decode($categories_options, true);
                foreach ($arr_categories_options as $cat_name => $arr_options) {
                    //         // print_r($arr_options);
                    if ($cat_name == 'Bleaching Tray' && $lab_ok == true) {       //Additional -> Bleaching Tray
                        if (!empty($arr_options['option'])) {
                            foreach ($arr_options['option'] as $option_id) {
                                $lab_option_info = LabsService::select('est_time', 'price')
                                    ->where('lab_id', $lab_id)
                                    ->where('is_available', 1)
                                    ->where('service_option_id', $option_id)
                                    ->first();
                                if (!empty($lab_option_info)) {
                                    $lab_total_amount += $lab_option_info->price;
                                    // print  $option_id . ' ->' . $lab_option_info->price . '<br>';
                                } else {
                                    $lab_ok = false;
                                    return 0;
                                    break;
                                }
                            }
                        }
                    }
                    if ($cat_name == 'Night Guard' && $lab_ok == true) {      //Additional -> Night Guard
                        if (!empty($arr_options['option'])) {
                            foreach ($arr_options['option'] as $option_id) {
                                $lab_option_info = LabsService::select('est_time', 'price')
                                    ->where('lab_id', $lab_id)->where('is_available', 1)
                                    ->where('service_option_id', $option_id)
                                    ->first();
                                if (!empty($lab_option_info)) {
                                    $lab_total_amount += $lab_option_info->price;
                                    // print  $option_id . ' ->' . $lab_option_info->price . '<br>';
                                } else {
                                    $lab_ok = false;
                                    return 0;
                                    break;
                                }
                            }
                        }
                    }
                }
            }
        }

        // print_r($arr_categories_options);
        // exit;
        // print $lab_id.' : '.$lab_ok .' : '.$lab_total_amount.'<br>';
        return $lab_total_amount;
    }

    function selectLocation($order_id = 0)
    {
        $user = Auth::user();
        $dentist_id = $user->dentist->id;

        $order = Order::where('id', $order_id)
            ->where('dentist_id', $dentist_id)
            ->first();

        if (empty($order)) {
            return redirect()->route('dent.order.chooseProfile')
                ->withErrors(['not_found' => 'Order Not Found, Strat Create new']);
        }
        return view('dent.order.select_location', compact('order'));
    }

    public function setDelivery(Request $request)
    {
        $user = Auth::user();
        $dentist_id = $user->dentist->id;
        $order = Order::where('id', $request->order_id)
            ->where('dentist_id', $dentist_id)
            ->first();


        if (empty($order)) {
            return redirect()->route('dent.order.chooseProfile')
                ->withErrors(['not_found' => 'Order Not Found, Strat Create new']);
        }

        $delivery_lat_lng = null;
        $delivery_address = null;
        if ($request->delivery_by_lab == 1) {
            $delivery_lat_lng = $request->lat_lng;
            $delivery_address = $this->getAddressToCoordinates($delivery_lat_lng);
        }

        Order::where('id', $request->order_id)
            ->update(
                array(
                    'delivery_lat_lng' => $delivery_lat_lng,
                    'delivery_address' => $delivery_address
                )
            );
        return redirect()->route('dent.order.summary', $request->order_id)
            ->with('success', 'Service successfully created.');
    }

    function payments($order_id = 0)
    {
        $user = Auth::user();
        $dentist_id = $user->dentist->id;

        $order = Order::where('id', $order_id)
            ->where('dentist_id', $dentist_id)
            ->first();

        if (empty($order)) {
            return redirect()->route('dent.order.chooseProfile')
                ->withErrors(['not_found' => 'Order Not Found, Strat Create new']);
        }

        return view('dent.order.payments', compact('order'));
    }

    function summary($order_id = 0)
    {
        $user = Auth::user();
        $dentist_id = $user->dentist->id;

        $order = Order::where('id', $order_id)
            ->where('dentist_id', $dentist_id)
            ->first();

        if (empty($order)) {
            return redirect()->route('dent.order.chooseProfile')
                ->withErrors(['not_found' => 'Order Not Found, Strat Create new']);
        }

        if (!empty($order)) {
            if ($order->delivery_lat_lng != '' || $order->delivery_lat_lng != null) {
                $order->delivery_address = $this->getAddressToCoordinates($order->delivery_lat_lng);
            }
        }
        // print_r($order->delivery_address);
        // exit;
        return view('dent.order.summary', compact('order'));
    }

    public function applyPromoCodeAjax(Request $request)
    {
        $user = Auth::user();
        $dentist_id = $user->dentist->id;
        $order_id = $request->orderID;
        $promo = $request->promo;

        $promo_code = PromoCode::where('code', $promo)
            ->whereDate('exp_date', '>', date('Y-m-d'))
            ->first();
        if (empty($promo_code))
            return response()->json(array('success' => "false"));

        $order = Order::where('id', $order_id)
            ->where('dentist_id', $dentist_id)
            ->first();
        if (empty($order))
            return response()->json(array('success' => "false"));

        //return response()->json($promo_codetoArray());
        if ($promo_code->target == 'dents') {
            $promo_code_dentist = PromoCodeDentist::where('promo_code_id', $promo_code->id)
                ->where('dentist_id', $dentist_id)
                ->first();
            if (empty($promo_code_dentist))
                return response()->json(array('success' => "false"));
        } else if ($promo_code->target == 'labs') {
            $promo_code_lab = PromoCodeLab::where('promo_code_id', $promo_code->id)
                ->where('lab_id', $order->lab_id)
                ->first();
            if (empty($promo_code_lab))
                return response()->json(array('success' => "false"));
        }

        $new_total_amount = ($order->amount + $order->tax) - (($order->amount + $order->tax) * $promo_code->discount / 100);
        $promo_desc_val = (($order->amount + $order->tax) * $promo_code->discount / 100);
        Order::where('id', $order_id)
            ->update(
                array(
                    'promo_code_id' => $promo_code->id,
                    'promo_code' => $promo_code->code,
                    'promo_desc_val' => $promo_desc_val,
                    'total_amount' => $new_total_amount,
                )
            );

        return response()->json(array('success' => "true", 'code' => $promo_code, 'amount' => $order->amount, 'promo_val' => $promo_desc_val, 'total_amount' => $new_total_amount));
    }

    function hyperpay($order_id = 0)
    {
        $user = Auth::user();
        $dentist_id = $user->dentist->id;
        $order = Order::where('id', $order_id)
            ->where('dentist_id', $dentist_id)
            ->first();


        if (empty($order)) {
            return redirect()->route('dent.order.chooseProfile')
                ->withErrors(['not_found' => 'Order Not Found, Strat Create new']);
        }

        $is_token_exist = DentistPaymentToken::where(["dent_id" => auth()->user()->id,])->get();

        if (count($is_token_exist) > 0) {
            $tokens = $is_token_exist->pluck('token')->toarray();
            $result = json_decode(HyperPayService::requestOneClickCheckout($tokens, $order->total_amount));
        } else {
            $result = json_decode(HyperPayService::requestCheckoutId($order->total_amount));
        }


        return view('dent.order.hyperpay', compact('result', 'order'));
    }

    function completed($order_id = 0)
    {
        $user = Auth::user();
        $dentist_id = $user->dentist->id;
        $order = Order::where('id', $order_id)
            ->where('dentist_id', $dentist_id)
            ->first();

        if (empty($order)) {
            return redirect()->route('dent.order.chooseProfile')
                ->withErrors(['not_found' => 'Order Not Found, Strat Create new']);
        }
        // $this->genOrderDetailsPDF($order_id);
        // $res = '';
        // $this->genOrderInvoicePDF($order_id);
        // return view('dent.order.order_invoice_pdf', compact('order', 'res'));
        // return view('dent.order.completed', compact('order', 'res'));


        $resourcePath = request()->get('resourcePath');

        $res = json_decode(HyperPayService::getResult($resourcePath));

        if (isset($res->registrationId)) {
            $dent_payment_token = $res->registrationId;

            //// Store Token ///////////////////////////
            $is_token_exist = DentistPaymentToken::where([
                "dent_id" => auth()->user()->id,
                "token" => $dent_payment_token
            ])->first();
            if (!$is_token_exist) {
                DentistPaymentToken::create([
                    "dent_id" => auth()->user()->id,
                    "token" => $dent_payment_token
                ]);
            }
        }
        //////set order to be notifi for lab////
        Order::where('id', $order_id)
            ->update(
                array(
                    'lab_notifi' => 1,
                    'status_id' => 2
                )
            );
        ///////
        ///Save Log///
        OrderLog::create(['user_id' => $user->id, 'order_id' => $order_id, 'status_id' => 2]);      //paid
        /////

        ////////////////GEN PDFs Files////////////
        ///Gen Order Details PDF File
        $pdf_output = $this->genOrderDetailsPDF($order_id);

        ///Gen Order Invoice PDF File
        $this->genOrderInvoicePDF($order_id);
        // return view('dent.order.order_invoice_pdf', compact('order', 'res'));
        ///////////////////////////////////////////
        // exit;

        /////////Send Push Notification to (Dent) /////////////////
        $target_tokens = [$user->push_token];
        $device_type = $user->device_type;
        $notification_title = "New Case Created";
        $notification_body = "New Case Created";
        $data = ['id' => $order_id, 'order_number' => $order->order_nu, 'status' => 'new'];
        $notification_res = FcmHelper::sendNotification($target_tokens, $device_type, $notification_title, $notification_body, $data);
        //////////////////////////////////////////////////

        ///send email to doctor///
        $msg = "
            New order is created (" . $order->order_nu . ") and sent to the lab (" . $order->lab->name . ") (attach the prescription PDF )
            This message was automatically generated by the system, you cannot reply to this email ...
            <br />
            for further communication please contact info@labonclick.com";
        $data = [
            'title' => 'New order',
            'content' => $msg
        ];
        Mail::send(['html' => 'emails.main'], $data, function ($message) use ($user, $pdf_output) {
            $message->subject('New order is created');
            $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
            $message->attachData($pdf_output, "Order.pdf");
            $message->to($user->email);
        });
        ////////////////////////////

        ///send email to lab///
        $msg = "
            New order is created (" . $order->order_nu . ")
            This message was automatically generated by the system, you cannot reply to this email ...
            <br />
            for further communication please contact info@labonclick.com";
        $data = [
            'title' => 'New order',
            'content' => $msg
        ];

        Mail::send(['html' => 'emails.main'], $data, function ($message) use ($order) {
            $message->subject('New order is created');
            $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
            $message->to($order->lab->user->email);
        });
        ////////////////////////////

        return view('dent.order.completed', compact('order', 'res'));
    }

    private function getAddressToCoordinates($lat_lng)
    {
        $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng=" . $lat_lng . "&key=AIzaSyAt6ahmcuCBnzg1UzGkqLiLq61Ws3alH-g";
        $json = @file_get_contents($url);

        $data = json_decode($json);
        $status = !empty($data->status) ? $data->status : '';
        if ($status == "OK") {
            return $data->results[0]->formatted_address;
        } else {
            return "Address not found";
        }
    }

    function pay($order_id = 0)
    {
        $user = Auth::user();
        $dentist_id = $user->dentist->id;
        $order = Order::where('id', $order_id)
            ->where('dentist_id', $dentist_id)
            ->first();

        if (empty($order)) {
            return redirect()->route('dent.order.chooseProfile')
                ->withErrors(['not_found' => 'Order Not Found, Strat Create new']);
        }

        return view('dent.order.pay', compact('order'));
    }

    function deleteService($order_id = 0, $order_service_id = 0)
    {
        $user = Auth::user();
        $dentist_id = $user->dentist->id;
        $order = Order::where('id', $order_id)
            ->where('dentist_id', $dentist_id)
            ->first();

        if (empty($order)) {
            return redirect()->route('dent.order.chooseProfile')
                ->withErrors(['not_found' => 'Order Not Found, Strat Create new']);
        }

        if (!empty($order)) {
            //Delete the OrderService record
            OrderService::where('order_id', $order_id)
                ->where('id', $order_service_id)
                ->delete();

            //Delete the OrderServiceFiles record
            OrderServiceFile::where('order_service_id', $order_service_id)
                ->delete();

            $file = new Filesystem;
            $file->cleanDirectory('uploads/orders/' . $order_id . '/' . $order_service_id);

            $order_services_count = OrderService::where('order_id', $order_id)
                ->count();
            if ($order_services_count > 0) {
                return redirect()->route('dent.order.showInfo', $order_id);
            } else {
                return redirect()->route('dent.order.edit', $order_id);
            }
        } else {
        }
    }

    private function getOrderOptions($order_id)
    {
        // echo '<br>----------<br>' . $order_id . '<br>--------------<br>';
        $arr_options = [];

        $order_services = OrderService::select('id', 'service_id', 'categories_options', 'options_prices')->where('order_id', $order_id)->get();
        if (!empty($order_services)) {
            foreach ($order_services as $order_service) {
                if ($order_service->categories_options == null) continue;

                $arr_categories_options = json_decode($order_service->categories_options, true);
                $arr_options_prices = json_decode($order_service->options_prices, true);

                if ($order_service->service_id == 1) {          //Diagnostic
                    //{"1":["1","2"],"2":{"teeth":["24","26","38","46"]}}
                    if (!empty($arr_categories_options)) {
                        foreach ($arr_categories_options as $cat => $options) {
                            if ($cat == 1) {      //Study Model
                                foreach ($options as $option) {
                                    //[{"id":"1","price":"127.00"},{"id":"2","price":"938.00"},{"id":"3","price":"527"}]
                                    //print_r($order_service->id);
                                    foreach ($arr_options_prices as $opt) {
                                        if ($opt['id'] == $option) {
                                            $price = $opt['price'];
                                            break;
                                        }
                                    }

                                    $arr_options[] = [
                                        'id' => $option,
                                        'name' => ServiceOption::where('id', $option)->first()->full_name,
                                        'price' => $price
                                    ];
                                }
                            }
                            if ($cat == 2) {      //WaxUp
                                foreach ($arr_options_prices as $opt) {
                                    if ($opt['id'] == 3) {
                                        $price = $opt['price'];
                                        break;
                                    }
                                }

                                $arr_options[] = [
                                    'id' => "3",
                                    'name' => ServiceOption::where('id', 3)->first()->full_name,
                                    'price' => $price
                                ];
                            }
                        }
                    }
                } elseif ($order_service->service_id == 2) {    //Crown
                    //{"teeth":{"21":{"crown_restoration_option":"4","crown_material_option":"14","crown_shade_color_value":"333","crown_margin_design_option":"All Porcelain Shoulder 360"}}}
                    if (!empty($arr_categories_options)) {
                        if (array_key_exists('teeth', $arr_categories_options)) {
                            foreach ($arr_categories_options['teeth'] as $options) {
                                foreach ($arr_options_prices as $opt) {
                                    if ($opt['id'] == $options['crown_material_option']) {
                                        $price = $opt['price'];
                                        break;
                                    }
                                }

                                $arr_options[] = [
                                    'id' => $options['crown_material_option'],
                                    'name' => ServiceOption::where('id', $options['crown_material_option'])->first()->full_name,
                                    'price' => $price
                                ];
                            }
                        }
                    }
                } elseif ($order_service->service_id == 3) {    //Bridge
                    //{"teeth":{"11":{"pontic":"off","bridge_restoration_option":"10","bridge_material_option":"44","bridge_shade_color_value":"r33","bridge_margin_design_option":"Facial porcelain shoulder 180"},"21":{"pontic":"off","bridge_restoration_option":"10","bridge_margin_design_option":"Conical Pontic","bridge_material_option":"56","bridge_shade_color_value":"355"},"22":{"pontic":"off","bridge_restoration_option":"10","bridge_margin_design_option":"Metal or Zirconia lingual","bridge_material_option":"50","bridge_shade_color_value":"55"}}}
                    if (!empty($arr_categories_options)) {
                        if (array_key_exists('teeth', $arr_categories_options)) {
                            foreach ($arr_categories_options['teeth'] as $options) {
                                foreach ($arr_options_prices as $opt) {
                                    if ($opt['id'] == $options['bridge_material_option']) {
                                        $price = $opt['price'];
                                        break;
                                    }
                                }

                                $arr_options[] = [
                                    'id' => $options['bridge_material_option'],
                                    'name' => ServiceOption::where('id', $options['bridge_material_option'])->first()->full_name,
                                    'price' => $price
                                ];
                            }
                        }
                    }
                } elseif ($order_service->service_id == 4) {    //Denture
                    //{"25":{"denture_partial_arch_option":["Upper"]},"complete":{"maxillary":true,"denture_complete_arch_option":["59"],"denture_complete_order_option":["Set-up(Try-in)"],"denture_complete_night_teeth_material_option":"Porcelain","denture_complete_posterior_teeth_material_option":"Semi anatomic 20","denture_complete_anterior_teeth_value":"66"}}
                    if (!empty($arr_categories_options)) {
                        foreach ($arr_categories_options as $cat => $options) {
                            if ($cat == 'complete') {      //Study Model
                                if (array_key_exists('denture_complete_arch_option', $options)) {
                                    foreach ($options['denture_complete_arch_option'] as $option) {
                                        foreach ($arr_options_prices as $opt) {
                                            if ($opt['id'] == $option) {
                                                $price = $opt['price'];
                                                break;
                                            }
                                        }

                                        $arr_options[] = [
                                            'id' => $option,
                                            'name' => ServiceOption::where('id', $option)->first()->full_name,
                                            'price' => $price
                                        ];
                                    }
                                }
                            } else {
                                if (array_key_exists('denture_partial_base_material_option', $options)) {
                                    foreach ($arr_options_prices as $opt) {
                                        if ($opt['id'] == $options['denture_partial_base_material_option']) {
                                            $price = $opt['price'];
                                            break;
                                        }
                                    }

                                    $arr_options[] = [
                                        'id' => $options['denture_partial_base_material_option'],
                                        'name' => ServiceOption::where('id', $options['denture_partial_base_material_option'])->first()->full_name,
                                        'price' => $price
                                    ];
                                }
                            }
                        }
                    }
                } elseif ($order_service->service_id == 5) {    //Additional
                    //{"Bleaching Tray":{"option":["64"]},"Night Guard":{"option":["67"],"material":["Bite plane"]}}
                    foreach ($arr_categories_options as $cat => $options) {
                        if ($cat == 'Bleaching Tray') {      //Study Model
                            if (array_key_exists('option', $options)) {
                                foreach ($options['option'] as $option) {
                                    foreach ($arr_options_prices as $opt) {
                                        if ($opt['id'] == $option) {
                                            $price = $opt['price'];
                                            break;
                                        }
                                    }

                                    $arr_options[] = [
                                        'id' => $option,
                                        'name' => ServiceOption::where('id', $option)->first()->full_name,
                                        'price' => $price
                                    ];
                                }
                            }
                        } elseif ($cat == 'Night Guard') {
                            if (array_key_exists('option', $options)) {
                                foreach ($options['option'] as $option) {
                                    foreach ($arr_options_prices as $opt) {
                                        if ($opt['id'] == $option) {
                                            $price = $opt['price'];
                                            break;
                                        }
                                    }

                                    $arr_options[] = [
                                        'id' => $option,
                                        'name' => ServiceOption::where('id', $option)->first()->full_name,
                                        'price' => $price
                                    ];
                                }
                            }
                        }
                    }
                }
            }
        }

        return $arr_options;
    }

    private function setOptionsPrices($order_id)
    {
        $order = Order::select('id', 'lab_id')
            ->where('id', $order_id)
            ->get()->first();


        $order_services = OrderService::select('id', 'service_id', 'categories_options')->where('order_id', $order->id)->get();
        if (!empty($order_services)) {
            foreach ($order_services as $order_service) {
                $arr_categories_options = json_decode($order_service->categories_options, true);
                $options_prices = [];
                if ($order_service->service_id == 1) {          //Diagnostic
                    //{"1":["1","2"],"2":{"teeth":["24","26","38","46"]}}
                    if (!empty($arr_categories_options)) {
                        foreach ($arr_categories_options as $cat => $options) {
                            if ($cat == 1) {      //Study Model
                                foreach ($options as $option) {
                                    $options_prices[] = [
                                        'id' => $option,
                                        'price' => LabsService::where('lab_id', $order->lab_id)->where('service_option_id', $option)->first()->price
                                    ];
                                }
                            }
                            if ($cat == 2) {      //WaxUp
                                $options_prices[] = [
                                    'id' => "3",
                                    'price' => strval((LabsService::where('lab_id', $order->lab_id)->where('service_option_id', 3)->first()->price) * count($options))
                                ];
                            }
                        }
                    }
                } elseif ($order_service->service_id == 2) {    //Crown
                    //{"teeth":{"21":{"crown_restoration_option":"4","crown_material_option":"14","crown_shade_color_value":"333","crown_margin_design_option":"All Porcelain Shoulder 360"}}}
                    if (!empty($arr_categories_options)) {
                        if (array_key_exists('teeth', $arr_categories_options)) {
                            foreach ($arr_categories_options['teeth'] as $options) {
                                $options_prices[] = [
                                    'id' => $options['crown_material_option'],
                                    'price' => LabsService::where('lab_id', $order->lab_id)->where('service_option_id', $options['crown_material_option'])->first()->price
                                ];
                            }
                        }
                    }
                } elseif ($order_service->service_id == 3) {    //Bridge
                    //{"teeth":{"11":{"pontic":"off","bridge_restoration_option":"10","bridge_material_option":"44","bridge_shade_color_value":"r33","bridge_margin_design_option":"Facial porcelain shoulder 180"},"21":{"pontic":"off","bridge_restoration_option":"10","bridge_margin_design_option":"Conical Pontic","bridge_material_option":"56","bridge_shade_color_value":"355"},"22":{"pontic":"off","bridge_restoration_option":"10","bridge_margin_design_option":"Metal or Zirconia lingual","bridge_material_option":"50","bridge_shade_color_value":"55"}}}
                    if (!empty($arr_categories_options)) {
                        if (array_key_exists('teeth', $arr_categories_options)) {
                            foreach ($arr_categories_options['teeth'] as $options) {
                                $options_prices[] = [
                                    'id' => $options['bridge_material_option'],
                                    'price' => LabsService::where('lab_id', $order->lab_id)->where('service_option_id', $options['bridge_material_option'])->first()->price
                                ];
                            }
                        }
                    }
                } elseif ($order_service->service_id == 4) {    //Denture
                    //{"25":{"denture_partial_arch_option":["Upper"]},"complete":{"maxillary":true,"denture_complete_arch_option":["59"],"denture_complete_order_option":["Set-up(Try-in)"],"denture_complete_night_teeth_material_option":"Porcelain","denture_complete_posterior_teeth_material_option":"Semi anatomic 20","denture_complete_anterior_teeth_value":"66"}}
                    if (!empty($arr_categories_options)) {
                        foreach ($arr_categories_options as $cat => $options) {
                            if ($cat == 'complete') {      //Study Model
                                if (array_key_exists('denture_complete_arch_option', $options)) {
                                    foreach ($options['denture_complete_arch_option'] as $option) {
                                        // $arr_options[] = [
                                        //     'id' => $option,
                                        //     'name' => ServiceOption::where('id', $option)->first()->full_name
                                        // ];
                                        $options_prices[] = [
                                            'id' => $option,
                                            'price' => LabsService::where('lab_id', $order->lab_id)->where('service_option_id', $option)->first()->price
                                        ];
                                    }
                                }
                            } else {
                                if (array_key_exists('denture_partial_base_material_option', $options)) {
                                    $options_prices[] = [
                                        'id' => $options['denture_partial_base_material_option'],
                                        'price' => LabsService::where('lab_id', $order->lab_id)->where('service_option_id', $options['denture_partial_base_material_option'])->first()->price
                                    ];
                                }
                            }
                        }
                    }
                } elseif ($order_service->service_id == 5) {    //Additional
                    //{"Bleaching Tray":{"option":["64"]},"Night Guard":{"option":["67"],"material":["Bite plane"]}}
                    foreach ($arr_categories_options as $cat => $options) {
                        if ($cat == 'Bleaching Tray') {      //Study Model
                            if (array_key_exists('option', $options)) {
                                foreach ($options['option'] as $option) {
                                    // $arr_options[] = [
                                    //     'id' => $option,
                                    //     'name' => ServiceOption::where('id', $option)->first()->full_name
                                    // ];

                                    $options_prices[] = [
                                        'id' => $option,
                                        'price' => LabsService::where('lab_id', $order->lab_id)->where('service_option_id', $option)->first()->price
                                    ];
                                }
                            }
                        } elseif ($cat == 'Night Guard') {
                            if (array_key_exists('option', $options)) {
                                foreach ($options['option'] as $option) {
                                    // $arr_options[] = [
                                    //     'id' => $option,
                                    //     'name' => ServiceOption::where('id', $option)->first()->full_name
                                    // ];
                                    $options_prices[] = [
                                        'id' => $option,
                                        'price' => LabsService::where('lab_id', $order->lab_id)->where('service_option_id', $option)->first()->price
                                    ];
                                }
                            }
                        }
                    }
                }
                //$arr[$order_service->service_id]=$options_prices ;
                OrderService::where('order_id', $order->id)
                    ->where('service_id', $order_service->service_id)
                    ->update(
                        array(
                            'options_prices' => json_encode($options_prices)
                        )
                    );
            }
        }

        //return response()->json('done', 200);
    }

    private function genOrderDetailsPDF($order_id)
    {
        /////create order folder if not found////
        if (!is_dir(public_path('uploads/orders'))) {     //Create the main Ordes folder if not created before
            mkdir(public_path('uploads/orders'));
        }

        if (!is_dir(public_path('uploads/orders/' . $order_id))) {     //Create the order folder if not created before
            mkdir(public_path('uploads/orders/' . $order_id));
        }
        //////////////////////////////////

        $order = Order::where('id', $order_id)
            ->first();
        $pdf = PDF::loadView('dent.order.order_details_pdf', compact('order'));
        $pdf->save(public_path('uploads/orders/' . $order_id . '/order_info_' . $order_id . '.pdf'));

        return $pdf->output();
    }

    private function genOrderInvoicePDF($order_id)
    {
        /////create order folder if not found////
        if (!is_dir(public_path('uploads/orders'))) {     //Create the main Ordes folder if not created before
            mkdir(public_path('uploads/orders'));
        }

        if (!is_dir(public_path('uploads/orders/' . $order_id))) {     //Create the order folder if not created before
            mkdir(public_path('uploads/orders/' . $order_id));
        }
        //////////////////////////////////

        $order = Order::where('id', $order_id)
            ->first();
        $pdf = PDF::loadView('dent.order.order_invoice_pdf', compact('order'));
        $pdf->save(public_path('uploads/orders/' . $order_id . '/order_invoice_' . $order_id . '.pdf'));
    }
}
