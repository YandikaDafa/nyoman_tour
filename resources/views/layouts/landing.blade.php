<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nyoman Tour - Mai Jani Tour</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/gallery.css') }}">

    <script src="{{ asset('assets/admin/js/script.js') }}"></script>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="/">
                <img src="{{ asset('assets/landing/img/bgnyomantour_logo.png') }}" 
                    alt="Nyoman Tour Logo" 
                    style="height: 75px; width: auto; max-width: 250px; object-fit: contain; margin-right: 10px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3" href="/#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="/#packages">Tour Packages</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="/#services">Service</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="/#gallery">Gallery</a></li>
                    <li class="nav-item dropdown">
                        @guest
                            {{-- Tampilan saat BELUM Login: Hanya ada satu pilihan Login & Register --}}
                            <a class="nav-link dropdown-toggle px-3" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> Account
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 animate slideIn">
                                <li><a class="dropdown-item py-2" href="{{ route('login') }}"><i class="bi bi-person-check text-primary me-2"></i> Login</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('register') }}"><i class="bi bi-person-plus text-success me-2"></i> Register</a></li>
                            </ul>
                        @else
                            <a class="nav-link dropdown-toggle px-3 fw-bold" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" style="color: #ffffff !important;">
                                <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3">
                                @if(Auth::user()->role == 'admin')
                                    <li><a class="dropdown-item py-2 fw-bold text-danger" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Admin Dashboard</a></li>
                                @elseif(Auth::user()->role == 'guide')
                                    <li><a class="dropdown-item py-2 fw-bold text-success" href="{{ route('guide.dashboard') }}"><i class="bi bi-geo-alt me-2"></i> Guide Dashboard</a></li>
                                @else
                                    <li><a class="dropdown-item py-2" href="{{ route('user.bookings') }}"><i class="bi bi-journal-text me-2"></i> My Bookings</a></li>
                                @endif

                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('admin.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-muted">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        @endguest
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        {{-- ISI KONTEN AKAN MASUK KE SINI --}}
        @yield('content')
    </main>

        <footer class="text-white pt-5 pb-4" style="background-color: #006699;">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <img src="{{ asset('assets/landing/img/bgnyomantour_logo.png') }}" 
                            class="footer-logo mb-4" 
                            style="height: 90px; width: auto;">
                        <p class="small" style="line-height: 1.8; opacity: 0.9;">
                            NYOMAN TOUR is a trusted local travel agency helping you experience Bali through the eyes of a local.
                        </p>
                    </div>

                    <div class="col-lg-4">
                        <h5 class="fw-bold mb-4">Contact</h5>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-center">
                                <i class="bi bi-whatsapp me-3 fs-5"></i> +62 815-5871-6994
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="bi bi-envelope me-3 fs-5"></i> maijanitour@gmail.com
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-geo-alt me-3 fs-5"></i> 
                                Jl. Pertulaka Timur, Gg Santi 2B No. 12a, Peguyangan Kangin, Denpasar, BALI, 80233
                            </li>
                        </ul>
                        <div class="d-flex gap-2 mt-4">
                            <a href="https://www.instagram.com/susilanyoman29" class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-instagram text-primary"></i>
                            </a>
                            <a href="https://www.facebook.com/sila.gama" class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-facebook text-primary"></i>
                            </a>
                            <a href="https://wa.me/6281558716994" target="_blank" class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-whatsapp text-primary"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <h5 class="fw-bold mb-4">Explore More</h5>
                        <div class="list-group list-group-flush rounded-3 overflow-hidden">
                            <a href="/" class="list-group-item list-group-item-action py-2">Home</a>
                            <a href="#packages" class="list-group-item list-group-item-action py-2">Tours</a>
                            <a href="#" class="list-group-item list-group-item-action py-2">Service</a>
                            <a href="#gallery" class="list-group-item list-group-item-action py-2">Gallery</a>
                            <a href="#Contact" class="list-group-item list-group-item-action py-2">Contact</a>
                        </div>
                    </div>
                </div>

                <hr class="mt-5 border-white opacity-25">
                
                <div class="d-flex justify-content-between align-items-center">
                    <p class="small mb-0 opacity-75">&copy; 2025 Yandika Dafa. All Rights Reserved.</p>
                    <a href="#" class="btn btn-primary rounded-circle">
                        <i class="bi bi-chevron-up"></i>
                    </a>
                </div>
            </div>
        </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>