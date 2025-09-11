<!doctype html>
<html lang="en">
@include('admin.layouts.head')

<body>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

{{--loader-bg--}}
<div class="loader-bg">
    <div class="loader-track">
        <div class="loader-fill"></div>
    </div>
</div>

@include('admin.layouts.header')
@include('admin.layouts.sidebar')
<div class="content-wrapper">


    @yield('content')

    @include('admin.layouts.footer')

</div>
@include('admin.layouts.scripts')
{{-- <script>
$('select').select2({
  minimumInputLength: 40 // only start searching when the user has input 3 or more characters
});
</script> --}}
</body>
</html>
