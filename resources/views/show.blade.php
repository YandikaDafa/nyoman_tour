@extends('layouts.landing')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-light p-3 rounded-pill shadow-sm">
            <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-primary"><i class="bi bi-house-door-fill"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="/#packages" class="text-decoration-none text-primary">Tour Packages</a></li>
            <li class="breadcrumb-item active text-muted" aria-current="page">{{ $package->title }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-lg-7">
            <div class="position-relative mb-4">
                <img src="{{ asset('assets/landing/img/'.$package->img) }}" 
                     class="img-fluid rounded-4 shadow-lg w-100" 
                     alt="{{ $package->title }}" 
                     style="max-height: 500px; object-fit: cover;">
                <span class="position-absolute top-0 end-0 m-3 badge bg-primary px-3 py-2 rounded-pill shadow">
                    <i class="bi bi-camera-fill me-1"></i> Private Tour
                </span>
            </div>
            
            @if($package->itineraries->count() > 0)
            <div class="card border-0 shadow-sm p-4 rounded-4 bg-white mb-4">
                <h4 class="fw-bold border-bottom pb-3 mb-4 text-dark">
                    <i class="bi bi-calendar3 text-primary me-2"></i>Tour Itinerary
                </h4>
                <div class="timeline">
                    @foreach($package->itineraries as $itinerary)
                    <div class="d-flex mb-3">
                        <div class="fw-bold text-primary me-3" style="min-width: 80px;">{{ $itinerary->waktu }}</div>
                        <div class="border-start ps-3 pb-3">
                            <h6 class="fw-bold mb-1">{{ $itinerary->kegiatan }}</h6>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                <h4 class="fw-bold border-bottom pb-3 mb-4 text-dark">
                    <i class="bi bi-info-circle-fill text-primary me-2"></i>Tour Description
                </h4>
                <div class="text-muted" style="line-height: 1.8; font-size: 1.05rem;">
                    {!! nl2br(e($package->description)) !!}
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4 bg-white border-top border-primary border-4">
                <h1 class="fw-bold mb-3 h3 text-dark">{{ $package->title }}</h1>
                <div class="d-flex align-items-center mb-4">
                    <h3 class="text-primary fw-bold mb-0 me-2">IDR {{ number_format($package->price, 0, ',', '.') }}</h3>
                    <span class="text-muted">/ car (max 6 pax)</span>
                </div>

                <div class="row g-2 mb-4 text-center">
                    <div class="col-6">
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <i class="bi bi-clock-history text-warning fs-3 d-block mb-1"></i>
                            <small class="text-muted d-block">Duration</small>
                            <span class="fw-bold">{{ $package->duration }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <i class="bi bi-geo-alt-fill text-danger fs-3 d-block mb-1"></i>
                            <small class="text-muted d-block">Locations</small>
                            <span class="fw-bold">Bali, ID</span>
                        </div>
                    </div>
                </div>

                <div class="mb-4 bg-light p-3 rounded-4 border-start border-primary border-4">
                    <h6 class="fw-bold mb-2 small text-uppercase text-secondary">Destinations:</h6>
                    <p class="text-dark mb-0 small" style="line-height: 1.6;">{{ $package->destinations }}</p>
                </div>

                <div class="d-grid gap-2">
                    <a href="https://wa.me/628123456789?text=Halo Nyoman Tour, saya ingin bertanya tentang paket: {{ $package->title }}" 
                       target="_blank" 
                       class="btn btn-success rounded-pill py-2 fw-bold shadow-sm">
                        <i class="bi bi-whatsapp me-2"></i> Fast Response via WhatsApp
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-lg p-4 rounded-4 bg-white" id="booking-section">
                <h5 class="fw-bold mb-4 text-dark">
                    <i class="bi bi-calendar-check-fill me-2 text-primary"></i>Book This Tour
                </h5>
                
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_package" value="{{ $package->id_packages }}">
                    
                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control rounded-3" id="nameInput" placeholder="Full Name" required>
                        <label for="nameInput">Full Name</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" name="phone" class="form-control rounded-3" id="phoneInput" placeholder="WhatsApp Number" required>
                        <label for="phoneInput">WhatsApp Number (e.g. 0812...)</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted">Email Address</label>
                        <input type="email" name="email" class="form-control rounded-3" required placeholder="yourname@mail.com">
                    </div>

                    <div class="row g-2">
                        <div class="col-md-7 mb-3">
                            <div class="form-floating">
                                <input type="date" name="tour_date" class="form-control rounded-3" id="dateInput" required min="{{ date('Y-m-d') }}">
                                <label for="dateInput">Tour Date</label>
                            </div>
                        </div>
                        <div class="col-md-5 mb-3">
                            <div class="form-floating">
                                <input type="number" name="peserta" class="form-control rounded-3" id="guestInput" min="1" value="1" required>
                                <label for="guestInput">Guests</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-3">
                        <button type="submit" class="btn btn-primary rounded-pill py-3 fw-bold shadow border-0">
                            <i class="bi bi-send-fill me-2"></i>Send Booking Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection