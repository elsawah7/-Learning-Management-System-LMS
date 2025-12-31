@extends('Backend.admin.dashboard.master')

@section('content')
    <div class="page-content">
        @include('Backend.admin.section.breadcrumb', [
            'title' => 'Setting',
            'subtitle' => 'SMTP Setting',
        ])

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h5 class="card-title mb-4">Configure SMTP (Mail)</h5>

                <form id="mailConfigForm" action="{{ route('admin.mailSetting.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="mail" class="form-label">Mail Mailer</label>
                        <input type="text" class="form-control @error('mailer') is-invalid @enderror" id="mail"
                            name="mailer" placeholder="SMTP " value="{{ old('mailer', $mailSetting->mailer ?? '') }}">
                        @error('mailer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="host" class="form-label">Mail Host</label>
                        <input type="text" class="form-control @error('host') is-invalid @enderror" id="host"
                            name="host" placeholder="sandbox.smtp.mailtrap.io"
                            value="{{ old('host', $mailSetting->host ?? '') }}">
                        @error('host')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="port" class="form-label">Mail Port</label>
                        <input type="text" class="form-control @error('port') is-invalid @enderror" id="port"
                            name="port" placeholder="2525" value="{{ old('port', $mailSetting->port ?? '') }}">
                        @error('port')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-4">
                        <label for="username" class="form-label">Mail Username</label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                            name="username" placeholder="Enter mail username"
                            value="{{ old('username', $mailSetting->username ?? '') }}">
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Mail Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                            name="password" placeholder="Enter mail password"
                            value="{{ old('password', $mailSetting->password ?? '') }}">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="encryption" class="form-label">Mail Encryption</label>
                        <input type="encryption" class="form-control @error('encryption') is-invalid @enderror"
                            id="encryption" name="encryption" placeholder="tls"
                            value="{{ old('encryption', $mailSetting->encryption ?? '') }}">
                        @error('encryption')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="from_address" class="form-label">Mail From Address</label>
                        <input type="encryption" class="form-control @error('from_address') is-invalid @enderror"
                            id="from_address" name="from_address" placeholder="info@localhost.com"
                            value="{{ old('from_address', $mailSetting->from_address ?? '') }}">
                        @error('from_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection
