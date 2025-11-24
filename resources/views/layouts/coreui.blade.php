<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.3.1/dist/css/coreui.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@coreui/icons/css/all.min.css">
</head>
<body class="c-app">

    @include('partials.sidebar')

    <div class="wrapper d-flex flex-column min-vh-100 bg-light">
        @include('partials.header')

        <div class="body flex-grow-1 px-3">
            @yield('content')
        </div>

        @include('partials.footer')
    </div>


    <script src="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.3.1/dist/js/coreui.bundle.min.js"></script>
</body>
</html>
