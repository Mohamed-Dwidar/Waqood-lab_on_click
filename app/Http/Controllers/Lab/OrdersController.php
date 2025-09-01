<?php

namespace App\Http\Controllers\Lab;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use Mail;
use PDF;
use App\Order;
use App\Dentist;
use App\Technician;
use App\Helpers\FcmHelper;
use App\Helpers\Twilio;
use App\OrderLog;
use Excel;
use Kreait\Firebase\Factory;

class OrdersController extends Controller
{
    private $header_title = 'Orders';

    public function __construct()
    {
        $this->middleware('auth:lab');
    }

    public function listOrders(Request $request)
    {
        // $arr_messages = Twilio::genChatHistory('ProfileId:140:OrderId:107:TechId:5');
        // print_r($arr_messages);
        // exit;
        $user = Auth::user();
        if ($user->lab->status_id != 1) return redirect('/lab/logout');

        $actv_dents = Order::where('lab_id', $user->lab->id)->pluck('dentist_id')->toArray();
        $actv_dents = array_values(array_unique($actv_dents));


        $dentists = Dentist::select('id', DB::raw("CONCAT(dentists.first_name , ' ' , dentists.last_name ) AS full_name"))
            ->whereIN('id', $actv_dents)
            ->orderBy('full_name', 'asc')
            ->get();

        $technicians = Technician::select('id', 'full_name')
            ->where('lab_id', $user->lab->id)
            ->where('is_suspended', 0)
            ->orderBy('full_name', 'asc')
            ->get();

        /////////
        $sort_val = $request->s;
        $filter_detns = $request->d;
        $filter_date = $request->dt;
        $export = $request->export;

        $query = Order::where('lab_id', $user->lab->id);
        $query->where('status_id', '>=', 2);    //paid and more
        if ($filter_detns) {
            $query->whereIN('dentist_id', explode(',', $filter_detns));
        }

        if ($filter_date) {
            $arr_dates = explode('|', $filter_date);
            $from = date($arr_dates[0]);
            $to = date('Y-m-d', strtotime('+1 day', strtotime($arr_dates[1])));
            $query->whereBetween('created_at', [$from, $to]);
        }

        if ($sort_val) {
            if ($sort_val == 'newset') {
                $query->orderBy('created_at', 'DESC');
            } elseif ($sort_val == 'oldest') {
                $query->orderBy('created_at', 'ASC');
            } elseif ($sort_val == 'highest') {
                $query->orderBy('total_amount', 'DESC');
            } elseif ($sort_val == 'lowest') {
                $query->orderBy('total_amount', 'ASC');
            }
        }

        $orders = $query->get();
        /////////
        if ($export != 'yes') {
            $header_title = $this->header_title;
            return view('lab.orders.orders_list', compact('header_title', 'orders', 'dentists', 'technicians'));
        } else {
            //re-build the data with headers
            $final_labs[] = [
                'Order Nu',
                'Lab Name',
                // 'Dentist Name',
                'Technician Name',
                'Status',
                'Date of submission',
                'Due date',
                'Amount'
            ];
            foreach ($orders as $o => $order) {
                //if ($order->status_id == 9) continue;       //if rejected

                if (in_array($order->status_id, array(1, 2, 3))) {       //Recived By Lab
                    $order_status = 'Recived By Lab';
                } else {
                    $order_status = $order->status->status;
                }

                $technician_full_name = !empty($order->technician) ? $order->technician->full_name : '----';
                $final_labs[] = [
                    $order->order_nu,
                    $order->lab->name,
                    // $order->dentist->first_name . ' ' . $order->dentist->last_name,
                    $technician_full_name,
                    $order_status,
                    date("d-m-Y", strtotime($order->created_at)),
                    date("d-m-Y", strtotime($order->due_date)),
                    ($order->amount > 0 ? $order->amount : 0) . ' SAR'
                ];
            }
            // print_r($final_labs);
            // exit;
            Excel::create('Laboratories', function ($excel) use ($final_labs) {
                $excel->setTitle('Lab On Click Laboratories');
                $excel->setCreator('Lab On Click')->setCompany('Lab On Click');
                $excel->setDescription('Lab On Click Laboratories');

                // Build the spreadsheet, passing in the payments array
                $excel->sheet('sheet1', function ($sheet) use ($final_labs) {
                    $sheet->fromArray($final_labs, null, 'A1', false, false);
                });
                // $excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setSize(14);


                $excel->getActiveSheet()->getStyle('A1:F1')->applyFromArray([
                    'font' => ['bold' => true, 'size' =>  12]
                ]);
            })->download('xlsx');
            // })->store('xls', public_path('exports'));
        }
    }

