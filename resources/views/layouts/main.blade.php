<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil - @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('partials.navbar')

    <div id="loader-wrapper">
        <div class="spinner"></div> 
        <div class="loading-text">SYSTEM LOADING...</div>
    </div>

    <div class="content-wrapper">
        @yield('content')
    </div>

    @include('partials.footer')

    <script>
        window.addEventListener("load", function () {
            const loader = document.getElementById("loader-wrapper");
            setTimeout(function() {
                loader.classList.add("loader-hidden");
            }, 1000);
        });
    </script>
</body>
</html>