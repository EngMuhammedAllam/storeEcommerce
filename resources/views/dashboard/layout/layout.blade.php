

@include('dashboard.layout.head')

<body class="rtl">



    <!-- page-wrapper Start-->
    <div class="page-wrapper">

        <!-- Page Header Start-->
        @include('dashboard.layout.header')

        <!-- Page Header Ends -->

        <!-- Page Body Start-->
        <div class="page-body-wrapper">

            @include('dashboard.layout.sidebar')

            <div class="page-body">
              @yield('body')
            </div>

            <!-- footer start-->
            @include('dashboard.layout.footer')

            <!-- footer end-->
        </div>
    </div>

    <!-- latest jquery-->
    @include('dashboard.layout.foot')

</body>

</html>
