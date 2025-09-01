@extends('admin.settings.settings_frame')

@section('setting')

<div id="tab4_content">
    <div class="row payment-container">
        <div class="col-8">
            <h5 class="mt-1">Bank Account</h5>
            <form class="form-account" method="POST" action='{{ route("admin.settings.update_bank_account") }}'>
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
                                <label for="bname">Bank Name</label>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="text" class="form-control" id="bank_name" name="bank_name" value="{{ $settings->bank_name }}">
                                {{-- <p class="text-right help"><small class="text-muted">Change</small> --}}
                                </p>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="aname">Account Name</label>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="text" class="form-control" id="bank_account_name" name="bank_account_name" value="{{ $settings->bank_account_name  }}">
                                {{-- <p class="text-right help"><small class="text-muted">Change</small> --}}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="anum">Account Number</label>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="text" class="form-control" id="bank_account_number" name="bank_account_number" value="{{ $settings->bank_account_number  }}">
                                {{-- <p class="text-right help"><small class="text-muted">Change</small> --}}
                                </p>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="inum">IBAN Number</label>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="text" class="form-control" id="bank_iban_number" name="bank_iban_number" value="{{ $settings->bank_iban_number  }}">
                                {{-- <p class="text-right help"><small class="text-muted">Change</small> --}}
                                </p>
                            </div>
                        </div>

                        {{-- <div class="col-md-3">
                            <div class="form-group">
                                <label for="inum">Lab On Click Fees</label>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <input type="text" class="form-control" id="loc_fees" name="loc_fees" value="{{ $settings->loc_fees  }}">
                                </p>
                            </div>
                        </div> --}}

                        <div class="col-9 text-center">
                            {{-- <button type="button" class="btn btn-white">Cancel</button> --}}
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
        $("#tab4_content").show();
        $("#tab4").addClass("active");
    });
</script>
@endpush

@endsection