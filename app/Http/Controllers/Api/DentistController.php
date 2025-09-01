<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
// use App\Http\Controllers\API\BaseController as BaseController;
use Validator;
use App\Helpers\AppHelper;
use App\Helpers\FcmHelper;
use App\User;
use JWTAuth;
use Hash;
use Mail;
use DB;
use PDF;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Dentist;
use App\DentistProfile;
use App\DentistCc;
use App\Order;
use App\Status;
use App\Lab;
use App\LabInvoice;
use App\LabsService;
use App\OrderLog;
use App\OrderService;
use App\ServiceOption;
use App\Technician;
use Carbon\Carbon;

class DentistController
{
    public function __construct(Request $request)
    {
        // $this->middleware('auth:api', ['except' => ['login']]);
    }

    ///////////////////////////////Auth////////////////////////////////////
    public function checkMobileNu(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|phone|unique:users'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        return response()->json(['msg' => 'mobile not found'], 200);
    }

    public function signUp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|unique:users|email',
            'mobile' => 'required|numeric|phone|unique:users',
            'password' => 'required|min:6',
            //'push_token' => 'unique:users'
        ]);

        //$request['status_id'] = 1;

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $input = $request->all();

        /////Save User////
        $user = new User();
        $user->mobile = $input['mobile'];
        $user->email = $input['email'];
        $user->password = Hash::make($input['password']);
        //$user->push_token = $input['push_token'];
        $user->u_type = 'dent';
        $is_saved = $user->save();
        //////////////////

        if ($is_saved == true) {
            /////Save Dentist////
            $dent_inputs['first_name'] = $input['first_name'];
            $dent_inputs['last_name'] = $input['last_name'];
            $dent_inputs['user_id'] = $user->id;
            $dent_inputs['status_id'] = 1;
            Dentist::create($dent_inputs);
            //////////////////

            $token = JWTAuth::fromUser($user);
            return response()->json(compact('token'), 200);
        }
        return response()->json(['message' => 'failed'], 400);
    }

    public function signIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required',
            'password' => 'required',
            'push_token' => 'required'
        ]);
        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $credentials = $request->only('mobile', 'password');
        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json(['errors' => ['invalid_credentials']], 400);
            }
        } catch (JWTException $e) {
            return response()->json(['errors' => ['could_not_create_token']], 500);
        }
        $user = JWTAuth::user();        //get user info

        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invalid_credentials']], 400);

        //check if the dentist Suspended
        if ($user->dentist->status_id == 2)
            return response()->json(['errors' => ['Suspended']], 400);

        //check if the dentist Deleted
        if ($user->dentist->status_id == 3)
            return response()->json(['errors' => ['Deleted']], 400);


        //if have new token
        $user->push_token = (!empty($request->push_token)) ? $request->push_token : $user->push_token;
        //if have new device_type
        $user->device_type = (!empty($request->device_type)) ? $request->device_type : $user->device_type;

        //Update new values
        User::where('id', $user->id)
            ->update(
                array(
                    'push_token' => $user->push_token,
                    'device_type' => $user->device_type
                )
            );
        return response()->json(compact('token'), 200);
    }

    public function signOut()
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        //Empty the token
        User::where('id', $user->id)
            ->update(
                array(
                    'push_token' => '',
                    'device_type' => ''
                )
            );

        return response()->json(['message' => 'done'], 200);
    }

    public function updateAccount(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        // $validator = Validator::make($request->all(), [
        //     'first_name' => 'required',
        //     'last_name' => 'required',
        //     'email' => 'required|email|unique:users,email,' . $user->id
        // ]);
        // if ($validator->fails())
        //     return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        //$input = $request->all();

        /////Update User Info////
        if (!empty($request->email)) {
            User::where('id', $user->id)
                ->update(
                    array(
                        'email' => $request->email
                    )
                );
        }
        //////////////////

        /////Update Dentist////
        $arr_fields = [];
        !empty($request->first_name) ? $arr_fields['first_name'] = $request->first_name : '';
        !empty($request->last_name) ? $arr_fields['last_name'] = $request->last_name : '';

        if (!empty($arr_fields)) {
            Dentist::where('user_id', $user->id)
                ->update(
                    $arr_fields
                );
        }
        //////////////////

        return response()->json(['message' => 'done'], 200);
    }

    public function updateMobile(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $validator = Validator::make($request->all(), [
            'mobile' => 'required|phone|unique:users,mobile,' . $user->id
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        //Update the token
        User::where('id', $user->id)
            ->update(
                array(
                    'mobile' => $request->mobile
                )
            );
        return response()->json(['message' => 'done'], 200);
    }

    public function refreshPushToken(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $validator = Validator::make($request->all(), [
            'push_token' => 'required|unique:users,push_token,' . $user->id
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        //Update the token
        User::where('id', $user->id)
            ->update(
                array(
                    'push_token' => $request->push_token,
                    'device_type' => (!empty($request->device_type)) ? $request->device_type : 'ios'
                )
            );
        return response()->json(['message' => 'done'], 200);
    }

    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $user = User::where('email', $request->email)
            ->where('u_type', 'dent')
            ->first();

        if (!$user)
            return response()->json(['errors' => ["We can't find a user with that e-mail address."]], 400);

        $vcode = rand(10000, 99999);    //5 digits 

        //Save the vCode
        User::where('id', $user->id)
            ->update(
                array(
                    'vcode' => $vcode
                )
            );

        //send email to the dentist
        $msg  = "Your Code is : " . $vcode;
        $data = [
            'title' => 'Lab On Click | Forgot Password',
            'content' => $msg
        ];
        Mail::send('dent.emails.forgot_password', $data, function ($message)  use ($user) {
            $message->subject('Lab On Click | Forgot Password');
            $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
            $message->to($user->email);
        });
        ////////////////////////////

        return response()->json(['message' => 'done'], 200);
    }

    public function checkPassVcode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'v_code' => 'required',
            'email' => 'required|email'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $user = User::where('email', $request->email)
            ->where('u_type', 'dent')
            ->first();

        if (!$user)
            return response()->json(['errors' => ['email_not_true']], 400);

        if ($user->vcode != $request->v_code)            //if the vcode is not matched
            return response()->json(['errors' => ['v_code_not_true']], 400);

        return response()->json(['message' => 'v_code_virifed'], 200);
    }

    public function setNewPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'v_code' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $user = User::where('email', $request->email)
            ->where('vcode', $request->v_code)
            ->where('u_type', 'dent')
            ->first();

        if (!$user)
            return response()->json(['errors' => ['email_not_true']], 400);

        //Update the password
        User::where('id', $user->id)
            ->update(
                array(
                    'password' => Hash::make($request->password),
                    'vcode' => ''
                )
            );

        return response()->json(['message' => 'done'], 200);
    }

    public function resetPassword(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'new_password' => 'required',
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        if (Hash::check($request->old_password, $user->password)) {         //check the old password
            //Update the token
            User::where('id', $user->id)
                ->update(
                    array(
                        'password' => Hash::make($request->new_password)
                    )
                );
            return response()->json(['message' => 'done'], 200);
        } else {
            return response()->json(['errors' => ['Invalid Old Password']], 404);
        }
    }

    public function getinfo(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $userInfo = [];
        $userInfo['id'] = $user->dentist->id;
        $userInfo['mobile'] = $user->mobile;
        $userInfo['email'] = $user->email;
        $userInfo['push_token'] = $user->push_token === null ? "" : $user->push_token;
        $userInfo['first_name'] = $user->dentist->first_name;
        $userInfo['last_name'] = $user->dentist->last_name;
        $userInfo['status'] = $user->dentist->status->status;
        $userInfo['profiles'] = $user->dentist->profiles->count();
        $userInfo['payment_cards'] = $user->dentist->paymentCards->count();

        return response()->json(['info' => $userInfo], 200);
    }

    public function removeDent(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");
        $validator = Validator::make($request->all(), [
            'mobile' => 'required'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $user_info =  User::where('mobile', $request->mobile)->first();

        if ($user_info == null)            //if the dentist not found
            return response()->json(['errors' => ['dentist_not_found']], 400);

        //Delete the Desntist record
        Dentist::where('user_id', $user_info->id)
            ->delete();



        //Delete the User record
        // Dentist::where('user_id', $user_info->id)
        //     ->delete();
        //Delete the User record
        User::where('id', $user_info->id)
            ->delete();


        //Delete the Desntist orders
        Order::where('dentist_id', $user_info->id)
            ->delete();

        return response()->json(['message' => 'deleted'], 200);
    }
    ///////////////////////////////////////////////////////////////////////

    /////////////////////////////////Profiles///////////////////////////////
    public function addProfile(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;

        $validator = Validator::make($request->all(), [
            'profile_name' => 'required',
            'locations' => 'required',
            // 'payment_method_id' => 'required'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $input = $request->all();

        /////Save User////
        $clinc = new DentistProfile();
        $clinc->dentist_id = $dentist_id;
        $clinc->profile_name = $input['profile_name'];
        $clinc->locations = $input['locations'];
        // $clinc->payment_method_id = $input['payment_method_id'];
        $is_saved = $clinc->save();
        //////////////////
        if ($is_saved != true) {
            return response()->json($validator->errors(), 400);
        }
        return response()->json(['message' => 'done'], 200);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;

        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'profile_name' => 'required',
            'is_active' => 'required',
            'locations' => 'required',
            'payment_method_id' => 'required'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $dentist_profile =  DentistProfile::where('id', $request->id)->first();
        if ($dentist_profile == null) {            //if the profile not found
            return response()->json(['errors' => ['profile_not_found']], 400);
        } elseif ($dentist_profile->dentist_id != $dentist_id) {        //if the profile not assigned to the current dentist
            return response()->json(['errors' => ['you_not_assign_to_the_profile']], 400);
        }

        //Update
        DentistProfile::where('id', $request->id)
            ->update(
                array(
                    'profile_name' => $request->profile_name,
                    'is_active' => $request->is_active,
                    'locations' => $request->locations,
                    'payment_method_id' => $request->payment_method_id
                )
            );
        return response()->json(['message' => 'done'], 200);
    }

    public function activeDeactiveProfile(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;

        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'is_active' => 'required'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $dentist_profile =  DentistProfile::where('id', $request->id)->first();
        if ($dentist_profile == null) {            //if the profile not found
            return response()->json(['errors' => ['profile_not_found']], 400);
        } elseif ($dentist_profile->dentist_id != $dentist_id) {        //if the profile not assigned to the current dentist
            return response()->json(['errors' => ['you_not_assign_to_the_profile']], 400);
        }

        //Update
        DentistProfile::where('id', $request->id)
            ->update(
                array(
                    'is_active' => $request->is_active
                )
            );
        return response()->json(['message' => 'done'], 200);
    }

    public function removeProfile(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;


        $dentist_profile =  DentistProfile::where('id', $request->profile_id)
            ->first();
        if ($dentist_profile == null) {            //if the profile not found
            return response()->json(['errors' => ['profile_not_found']], 400);
        } elseif ($dentist_profile->dentist_id != $dentist_id) {        //if the profile not assigned to the current dentist
            return response()->json(['errors' => ['you_not_assign_to_the_profile']], 400);
        }

        //Delete the Profile
        DB::statement("SET foreign_key_checks=0");
        DentistProfile::where('id', $request->profile_id)
            ->delete();
        return response()->json(['message' => 'done'], 200);
    }

    public function listProfiles()
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;
        $profiles = DentistProfile::select('id', 'profile_name', 'is_active', 'payment_method_id', 'locations')
            ->where('dentist_id', $dentist_id)
            ->get();

        $arr_profiles_final = [];

        if (count($profiles) > 0) {
            foreach ($profiles as $p => $one_profile) {
                $arr_profiles_final[$p] =  $one_profile;
                $arr_locations = json_decode($one_profile->locations);
                $arr_profiles_final[$p]['locations'] = [];
                if (is_array($arr_locations)) {
                    $arr_profiles_final[$p]['locations'] = $arr_locations;
                }
            }
        }

        return response()->json(['profiles' => $arr_profiles_final], 200);
    }

    public function getProfileInfo($profile_id = 0)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $profile = DentistProfile::select('id', 'profile_name', 'is_active', 'payment_method_id', 'locations')
            ->where('id', $profile_id)
            ->first();
        if (!$profile)
            return response()->json(['errors' => ['profile_not_found']], 400);
        $arr_locations = json_decode($profile->locations);
        if (is_array($arr_locations)) {
            $profile->locations = $arr_locations;
        }
        return response()->json(['profile' => $profile], 200);
    }
    ///////////////////////////////////////////////////////////////////////

    /////////////////////////Payment Method////////////////////////////////
    public function addPaymentMethod(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;

        $validator = Validator::make($request->all(), [
            'cc_name' => 'required',
            'cc_number' => 'required',
            'cc_type' => 'required',
            'cc_exp_date' => 'required',
            'cc_cvv' => 'required'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $input  = $request->all();

        /////Save User////
        $card = new DentistCc();
        $card->dentist_id = $dentist_id;
        $card->cc_name = $input['cc_name'];
        $card->cc_number = $input['cc_number'];
        $card->cc_type = $input['cc_type'];
        $card->cc_exp_date = $input['cc_exp_date'];
        $card->cc_cvv = $input['cc_cvv'];
        $is_saved = $card->save();
        if ($is_saved != true) {
            return response()->json(['errors' => 'could_not_save'], 400);
        }
        //////////////////
        return response()->json(['message' => 'done', 'cc_id' => $card->id], 200);
    }

    //List Dentist CCs
    public function listPaymentMethods()
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;
        $cards = DentistCc::where('dentist_id', $dentist_id)
            ->get();
        return response()->json(['methods' => $cards], 200);
    }

    public function removePaymentMethod($cc_id = 0)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;

        $dentist_cc =  DentistCc::where('id', $cc_id)->first();
        if ($dentist_cc == null) {            //if the method not found
            return response()->json(['errors' => 'method_not_found'], 400);
        } elseif ($dentist_cc->dentist_id != $dentist_id) {        //if the profile not assigned to the current dentist
            return response()->json(['errors' => 'you_not_assign_to_the_method'], 400);
        }

        //Delete the CC
        DentistCc::where('id', $cc_id)
            ->delete();
        return response()->json(['message' => 'done'], 200);
    }

    public function addPaymentCard(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $validator = Validator::make($request->all(), [
            'token_id' => 'required'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        /////saved p_cards
        $arr_p_cards = json_decode($user->p_cards, true);
        $arr_p_cards[] = $request->token_id;
        /////Save User////
        User::where('id', $user->id)
            ->update(
                array(
                    'p_cards' => json_encode($arr_p_cards)
                )
            );
        //////////////////
        return response()->json(['message' => 'done'], 200);
    }

    public function getPaymentCards()
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $arr_p_cards = json_decode($user->p_cards, true);
        return response()->json($arr_p_cards, 200);
    }

    public function removePaymentCard(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $validator = Validator::make($request->all(), [
            'token_id' => 'required'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $arr_p_cards = json_decode($user->p_cards, true);
        if (is_array($arr_p_cards)) {
            if (($key = array_search($request->token_id, $arr_p_cards)) !== false) {
                unset($arr_p_cards[$key]);
            }
            $arr_p_cards = array_values($arr_p_cards);

            /////Save User////
            User::where('id', $user->id)
                ->update(
                    array(
                        'p_cards' => json_encode($arr_p_cards)
                    )
                );
            //////////////////

        }
        return response()->json(['message' => 'done'], 200);
    }
    ///////////////////////////////////////////////////////////////////////

    ///////////////////////////Orders//////////////////////////////////////
    public function listOrders(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;
        $profile_id = $request->profile_id;

        $keyword = $request->keyword;

        $statuses = $request->statuses;
        $labs = $request->labs;

        $arr_statuses = $statuses ? explode(',', $statuses) : [];
        $arr_labs = $labs ? json_decode($labs, true) : [];

        $orders = [];

        $query = Order::select(
            'orders.id',
            'orders.order_nu',
            'orders.profile_id',
            DB::raw("CONCAT(patient_f_name , ' ' , patient_l_name) AS patient_name"),
            'labs.name AS lab_name',
            'statuses.status AS status',
            'orders.due_date',
            'orders.created_at AS order_date'
        );
        $query->where('orders.dentist_id', $dentist_id);
        $query->where('orders.profile_id', $profile_id);
        $query->where('orders.status_id', '>=', 2);    //paid and more
        //$query->where('orders.status_id', '<', 9);    //not refunded

        if (!empty($arr_statuses) || !empty($arr_labs)) {
            if (!empty($arr_statuses))
                $query->whereIn('orders.status_id', $arr_statuses);

            if (!empty($arr_labs))
                $query->whereIn('orders.lab_id', $arr_labs);
        }

        if ($keyword) {
            $query->where(function ($query) use ($keyword) {
                $query->where('orders.order_nu', $keyword)
                    ->orWhere('patient_id', $keyword)
                    ->orWhere(DB::raw('CONCAT_WS(" ", patient_f_name, patient_l_name)'), 'like', '%' . $keyword . '%')
                    ->orWhere('statuses.status', 'like', '%' . $keyword . '%');
            });
        }

        $query->join('statuses', 'statuses.id', '=', 'orders.status_id');
        $query->join('labs', 'labs.id', '=', 'orders.lab_id');
        $query->orderBy('orders.created_at', 'DESC');
        $orders = $query->get();

        return response()->json(['orders' => $orders], 200);
    }

    public function orderDetails($order_id = 0)
    {
        $user = auth()->user();
        //check if the user is Dent
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;

        //////Gen PDFs if no found//////

        ///Details File
        if (!file_exists(public_path('uploads/orders') . '/' . $order_id . '/order_info_' . $order_id . '.pdf')) {
            $this->genOrderDetailsPDF($order_id);
        }
        /////////

        ///Invoice File
        if (!file_exists(public_path('uploads/orders') . '/' . $order_id . '/order_invoice_' . $order_id . '.pdf')) {
            $this->genOrderInvoicePDF($order_id);
        }
        /////////

        ///////////////////////////////

        $query = Order::select(
            'orders.order_nu',
            DB::raw("CONCAT(patient_f_name , ' ' , patient_l_name) AS patient_name"),
            'orders.patient_id AS patient_nu',
            'statuses.status AS status',
            'orders.due_date',
            'orders.lab_id',
            'orders.delivery_lat_lng',
            'orders.delivery_address',
            'orders.profile_id',
            'orders.technician_id',
            'labs.name AS lab_name',
            'labs.lat_lng AS lab_lat_lng',
            'labs.address AS lab_location',
            'lab_user.mobile AS lab_mobile',
            'orders.rejection_reason AS rejected_reason',
            // 'technicians.full_name AS technician_name',
            DB::raw("CONCAT('Pick up') AS delivery_method"),
            DB::raw("labs.address AS delivery_location"),
            DB::raw('DATE_FORMAT(orders.created_at, "%Y-%m-%d") AS invoice_date'),
            DB::raw('DATE_FORMAT(orders.created_at, "%Y-%m-%d") AS submission_date'),
            'orders.total_amount AS est_invoice',
            // DB::raw("CONCAT('" . url('/pdfs') . "/order_details.pdf') AS order_details_url"),
            DB::raw("CONCAT('" . url('/uploads/orders') . "/',orders.id,'/order_info_',orders.id,'.pdf') AS order_details_url"),
            // DB::raw("CONCAT('" . url('/pdfs') . "/invoice.pdf') AS invoice_url")
            DB::raw("CONCAT('" . url('/uploads/orders') . "/',orders.id,'/order_invoice_',orders.id,'.pdf') AS invoice_url")
        );

        $query->where('orders.id', $order_id);
        $query->where('orders.dentist_id', $dentist_id);

        $query->join('statuses', 'statuses.id', '=', 'orders.status_id');
        $query->join('labs', 'labs.id', '=', 'orders.lab_id');
        // $query->join('technicians', 'technicians.id', '=', 'orders.technician_id');
        $query->join('users AS lab_user', 'lab_user.id', '=', 'labs.user_id');
        $query->orderBy('orders.created_at', 'DESC');
        $order = $query->first();

        if (empty($order))
            return response()->json(['errors' => ['order_not_found']], 400);

        $order->is_rejected =  $order->rejected_reason != null ? true : false;


        // $order->delivery_method = 'Pick up';
        // $order->delivery_location = $order->lab_location;
        if ($order->delivery_lat_lng != null) {     //have delivery
            $order->delivery_method = 'Drop-off and pickup by the Lab';
            if ($order->delivery_address === null) {            //if the delivery_address not found
                $delivery_address = $this->getAddressToCoordinates($order->delivery_lat_lng);
                Order::where('id', $order_id)
                    ->update(
                        array(
                            'delivery_address' => $delivery_address
                        )
                    );

                $order->delivery_location = $delivery_address;
            } else {
                $order->delivery_location = $order->delivery_address;
            }
        } else {
            $order->delivery_method = 'Drop-off and pickup by the Dentist';
            $order->delivery_method = 'Drop-off and pickup by the Dentist';
        }

        $order->technician_name = '';
        if ($order->technician_id > 0) {
            $tech = Technician::where('id', $order->technician_id)
                ->get()->first();
            if (!empty($tech)) {
                $order->technician_name = $tech->full_name;
            }
        }

        return response()->json(['order' => $order], 200);
    }

    public function approveOrder(Request $request)
    {
        $user = auth()->user();
        //check if the user is Dent
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;
        $order = Order::where('id', $request->order_id)
            ->where('dentist_id', $dentist_id)
            ->first();

        if (empty($order)) {
            return response()->json(['errors' => ['order_not_found']], 400);
        }

        if ($order->status_id != 6) {
            return response()->json(['errors' => ['can_not_approve_order']], 400);
        }

        Order::where('id', $request->order_id)
            ->update(
                array(
                    'status_id' => 7
                )
            );

        ///Save Log///
        OrderLog::create(['user_id' => $user->id, 'order_id' => $request->order_id, 'status_id' => 7]);
        /////

        ////////Create the invoice//////////////////////////////////
        $invoice_rec = LabInvoice::where('order_id', $request->order_id)
            ->where('lab_id', $order->lab_id)
            ->first();

        $loc_fees = $order->total_amount * ($order->lab->commission / 100);
        if (empty($invoice_rec)) {            //create new invoice
            $labInvoice = new LabInvoice();
            $labInvoice->lab_id = $order->lab_id;
            $labInvoice->order_id = $request->order_id;
            $labInvoice->invoice_status_id = 1;         //unpaid
            $labInvoice->total_amount = $order->total_amount;
            $labInvoice->loc_fees = $loc_fees;
            $labInvoice->net_amount = ($order->total_amount - $loc_fees);
            $labInvoice->save();
        } else {          //update the existing invoice
            LabInvoice::where('id', $invoice_rec->id)
                ->update(
                    array(
                        'total_amount' => $order->total_amount,
                        'loc_fees' => $loc_fees,
                        'net_amount' => ($order->total_amount - $loc_fees),
                    )
                );
        }
        //////////////////////////////////////////////////


        if ($order->technician_id > 0) {            //if assigned to tech
            /////////Send Push Notification to (Tech) /////////////////
            $target_tokens = [$order->technician->user->push_token];
            $device_type = $order->technician->user->device_type;
            $notification_title = "Order #" . $order->order_nu . " Approved";
            $notification_body = "Order #" . $order->order_nu . " Approved";
            $data = ['id' => $request->order_id, 'order_number' => $order->order_nu, 'status' => 'approve'];
            $notification_res = FcmHelper::sendNotification($target_tokens, $device_type, $notification_title, $notification_body, $data);
            //////////////////////////////////////////////////
        }
        return response()->json(['message' => 'done'], 200);
    }

    public function rejectOrder(Request $request)
    {
        $user = auth()->user();
        //check if the user is Dent
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dentist_id = $user->dentist->id;
        $order = Order::where('id', $request->order_id)
            ->where('dentist_id', $dentist_id)
            ->first();

        if (empty($order)) {
            return response()->json(['errors' => ['order_not_found']], 400);
        }

        if ($order->status_id != 6) {
            return response()->json(['errors' => ['can_not_approve_order']], 400);
        }

        $rejection_reason = $request->rejection_reason;

        Order::where('id', $request->order_id)
            ->update(
                array(
                    'status_id' => 4,
                    'rejection_reason' => $rejection_reason
                )
            );

        ///Save Log///
        OrderLog::create(['user_id' => $user->id, 'order_id' => $request->order_id, 'status_id' => 8, 'extra_info' => $rejection_reason]);
        /////

        if ($order->technician_id > 0) {            //if assigned to tech
            /////////Send Push Notification to (Tech) /////////////////
            $target_tokens = [$order->technician->user->push_token];
            $device_type = $order->technician->user->device_type;
            $notification_title = "Order #" . $order->order_nu . " Rejected";
            $notification_body = "Order #" . $order->order_nu . " Rejected";
            $data = ['id' => $request->order_id, 'order_number' => $order->order_nu, 'status' => 'reject'];
            $notification_res = FcmHelper::sendNotification($target_tokens, $device_type, $notification_title, $notification_body, $data);
            //////////////////////////////////////////////////
        }
        ///send email///
        $msg  = "
        (order number : " . $order->order_nu . ")
        <br />
        (doctor’s name : " . $order->dentist->first_name . " " . $order->dentist->last_name . ")
        <br />
        " . $rejection_reason . "
        <br /> <br />
        This message was automatically generated by the system, you cannot reply to this email ... 
        <br />
        for further communication please contact info@labonclick.com";
        $data = [
            'title' => 'Order rejected !',
            'content' => $msg
        ];
        Mail::send(['html' => 'emails.main'], $data, function ($message)  use ($order) {
            $message->subject('Order rejected !');
            $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
            $message->to($order->lab->user->email);
        });
        ////////////////////////////

        return response()->json(['message' => 'done'], 200);
    }

    public function chatNotifi(Request $request)
    {
        $user = auth()->user();
        //check if the user is Dent
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $tech = Technician::where('id', $request->tech_id)->first();
        /////////Send Push Notification to (Tech) /////////////////
        $target_tokens = [$tech->user->push_token];
        $device_type = $tech->user->device_type;
        $notification_title = 'رساله جديده';
        $notification_body = $user->dentist->full_name . ' ... ' . $request->message;
        $data = ['channel_id' => $request->channel_id, 'message' => $user->dentist->full_name . ' ... ' . $request->message, 'status' => 'newChat'];
        $notification_res = FcmHelper::sendNotification($target_tokens, $device_type, $notification_title, $notification_body, $data);
        $notification_res['tokn'] = $tech->user->push_token;
        //////////////////////////////////////////////////
        // return response()->json($notification_res, 200);
        return response()->json(['message' => 'done'], 200);
    }

    public function chatAttachment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'attachment' => 'required'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        if ($request->has('attachment')) {
            $chat_path = 'uploads/chats/';

            $fileName = time() . '_' . mt_rand(10, 999) . '.' . $request->attachment->getClientOriginalExtension();
            $request->attachment->move(public_path($chat_path), $fileName);

            return response()->json(['message' => 'done', 'file_url' => url($chat_path . $fileName)], 200);
        }
    }

    ///////////////////////////////////////////////////////////////////////

    public function listStatuses()
    {
        $arr_statuses = [];
        $statuses = Status::get();
        if (!empty($statuses)) {
            foreach ($statuses as $status) {
                if (in_array($status->id, [1, 8])) continue;
                if ($status->id == 2) $status->status = 'Recived By Lab';
                $arr_statuses[] = $status;
            }
        }
        return response()->json(['statuses' => $arr_statuses], 200);
    }

    public function listLabs()
    {
        $labs = Lab::select('id', 'name')
            ->get();
        return response()->json(['labs' => $labs], 200);
    }

    public function listServicesOptions()
    {
        $services = ServiceOption::select('id', 'full_name AS service_option')
            ->get();
        return response()->json(['services' => $services], 200);
    }

    ////////////////////////////////Reports////////////////////////////////
    public function mainReports(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $validator = Validator::make($request->all(), [
            'profile_id' => 'required'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $arr_report = [];
        $dentist_id = $user->dentist->id;
        $profile_id = $request->profile_id;
        $filter_date_json = $request->date;
        $filter_labs_json = $request->labs;

        $arr_filter_dates = json_decode($filter_date_json, true);
        $arr_filter_labs = json_decode($filter_labs_json, true);

        if (!DentistProfile::where('id', $profile_id)->exists())
            return response()->json(['errors' => ['profile_not_found']], 400);

        $filter_date_from = $filter_date_to = '';
        if (!empty($arr_filter_dates)) {
            // $filter_date_from = date($arr_dates[0]);
            // $filter_date_to = date('Y-m-d', strtotime('+1 day', strtotime($arr_dates[1])));
            $filter_date_from =  date('Y-m-d 00:00:00', strtotime($arr_filter_dates['from']));
            $filter_date_to = date('Y-m-d 23:59:59', strtotime($arr_filter_dates['to']));
        }

        $query = Order::select(
            'orders.id',
            'orders.lab_id',
            'orders.total_amount',
            'labs.name AS lab_name'
        );
        $query->where('orders.status_id', '>=', 2);
        $query->where('orders.status_id', '<', 9);
        $query->where('orders.dentist_id', $dentist_id);
        $query->where('orders.profile_id', $profile_id);
        $query->where('orders.total_amount', '>', 0);

        if (!empty($arr_filter_dates)) {
            // $query->where('orders.created_at', '>=', $filter_date_from);
            // $query->where('orders.created_at', '<=', $filter_date_to);
            $query->whereBetween('orders.created_at', [$filter_date_from, $filter_date_to]);
        }
        if (!empty($arr_filter_labs)) {
            $query->whereIn('lab_id', $arr_filter_labs);
        }

        $query->join('labs', 'labs.id', '=', 'orders.lab_id');
        // $query->orderBy('orders.created_at', 'DESC');

        $orders = $query->get();
        $arr_report['total_orders'] = $query->count();
        $arr_report['total_amount'] = strval(round($query->sum('total_amount'), 2));
        $arr_report['top_order'] = "";
        $arr_report['top_lab'] = "";

        ////collect orders ids for the dentist
        $orders_ids = [];
        if (!empty($orders)) {
            foreach ($orders as $order) {
                $orders_ids[] = $order->id;
            }
        }
        ////////////////////////

        $arr_report['labs'] = $this->collectLabsForMainReport($orders_ids, $filter_date_from, $filter_date_to, $arr_filter_labs);
        if (!empty($arr_report['labs'])) {
            $arr_report['top_lab'] = $arr_report['labs'][0]['name'];       //set the top lab if found
            $arr_report['top_order'] = $this->getTopOptionForMainReport($orders_ids);       //set the top order
        }

        return response()->json($arr_report, 200);
    }

    public function labReport(Request $request)
    {
        $user = auth()->user();
        //check if the user is dentist
        if ($user->u_type != 'dent')
            return response()->json(['errors' => ['invaild_token']], 400);

        $validator = Validator::make($request->all(), [
            'profile_id' => 'required',
            'lab_id' => 'required'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $dentist_id = $user->dentist->id;
        $profile_id = $request->profile_id;
        $lab_id = $request->lab_id;
        $filter_options_json = $request->options;
        $arr_filter_options = json_decode($filter_options_json, true);

        if (!DentistProfile::where('id', $profile_id)->exists())
            return response()->json(['errors' => ['profile_not_found']], 400);

        if (!Lab::where('id', $lab_id)->exists())
            return response()->json(['errors' => ['lab_not_found']], 400);

        $lab_info = Lab::select('id', 'name')->where('id', $lab_id)->first();

        ///init main query////
        $q_order = Order::where('lab_id', $lab_id);
        $q_order->where('status_id', '>=', 2);
        $q_order->where('status_id', '<', 9);
        $q_order->where('dentist_id', $dentist_id);
        $q_order->where('profile_id', $profile_id);
        $q_order->where('orders.total_amount', '>', 0);
        if (!empty($arr_filter_options)) {
            $arr_all_orders_ids = $this->getFilteredOrdersByOptions($arr_filter_options, $dentist_id, $profile_id, $lab_id);
            $q_order->whereIn('id', $arr_all_orders_ids);
        }
        /////////

        $lab_orders = $q_order->get();

        $lab['lab_id'] = $lab_id;
        $lab['name'] = $lab_info->name;
        $lab['total_orders'] = $lab_orders->count();
        $lab['total_amount'] = strval(round($lab_orders->sum('total_amount'), 2));
        $lab['top_order'] = "";
        $lab['options'] = [];

        $lab_orders_ids = [];
        if (!empty($lab_orders)) {
            foreach ($lab_orders as $lab_order) {
                $lab_orders_ids[] = $lab_order->id;
            }
        }

        $lab['options'] = $this->getOptionsForOrders($lab_orders_ids, $arr_filter_options);

        ////Sum the total amount///
        // if (!empty($lab['options'])) {
        //     $lab['total_amount'] = 0;
        //     foreach ($lab['options'] as $opt) {
        //         $lab['total_amount'] = $lab['total_amount'] + $opt['total_amount'];
        //     }
        // }
        ///////////////////////////

        $lab['top_order'] = $this->getTopOptionForOrders($lab_orders_ids, $arr_filter_options);       //set the top order


        // print_r($arr_lab_options);
        // exit;

        return response()->json($lab, 200);
    }
    private function getFilteredOrdersByOptions($options_ids)
    {
        $lab_all_orders = Order::select('id')->where('orders.total_amount', '>', 0)->get();

        $arr_orders_ids = [];
        if (!empty($lab_all_orders)) {
            foreach ($lab_all_orders as $order) {
                $order_options = $this->getOrderOptions($order->id);

                if (empty($order_options)) continue;
                foreach ($order_options as $order_option) {
                    if (in_array($order_option['id'], $options_ids)) {         //if found this option in the filtered options
                        if (!in_array($order->id, $arr_orders_ids)) {
                            $arr_orders_ids[] = $order->id;
                        }
                    }
                }
            }
        }
        return $arr_orders_ids;
    }

    private function collectLabsForMainReport($orders_ids, $filter_date_from = '', $filter_date_to = '', $arr_filter_labs = [])
    {
        if (!empty($orders_ids)) {
            $arr_labs = [];
            $arr_labs_sorted = [];
            foreach ($orders_ids as $order_id) {
                $query = Order::select(
                    'orders.*',
                    'labs.name AS lab_name'
                );
                $query->where('orders.id', $order_id);
                $query->where('orders.status_id', '>=', 2);
                $query->join('labs', 'labs.id', '=', 'orders.lab_id');
                $order_info = $query->get()->first();

                /////
                if (array_key_exists($order_info->lab_id, $arr_labs)) continue;
                ////

                ///init main query////
                $q_order = Order::where('lab_id', $order_info->lab_id);
                $q_order->where('status_id', '>=', 2);
                $q_order->where('status_id', '<', 9);
                $q_order->where('dentist_id', $order_info->dentist_id);
                $q_order->where('profile_id', $order_info->profile_id);
                $q_order->where('orders.total_amount', '>', 0);

                if ($filter_date_from != '') {
                    $q_order->where('orders.created_at', '>=', $filter_date_from);
                    $q_order->where('orders.created_at', '<=', $filter_date_to);
                }
                if (!empty($arr_filter_labs)) {
                    $q_order->whereIn('lab_id', $arr_filter_labs);
                }
                /////////

                $arr_labs[$order_info->lab_id]['id'] = $order_info->lab_id;
                $arr_labs[$order_info->lab_id]['name'] = $order_info->lab_name;
                $arr_labs[$order_info->lab_id]['total_orders'] = $q_order->count();
                $arr_labs[$order_info->lab_id]['total_amount'] = strval(round($q_order->sum('total_amount'), 2));

                //////Labs////
                $lab_orders = $q_order->where('lab_id', $order_info->lab_id)->get();

                $lab_orders_ids = [];
                if (!empty($lab_orders)) {
                    foreach ($lab_orders as $lab_order) {
                        $lab_orders_ids[] = $lab_order->id;
                    }
                }

                $arr_labs[$order_info->lab_id]['top_order'] = $this->getTopOptionForOrders($lab_orders_ids);       //set the top order
                //////////////////


                $arr_labs_totOrders[$order_info->lab_id] = $query->count();
            }

            //sort the labs by the orders count, and build the final labs array
            if (!empty($arr_labs_totOrders)) {
                arsort($arr_labs_totOrders);
                foreach ($arr_labs_totOrders as $lab_id => $tot_orders) {
                    $arr_labs_sorted[] = $arr_labs[$lab_id];
                }
            }
            return $arr_labs_sorted;
        }
        return [];
    }

    private function getTopOptionForMainReport($orders_ids)
    {
        $arr_options_counts = [];
        $arr_all_options_names = [];
        foreach ($orders_ids as $order_id) {
            $arr_orders_options = $this->getOrderOptions($order_id);
            if (!empty($arr_orders_options)) {
                foreach ($arr_orders_options as $options) {
                    $arr_all_options_names[$options['id']] =  $options['name'];
                    $arr_options_counts[$options['id']] = array_key_exists($options['id'], $arr_options_counts) ?  $arr_options_counts[$options['id']] + 1 : 1;
                }
            }
        }
        // print_r($arr_options_counts);
        // exit;
        $highest_option_id = array_search(max($arr_options_counts), $arr_options_counts);
        return $arr_all_options_names[$highest_option_id];
    }

    private function getOptionsForOrders($orders_ids = [], $arr_filter_options = array())
    {
        $arr_options = [];
        $arr_options_counts = [];

        foreach ($orders_ids as $order_id) {
            $arr_orders_options = $this->getOrderOptions($order_id);
            if (!empty($arr_orders_options)) {
                foreach ($arr_orders_options as $option) {
                    if (!empty($arr_filter_options)) {
                        if (!in_array($option['id'], $arr_filter_options)) {
                            continue;
                        }
                    }
                    $arr_options[$option['id']]['id'] =  $option['id'];
                    $arr_options[$option['id']]['name'] =  $option['name'];
                    if (strval(array_key_exists('total_orders', $arr_options[$option['id']]))) {
                        $arr_options[$option['id']]['total_orders'] = strval($arr_options[$option['id']]['total_orders'] + 1);
                        $arr_options[$option['id']]['total_amount'] = strval($arr_options[$option['id']]['total_amount'] + $option['price']);
                    } else {
                        $arr_options[$option['id']]['total_orders'] = strval(1);
                        $arr_options[$option['id']]['total_amount'] = strval($option['price']);
                    }
                    $arr_options_counts[$option['id']] = array_key_exists($option['id'], $arr_options_counts) ?  $arr_options_counts[$option['id']] + 1 : 1;
                }
            }
        }

        arsort($arr_options_counts);            //sort orders desc

        $arr_final_options = [];
        if (!empty($arr_options)) {
            foreach ($arr_options_counts as $option_id => $option_count) {
                $arr_final_options[] = $arr_options[$option_id];
            }
        }
        return $arr_final_options;
    }

    private function getTopOptionForOrders($orders_ids, $arr_filter_options = array())
    {
        $arr_options_counts = [];
        $arr_all_options_names = [];
        foreach ($orders_ids as $order_id) {
            $arr_orders_options = $this->getOrderOptions($order_id);
            if (!empty($arr_orders_options)) {
                foreach ($arr_orders_options as $options) {
                    if (!empty($arr_filter_options)) {
                        if (!in_array($options['id'], $arr_filter_options)) {
                            continue;
                        }
                    }
                    $arr_all_options_names[$options['id']] =  $options['name'];
                    $arr_options_counts[$options['id']] = array_key_exists($options['id'], $arr_options_counts) ?  $arr_options_counts[$options['id']] + 1 : 1;
                }
            }
        }
        $highest_option_id = (count($arr_options_counts) > 0) ? array_search(max($arr_options_counts), $arr_options_counts) : 0;

        return ($highest_option_id > 0) ? $arr_all_options_names[$highest_option_id] : "";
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
                                    if (!empty($arr_options_prices)) {
                                        foreach ($arr_options_prices as $opt) {
                                            if ($opt['id'] == $option) {
                                                $price = $opt['price'];
                                                break;
                                            }
                                        }

                                        $arr_options[] = [
                                            'id' => $option,
                                            'name' => ServiceOption::where('id', $option)->first()->full_name,
                                            'price' =>  $price
                                        ];
                                    }
                                }
                            }
                            if ($cat == 2) {      //WaxUp
                                if (!empty($arr_options_prices)) {
                                    foreach ($arr_options_prices as $opt) {
                                        if ($opt['id'] == 3) {
                                            $price = $opt['price'];
                                            break;
                                        }
                                    }

                                    $arr_options[] = [
                                        'id' => "3",
                                        'name' => ServiceOption::where('id', 3)->first()->full_name,
                                        'price' =>  $price
                                    ];
                                }
                            }
                        }
                    }
                } elseif ($order_service->service_id == 2) {    //Crown 
                    //{"teeth":{"21":{"crown_restoration_option":"4","crown_material_option":"14","crown_shade_color_value":"333","crown_margin_design_option":"All Porcelain Shoulder 360"}}}
                    if (!empty($arr_categories_options)) {
                        if (array_key_exists('teeth', $arr_categories_options)) {
                            foreach ($arr_categories_options['teeth'] as $options) {
                                if (!empty($arr_options_prices)) {
                                    foreach ($arr_options_prices as $opt) {
                                        if ($opt['id'] == $options['crown_material_option']) {
                                            $price = $opt['price'];
                                            break;
                                        }
                                    }

                                    $arr_options[] = [
                                        'id' => $options['crown_material_option'],
                                        'name' => ServiceOption::where('id', $options['crown_material_option'])->first()->full_name,
                                        'price' =>  $price
                                    ];
                                }
                            }
                        }
                    }
                } elseif ($order_service->service_id == 3) {    //Bridge 
                    //{"teeth":{"11":{"pontic":"off","bridge_restoration_option":"10","bridge_material_option":"44","bridge_shade_color_value":"r33","bridge_margin_design_option":"Facial porcelain shoulder 180"},"21":{"pontic":"off","bridge_restoration_option":"10","bridge_margin_design_option":"Conical Pontic","bridge_material_option":"56","bridge_shade_color_value":"355"},"22":{"pontic":"off","bridge_restoration_option":"10","bridge_margin_design_option":"Metal or Zirconia lingual","bridge_material_option":"50","bridge_shade_color_value":"55"}}}
                    if (!empty($arr_categories_options)) {
                        if (array_key_exists('teeth', $arr_categories_options)) {
                            foreach ($arr_categories_options['teeth'] as $options) {
                                if (!empty($arr_options_prices)) {
                                    foreach ($arr_options_prices as $opt) {
                                        if ($opt['id'] == $options['bridge_material_option']) {
                                            $price = $opt['price'];
                                            break;
                                        }
                                    }

                                    $arr_options[] = [
                                        'id' => $options['bridge_material_option'],
                                        'name' => ServiceOption::where('id', $options['bridge_material_option'])->first()->full_name,
                                        'price' =>  $price
                                    ];
                                }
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
                                        if (!empty($arr_options_prices)) {
                                            foreach ($arr_options_prices as $opt) {
                                                if ($opt['id'] == $option) {
                                                    $price = $opt['price'];
                                                    break;
                                                }
                                            }

                                            $arr_options[] = [
                                                'id' => $option,
                                                'name' => ServiceOption::where('id', $option)->first()->full_name,
                                                'price' =>  $price
                                            ];
                                        }
                                    }
                                }
                            } else {
                                if (!empty($options)) {
                                    if (array_key_exists('denture_partial_base_material_option', $options)) {
                                        if (!empty($arr_options_prices)) {
                                            foreach ($arr_options_prices as $opt) {
                                                if ($opt['id'] == $options['denture_partial_base_material_option']) {
                                                    $price = $opt['price'];
                                                    break;
                                                }
                                            }

                                            $arr_options[] = [
                                                'id' => $options['denture_partial_base_material_option'],
                                                'name' => ServiceOption::where('id', $options['denture_partial_base_material_option'])->first()->full_name,
                                                'price' =>  $price
                                            ];
                                        }
                                    }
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
                                    if (!empty($arr_options_prices)) {
                                        foreach ($arr_options_prices as $opt) {
                                            if ($opt['id'] == $option) {
                                                $price = $opt['price'];
                                                break;
                                            }
                                        }

                                        $arr_options[] = [
                                            'id' => $option,
                                            'name' => ServiceOption::where('id', $option)->first()->full_name,
                                            'price' =>  $price
                                        ];
                                    }
                                }
                            }
                        } elseif ($cat == 'Night Guard') {
                            if (array_key_exists('option', $options)) {
                                foreach ($options['option'] as $option) {
                                    if (!empty($arr_options_prices)) {
                                        foreach ($arr_options_prices as $opt) {
                                            if ($opt['id'] == $option) {
                                                $price = $opt['price'];
                                                break;
                                            }
                                        }

                                        $arr_options[] = [
                                            'id' => $option,
                                            'name' => ServiceOption::where('id', $option)->first()->full_name,
                                            'price' =>  $price
                                        ];
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        return $arr_options;
    }


    public function setOptionsPrices()
    {
        $arr_orders = Order::select('id', 'lab_id')
            ->where('total_amount', '>', 0)
            ->get();

        if (!empty($arr_orders)) {
            foreach ($arr_orders as $order) {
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
            }
        }
        return response()->json('done', 200);
    }
    ///////////////////////////////////////////////////////////////////////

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


    ///////////CRONS??????

    function ApproveExpOrdersCRON()
    {
        $arr_all_exp_delivered = Order::where('status_id', 6)
            ->where('updated_at', '<', Carbon::now()->subDays(21)->toDateTimeString())
            ->get();

        if (!empty($arr_all_exp_delivered)) {
            foreach ($arr_all_exp_delivered as $order) {
                Order::where('id', $order->id)
                    ->update(
                        array(
                            'status_id' => 7
                        )
                    );

                //Save Log///
                OrderLog::create(['user_id' => 0, 'order_id' => $order->id, 'status_id' => 7]);
                ///

                ////////Create the invoice//////////////////////////////////
                $invoice_rec = LabInvoice::where('order_id', $order->id)
                    ->where('lab_id', $order->lab_id)
                    ->first();

                $loc_fees = $order->total_amount * ($order->lab->commission / 100);
                
                if (empty($invoice_rec)) {            //create new invoice
                    $labInvoice = new LabInvoice();
                    $labInvoice->lab_id = $order->lab_id;
                    $labInvoice->order_id = $order->id;
                    $labInvoice->invoice_status_id = 1;         //unpaid
                    $labInvoice->total_amount = $order->total_amount;
                    $labInvoice->loc_fees = $loc_fees;
                    $labInvoice->net_amount = ($order->total_amount - $loc_fees);
                    $labInvoice->save();
                } else {          //update the existing invoice
                    LabInvoice::where('id', $invoice_rec->id)
                        ->update(
                            array(
                                'total_amount' => $order->total_amount,
                                'loc_fees' => $loc_fees,
                                'net_amount' => ($order->total_amount - $loc_fees),
                            )
                        );
                }
                //////////////////////////////////////////////////
            }
        }
        return 'Done' ;
    }
}
