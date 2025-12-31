@extends('Backend.admin.dashboard.master')

@section('content')
    <!--end header -->


    <div class="page-content">
        <!--breadcrumb-->
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Order',
            'subtitle' => 'All Orders',
        ])
        <!--end breadcrumb-->

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">

            <h6 class="mb-0 text-uppercase">All Orders</h6>
        </div>

        <hr />
        <div class="card">
            <div class="card-body">


                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Date</th>
                                <th>Transiction Id</th>
                                <th>Amount</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>


                            @foreach ($payments as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, h:i A') }}</td>
                                    <td>{{ $item->transaction_id }}</td>
                                    <td>{{ $item->total_amount }}</td>
                                    <td>{{ $item->payment_type }}</td>
                                    <td>{{ $item->status }}</td>
                                    <td>
                                        <a href="{{ route('admin.order.show', $item->id) }}" class="btn btn-info">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>

                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
