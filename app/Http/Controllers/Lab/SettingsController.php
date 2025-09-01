<?php

namespace App\Http\Controllers\Lab;

use App\Dentist;
use App\Helpers\FcmHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use Hash;
use Mail;
use Validator;
use App\Lab;
use App\LabsService;
use App\PromoCode;
use App\PromoCodeDentist;
use App\ServiceOption;
use App\Setting;
use App\User;
use App\Technician;
use Excel;
use App\Helpers\UnifonicHelper;

class SettingsController extends Controller
{
    private $header_title = 'Settings';

    public function __construct()
    {
        $this->middleware('auth:lab');
    }

    public function account(Request $request)
    {
        $user = Auth::user();
        if ($user->lab->status_id != 1) return redirect('/lab/logout');


        $header_title = $this->header_title;
        return view('lab.settings.account', compact('header_title', 'user'));
    }

    public function updateAccount(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $user = Auth::user();
        $lab_id = $user->lab->id;

        if (empty($request->email)) {
            $request->request->remove('email');
            $request->request->remove('old_email');
        }
        if (empty($request->password)) {
            $request->request->remove('password');
            $request->request->remove('old_password');
            $request->request->remove('password_confirmation');
        }

        // print_r($request->all());
        // exit;

        if (!empty($request->email) && $request->old_email != $user->email) {
            return back()->withErrors(['not_auth' => 'Old Email not true']);
        }
        if (!empty($request->password) && Hash::check($request->old_password, $user->password) == false) {
            return back()->withErrors(['not_auth' => 'Old password not true']);
        }

        //create the order record with the main data
        $request->validate([
            'name' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'username' => 'required|unique:users,username,' . $user->id,
            'email' => 'email|unique:users,email,' . $user->id,
            'password' => 'confirmed|min:8',
            'mobile' => 'phone|unique:users,mobile,' . $user->id
        ]);

        /////Update User Info////
        $arr_user_data = [];
        !empty($request->username) ? $arr_user_data['username'] = $request->username : '';
        !empty($request->email) ? $arr_user_data['email'] = $request->email : '';
        !empty($request->password) ? $arr_user_data['password'] = Hash::make($request->password) : '';


        if (!empty($arr_user_data)) {
            User::where('id', $user->id)
                ->update(
                    $arr_user_data
                );
        }
        //////////////////


        $arr_lab_data = [];

        ///////Update Logo////////
        if ($request->hasFile('logo')) {
            $old_logo_name = $user->lab->logo;
            //create the labs folder
            if (!is_dir(public_path('uploads/labs'))) {     //Create the main labs folder if not created before
                mkdir(public_path('uploads/labs'));
            }

            if (!is_dir(public_path('uploads/labs/' . $lab_id))) {     //Create the lab folder if not created before
                mkdir(public_path('uploads/labs/' . $lab_id));
            }


            $imageName = time() . '_logo.' . $request->logo->getClientOriginalExtension();
            $request->logo->move(public_path('uploads/labs/' . $lab_id), $imageName);
            $arr_lab_data['logo'] = $imageName;


            /////Delete the old file////
            if ($old_logo_name != null) {
                @unlink(public_path('uploads/labs/' . $lab_id . '/' . $old_logo_name));
            }
            /////////////////////////////
        }
        //////////////////////////

        /////Update Lab////
        !empty($request->name) ? $arr_lab_data['name'] = $request->name : '';
        !empty($request->first_name) ? $arr_lab_data['first_name'] = $request->first_name : '';
        !empty($request->last_name) ? $arr_lab_data['last_name'] = $request->last_name : '';

        if (!empty($arr_lab_data)) {
            Lab::where('user_id', $user->id)
                ->update(
                    $arr_lab_data
                );
        }
        //////////////////



        return back()->with('success', 'Account updated successfully');
    }

