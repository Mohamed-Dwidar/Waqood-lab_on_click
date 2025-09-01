<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use Hash;
use Mail;
use App\User;
use App\Dentist;
use App\DentistStatus;
use Excel;
use App\Helpers\UnifonicHelper;

class DentistsController extends Controller
{
    private $header_title = 'Dentists';

    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function listDentists(Request $request)
    {
        $user = Auth::user();

        /////////
        $sort_val = $request->s;
        $filter_detns = $request->d;
        $filter_status = $request->st;
        $export = $request->export;

        $query = Dentist::select(
            'dentists.*',
            DB::raw("CONCAT(dentists.first_name , ' ' , dentists.last_name ) AS full_name"),
            DB::raw("(SELECT SUM(total_amount) FROM orders WHERE dentist_id=dentists.id AND status_id >=2) AS total_amount")
        );

        if ($filter_status) {
            $query->where('dentists.status_id', $filter_status);
        }

        if ($filter_detns) {
            $query->whereIN('dentists.id', explode(',', $filter_detns));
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

        $dentists = $query->get();
        /////////

        $all_dents = Dentist::select('id', DB::raw("CONCAT(dentists.first_name , ' ' , dentists.last_name ) AS full_name"))
            ->orderBy('full_name', 'asc')
            ->get();


        if ($export != 'yes') {
            $header_title = $this->header_title;
            return view('admin.dentists.dentists_list', compact('header_title', 'dentists', 'all_dents'));
        } else {
            //re-build the data with headers
            $final_dentists[] = [
                'Dentist Name',
                'Email',
                'Phone Number',
                'Number of orders',
                'Amount',
                'Status'
            ];
            foreach ($dentists as $d => $dentist) {
                if ($dentist->status_id == 1) {
                    $status_name = 'active';
                } elseif ($dentist->status_id == 2) {
                    $status_name = 'Suspended';
                } elseif ($dentist->status_id == 3) {
                    $status_name = 'Deleted';
                }
                $inv = [
                    $dentist->first_name . ' ' . $dentist->last_name,
                    $dentist->user->email,
                    $dentist->user->mobile,
                    $dentist->orders->count(),
                    ($dentist->total_amount > 0 ? $dentist->total_amount : 0) . ' SAR',
                    $status_name
                ];
                $final_dentists[] = $inv;
            }
            $final_dentists[] = [];
            $final_dentists[] = [];

            $final_dentists[] = [
                'Activated Dentists',
                ($dentists->where('status_id', 1)->count() >= 1 ? $dentists->where('status_id', 1)->count() : 0) . ' Dentists'
            ];

            $final_dentists[] = [
                'Suspended Dentists',
                ($dentists->where('status_id', 2)->count() >= 1 ? $dentists->where('status_id', 2)->count() : 0) . ' Dentists'
            ];

            $final_dentists[] = [
                'Deleted Dentists',
                ($dentists->where('status_id', 3)->count() >= 1 ? $dentists->where('status_id', 3)->count() : 0) . ' Dentists'
            ];

            $final_dentists[] = [
                'Total Amount',
                $dentists->sum('total_amount') . ' SAR',
            ];

            Excel::create('Dentists', function ($excel) use ($final_dentists, $dentists) {
                $excel->setTitle('Lab On Click Dentists');
                $excel->setCreator('Lab On Click')->setCompany('Lab On Click');
                $excel->setDescription('Lab On Click Dentists');

                // Build the spreadsheet, passing in the payments array
                $excel->sheet('sheet1', function ($sheet) use ($final_dentists) {
                    $sheet->fromArray($final_dentists, null, 'A1', false, false);
                });
                // $excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setSize(14);


                $excel->getActiveSheet()->getStyle('A1:F1')->applyFromArray([
                    'font' => ['bold' => true, 'size' =>  12]
                ]);
                $excel->getActiveSheet()->getStyle('A' . (count($dentists) + 4) . ':A' . (count($dentists) + 6))->applyFromArray([
                    'font' => ['bold' => true, 'size' =>  12]
                ]);
            })->download('xlsx');
            // })->store('xls', public_path('exports'));
        }
    }

    public function add(Request $request)
    {
        if (!empty($request->mobile)) {
            $request['mobile'] = '+966' . $request['mobile'];
        }

        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|unique:users|email',
            'mobile' => 'required|phone|unique:users'
        ]);

        //gen rand password//
        $rand_pass = rand(1000, 10000);
        $request->request->add(['password' => Hash::make($rand_pass)]);
        //////////

        /////Save User////
        $d_user = new User();
        $d_user->email = $request->email;
        $d_user->mobile = $request->mobile;
        $d_user->password = $request->password;
        $d_user->u_type = 'dent';
        $d_user->device_type = 'ios';
        $is_saved = $d_user->save();
        //////////////////

