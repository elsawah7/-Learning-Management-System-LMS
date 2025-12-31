<!DOCTYPE html>
<html lang="en">

<head>
    <title>Aduca - Education HTML Template</title>
    <link rel="icon" sizes="16x16" href="{{ asset('frontend/images/favicon.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('frontend.section.link')
</head>

<body>

    <!-- start cssload-loader -->

    @include('frontend.section.loader')
    <!-- end cssload-loader -->

    <!--======================================
        START HEADER AREA
    ======================================-->
    @include('frontend.section.header')
    <!--======================================
        END HEADER AREA
======================================-->

    @yield('content')




    <!--======================================
        START COURSE AREA
======================================-->


    <!-- end courses-area -->
    <!--======================================
        END COURSE AREA
======================================-->

    <!--======================================
        START COURSE AREA
======================================-->


    {{-- @include('frontend.section.course-area') --}}

    <!-- end courses-area -->
    <!--======================================
        END COURSE AREA
======================================-->

    <!-- ================================
       START FUNFACT AREA
================================= -->
    <!-- end funfact-area -->

    {{-- @include('frontend.section.funfact') --}}

    <!-- ================================
       END FUNFACT AREA
================================= -->

    <!--======================================
        START CTA AREA
======================================-->

    {{-- @include('frontend.section.cta') --}}


    <!-- end cta-area -->
    <!--======================================
        END CTA AREA
======================================-->

    <!--================================
         START TESTIMONIAL AREA
=================================-->

    {{-- @include('frontend.section.testimonial') --}}

    <!-- end testimonial-area -->
    <!--================================
        END TESTIMONIAL AREA
=================================-->

    <div class="section-block"></div>

    <!--======================================
        START ABOUT AREA
======================================-->
    {{-- @include('frontend.section.about') --}}

    <!-- end about-area -->
    <!--======================================
        END ABOUT AREA
======================================-->

    <div class="section-block"></div>

    <!--======================================
        START REGISTER AREA
======================================-->

    {{-- @include('frontend.section.register-area') --}}
    <!-- end register-area -->
    <!--======================================
        END REGISTER AREA
======================================-->

    <div class="section-block"></div>

    <!-- ================================
       START CLIENT-LOGO AREA
================================= -->
    {{-- @include('frontend.section.client-logo') --}}
    <!-- end client-logo-area -->
    <!-- ================================
       START CLIENT-LOGO AREA
================================= -->

    <!-- ================================
       START BLOG AREA
================================= -->
    <!-- end blog-area -->

    {{-- @include('frontend.section.blog') --}}


    <!-- ================================
       END BLOG AREA
================================= -->

    <!--======================================
        START GET STARTED AREA
======================================-->
    <!-- end get-started-area -->
    {{-- @include('frontend.section.get-started') --}}
    <!-- ================================
       START GET STARTED AREA
================================= -->

    <!--======================================
        START SUBSCRIBER AREA
======================================-->
    <!-- end subscriber-area -->

    {{-- @include('frontend.section.subscribe') --}}
    <!--======================================
        END SUBSCRIBER AREA
======================================-->

    <!-- ================================
         END FOOTER AREA
================================= -->
    <!-- end footer-area -->

    @include('frontend.section.footer')

    <!-- ================================
          END FOOTER AREA
================================= -->

    <!-- start scroll top -->
    <div id="scroll-top">
        <i class="la la-arrow-up" title="Go top"></i>
    </div>
    <!-- end scroll top -->
    <!-- start tooltip -->


    @include('frontend.section.tooltip')

    <!-- end tooltip_templates -->


    <!-- template js files -->
    @include('frontend.section.script')

</body>

</html>
