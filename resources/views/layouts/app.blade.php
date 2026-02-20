<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Application Gestion Location</title>

    <style>
        :root {
            --theme-dark: #212529;
        }

        body {
            overflow: hidden;
        }

        /* NAVBAR FIXE */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        /* SIDEBAR FIXE */
        .sidebar {
            position: fixed;
            top: 56px; /* hauteur navbar */
            left: 0;
            width: 250px;
            height: calc(100vh - 56px);
            background-color: #212529;
        }

        /* CONTENU SCROLL */
        .content {
            margin-left: 250px;
            margin-top: 56px;
            padding: 25px;
            height: calc(100vh - 56px);
            overflow-y: auto;
            background-color: #f8f9fa;
        }

        /* FORM DESIGN */
        .form-box {
            border: 2px solid var(--theme-dark);
            border-radius: 10px;
            padding: 20px;
            background-color: #fff;
        }

        .form-control,
        .form-select {
            border: 2px solid var(--theme-dark);
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--theme-dark);
            box-shadow: 0 0 0 0.15rem rgba(33, 37, 41, 0.25);
        }

        .form-title {
            border-bottom: 3px solid var(--theme-dark);
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
    </style>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

    {{-- NAVBAR --}}
    @include('layouts.navbar')

    {{-- SIDEBAR --}}
    <div class="sidebar text-white p-3">
        @include('layouts.sidebar')
    </div>

    {{-- CONTENU --}}
    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
