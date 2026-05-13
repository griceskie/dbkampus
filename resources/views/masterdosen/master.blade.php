<html>
    <head>
        <title>Laravel - @yield('title')</title>
        <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
    </head>
    <body>
        <div class="nav">
            Ini adalah nav
            <hr/>
        </div>
        <div class="content">
            @yield('content')
        </div>
        <div class="footer">
            <hr/>
            Ini adalah footer
        </div>
        <script src="{{asset('js/jquery-3.3.3.1.js')}}"></script>
        <script src="{{asset('js/bootstrap.min.js')}}"></script>
    </body>
</html>
