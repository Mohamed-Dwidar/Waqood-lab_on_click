<?php

namespace App\Http\Controllers\Lab;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use App\LabInvoice;
use App\Order;
use App\Dentist;
use Excel;

class InvoicesController extends Controller
{
    private $header_title = 'Invoices';

    public function __construct()
    {
        $this->middleware('auth:lab');
    }

    public function listInvoices(Request $request)
    {
        // $this->fillLabInvoiceTbl();
        // exit;
        $user = Auth::user();
        if ($user->lab->status_id != 1) return redirect('/lab/logout');

        $lab_orders_ids = Order::where('lab_id', $user->lab->id)
            ->where('status_id', 7)
            ->pluck('id')->toArray();
            
        $all_invoices = LabInvoice::where('lab_id', $user->lab->id)
            ->whereIN('order_id', $lab_orders_ids)
            ->get();

        $lab_dents = [];
        if (!empty($all_invoices)) {
            foreach ($all_invoices as $one_inv) {
                $lab_dents[] = $one_inv->order->dentist_id;
            }
            $lab_dents = array_unique($lab_dents);
        }

        $dentists = Dentist::select('id', DB::raw("CONCAT(dentists.first_name , ' ' , dentists.last_name ) AS full_name"))
            ->whereIN('id', $lab_dents)
            ->orderBy('full_name', 'asc')
            ->get();

        /////////
        $sort_val = $request->s;
        $filter_detns = $request->d;
        $filter_status = $request->st;
        $filter_date = $request->dt;
        $export = $request->export;

        $query = LabInvoice::where('lab_id', $user->lab->id);
        $query->whereIN('order_id', $lab_orders_ids);
        

        if ($filter_status) {
            $query->where('invoice_status_id', $filter_status);
        }

        if ($filter_date) {
            $arr_dates = explode('|', $filter_date);
            $from = date($arr_dates[0]);
            $to = date('Y-m-d', strtotime('+1 day', strtotime($arr_dates[1])));
            $query->whereBetween('created_at', [$from, $to]);
        }

        if ($filter_detns) {
            $dents_orders = Order::where('lab_id', $user->lab->id)
                ->whereIN('dentist_id', explode(',', $filter_detns))
                ->get();
            $filter_dents_orders = [];
            if (!empty($dents_orders)) {
                foreach ($dents_orders as $ordr) {
                    $filter_dents_orders[] = $ordr->id;
                }
                $filter_dents_orders = array_unique($filter_dents_orders);
            }
            $query->whereIN('order_id', $filter_dents_orders);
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

        $invoices = $query->get();
        /////////
        // print_r($invoices->toArray());
        // exit;

        if ($export != 'yes') {
            $header_title = $this->header_title;
            return view('lab.invoices.invoices_list', compact('header_title', 'invoices', 'dentists'));
        } else {
            //re-build the data with headers
            $final_invoices[] = [
                'Invoice N.',
                'Invoice Date',
                'Dentist Name',
                'Payment Date',
                'Amount',
                'Settlement Amount',
                'Status'
            ];
            foreach ($invoices as $s => $invoice) {
                $inv = [
                    '#' . $invoice->order->order_nu,
                    date("d-m-Y", strtotime($invoice->created_at)),
                    $invoice->order->dentist->first_name . ' ' . $invoice->order->dentist->last_name,
                    $invoice->invoice_status_id == 1 ? '---' : date("d-m-Y", strtotime($invoice->pay_date)),
                    $invoice->total_amount . ' SAR',
                    $invoice->net_amount . ' SAR',
                    $invoice->invoice_status_id == 1 ?  'Unpaid' : 'Paid',
                ];
                $final_invoices[] = $inv;
            }
            $final_invoices[] = [];
            $final_invoices[] = [];

            $final_invoices[] = [
                'Pending Invoices',
                ($invoices->where('invoice_status_id', 1)->count() >= 1 ? $invoices->where('invoice_status_id', 1)->count() : 0) . ' invoices'
            ];

            $final_invoices[] = [
                'Settled Invoices',
                ($invoices->where('invoice_status_id', 2)->count() >= 1 ? $invoices->where('invoice_status_id', 2)->count() : 0) . ' invoices'
            ];

            $final_invoices[] = [
                'Total Settled Amount',
                $invoices->sum('net_amount') . ' SAR',
            ];

            Excel::create('Invoices', function ($excel) use ($final_invoices, $invoices) {
                $excel->setTitle('Lab On Click Invoices');
                $excel->setCreator('Lab On Click')->setCompany('Lab On Click');
                $excel->setDescription('Lab On Click Invoices');

                // Build the spreadsheet, passing in the payments array
                $excel->sheet('sheet1', function ($sheet) use ($final_invoices) {
                    $sheet->fromArray($final_invoices, null, 'A1', false, false);
                });
                // $excel->getActiveSheet()->getStyle('A1:F1')->getFont()->setSize(14);


                $excel->getActiveSheet()->getStyle('A1:F1')->applyFromArray([
                    'font' => ['bold' => true, 'size' =>  12]
                ]);
                $excel->getActiveSheet()->getStyle('A' . (count($invoices) + 4) . ':A' . (count($invoices) + 6))->applyFromArray([
                    'font' => ['bold' => true, 'size' =>  12]
                ]);
            })->download('xlsx');
            // })->store('xls', public_path('exports'));
        }
    }
}
