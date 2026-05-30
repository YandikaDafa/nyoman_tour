@extends('layouts.landing')

@section('content')
<style>
    /* Desain Timeline Itinerary */
    .itinerary-timeline {
        position: relative;
        padding-left: 20px;
    }
    .itinerary-timeline::before {
        content: '';
        position: absolute;
        left: 0;
        top: 10px;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }
    .itinerary-item {
        position: relative;
        padding-bottom: 1.5rem;
    }
    .itinerary-dot {
        position: absolute;
        left: -24px;
        top: 5px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #0d6efd;
        border: 2px solid #fff;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }
</style>

<div class="container py-5">
    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active">{{ $package->title }}</li>
                </ol>
            </nav>

            <h1 class="fw-bold mb-3">{{ $package->title }}</h1>
            <div class="mb-4">
                <span class="badge bg-primary px-3 py-2 rounded-pill me-2"><i class="bi bi-clock me-1"></i> {{ $package->duration }}</span>
                <span class="badge bg-success px-3 py-2 rounded-pill"><i class="bi bi-geo-alt me-1"></i> {{ $package->destinations }}</span>
            </div>
            
            <img src="{{ asset('assets/landing/img/'.$package->img) }}" class="img-fluid rounded-4 mb-4 shadow-sm w-100" style="max-height: 450px; object-fit: cover;" alt="{{ $package->title }}">

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Description</h4>
                    <p class="text-muted" style="line-height: 1.8;">{{ $package->description }}</p>
                    
                    <hr class="my-5">
                    
                    <div class="d-flex align-items-center mb-4">
                        <h4 class="fw-bold mb-0">Tour Itinerary</h4>
                        <span class="ms-3 badge bg-light text-dark border rounded-pill small fw-normal">Based on local time</span>
                    </div>

                    <div class="itinerary-timeline ms-2">
                        {{-- Menggunakan relasi itineraries dari model Package --}}
                        @if($package->itineraries && $package->itineraries->count() > 0)
                            @php 
                                // Grouping itinerary berdasarkan day_number jika ingin dipisah per hari
                                $grouped = $package->itineraries->groupBy('day_number');
                            @endphp

                            @foreach($grouped as $day => $activities)
                                <h6 class="text-primary fw-bold mb-3 mt-2"><i class="bi bi-calendar3 me-2"></i>{{ $day }}</h6>
                                
                                @foreach($activities as $item)
                                    <div class="itinerary-item">
                                        <div class="itinerary-dot"></div>
                                        <div class="d-flex align-items-baseline">
                                            <div class="text-dark fw-bold me-3" style="min-width: 85px; font-size: 0.9rem;">
                                                {{ $item->time }}
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-1" style="font-size: 1rem;">{{ $item->activity }}</h6>
                                                @if($item->description)
                                                    <p class="text-muted small mb-0">{{ $item->description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        @else
                            <div class="text-center py-4 bg-light rounded-4">
                                <i class="bi bi-calendar-x fs-2 text-muted mb-2"></i>
                                <p class="text-muted fst-italic mb-0">Rencana perjalanan terperinci belum tersedia untuk paket ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar Booking Form --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-lg rounded-4 sticky-top" style="top: 100px; z-index: 10;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">Book This Tour</h5>
                    <h3 class="text-primary fw-bold mb-4">IDR {{ number_format($package->price, 0, ',', '.') }} <small class="text-muted fs-6">/ pax</small></h3>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 rounded-3 mb-3">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_packages" value="{{ $package->id_packages }}">

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control rounded-3" placeholder="Nama Lengkap" value="{{ auth()->check() ? auth()->user()->name : '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">WhatsApp Number</label>
                            <input type="tel" name="phone" class="form-control rounded-3" placeholder="e.g. +62" required>
                        </div>
                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label class="form-label small fw-bold">Tour Date</label>
                                <input type="date" name="tour_date" class="form-control rounded-3" required min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Participant Count</label>
                                <input type="number" 
                                    name="peserta" 
                                    id="jumlah_peserta" 
                                    class="form-control" 
                                    min="1" 
                                    max="6" {{-- Tambahkan batas maksimal 6 --}}
                                    placeholder="Max: 6 persons" 
                                    required>
                                <small class="text-danger">*Max 6 persons per private car.</small>
                            </div>

                            <div id="form-peserta-tur" class="mt-3"></div>

                            <div id="total-price-display" class="mb-3 p-3 bg-light rounded-3 border d-none">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small fw-bold text-muted">Total Payment:</span>
                                <span class="h5 fw-bold text-primary mb-0">IDR <span id="text-total">0</span></span>
                            </div>
                        </div>

                        {{-- Letakkan di dalam form sebelum tombol submit --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold small">Additional Services (Optional)</label>
                            <div class="list-group">
                                @foreach($services as $service)
                                <label class="list-group-item d-flex justify-content-between align-items-center rounded-3 mb-2 border">
                                    <div>
                                        <input class="form-check-input me-2 service-checkbox" type="checkbox" 
                                            name="services[]" value="{{ $service->id_services }}" 
                                            data-price="{{ $service->price }}">
                                        {{ $service->service_name }}
                                    </div>
                                    <span class="text-primary fw-bold small">+IDR {{ number_format($service->price, 0, ',', '.') }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <input type="hidden" name="total_price" id="total_price_input">
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow mt-2">
                            <i class="bi bi-calendar-check me-2"></i> Confirm Booking
                        </button>
                    </form>
                    
                    @guest
                        <div class="mt-3 p-2 bg-light rounded-3 text-center">
                            <small class="text-muted small">Anda belum login. <a href="{{ route('login') }}" class="fw-bold text-primary">Login dulu</a> agar riwayat booking tersimpan.</small>
                        </div>
                    @endguest

                    <div class="d-flex align-items-center mt-3 p-2 bg-primary bg-opacity-10 rounded-3">
                        <i class="bi bi-shield-check text-primary fs-4 me-2"></i>
                        <small class="text-dark fw-medium" style="font-size: 0.75rem;">Instant confirmation and secure booking.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

        <script>
document.addEventListener('DOMContentLoaded', function() {
    const inputPeserta = document.getElementById('jumlah_peserta');
    const container = document.getElementById('form-peserta-tur');
    const serviceCheckboxes = document.querySelectorAll('.service-checkbox');
    const totalPriceDisplay = document.getElementById('total-price-display');
    const textTotal = document.getElementById('text-total');
    const inputTotalHidden = document.getElementById('total_price_input');

    // Ambil harga paket dasar dari server (PHP)
    const pricePerPax = {{ $package->price }};

    function calculateGrandTotal() {
        let jumlah = parseInt(inputPeserta.value) || 0;
        let totalServices = 0;

        // 1. Hitung total dari layanan tambahan yang dicentang
        serviceCheckboxes.forEach(cb => {
            if (cb.checked) {
                totalServices += parseFloat(cb.getAttribute('data-price')) || 0;
            }
        });

        // 2. Kalkulasi: (Harga Paket * Peserta) + Add-ons
        let grandTotal = (pricePerPax * jumlah) + totalServices;

        // 3. Update tampilan UI dan Input Hidden untuk database
        if (jumlah > 0) {
            totalPriceDisplay.classList.remove('d-none');
            textTotal.innerText = new Intl.NumberFormat('id-ID').format(grandTotal);
            inputTotalHidden.value = grandTotal;
        } else {
            totalPriceDisplay.classList.add('d-none');
            inputTotalHidden.value = 0;
        }
    }

    if (inputPeserta) {
        inputPeserta.addEventListener('input', function() {
            let jumlah = parseInt(this.value);

            // Proteksi jika user mengetik angka lebih dari 6
            if (jumlah > 6) {
                alert("For more than 6 persons, please contact us via WhatsApp for a special Group Rate.");
                this.value = 6;
                jumlah = 6;
            }
            
            // Jalankan kalkulasi harga
            calculateGrandTotal();

            // Render Form Dinamis Peserta
            container.innerHTML = ''; 
            if (jumlah > 0) {
                for (let i = 1; i <= jumlah; i++) {
                    container.innerHTML += `
                        <div class="card mb-3 border-primary shadow-sm">
                            <div class="card-body">
                                <h6 class="fw-bold text-primary mb-3">Participant No-${i}</h6>
                                <div class="mb-2">
                                    <input type="text" name="nama_peserta[]" class="form-control" placeholder="Name" required>
                                </div>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="number" name="usia_peserta[]" 
                                            class="form-control form-control-sm" 
                                            placeholder="Age" 
                                            min="1" 
                                            oninput="if(this.value < 1) this.value = 1;" 
                                            required>
                                    </div>
                                    <div class="col-6">
                                        <select name="jenis_kelamin[]" class="form-select form-select-sm" required>
                                            <option value="" disabled selected>Gender</option>
                                            <option value="Laki-laki">Male</option>
                                            <option value="Perempuan">Female</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                }
            }
        });
    }

    // Listener untuk setiap checkbox layanan tambahan
    serviceCheckboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            calculateGrandTotal();
        });
    });

});
</script>
@endsection