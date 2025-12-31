@extends('Backend.admin.dashboard.master')

@section('content')
    <div class="page-content">
        @include('backend.admin.section.breadcrumb', [
            'title' => 'Order',
            'subtitle' => 'View Order',
        ])

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
            <h6 class="mb-0 text-uppercase">VIEW ORDER DETAILS</h6>
        </div>

        <div class="row">
            <!-- Left Column - Customer Details -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <img src="{{ $payment_info->photo ?? ($user_info->photo ?? '') }}" alt="Customer Image"
                                class="img-fluid rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Name :</h6>
                            <p class="mb-0">{{ $payment_info->name ?? ($user_info->name ?? 'unknown') }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Email :</h6>
                            <p class="mb-0">
                                {{ $payment_info->email ?? ($user_info->email ?? 'unknown') }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Phone :</h6>
                            <p class="mb-0">{{ $payment_info->phone ?? ($user_info->phone ?? '') }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Address :</h6>
                            <p class="mb-0">{{ $payment_info->address ?? ($user_info->address ?? '') }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Bio :</h6>
                            <p class="mb-0">{{ $user_info->bio ?? '' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Gender :</h6>
                            <p class="mb-0">{{ $user_info->gender ?? '' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Total Amount:</h6>
                            <p class="mb-0">${{ $payment_info->total_amount ?? '' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Payment Type:</h6>
                            <p class="mb-0">{{ $payment_info->payment_type ?? 'stripe' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Invoice Number:</h6>
                            <p class="mb-0">{{ $payment_info->invoice_no ?? '' }}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Order Date:</h6>
                            <p class="mb-0">
                                @if ($payment_info->order_date)
                                    {{ \Carbon\Carbon::parse($payment_info->order_date)->format('M d, Y') }}
                                @elseif($payment_info->created_at)
                                    {{ \Carbon\Carbon::parse($payment_info->created_at)->format('M d, Y') }}
                                @else
                                    May 11, 2025
                                @endif
                            </p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">Trx Id:</h6>
                            <p class="mb-0">{{ $payment_info->transaction_id ?? 'pi_3RNYZMBZr8R51cl410asMgKN' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ordered Courses Table -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Course Name</th>
                                        <th>Category</th>
                                        <th>Instructor</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($payment_info->order) && $payment_info->order->count() > 0)
                                        @foreach ($payment_info->order as $order)
                                            <tr>
                                                <td>
                                                    @if ($order->course && $order->course->course_image)
                                                        <img src="{{ asset($order->course->course_image) }}"
                                                            alt="Course Image"
                                                            style="width: 80px; height: 60px; object-fit: cover;">
                                                    @else
                                                        <img src="https://via.placeholder.com/80x60" alt="Course Image"
                                                            style="width: 80px; height: 60px; object-fit: cover;">
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $order->course_title ?? ($order->course->course_name ?? 'The Complete Business Plan Course (Includes 50 Templates)') }}
                                                </td>
                                                <td>
                                                    @if ($order->course && $order->course->category)
                                                        {{ $order->course->category->name }}
                                                    @else
                                                        Business
                                                    @endif
                                                </td>
                                                <td>
                                                    @if (isset($order->instructor) && $order->instructor)
                                                        {{ $order->instructor->name }}
                                                    @elseif($order->course && $order->course->user)
                                                        {{ $order->course->user->name }}
                                                    @else
                                                        Alex Smith
                                                    @endif
                                                </td>
                                                <td>${{ $order->price ?? '60' }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td>
                                                <img src="https://via.placeholder.com/80x60" alt="Course Image"
                                                    style="width: 80px; height: 60px; object-fit: cover;">
                                            </td>
                                            <td>The Complete Business Plan Course (Includes 50 Templates)</td>
                                            <td>Business</td>
                                            <td>Alex Smith</td>
                                            <td>$60</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
