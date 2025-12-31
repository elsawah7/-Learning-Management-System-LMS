 <script src="{{ asset('frontend/js/jquery-3.4.1.min.js') }}"></script>
 <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
 <script src="{{ asset('frontend/js/bootstrap-select.min.js') }}"></script>
 <script src="{{ asset('frontend/js/owl.carousel.min.js') }}"></script>
 <script src="{{ asset('frontend/js/isotope.js') }}"></script>
 <script src="{{ asset('frontend/js/waypoint.min.js') }}"></script>
 <script src="{{ asset('frontend/js/jquery.counterup.min.js') }}"></script>
 <script src="{{ asset('frontend/js/fancybox.js') }}"></script>
 <script src="{{ asset('frontend/js/datedropper.min.js') }}"></script>
 <script src="{{ asset('frontend/js/emojionearea.min.js') }}"></script>
 <script src="{{ asset('frontend/js/tooltipster.bundle.min.js') }}"></script>
 <script src="{{ asset('frontend/js/jquery.lazy.min.js') }}"></script>
 <script src="{{ asset('frontend/js/main.js') }}"></script>


 <script src="{{ asset('customjs/wishlist/index.js') }}"></script>
 <script src="{{ asset('customjs/cart/index.js') }}"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


 <script>
     @if (session('success'))
         Swal.fire({
             toast: true,
             position: 'top-end',

             icon: 'success',
             title: '{{ session('success') }}',
             timer: 3000,
             timerProgressBar: true,
             showConfirmButton: false,
             background: '#7079e7',
             color: '#ffffff',
             iconColor: '#ffffff',
             customClass: {
                 popup: 'colored-toast'
             }

         });
     @endif
 </script>

 @if ($errors->any())
     <script>
         @foreach ($errors->all() as $error)
             Swal.fire({
                 toast: true,
                 position: 'top-end',

                 icon: 'warning',
                 title: '{{ $error }}',
                 timer: 3000,
                 timerProgressBar: true,
                 showConfirmButton: false,
                 background: '#e77070',
                 color: '#ffffff',
                 iconColor: '#ffffff',
                 customClass: {
                     popup: 'colored-toast'
                 }

             });
         @endforeach
     </script>
 @endif


 @stack('scripts')
