@extends('Backend.user.master')
@section('content')
    <div class="row" id="wishlist-container">

        {{-- ajax data load --}}

        {{-- end ajax --}}

        <div class="results-info text-center mb-3"></div>

        <div class="text-center py-3">
            <nav aria-label="Page navigation example" class="pagination-box">
                <ul class="pagination justify-content-center" id="pagination-box">
                    {{-- {{ $wishlist->links() }} --}}
                </ul>
            </nav>
        </div>



    </div>
@endsection
@push('scripts')
    {{-- script inclusion --}}
    <script src="{{ asset('customjs/user/wishlist.js') }}"></script>
    <script src="{{ asset('customjs/cart/index.js') }}"></script>
@endpush
