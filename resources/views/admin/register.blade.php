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
    /* Sisi Gambar di Sebelah Kanan */
    .auth-image-register {
        background: linear-gradient(rgba(0, 102, 153, 0.4), rgba(0, 102, 153, 0.4)), 
                    url('https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=1000&q=80'); /* Gambar Candi/Budaya */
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
        box-shadow: 0 0 0 0.25rem rgba(0, 102, 153, 0.25);
    }
    .input-group-text {
        background-color: #f8f9fa;
        border-right: none;
    }
    .form-control {
        border-left: none;
    }
</style>

<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <div class="card auth-card">
                    <div class="row g-0">
                        
                        <div class="col-lg-6 bg-white p-4 p-md-5">
                            <div class="mb-4">
                                <h3 class="fw-bold">Create Account</h3>
                                <p class="text-muted small">Join Nyoman Tour and start your adventure in Bali</p>
                            </div>

                            <form action="{{ route('register.post') }}" method="POST">
                                @csrf
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person text-muted"></i></span>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                               placeholder="Enter your full name" value="{{ old('name') }}" required autofocus>
                                    </div>
                                    @error('name') 
                                        <div class="text-danger small mt-1">{{ $message }}</div> 
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                               placeholder="name@example.com" value="{{ old('email') }}" required>
                                    </div>
                                    @error('email') 
                                        <div class="text-danger small mt-1">{{ $message }}</div> 
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                                   placeholder="Min. 8 char" required>
                                        </div>
                                        @error('password') 
                                            <div class="text-danger small mt-1">{{ $message }}</div> 
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="form-label fw-semibold">Confirm</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-shield-check text-muted"></i></span>
                                            <input type="password" name="password_confirmation" class="form-control" 
                                                   placeholder="Repeat password" required>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-custom-blue w-100 py-2 fw-bold rounded-pill shadow-sm mb-3">
                                    Register Now
                                </button>

                                <div class="text-center">
                                    <p class="small text-muted mb-0">Already have an account? 
                                        <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: #006699;">Login here</a>
                                    </p>
                                    <hr class="my-4 opacity-25">
                                    <a href="/" class="small text-decoration-none text-muted">
                                        <i class="bi bi-arrow-left me-1"></i> Back to Home
                                    </a>
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-6 d-none d-lg-flex auth-image-register text-end">
                            <h2 class="fw-bold display-5 text-white">Unlock Paradise</h2>
                            <p class="fs-5 opacity-75">Register to get exclusive offers and track your journey through the Island of Gods.</p>
                            <div class="mt-4 ms-auto">
                                <div class="d-flex align-items-center justify-content-end mb-2">
                                    <span>Special Member Pricing</span>
                                    <i class="bi bi-star-fill ms-2 text-warning"></i>
                                </div>
                                <div class="d-flex align-items-center justify-content-end mb-2">
                                    <span>Manage Multiple Bookings</span>
                                    <i class="bi bi-calendar-event ms-2 text-warning"></i>
                                </div>
                            </div>
                        </div>

                    </div> {{-- End Row --}}
                </div> {{-- End Card --}}
            </div>
        </div>
    </div>
</section>
@endsection