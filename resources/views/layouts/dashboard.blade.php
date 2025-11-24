<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LMS Dashboard')</title>

    <!-- CoreUI CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.3.1/dist/css/coreui.min.css">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body.c-app {
            display: flex;
            flex-wrap: nowrap;
        }

        /* Sidebar takes full height */
        .c-sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 256px;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }

        /* Wrapper adjusts for sidebar */
        .c-wrapper {
            margin-left: 256px;
            width: calc(100% - 256px);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header stays at top */
        .c-header {
            flex-shrink: 0;
            position: relative;
        }

        /* Content grows to fill available space */
        .c-body {
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .c-main {
            flex: 1;
            padding: 1.5rem;
        }

        /* Footer stays at bottom */
        .c-footer {
            flex-shrink: 0;
            background-color: #f8f9fa;
            border-top: 1px solid #e8eaed;
            padding: 1rem 1.5rem;
            margin-top: auto;
        }

        /* Responsive: Hide sidebar on mobile */
        @media (max-width: 991px) {
            .c-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                width: 100%;
            }

            .c-sidebar.show {
                transform: translateX(0);
            }

            .c-wrapper {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>

    @vite('resources/js/app.js')
    @yield('styles')
</head>
<body class="c-app">

    @include('partials.sidebar')

    <div class="c-wrapper">

        <!-- Header hhh-->
        @include('partials.header')

        <!-- Main Content -->
        <div class="c-body">
            <main class="c-main">
                <div class="container-fluid">
                    <!-- Page Header -->
                    <div class="page-header d-print-none mb-4">
                        <div class="row g-2 align-items-center">
                            <div class="col">
                                <h2 class="page-title d-flex align-items-center gap-3">
                                    @yield('page-icon')
                                    @yield('page-title', 'Dashboard')
                                </h2>
                                @yield('page-description')
                            </div>
                            <div class="col-auto ms-auto d-print-none">
                                @yield('page-actions')
                            </div>
                        </div>

                        <!-- Breadcrumb -->
                        @yield('breadcrumb')
                    </div>

                    <!-- Alerts Section -->
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-3 fa-lg"></i>
                                        <div>
                                            <strong>Validation Error!</strong>
                                            <ul class="mb-0 mt-2 ms-3">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle me-3 fa-lg"></i>
                                        <span>{{ session('success') }}</span>
                                    </div>
                                    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-times-circle me-3 fa-lg"></i>
                                        <span>{{ session('error') }}</span>
                                    </div>
                                    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if (session('info'))
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-info-circle me-3 fa-lg"></i>
                                        <span>{{ session('info') }}</span>
                                    </div>
                                    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        @yield('content')
                    </div>

                    @yield('extra-content')
                </div>
            </main>
        </div>

@include('partials.footer')

    </div>

    <!-- CoreUI JS -->
    <script src="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.3.1/dist/js/coreui.bundle.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>
</html>