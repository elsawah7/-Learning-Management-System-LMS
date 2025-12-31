    <ul class="cart-dropdown-menu">
        @forelse ($wishlistItems as $item)
            <li class="media media-card">
                <a href="shopping-cart.html" class="media-img">
                    <img src="images/small-img.jpg" alt="Cart image">
                </a>
                <div class="media-body">
                    <h5><a href="course-details.html">{{ $item->course->course_name }}</a></h5>
                    <span class="d-block lh-18 py-1">{{ $item->course->user->name }} </span>
                    <p class="text-black font-weight-semi-bold lh-18">${{ $item->course->discount_price }}<span
                            class="before-price fs-14">${{ $item->course->selling_price }}</span>
                    </p>
                </div>
            </li>
        @empty
            <li class="text-center p-4">
                <p class="mb-0">No courses in your wishlist.</p>
            </li>
        @endforelse
        <li>
            <a href="{{ route('all-wishlist') }}" class="btn theme-btn w-100">View Wishlist <i
                    class="la la-arrow-right icon ml-1"></i></a>
        </li>

    </ul>
