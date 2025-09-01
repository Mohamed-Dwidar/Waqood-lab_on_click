@extends('admin.layouts.main')

@section('content')
<div class="app-content content content-orders content-invoice content-lab">
    <div class="content-wrapper background-container">
        <div class="content-header row">
            <div class="content-header-left col-12">
                <div class="row breadcrumbs-top">
                    <div class="col-md-6 col-12">
                        <div class="filters">
                            <a data-toggle="modal" data-target="#sort-destist">Lab</a>
                            {{-- <a class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">Status</a>
                            <div class="dropdown-menu arrow dropdown-status">
                                <input type="hidden" id="fltr_status_val" value="@if(app('request')->input('st')
                                            != null){{app('request')->input('st')}}@endif" />
                            <button class="dropdown-item filter-status" type="button" data-stid="2">Paid</button>
                            <button class="dropdown-item filter-status" type="button" data-stid="1">UnPaid</button>
                        </div> --}}

                        {{-- <a>Email</a> --}}
                        {{-- <a><img class="small" src="../app-assets/images/icons/printer.png"></a> --}}
                        <a data-toggle="modal" data-target="#sort-by">
                            <img src="{{ asset('app-assets/images/icons/sort.png') }}"></a>

                        <a id="export-excel" style="margin-left:0px">
                            <img class="small" src="{{ asset('app-assets/images/icons/excel.png') }}">
                        </a>
                    </div>

                </div>
                <div class="col-md-3 col-12"></div>

                <div class="col-md-2 col-12">
                    <a class="add-new-dentist" href="{{route('admin.payments.list_history')}}">
                        View Payment History
                    </a>

                </div>
            </div>
        </div>

    </div>

    <div class="content-body">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-8 col-lg-9">
                <div class="table-responsive">
                    <table class="table table-striped mb-0 table-invoice table-payment">
                        <thead>
                            <tr>
                                <th>Lab Name</th>
                                <th>Outstanding Balance</th>
                                <th>Last month</th>
                                <th>Last 60 Days</th>
                                <th>Last 90 Days</th>
                                <th>Last 120 Days</th>
                                <th>Last 180 Days</th>
                                <th style="width:135px">&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($labs_invoices))
                            @foreach ($labs_invoices as $lab_invoice)
                            <tr>
                                <td>{{$lab_invoice['lab_name']}}</td>
                                <td id="outstanding{{$lab_invoice['lab_id']}}"><span>{{number_format($lab_invoice['outstanding_balance'], 2)}}</span><small>SAR</small></td>
                                <td>{{number_format($lab_invoice['last_month'], 2)}}<small>SAR</small></td>
                                <td>{{number_format($lab_invoice['last_60_days'], 2)}}<small>SAR</small></td>
                                <td>{{number_format($lab_invoice['last_90_days'], 2)}}<small>SAR</small></td>
                                <td>{{number_format($lab_invoice['last_120_days'], 2)}}<small>SAR</small></td>
                                <td>{{number_format($lab_invoice['last_180_days'], 2)}}<small>SAR</small></td>
                                <td>
                                    <a class="make-payment-button make-pay" data-toggle="modal"
                                        data-target=".make-payment{{$lab_invoice['lab_id']}}"
                                        labid="{{$lab_invoice['lab_id']}}">
                                        Make a Payment
                                    </a>
                                </td>
                            </tr>

                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-8 col-lg-3">
                <div class="summary-table">
                    <div>
                        <h3>Laboratories</h3>
                        <p>{{count($labs_invoices)}}<span>Labs</span></p>
                    </div>
                    <hr>
                    <div>
                        <h3>Total Amount</h3>
                        <p id="totAmount">
                            {{number_format(array_sum(array_column($labs_invoices,'outstanding_balance')), 2)}}
                            <span>SAR</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</div>


