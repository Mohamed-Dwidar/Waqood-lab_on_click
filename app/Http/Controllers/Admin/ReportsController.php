<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use App\Admin;
use App\Order;
use App\Lab;
use App\Dentist;
use App\LabInvoice;
use App\Technician;
use App\OrderService;
use App\ServiceOption;
use Illuminate\Support\Carbon;

class ReportsController extends Controller
{
    private $header_title = 'Dashboard';

    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function showReports(Request $request)
    {
        $user = Auth::user();
        // $lab_id = $user->admin->id;

        $filter_date = $request->dt;
        $filter_detns = $request->d;
        $filter_labs = $request->l;
        $filter_srvs = $request->sr;
        $sort_val = $request->s;

        if ($filter_date) {
            $arr_dates = explode('|', $filter_date);
            $from = date($arr_dates[0]);
            $to = date('Y-m-d', strtotime('+1 day', strtotime($arr_dates[1])));
        }

        /////Active Orders/////
        $q_orders_actv = Order::select('orders.id', 'orders.dentist_id', 'orders.lab_id');
        $q_orders_actv->where('orders.status_id', '>=', 2);
        if ($filter_date) $q_orders_actv->whereBetween('orders.created_at', [$from, $to]);
        $all_orders_actv = $q_orders_actv->get();
        ///////////////////////

        ////List Services/////
        $orders_ids = $all_orders_actv->pluck('id')->toArray();
        $orders_ids = array_values(array_unique($orders_ids));
        $services = $this->getOptionsForOrders($orders_ids);
        //////////////////////

        /////Orders///////////
        $query = Order::select(
            'orders.id',
            'orders.status_id',
            'orders.total_amount',
            'orders.created_at',
            'orders.dentist_id',
            'orders.lab_id',
            DB::raw("CONCAT(dentists.first_name , ' ' , dentists.last_name) AS dentist_name"),
            'labs.name AS lab_name'
        );
        $query->where('orders.status_id', '>=', 2);

        if ($filter_date) {         //in date beriods
            $query->whereBetween('orders.created_at', [$from, $to]);
        } else {      //in last 30 days
            $query->whereDate('orders.created_at', '>=', Carbon::now()->subDays(30));
        }
        if ($filter_detns != '') {
            $query->whereIN('orders.dentist_id', explode(',', $filter_detns));
        }
        if ($filter_labs != '') {
            $query->whereIN('orders.lab_id', explode(',', $filter_labs));
        }

        $arr_all_orders_ids = [];
        if ($filter_srvs != '') {
            $arr_all_orders_ids = $this->getFilteredOrdersByOptions(explode(',', $filter_srvs), 0);
            $query->whereIn('orders.id', $arr_all_orders_ids);
            $filter_srvs = explode(',', $filter_srvs);
        }

        $query->join('labs', 'labs.id', '=', 'orders.lab_id');
        $query->join('dentists', 'dentists.id', '=', 'orders.dentist_id');
        $orders = $query->get();
        //////////////////////
        // print_r($orders->count());
        // exit;
        /////Line Graph //////
        $arrLineGraph = $this->collectLineGraphData($orders, $arr_all_orders_ids);

        /////Line Graph Refundes//////
        $arrLineGraphRefund = $this->collectRefundsLineGraphData($orders, $arr_all_orders_ids);

        /////Top Dents //////
        $arrTopDents = $this->collectTopDents($orders, $arr_all_orders_ids);

        /////Top Labs //////
        $arrTopLabs = $this->collectTopLabs($orders, $arr_all_orders_ids);

        /////Top Services //////
        $arrTopServices = $this->collectTopServices($orders, $filter_srvs);
        // print_r($arrTopServices);
        // exit;

        $actv_dents = $orders->pluck('dentist_id')->toArray();
        $actv_dents = array_values(array_unique($actv_dents));

        $dentists = Dentist::select('id', DB::raw("CONCAT(dentists.first_name , ' ' , dentists.last_name ) AS full_name"))
            ->whereIN('id', $actv_dents)
            ->orderBy('full_name', 'asc')
            ->get();

        $actv_labs = $orders->pluck('lab_id')->toArray();
        $actv_labs = array_values(array_unique($actv_labs));

        $labs = Lab::select('id', 'name')
            //->whereIN('id', $actv_labs)
            ->orderBy('name', 'asc')
            ->get();

        /////////

        $final_orders_ids = $orders->pluck('id')->toArray();
        $final_orders_ids = array_values(array_unique($final_orders_ids));
        ///////
        $invoices = LabInvoice::whereIN('order_id', $final_orders_ids)
            ->get();
        //////

        /////New dents////
        $d_query = Dentist::where('id', '>=', 1);
        if ($filter_date) {         //in date beriods
            $d_query->whereBetween('dentists.created_at', [$from, $to]);
        } else {      //in last 30 days
            $d_query->whereDate('dentists.created_at', '>=', Carbon::now()->subDays(30));
        }
        $new_dents = $d_query->get()->count();
        //////////////



        $header_title = $this->header_title;
        return view('admin.reports.show_reports', compact('header_title', 'orders', 'dentists', 'labs', 'services', 'arrLineGraph', 'arrLineGraphRefund', 'arrTopDents', 'arrTopLabs', 'arrTopServices', 'invoices', 'new_dents'));
    }

