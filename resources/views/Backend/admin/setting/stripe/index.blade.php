@extends('Backend.admin.dashboard.master')

@section('content')
    <div class="page-content">
        @include('Backend.admin.section.breadcrumb', [
            'title' => 'Setting',
            'subtitle' => 'Stripe Setting',
        ])

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h5 class="card-title mb-4">Configure Stripe (PaymentGateway)</h5>

                <form id="stripeConfigForm" action="{{ route('admin.stripeSetting.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="publishableKey" class="form-label">Publishable Key</label>
                        <input type="text" class="form-control @error('publish_key') is-invalid @enderror"
                            id="publishableKey" name="publish_key" placeholder="Enter stripe publishable key"
                            value="{{ old('publish_key', $stripeSetting->publish_key ?? '') }}">
                        @error('publish_key')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="secretKey" class="form-label">Secret Key</label>
                        <input type="text" class="form-control @error('secret_key') is-invalid @enderror" id="secretKey"
                            name="secret_key" placeholder="Enter stripe secret key"
                            value="{{ old('secret_key', $stripeSetting->secret_key ?? '') }}">
                        @error('secret_key')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection
