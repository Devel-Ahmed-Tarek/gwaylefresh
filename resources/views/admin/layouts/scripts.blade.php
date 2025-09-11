<!-- jQuery FIRST -->

<!-- Then Popper.js -->
<script src="{{asset('assets/js/plugins/popper.min.js')}}"></script>

<!-- Then Bootstrap -->
<script src="{{asset('assets/js/plugins/bootstrap.min.js')}}"></script>

<!-- Other plugins -->
<script src="{{asset('assets/js/plugins/simplebar.min.js')}}"></script>
<script src="{{asset('assets/js/pcoded.js')}}"></script>
<script src="{{asset('assets/js/plugins/feather.min.js')}}"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<!-- Page Specific JS -->
<script src="{{asset('assets/js/plugins/apexcharts.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/jsvectormap.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/world.js')}}"></script>
<script src="{{asset('assets/js/plugins/world-merc.js')}}"></script>
{{-- <script src="{{asset('assets/js/pages/dashboard-default.js')}}"></script> --}}

<!-- Initialization Script -->


@yield('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize dropdowns
        var dropdowns = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
        dropdowns.map(function (dropdownToggle) {
            new bootstrap.Dropdown(dropdownToggle)
        });

        // Other initialization
        layout_change('light');
        layout_sidebar_change('light');
        change_box_container('false');
        layout_caption_change('true');
        layout_rtl_change('false');
        preset_change('preset-1');

        // Sidebar toggle
        document.getElementById('sidebar-hide').addEventListener('click', function(e) {
            e.preventDefault();
            document.body.classList.toggle('sidebar-collapse');
        });

    });
</script>