    private function collectLineGraphData($orders, $arr_all_orders_ids = [])
    {
        $arr_months_amounts = ['Jan' => 0, 'Feb' => 0, 'Mar' => 0, 'Apr' => 0, 'May' => 0, 'Jun' => 0, 'Jul' => 0, 'Aug' => 0, 'Sep' => 0, 'Oct' => 0, 'Nov' => 0, 'Dec' => 0];

        if (!empty($orders)) {
            foreach ($orders as $order) {
                if ($order->status_id == 9) continue;
                /////filter orders////
                if (!empty($arr_all_orders_ids)) {
                    if (!in_array($order->id, $arr_all_orders_ids)) {
                        continue;
                    }
                }
                /////////////////////

                $month_nu = date("M", strtotime($order->created_at));
                $arr_months_amounts[$month_nu] += $order->total_amount;
            }
        };
        return $arr_months_amounts;
    }

    private function collectRefundsLineGraphData($orders, $arr_all_orders_ids = [])
    {
        $arr_months_amounts = ['Jan' => 0, 'Feb' => 0, 'Mar' => 0, 'Apr' => 0, 'May' => 0, 'Jun' => 0, 'Jul' => 0, 'Aug' => 0, 'Sep' => 0, 'Oct' => 0, 'Nov' => 0, 'Dec' => 0];

        if (!empty($orders)) {
            foreach ($orders as $order) {
                if ($order->status_id != 9) continue;
                /////filter orders////
                if (!empty($arr_all_orders_ids)) {
                    if (!in_array($order->id, $arr_all_orders_ids)) {
                        continue;
                    }
                }
                /////////////////////

                $month_nu = date("M", strtotime($order->created_at));
                $arr_months_amounts[$month_nu] += $order->total_amount;
            }
        };
        return $arr_months_amounts;
    }

    private function collectTopDents($orders, $arr_all_orders_ids = [])
    {
        $arr_top_dents = [];
        $arr_dents = [];
        $arr_dent_ids_amount = [];
        if (!empty($orders)) {
            foreach ($orders as $order) {
                /////filter orders////
                if (!empty($arr_all_orders_ids)) {
                    if (!in_array($order->id, $arr_all_orders_ids)) {
                        continue;
                    }
                }
                /////////////////////
                if (array_key_exists($order->dentist_id, $arr_dents)) {
                    $arr_dents[$order->dentist_id]['name'] = $order->dentist_name;
                    $arr_dents[$order->dentist_id]['orders'] += 1;
                    $arr_dents[$order->dentist_id]['amount'] += $order->total_amount;


                    $arr_dent_ids_amount[$order->dentist_id] += $order->total_amount;
                } else {
                    $arr_dents[$order->dentist_id]['name'] = $order->dentist_name;
                    $arr_dents[$order->dentist_id]['orders'] = 1;
                    $arr_dents[$order->dentist_id]['amount'] = $order->total_amount;


                    $arr_dent_ids_amount[$order->dentist_id] = $order->total_amount;
                }
            }

            //sort dents by amount desc
            arsort($arr_dent_ids_amount);

            foreach ($arr_dent_ids_amount as $dent_id => $dent_amount) {
                $arr_top_dents[] = [
                    'id' => $dent_id,
                    'name' => $arr_dents[$dent_id]['name'],
                    'orders' => $arr_dents[$dent_id]['orders'],
                    'amount' => $dent_amount,
                ];
            }
        }
        return $arr_top_dents;
    }

