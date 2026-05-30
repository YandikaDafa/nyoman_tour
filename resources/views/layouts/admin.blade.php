<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ Auth::user()->role === 'admin' ? 'Admin' : 'Guide' }} Dashboard - Nyoman Tour</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="{{ asset('assets/admin/css/admin-style.css') }}">
</head>
<body>

<div class="wrapper">
    {{-- SIDEBAR --}}
    <nav id="sidebar" class="{{ Auth::user()->role === 'guide' ? 'is-guide' : '' }}">
        <div class="sidebar-header border-bottom border-secondary border-opacity-25">
            <a href="{{ Auth::user()->role === 'guide' ? route('guide.dashboard') : route('admin.dashboard') }}">
                <img src="{{ asset('assets/landing/img/bgnyomantour_logo.png') }}" 
                     alt="Nyoman Tour Logo" 
                     class="img-fluid" 
                     style="max-height: 60px; width: auto; object-fit: contain;">
            </a>
        </div>

        <ul class="list-unstyled components mt-3">
            {{-- MENU ADMIN --}}
            @if(Auth::user()->role === 'admin')
                {{-- Dashboard --}}
                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                
                {{-- Tour Packages --}}
                <li class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.packages.index') }}">
                        <i class="bi bi-box me-2"></i> Tour Packages
                    </a>
                </li>

                {{-- Additional Services (Halaman Terpisah) --}}
                <li class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.services.index') }}">
                        <i class="bi bi-gear-wide-connected me-2"></i> Additional Services
                    </a>
                </li>

                {{-- Customer Bookings --}}
                <li class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.bookings.index') }}">
                        <i class="bi bi-cart-check me-2"></i> Customer Bookings
                    </a>
                </li>

                {{-- Manage Guides --}}
                <li class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people me-2"></i> Manage Guides
                    </a>
                </li>
            @endif

            {{-- MENU GUIDE --}}
            @if(Auth::user()->role === 'guide')
                <li class="{{ request()->routeIs('guide.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('guide.dashboard') }}">
                        <i class="bi bi-calendar-check me-2"></i> Jadwal Tour Saya
                    </a>
                </li>
                <li class="{{ request()->routeIs('guide.profile') ? 'active' : '' }}">
                    <a href="{{ route('guide.profile') }}">
                        <i class="bi bi-person-circle me-2"></i> Profil Saya
                    </a>
                </li>
            @endif

            {{-- MENU UMUM --}}
            <li class="mt-4">
                <hr class="border-secondary mx-3 text-white-50">
                <a href="/" target="_blank" class="text-warning">
                    <i class="bi bi-globe me-2"></i> View Website
                </a>
            </li>
            
            <li>
                <form id="logout-form-sidebar" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();" class="text-danger">
                    <i class="bi bi-box-arrow-left me-2"></i> Logout
                </a>
            </li>
        </ul>
    </nav>

    {{-- CONTENT --}}
    <div id="content">
        <nav class="navbar navbar-expand-lg navbar-admin rounded shadow-sm">
            <div class="container-fluid">
                <button type="button" id="sidebarCollapse" class="btn btn-outline-primary border-0">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <h5 class="ms-3 mb-0 d-none d-md-block fw-bold text-dark">
                    {{ Auth::user()->role === 'admin' ? 'Admin Management' : 'Guide Dashboard' }}
                </h5>
                <div class="ms-auto d-flex align-items-center">
                    <div class="text-end me-3 d-none d-sm-block">
                        <div class="fw-bold mb-0 text-dark">{{ Auth::user()->name }}</div>
                        <small class="text-muted text-capitalize text-primary">{{ Auth::user()->role }}</small>
                    </div>
                    <i class="bi bi-person-circle fs-2 text-secondary"></i>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-0">
            @yield('content')
        </div>
    </div>
</div>

{{-- SCRIPTS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/admin/js/admin-script.js') }}"></script>

</body>
</html>