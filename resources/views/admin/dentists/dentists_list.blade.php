@extends('admin.layouts.main')

@section('content')






<div class="app-content content content-orders content-invoice">
    <div class="content-wrapper background-container">
        <div class="content-header row">



            <div class="content-header-left col-12">
                <div class="row breadcrumbs-top">
                    <div class="col-md-6 col-12">
                        <div class="filters">
                            <a data-toggle="modal" data-target="#sort-destist">Dentist</a>
                            <a class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">Status</a>
                            <div class="dropdown-menu arrow dropdown-status">
                                <input type="hidden" id="fltr_status_val" value="@if(app('request')->input('st')
                                        != null){{app('request')->input('st')}}@endif" />
                                <button class="dropdown-item filter-status" type="button" data-stid="0">All</button>
                                <button class="dropdown-item filter-status" type="button" data-stid="1">Active</button>
                                <button class="dropdown-item filter-status" type="button"
                                    data-stid="2">suspended</button>
                                <button class="dropdown-item filter-status" type="button" data-stid="3">Deleted</button>
                            </div>

                            {{-- <a>Email</a> --}}
                            {{-- <a><img class="small" src="../app-assets/images/icons/printer.png"></a> --}}
                            <a data-toggle="modal" data-target="#sort-by">
                                <img src="{{ asset('app-assets/images/icons/sort.png') }}"></a>

                            <a id="export-excel" style="margin-left:0px">
                                <img class="small" src="{{ asset('app-assets/images/icons/excel.png') }}">
                            </a>

                        </div>

                    </div>
                    <div class="col-md-3 col-12">
                        <div class="status">
                            <a class="status-green updateDentStatusMulti" id="1">Activate</a>
                            <a class="status-gray updateDentStatusMulti" id="2">Suspend</a>
                            <a class="status-red updateDentStatusMulti" id="3">Delete</a>
                        </div>
                    </div>

                    <div class="col-md-2 col-12">
                        <a class="add-new-dentist" data-toggle="modal" data-target="#add-new-dentist">+Add new
                            dentist</a>
                    </div>
                </div>
            </div>

        </div>

        <div class="content-body">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-9">

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped mb-0 table-invoice table-status">
                            <thead>
                                <tr>
                                    <th>
                                        <div>
                                            <input name="check-name" class="styled-checkbox" id="styled-checkbox-0"
                                                type="checkbox" value="0">
                                            <label for="styled-checkbox-0"></label>
                                        </div>
                                    </th>
                                    <th style="width: 151px;">Dentist Name</th>
                                    <th>Email</th>
                                    <th>Phone Number</th>
                                    <th>Number of orders</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>

                                @if(!empty($dentists))
                                @foreach ($dentists as $dentist)

                                <tr>
                                    <th>
                                        <div>
                                            <input class="styled-checkbox dentCheck"
                                                id="styled-checkbox-{{$dentist->id}}" type="checkbox"
                                                value="{{$dentist->id}}" name="arr_dents[]">
                                            <label for="styled-checkbox-{{$dentist->id}}"></label>
                                        </div>
                                    </th>


                                    <td class="show-dent-info" data-toggle="modal" data-target="#dentist-name"
                                        data-dentinfo="{{json_encode($dentist)}}"
                                        data-mobile="{{$dentist->user->mobile}}" data-email="{{$dentist->user->email}}"
                                        data-totamount="@if($dentist->total_amount > 0) {{$dentist->total_amount}} @else 0 @endif"
                                        data-tottrans="{{$dentist->orders->where('status_id', '>=', 2)->count()}}">
                                        {{$dentist->first_name . ' ' . $dentist->last_name}}</td>
                                    <td>{{$dentist->user->email}}</td>
                                    <td>{{$dentist->user->mobile}}</td>
                                    <td>{{$dentist->orders->where('status_id', '>=', 2)->count()}}</td>
                                    <td>@if($dentist->total_amount > 0) {{$dentist->total_amount}} @else 0
                                        @endif<small>SAR</small></td>
                                    <td class="status">

                                        <input type="hidden" id="old_status_{{$dentist->id}}"
                                            value="{{$dentist->status_id}}" />
                                        <div class="select updateDentStatusSelect">
                                            @if($dentist->status_id == 1)
                                            @php $cls = 'greenText' @endphp
                                            @elseif($dentist->status_id == 2)
                                            @php $cls = 'grayText'@endphp
                                            @elseif($dentist->status_id == 3)
                                            @php $cls = 'redText' @endphp
                                            @endif

                                            <select onchange="this.className=this.options[this.selectedIndex].className"
                                                class="{{$cls}}" id="dentStatusSelect{{$dentist->id}}">

                                                <option class="greenText updateDentStatus canDel{{$dentist->id}}"
                                                    value="1" dentid="{{$dentist->id}}" @if($dentist->status_id == 1)
                                                    selected @endif @if($dentist->status_id == 3) style="display:none"
                                                    @endif>active</option>
                                                <option class="grayText updateDentStatus canDel{{$dentist->id}}"
                                                    value="2" dentid="{{$dentist->id}}" @if($dentist->status_id == 2)
                                                    selected @endif @if($dentist->status_id == 3) style="display:none"
                                                    @endif>Suspended</option>

                                                <option class="redText updateDentStatus" value="3"
                                                    dentid="{{$dentist->id}}" @if($dentist->status_id == 3) selected
                                                    @endif>Deleted</option>
                                            </select>
                                        </div>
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
                            <h3>Activated Dentists</h3>
                            <p>
                                <label id="actv_dent">{{$dentists->where('status_id',1)->count()}}</label>
                                <span>Dentists</span>
                            </p>
                        </div>
                        <div>
                            <h3>Suspended Dentists</h3>
                            <p>
                                <label id="susp_dent">{{$dentists->where('status_id',2)->count()}}</label>
                                <span>Dentists</span>
                            </p>
                        </div>
                        <div>
                            <h3>Deleted Dentists</h3>
                            <p>
                                <label id="del_dent">{{$dentists->where('status_id',3)->count()}}</label>
                                <span>Dentists</span>
                            </p>
                        </div>
                        <hr>
                        <div>
                            <h3>Total Amount</h3>
                            <p>
                                <label id="tot_amount">{{$dentists->sum('total_amount')}}</label>
                                <span>SAR</span></p>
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

        $('.filter-status').click(function(event){
            event.preventDefault();
            var e = $(this);
            $('#fltr_status_val').val(e.data('stid'));

            var sortFilterParams = collectSortFilterParams();
            document.location.href = '{{url("admin/dentists")}}' + sortFilterParams;
        });

        $('.order-sort-filter-btn').click(function(){
            var sortFilterParams = collectSortFilterParams();
            document.location.href = '{{url("admin/dentists")}}' + sortFilterParams;
        });

        $('#export-excel').click(function(){
            var sortFilterParams = collectSortFilterParams();
            if(sortFilterParams != ''){
                document.location.href = '{{url("admin/dentists")}}' + sortFilterParams + '&export=yes';
            }else{
                document.location.href = '{{url("admin/dentists")}}' + '?export=yes';
            }
        }); 

        function collectSortFilterParams(){
            ////sort////
            var sortVal =  $("input[name='sort_by']:checked").val();
            var sortParam = sortVal != null ? "s=" + sortVal : "";
            //////////

            /////dent////
            var dents = [];
            $.each($("input[name='filter-dents']:checked"), function(){
                dents.push($(this).val());
            });
            var dentParam = dents.length > 0 ? "d=" + dents.join(",") : "";
            /////////////

            ////Status////
            var statustVal =  $("#fltr_status_val").val();
            var statusParam = statustVal != 0 ? "st=" + statustVal : "";
            //////////

           
            var finalParams = "";
            if(sortParam != ""){
                finalParams += (sortParam + "&") ;
            }
            if(dentParam != ""){
                finalParams += (dentParam + "&") ;
            }
            if(statusParam != ""){
                finalParams += (statusParam + "&") ;
            }

            finalParams = finalParams.replace(/&\s*$/, "");     //remove the last (&)
            return finalParams != "" ? "?" + finalParams : "" ;
        }

        $('.show-dent-info').click(function(event){
                event.preventDefault();
                var e = $(this);
                
                $('#dentist-name #dent_id').val(e.data('dentinfo').id);
                $('#dentist-name #full_name').html(e.data('dentinfo').full_name);
                $('#dentist-name #fname').val(e.data('dentinfo').first_name);
                $('#dentist-name #lname').val(e.data('dentinfo').last_name);
                $('#dentist-name #Phone').val((e.data('mobile')).replace('+966',''));
                $('#dentist-name #email').val(e.data('email'));
                $('#dentist-name #totamount').html(e.data('totamount'));
                $('#dentist-name #tottrans').html(e.data('tottrans'));
        });

        $(".updateDentStatusSelect").change(function(event){
            event.preventDefault();
            var e = $(this);
            var statusID =  $(this).find('option:selected').val() ;
            var dentID =   $(this).find('option:selected').attr('dentid');

            if(statusID == 3){
                if (!confirm('Are you sure you want to delete this dentist?')) {
                    var oldStatusID = $('#old_status_' + dentID).val();
                    if(oldStatusID == 1){
                        var clsName = 'greenText' ;
                    }else if(oldStatusID == 2){
                        var clsName = 'grayText' ;
                    }else if(oldStatusID == 3){
                        var clsName = 'redText' ;
                    }
                    $("#dentStatusSelect"+dentID).attr('class', clsName);
                    $("#dentStatusSelect"+dentID).val(oldStatusID);
                    return false;
                }
            }
            showLoadingWindow();        //show loading window
            $.ajax({
                type:'POST',
                url:'{{url("admin/dentists/updateStatus")}}',
                data:{
                    'dentID':dentID, 
                    'statusID':statusID,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(data){
                    showSavedInLoadingWindow();         //show saved
                    updateTotals(dentID, statusID);
                    if(statusID == 3){
                        $('.canDel'+dentID).hide();
                    }
                    setTimeout(function(){
                        hideLoadingWindow();        //hide loading window
                    }, 3000);                   
                },
                error: function(data){
                    showErrorWindow('Status Not Updated');
                    return false;
                    // var errors = data.responseJSON;
                    // console.log(errors);
                }
            });
            return false;
        });

        function updateTotals(dentID, newStatusID){
            var oldStatusID = $('#old_status_' + dentID).val();
            $('#old_status_' + dentID).val(newStatusID);


            if(oldStatusID == 1 && newStatusID == 2){    //if old Activated and new (Suspended)
                $('#actv_dent').html(parseInt($('#actv_dent').html()) - 1);
                $('#susp_dent').html(parseInt($('#susp_dent').html()) + 1);
            }else if(oldStatusID == 1 && newStatusID == 3){    //if old Activated and new (Deleted)
                $('#actv_dent').html(parseInt($('#actv_dent').html()) - 1);
                $('#del_dent').html(parseInt($('#del_dent').html()) + 1);            
            }else if(oldStatusID == 2 && newStatusID == 1){    //if old Susbened and new (Activated)
                $('#susp_dent').html(parseInt($('#susp_dent').html()) - 1);
                $('#actv_dent').html(parseInt($('#actv_dent').html()) + 1);            
            }else if(oldStatusID == 2 && newStatusID == 3){    //if old Susbened and new (Deleted)
                $('#susp_dent').html(parseInt($('#susp_dent').html()) - 1);
                $('#del_dent').html(parseInt($('#del_dent').html()) + 1);            
            }else if(oldStatusID == 3 && newStatusID == 1){    //if old Deleted and new (Activated)
                $('#del_dent').html(parseInt($('#del_dent').html()) - 1);
                $('#actv_dent').html(parseInt($('#actv_dent').html()) + 1);            
            }else if(oldStatusID == 3 && newStatusID == 2){    //if old Deleted and new (Susbened)
                $('#del_dent').html(parseInt($('#del_dent').html()) - 1);
                $('#susp_dent').html(parseInt($('#susp_dent').html()) + 1);            
            }
        }

        $(".updateDentStatusMulti").click(function(event){
            event.preventDefault();
            var e = $(this);
            var statusID = e.attr('id');
            var dents = "" ;
            if(statusID == 3){
                if (!confirm('Are you sure you want to delete the selected dentists?')) {
                    $('.dentCheck:checkbox:checked').each(function () {
                        $(this).prop( "checked", false );
                    });
                    return false;
                }
            }
            
            var arrDents = [];
            $('.dentCheck:checkbox:checked').each(function () {
                arrDents.push($(this).val());
            });

            if(arrDents.length == 0){       //if no dents selected
                showErrorWindow('Must select at least one dentist');
                return false;
            }

            dents = JSON.stringify(arrDents);

            showLoadingWindow();        //show loading window
            $.ajax({
                type:'POST',
                url:'{{url("admin/dentists/updateStatusMulti")}}',
                data:{
                    'dents':dents, 
                    'statusID':statusID,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(data){
                    showSavedInLoadingWindow('Status Updated');         //show saved

                    ///update the dents status select
                    $.each(arrDents, function(key, dentID) {
                        var oldStatusID = $('#old_status_' + dentID).val();
                        if(oldStatusID != 3){
                            if(statusID == 1){
                                var clsName = 'greenText' ;
                            }else if(statusID == 2){
                                var clsName = 'grayText' ;
                            }else if(statusID == 3){
                                var clsName = 'redText' ;
                            }
                            $("#dentStatusSelect"+dentID).attr('class', clsName);
                            $("#dentStatusSelect"+dentID).val(statusID);

                            if(oldStatusID != statusID){
                                updateTotals(dentID, statusID);
                                if(statusID == 3){
                                    $('.canDel'+dentID).hide();
                                }
                            }  
                        }                 
                    });
                    //////////////////////////////

                    setTimeout(function(){
                        hideLoadingWindow();        //hide loading window
                    }, 3000);
                },
                error: function(data){
                    showErrorWindow('Status Not Updated');
                    return false;
                    // var errors = data.responseJSON;
                    // console.log(errors);
                }
            });
            return false;

            //alert(dents);
            // console.log(JSON.stringify(arrDents));
        });

        $("#add-new-dentist .btn-discard").click(function(event){
            $('#add-new-dentist form').trigger("reset");
        });
        
    });
   
</script>

@endpush



@endsection