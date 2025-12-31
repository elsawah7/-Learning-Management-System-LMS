<div class="shop-cart mr-4">
    <ul>
        <li>
            <p class="shop-cart-btn d-flex align-items-center">
                <i class="la la-shopping-cart"></i>
                <span class="product-count">{{ count($cart) }}</span>
            </p>
            @if ($cart->count() > 0)
                <ul class="cart-dropdown-menu">
                    @forelse ($cart as $item)
                        <li class="media media-card">
                            <a href="shopping-cart.html" class="media-img">
                                <img src="{{ $item->course->course_image ? asset($item->course->course_image) : asset('frontend/images/small-img.jpg') }}"
                                    alt="{{ $item->course->course_title }}">
                            </a>
                            <div class="media-body">
                                <h5><a href="course-details.html">{{ $item->course->course_name }}</a>
                                </h5>
                                <span class="d-block lh-18 py-1">{{ $item->course->user->name }}</span>
                                <p class="text-black font-weight-semi-bold lh-18">
                                    ${{ number_format($item->course->discount_price, 2) }}
                                    @if ($item->course->selling_price > $item->course->discount_price)
                                        <span
                                            class="before-price fs-14">${{ number_format($item->course->selling_price, 2) }}</span>
                                    @endif
                                </p>
                            </div>
                        </li>
                        <li class="media media-card">
                            <div class="media-body fs-16">
                                <p class="text-black font-weight-semi-bold lh-18">Total: <span
                                        class="cart-total">${{ $subtotal }}</span>
                                </p>
                            </div>
                        </li>
                    @empty
                        <li class="text-center p-4">
                            <p class="mb-0">No courses in your cart.</p>
                        </li>
                    @endforelse


                    <li>
                        <a href="{{ route('checkout.index') }}" class="btn theme-btn w-100">Checkout <i
                                class="la la-arrow-right icon ml-1"></i></a>
                    </li>
                </ul>
            @endif
        </li>
    </ul>
</div>