<!-- Modal make payment -->
@if(!empty($labs_invoices))
@foreach ($labs_invoices as $lab_invoice)
<div class="modal animated zoomIn make-payment{{$lab_invoice['lab_id']}}" id="make-payment" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content customer-drop">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel2">New Payment</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">Cancel</button>
                <button type="button" class="btn-black createPayment" labid="{{$lab_invoice['lab_id']}}">Create
                    payment</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-6">
                        <h5>Payment Information</h5>
                        <div class="row mt-1">
                            <div class="col-3">
                                <div class="form-group">
                                    <label for="payment-for">Payment For</label>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="form-group lab_name">
                                    {{$lab_invoice['lab_name']}}
                                </div>
                            </div>

                            <div class="col-3">
                                <div class="form-group">
                                    <label for="simple">Transaction Date</label>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="row dates">
                                    <div class="col-7 pr-7">
                                        <div id="sandbox" class="form-group">
                                            <input id="simple" type="text"
                                                class="form-control date{{$lab_invoice['lab_id']}} pickadate" value=""
                                                autocomplete="off">
                                            <small id="date-err" class="text-muted"
                                                style="margin-top:3px;display:none">Transaction Date
                                                is required</small>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-3">
                                <div class="form-group">
                                    <label for="num-trans">Transaction number</label>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="num-trans{{$lab_invoice['lab_id']}}">
                                    <small id="trans-err" class="text-muted"
                                        style="margin-top:3px;display:none">Transactions number
                                        is required</small>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-6 balance-summary">
                        <h5>Balance Summary</h5>
                        <div class="row">
                            <div class="col-10">
                                <p class="d-inline">This Month</p>
                                <p class="d-inline float-right">
                                    <small>SAR</small><span>{{number_format($lab_invoice['this_month'], 2)}}</span>
                                </p>
                            </div>
                            <div class="col-10">
                                <p class="d-inline">Last Month</p>
                                <p class="d-inline float-right">
                                    <small>SAR</small><span>{{number_format($lab_invoice['last_month'], 2)}}</span></p>
                            </div>
                            <div class="col-10">
                                <p class="d-inline">30+Days</p>
                                <p class="d-inline float-right">
                                    <small>SAR</small><span>{{number_format($lab_invoice['last_30_days'], 2)}}</span>
                                </p>
                            </div>
                            <div class="col-10">
                                <p class="d-inline">60+Days</p>
                                <p class="d-inline float-right">
                                    <small>SAR</small><span>{{number_format($lab_invoice['last_60_days'], 2)}}</span>
                                </p>
                            </div>
                            <div class="col-10">
                                <p class="d-inline">90+Days</p>
                                <p class="d-inline float-right">
                                    <small>SAR</small><span>{{number_format($lab_invoice['last_90_days'], 2)}}</span>
                                </p>
                            </div>
                            <div class="col-10">
                                <p class="d-inline">120+Days</p>
                                <p class="d-inline float-right mb-0">
                                    <small>SAR</small><span>{{number_format($lab_invoice['last_120_days'], 2)}}</span>
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-10">
                                <p class="d-inline text-bold-600">Current Balance</p>
                                <p class="d-inline float-right left">
                                    <small>SAR</small><span
                                        id="current_balance">{{ number_format($lab_invoice['outstanding_balance'], 2) }}</span>
                                </p>
                            </div>
                            <div class="col-10">
                                <p class="d-inline text-bold-600">Payment Calculator</p>
                                <p class="d-inline float-right left"><small>SAR</small><span
                                        id="payment_calculator">0.00</span>
                                </p>
                            </div>
                            <div class="col-11 bg-total">
                                <p class="d-inline text-bold-600">Payment Amount</p>
                                <p class="d-inline float-right total-num">
                                    <small>SAR</small><span id="payment_amount">0.00</span></p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer invoice">
                <div class="row">
                    <div class="col-12">
                        <h3>Invoices</h3>
                    </div>
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table mb-0 table-invoice">
                                <thead>
                                    <tr>

                                        <th>
                                            <input name="check-name" class="styled-checkbox selectAllInvoices"
                                                id="styled-checkbox-0" type="checkbox" value="0">
                                            <label for="styled-checkbox-0"></label>
                                        </th>
                                        <th>Lab Name</th>
                                        <th>Invoice N.</th>
                                        <th>Invoice Date</th>
                                        <th>Amount</th>
                                        <th>Settlement Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="invoices-data{{$lab_invoice['lab_id']}}">
                                    <tr>
                                        <td colspan="10" style="text-align:center">
                                            &nbsp;
                                        </td>
                                    </tr>
                                </tbody>
                                <tbody class="invoices-loading{{$lab_invoice['lab_id']}}" style="display:none">
                                    <tr>
                                        <td colspan="10" style="text-align:center">
                                            <img src="{{ asset('images/loading-icon.gif') }}"
                                                style="width: 35px;margin:0px">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
@endif





@push('scripts')

