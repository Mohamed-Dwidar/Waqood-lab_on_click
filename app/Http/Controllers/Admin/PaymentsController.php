<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use Mail;
use App\LabInvoice;
use App\Lab;
use App\Order;
use Illuminate\Support\Carbon;
use Excel;

class PaymentsController extends Controller
{
    private $header_title = 'Payment';

    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function listHistory(Request $request)
    {
        $user = Auth::user();

        $actv_labs = LabInvoice::pluck('lab_id')->toArray();
        $actv_labs = array_values(array_unique($actv_labs));

        $labs = Lab::select('id', 'name')
            ->whereIN('id', $actv_labs)
            ->orderBy('name', 'asc')
            ->get();

        /////////
        $sort_val = $request->s;
        $filter_labs = $request->l;
        $export = $request->export;
        $filter_date = $request->dt;

        $query = LabInvoice::where('invoice_status_id', 2);
        if ($filter_labs) {
            $query->whereIN('lab_id', explode(',', $filter_labs));
        }

        if ($sort_val) {
            if ($sort_val == 'newset') {
                $query->orderBy('pay_date', 'DESC');
            } elseif ($sort_val == 'oldest') {
                $query->orderBy('pay_date', 'ASC');
            } elseif ($sort_val == 'highest') {
                $query->orderBy('net_amount', 'DESC');
            } elseif ($sort_val == 'lowest') {
                $query->orderBy('net_amount', 'ASC');
            }
        } else {
            $query->orderBy('pay_date', 'DESC');
        }

        if ($filter_date) {
            $arr_dates = explode('|', $filter_date);
            $from = date($arr_dates[0]);
            $to = date('Y-m-d', strtotime('+1 day', strtotime($arr_dates[1])));
            $query->whereBetween('pay_date', [$from, $to]);
        }


        $invoices = $query->get();
        /////////

        if ($export != 'yes') {
            $header_title = $this->header_title;
            return view('admin.payments.history_list', compact('header_title', 'invoices', 'labs'));
        } else {
            //re-build the data with headers
            $final_invoices[] = [
                'Lab Name',
                'Invoice Number',
                'Transaction Number',
                'Transaction Date',
                'Paid Amount'
            ];
            foreach ($invoices as $d => $invoice) {
                $inv = [
                    $invoice->lab->name,
                    '#' . $invoice->id,
                    $invoice->transaction_nu,
                    $invoice->pay_date,
                    $invoice->net_amount
                ];
                $final_invoices[] = $inv;
            }
            $final_invoices[] = [];
            $final_invoices[] = [];

            $final_invoices[] = [
                'Invoices',
                $invoices->count() . ' Labs'
            ];

            $final_invoices[] = [
                'Total Amount',
                $invoices->sum('net_amount') . ' SAR',
            ];

            Excel::create('Payments', function ($excel) use ($final_invoices, $invoices) {
                $excel->setTitle('Lab On Click History Payments');
                $excel->setCreator('Lab On Click')->setCompany('Lab On Click');
                $excel->setDescription('Lab On Click History Payments');

                // Build the spreadsheet, passing in the payments array
                $excel->sheet('sheet1', function ($sheet) use ($final_invoices) {
                    $sheet->fromArray($final_invoices, null, 'A1', false, false);
                });
                // $excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setSize(14);


                $excel->getActiveSheet()->getStyle('A1:G1')->applyFromArray([
                    'font' => ['bold' => true, 'size' =>  12]
                ]);
                $excel->getActiveSheet()->getStyle('A' . (count($invoices) + 4) . ':A' . (count($invoices) + 6))->applyFromArray([
                    'font' => ['bold' => true, 'size' =>  12]
                ]);
            })->download('xlsx');
            // })->store('xls', public_path('exports'));
        }
    }

