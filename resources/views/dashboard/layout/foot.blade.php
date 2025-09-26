<script src="{{ asset('dashboard/assets/js/jquery-3.3.1.min.js') }}"></script>

<!-- Bootstrap js-->
<script src="{{ asset('dashboard/assets/js/bootstrap.bundle.min.js') }}"></script>

<!-- feather icon js-->
<script src="{{ asset('dashboard/assets/js/icons/feather-icon/feather.min.js') }}"></script>
<script src="{{ asset('dashboard/assets/js/icons/feather-icon/feather-icon.js') }}"></script>

<!-- Sidebar jquery-->
<script src="{{ asset('dashboard/assets/js/sidebar-menu.js') }}"></script>

<!--chartist js-->
<script src="{{ asset('dashboard/assets/js/chart/chartist/chartist.js') }}"></script>

<!--chartjs js-->
<script src="{{ asset('dashboard/assets/js/chart/chartjs/chart.min.js') }}"></script>

<!-- lazyload js-->
<script src="{{ asset('dashboard/assets/js/lazysizes.min.js') }}"></script>

<!--copycode js-->
<script src="{{ asset('dashboard/assets/js/prism/prism.min.js') }}"></script>
<script src="{{ asset('dashboard/assets/js/clipboard/clipboard.min.js') }}"></script>
<script src="{{ asset('dashboard/assets/js/custom-card/custom-card.js') }}"></script>

<!--counter js-->
<script src="{{ asset('dashboard/assets/js/counter/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('dashboard/assets/js/counter/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('dashboard/assets/js/counter/counter-custom.js') }}"></script>

<!--peity chart js-->
<script src="{{ asset('dashboard/assets/js/chart/peity-chart/peity.jquery.js') }}"></script>

<!-- Apex Chart Js -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts') }}"></script>

<!--sparkline chart js-->
<script src="{{ asset('dashboard/assets/js/chart/sparkline/sparkline.js') }}"></script>

<!--Customizer admin-->
<script src="{{ asset('dashboard/assets/js/admin-customizer.js') }}"></script>

<!--dashboard custom js-->
<script src="{{ asset('dashboard/assets/js/dashboard/default.js') }}"></script>

<!--right sidebar js-->
<script src="{{ asset('dashboard/assets/js/chat-menu.js') }}"></script>

<!--height equal js-->
<script src="{{ asset('dashboard/assets/js/height-equal.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<!-- lazyload js-->
<script src="{{ asset('dashboard/assets/js/lazysizes.min.js') }}"></script>

<!--script admin-->
<script src="{{ asset('dashboard/assets/js/admin-script.js') }}"></script>

<script src="{{ asset('dashboard/assets/js/costum.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

<script>

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('d23269df5ff14568589b', {
        cluster: 'eu'
    });

    var channel = pusher.subscribe('my-channel');
    channel.bind('my-event', function(data) {
        alert(JSON.stringify(data));
    });
</script>
@include('sweetalert::alert')
@stack('javascripts')