<script>
    $(document).ready(function () {
        var labID = 0 ;
        var transDate = '';
        $('.filter-status').click(function(event){
            event.preventDefault();
            var e = $(this);
            $('#fltr_status_val').val(e.data('stid'));

            var sortFilterParams = collectSortFilterParams();
            document.location.href = '{{url("admin/payments")}}' + sortFilterParams;
        });

        $('.order-sort-filter-btn').click(function(){
            var sortFilterParams = collectSortFilterParams();
            document.location.href = '{{url("admin/payments")}}' + sortFilterParams;
        });

        $('#export-excel').click(function(){
            var sortFilterParams = collectSortFilterParams();
            if(sortFilterParams != ''){
                document.location.href = '{{url("admin/payments")}}' + sortFilterParams + '&export=yes';
            }else{
                document.location.href = '{{url("admin/payments")}}' + '?export=yes';
            }
        });

        function collectSortFilterParams(){
            ////sort////
            var sortVal =  $("input[name='sort_by']:checked").val();
            var sortParam = sortVal != null ? "s=" + sortVal : "";
            //////////

            /////lab////
            var labs = [];
            $.each($("input[name='filter-labs']:checked"), function(){
                labs.push($(this).val());
            });
            var labParam = labs.length > 0 ? "l=" + labs.join(",") : "";
            /////////////

            ////Status////
            // var statustVal =  $("#fltr_status_val").val();
            // var statusParam = statustVal != 0 ? "st=" + statustVal : "";
            //////////

           
            var finalParams = "";
            if(sortParam != ""){
                finalParams += (sortParam + "&") ;
            }
            if(labParam != ""){
                finalParams += (labParam + "&") ;
            }
            // if(statusParam != ""){
            //     finalParams += (statusParam + "&") ;
            // }
            finalParams = finalParams.replace(/&\s*$/, "");     //remove the last (&)
            
            return finalParams != "" ? "?" + finalParams : "" ;
        }

        $('.pickadate').pickadate({
            weekdaysShort: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
            format: 'dd-mm-yyyy',
            formatSubmit: 'yyyy-mm-dd',
            showMonthsShort: true,
            today: false,
            close: 'Close',
            // clear: '[All]',
            // onSet: function (context) {
            //     getInvoicesByDate();
            // }
        });


        function getInvoicesByDate(){
            // var dt = '';
            // dt =   $('.date' + labID).val();
            // if(dt == ''){
                var invDate = 'all' ;
            // }else{
            //  var invDate = dt ;
            // }

            // alert(transDate);

            // if(dt == '') return false;
             
            $('.invoices-loading' + labID).show();
            $('.invoices-data' + labID).hide();
            $.ajax({
                type:'POST',
                url:'{{url("admin/payments/getLabInvoices")}}',
                data:{
                    'labID':labID, 
                    'invDate' : invDate,
                    // 'from':from,
                    // 'to':to,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(data){
                    // alert(data);
                    //showSavedInLoadingWindow();         //show saved
                    setTimeout(function(){
                        $('.invoices-loading' + labID).hide();
                        $('.invoices-data' + labID).show();
                        showInvoicesList(labID,data);

                        var cal_amounts = 0 ;


                        $(".selectAllInvoices").click(function(event){
                            if($('.selectAllInvoices').prop('checked') == false){       //if unselect all
                                $(".styled-checkbox").prop('checked', false);
                                cal_amounts = 0 ;
                            }else{                 //if select all
                                $(".styled-checkbox").prop('checked', true);
                                $('.invoices-data'+ labID +' input:checkbox:checked').each(function () {
                                    cal_amounts = cal_amounts + parseFloat($(this).attr('amount')) ;
                                });
                            }
                            $('.make-payment' + labID + ' #payment_calculator').html(formatCurrency(cal_amounts));
                            $('.make-payment' + labID + ' #payment_amount').html(formatCurrency(cal_amounts));
                        });
                        
                    
                        $(".invoiceToPay").click(function(event){
                            var cal_amounts = 0 ;
                            $('.invoices-data'+ labID +' input:checkbox:checked').each(function () {
                                cal_amounts = cal_amounts + parseFloat($(this).attr('amount')) ;
                            });
                            $('.make-payment' + labID + ' #payment_calculator').html(formatCurrency(cal_amounts));
                            $('.make-payment' + labID + ' #payment_amount').html(formatCurrency(cal_amounts));
                        });

                    }, 2000);
                    //alert(JSON.stringify(data));
                   
                },
                error: function(data){
                    //showErrorWindow('Status Not Updated');
                    return false;
                    // var errors = data.responseJSON;
                    // console.log(errors);
                }
            });
            return false;
        }

        function formatCurrency(num) {
            var p = num.toFixed(2).split(".");
            return p[0].split("").reverse().reduce(function(acc, num, i, orig) {
                return  num=="-" ? acc : num + (i && !(i % 3) ? "," : "") + acc;
            }, "") + "." + p[1];
        }

        function showInvoicesList(labID,invoices){
            var rows = "" ;
            if(invoices.length >= 1){
                $.each(invoices, function(index, invoice) {
                    rows += '<tr class="invoices-data'+invoice.id+'">';
                    rows += '   <th>';
                    rows += '       <div>';
                    rows += '           <input class="styled-checkbox invoiceToPay" id="styled-checkbox-'+invoice.id+'" amount="'+invoice.net_amount+'" type="checkbox" value="'+invoice.id+'">';
                    rows += '           <label for="styled-checkbox-'+invoice.id+'"></label>';
                    rows += '       </div>';
                    rows += '   </th>';
                    rows += '   <td>'+invoice.lab_name+'</td>';
                    rows += '   <td>#'+invoice.order_nu+'</td>';
                    rows += '   <td>'+invoice.init_date+'</td>';
                    rows += '   <td>'+invoice.total_amount+'<small>SAR</small></td>';
                    rows += '   <td>'+invoice.net_amount+'<small>SAR</small></td>';
                    rows += '</tr>';
                });
            }else{
                rows += '<tr class="invoices-data">';
                rows += '   <td colspan="10" style="text-align:center">No Invoices Found</td>';
                rows += '</tr>';
            }

            $('.invoices-data'+labID).html(rows);
        }

        $(".createPayment").click(function(event){
            event.preventDefault();
            var e = $(this);
            var labID = $(this).attr('labid');
            var transNu = $('#num-trans'+labID).val();
            var transDate = $('.date' + labID).val();

            var arrInvoicesToPay = [];
            $('.invoices-data'+labID+' input.invoiceToPay:checkbox:checked').each(function () {
                arrInvoicesToPay.push($(this).val());
            });

            var showErr = false; 
            if(arrInvoicesToPay.length == 0 || transDate == ''){
                $('#date-err').show();
                showErr = true;
            }
            if(arrInvoicesToPay.length == 0 || transNu == ''){
                $('#trans-err').show();
                showErr = true;
            }
            if(showErr == true){
                return false ;
            }
            // var crnt_tot_amount = $('#totAmount').html().replace(',','').replace('<span>SAR</span>','').trim() ;
            // alert(crnt_tot_amount);
            // return false;
            showLoadingWindow();        //show loading window
            
            $.ajax({
                type:'POST',
                url:'{{url("admin/payments/payInvoices")}}',
                data:{
                    'labID':labID,
                    'transDate':transDate,
                    'Invs':JSON.stringify(arrInvoicesToPay),
                    'transNu':transNu,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(data){
                    $('#num-trans'+labID).val('');
                    $('.date' + labID).val('');

                    var crnt_balance = $('.make-payment' + labID + ' #current_balance').html().replace(',','') ;
                    var cal_amount = $('.make-payment' + labID + ' #payment_calculator').html().replace(',','') ;
                    var crnt_tot_amount = $('#totAmount').html().replace(',','').replace('<span>SAR</span>','').trim() ;

                    $('.make-payment' + labID + ' #current_balance').html(formatCurrency(crnt_balance - cal_amount));        //update the Current Balance with the new balance
                    $('#outstanding' + labID + ' span').html(formatCurrency(crnt_balance - cal_amount));        //update the lab row with the new balance
                    $('#totAmount').html(formatCurrency(crnt_tot_amount - cal_amount) + "<span>SAR</span>");        //update the Total Amount with the new balance
                    $('#payment_calculator').html(formatCurrency(0));           //update the Payment Calculator with the new balance
                    $('#payment_amount').html(formatCurrency(0));           //update the Payment Amount with the new balance

                    showSavedInLoadingWindow('Invoises paid successfully');         //show saved
                    hidePaidInvoices(arrInvoicesToPay);
                    setTimeout(function(){
                        hideLoadingWindow();        //hide loading window
                    }, 3000);
                },
                error: function(data){
                    showErrorWindow('Invoices not paid');
                    var errors = data.responseJSON;
                    console.log(errors);
                    return false;
                }
            });
            return false;
        });

        function hidePaidInvoices(arrPaidInvoices){
            if(arrPaidInvoices.length >= 1){
                $.each(arrPaidInvoices, function(index, invoiceID) {
                    // $('.invoices-data'+invoiceID).hide();
                    // $('.invoices-data'+invoiceID).fadeOut("slow");
                    $('.invoices-data'+invoiceID).remove();
                });
            }
        }

        $(".make-pay").click(function(event){
            $('#trans-err').hide();
            $('.styled-checkbox').prop('checked', false);
            $('#payment_calculator').html('0.00');
            $('#payment_amount').html('0.00');
            labID = $(this).attr('labid');

            getInvoicesByDate();
        });


        
    });

    
</script>

@endpush



@endsection