    public function listPayments(Request $request)
    {
        // $this->fillLabInvoiceTbl();
        // exit;
        $user = Auth::user();


        $actv_labs = LabInvoice::pluck('lab_id')->toArray();
        $actv_labs = array_values(array_unique($actv_labs));

        $labs = Lab::select('id', 'name')
            ->whereIN('id', $actv_labs)
            ->orderBy('name', 'asc')
            ->get();

        /////////
        $sort_val = $request->s;
        $filter_labs = $request->l;
        $filter_status = $request->st;
        $export = $request->export;

        $query = LabInvoice::where('invoice_status_id', 1);

        $approved_orders_ids = Order::where('status_id', 7)->pluck('id')->toArray();
        $query->whereIN('order_id', $approved_orders_ids);

        if ($filter_status) {
            $query->where('invoice_status_id', $filter_status);
        }

        if ($filter_labs) {
            $query->whereIN('lab_id', explode(',', $filter_labs));
        }

        // if ($sort_val) {
        //     if ($sort_val == 'newset') {
        //         $query->orderBy('created_at', 'DESC');
        //     } elseif ($sort_val == 'oldest') {
        //         $query->orderBy('created_at', 'ASC');
        //     } elseif ($sort_val == 'highest') {
        //         $query->orderBy('total_amount', 'DESC');
        //     } elseif ($sort_val == 'lowest') {
        //         $query->orderBy('total_amount', 'ASC');
        //     }
        // }

        $invoices = $query->get();


        $labs_invoices = $this->collectMergeLabsInvoices($invoices, $sort_val);
        /////////

        if ($export != 'yes') {
            $header_title = $this->header_title;
            return view('admin.payments.payments_list', compact('header_title', 'invoices', 'labs_invoices', 'labs'));
        } else {
            //re-build the data with headers
            $final_labs_invoices[] = [
                'Lab Name',
                'Outstanding Balance',
                'Last month',
                'Last 60 Days',
                'Last 90 Days',
                'Last 120 Days',
                'Last 180 Days'
            ];
            foreach ($labs_invoices as $d => $lab_invoice) {
                $inv = [
                    $lab_invoice['lab_name'],
                    $lab_invoice['outstanding_balance'] . ' SAR',
                    $lab_invoice['last_month'] . ' SAR',
                    $lab_invoice['last_60_days'] . ' SAR',
                    $lab_invoice['last_90_days'] . ' SAR',
                    $lab_invoice['last_120_days'] . ' SAR',
                    $lab_invoice['last_180_days'] . ' SAR'
                ];
                $final_labs_invoices[] = $inv;
            }
            $final_labs_invoices[] = [];
            $final_labs_invoices[] = [];

            $final_labs_invoices[] = [
                'Laboratories',
                count($labs_invoices) . ' Labs'
            ];

            $final_labs_invoices[] = [
                'Total Amount',
                array_sum(array_column($labs_invoices, 'outstanding_balance')) . ' SAR',
            ];

            Excel::create('Payments', function ($excel) use ($final_labs_invoices, $labs_invoices) {
                $excel->setTitle('Lab On Click Payments');
                $excel->setCreator('Lab On Click')->setCompany('Lab On Click');
                $excel->setDescription('Lab On Click Payments');

                // Build the spreadsheet, passing in the payments array
                $excel->sheet('sheet1', function ($sheet) use ($final_labs_invoices) {
                    $sheet->fromArray($final_labs_invoices, null, 'A1', false, false);
                });
                // $excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setSize(14);


                $excel->getActiveSheet()->getStyle('A1:G1')->applyFromArray([
                    'font' => ['bold' => true, 'size' =>  12]
                ]);
                $excel->getActiveSheet()->getStyle('A' . (count($labs_invoices) + 4) . ':A' . (count($labs_invoices) + 6))->applyFromArray([
                    'font' => ['bold' => true, 'size' =>  12]
                ]);
            })->download('xlsx');
            // })->store('xls', public_path('exports'));
        }
    }

