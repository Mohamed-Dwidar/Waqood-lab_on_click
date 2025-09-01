<?php

namespace App\Http\Controllers\Admin;

use App\Dentist;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use Hash;
use File;
use Mail;
use Validator;
use App\Admin;
use App\LabsService;
use App\PromoCode;
use App\PromoCodeDentist;
use App\PromoCodeLab;
use App\Service;
use App\ServiceCategory;
use App\ServiceOption;
use App\Setting;
use App\User;
use App\Lab;
use Excel;
use App\Helpers\UnifonicHelper;

class SettingsController extends Controller
{
    private $header_title = 'Settings';

    public function __construct()
    {
        if (request()->segment(1) != 'terms') {
            $this->middleware('auth:admin');
        }
    }

    public function account(Request $request)
    {
        $user = Auth::user();

        $header_title = $this->header_title;
        return view('admin.settings.account', compact('header_title', 'user'));
    }

    public function updateAccount(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $user = Auth::user();
        $admin_id = $user->admin->id;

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

        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'email|unique:users,email,' . $user->id,
            'password' => 'confirmed|min:8',
            'mobile' => 'phone|unique:users,mobile,' . $user->id
        ]);

        /////Update User Info////
        $arr_user_data = [];
        !empty($request->email) ? $arr_user_data['email'] = $request->email : '';
        !empty($request->password) ? $arr_user_data['password'] = Hash::make($request->password) : '';


        if (!empty($arr_user_data)) {
            User::where('id', $user->id)
                ->update(
                    $arr_user_data
                );
        }
        //////////////////


        $arr_admin_data = [];

        ///////Update Logo////////
        if ($request->hasFile('logo')) {
            $old_logo_name = $user->admin->logo;
            //create the labs folder
            if (!is_dir(public_path('uploads/admins'))) {     //Create the main admins folder if not created before
                mkdir(public_path('uploads/admins'));
            }

            if (!is_dir(public_path('uploads/admins/' . $admin_id))) {     //Create the admins folder if not created before
                mkdir(public_path('uploads/admins/' . $admin_id));
            }


            $imageName = time() . '_logo.' . $request->logo->getClientOriginalExtension();
            $request->logo->move(public_path('uploads/admins/' . $admin_id), $imageName);
            $arr_admin_data['logo'] = $imageName;


            /////Delete the old file////
            if ($old_logo_name != null) {
                @unlink(public_path('uploads/admins/' . $admin_id . '/' . $old_logo_name));
            }
            /////////////////////////////
        }
        //////////////////////////

        /////Update Lab////
        !empty($request->first_name) ? $arr_admin_data['first_name'] = $request->first_name : '';
        !empty($request->last_name) ? $arr_admin_data['last_name'] = $request->last_name : '';

        if (!empty($arr_admin_data)) {
            Admin::where('user_id', $user->id)
                ->update(
                    $arr_admin_data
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

        // $res = '{"success":"true","message":"","errorCode":"ER-00","data":{"VerifyID":"2424129","MessageID":3235032271,"MessageStatus":"Sent","NumberOfUnits":1,"Cost":"0.09833","CurrencyCode":"SAR","Balance":"209.98744","Recipient":"201288989336","TimeCreated":"2019-11-03 23:48:29"}}';
        // return $res;
        // return response()->json($response);

        // $response = '{"success":"true"}';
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
        // $response = '{"success":"true"}';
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

    public function admins(Request $request)
    {
        $user = Auth::user();

        $query = Admin::select(
            'admins.*',
            'users.mobile AS mobile',
            'users.email AS email',
            DB::raw("CONCAT(admins.first_name , ' ' , admins.last_name ) AS full_name")
        );
        $query->where('admins.id', '!=', $user->admin->id);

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

        $query->join('users', 'users.id', '=', 'admins.user_id');
        $admins = $query->get();

        $header_title = $this->header_title;
        return view('admin.settings.admins', compact('header_title', 'user', 'admins'));
    }

    public function addAdmin(Request $request)
    {
        $user = Auth::user();
        $admin_id = $user->admin->id;
        if (!empty($request->mobile)) {
            $request['mobile'] = '+966' . $request['mobile'];
        }
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|unique:users|email',
            'mobile' => 'required|phone|unique:users',
            'type' => 'required'
        ]);

        //gen rand password//
        $rand_pass = rand(1000, 10000);
        // $request->password = Hash::make($rand_pass);

        $request->request->add(['password' => Hash::make($rand_pass)]);
        //////////

        /////Save User////
        $a_user = new User();
        $a_user->email = $request->email;
        $a_user->mobile = $request->mobile;
        $a_user->password = $request->password;
        $a_user->u_type = 'admin';
        $a_user->device_type = 'web';
        $is_saved = $a_user->save();
        //////////////////

        if ($is_saved == true) {
            /////Save Admin////
            $tech_inputs['user_id'] = $a_user->id;
            $tech_inputs['type'] = $request->type;
            $tech_inputs['first_name'] = $request->first_name;
            $tech_inputs['last_name'] = $request->last_name;
            $tech_inputs['is_suspended'] = 0;
            Admin::create($tech_inputs);
            //////////////////

            /////Send SMS to the Admin Mobile////
            // $Recipient = preg_replace('/^\+?/', '00',  $request->mobile);
            // $Body = "Your Account On LabOnClick (Email: " . $request->email  . " / Password: " . $rand_pass . " )";
            // UnifonicHelper::sendSMS($Recipient, $Body);
            /////////////////////////////////////

            ///send email to the dentist///
            $msg  = "
            This email confirms your new account
            <br /><br />
            user name: " . $request->email . "
            <br />
            passward: " . $rand_pass . "
            <br /><br /><br />
            This message was automatically generated by the system, you cannot reply to this email ... 
            <br />
            for further communication please contact info@labonclick.com";
            $data = [
                'title' => 'Welcome to Lab On Click',
                'content' => $msg
            ];
            Mail::send(['html' => 'emails.main'], $data, function ($message)  use ($request) {
                $message->subject('Welcome to Lab On Click');
                $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
                $message->to($request->email);
            });
            ////////////////////////////

            return back()->with('success', 'Admin Added successfully');
        } else {
            return back()->withErrors(['not_auth' => 'Can not add admin']);
        }
    }

    public function updateAdmin(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $user = Auth::user();
        $admin_info = Admin::where('id', $request->id)->get()->first();

        if (!empty($request->mobile)) {
            $request['mobile'] = '+966' . $request['mobile'];
        }
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'email|unique:users,email,' . $admin_info->user_id,
            'mobile' => 'phone|unique:users,mobile,' . $admin_info->user_id,
            'type' => 'required'
        ]);

        User::where('id', $admin_info->user_id)
            ->update(
                array(
                    'email' => $request->email,
                    'mobile' => $request->mobile
                )
            );
        //////////////////

        /////Update Admin////
        Admin::where('id', $admin_info->id)
            ->update(
                array(
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'type' => $request->type
                )
            );
        //////////////////

        /////Send SMS to the Admin Mobile////
        $Recipient = preg_replace('/^\+?/', '00',  $admin_info->user->mobile);
        $Body = "Your Account On LabOnClick has been updated";
        UnifonicHelper::sendSMS($Recipient, $Body);
        /////////////////////////////////////

        return back()->with('success', 'Admins updated successfully');
    }

    public function deleteAdmin(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $user = Auth::user();
        $admin_info = Admin::where('id', $request->id)->get()->first();

        //Delete the User record
        User::where('id', $admin_info->user_id)
            ->delete();

        //Delete the Admin record
        Admin::where('id', $request->id)
            ->delete();

        File::deleteDirectory(public_path('uploads/admins/' . $request->id));

        return back()->with('success', 'Admins successfully removed');
    }

    public function promo_code(Request $request)
    {
        $user = Auth::user();

        $dentists = Dentist::select('id', DB::raw("CONCAT(dentists.first_name , ' ' , dentists.last_name ) AS full_name"))
            ->where('status_id', 1)
            ->orderBy('full_name', 'asc')
            ->get();

        $labs = Lab::select('id', DB::raw("name AS lab_name"))
            ->where('labs.status_id', '<', 3)
            ->orderBy('lab_name', 'asc')
            ->get();

        $query = PromoCode::select(
            'promo_codes.*'
        );

        $query->where('lab_id', '=', 0);
        $promo_codes = $query->get();


        $header_title = $this->header_title;
        return view('admin.settings.promo_code', compact('header_title', 'promo_codes', 'dentists', 'labs'));
    }

    public function addPromoCode(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'code' => 'required',
            'discount' => 'required|numeric|digits_between:1,2',
            'exp_date_submit' => 'required',
            'target' => 'required'
        ]);

        if ($request->target == 'dents') {
            if (!$request->exists('dentists') || empty($request->dentists)) return back()->withErrors(['no_dents' => 'No Dentists selected']);
        } elseif ($request->target == 'labs') {
            if (!$request->exists('labs') || empty($request->labs)) return back()->withErrors(['no_labs' => 'No Labs selected']);
        }

        /////Save PromoCode////
        $promo = new PromoCode();
        $promo->lab_id = 0;
        $promo->target = $request->target;
        $promo->code = $request->code;
        $promo->discount = $request->discount;
        $promo->exp_date = $request->exp_date_submit;
        $is_saved = $promo->save();
        //////////////////

        if ($is_saved == true) {
            if ($request->target == 'dents') {
                /////Assign To Dentists///
                foreach ($request->dentists as $dent_id) {
                    $den_info = Dentist::where('id', $dent_id)->first();
                    if (empty($den_info)) continue;

                    $promo_dent_inputs['promo_code_id'] = $promo->id;
                    $promo_dent_inputs['dentist_id'] = $dent_id;
                    PromoCodeDentist::create($promo_dent_inputs);

                    /////Send SMS to the Dent Mobile////
                    $Recipient = preg_replace('/^\+?/', '00',  $den_info->user->mobile);

                    if (!empty($request->sms_msg)) {
                        $Body = $request->sms_msg;
                    } else {
                        $Body = "Use promo code '" . $request->code . "' and get '" . $request->discount . "'% off on your orders with all labs in LabOnClick.";
                    }
                    UnifonicHelper::sendSMS($Recipient, $Body);
                    /////////////////////////////////////
                    ///send email///
                    $msg  = "
                    Greetings from LabOnClick
                    <br /><br />
                    New promo code is available
                    <br/>
                    Use promo code (" . $request->code . ") and get (" . $request->discount . "%) off on your orders with all labs in LabOnClick.
                    <br /><br />
                    This message was automatically generated by the system, you cannot reply to this email ... 
                    <br />
                    for further communication please contact info@labonclick.com";
                    $data = [
                        'title' => 'New promo code is available',
                        'content' => $msg
                    ];
                    Mail::send(['html' => 'emails.main'], $data, function ($message)  use ($den_info) {
                        $message->subject('New promo code is available');
                        $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
                        $message->to($den_info->user->email);
                    });
                    ////////////////////////////
                }
                //////////////////
            } elseif ($request->target == 'labs') {
                /////Assign To Labs///
                foreach ($request->labs as $lab_id) {
                    $promo_lab_inputs['promo_code_id'] = $promo->id;
                    $promo_lab_inputs['lab_id'] = $lab_id;
                    PromoCodeLab::create($promo_lab_inputs);
                }
                //////////////////

                /////Send SMS to the All Active Dents Mobiles////
                $all_active_dents = Dentist::where('status_id', 1)->get();
                if (!empty($all_active_dents)) {
                    foreach ($all_active_dents as $den_info) {
                        $Recipient = preg_replace('/^\+?/', '00',  $den_info->user->mobile);
                        if (!empty($request->sms_msg)) {
                            $Body = $request->sms_msg;
                        } else {
                            $Body = "Use promo code '" . $request->code . "' and get '" . $request->discount . "'% off on your orders with all labs in LabOnClick.";
                        }
                        UnifonicHelper::sendSMS($Recipient, $Body);
                    }
                }
                /////////////////////////////////////
            }
            return back()->with('success', 'Promo Code Successfully Created');
        } else {
            return back()->withErrors(['not_auth' => 'Can not create this Promo Code']);
        }
    }

    public function updatePromoCode(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $promo_info = PromoCode::where('id', $request->id)->get()->first();

        $request->validate([
            'code' => 'required',
            'discount' => 'required|numeric|digits_between:1,2',
            'exp_date_submit' => 'required'
        ]);

        if ($promo_info->target == 'dents') {
            if (!$request->exists('dentists') || empty($request->dentists)) return back()->withErrors(['no_dents' => 'No Dentists selected']);
        } elseif ($promo_info->target == 'labs') {
            if (!$request->exists('labs') || empty($request->labs)) return back()->withErrors(['no_labs' => 'No Labs selected']);
        }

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

        if ($promo_info->target == 'dents') {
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
        } elseif ($promo_info->target == 'labs') {
            //Delete all assigned labs
            $saved_promoCodeLabs = $promo_info->promoCodeLabs;

            PromoCodeLab::where('promo_code_id', $request->id)
                ->delete();

            foreach ($request->labs as $lab_id) {
                $promo_lab_inputs['promo_code_id'] = $request->id;
                $promo_lab_inputs['lab_id'] = $lab_id;
                $promo_lab_inputs['used_times'] = 0;

                //check if saved , update used_times
                foreach ($saved_promoCodeLabs as $saved_promo_lab) {
                    if ($saved_promo_lab->promo_code_id == $request->id && $saved_promo_lab->lab_id == $lab_id) {
                        $promo_lab_inputs['used_times'] = $saved_promo_lab->used_times;
                        break;
                    }
                }
                //////
                PromoCodeLab::create($promo_lab_inputs);
            }
        }
        /////Update the dentists///


        return back()->with('success', 'Promo Code Successfully Updated');
        ////////////
    }

    public function deletePromoCode(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $promo_info = PromoCode::where('id', $request->id)->get()->first();

        //Delete the PromoCode record
        PromoCode::where('id', $request->id)
            ->delete();

        if ($promo_info->target == 'dents') {
            //Delete the assigned Dents records
            PromoCodeDentist::where('promo_code_id', $request->id)
                ->delete();
        } elseif ($promo_info->target == 'labs') {
            PromoCodeLab::where('promo_code_id', $request->id)
                ->delete();
        }

        return back()->with('success', 'Promo Code successfully removed');
        ////////////
    }

    public function bank_account(Request $request)
    {
        $user = Auth::user();
        $admin = $user->admin;

        $settings = Setting::where('id', 1)
            ->get()->first();

        $header_title = $this->header_title;
        return view('admin.settings.bank_account', compact('header_title', 'settings'));
    }

    public function update_bank_account(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            // 'loc_fees' => 'required|numeric',
            'bank_name' => 'required',
            'bank_account_name' => 'required',
            'bank_account_number' => 'required|numeric',
            'bank_iban_number' => 'required'
            // 'bank_account_number' => 'required|numeric|creditcard',
            // 'bank_iban_number' => 'required|iban'
        ]);

        Setting::where('id', 1)
            ->update(
                array(
                    'bank_name' => $request->bank_name,
                    'bank_account_name' => $request->bank_account_name,
                    'bank_account_number' => $request->bank_account_number,
                    'bank_iban_number' => $request->bank_iban_number,
                    // 'loc_fees' => $request->loc_fees,
                )
            );

        return back()->with('success', 'Bank Account successfully updated');
    }

    public function terms(Request $request)
    {
        $user = Auth::user();
        $admin = $user->admin;

        $settings = Setting::where('id', 1)
            ->get()->first();

        $header_title = $this->header_title;
        return view('admin.settings.terms', compact('header_title', 'settings'));
    }

    public function updateTerms(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'terms' => 'required'
        ]);

        Setting::where('id', 1)
            ->update(
                array(
                    'terms' => $request->terms
                )
            );
        return back()->with('success', 'Terms & Conditions successfully updated');
    }

    public function termsView(Request $request)
    {
        $content = Setting::where('id', 1)
            ->get()->first()->terms;
        $title = '';
        return view('emails.main', compact('title', 'content'));
    }

    public function tax(Request $request)
    {
        $user = Auth::user();
        $admin = $user->admin;

        $settings = Setting::where('id', 1)
            ->get()->first();

        $header_title = $this->header_title;
        return view('admin.settings.tax', compact('header_title', 'settings'));
    }

    public function updateTax(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'tax' => 'required'
        ]);

        Setting::where('id', 1)
            ->update(
                array(
                    'tax' => $request->tax
                )
            );
        return back()->with('success', 'Tax Amount successfully updated');
    }

    public function services(Request $request)
    {
        $this->genServicesOptionsTemplate();

        // $user = Auth::user();

        // $s_query = ServiceOption::select(
        //     'service_options.*'
        // );

        $services = ServiceOption::orderBy('service_id', 'asc')
            ->orderBy('service_category_id', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $services_top = Service::get();
        // print_r($services->pluck('full_name', 'id'));
        // exit;

        $header_title = $this->header_title;
        return view('admin.settings.services', compact('header_title', 'services', 'services_top'));
    }

    public function updateServiceAvailabilty(Request $request)
    {
        ServiceOption::where('id', $request->servID)
            ->update(
                array(
                    'is_available' => $request->isAvailable
                )
            );
        return response()->json(['success' => true]);
    }

    public function addNewService(Request $request)
    {
        // print_r($request->all());
        // exit;
        $request->validate([
            'service_id' => 'required',
            'category_id' => 'required',
            'option_name' => 'required'
        ]);


        ///save new category if found
        $category_id = 0;
        if (!empty($request->new_category)) {
            $service_category = new ServiceCategory();
            $service_category->service_id = $request->service_id;
            $service_category->name = $request->new_category;
            $service_category->save();
            $category_id = $service_category->id;
        }
        ////////////////////////

        if ($category_id <= 0) $category_id = $request->category_id;


        //$service_name = Service::where('id', $request->service_id)->first()->name;
        $category_name = ServiceCategory::where('id', $category_id)->first()->name;
        $option_name = trim(str_replace($category_name, '', $request->option_name));
        $full_name = $category_name . ' + ' . $option_name;

        /////Save service_options////
        $service_option = new ServiceOption();
        $service_option->service_id = $request->service_id;
        $service_option->service_category_id = $category_id;
        $service_option->name = $option_name;
        $service_option->full_name = $full_name;
        $service_option->type = 'radio';
        $service_option->is_available = 1;

        $is_saved = $service_option->save();
        //////////////////

        return back()->with('success', 'Service Successfully Created');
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
}
