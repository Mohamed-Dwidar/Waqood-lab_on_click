@extends('admin.settings.settings_frame')

@section('setting')

<div id="tab5_content">
    <div class="row tech-container service-container">
        <div class="col-12">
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
        </div>

        <div class="col-6">
            <h2>Services List</h2>
            <div class="vertical-scroll scroll-example height-600">
                <div class="table-responsive vertical-scroll scroll-example height-500">
                    <table class="table mb-0">
                        <tbody>
                            @if(!empty($services))
                            @foreach ($services as $service)
                            <tr>
                                <td>{{$service->full_name}}</td>
                                <td>{{$service->labs->where('is_available',1)->count()}}<small>lab</small></td>
                                <td>
                                    <label class="switch" for="checkbox{{$service->id}}">
                                        {{-- <input type="checkbox" id="checkbox" value="1" @if($service->is_available == 1)
                                        checked @endif/> --}}
                                        <input type="checkbox" class="updateServiceAvailabilty"
                                            id="checkbox{{$service->id}}" servid="{{$service->id}}"
                                            @if($service->is_available == 1)
                                        checked @endif>
                                        <div class="slider round"></div>
                                    </label>
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
        <div class="col-6">
            <h2>Add new Service</h2>
            <div class="card text-center card-show-service">
                <div class="card-content">
                    <div class="card-body">
                        <div class="form-group">
                            <a class="icon-add-service"><img
                                    src="{{asset('app-assets/images/icons/noun_Plus_669265.svg')}}"></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hide card-add-service customer-drop">
                <div class="card add-tech add-promo add-service">
                    <div class="card-block">
                        <div class="card-body">
                            <form class="form-accoulnt" method="POST"
                                action='{{ route("admin.settings.addNewService") }}'>
                                @csrf
                                <input type="hidden" id="service_id" name="service_id" value="0" />
                                <input type="hidden" id="category_id" name="category_id" value="0" />
                                <input type="hidden" id="new_cat" name="new_category" value="" />
                                <div class="row">
                                    <div class="col-4">
                                        <label for="Sname">Service Name</label>
                                    </div>
                                    <div class="col-8">
                                        <fieldset class="form-group">
                                            <input type="text" class="form-control" id="Sname" name="option_name"
                                                readonly>
                                        </fieldset>
                                    </div>


                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="select-Sname">Main Service Name</label>
                                        </div>
                                    </div>
                                    <div class="col-8 main-service-dv">
                                        <div class="form-group">
                                            <select id="mainService" name="service">
                                                @foreach (($services_top->where('id','!=',1)) as $service)
                                                <option value="{{$service->id}}" @if($service->id == 2) selected
                                                    @endif>{{$service->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    @foreach (($services_top->where('id','!=',1)) as $service)
                                    @php
                                    if(in_array($service->id, [2,3])){
                                    $cat_label = 'Type of Restoration';
                                    }elseif($service->id == 4){
                                    $cat_label = 'Type';
                                    }else{
                                    $cat_label = 'Base Material';
                                    }
                                    @endphp

                                    <div class="cat{{$service->id}} col-4 hide">
                                        <div class="form-group">
                                            <label for="cat{{$service->id}}">{{$cat_label}}</label>
                                        </div>
                                    </div>

                                    <div class="cat{{$service->id}} col-8 cat-dv hide">
                                        <div class="form-group group-rest">
                                            <select id="cat{{$service->id}}">

                                                @foreach ($service->categories as $serv_cats)
                                                @php
                                                if($serv_cats->id == 12) continue;
                                                @endphp
                                                <option value="{{$serv_cats->id}}">{{$serv_cats->name}}</option>
                                                @endforeach

                                                @if(in_array($service->id, [2,3]))
                                                <option value="new">Add New Type Of Restoration</option>
                                                @endif

                                            </select>
                                        </div>
                                    </div>

                                    @if(in_array($service->id, [2,3]))
                                    <div class="new-cat{{$service->id}} col-4 hide">
                                        <label for="new-cat{{$service->id}}">New Type</label>
                                    </div>
                                    <div class="new-cat{{$service->id}} col-8 hide">
                                        <fieldset class="form-group">
                                            <input type="text" class="form-control" id="new-cat{{$service->id}}"
                                                name="category">
                                        </fieldset>
                                    </div>
                                    @endif


                                    <div class="opt{{$service->id}} col-4 hide">
                                        @php
                                        if(in_array($service->id, [2,3])){
                                        $option_label = 'Material';
                                        }elseif($service->id == 4){
                                        $option_label = 'Base Material';
                                        }else{
                                        $option_label = 'Type';
                                        }

                                        //$option_label = in_array($service->id, [2,3]) ? 'Material' : 'Type';
                                        @endphp
                                        <label for="option{{$service->id}}">{{$option_label}}</label>
                                    </div>
                                    <div class="opt{{$service->id}} col-8 opt-dv hide">
                                        <fieldset class="form-group">
                                            <input type="text" class="form-control optionNew"
                                                id="option{{$service->id}}" catid="" catname="" name="option">
                                        </fieldset>
                                    </div>

                                    @endforeach



                                    <div class="col-12 mt-1">
                                        <button type="sumbit" class="btn btn-secondary btn-block btn-add-tech">Add
                                            New Service</button>
                                    </div>
                                </div>
                            </form>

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
        $("#tab5_content").show();
        $("#tab5").addClass("active");
        $("#upload-tmp-input").change(function () {
            $("#upload-tmp-frm").submit();
        });

        $(".updateServiceAvailabilty").change(function(event){
            event.preventDefault();
            var e = $(this);

            var isAvailable = 0 ;
            if($('#'+this.id).is(":checked")){ 
                isAvailable = 1 ;
            }
            var servID =  $('#'+this.id).attr('servid');
            var msg = (isAvailable == 1) ? "Service set as available" : "Service set as not available" ;
            
            showLoadingWindow();        //show loading window
            $.ajax({
                type:'POST',
                url:'{{url("admin/settings/updateServiceAvailabilty")}}',
                data:{
                    'servID':servID, 
                    'isAvailable':isAvailable,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(data){
                    showSavedInLoadingWindow(msg);         //show saved
                    setTimeout(function(){
                        hideLoadingWindow();        //hide loading window
                    }, 3000);
                   
                },
                error: function(data){
                    showErrorWindow('Service Not Updated');
                    return false;
                    // var errors = data.responseJSON;
                    // console.log(errors);
                }
            });
            return false;
        });

        var serviceID = $(".add-service .main-service-dv #mainService option:selected").val();
        var catID = 0 ;
        showHideCatsOpts();
        
        $('.add-service .main-service-dv .select-options li').click(function(e) {
            serviceID = $(".add-service #mainService option:selected").val();
            showHideCatsOpts();
        });

        function showHideCatsOpts(){
            $("div[class^='cat']").hide();
            $("div[class^='opt']").hide();
            $("div[class^='new-cat']").hide();

            $(".cat"+serviceID).show();
            $(".opt"+serviceID).show();
        }

        $('.add-service .main-service-dv .select-options li').click(function(e) {
            //catID = $(".add-service .cat-dv #cat"+serviceID+" option:selected").val() ;

            // $("div[class^='new-cat']").hide();

            // if(catID == 'new'){
            //     $(".new-cat"+serviceID).show();
            // }
            collectUpdateNewOptionName();
        });

        $('.add-service .cat-dv .select-options li').click(function(e) {
            catID = $(".add-service .cat-dv #cat"+serviceID+" option:selected").val() ;
            $("div[class^='new-cat']").hide();

            if(catID == 'new'){
                $(".new-cat"+serviceID).show();
            }
            collectUpdateNewOptionName();
        });


        $('input.optionNew').keyup(function() {
            collectUpdateNewOptionName() ;
        });


        function collectUpdateNewOptionName(){
            serviceID = $(".add-service #mainService option:selected").val();
            var serviceName = $(".add-service #mainService option:selected").text();

            catID = $(".add-service .cat-dv #cat"+serviceID+" option:selected").val() ;
            var catName = $(".add-service .cat-dv #cat"+serviceID+" option:selected").text();        

            $("#service_id").val(serviceID) ;
            $("#category_id").val(catID) ;
            if(catID == 'new'){
                catName = $("#new-cat"+serviceID).val();
                $("#new_cat").val(catName) ;
            }else{
                $("#new_cat").val('') ;
            }

            var typedtext =  $('input#option' + serviceID).val();

            var newOptionName = '' ;
            if(typedtext != ''){
                newOptionName = catName + ' ' + typedtext ;
            }
            // alert(serviceName + ' : ' + catName + ' : ' + typedtext);

            $("#Sname").val(newOptionName);
        }
    });
</script>
@endpush

@endsection