    private function collectMergeLabsInvoices($invoices, $sort_val = '')
    {
        $arr_lab_invoices = [];
        if (!empty($invoices)) {
            $arr_labs_amounts = [];
            $arr_labs = $invoices->pluck('lab_id')->toArray();
            $arr_labs = array_values(array_unique($arr_labs));
            
            foreach ($arr_labs as $lab_id) {
                $lab_invoices = $invoices->where('lab_id', $lab_id);
                // if ($lab_id == 5) print_r($lab_invoices->toArray());
                if (!empty($lab_invoices)) {

                    //The This Month
                    $startDayofPreviousMonth = Carbon::now()->startOfMonth()->toDateTimeString();
                    $lastDayofPreviousMonth = Carbon::now()->toDateTimeString();
                    $this_month = LabInvoice::where('lab_id', $lab_id)
                        ->where('invoice_status_id', 1)
                        ->where('created_at', '>=', $startDayofPreviousMonth)
                        ->where('created_at', '<=', $lastDayofPreviousMonth)
                        ->sum('net_amount');

                    //The Last Month
                    $startDayofPreviousMonth = Carbon::now()->startOfMonth()->subMonth()->startOfMonth()->toDateTimeString();
                    $lastDayofPreviousMonth = Carbon::now()->startofMonth()->subMonth()->endOfMonth()->toDateTimeString();
                    $last_month = LabInvoice::where('lab_id', $lab_id)
                        ->where('invoice_status_id', 1)
                        ->where('created_at', '>=', $startDayofPreviousMonth)
                        ->where('created_at', '<=', $lastDayofPreviousMonth)
                        ->sum('net_amount');

                    //The Last 30 Days
                    $last_30_days =  LabInvoice::where('lab_id', $lab_id)
                        ->where('invoice_status_id', 1)
                        ->where('created_at', '<', Carbon::today()->subDays(30))
                        ->sum('net_amount');

                    //The Prev 60 Days
                    $last_60_days =  LabInvoice::where('lab_id', $lab_id)
                        ->where('invoice_status_id', 1)
                        ->where('created_at', '<', Carbon::today()->subDays(60))
                        ->sum('net_amount');

                    //The Prev 90 Days
                    $last_90_days =  LabInvoice::where('lab_id', $lab_id)
                        ->where('invoice_status_id', 1)
                        ->where('created_at', '<', Carbon::today()->subDays(90))
                        ->sum('net_amount');

                    //The Prev 120 Days
                    $last_120_days =  LabInvoice::where('lab_id', $lab_id)
                        ->where('invoice_status_id', 1)
                        ->where('created_at', '<', Carbon::today()->subDays(120))
                        ->sum('net_amount');

                    //The Prev 180 Days
                    $last_180_days =  LabInvoice::where('lab_id', $lab_id)
                        ->where('invoice_status_id', 1)
                        ->where('created_at', '<', Carbon::today()->subDays(180))
                        ->sum('net_amount');

                    // print_r($last_days);
                    // exit;
                    $arr_lab_invoices[$lab_id] = [
                        'id' =>  $lab_invoices->first()->id,
                        'lab_id' => $lab_id,
                        'lab_name' => $lab_invoices->first()->lab->name,
                        'outstanding_balance' => $lab_invoices->sum('net_amount'),
                        'this_month' => $this_month,
                        'last_month' => $last_month,
                        'last_30_days' => $last_30_days,
                        'last_60_days' => $last_60_days,
                        'last_90_days' => $last_90_days,
                        'last_120_days' => $last_120_days,
                        'last_180_days' => $last_180_days,
                        //'invoices' => $lab_invoices->toArray()
                    ];
                }
            }
        }
        // print_r($arr_list_amounts);
        if ($sort_val == 'highest') {
            $outstanding_balance = array_column($arr_lab_invoices, 'outstanding_balance');
            array_multisort($outstanding_balance, SORT_DESC, $arr_lab_invoices);
        } elseif ($sort_val == 'lowest') {
            $outstanding_balance = array_column($arr_lab_invoices, 'outstanding_balance');
            array_multisort($outstanding_balance, SORT_ASC, $arr_lab_invoices);
        }
        // print_r($arr_lab_invoices[5]);
        // exit;
        return $arr_lab_invoices;
    }

