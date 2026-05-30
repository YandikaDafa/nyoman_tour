@extends('layouts.landing')

@section('content')
<style>
    /* Mengatur kontainer agar penuh layar */
    .auth-section {
        min-height: 90vh;
        display: flex;
        align-items: center;
    }
    .auth-card {
        border-radius: 20px;
        overflow: hidden;
        border: none;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    /* Sisi Gambar */
    .auth-image {
        background: linear-gradient(rgba(0, 102, 153, 0.3), rgba(0, 102, 153, 0.3)), 
                    url('https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1000&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px;
        color: white;
    }
    .btn-custom-blue {
        background-color: #006699;
        color: white;
        border: none;
    }
    .btn-custom-blue:hover {
        background-color: #004d73;
        color: white;
    }
    .form-control:focus {
        border-color: #006699;
        box-shadow: 0 0 0 0.25 row rgba(0, 102, 153, 0.25);
    }
</style>

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                
                {{-- Menampilkan Pesan Sukses --}}
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm mb-4 rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    </div>
                @endif

                <div class="card auth-card">
                    <div class="row g-0">
                        
                        <div class="col-lg-6 d-none d-lg-flex auth-image">
                            <h2 class="fw-bold display-5">Nyoman Tour</h2>
                            <p class="fs-5 opacity-75">Experience the magic of Bali with personalized tour packages and professional guides.</p>
                            <div class="mt-4">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    <span>Verified Local Guides</span>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    <span>Easy Booking Process</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 bg-white p-4 p-md-5">
                            <div class="text-center mb-4">
                                <h3 class="fw-bold">Welcome Back</h3>
                                <p class="text-muted small">Please login to access your account</p>
                            </div>

                            <form action="{{ route('login.post') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control bg-light border-start-0 @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                                    </div>
                                    @error('email') 
                                        <div class="text-danger small mt-1">{{ $message }}</div> 
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                        <input type="password" name="password" class="form-control bg-light border-start-0 @error('password') is-invalid @enderror" placeholder="Enter your password" required>
                                    </div>
                                    @error('password') 
                                        <div class="text-danger small mt-1">{{ $message }}</div> 
                                    @enderror
                                </div>

                                <div class="mb-4 d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                        <label class="form-check-label small text-muted" for="remember">Remember Me</label>
                                    </div>
                                    
                                </div>

                                <button type="submit" class="btn btn-custom-blue w-100 py-2 fw-bold rounded-pill shadow-sm">
                                    Login
                                </button>
                            </form>

                            <div class="mt-4 text-center">
                                <p class="small text-muted mb-0">Don't have an account? <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: #006699;">Register here</a></p>
                                <hr class="my-4 opacity-25">
                                <a href="/" class="small text-decoration-none text-muted">
                                    <i class="bi bi-arrow-left me-1"></i> Back to Home
                                </a>
                            </div>
                        </div>

                    </div> {{-- End Row --}}
                </div> {{-- End Card --}}
            </div>
        </div>
    </div>
</section>
@endsection