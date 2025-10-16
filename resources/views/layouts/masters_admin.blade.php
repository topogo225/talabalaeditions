<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="author" content="Softnio">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="Multi-purpose admin dashboard template that especially build for programmers.">
        <title>Alerte info Edition Admin</title>
        <link rel="shortcut icon" href="{{ asset('assets1/images/favicon.png') }}">
        <link rel="stylesheet" href="{{ asset('assets1/css/style2888.css') }}">
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.0/css/toastr.css" rel="stylesheet" />
    </head>
    <body class="nk-body" data-sidebar-collapse="lg" data-navbar-collapse="lg">
        <div class="nk-app-root">
            <div class="nk-main">

            @include('layouts.partials.admin._sidebar')

            <div class="nk-wrap">
                @include('layouts.partials.admin._navbar')
                <div class="nk-content">
                    @yield('content')
                </div>
                @include('layouts.partials.admin._footer')
            </div>

            </div>
        </div>

        <script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="{{ asset('assets1/js/bundle.js') }}"></script>
        <script src="{{ asset('assets1/js/scripts.js') }}"></script>
        <script src="{{ asset('assets1/js/charts/analytics-chart.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.0/js/toastr.js"></script>
        <script>
            $(document).ready(function() {
                toastr.options.timeOut = 9000;
                @if (Session::has('error'))
                    toastr.error('{{ Session::get('error') }}');
                @elseif(Session::has('success'))
                    toastr.success('{{ Session::get('success') }}');
                @endif
            });

        </script>
        @yield('script')

    </body>

</html>