    public function getLabInvoicesAjax(Request $request)
    {
        $lab_id = $request->labID;
        $invDate = $request->invDate;

        $lab_orders_ids = Order::where('lab_id', $lab_id)
            ->where('status_id', 7)
            ->pluck('id')->toArray();

        $lab_invoices_query = LabInvoice::select(
            'lab_invoices.*',
            'labs.name AS lab_name',
            'orders.order_nu AS order_nu',
            DB::raw('DATE_FORMAT(lab_invoices.created_at,"%d-%m-%Y") as init_date')
        );

        $lab_invoices_query->where('lab_invoices.lab_id', $lab_id);
        $lab_invoices_query->whereIN('order_id', $lab_orders_ids);
        $lab_invoices_query->where('lab_invoices.invoice_status_id', 1);
        if ($invDate != 'all') {
            $arr_date = explode('-', $invDate);
            $date_formated = $arr_date[2] . '-' . $arr_date[1] . '-' . $arr_date[0];
            $lab_invoices_query->whereBetween('lab_invoices.created_at', [$date_formated . ' 00:00:00', $date_formated . ' 23:59:59']);
        }
        $lab_invoices_query->join('labs', 'labs.id', '=', 'lab_invoices.lab_id');
        $lab_invoices_query->join('orders', 'orders.id', '=', 'lab_invoices.order_id');
        $lab_invoices_query->orderBy('created_at', 'asc');
        $lab_invoices = $lab_invoices_query->get();

        return response()->json($lab_invoices->toArray());
    }

    public function payInvoicesAjax(Request $request)
    {
        $lab_id = $request->labID;
        $transaction_date = $request->transDate;
        $invoices = $request->Invs;
        $transaction_nu = $request->transNu;
        $arr_invoices_ids = json_decode($invoices);

        $arr_transaction_date = explode('-', $transaction_date);
        $pay_date = $arr_transaction_date[2] . '-' . $arr_transaction_date[1] . '-' . $arr_transaction_date[0];

        LabInvoice::where('lab_invoices.lab_id', $lab_id)
            ->whereIN('lab_invoices.id', $arr_invoices_ids)
            ->update(
                array(
                    'invoice_status_id' => 2,
                    'transaction_nu' => $transaction_nu,
                    'pay_date' => $pay_date
                )
            );

        $invoices_numbers = [];
        $total_amout = 0;
        if (!empty($arr_invoices_ids)) {
            foreach ($arr_invoices_ids as $inv_id) {
                $lab_invoice_info = LabInvoice::where('id', $inv_id)->get()->first();
                if (!empty($lab_invoice_info)) {
                    $total_amout = $total_amout + $lab_invoice_info->net_amount;
                    $invoices_numbers[] = "#" . $lab_invoice_info->id;
                }
            }

            if (!empty($invoices_numbers)) {
                ///send email///
                $msg  = "
                    Greetings from LabOnClick
                    <br /><br />
                    New transaction is done (Transaction number : " . $transaction_nu . ") 
                    <br />
                    Amount : " . $total_amout . " SAR
                    <br />
                    Invoice(s) : " . implode(" , ", $invoices_numbers) . "
                    <br /><br />
                    This message was automatically generated by the system, you cannot reply to this email ... 
                    <br />
                    for further communication please contact info@labonclick.com
                    ";
                $data = [
                    'title' => 'New transaction from Lab On Click',
                    'content' => $msg
                ];
                Mail::send(['html' => 'emails.main'], $data, function ($message)  use ($lab_invoice_info) {
                    $message->subject('New transaction from Lab On Click');
                    $message->from('no_reply@mail.labonclick.com', 'Lab On Click');
                    $message->to($lab_invoice_info->lab->user->email);
                });
                ////////////////////////////
            }
        }

        return response()->json(['success' => true]);
    }

    function makePaymentToLab()
    {
        $lab_id = 1;
        $arr_invoices = [1, 2, 4];

        $lab = Lab::where('id', $lab_id)->first();

        if (!empty($lab)) {
            $lab_bank_name = $lab->bank_name;
            $lab_bank_account_name  = $lab->bank_account_name;
            $lab_bank_account_number = $lab->bank_account_number;
            $lab_bank_iban_number = $lab->bank_iban_number;

            if ($lab_bank_name == null || $lab_bank_account_name == null || $lab_bank_account_number == null || $lab_bank_iban_number == null) {
                print 'bank_info_not_found';
                exit;
            }

            if (!empty($arr_invoices)) {
                foreach ($arr_invoices as $invoice_id) {
                    $invoice_info = LabInvoice::where('id', $invoice_id)
                        ->where('lab_id', $lab_id)
                        ->where('invoice_status_id', 1)
                        ->first();



                    if (!empty($invoice_info)) {
                    } else {
                        print 'invoice_not_found';
                    }
                }
            }
        } else {

            print 'lab_not_found';
        }



        exit;
    }
}