        if ($is_saved == true) {
            /////Save Dentist////
            $dent_inputs['user_id'] = $d_user->id;
            $dent_inputs['first_name'] = $request->first_name;
            $dent_inputs['last_name'] = $request->last_name;
            $dent_inputs['status_id'] = 2;
            Dentist::create($dent_inputs);
            //////////////////

            ///Send SMS to the Tech Mobile////
            // $Recipient = preg_replace('/^\+?/', '00',  $request->mobile);
            // $Body = "Your Account On Lab On Click has been created (Password: " . $rand_pass . " )";
            // UnifonicHelper::sendSMS($Recipient, $Body);
            ///////////////////////////////////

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

            return back()->with('success', 'Dentist Added successfully');
        } else {
            return back()->withErrors(['not_auth' => 'Can not add dentist']);
        }
    }

    public function update(Request $request)
    {
        DB::statement("SET foreign_key_checks=0");

        $user = Auth::user();
        $dent_info = Dentist::where('id', $request->id)->get()->first();

        if (!empty($request->mobile)) {
            $request['mobile'] = '+966' . $request['mobile'];
        }

        //create the order record with the main data
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email,' . $dent_info->user_id,
            'mobile' => 'required|phone|unique:users,mobile,' . $dent_info->user_id
        ]);

        User::where('id', $dent_info->user_id)
            ->update(
                array('mobile' => $request->mobile, 'email' => $request->email)
            );
        //////////////////

        /////Update Dent////
        Dentist::where('id', $dent_info->id)
            ->update(
                array('first_name' => $request->first_name, 'last_name' => $request->last_name)
            );
        //////////////////

        ///Send SMS to the Tech Mobile////
        // $Recipient = preg_replace('/^\+?/', '00',  $request->mobile);
        // $Body = "Your Account On Lab On Click has been updated (Password: YOUR OLD PASSWORD )";
        // UnifonicHelper::sendSMS($Recipient, $Body);
        ///////////////////////////////////

        return back()->with('success', 'Dentists updated successfully');
    }

    public function updateStatusAjax(Request $request)
    {
        Dentist::where('id', $request->dentID)
            ->update(
                array(
                    'status_id' => $request->statusID
                )
            );

        $status_name = '';
        if ($request->statusID == 1) {
            $status_name = 'Activated';
        } elseif ($request->statusID == 2) {
            $status_name = 'Suspended';
        } elseif ($request->statusID == 3) {
            $status_name = 'Deleted';
        }

        if ($status_name != '') {
            $dent =  Dentist::where('id', $request->dentID)->get()->first();

            /////Send SMS to the Dent Mobile////
            $Recipient = preg_replace('/^\+?/', '00', $dent->user->mobile);
            $Body = "Dear Dr." . $dent->first_name . " " . $dent->last_name . "... Your Account On Lab On Click has been  : " . $status_name;
            UnifonicHelper::sendSMS($Recipient, $Body);
            /////////////////////////////////////

            ///send email///
            $msg  = "
            This message was automatically generated by the system, you cannot reply to this email ... 
            <br />
            for further communication please contact info@labonclick.com";
            $data = [
                'title' => 'Your account has been ' . $status_name,
                'content' => $msg
            ];
            Mail::send(['html' => 'emails.main'], $data, function ($message)  use ($dent, $status_name) {
                $message->subject('Your account has been ' . $status_name);
                $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
                $message->to($dent->user->email);
            });
            ////////////////////////////
        }


        return response()->json(['success' => true]);
    }

    public function updateStatusMultiAjax(Request $request)
    {
        $arr_dents = json_decode($request->dents);

        if ($request->statusID != 3) {        //if not delete
            Dentist::where('status_id', '!=', 3)
                ->whereIN('id', $arr_dents)
                ->update(
                    array(
                        'status_id' => $request->statusID
                    )
                );
        } else {
            Dentist::whereIN('id', $arr_dents)
                ->update(
                    array(
                        'status_id' => $request->statusID
                    )
                );
        }

        $status_name = '';
        if ($request->statusID == 1) {
            $status_name = 'Activated';
        } elseif ($request->statusID == 2) {
            $status_name = 'Suspended';
        } elseif ($request->statusID == 3) {
            $status_name = 'Deleted';
        }

        if ($status_name != '') {
            if (!empty($arr_dents)) {
                foreach ($arr_dents as $dentID) {
                    $dent =  Dentist::where('id', $dentID)->get()->first();

                    /////Send SMS to the Dent Mobile////
                    $Recipient = preg_replace('/^\+?/', '00', $dent->user->mobile);
                    $Body = "Dear Dr." . $dent->first_name . " " . $dent->last_name . "... Your Account On Lab On Click has been  : " . $status_name;
                    UnifonicHelper::sendSMS($Recipient, $Body);
                    /////////////////////////////////////

                    ///send email///
                    $msg  = "
                    This message was automatically generated by the system, you cannot reply to this email ... 
                    <br />
                    for further communication please contact info@labonclick.com";
                    $data = [
                        'title' => 'Your account has been ' . $status_name,
                        'content' => $msg
                    ];
                    Mail::send(['html' => 'emails.main'], $data, function ($message)  use ($dent, $status_name) {
                        $message->subject('Your account has been ' . $status_name);
                        $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
                        $message->to($dent->user->email);
                    });
                    ////////////////////////////
                }
            }
        }
        return response()->json(['success' => true]);
    }
}
