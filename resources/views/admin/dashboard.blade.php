@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Admin Dashboard</h2>
            <p class="text-muted">Welcome back, manage your tour business here.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold" id="pills-packages-tab" data-bs-toggle="pill" data-bs-target="#pills-packages" type="button" role="tab">
                <i class="bi bi-box me-2"></i>Tour Packages
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="pills-bookings-tab" data-bs-toggle="pill" data-bs-target="#pills-bookings" type="button" role="tab">
                <i class="bi bi-cart-check me-2"></i>Customer Bookings
                <span class="badge bg-danger ms-1 small">{{ $bookings->count() }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        {{-- TAB TOUR PACKAGES --}}
        <div class="tab-pane fade show active" id="pills-packages" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Image</th>
                                    <th>Package Name</th>
                                    <th>Price</th>
                                    <th>Duration</th>
                                    <th class="text-center">
                                        <a href="{{ route('admin.packages.create') }}" class="btn btn-sm btn-primary shadow-sm">
                                            <i class="bi bi-plus-lg"></i> Add New
                                        </a>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($packages as $p)
                                <tr>
                                    <td class="ps-4">
                                        <img src="{{ asset('assets/landing/img/'.$p->img) }}" alt="{{ $p->title }}" width="70" class="rounded shadow-sm">
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $p->title }}</div>
                                        <small class="text-muted">
                                            <i class="bi bi-info-circle me-1"></i> 
                                            Private tour for {{ $p->duration }} exploring Bali.
                                        </small>
                                    </td>
                                    <td><span class="fw-semibold text-primary">IDR {{ number_format($p->price, 0, ',', '.') }}</span></td>
                                    <td><span class="badge bg-info text-dark px-3">{{ $p->duration }}</span></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.packages.edit', $p->id_packages) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('admin.packages.destroy', $p->id_packages) }}" method="POST" class="d-inline">
                                                @csrf 
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger px-3 rounded-2" onclick="return confirm('Delete this package?')">
                                                    <i class="bi bi-trash me-1"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">No tour packages found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB CUSTOMER BOOKINGS --}}
        <div class="tab-pane fade" id="pills-bookings" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Booking Date</th>
                                    <th>Customer</th>
                                    <th>Tour Package</th>
                                    <th>Tour Date</th>
                                    <th>Bukti Bayar</th>
                                    <th>Status</th>
                                    <th class="text-center pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $b)
                                <tr>
                                    <td class="ps-4 small text-muted">{{ $b->created_at->format('d M Y, H:i') }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $b->name }}</div>
                                        <a href="https://wa.me/{{ $b->phone }}" target="_blank" class="text-success text-decoration-none small fw-bold">
                                            <i class="bi bi-whatsapp"></i> {{ $b->phone }}
                                        </a>
                                    </td>
                                    <td>{{ $b->package->title ?? 'N/A' }}</td>
                                    <td><span class="fw-semibold">{{ \Carbon\Carbon::parse($b->tour_date)->format('d M Y') }}</span></td>
                                    <td>
                                        @if($b->payments && $b->payments->isNotEmpty())
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalBukti{{ $b->id_bookings }}">
                                                <i class="bi bi-image"></i> View Proof
                                            </button>
                                        @else
                                            <span class="text-muted small">No proof</span>
                                        @endif
                                    </td>

                                    <td>
                                        @php $status = strtolower($b->status); @endphp
                                        @if($status == 'pending')
                                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm">
                                                <i class="bi bi-clock-history me-1"></i> PENDING
                                            </span>
                                        @elseif($status == 'confirmed')
                                            {{-- Biru untuk Confirmed --}}
                                            <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm text-white">
                                                <i class="bi bi-check-circle me-1"></i> CONFIRMED
                                            </span>
                                        @elseif($status == 'completed')
                                            {{-- Hijau untuk Completed --}}
                                            <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm text-white">
                                                <i class="bi bi-flag-fill me-1"></i> COMPLETED
                                            </span>
                                        @else
                                            <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm text-white">
                                                <i class="bi bi-x-circle me-1"></i> CANCELLED
                                            </span>
                                        @endif

                                        @if($b->id_guide)
                                            <div class="small text-muted mt-1">
                                                <i class="bi bi-person-check-fill text-primary"></i> Guide: {{ $b->guide->name ?? 'Assigned' }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- Tombol Detail & Penugasan Guide --}}
                                            <button type="button" class="btn btn-sm btn-info text-white shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPeserta{{ $b->id_bookings }}" title="Detail & Assign Guide">
                                                <i class="bi bi-people-fill"></i>
                                            </button>
                                            
                                            <form action="{{ route('admin.packages.destroy', $p->id_packages) }}" method="POST" class="d-inline">
                                                @csrf 
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger px-3 rounded-2" onclick="return confirm('Delete this package?')">
                                                    <i class="bi bi-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">No bookings received yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- --- MODALS AREA --- --}}