    public function sendVCodeAjax(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'mobNu' => 'required|numeric|phone',
            'mobNu' => 'unique:users,mobile,' . $user->id
        ]);

        if ($validator->fails())
            return response()->json(json_encode(['success' => "false", 'message' => 'Mobile number not valid', 'errorCode' => 400]));

        $mob_nu = '+966' . $request->mobNu;

        /////Send SMS to Tech//////
        $AppSid = Setting::where('id', 1)->first()->unifonic_sid;
        $Recipient = preg_replace('/^\+?/', '00', $mob_nu);
        $Body = "Your Code :";

        $str_data = "AppSid=" . $AppSid . "&Recipient=" . $Recipient . "&Body=" . $Body;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.unifonic.com/rest/Verify/GetCode");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $str_data);

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/x-www-form-urlencoded"
        ));

        $response = curl_exec($ch);
        curl_close($ch);
        ////////////////////

        // $res = '{"success":"true","message":"","errorCode":"ER-00","data":{"VerifyID":"2424129","MessageID":3235032271,"MessageStatus":"Sent","NumberOfUnits":1,"Cost":"0.09833","CurrencyCode":"SAR","Balance":"209.98744","Recipient":"201288989336","TimeCreated":"2019-11-03 23:48:29"}}';
        // return $res;
        // return response()->json($response);

        return $response;
    }

    public function verifyNumberAjax(Request $request)
    {
        $Recipient = $request->Recipient;
        $mob_nu = '+966' . $request->mobNu;

        $AppSid = Setting::where('id', 1)->first()->unifonic_sid;
        $Recipient = preg_replace('/^\+?/', '00', $mob_nu);
        $PassCode = $request->vCode;

        $str_data = "AppSid=" . $AppSid . "&Recipient=" . $Recipient . "&PassCode=" . $PassCode;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.unifonic.com/rest/Verify/VerifyNumber");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $str_data);

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/x-www-form-urlencoded"
        ));

        $response = curl_exec($ch);
        curl_close($ch);

        // $res = '{"success":"true"}';
        // return $res;

        return $response;
    }

    public function updateMobileNumberAjax(Request $request)
    {
        $user = Auth::user();
        $mob_nu = '+966' . $request->mobNu;
        /////Update Mobile Number////
        User::where('id', $user->id)
            ->update(
                array('mobile' => $mob_nu)
            );
        //////////////////
        return response()->json(array('success' => "true"));
    }

    public function technicians(Request $request)
    {
        $user = Auth::user();
        if ($user->lab->status_id != 1) return redirect('/lab/logout');


        $query = Technician::select(
            'technicians.*',
            'users.mobile AS mobile'
        );
        $query->where('lab_id', $user->lab->id);

        $sort_val = $request->s;
        if ($sort_val) {
            if ($sort_val == 'newset') {
                $query->orderBy('created_at', 'DESC');
            } elseif ($sort_val == 'oldest') {
                $query->orderBy('created_at', 'ASC');
            } elseif ($sort_val == 'az') {
                $query->orderBy('full_name', 'ASC');
            } elseif ($sort_val == 'za') {
                $query->orderBy('full_name', 'DESC');
            }
        } else {
            $query->orderBy('full_name', 'asc');
        }

        $query->join('users', 'users.id', '=', 'technicians.user_id');
        $technicians = $query->get();

        $header_title = $this->header_title;
        return view('lab.settings.technicians', compact('header_title', 'user', 'technicians'));
    }

    public function addTechnician(Request $request)
    {
        $user = Auth::user();
        $lab_id = $user->lab->id;
        if (!empty($request->mobile)) {
            $request['mobile'] = '+966' . $request['mobile'];
        }
        //create the order record with the main data
        $request->validate([
            'full_name' => 'required',
            'email' => 'required|unique:users|email',
            'mobile' => 'required|phone|unique:users'
        ]);

        //gen rand password//
        $rand_pass = rand(1000, 10000);
        // $request->password = Hash::make($rand_pass);

        $request->request->add(['password' => Hash::make($rand_pass)]);
        //////////

        //gen username
        // $username_found = true;
        // while ($username_found == true) {
        //     $username = str_replace(' ', '_', strtolower($request->full_name)) . '_' . rand(1, 1000);
        //     $user_found = User::where('username', $username)->get()->first();
        //     if ($user_found) {
        //         $username_found = true;
        //     } else {
        //         $username_found = false;
        //     }
        // }
        // $request->username = $username;
        $request->request->add(['username' => $request->mobile]);
        /////////

        /////Save User////
        $t_user = new User();
        $t_user->username = $request->username;
        $t_user->email = $request->email;
        $t_user->mobile = $request->mobile;
        // $t_user->password = Hash::make($request->password);
        $t_user->password = $request->password;
        $t_user->u_type = 'tech';
        $t_user->device_type = 'android';
        $is_saved = $t_user->save();
        //////////////////

        if ($is_saved == true) {
            /////Save Technician////
            $tech_inputs['user_id'] = $t_user->id;
            $tech_inputs['lab_id'] = $lab_id;
            $tech_inputs['full_name'] = $request->full_name;
            $tech_inputs['is_suspended'] = 0;
            $tech_inputs['password_set'] = 0;
            Technician::create($tech_inputs);
            //////////////////

            /////Send SMS to the Tech Mobile////
            $Recipient = preg_replace('/^\+?/', '00', $request->mobile);
            $Body = "Your Password On LabOnClick is : " . $rand_pass;
            UnifonicHelper::sendSMS($Recipient, $Body);
            /////////////////////////////////////

            return back()->with('success', 'Technician Added successfully');
        } else {
            return back()->withErrors(['not_auth' => 'Can not add technician']);
        }
    }

    public function updateTechnician(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $user = Auth::user();
        $tech_info = Technician::where('id', $request->id)->get()->first();
        if (!empty($request->mobile)) {
            $request['mobile'] = '+966' . $request->mobile;
        }

        //create the order record with the main data
        $request->validate([
            'full_name' => 'required',
            'mobile' => 'phone|unique:users,mobile,' . $tech_info->user_id
        ]);

        $new_pass = rand(10000000, 99999999);    // 8 digits 
        User::where('id', $tech_info->user_id)
            ->update(
                [
                    'mobile' => $request['mobile'],
                    'username' => $request['mobile'],
                    'password' => Hash::make($new_pass)
                ]
            );
        //////////////////

        /////Update Tech////
        Technician::where('id', $tech_info->id)
            ->update(
                [
                    'full_name' => $request->full_name,
                    'password_set' => 0
                ]
            );
        //////////////////

        /////Send SMS to the Tech Mobile////
        $Recipient = preg_replace('/^\+?/', '00',  $request['mobile']);
        $Body = "Your Account On LabOnClick has been updated (Mobile: " . $request['mobile']  . " / Password: " . $new_pass . " )";
        UnifonicHelper::sendSMS($Recipient, $Body);
        /////////////////////////////////////

        /////////Send Push Notification to (OLD Token) /////////////////
        $target_tokens = [$tech_info->user->push_token];
        $device_type = $tech_info->user->device_type;
        $data = ['id' => $tech_info->id, 'status' => 'account_removed'];
        FcmHelper::sendNotification($target_tokens, $device_type, '', '', $data);
        //////////////////////////////////////////////////

        return back()->with('success', 'Technicians updated successfully');
    }

    public function deleteTechnician(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $user = Auth::user();
        $tech_info = Technician::where('id', $request->id)->get()->first();

        //Delete the User record
        User::where('id', $tech_info->user_id)
            ->delete();

        //Delete the Tech record
        Technician::where('id', $request->id)
            ->delete();

        return back()->with('success', 'Technicians successfully removed');
    }

    public function services(Request $request)
    {
        $export = $request->export;

        $this->genServicesOptionsTemplate();

        $user = Auth::user();
        if ($user->lab->status_id != 1) return redirect('/lab/logout');

        $lab_id = $user->lab->id;


        $s_query = ServiceOption::select(
            'service_options.*',
            'labs_services.est_time as est_time',
            'labs_services.price as price',
            'labs_services.is_available as is_available'
        );
        $s_query->where('service_options.is_available', 1);
        $sort_val = $request->s;
        if ($sort_val) {
            if ($sort_val == 'time') {
                $s_query->orderBy('labs_services.est_time', 'ASC');
            } elseif ($sort_val == 'price') {
                $s_query->orderBy('labs_services.price', 'ASC');
            } elseif ($sort_val == 'az') {
                $s_query->orderBy('service_options.full_name', 'ASC');
            } elseif ($sort_val == 'za') {
                $s_query->orderBy('service_options.full_name', 'DESC');
            }
        } else {
            $s_query->orderBy('service_options.service_category_id', 'asc');
            $s_query->orderBy('service_options.id', 'asc');
        }
        $s_query->leftJoin('labs_services', function ($join) use ($lab_id) {
            $join->on('labs_services.lab_id', '=', DB::raw($lab_id));
            $join->on('labs_services.service_option_id', '=', 'service_options.id');
        });

        $services = $s_query->get();
        // print_r($services->toArray());
        // exit;

        if ($export != 'yes') {
            $header_title = $this->header_title;
            return view('lab.settings.services', compact('header_title', 'services'));
        } else {
            $final_services_options[] = ['Service Number', 'Service', 'Price', 'Estimate Time', 'Status'];
            foreach ($services as $s => $services_option) {
                $final_services_options[] = [
                    $services_option['id'],
                    $services_option['full_name'],
                    $services_option['price'],
                    $services_option['est_time'],
                    $services_option['is_available']
                ];
            }

            Excel::create('services_exportable', function ($excel) use ($final_services_options) {
                $excel->setTitle('Lab On Click Services Exported Template');
                $excel->setCreator('Lab On Click')->setCompany('Lab On Click');
                $excel->setDescription('Lab On Click Services Exported Template');

                // Build the spreadsheet, passing in the payments array
                $excel->sheet('sheet1', function ($sheet) use ($final_services_options) {
                    $sheet->fromArray($final_services_options, null, 'A1', false, false);
                });
            })->download('xlsx');
            // })->store('xls', public_path('exports'));
        }
    }

    public function update_services(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $user = Auth::user();
        $lab_id = $user->lab->id;

        if (!empty($request->services)) {
            foreach ($request->services as $service_id => $lab_service_details) {
                $lab_service_details['is_available'] = (!array_key_exists('is_available', $lab_service_details)) ? 0 : 1;

                $saved_lab_service = LabsService::select('id')
                    ->where('lab_id', $lab_id)
                    ->where('service_option_id', $service_id)
                    ->get()->first();

                if ($lab_service_details['est_time'] == '' || $lab_service_details['price'] == '') {
                    $lab_service_details['est_time'] = 0;
                    $lab_service_details['price'] = 0;
                    $lab_service_details['is_available'] = 0;
                }

                if (empty($saved_lab_service)) {      //if new, Create
                    $LabsService = new LabsService();
                    $LabsService->lab_id = $lab_id;
                    $LabsService->service_option_id = $service_id;
                    $LabsService->est_time = $lab_service_details['est_time'];
                    $LabsService->price = $lab_service_details['price'];
                    $LabsService->is_available = $lab_service_details['is_available'];
                    $LabsService->save();
                } else {      //if exist, Update
                    LabsService::where('id', $saved_lab_service->id)
                        ->update(
                            array(
                                'est_time' => $lab_service_details['est_time'],
                                'price' => $lab_service_details['price'],
                                'is_available' => $lab_service_details['is_available']
                            )
                        );
                }

                // print_r($lab_service_details);
            }
        }
        return back()->with('success', 'Services updated successfully');
    }

    public function uploadServicesTemplate(Request $request)
    {
        $user = Auth::user();
        $lab_id = $user->lab->id;

        if ($request->hasFile('temp')) {
            //check the file Extension
            $file_ext = $request->temp->getClientOriginalExtension();
            if (!in_array($file_ext, ['xls', 'xlsx'])) return back()->withErrors(['wrong_extension' => 'Uploaded file not true [must be the same services template file]']);

            //Importing
            $arr_services = Excel::load($request->temp)->toArray();
            if (empty($arr_services)) return back()->withErrors(['wrong_extension' => 'Uploaded file not true [must be the same services template file]']);
            // print_r($arr_services);
            // exit;
            foreach ($arr_services as $one_service) {
                if (array_key_exists('service_number', $one_service) && array_key_exists('estimate_time', $one_service) && array_key_exists('price', $one_service) && array_key_exists('status', $one_service)) {
                    if (!is_numeric($one_service['service_number']) || !is_numeric($one_service['estimate_time']) || preg_match("/^\d+(\.\d{2})?$/", $one_service['price']) == '0'  || !in_array($one_service['status'], array(0, 1))) {
                        $one_service['estimate_time'] = $one_service['price'] = $one_service['status'] = 0;
                    }
                    $service_id = $one_service['service_number'];

                    $saved_lab_service = LabsService::select('id')
                        ->where('lab_id', $lab_id)
                        ->where('service_option_id', $service_id)
                        ->get()->first();

                    if (empty($saved_lab_service)) {      //if new, Create
                        // print_r('Create: ' . $lab_id . ' - ' . $service_id . ' - ' . $one_service['estimate_time'] . ' - ' . $one_service['price'] . ' - ' . $one_service['status']);
                        $LabsService = new LabsService();
                        $LabsService->lab_id = $lab_id;
                        $LabsService->service_option_id = $service_id;
                        $LabsService->est_time = $one_service['estimate_time'];
                        $LabsService->price = (key_exists('price',$one_service)) ? ($one_service['price'] != 0 ? $one_service['price'] : 0) : 0 ;
                        $LabsService->is_available = (key_exists('status',$one_service)) ? ($one_service['status'] == 1 ? 1 : 0) : 0 ;
                        $LabsService->save();
                    } else {      //if exist, Update
                        //print_r('Upate: ' . $lab_id . ' - ' . $service_id . ' - ' . $one_service['estimate_time'] . ' - ' . $one_service['price'] . ' - ' . $one_service['status']);
                        LabsService::where('id', $saved_lab_service->id)
                            ->update(
                                array(
                                    'est_time' => $one_service['estimate_time'],
                                    'price' => (key_exists('price',$one_service)) ? ($one_service['price'] != 0 ? $one_service['price'] : 0) : 0,
                                    'is_available' => (key_exists('status',$one_service)) ? ($one_service['status'] == 1 ? 1 : 0) : 0
                                )
                            );
                    }
                }
            }
            //exit;
            return back()->with('success', 'Services successfully uploaded');
        }
    }

    private function genServicesOptionsTemplate()
    {
        $services_options = ServiceOption::select('id', 'full_name')
            ->orderBy('service_id', 'asc')
            ->orderBy('service_category_id', 'asc')
            ->orderBy('id', 'asc')
            ->get()->toArray();

        //re-build the data with headers
        $final_services_options[] = ['Service Number', 'Service', 'Price', 'Estimate Time', 'Status'];
        foreach ($services_options as $s => $services_option) {
            $services_option['price'] = "";
            $services_option['est_time'] = "";
            $services_option['status'] = 1;

            //Un-comment JUST For Test (Gen rundom date)
            // $services_option['price'] = rand(1, 1000);
            // $services_option['est_time'] = rand(1, 30);
            // $services_option['status'] = strval(rand(0, 1));
            /////

            $final_services_options[] = $services_option;
        }
        // print_r($final_services_options);
        // exit;

        Excel::create('services_template', function ($excel) use ($final_services_options) {
            $excel->setTitle('Lab On Click Services Template');
            $excel->setCreator('Lab On Click')->setCompany('Lab On Click');
            $excel->setDescription('Lab On Click Services Template');

            // Build the spreadsheet, passing in the payments array
            $excel->sheet('sheet1', function ($sheet) use ($final_services_options) {
                $sheet->fromArray($final_services_options, null, 'A1', false, false);
            });
            // })->download('xlsx');
        })->store('xls', public_path('exports'));
    }

    public function payment_method(Request $request)
    {
        $user = Auth::user();
        if ($user->lab->status_id != 1) return redirect('/lab/logout');

        $lab = $user->lab;

        $header_title = $this->header_title;
        return view('lab.settings.payment_method', compact('header_title', 'lab'));
    }

    public function update_payment_method(Request $request)
    {
        $user = Auth::user();
        $lab_id = $user->lab->id;

        $request->validate([
            'bank_name' => 'required',
            'bank_account_name' => 'required',
            'bank_account_number' => 'required|numeric|creditcard',
            'bank_iban_number' => 'required|iban'
        ]);

        Lab::where('id', $lab_id)
            ->update(
                array(
                    'bank_name' => $request->bank_name,
                    'bank_account_name' => $request->bank_account_name,
                    'bank_account_number' => $request->bank_account_number,
                    'bank_iban_number' => $request->bank_iban_number,
                )
            );

        return back()->with('success', 'Bank Account successfully updated');
    }

    public function location(Request $request)
    {
        $user = Auth::user();
        if ($user->lab->status_id != 1) return redirect('/lab/logout');

        $lab = $user->lab;

        $header_title = $this->header_title;
        return view('lab.settings.location', compact('header_title', 'lab'));
    }

    public function update_location(Request $request)
    {
        $user = Auth::user();
        $lab_id = $user->lab->id;

        $request->have_delivery = ($request->have_delivery != 1) ?  0 : 1;


        Lab::where('id', $lab_id)
            ->update(
                array(
                    'have_delivery' => $request->have_delivery,
                    'lat_lng' => $request->lat_lng,
                    'address' => $this->getAddressToCoordinates($request->lat_lng)
                )
            );

        return back()->with('success', 'Location successfully updated');
    }

    private function getAddressToCoordinates($lat_lng)
    {
        $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng=" . $lat_lng . "&key=AIzaSyAt6ahmcuCBnzg1UzGkqLiLq61Ws3alH-g";
        $json = @file_get_contents($url);

        $data = json_decode($json);
        $status = $data->status;
        if ($status == "OK") {
            return $data->results[0]->formatted_address;
        } else {
            return "Address not found";
        }
    }

    public function promo_code(Request $request)
    {
        $user = Auth::user();
        if ($user->lab->status_id != 1) return redirect('/lab/logout');


        $dentists = Dentist::select('id', DB::raw("CONCAT(dentists.first_name , ' ' , dentists.last_name ) AS full_name"))
            ->where('status_id', 1)
            ->orderBy('full_name', 'asc')
            ->get();

        $query = PromoCode::select(
            'promo_codes.*'
        );
        $query->where('lab_id', $user->lab->id);

        // $sort_val = $request->s;
        // if ($sort_val) {
        //     if ($sort_val == 'newset') {
        //         $query->orderBy('created_at', 'DESC');
        //     } elseif ($sort_val == 'oldest') {
        //         $query->orderBy('created_at', 'ASC');
        //     } elseif ($sort_val == 'az') {
        //         $query->orderBy('full_name', 'ASC');
        //     } elseif ($sort_val == 'za') {
        //         $query->orderBy('full_name', 'DESC');
        //     }
        // } else {
        //     $query->orderBy('full_name', 'asc');
        // }

        // $query->join('users', 'users.id', '=', 'technicians.user_id');
        $promo_codes = $query->get();


        $header_title = $this->header_title;
        return view('lab.settings.promo_code', compact('header_title', 'promo_codes', 'dentists'));
    }

    public function addPromoCode(Request $request)
    {
        $user = Auth::user();
        $lab_id = $user->lab->id;
        //create the order record with the main data
        $request->validate([
            'code' => 'required|unique:promo_codes',
            'discount' => 'required|numeric|digits_between:1,2',
            'exp_date_submit' => 'required'
        ]);
        // print_r($request->all());
        // exit;
        if (!$request->exists('dentists') || empty($request->dentists)) return back()->withErrors(['no_dents' => 'No Dentists selected']);

        /////Save PromoCode////
        $promo = new PromoCode();
        $promo->lab_id = $lab_id;
        $promo->code = $request->code;
        $promo->discount = $request->discount;
        $promo->exp_date = $request->exp_date_submit;
        $is_saved = $promo->save();
        //////////////////

        if ($is_saved == true) {
            /////Assign To Dentists///
            foreach ($request->dentists as $dent_id) {
                $den_info = Dentist::where('id', $dent_id)->first();
                if (empty($den_info)) continue;

                $promo_dent_inputs['promo_code_id'] = $promo->id;
                $promo_dent_inputs['dentist_id'] = $dent_id;
                PromoCodeDentist::create($promo_dent_inputs);

                /////Send SMS to the Admin Mobile////
                $Recipient = preg_replace('/^\+?/', '00',  $den_info->user->mobile);
                if (!empty($request->sms_msg)) {
                    $Body = $request->sms_msg;
                } else {
                    $Body = "Use promo code '" . $request->code . "' and get '" . $request->discount . "'% off on your orders with (" . $user->lab->name . ") in LabOnClick.";
                }
                UnifonicHelper::sendSMS($Recipient, $Body);
                /////////////////////////////////////

            }
            //////////////////
            return back()->with('success', 'Promo Code Successfully Created');
        } else {
            return back()->withErrors(['not_auth' => 'Can not create this Promo Code']);
        }
    }

    public function updatePromoCode(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $user = Auth::user();
        $promo_info = PromoCode::where('id', $request->id)->get()->first();
        //create the order record with the main data
        $request->validate([
            'code' => 'required',
            'discount' => 'required|numeric|digits_between:1,2',
            'exp_date_submit' => 'required'
        ]);

        if (!$request->exists('dentists') || empty($request->dentists)) return back()->withErrors(['no_dents' => 'No Dentists selected']);

        //update the promo code
        PromoCode::where('id', $request->id)
            ->update(
                array(
                    'code' => $request->code,
                    'discount' => $request->discount,
                    'exp_date' => $request->exp_date_submit
                )
            );
        ////////////

        /////Update the dentists///

        //Delete all assigned dentists
        $saved_promoCodeDentists = $promo_info->promoCodeDentists;

        PromoCodeDentist::where('promo_code_id', $request->id)
            ->delete();

        foreach ($request->dentists as $dent_id) {
            $promo_dent_inputs['promo_code_id'] = $request->id;
            $promo_dent_inputs['dentist_id'] = $dent_id;
            $promo_dent_inputs['used_times'] = 0;

            //check if saved , update used_times
            foreach ($saved_promoCodeDentists as $saved_promo_dent) {
                if ($saved_promo_dent->promo_code_id == $request->id && $saved_promo_dent->dentist_id == $dent_id) {
                    $promo_dent_inputs['used_times'] = $saved_promo_dent->used_times;
                    break;
                }
            }
            //////
            PromoCodeDentist::create($promo_dent_inputs);
        }
        return back()->with('success', 'Promo Code Successfully Updated');
        ////////////
    }

    public function deletePromoCode(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $user = Auth::user();
        $promo_info = PromoCode::where('id', $request->id)->get()->first();
        //Delete the PromoCode record
        PromoCode::where('id', $request->id)
            ->delete();

        //Delete the assigned Dents records
        PromoCodeDentist::where('promo_code_id', $request->id)
            ->delete();

        return back()->with('success', 'Promo Code successfully removed');
        ////////////
    }
}
