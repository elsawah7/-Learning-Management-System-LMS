@extends('frontend.master')

@section('content')
    @include('frontend.section.breadcrumb', [
        'title' => 'Shopping Cart',
    ])

    {{-- placeholder for cart area --}}

    <div id="cart-main-content">
        {{-- the content will be loaded here using ajax --}}
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('customjs/cart/index.js') }}"></script>
@endpush
