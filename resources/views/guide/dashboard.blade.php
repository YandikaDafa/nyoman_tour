@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row g-3 mb-4">
    {{-- Card 1: Total Jadwal Aktif --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 h-100">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 bg-primary-subtle text-primary rounded p-3 me-3">
                    <i class="bi bi-calendar-event fs-4"></i>
                </div>
                <div>
                    <h6 class="text-muted small mb-1">Upcoming Tours</h6>
                    <h4 class="fw-bold mb-0">{{ $stats['upcoming_tours'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- REVISI DOSEN: Statistik Bulanan --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 h-100">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 bg-success-subtle text-success rounded p-3 me-3">
                    <i class="bi bi-award fs-4"></i>
                </div>
                <div>
                    <h6 class="text-muted small mb-1">Selesai ({{ now()->format('F') }})</h6>
                    <h4 class="fw-bold mb-0">{{ $stats['completed_this_month'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Card 3: Total Historis (Opsional) --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 h-100">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 bg-info-subtle text-info rounded p-3 me-3">
                    <i class="bi bi-check-all fs-4"></i>
                </div>
                <div>
                    <h6 class="text-muted small mb-1">Total All Time</h6>
                    <h4 class="fw-bold mb-0">{{ $stats['total_tours'] }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Notifikasi Jadwal Tour</h5>
                    <span class="badge bg-primary rounded-pill">{{ $myBookings->count() }} Jadwal Aktif</span>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($myBookings as $booking)
                        <div class="list-group-item p-4 border-start border-4 {{ $loop->first ? 'border-primary' : 'border-info' }}">
                            <div class="d-flex flex-column flex-md-row justify-content-between">
                                <div class="mb-3 mb-md-0">
                                    <div class="d-flex align-items-center mb-2">
                                        <h5 class="fw-bold text-dark mb-0 me-2">{{ $booking->package->title }}</h5>
                                        <span class="badge bg-success text-uppercase" style="font-size: 0.7rem;">{{ $booking->status }}</span>
                                    </div>
                                    <div class="text-muted small">
                                        <span class="me-3"><i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::parse($booking->tour_date)->format('d M Y') }}</span>
                                        <span class="me-3"><i class="bi bi-people me-1"></i> {{ $booking->peserta }} Orang</span>
                                        <span><i class="bi bi-person-badge me-1"></i> Tamu: <strong>{{ $booking->name }}</strong></span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->phone) }}" target="_blank" class="btn btn-outline-success btn-sm px-3 rounded-pill">
                                        <i class="bi bi-whatsapp me-1"></i> Chat
                                    </a>
                                    <a href="{{ route('guide.bookings.show', $booking->id_bookings) }}" class="btn btn-primary btn-sm px-3 rounded-pill">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                    
                                    {{-- Tombol Selesaikan Tour --}}
                                    <form action="{{ route('admin.bookings.updateStatus', $booking->id_bookings) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="btn btn-success btn-sm px-3 rounded-pill" onclick="return confirm('Apakah tour ini sudah selesai?')">
                                            <i class="bi bi-check-circle me-1"></i> Selesaikan Tour
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5">
                            <i class="bi bi-bell-slash display-1 text-light"></i>
                            <p class="text-muted mt-3">Belum ada jadwal tour aktif untuk Anda.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection