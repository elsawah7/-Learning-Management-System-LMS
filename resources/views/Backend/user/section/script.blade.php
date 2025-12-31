   <!-- template js files -->
   <script src="{{ asset('frontend/js/jquery-3.4.1.min.js') }}"></script>
   <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
   <script src="{{ asset('frontend/js/bootstrap-select.min.js') }}"></script>
   <script src="{{ asset('frontend/js/owl.carousel.min.js') }}"></script>
   <script src="{{ asset('frontend/js/isotope.js') }}"></script>
   <script src="{{ asset('frontend/js/jquery.counterup.min.js') }}"></script>
   <script src="{{ asset('frontend/js/fancybox.js') }}"></script>
   <script src="{{ asset('frontend/js/chart.js') }}"></script>
   <script src="{{ asset('frontend/js/doughnut-chart.js') }}"></script>
   <script src="{{ asset('frontend/js/bar-chart.js') }}"></script>
   <script src="{{ asset('frontend/js/line-chart.js') }}"></script>
   <script src="{{ asset('frontend/js/datedropper.min.js') }}"></script>
   <script src="{{ asset('frontend/js/emojionearea.min.js') }}"></script>
   <script src="{{ asset('frontend/js/animated-skills.js') }}"></script>
   <script src="{{ asset('frontend/js/jquery.MultiFile.min.js') }}"></script>
   <script src="{{ asset('frontend/js/main.js') }}"></script>

   <!--include Sweet Alert CSS and JS -->
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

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
               background: '#fff',

           });
       @elseif (session('error'))
           Swal.fire({
               toast: true,
               position: 'top-end',
               icon: 'error',
               title: '{{ session('error') }}',
               timer: 3000,
               timerProgressBar: true,
               showConfirmButton: false,
               background: '#fff',
           });
       @endif
   </script>
   @stack('scripts')
