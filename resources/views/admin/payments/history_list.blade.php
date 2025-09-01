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
                            <a class="mr-half">
                                <label>
                                    <?php
                                            $savedDtVal = "" ;
                                            if(app('request')->input('dt') != null){
                                                $svd_data = app('request')->input('dt');
                                                $arr_svd_data = explode('|',$svd_data);
                                                $arr_dt_rang_format = ['start'=>$arr_svd_data[0],'end'=>$arr_svd_data[1]];
                                                $savedDtVal = json_encode($arr_dt_rang_format);
                                            }
                                        ?>
                                    Date<input id="e4" value="{{$savedDtVal}}">
                                </label>
                            </a>
                            <a data-toggle="modal" data-target="#sort-by">
                                <img src="{{ asset('app-assets/images/icons/sort.png') }}"></a>

                            <a id="export-excel" style="margin-left:0px">
                                <img class="small" src="{{ asset('app-assets/images/icons/excel.png') }}">
                            </a>
                        </div>

                    </div>
                    <div class="col-md-3 col-12"></div>

                    <div class="col-md-2 col-12">
                        <a class="add-new-dentist" href="{{route('admin.payments.list_payments')}}">
                            Make a Payment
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
                                    <th style="text-align:center">Invoice Number</th>
                                    <th style="text-align:center">Transaction Number</th>
                                    <th style="text-align:center">Transaction Date</th>
                                    <th style="text-align:center">Paid Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($invoices))
                                @foreach ($invoices as $invoice)
                                <tr>
                                    <td>{{$invoice->lab->name}}</td>
                                    <td style="text-align:center">#{{$invoice->order->order_nu}}</td>
                                    <td style="text-align:center">{{$invoice->transaction_nu}}</td>
                                    <td style="text-align:center">{{$invoice->pay_date}}</td>
                                    <td style="text-align:center">
                                        {{number_format($invoice->net_amount, 2)}}<small>SAR</small></td>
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
                            <h3>Invoices</h3>
                            <p>{{$invoices->count()}}<span>Labs</span></p>
                        </div>
                        <hr>
                        <div>
                            <h3>Total Amount</h3>
                            <p>{{number_format($invoices->sum('net_amount'), 2)}}<span>SAR</span></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>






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
            document.location.href = '{{url("admin/payments/history")}}' + sortFilterParams;
        });

        $('#export-excel').click(function(){
            var sortFilterParams = collectSortFilterParams();
            if(sortFilterParams != ''){
                document.location.href = '{{url("admin/payments/history")}}' + sortFilterParams + '&export=yes';
            }else{
                document.location.href = '{{url("admin/payments/history")}}' + '?export=yes';
            }
        });

        $("#e4").on('change', function() { 
            var sortFilterParams = collectSortFilterParams();
            document.location.href = '{{url("admin/payments/history")}}' + sortFilterParams;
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

            ///////Date////
            if($("#e4").val() != ''){
                var selectedDateRange = JSON.parse($("#e4").val()) ;
                var fromDate = selectedDateRange.start ;
                var toDate = selectedDateRange.end ;
                var dateRangeParam = "dt=" + fromDate   + '|' + toDate;
            }else{
                var dateRangeParam = "";
            }
            
            ///////////////

           
            var finalParams = "";
            if(sortParam != ""){
                finalParams += (sortParam + "&") ;
            }
            if(labParam != ""){
                finalParams += (labParam + "&") ;
            }
            if(dateRangeParam != ""){
                finalParams += (dateRangeParam + "&") ;
            }
            // if(statusParam != ""){
            //     finalParams += (statusParam + "&") ;
            // }
            finalParams = finalParams.replace(/&\s*$/, "");     //remove the last (&)
            
            return finalParams != "" ? "?" + finalParams : "" ;
        }


        
    });

    
</script>

@endpush



@endsection