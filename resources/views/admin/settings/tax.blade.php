@extends('admin.settings.settings_frame')

@section('setting')

<div id="tab6_content">
    <div class="row payment-container">
        <div class="col-12">
            <form class="form-account" method="POST" action='{{ route("admin.settings.updateTax") }}'>
                @csrf
                <div class="form-body">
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

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tax">Tax Percentage</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" id="tax" name="tax" 
                                    value="{{ $settings->tax }}">
                                
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-9 text-center">
                            <button type="submit" class="btn btn-secondary">Save</button>
                        </div>
                    </div>

                </div>
            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function () {
        $("#tab7_content").show();
        $("#tab7").addClass("active");
    });
</script>
@endpush

@endsection