@foreach($bookings as $b)
    {{-- MODAL BUKTI BAYAR --}}
    @if($b->payments && $b->payments->isNotEmpty())
    <div class="modal fade" id="modalBukti{{ $b->id_bookings }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Payment Proof: {{ $b->name }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center bg-white">
                    <img src="{{ asset('assets/bukti_bayar/' . $b->payments->first()->bukti_bayar) }}" class="img-fluid rounded border shadow-sm">
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- MODAL DETAIL PESERTA & PENUGASAN GUIDE --}}
<div class="modal fade" id="modalPeserta{{ $b->id_bookings }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            
            <div class="modal-header bg-info text-white" style="background-color: #0dcaf0 !important;">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-people-fill me-2"></i>Detail Peserta & Penugasan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-0 bg-white">
                {{-- SECTION 1: AUTO-ASSIGN (MAGIC BUTTON) --}}
                <div class="p-4 border-bottom bg-light">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                            <i class="bi bi-robot text-primary fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Auto-Assign Guide</h6>
                            <small class="text-muted">Sistem akan memilihkan Guide yang kosong & beban kerja teringan.</small>
                        </div>
                    </div>
                    
                    <form action="{{ route('admin.bookings.autoAssign', $b->id_bookings) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 rounded-pill shadow-sm fw-bold">
                            <i class="bi bi-magic me-2"></i>Tugaskan Otomatis Sekarang
                        </button>
                    </form>
                </div>

                {{-- SECTION 2: MANUAL ASSIGN --}}
                <div class="p-4 border-bottom">
                    <h6 class="fw-bold mb-3"><i class="bi bi-person-badge me-2 text-primary"></i>Tugaskan Pemandu Secara Manual</h6>
                    
                    <form action="{{ route('admin.bookings.updateStatus', $b->id_bookings) }}" method="POST">
                        @csrf
                        <div class="row g-2 align-items-end">
                            <div class="col-md-8">
                                <label class="form-label small text-muted">Pilih dari daftar yang tersedia:</label>
                                <select name="id_guide" class="form-select shadow-sm border-primary" required>
                                    <option value="">-- Pilih Guide Tersedia --</option>
                                    {{-- Menggunakan variabel availableGuides yang dikirim dari controller --}}
                                    @if(isset($b->availableGuides) && count($b->availableGuides) > 0)
                                        @foreach($b->availableGuides as $guide)
                                            <option value="{{ $guide->id }}">
                                                {{ $guide->name }} (Workload: {{ $guide->bookings_count }} job)
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="" disabled>Tidak ada guide tersedia</option>
                                    @endif
                                </select>
                                <input type="hidden" name="status" value="confirmed">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-success w-100 shadow-sm fw-bold">
                                    <i class="bi bi-check-circle me-1"></i> Simpan Manual
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- SECTION 3: DAFTAR PESERTA --}}
                <div class="p-4">
                    <h6 class="fw-bold mb-3 text-secondary"><i class="bi bi-list-ul me-2"></i>Daftar Peserta Tur</h6>
                    <div class="table-responsive rounded-3 border">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 py-2 small text-uppercase">No</th>
                                    <th class="py-2 small text-uppercase">Nama Peserta</th>
                                    <th class="py-2 small text-uppercase">Usia</th>
                                    <th class="py-2 small text-uppercase">Jenis Kelamin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($b->pesertaTurs as $index => $p)
                                <tr>
                                    <td class="ps-3 text-muted small">{{ $index + 1 }}</td>
                                    <td class="fw-bold text-dark">{{ $p->nama_peserta }}</td>
                                    <td>{{ $p->usia }} Thn</td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">
                                            {{ $p->jenis_kelamin }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted small">Belum ada data detail peserta.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
            
        </div>
    </div>
</div>
@endforeach

<style>
    .modal-backdrop { z-index: 1040 !important; }
    .modal { z-index: 1050 !important; }
    .modal-content { border-radius: 12px; overflow: hidden; }
</style>
@endsection