@extends('layouts.landing')

@section('content')
    {{-- 1. HERO SECTION --}}
    <header id="home" class="hero-section">
        <video autoplay muted loop playsinline class="video-bg">
            <source src="{{ asset('assets/landing/video/video_kelingkingbeach.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <div class="video-overlay"></div>

        <div class="container content-overlay">
            <h1 class="display-3 fw-bold mb-3">Explore the Beauty of Bali</h1>
            <p class="lead mb-5 opacity-75">Professional Private Tour with Nyoman</p>
            <a href="#packages" class="btn btn-primary btn-lg px-5 rounded-pill shadow-lg fw-bold">
            View Packages <i class="bi bi-arrow-down ms-2"></i>
            </a>
        </div>
    </header>

    {{-- 2. PACKAGES SECTION --}}
    <section id="packages" class="pt-5 pb-5" style="margin-top: 20px;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Best Tour Packages</h2>
                {{-- <div class="bg-primary mx-auto rounded" style="width: 60px; height: 4px;"></div> --}}
            </div>

            <div class="row g-4">
                @foreach($packages as $p)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 package-card">
                        <img src="{{ asset('assets/landing/img/'.$p->img) }}" class="card-img-top" alt="{{ $p->title }}">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-light text-primary border border-primary px-3 py-2 rounded-pill">
                                    <i class="bi bi-clock me-1"></i> {{ $p->duration }}
                                </span>
                                <h5 class="text-primary fw-bold mb-0">IDR {{ number_format($p->price, 0, ',', '.') }}</h5>
                            </div>
                            <h5 class="card-title fw-bold mb-3">{{ $p->title }}</h5>
                            <p class="card-text text-muted small mb-4">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ Str::limit($p->destinations, 60) }}
                            </p>
                            <a href="{{ route('package.show', $p->id_packages) }}" class="btn btn-outline-primary w-100 rounded-pill fw-bold">View Details</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. FEATURES SECTION --}}
    <section class="py-5" style="background-color: #f8f9fa;">
        <div class="container py-lg-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <h2 class="display-5 fw-bold mb-4" style="color: #000;">
                        Why Travel with <br>
                        <span style="color: #006699;">NYOMAN TOUR?</span>
                    </h2>
                    <p class="lead text-muted" style="font-size: 1.1rem; line-height: 1.8;">
                        At NYOMAN TOUR, we believe your holiday should be more than just sightseeing—it should be a personal journey into the heart of the island.
                    </p>
                </div>

                <div class="col-lg-7">
                    <div class="row g-4">
                        {{-- Feature Item --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-3 rounded-4">
                                <div class="card-body d-flex align-items-start">
                                    <div class="p-3 rounded-circle me-3 text-white" style="background-color: #006699;">
                                        <i class="bi bi-person-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-2">Led by Local Experts</h6>
                                        <p class="small text-muted mb-0">Explore with guides who were born and raised in Bali.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-3 rounded-4">
                                <div class="card-body d-flex align-items-start">
                                    <div class="p-3 rounded-circle me-3 text-white" style="background-color: #006699;">
                                        <i class="bi bi-calendar-check fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-2">All-Inclusive Pricing</h6>
                                        <p class="small text-muted mb-0">Includes entrance fees and tickets. No hidden charges.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-3 rounded-4">
                                <div class="card-body d-flex align-items-start">
                                    <div class="p-3 rounded-circle me-3 text-white" style="background-color: #006699;">
                                        <i class="bi bi-car-front-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-2">Private & Comfortable</h6>
                                        <p class="small text-muted mb-0">Travel at your own pace in a clean, AC vehicle.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-3 rounded-4">
                                <div class="card-body d-flex align-items-start">
                                    <div class="p-3 rounded-circle me-3 text-white" style="background-color: #006699;">
                                        <i class="bi bi-shield-lock-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-2">Secure Booking</h6>
                                        <p class="small text-muted mb-0">Safe and easy reservations for your peace of mind.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. FEATURES SERVICE --}}
    <section id="services" class="py-5" style="scroll-margin-top: 100px;">
        <div class="container py-lg-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Professional Services</h2>
                <p class="text-muted mt-3">We provide everything you need for a perfect vacation in Bali</p>
            </div>

            <div class="row g-4">
                {{-- Service 1 --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4 rounded-4 transition-up">
                        <div class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle text-white" 
                             style="width: 80px; height: 80px; background-color: #006699;">
                            <i class="bi bi-airplane fs-1"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Airport Transfer</h5>
                        <p class="text-muted small">Safe and punctual pick-up and drop-off service from Ngurah Rai International Airport to your hotel.</p>
                    </div>
                </div>

                {{-- Service 2 --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4 rounded-4 transition-up">
                        <div class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle text-white" 
                             style="width: 80px; height: 80px; background-color: #006699;">
                            <i class="bi bi-map fs-1"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Full Day Tour</h5>
                        <p class="text-muted small">Explore Bali's iconic landmarks like Ubud, Uluwatu, and Tanah Lot with a flexible 8-10 hour itinerary.</p>
                    </div>
                </div>

                {{-- Service 3 --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4 rounded-4 transition-up">
                        <div class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle text-white" 
                             style="width: 80px; height: 80px; background-color: #006699;">
                            <i class="bi bi-camera-reels fs-1"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Photo & Video Trip</h5>
                        <p class="text-muted small">Specialized tours for Instagram lovers and photographers to capture the best spots in Bali.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. GALLERY SECTION --}}
    <section id="gallery" class="py-5" style="scroll-margin-top: 100px;">
        <div class="container py-lg-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Gallery</h2>
                <p class="text-muted mt-3">Moments captured by our happy customers</p>
            </div>

            {{-- Grid Gallery Custom --}}
            <div class="row g-2">
                @php
                    $images = [
                        'fototamu-riceterrace.jpg',
                        'fototamu-kecakuluwatu.jpg',
                        'fototamu-nusapenida1.jpg',
                        'fototamu-atvubud.jpg',
                        'fototamu-handaragate.jpg',
                        'fototamu-waterfall.jpg',
                        'fototamu-baliswing.jpg',
                        'fototamu-lempuyang.jpg'
                    ];
                @endphp

                @foreach($images as $img)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="gallery-container">
                        <img src="{{ asset('assets/landing/img/' . $img) }}" 
                            class="img-fluid gallery-img" 
                            alt="Bali Gallery Moment">
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    
@endsection