    public function updateStatusAjax(Request $request)
    {
        $user = Auth::user();

        Order::where('id', $request->orderID)
            ->update(
                array(
                    'status_id' => $request->status
                )
            );

        ///Save Log///
        OrderLog::create(['user_id' => $user->id, 'order_id' => $request->orderID, 'status_id' => $request->status]);
        /////

        $order = Order::where('id', $request->orderID)->first();

        /////////Send Push Notification to (Dent) /////////////////
        if (in_array($order->status_id, [4, 5, 6])) {        //On Process |   Completed  |   Delivered 
            $target_tokens = [$order->dentist->user->push_token];
            $device_type = $order->dentist->user->device_type;
            if ($order->status_id == 4) {          //On Process
                $notification_title = "Order #" . $order->order_nu . " On Process";
                $notification_body = "Order #" . $order->order_nu . " On Process";
                $data = ['id' => $request->orderID, 'status' => 'on_process'];
                $status_name = "On Process";
            } elseif ($order->status_id == 5) {          //Completed
                $notification_title = "Order #" . $order->order_nu . " Completed";
                $notification_body = "Order #" . $order->order_nu . " Completed";
                $data = ['id' => $request->orderID, 'order_number' => $order->order_nu, 'status' => 'completed'];
                $status_name = "Completed";
            } elseif ($order->status_id == 6) {          //Delivered
                $notification_title = "Order #" . $order->order_nu . " Delivered";
                $notification_body = "Order #" . $order->order_nu . " Delivered";
                $data = ['id' => $request->orderID, 'order_number' => $order->order_nu, 'status' => 'delivered'];
                $status_name = "Delivered";
            }
            $notification_res = FcmHelper::sendNotification($target_tokens, $device_type, $notification_title, $notification_body, $data);
        }
        //////////////////////////////////////////////////

        if ($order->status_id == 6) {          //Delivered
            ///send email///
            $msg  = "
            This message was automatically generated by the system, you cannot reply to this email ... 
            <br />
            for further communication please contact info@labonclick.com";
            $data = [
                'title' => 'Please approve this order (' . $order->order_nu . ')',
                'content' => $msg
            ];
            Mail::send(['html' => 'emails.main'], $data, function ($message)  use ($order) {
                $message->subject('Please approve this order (' . $order->order_nu . ')');
                $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
                $message->to($order->dentist->user->email);
            });
            ////////////////////////////
        }
        return response()->json(['success' => true]);
    }

    public function assignTechAjax(Request $request)
    {
        $user = Auth::user();
        Order::where('id', $request->orderID)
            ->update(
                array(
                    'technician_id' => $request->techID,
                    'status_id' => 3,
                )
            );

        $order = Order::where('id', $request->orderID)->first();

        ///Save Log///
        OrderLog::create(['user_id' => $user->id, 'order_id' => $request->orderID, 'status_id' => 3]);      //Assigned To Tech
        /////

        ////Re-Generate PDF////
        $this->genOrderDetailsPDF($request->orderID);
        ////////////////////

        $tech = Technician::where('id', $request->techID)
            ->first();

        /////////Send Push Notification to (Tech) /////////////////
        $target_tokens = [$tech->user->push_token];
        $device_type = $tech->user->device_type;
        $notification_title = "New Order Assigned";
        $notification_body = "Order Number #" . $order->order_nu  . " Assigned to you";
        $data = ['id' => $request->orderID, 'order_number' => $order->order_nu, 'status' => 'assigned'];
        $notification_res = FcmHelper::sendNotification($target_tokens, $device_type, $notification_title, $notification_body, $data);
        //////////////////////////////////////////////////

        return response()->json(['success' => true, 'tech_name' => $tech->full_name]);
    }

