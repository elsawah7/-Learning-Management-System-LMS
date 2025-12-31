<!doctype html>
<html lang="en">

<head>
    @include('Backend.admin.section.link')

    <title>LMS - Admin Dashboard</title>
    <style>
        /* default hide theme */
        html {
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }
    </style>

    <script>
        (function() {
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark-theme');
            } else {
                document.documentElement.classList.add('light-theme');
            }
            document.documentElement.style.visibility = 'visible';
            document.documentElement.style.opacity = '1';
        })();
    </script>
</head>

<body>
    <!--wrapper-->
    <div class="wrapper">
        <!--sidebar wrapper -->
        @include('Backend.admin.section.sidebar')
        <!--end sidebar wrapper -->
        <!--start header -->

        @include('Backend.admin.section.header')
        <!--end header -->
        <!--start page wrapper -->
        <div class="page-wrapper">

            @yield('content')

        </div>
        <!--end page wrapper -->
        <!--start overlay-->

        @include('Backend.admin.section.footer')
    </div>
    <!--end wrapper-->


    <!-- search modal -->

    @include('Backend.admin.section.script')
    @stack('scripts')
</body>

</html>
