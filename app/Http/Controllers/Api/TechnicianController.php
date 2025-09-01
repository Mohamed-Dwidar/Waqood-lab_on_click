<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
// use App\Http\Controllers\API\BaseController as BaseController;
use App\Helpers\AppHelper;
use App\Helpers\FcmHelper;
use Validator;
use JWTAuth;
use Hash;
// use Mail;
use DB;
use PDF;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Technician;
use App\User;
use App\Order;
use App\Dentist;
use App\Lab;
use App\OrderLog;
use App\Status;
use Illuminate\Support\Facades\Mail;

class TechnicianController
{

    public function __construct(Request $request)
    {
    }

    ///////////////////////////////Auth////////////////////////////////////
    public function signUp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required',
            'email' => 'required|unique:users|email',
            'mobile' => 'required|unique:users',
            'password' => 'required|min:6',
            'push_token' => 'unique:users'
        ]);

        $request['is_suspended'] = 0;

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        $input = $request->all();

        /////Save User////
        $user = new User();
        $user->mobile = $input['mobile'];
        $user->email = $input['email'];
        $user->password = Hash::make($input['password']);
        $user->push_token = $input['push_token'];
        $user->u_type = 'tech';
        $is_saved = $user->save();
        //////////////////

        if ($is_saved == true) {
            /////Save Technician////
            $tech_inputs['full_name'] = $input['full_name'];
            $tech_inputs['user_id'] = $user->id;
            Technician::create($tech_inputs);
            //////////////////

            $token = JWTAuth::fromUser($user);

            return response()->json(compact('token'), 200);
        }

        return response()->json(['message' => 'failed'], 400);
    }

    public function signIn(Request $request)
    {
        $credentials = $request->only('username', 'password');
        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json(['errors' => ['invalid_credentials']], 400);
            }
        } catch (JWTException $e) {
            return response()->json(['errors' => ['could_not_create_token']], 500);
        }
        $user = JWTAuth::user();        //get user info

        //check if the user is technician
        if ($user->u_type != 'tech')
            return response()->json(['errors' => ['invalid_credentials.']], 400);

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
        // $is_password_set = $user->technician->password_set;

        $user_info = $user->toArray();
        $user_info['id'] = $user->technician->id;
        $user_info['full_name'] = $user->technician->full_name;
        $user_info['token'] = $token;
        $user_info['is_password_set'] = $user->technician->password_set;


        return response()->json($user_info, 200);
    }

    public function signOut()
    {
        $user = auth()->user();
        //check if the user is Technician
        if ($user->u_type != 'tech')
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

    public function refreshPushToken(Request $request)
    {
        $user = auth()->user();
        //check if the user is Technician
        if ($user->u_type != 'tech')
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

    public function setPassword(Request $request)
    {
        $user = auth()->user();
        //check if the user is Technician
        if ($user->u_type != 'tech')
            return response()->json(['errors' => ['invaild_token']], 400);

        $validator = Validator::make($request->all(), [
            'password' => 'required|confirmed|min:6'
        ]);

        if ($validator->fails())
            return response()->json(AppHelper::reFormatValidationErr($validator->errors()), 400);

        //Update the password
        User::where('id', $user->id)
            ->update(
                array(
                    'password' => Hash::make($request->password),
                    'vcode' => ''
                )
            );

        //Update the password_set flag for the technician
        Technician::where('user_id', $user->id)
            ->update(
                array(
                    'password_set' => 1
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
            ->where('u_type', 'tech')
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


        //send email to the tech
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
            ->where('u_type', 'tech')
            ->first();

        if (!$user)
            return response()->json(['errors' => ['email_not_true']], 400);

        if ($user->vcode != $request->v_code)            //if the vcode is not matched
            return response()->json(['errors' => ['v_code_not_true']], 400);

        return response()->json(['message' => 'v_code_virifed'], 200);
    }

    public function resetPassword(Request $request)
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
            ->where('u_type', 'tech')
            ->first();

        if (!$user)
            return response()->json(['errors' => ['email_not_true']], 400);

        //Update the password
        User::where('id', $user->id)
            ->update(
                array(
                    'password' => Hash::make($request->password)
                )
            );

        return response()->json(['message' => 'done'], 200);
    }
    ///////////////////////////////////////////////////////////////////////


    ///////////////////////////Orders//////////////////////////////////////
    public function listOrders(Request $request)
    {
        $user = auth()->user();
        //check if the user is Tech
        if ($user->u_type != 'tech')
            return response()->json(['errors' => ['invaild_token']], 400);

        $technician_id = $user->technician->id;

        $keyword = $request->keyword;

        $statuses = $request->statuses;
        $dentists = $request->dentists;

        $arr_statuses = $statuses ? explode(',', $statuses) : [];
        $arr_dentists = $dentists ? explode(',', $dentists) : [];

        $orders = [];

        $query = Order::select(
            'orders.id',
            'orders.order_nu',
            'orders.profile_id',
            DB::raw("CONCAT(patient_f_name , ' ' , patient_l_name) AS patient_name"),
            DB::raw("CONCAT(dentists.first_name , ' ' , dentists.last_name ) AS dentist_name"),
            'statuses.status AS status',
            'orders.due_date',
            'orders.created_at AS order_date',
            DB::raw('DATE_FORMAT(orders.created_at, "%Y-%m-%d") AS order_date')
        );
        $query->where('orders.total_amount', '>', 0);
        $query->where('orders.technician_id', $technician_id);
        // $query->where('orders.status_id', '>=', 3);    //assigned and more
        $query->whereIn('orders.status_id', [3, 4, 5, 6, 7]);    //assigned and more

        if (!empty($arr_statuses) || !empty($arr_labs)) {
            if (!empty($arr_statuses))
                $query->whereIn('orders.status_id', $arr_statuses);

            if (!empty($arr_dentists))
                $query->whereIn('orders.dentist_id', $arr_dentists);
        }


        if ($keyword) {
            $query->where(function ($query) use ($keyword) {
                $query->where('orders.order_nu', $keyword)
                    ->orWhere(DB::raw('CONCAT_WS(" ", dentists.first_name, dentists.last_name)'), 'like', '%' . $keyword . '%')
                    ->orWhere('statuses.status', 'like', '%' . $keyword . '%');
            });
        }

        $query->join('statuses', 'statuses.id', '=', 'orders.status_id');
        $query->join('dentists', 'dentists.id', '=', 'orders.dentist_id');
        $query->orderBy('orders.created_at', 'DESC');
        $orders = $query->get();

        return response()->json(['orders' => $orders], 200);
    }

    public function orderDetails($order_id = 0)
    {
        $user = auth()->user();
        //check if the user is Tech
        if ($user->u_type != 'tech')
            return response()->json(['errors' => ['invaild_token']], 400);

        $technician_id = $user->technician->id;


        //////Gen PDFs if no found//////

        ///Details File
        if (!file_exists(public_path('uploads/orders') . '/' . $order_id . '/order_info_' . $order_id . '.pdf')) {
            $this->genOrderDetailsPDF($order_id);
        }
        /////////

        ///////////////////////////////

        $query = Order::select(
            'orders.order_nu',
            DB::raw("CONCAT(patient_f_name , ' ' , patient_l_name) AS patient_name"),
            'orders.dentist_id',
            'orders.profile_id',
            DB::raw("CONCAT(dentists.first_name , ' ' , dentists.last_name ) AS dentist_name"),
            'dent_user.mobile AS dentist_mobile',
            'statuses.status AS status',
            'orders.lab_id',
            'orders.delivery_lat_lng',
            'orders.delivery_address',
            'labs.name AS lab_name',
            'labs.address AS lab_location',
            DB::raw("CONCAT('Drop-off and Pickup by the dentist') AS delivery_method"),
            DB::raw("labs.address AS delivery_location"),
            'orders.total_amount AS est_invoice',
            'orders.due_date',
            DB::raw('DATE_FORMAT(orders.created_at, "%Y-%m-%d") AS invoice_date'),
            DB::raw('DATE_FORMAT(orders.created_at, "%Y-%m-%d") AS submission_date'),
            DB::raw("CONCAT('" . url('/uploads/orders') . "/',orders.id,'/order_info_',orders.id,'.pdf') AS order_details_url")
        );
        $query->where('orders.id', $order_id);
        $query->where('orders.technician_id', $technician_id);

        $query->join('statuses', 'statuses.id', '=', 'orders.status_id');
        $query->join('dentists', 'dentists.id', '=', 'orders.dentist_id');
        $query->join('labs', 'labs.id', '=', 'orders.lab_id');
        $query->join('users AS dent_user', 'dent_user.id', '=', 'dentists.user_id');
        $query->orderBy('orders.created_at', 'DESC');
        $order = $query->first();

        if (empty($order))
            return response()->json(['errors' => ['order_not_found']], 400);

        // $order->delivery_method = 'Pick up';
        // $order->delivery_location = $order->lab_location;
        if ($order->delivery_lat_lng != null) {     //have delivery
            $order->delivery_method = 'Delivery and pickup by the lab';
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
        }

        return response()->json(['order' => $order], 200);
    }

    public function completeOrder(Request $request)
    {
        $user = auth()->user();
        $technician_id = $user->technician->id;
        //check if the user is Tech
        if ($user->u_type != 'tech')
            return response()->json(['errors' => ['invaild_token']], 400);

        $technician_id = $user->technician->id;

        $order = Order::where('id', $request->order_id)
            ->where('technician_id', $technician_id)
            ->first();

        if (empty($order)) {
            return response()->json(['errors' => ['order_not_found']], 400);
        }

        if ($order->status_id > 4) {
            return response()->json(['errors' => ['can_not_complete_order']], 400);
        }

        Order::where('id', $request->order_id)
            ->where('technician_id', $technician_id)
            ->update(
                array(
                    'status_id' => 5,      //completed
                )
            );

        ///Save Log///
        OrderLog::create(['user_id' => $user->id, 'order_id' => $request->order_id, 'status_id' => 5]);
        /////

        if ($order->dentist_id > 0) {            //if assigned to tech
            /////////Send Push Notification to (Dentist) /////////////////
            $target_tokens = [$order->dentist->user->push_token];
            $device_type = $order->dentist->user->device_type;
            $notification_title = "Order #" . $order->order_nu . " Completed";
            $notification_body = "Order #" . $order->order_nu . " Completed";
            $data = ['id' => $request->order_id, 'order_number' => $order->order_nu, 'status' => 'complete'];
            $notification_res = FcmHelper::sendNotification($target_tokens, $device_type, $notification_title, $notification_body, $data);
            //////////////////////////////////////////////////
        }
        return response()->json(['message' => 'done'], 200);
    }

    public function chatNotifi(Request $request)
    {
        $user = auth()->user();
        //check if the user is Tech
        if ($user->u_type != 'tech')
            return response()->json(['errors' => ['invaild_token']], 400);

        $dent = Dentist::where('id', $request->dent_id)->first();
        /////////Send Push Notification to (Dentist) /////////////////
        $target_tokens = [$dent->user->push_token];
        $device_type = $dent->user->device_type;
        $notification_title = 'رساله جديده';
        $notification_body = $user->technician->full_name . ' ... ' . $request->message;
        $data = ['channel_id' => $request->channel_id, 'message' => $user->technician->full_name . ' ... ' . $request->message, 'status' => 'newChat'];
        $notification_res = FcmHelper::sendNotification($target_tokens, $device_type, $notification_title, $notification_body, $data);
        $notification_res['tokn'] = $dent->user->push_token;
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
                if (in_array($status->id, [1, 2, 8])) continue;
                if ($status->id == 3) $status->status = 'New';
                $arr_statuses[] = $status;
            }
        }
        return response()->json(['statuses' => $arr_statuses], 200);
    }

    public function listDentists()
    {
        $dentists = Dentist::select('id', DB::raw("CONCAT(dentists.first_name , ' ' , dentists.last_name ) AS name"))
            ->get();
        return response()->json(['dentists' => $dentists], 200);
    }

    public function testNotification(Request $request)
    {


        //send email to the tech
        $msg  = "Your Code is : 11111";
        $data = [
            'title' => 'Lab On Click | Test Email',
            'content' => $msg
        ];
        $mail_res = Mail::send('dent.emails.forgot_password', $data, function ($message) {
            $message->subject('Lab On Click | Forgot Password');
            $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
            $message->to('alexpheron@gmail.com');
        });
        ////////////////////////////
        return response()->json($mail_res, 200);

        // $target_tokens = explode('|', $request->push_tokens);        //array of tokens
        // $device_type = ($request->device_type != null) ? $request->device_type : 'all';
        // $notification_title = ($request->title != null) ? $request->title : '';
        // $notification_body = ($request->body != null) ? $request->body : '';
        // $data = ($request->data != null) ? (json_decode($request->data, true)) : [];
        // $notification_res = FcmHelper::sendNotification($target_tokens, $device_type, $notification_title, $notification_body, $data);

        // return response()->json($notification_res, 200);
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
}
