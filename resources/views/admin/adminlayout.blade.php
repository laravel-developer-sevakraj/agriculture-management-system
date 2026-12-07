<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'GreenFarm Admin')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="sidebar bg-success text-white p-3">

        <h3 class="text-center mb-4">
            🌱 GreenFarm
        </h3>

        <hr>

        <ul class="nav flex-column">

            <li class="nav-item mb-2">
                <a href="/admin/index" class="nav-link text-white">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>
            </li>

            
            <li class="nav-item mb-2">
                <a href="/admin/contacts" class="nav-link text-white">
                    <i class="bi bi-envelope"></i>
                    Contact
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/admin/cropsection" class="nav-link text-white">
                    <i class="bi bi-flower1"></i>
                    Crops
                </a>
            </li>

            <!-- <li class="nav-item mb-2">
                <a href="/admin/Services" class="nav-link text-white">
                    <i class="bi bi-gear"></i>
                    Services
                </a>
            </li> -->


              <li class="nav-item mb-2">
                <a href="/admin/HeroSection" class="nav-link text-white">
                    <i class="bi bi-flower1"></i>
                    HeroSection
                </a>
            </li>

              <li class="nav-item mb-2">
                <a href="/admin/about" class="nav-link text-white">
                    <i class="bi bi-envelope"></i>
                    AboutSection
                </a>
            </li>


             <li class="nav-item mb-2">
                <a href="/admin/cropsection" class="nav-link text-white">
                    <i class="bi bi-envelope"></i>
                    CropSection
                </a>
            </li>


             

            <li class="nav-item mt-4">
                <a href="/" class="nav-link text-white">
                    <i class="bi bi-globe"></i>
                    Visit Website
                </a>
            </li>

        </ul>

    </div>


    <!-- Main Content -->
    <div class="main-content flex-grow-1">

        <!-- Top Navbar -->
        <nav class="navbar navbar-light bg-white shadow-sm px-4">

            <span class="navbar-brand fw-bold">
                Admin Panel
            </span>

            <div>
                <span class="me-3">
                    <i class="bi bi-person-circle"></i>
                    Admin
                </span>

                <a href="{{route('admin.login')}}" class="btn btn-success btn-sm">
                    Logout
                </a>
            </div>

        </nav>


        <!-- Page Content -->
        <main class="p-4">

            @yield('content')

        </main>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>