    private function collectTopLabs($orders, $arr_all_orders_ids = [])
    {
        $arr_top_labs = [];
        $arr_labs = [];
        $arr_lab_ids_orders_nu = [];
        if (!empty($orders)) {
            foreach ($orders as $order) {
                /////filter orders////
                if (!empty($arr_all_orders_ids)) {
                    if (!in_array($order->id, $arr_all_orders_ids)) {
                        continue;
                    }
                }
                /////////////////////
                if (array_key_exists($order->lab_id, $arr_labs)) {
                    $arr_labs[$order->lab_id]['name'] = $order->lab_name;
                    $arr_labs[$order->lab_id]['orders'] += 1;
                    $arr_labs[$order->lab_id]['amount'] += $order->total_amount;


                    $arr_lab_ids_orders_nu[$order->lab_id] += 1;
                } else {
                    $arr_labs[$order->lab_id]['name'] = $order->lab_name;
                    $arr_labs[$order->lab_id]['orders'] = 1;
                    $arr_labs[$order->lab_id]['amount'] = $order->total_amount;


                    $arr_lab_ids_orders_nu[$order->lab_id] = 1;
                }
            }

            //sort labs by amount desc
            arsort($arr_lab_ids_orders_nu);

            foreach ($arr_lab_ids_orders_nu as $lab_id => $lab_amount) {
                $arr_top_labs[] = [
                    'id' => $lab_id,
                    'name' => $arr_labs[$lab_id]['name'],
                    'orders' => $arr_labs[$lab_id]['orders'],
                    'amount' => $arr_labs[$lab_id]['amount']
                ];
            }
        }
        return $arr_top_labs;
    }

    private function collectTopServices($orders, $filter_srvs_ids  = [])
    {
        $orders_ids = $orders->pluck('id')->toArray();
        $orders_ids = array_values(array_unique($orders_ids));

        $options = $this->getOptionsForOrders($orders_ids, $filter_srvs_ids);

        //collect only amounts in array
        $arr_amounts = [];
        $arr_top_services = [];
        if (!empty($options)) {
            foreach ($options as $indx => $option) {
                $arr_amounts[$indx] = $option['total_amount'];
            }
            arsort($arr_amounts);           //sort the amounts array

            //rebuild the final top services array
            foreach ($arr_amounts as $index => $option_amount) {
                $arr_top_services[] = $options[$index];
            }
        }
        //////////
        // print_r($arr_top_services);
        return $arr_top_services;
    }

