<!doctype html>
<html lang="en">

<head>
    @include('Backend.admin.section.link')

    <title>LMS - Instructor Dashboard</title>
</head>

<body>
    <!--wrapper-->
    <div class="wrapper">
        <!--sidebar wrapper -->
        @include('Backend.Instructor.sidebar')
        <!--end sidebar wrapper -->
        <!--start header -->

        @include('Backend.Instructor.header')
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
</body>

</html>
