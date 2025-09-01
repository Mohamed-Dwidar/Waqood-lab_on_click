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
                        {{-- <a class="add-new-dentist add-new-lab" data-toggle="modal" data-target="#add-new-lab">+Add new lab</a> --}}
                        <a href="{{route('admin.labs.add')}}" class="add-new-dentist add-new-lab">+Add new lab</a>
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
                                    <th>Lab Name</th>
                                    <th>Email</th>
                                    <th>Phone Number</th>
                                    <th>Number of orders</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>

                                @if(!empty($labs))
                                @foreach ($labs as $lab)
                                <?php if(empty($lab->user)) continue ; ?>
                                <tr>
                                    <th>
                                        <div>
                                            <input class="styled-checkbox labCheck" id="styled-checkbox-{{$lab->id}}"
                                                type="checkbox" value="{{$lab->id}}" name="arr_labs[]">
                                            <label for="styled-checkbox-{{$lab->id}}"></label>
                                        </div>
                                    </th>


                                    <td class="lab-name" id="{{$lab->id}}">{{$lab->name}}</td>
                                    <td>{{$lab->user->email}}</td>
                                    <td>{{$lab->user->mobile}}</td>
                                    <td>{{$lab->orders->where('status_id', '>=', 2)->count()}}</td>
                                    <td>@if($lab->total_amount > 0) {{$lab->total_amount}} @else 0
                                        @endif<small>SAR</small></td>
                                    <td class="status">
                                        <input type="hidden" id="old_status_{{$lab->id}}" value="{{$lab->status_id}}" />

                                        <div class="select updateDentStatusSelect">
                                            @if($lab->status_id == 1)
                                            @php $cls = 'greenText' @endphp
                                            @elseif($lab->status_id == 2)
                                            @php $cls = 'grayText'@endphp
                                            @elseif($lab->status_id == 3)
                                            @php $cls = 'redText' @endphp
                                            @endif

                                            <select onchange="this.className=this.options[this.selectedIndex].className"
                                                class="{{$cls}}" id="labStatusSelect{{$lab->id}}">
                                                <option class="greenText updateDentStatus canDel{{$lab->id}}" value="1"
                                                    labid="{{$lab->id}}" @if($lab->status_id == 1)
                                                    selected @endif @if($lab->status_id == 3) style="display:none" @endif>active</option>
                                                <option class="grayText updateDentStatus canDel{{$lab->id}}" value="2" labid="{{$lab->id}}"
                                                    @if($lab->status_id == 2)
                                                    selected @endif @if($lab->status_id == 3) style="display:none" @endif>Suspended</option>
                                                <option class="redText updateDentStatus" value="3" labid="{{$lab->id}}"
                                                    @if($lab->status_id == 3) selected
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
                            <h3>Activated Labs</h3>
                            <p>
                                <label id="actv_lab">{{$labs->where('status_id',1)->count()}}</label>
                                <span>Labs</span>
                            </p>
                        </div>
                        <div>
                            <h3>Suspended Labs</h3>
                            <p>
                                <label id="susp_lab">{{$labs->where('status_id',2)->count()}}</label>
                                <span>Labs</span>
                            </p>
                        </div>
                        <div>
                            <h3>Deleted Labs</h3>
                            <p>
                                <label id="del_lab">{{$labs->where('status_id',3)->count()}}</label>
                                <span>Labs</span>
                            </p>
                        </div>
                        <hr>
                        <div>
                            <h3>Total Amount</h3>
                            <p>{{$labs->sum('total_amount')}}<span>SAR</span></p>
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
            document.location.href = '{{url("admin/labs")}}' + sortFilterParams;
        });

        $('.order-sort-filter-btn').click(function(){
            var sortFilterParams = collectSortFilterParams();
            document.location.href = '{{url("admin/labs")}}' + sortFilterParams;
        });

        $('#export-excel').click(function(){
            var sortFilterParams = collectSortFilterParams();
            if(sortFilterParams != ''){
                document.location.href = '{{url("admin/labs")}}' + sortFilterParams + '&export=yes';
            }else{
                document.location.href = '{{url("admin/labs")}}' + '?export=yes';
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
            var statustVal =  $("#fltr_status_val").val();
            var statusParam = statustVal != 0 ? "st=" + statustVal : "";
            //////////

           
            var finalParams = "";
            if(sortParam != ""){
                finalParams += (sortParam + "&") ;
            }
            if(labParam != ""){
                finalParams += (labParam + "&") ;
            }
            if(statusParam != ""){
                finalParams += (statusParam + "&") ;
            }

            finalParams = finalParams.replace(/&\s*$/, "");     //remove the last (&)
            return finalParams != "" ? "?" + finalParams : "" ;
        }
 
        $(".updateDentStatusSelect").change(function(event){
            event.preventDefault();
            var e = $(this);
            var statusID =  $(this).find('option:selected').val() ;
            var labID =   $(this).find('option:selected').attr('labid');

            if(statusID == 3){
                if (!confirm('Are you sure you want to delete this Lab?')) {
                    var oldStatusID = $('#old_status_' + labID).val();
                    if(oldStatusID == 1){
                        var clsName = 'greenText' ;
                    }else if(oldStatusID == 2){
                        var clsName = 'grayText' ;
                    }else if(oldStatusID == 3){
                        var clsName = 'redText' ;
                    }
                    $("#labStatusSelect"+labID).attr('class', clsName);
                    $("#labStatusSelect"+labID).val(oldStatusID);
                    return false;
                }
            }
            return false;
            showLoadingWindow();        //show loading window
            $.ajax({
                type:'POST',
                url:'{{url("admin/labs/updateStatus")}}',
                data:{
                    'labID':labID, 
                    'statusID':statusID,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(data){
                    showSavedInLoadingWindow();         //show saved
                    updateTotals(labID, statusID);
                    if(statusID == 3){
                        $('.canDel'+labID).hide();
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

        function updateTotals(labID, newStatusID){
            var oldStatusID = $('#old_status_' + labID).val();
            $('#old_status_' + labID).val(newStatusID);

            if(oldStatusID == 1 && newStatusID == 2){    //if old Activated and new (Suspended)
                $('#actv_lab').html(parseInt($('#actv_lab').html()) - 1);
                $('#susp_lab').html(parseInt($('#susp_lab').html()) + 1);
            }else if(oldStatusID == 1 && newStatusID == 3){    //if old Activated and new (Deleted)
                $('#actv_lab').html(parseInt($('#actv_lab').html()) - 1);
                $('#del_lab').html(parseInt($('#del_lab').html()) + 1);            
            }else if(oldStatusID == 2 && newStatusID == 1){    //if old Susbened and new (Activated)
                $('#susp_lab').html(parseInt($('#susp_lab').html()) - 1);
                $('#actv_lab').html(parseInt($('#actv_lab').html()) + 1);            
            }else if(oldStatusID == 2 && newStatusID == 3){    //if old Susbened and new (Deleted)
                $('#susp_lab').html(parseInt($('#susp_lab').html()) - 1);
                $('#del_lab').html(parseInt($('#del_lab').html()) + 1);            
            }else if(oldStatusID == 3 && newStatusID == 1){    //if old Deleted and new (Activated)
                $('#del_lab').html(parseInt($('#del_lab').html()) - 1);
                $('#actv_lab').html(parseInt($('#actv_lab').html()) + 1);            
            }else if(oldStatusID == 3 && newStatusID == 2){    //if old Deleted and new (Susbened)
                $('#del_lab').html(parseInt($('#del_lab').html()) - 1);
                $('#susp_lab').html(parseInt($('#susp_lab').html()) + 1);            
            }
        }

        $(".updateDentStatusMulti").click(function(event){
            event.preventDefault();
            var e = $(this);
            var statusID = e.attr('id');
            var labs = "" ;
            if(statusID == 3){
                if (!confirm('Are you sure you want to delete the selected Labs ?')) {
                    $('.labCheck:checkbox:checked').each(function () {
                        $(this).prop( "checked", false );
                    });
                    return false;
                }
            }
            
            var arrDents = [];
            $('.labCheck:checkbox:checked').each(function () {
                arrDents.push($(this).val());
            });

            if(arrDents.length == 0){       //if no labs selected
                showErrorWindow('Must select at least one lab');
                return false;
            }

            labs = JSON.stringify(arrDents);

            showLoadingWindow();        //show loading window
            $.ajax({
                type:'POST',
                url:'{{url("admin/labs/updateStatusMulti")}}',
                data:{
                    'labs':labs, 
                    'statusID':statusID,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(data){
                    showSavedInLoadingWindow('Status Updated');         //show saved

                    ///update the labs status select
                    $.each(arrDents, function(key, labID) {
                        var oldStatusID = $('#old_status_' + labID).val();
                        if(oldStatusID != 3){
                            if(statusID == 1){
                                var clsName = 'greenText' ;
                            }else if(statusID == 2){
                                var clsName = 'grayText' ;
                            }else if(statusID == 3){
                                var clsName = 'redText' ;
                            }
                            $("#labStatusSelect"+labID).attr('class', clsName);
                            $("#labStatusSelect"+labID).val(statusID);

                            if(oldStatusID != statusID){
                                updateTotals(labID, statusID);
                                if(statusID == 3){
                                    $('.canDel'+labID).hide();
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

            //alert(labs);
            // console.log(JSON.stringify(arrDents));
        });

        $("td.lab-name").click(function(){
            document.location.href = "{{route('admin.labs.edit')}}" + '?id=' + this.id;
        });
    });
   
</script>

@endpush



@endsection