    public function updateStatus($order_id, $status_id)
    {
        $user = Auth::user();
        if ($user->lab->status_id != 1) return redirect('/lab/logout');

        Order::where('id', $order_id)
            ->update(
                array(
                    'status_id' => $status_id
                )
            );

        ///Save Log///
        OrderLog::create(['user_id' => $user->id, 'order_id' => $order_id, 'status_id' => $status_id]);
        /////

        $order = Order::where('id', $order_id)->first();

        /////////Send Push Notification to (Dent) /////////////////
        if (in_array($order->status_id, [4, 5, 6])) {        //On Process |   Completed  |   Delivered 
            $target_tokens = [$order->dentist->user->push_token];
            $device_type = $order->dentist->user->device_type;
            if ($order->status_id == 4) {          //On Process
                $notification_title = "Order #" . $order->order_nu . " On Process";
                $notification_body = "Order #" . $order->order_nu . " On Process";
                $data = ['id' => $order_id, 'status' => 'on_process'];
            } elseif ($order->status_id == 5) {          //Completed
                $notification_title = "Order #" . $order->order_nu . " Completed";
                $notification_body = "Order #" . $order->order_nu . " Completed";
                $data = ['id' => $order_id, 'order_number' => $order->order_nu, 'status' => 'completed'];
            } elseif ($order->status_id == 6) {          //Delivered
                $notification_title = "Order #" . $order->order_nu . " Delivered";
                $notification_body = "Order #" . $order->order_nu . " Delivered";
                $data = ['id' => $order_id, 'order_number' => $order->order_nu, 'status' => 'delivered'];
            }
            $notification_res = FcmHelper::sendNotification($target_tokens, $device_type, $notification_title, $notification_body, $data);
        }
        //////////////////////////////////////////////////

        if ($order->status_id == 6) {          //Delivered
            ///send email///
            $msg  = "
            This message was automatically generated by the system, you cannot reply to this email ... 
            <br />
            for further communication please contact info@labonclick.com";
            $data = [
                'title' => 'Please approve this order (' . $order->order_nu . ')',
                'content' => $msg
            ];
            Mail::send(['html' => 'emails.main'], $data, function ($message)  use ($order) {
                $message->subject('Please approve this order (' . $order->order_nu . ')');
                $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
                $message->to($order->dentist->user->email);
            });
            ////////////////////////////
        }

        return back();
    }

    public function getChatHistoryAjax(Request $request)
    {
        $ProfileId = $request->profileID;
        // $OrderId = $request->orderID;
        $TechId = $request->TechID;
        // $DentId = Order::where('id', $request->orderID)->first()->dentist_id;
        $OrderNu = Order::where('id', $request->orderID)->first()->order_nu;
        $arr_messages = [];

        $factory = (new Factory())
            ->withDatabaseUri('https://lab-on-click.firebaseio.com/');
        $database = $factory->createDatabase();
        $channel_id = $OrderNu . '_D' . $ProfileId . '_T' . $TechId;
        // $channel_id = '1065_D1_T3';
        $reference = $database->getReference('Chat/' . $channel_id);
        $snapshot = $reference->getSnapshot();
        if ($snapshot->exists()) {

            $messages = $snapshot->getValue();
            foreach ($messages as $msg) {
                $arr_msg['from'] = $msg['senderId'];
                $arr_msg['from_name'] = $msg['senderName'];
                $arr_msg['body'] = $msg['message'];
                $arr_msg['type'] = $msg['contentType'];
                $arr_msg['media_url'] = $msg['fileUrl'];
                $arr_msg['created_at'] =  date("d-m-Y h:i a", ($msg['created_at']/1000));

                $arr_messages[] = $arr_msg;
            }
        }

        return json_encode($arr_messages);

        // $channel_unique_name = 'ProfileId:' . $ProfileId . ':OrderId:' . 134 . ':TechId:' . $TechId;
        // $arr_messages = Twilio::genChatHistory($channel_unique_name);

        // return json_encode($arr_messages);
    }

    public function readNotifi($order_id)
    {
        $user = Auth::user();
        if ($user->lab->status_id != 1) return redirect('/lab/logout');

        if ($order_id > 0) {
            Order::where('id', $order_id)
                ->where('lab_id', $user->lab->id)
                ->update(
                    array(
                        'lab_notifi' => 0
                    )
                );
        } else {
            Order::where('lab_id', $user->lab->id)
                ->update(
                    array(
                        'lab_notifi' => 0
                    )
                );
        }

        return redirect('/lab/orders');
    }

    private function genOrderDetailsPDF($order_id)
    {
        /////create order folder if not found////
        if (!is_dir(public_path('uploads/orders'))) {     //Create the main Ordes folder if not created before
            mkdir(('uploads/orders'));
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
}
