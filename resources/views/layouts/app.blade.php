<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @if(Route::currentRouteName() === 'login')
        <link href="{{ asset('css/bootstrap.min.css')}}" rel="stylesheet" type="text/css">
        <link href="{{ asset('css/login.css')}}" rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    @else 
        <link href="{{ asset('css/bootstrap.min.css')}}" rel="stylesheet" type="text/css">
        <link href="{{ asset('css/londinium-theme.css')}}" rel="stylesheet" type="text/css">
        <link href="{{ asset('css/styles.css')}}" rel="stylesheet" type="text/css">
        <link href="{{ asset('css/icons.css')}}" rel="stylesheet" type="text/css">
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&amp;subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">

        <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
        <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.2/jquery-ui.min.js"></script>

        <script type="text/javascript" src="{{ asset('js/plugins/charts/sparkline.min.js')}}"></script>

        <script type="text/javascript" src="{{ asset('js/plugins/forms/uniform.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/forms/select2.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/forms/inputmask.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/forms/autosize.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/forms/inputlimit.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/forms/listbox.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/forms/multiselect.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/forms/validate.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/forms/tags.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/forms/switch.min.js')}}"></script>

        <script type="text/javascript" src="{{ asset('js/plugins/forms/uploader/plupload.full.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/forms/uploader/plupload.queue.min.js')}}"></script>

        <script type="text/javascript" src="{{ asset('js/plugins/forms/wysihtml5/wysihtml5.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/forms/wysihtml5/toolbar.js')}}"></script>

        <script type="text/javascript" src="{{ asset('js/plugins/interface/daterangepicker.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/interface/fancybox.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/interface/moment.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/interface/jgrowl.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/interface/datatables.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/interface/colorpicker.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/interface/fullcalendar.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/plugins/interface/timepicker.min.js')}}"></script>

        <script type="text/javascript" src="{{ asset('js/bootstrap.min.js')}}"></script>
        <script type="text/javascript" src="{{ asset('js/application.js')}}"></script>
        <style>
            .d-contents{
                display:contents;
            }
           
            .readmore{
                color: #ff0000 !important;
            }
        </style>
        
    @endif

</head>
<body>
@if(Route::currentRouteName() === 'login')
    @yield('content')
@else
    <!-- Navbar -->
    <x-navbar />
    <!-- /Navbar -->
    <!-- Page container -->
    <div class="page-container">
        <x-sidebar />
        @yield('content')
    </div>
@endif 
</body>
</html>

@yield('custom_script')
