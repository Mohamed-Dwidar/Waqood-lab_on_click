@extends('admin.settings.settings_frame')

@section('setting')

<div id="tab6_content">
    <div class="row payment-container">
        <div class="col-12">
            <h5 class="mt-1">Terms & Conditions</h5>
            <form class="form-account" method="POST" action='{{ route("admin.settings.updateTerms") }}'>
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
                        <div class="col-md-12">
                            <div class="form-group">
                                <textarea name="terms" id="terms" cols="30" rows="15"
                                    class="ckeditor">{{ $settings->terms }}</textarea>
                                </p>
                            </div>
                        </div>

                        <div class="col-9 text-center">
                            <button type="submit" class="btn btn-secondary">Save</button>
                            <a href="{{url('/terms')}}" class="btn btn-white" target="_blank">View</a>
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
        $("#tab6_content").show();
        $("#tab6").addClass("active");
    });
</script>
@endpush

@endsection