    private function getOptionsForOrders($orders_ids = [], $arr_filter_options = [])
    {
        $arr_options = [];
        $arr_options_counts = [];
        foreach ($orders_ids as $order_id) {
            $arr_orders_options = $this->getOrderOptions($order_id, $arr_filter_options);

            if (!empty($arr_orders_options)) {
                foreach ($arr_orders_options as $option) {
                    if (!empty($arr_filter_options)) {
                        if (!in_array($option['id'], $arr_filter_options)) {
                            continue;
                        }
                    }

                    $arr_options[$option['id']]['id'] =  $option['id'];
                    $arr_options[$option['id']]['name'] =  $option['name'];
                    $arr_options[$option['id']]['total_orders'] = strval((array_key_exists('total_orders', $arr_options[$option['id']])) ? ($arr_options[$option['id']]['total_orders'] + 1) : 1);
                    $arr_options[$option['id']]['total_amount'] = (array_key_exists('total_amount', $arr_options[$option['id']])) ?  $arr_options[$option['id']]['total_amount'] + $option['price'] : $option['price'];

                    $arr_options_counts[$option['id']] = array_key_exists($option['id'], $arr_options_counts) ?  $arr_options_counts[$option['id']]++ : 1;
                }
            }
        }


        arsort($arr_options_counts);            //sort orders desc

        $arr_final_options = [];
        if (!empty($arr_options_counts)) {
            foreach ($arr_options_counts as $option_id => $option_count) {
                $arr_final_options[] = $arr_options[$option_id];
            }
        }
        return $arr_final_options;
    }

    private function getOrderOptions($order_id, $arr_filter_options = [])
    {
        //echo '<br>----------<br>' . $order_id . '<br>--------------<br>';
        $arr_options = [];

        $query = OrderService::select('id', 'service_id', 'categories_options', 'options_prices');
        $query->where('order_id', $order_id);
        // $query->whereIn('orders.id', $arr_all_orders_ids);
        $order_services = $query->get();

        if (!empty($order_services)) {
            foreach ($order_services as $order_service) {
                //print_r($order_service->toArray());

                if ($order_service->categories_options == null) continue;

                $arr_categories_options = json_decode($order_service->categories_options, true);
                $arr_options_prices = json_decode($order_service->options_prices, true);

                if ($order_service->service_id == 1) {          //Diagnostic
                    //{"1":["1","2"],"2":{"teeth":["24","26","38","46"]}}
                    if (!empty($arr_categories_options)) {
                        foreach ($arr_categories_options as $cat => $options) {
                            if ($cat == 1) {      //Study Model
                                foreach ($options as $option) {

                                    ///filter///
                                    if (!empty($arr_filter_options)) {
                                        if (!in_array($option, $arr_filter_options)) {
                                            continue;
                                        }
                                    }
                                    ///////////
                                    //[{"id":"1","price":"127.00"},{"id":"2","price":"938.00"},{"id":"3","price":"527"}]
                                    //print_r($order_service->id);
                                    $price = 0;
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
                                ///filter///
                                if (!empty($arr_filter_options)) {
                                    if (!in_array(3, $arr_filter_options)) {
                                        continue;
                                    }
                                }
                                ///////
                                $price = 0;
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
                                ///filter///
                                if (!empty($arr_filter_options)) {
                                    if (!in_array($options['crown_material_option'], $arr_filter_options)) {
                                        continue;
                                    }
                                }
                                ////////

                                $price = 0;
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
                                ///filter///
                                if (!empty($arr_filter_options)) {
                                    if (!in_array($options['bridge_material_option'], $arr_filter_options)) {
                                        continue;
                                    }
                                }
                                ////////

                                $price = 0;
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
                                        ///filter///
                                        if (!empty($arr_filter_options)) {
                                            if (!in_array($option, $arr_filter_options)) {
                                                continue;
                                            }
                                        }
                                        ////////

                                        $price = 0;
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
                                            ///filter///
                                            if (!empty($arr_filter_options)) {
                                                if (!in_array($options['denture_partial_base_material_option'], $arr_filter_options)) {
                                                    continue;
                                                }
                                            }
                                            ////////

                                            $price = 0;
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
                                    ///filter///
                                    if (!empty($arr_filter_options)) {
                                        if (!in_array($option, $arr_filter_options)) {
                                            continue;
                                        }
                                    }
                                    ////////

                                    $price = 0;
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
                                    $price = 0;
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

    private function getFilteredOrdersByOptions($options_ids, $lab_id)
    {
        $lab_all_orders = Order::select('id')
            ->where('orders.status_id', '>=', 2)
            ->where('orders.lab_id', '=', $lab_id)
            ->get();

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
}
