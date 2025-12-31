@extends('Backend.admin.dashboard.master')

@section('content')
    <div class="page-content">
        @include('Backend.admin.section.breadcrumb', [
            'title' => 'Seting',
            'subtitle' => 'Google Setting',
        ])

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h5 class="card-title mb-4">Configure Google </h5>

                <form id="stripeConfigForm" action="{{ route('admin.googleSetting.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="client_id" class="form-label">GOOGLE_CLIENT_ID</label>
                        <input type="text" class="form-control @error('client_id') is-invalid @enderror" id="client_id"
                            name="client_id" placeholder="Enter Google client id"
                            value="{{ old('client_id', $google->client_id ?? '') }}">
                        @error('client_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="secretKey" class="form-label">GOOGLE_CLIENT_SECRET</label>
                        <input type="text" class="form-control @error('secret_key') is-invalid @enderror" id="secretKey"
                            name="secret_key" placeholder="Enter Google secret key"
                            value="{{ old('secret_key', $google->secret_key ?? '') }}">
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
