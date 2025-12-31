@extends('frontend.master')

@section('content')
    @include('frontend.section.breadcrumb', ['title' => 'Checkout'])

    <section class="cart-area section--padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <form id="payment-form" method="POST" action="{{ route('order') }}">
                        @csrf
                        <div class="card card-item">
                            <div class="card-body">
                                <h3 class="card-title fs-22 pb-3">Billing Details</h3>

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif


                                <div class="divider"><span></span></div>

                                <div class="row">
                                    <div class="input-box col-lg-6">
                                        <label class="label-text">First Name</label>
                                        <div class="form-group">
                                            <input class="form-control form--control" type="text" name="first_name"
                                                placeholder="Enter your first name"
                                                value="{{ $user ? $user->first_name : '' }}" required>
                                            <span class="la la-user input-icon"></span>
                                        </div>
                                    </div><!-- end input-box -->
                                    <div class="input-box col-lg-6">
                                        <label class="label-text">Last Name</label>
                                        <div class="form-group">
                                            <input class="form-control form--control" type="text" name="last_name"
                                                placeholder="Enter your last name"
                                                value="{{ $user ? $user->last_name : '' }}" required>
                                            <span class="la la-user input-icon"></span>
                                        </div>


                                    </div><!-- end input-box -->

                                </div>

                                <div class="input-box col-lg-12">
                                    <label class="label-text">Email Address</label>
                                    <div class="form-group">
                                        <input class="form-control form--control" type="email" name="email"
                                            placeholder="Enter your email" value="{{ $user ? $user->email : '' }}" required>
                                        <span class="la la-envelope input-icon"></span>
                                    </div>
                                </div><!-- end input-box -->

                                <div class="input-box col-lg-12">
                                    <label class="label-text">Phone Number</label>
                                    <div class="form-group">
                                        <input id="phone" class="form-control form--control" type="tel"
                                            name="phone" placeholder="Enter your phone number"
                                            value="{{ $user ? $user->phone : '' }}" required>
                                        <span class="la la-phone input-icon"></span>
                                    </div>
                                </div><!-- end input-box -->


                                <div class="input-box col-lg-12">
                                    <label class="label-text">Address</label>
                                    <div class="form-group">
                                        <input class="form-control form--control" type="text" name="address"
                                            placeholder="Enter your address" value="{{ $user ? $user->address : '' }}"
                                            required>
                                        <span class="la la-map-marker input-icon"></span>
                                    </div>
                                </div><!-- end input-box -->
                            </div><!-- end card-body -->
                        </div><!-- end card -->

                        <div class="card card-item">
                            <div class="card-body">
                                <h3 class="card-title fs-22 pb-3">Select Payment Method</h3>
                                <div class="divider"><span></span></div>
                                <div class="payment-option-wrap">
                                    <div class="payment-tab is-active">
                                        <div class="payment-tab-toggle">
                                            <input type="radio" name="payment_type" id="stripe" value="stripe" checked
                                                required>
                                            <label for="stripe">Stripe</label>
                                        </div>
                                    </div><!-- end payment-tab -->
                                    <div class="payment-tab">
                                        <div class="payment-tab-toggle">
                                            <input id="paypal" name="radio" type="radio" value="paypal">
                                            <label for="paypal">PayPal</label>
                                            <img class="payment-logo" src={{ asset('frontend/images/paypal.png') }}
                                                alt="">
                                        </div>
                                        <div class="payment-tab-content">
                                            <p class="fs-15 lh-24">In order to complete your transaction, we will transfer
                                                you over to PayPal's secure servers.</p>
                                        </div>
                                    </div><!-- end payment-tab -->
                                    <div class="payment-tab">
                                        <div class="payment-tab-toggle">
                                            <input type="radio" name="radio" id="creditCart" value="creditCard">
                                            <label for="creditCart">Credit / Debit Card</label>
                                            <img class="payment-logo" src={{ asset('frontend/images/payment-img.png') }}
                                                alt="">
                                        </div>
                                        <div class="payment-tab-content">
                                            <form action="#" class="row">
                                                <div class="input-box col-lg-6">
                                                    <label class="label-text">Name on Card</label>
                                                    <div class="form-group">
                                                        <input class="form-control form--control pl-3" type="text"
                                                            name="text" placeholder="Card Name">
                                                    </div>
                                                </div>
                                                <div class="input-box col-lg-6">
                                                    <label class="label-text">Card Number</label>
                                                    <div class="form-group">
                                                        <input class="form-control form--control pl-3" type="text"
                                                            name="text" placeholder="1234  5678  9876  5432">
                                                    </div>
                                                </div>
                                                <div class="input-box col-lg-4">
                                                    <label class="label-text">Expiry Month</label>
                                                    <div class="form-group">
                                                        <input class="form-control form--control pl-3" type="text"
                                                            name="text" placeholder="MM">
                                                    </div>
                                                </div>
                                                <div class="input-box col-lg-4">
                                                    <label class="label-text">Expiry Year</label>
                                                    <div class="form-group">
                                                        <input class="form-control form--control pl-3" type="text"
                                                            name="text" placeholder="YY">
                                                    </div>
                                                </div>
                                                <div class="input-box col-lg-4">
                                                    <label class="label-text">CVV</label>
                                                    <div class="form-group">
                                                        <input class="form-control form--control pl-3" type="text"
                                                            name="text" placeholder="cvv">
                                                    </div>
                                                </div>

                                        </div>
                                    </div><!-- end payment-tab -->
                                </div>
                            </div><!-- end card-body -->
                        </div><!-- end card -->

                        @foreach ($cart as $item)
                            <input type="hidden" name="course_id[]" value="{{ $item->course->id }}" />
                            <input type="hidden" name="course_name[]" value="{{ $item->course->course_name }}" />
                            <input type="hidden" name="course_image[]" value="{{ $item->course->course_image }}" />
                            <input type="hidden" name="course_price[]"
                                value="{{ $item->course->discount_price ? $item->course->discount_price : $item->course->selling_price }}" />
                            <input type="hidden" name="instructor_id[]" value="{{ $item->course->instructor_id }}">
                        @endforeach
                        <input type="hidden" name="total_price" value="{{ $total - session()->get('coupon', 0) }}">
                    </form>
                </div><!-- end col-lg-7 -->
                <div class="col-lg-5">
                    <div class="card card-item">
                        <div class="card-body">
                            <h3 class="card-title fs-22 pb-3">Order Details</h3>
                            <div class="divider"><span></span></div>
                            <div class="order-details-lists">
                                @forelse ($cart as $item)
                                    <div class="media media-card border-bottom border-bottom-gray pb-3 mb-3">
                                        <a href="{{ route('frontend.course.details', $item->course->course_name_slug) }}"
                                            class="media-img">
                                            <img src="{{ asset($item->course->course_image) }}"
                                                alt="{{ $item->course->course_name }}">
                                        </a>
                                        <div class="media-body">
                                            <h5 class="fs-15 pb-2"><a
                                                    href="{{ route('frontend.course.details', $item->course->course_name_slug) }}">{{ $item->course->course_name }}</a>
                                            </h5>
                                            <p class="text-black font-weight-semi-bold lh-18">
                                                ${{ $item->course->discount_price }}
                                                <span
                                                    class="before-price fs-14">${{ $item->course->selling_price }}</span>
                                            </p>
                                        </div>
                                    </div><!-- end media -->
                                @empty
                                    <p>
                                        No Cart Data Found
                                    </p>
                                @endforelse

                            </div><!-- end order-details-lists -->
                            <a href="{{ route('cart') }}" class="btn-text"><i class="la la-edit mr-1"></i>Edit</a>
                        </div><!-- end card-body -->
                    </div><!-- end card -->
                    <div class="card card-item">
                        <div class="card-body">
                            <h3 class="card-title fs-22 pb-3">Order Summary</h3>
                            <div class="divider"><span></span></div>

                            <div class="d-flex flex-wrap align-items-center justify-content-between pb-3">
                                @if (!session()->has('coupon'))
                                    <form method="POST" action="{{ route('checkout.apply.coupon') }}">
                                        @csrf
                                        @foreach ($cart as $item)
                                            <input type="hidden" name="course_id[]" value="{{ $item->course_id }}">
                                            <input type="hidden" name="instructor_id[]"
                                                value="{{ $item->course->user->id }}">
                                        @endforeach
                                        <div class="input-group mb-2">
                                            <input class="form-control form--control pl-3" type="text" name="coupon"
                                                placeholder="Coupon code" required>
                                            <div class="input-group-append">
                                                <button class="btn theme-btn" type="submit">Apply Coupon</button>
                                            </div>
                                        </div>
                                    </form>
                                @else
                                    <div class="alert alert-success mb-2 w-100">
                                        <span>Coupon Applied:
                                            <strong>{{ session()->get('coupon_code', '') }}</strong></span>
                                        <form method="POST" action="{{ route('checkout.remove.coupon') }}"
                                            class="d-inline float-right">
                                            @csrf
                                            <button class="btn btn-sm btn-danger" type="submit">Remove</button>
                                        </form>
                                    </div>
                                @endif
                            </div>





                            <ul class="generic-list-item generic-list-item-flash fs-15">
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                    <span class="text-black">Original price:</span>
                                    <span>${{ $total }}</span>
                                </li>

                                @if (session()->has('coupon'))
                                    <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                        <span class="text-black">Coupon discounts:</span>
                                        <span>-${{ session()->get('coupon', 0) }}</span>
                                    </li>
                                @endif
                                <li class="d-flex align-items-center justify-content-between font-weight-bold">
                                    <span class="text-black">Total:</span>
                                    <span>${{ $total - session()->get('coupon', 0) }}</span>
                                </li>
                            </ul>
                            <div class="btn-box border-top border-top-gray pt-3">
                                <p class="fs-14 lh-22 mb-2">Aduca is required by law to collect applicable transaction
                                    taxes for purchases made in certain tax jurisdictions.</p>
                                <p class="fs-14 lh-22 mb-3">By completing your purchase you agree to these <a
                                        href="#" class="text-color hover-underline">Terms of Service.</a></p>
                                <button type="submit" form="payment-form" class="btn theme-btn w-100">Proceed <i
                                        class="la la-arrow-right icon ml-1"></i></button>
                            </div>
                        </div><!-- end card-body -->
                    </div><!-- end card -->
                </div><!-- end col-lg-5 -->
            </div><!-- end row -->
        </div><!-- end container -->
    </section>
@endsection
