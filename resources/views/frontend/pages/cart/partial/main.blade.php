  <section class="cart-area section-padding">
      <div class="container">
          <div class="table-responsive">
              <table class="table generic-table">
                  <thead>
                      <tr>
                          <th scope="col">Image</th>
                          <th scope="col">Product Details</th>
                          <th scope="col">Price</th>
                          <th scope="col">Action</th>
                      </tr>
                  </thead>
                  <tbody>
                      @forelse ($cart as $item)
                          <tr>
                              <th scope="row">
                                  <div class="media media-card">
                                      <a href="{{ route('frontend.course.details', $item->course->course_name_slug) }}"
                                          class="media-img mr-0">
                                          <img src="{{ $item->course->course_image ? asset($item->course->course_image) : asset('frontend/images/small-img.jpg') }}"
                                              alt="{{ $item->course->course_name }}">
                                      </a>
                                  </div>
                              </th>
                              <td>
                                  <a href="course-details.html"
                                      class="text-black font-weight-semi-bold">{{ $item->course->course_name }}</a>
                                  <p class="fs-14 text-gray lh-20">By <a href="teacher-detail.html"
                                          class="text-color hover-underline">{{ $item->course->user->name }}</a>,
                                      {{ $item->course->course_title }}
                                      &amp; More!</p>
                              </td>
                              <td>
                                  <ul class="generic-list-item font-weight-semi-bold">
                                      <li class="text-black lh-18">${{ $item->course->discount_price }}</li>
                                      <li class="before-price lh-18">${{ $item->course->selling_price }}</li>
                                  </ul>
                              </td>
                              <td>
                                  <button type="button"
                                      class="remove-course-btn icon-element icon-element-xs shadow-sm border-0"
                                      data-id="{{ $item->id }}" data-toggle="tooltip" data-placement="top"
                                      title="" data-original-title="Remove">
                                      <i class="la la-times"></i>
                                  </button>
                              </td>
                          </tr>
                      @empty
                          <tr>
                              <td colspan="5" class="text-center">Cart is empty</td>
                          </tr>
                      @endforelse
                  </tbody>
              </table>


              <div class="d-flex flex-wrap align-items-center justify-content-between pt-4">
                  <form id="couponForm">
                      @csrf
                      @foreach ($cart as $item)
                          <input type="hidden" name="course_id[]" value="{{ $item->course_id }}">
                          <input type="hidden" name="instructor_id[]" value="{{ $item->course->user->id }}">
                      @endforeach

                      <div class="input-group mb-2">
                          <input class="form-control form--control pl-3" type="text" id="couponCode" name="coupon"
                              placeholder="Coupon code">
                          <div class="input-group-append">
                              <button class="btn theme-btn" type="button" id="applyCouponBtn">Apply Coupon</button>
                              <button class="btn btn-danger" type="button" id="removeCouponBtn"
                                  style="display: none;">Remove Coupon</button>
                          </div>
                      </div>
                  </form>
                  <a href="#" class="btn theme-btn mb-2">Update Cart</a>
              </div>

              
              {{-- error message --}}
              <div id="couponMessage" class="mt-2">

              </div>
          </div>


          <div class="col-lg-4 ml-auto">
              <div class="bg-gray p-4 rounded-rounded mt-40px">
                  <h3 class="fs-18 font-weight-bold pb-3">Cart Totals</h3>
                  <div class="divider"><span></span></div>
                  <ul class="generic-list-item pb-4">
                      <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                          <span class="text-black">Subtotal:</span>
                          <span>${{ $subtotal }}</span>
                      </li>


                      <li id="discountItem"
                          class="d-flex align-items-center justify-content-between font-weight-semi-bold"
                          style="display: none;">
                          <span class="text-black">Total Discount:</span>
                          <span id="totalDiscount">$0.00</span>
                      </li>

                      <li id="totalItem"
                          class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                          <span class="text-black">Total:</span>
                          <span id="totalAmount">${{ $subtotal }}</span>
                      </li>

                  </ul>
                  <a href="{{ route('checkout.index') }}" class="btn theme-btn w-100">Checkout <i
                          class="la la-arrow-right icon ml-1"></i></a>
              </div>
          </div>
      </div><!-- end container -->
  </section>

  <script>
      $(document).ready(function() {
          $('#applyCouponBtn').click(function() {
              let formData = $('#couponForm').serialize();

              $.ajax({
                  url: "/apply-coupon",
                  type: "POST",
                  data: formData,
                  success: function(response) {
                      // Calculate total discount
                      let totalDiscount = response.discounts.reduce((sum, item) => {
                          return sum + parseFloat(item.discount);
                      }, 0);

                      // Update the Discount Amount
                      $('#totalDiscount').text('$' + totalDiscount.toFixed(2));
                      $('#discountItem').show();

                      // Update the Total Price after applying the discount
                      let subTotal = parseFloat("{{ $subtotal }}");
                      let totalAmount = subTotal - totalDiscount;
                      $('#totalAmount').text('$' + totalAmount.toFixed(2));

                      // Show the remove button
                      $('#removeCouponBtn').show();

                      // Success sweet alert
                      Swal.fire({
                          icon: 'success',
                          title: 'Coupon applied successfully',
                          toast: true,
                          position: 'top-end',
                          showConfirmButton: false,
                          timer: 3000,
                          background: '#28a745',
                          color: '#fff'
                      });

                      // Do not hide the form, keep it visible
                  },
                  error: function(xhr) {
                      if (xhr.status === 422) {
                          // Parse validation errors
                          let errors = xhr.responseJSON.errors;
                          let errorMessage = '';

                          // Construct error message
                          for (let field in errors) {
                              errorMessage += errors[field].join('<br>') + '<br>';
                          }

                          // Display error message sweet alert
                          Swal.fire({
                              icon: 'error',
                              title: 'Validation Error',
                              html: errorMessage,
                              toast: true,
                              position: 'top-end',
                              showConfirmButton: false,
                              timer: 5000,
                              background: '#dc3545',
                              color: '#fff'
                          });
                      } else {
                          Swal.fire({
                              icon: 'error',
                              title: 'Error',
                              text: 'An error occurred while applying the coupon.',
                              toast: true,
                              position: 'top-end',
                              showConfirmButton: false,
                              timer: 5000,
                              background: '#dc3545',
                              color: '#fff'
                          });
                      }
                  }
              });
          });

          $('#removeCouponBtn').click(function() {
              $.ajax({
                  url: "/remove-coupon",
                  type: "POST",
                  data: {
                      _token: $('meta[name="csrf-token"]').attr('content')
                  },
                  success: function(response) {
                      // Reset the discount
                      $('#totalDiscount').text('$0.00');
                      $('#totalDiscountItem').hide();

                      // Reset the total amount
                      let subTotal = parseFloat("{{ $subtotal }}");
                      $('#totalAmount').text('$' + subTotal.toFixed(2));

                      // Hide the remove button
                      $('#removeCouponBtn').hide();

                      // Success alert
                      Swal.fire({
                          icon: 'success',
                          title: 'Coupon removed successfully',
                          toast: true,
                          position: 'top-end',
                          showConfirmButton: false,
                          timer: 3000,
                          background: '#28a745',
                          color: '#fff'
                      });
                  },
                  error: function(xhr) {
                      Swal.fire({
                          icon: 'error',
                          title: 'Error',
                          text: 'An error occurred while removing the coupon.',
                          toast: true,
                          position: 'top-end',
                          showConfirmButton: false,
                          timer: 5000,
                          background: '#dc3545',
                          color: '#fff'
                      });
                  }
              });
          });
      });
  </script>
