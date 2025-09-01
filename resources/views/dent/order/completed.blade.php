@extends('dent.layouts.main')

@section('content')
<div class="row order-completed">
    <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
        &nbsp;
    </div>


    <div class="col-lg-6 col-md-4 col-sm-12 col-xs-12">
        <div class="card">
            <div class="card-content collapse show validation-wrapper">
                <div class="card-body enclose-with">
                    <div class="form-group" style="min-height:450px">
                         <h5>Completed !</h5> 
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 msg">
                            Your Order have been sent to the lab
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 dent-img">
                            <a href="{{route('dent.order.chooseProfile')}}">
                                    <img src="{{ asset('images/completed.png') }}">
                            </a>
                            
                       </div>
                </div>
            </div>
        </div>


    </div>
</div>


<div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
    &nbsp;
</div>

</div>


@push('scripts')
<script>
    ////////////Choose lab///////
// $(document).ready(function () {
//     $('.one-lab').click(function (e) {
//         e.preventDefault();
//         var labID = this.id.replace(/^(lab)/, "");
//         $('.one-lab').removeClass('active');
//         $('#'+this.id).addClass('active');
        
//         $('#oLabID').val(labID);
//     });



//     $('.nxt-btn').click(function (e) {
//         var labID = $('#oLabID').val();
//         if(labID == ''){
//             return false;
//         }



//         $( "#chooseOrderFrm" ).submit();
//         return false;
//     });
// });
/////////////////////////////////

</script>


@endpush




@endsection