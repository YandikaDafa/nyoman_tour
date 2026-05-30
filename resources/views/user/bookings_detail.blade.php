@extends('layouts.landing')

@section('content')
<style>
    /* CSS Kustom Nyoman Tour */
    .bg-custom-blue { background-color: #006699 !important; }
    .text-custom-blue { color: #006699 !important; }
    .btn-custom-blue { background-color: #006699 !important; color: white !important; border: none; }
    .btn-custom-blue:hover { background-color: #005580 !important; color: white !important; }
    .btn-outline-custom-blue { border-color: #006699 !important; color: #006699 !important; }
    .btn-outline-custom-blue:hover { background-color: #006699 !important; color: white !important; }
    .card-detail { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .status-badge { font-size: 0.85rem; letter-spacing: 0.5px; }
    .service-item { font-size: 0.9rem; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            {{-- ALERT SUCCESS/ERROR --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Order Details</h2>
                <a href="{{ route('user.bookings') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                    <i class="bi bi-arrow-left me-2"></i>Back to History
                </a>
            </div>

            <div class="card card-detail overflow-hidden">
                {{-- HEADER --}}
                <div class="card-header bg-custom-blue text-white p-4 border-0">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="mb-1 opacity-75 small text-uppercase fw-bold">ID Booking: #{{ $booking->id_bookings }}</h5>
                            <h3 class="mb-0 fw-bold">{{ $booking->package->title ?? 'Package Information Unavailable' }}</h3>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            @php
                                $status = strtolower($booking->status);
                                $badgeClass = match($status) {
                                    'pending' => 'bg-warning text-dark',
                                    'confirmed' => 'bg-info text-white',
                                    'completed' => 'bg-success text-white',
                                    'cancelled' => 'bg-danger text-white',
                                    default => 'bg-secondary text-white',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }} px-4 py-2 rounded-pill shadow-sm status-badge">
                                <i class="bi bi-info-circle me-1"></i> {{ strtoupper($status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4 p-lg-5">
                    {{-- INFO PEMESAN & JADWAL --}}
                    <div class="row g-4">
                        <div class="col-md-6 border-end">
                            <h6 class="text-muted fw-bold small text-uppercase mb-3">Customer Information</h6>
                            <div class="d-flex mb-2">
                                <i class="bi bi-person me-3 text-custom-blue"></i>
                                <div>
                                    <span class="d-block text-dark fw-bold">{{ $booking->name }}</span>
                                    <span class="small text-muted">Lead Customer</span>
                                </div>
                            </div>
                            <p class="mb-2 text-muted small"><i class="bi bi-envelope me-3"></i>{{ $booking->email }}</p>
                            <p class="mb-0 text-muted small"><i class="bi bi-whatsapp me-3"></i>{{ $booking->phone }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted fw-bold small text-uppercase mb-3">Schedule & Summary</h6>
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-calendar-check me-3 fs-4 text-custom-blue"></i>
                                <div>
                                    <span class="text-muted d-block small">Tour Date</span>
                                    <span class="fw-bold">{{ \Carbon\Carbon::parse($booking->tour_date)->format('d F Y') }}</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-people me-3 fs-4 text-custom-blue"></i>
                                <div>
                                    <span class="text-muted d-block small">Participants</span>
                                    <span class="fw-bold">{{ $booking->peserta }} Person</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-5 opacity-25">

                    {{-- DAFTAR PESERTA --}}
                    <h6 class="text-muted fw-bold small text-uppercase mb-3">Participant List</h6>
                    <div class="table-responsive mb-5">
                        <table class="table table-hover border-start border-end">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3 py-3 border-0">Name</th>
                                    <th class="py-3 border-0">Age</th>
                                    <th class="py-3 border-0">Gender</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($booking->pesertaTurs as $p)
                                <tr class="align-middle">
                                    <td class="ps-3 fw-semibold">{{ $p->nama_peserta }}</td>
                                    <td>{{ $p->usia }} Years</td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-3 py-1 rounded-pill">{{ $p->jenis_kelamin }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">No specific participant details provided.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- PEMBAYARAN & BILLING SUMMARY --}}
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6 class="text-muted fw-bold small text-uppercase mb-3">Payment Receipt</h6>
                            @php $latestPayment = $booking->payments->first(); @endphp

                            @if($latestPayment)
                                <div class="card bg-light border-0 rounded-4 overflow-hidden">
                                    <div class="p-3 text-center bg-white border-bottom">
                                        <img src="{{ asset('assets/bukti_bayar/' . $latestPayment->bukti_bayar) }}" 
                                             class="img-fluid rounded shadow-sm" style="max-height: 200px; cursor: pointer;"
                                             onclick="window.open(this.src)">
                                    </div>
                                    <div class="p-3 d-flex justify-content-between align-items-center">
                                        <span class="small text-muted">Uploaded: {{ $latestPayment->created_at->format('d M Y') }}</span>
                                        <span class="badge bg-{{ $latestPayment->status == 'success' ? 'success' : ($latestPayment->status == 'pending' ? 'warning text-dark' : 'danger') }} px-3">
                                            {{ strtoupper($latestPayment->status) }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="bg-light p-4 rounded-4 text-center border-dashed border-2" style="border-style: dashed !important; border-color: #dee2e6 !important;">
                                    <i class="bi bi-file-earmark-x fs-1 text-muted"></i>
                                    <p class="small text-muted mt-2">No payment receipt uploaded yet.</p>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-muted fw-bold small text-uppercase mb-3">Billing Summary</h6>
                            <div class="bg-light p-4 rounded-4 shadow-sm border border-white">
                                {{-- Harga Paket Utama --}}
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">Package: {{ $booking->package->title ?? 'Base Package' }}</span>
                                    <span class="fw-semibold">IDR {{ number_format(($booking->package->price ?? 0) * $booking->peserta, 0, ',', '.') }}</span>
                                </div>

                                {{-- LAYANAN TAMBAHAN --}}
                                @if($booking->services && $booking->services->isNotEmpty())
                                    <div class="mb-2">
                                        <small class="text-custom-blue fw-bold text-uppercase" style="font-size: 0.75rem;">Additional Services</small>
                                    </div>
                                    @foreach($booking->services as $service)
                                        <div class="d-flex justify-content-between mb-2 service-item">
                                            <span class="text-muted"><i class="bi bi-plus-circle me-2 text-info"></i>{{ $service->service_name }}</span>
                                            <span class="fw-semibold text-dark">+ IDR {{ number_format($service->price ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                @endif

                                <hr class="my-3 opacity-10">
                                
                                <div class="d-flex justify-content-between align-items-center pt-2">
                                    <span class="fw-bold fs-5 text-dark">Total Bill</span>
                                    <div class="text-end">
                                        <span class="fw-bold text-custom-blue fs-4 d-block">
                                            IDR {{ number_format($booking->total_price, 0, ',', '.') }}
                                        </span>
                                        <small class="text-muted" style="font-size: 0.7rem;">Taxes and fees included</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- FORM UPLOAD JIKA PENDING/BELUM ADA --}}
                    @if(!$latestPayment || $latestPayment->status == 'rejected')
                        <div class="mt-5 p-4 bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-4 shadow-sm">
                            <h5 class="fw-bold text-custom-blue mb-3">
                                <i class="bi bi-cloud-arrow-up me-2"></i>Upload Payment Receipt
                            </h5>
                            <p class="small text-muted mb-4">Your booking is currently pending. Please upload your transfer receipt to proceed with verification.</p>
                            
                            <form action="{{ route('user.bookings.upload', $booking->id_bookings) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-9">
                                        <label class="small text-muted mb-1">Choose Image File (JPG/PNG)</label>
                                        <input type="file" name="bukti_bayar" class="form-control rounded-pill p-2" required accept="image/*">
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-custom-blue w-100 rounded-pill fw-bold" style="height: calc(2.25rem + 2px);">
                                            Submit Proof
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @endif
                </div> {{-- End Card Body --}}
            </div> {{-- End Card --}}
        </div>
    </div>
</div>
@endsection