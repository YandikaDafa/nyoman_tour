@extends('layouts.landing')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">My Order History</h2>
    </div>

    {{-- Alert Success/Error --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($bookings->isEmpty())
        <div class="alert alert-info rounded-4 border-0 shadow-sm p-4 text-center">
            <i class="bi bi-info-circle-fill fs-3 d-block mb-3"></i>
            <div>
                You don't have any orders yet. <a href="/#packages" class="fw-bold text-decoration-none">Search for tours now!</a>
            </div>
        </div>
    @else
        <div class="table-responsive shadow-sm rounded-4">
            <table class="table table-hover align-middle bg-white mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 py-3">Tour Package</th>
                        <th class="py-3">Tour Date</th>
                        <th class="py-3 text-center">Participants</th>
                        <th class="py-3">Status</th>
                        <th class="text-end pe-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $booking->package->title ?? 'Package Deleted' }}</div>
                            @if($booking->guide)
                                <div class="small text-muted mt-1">
                                    <i class="bi bi-person-badge me-1"></i> Guide: <strong>{{ $booking->guide->name }}</strong>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-calendar3 me-2 text-muted"></i>
                                {{ date('d M Y', strtotime($booking->tour_date)) }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border px-3 rounded-pill">
                                {{ $booking->peserta }} Person
                            </span>
                        </td>
                        <td>
                            @php 
                                $status = strtolower($booking->status); 
                                $badgeClass = match($status) {
                                    'pending'   => 'bg-warning text-dark',
                                    'confirmed' => 'bg-primary',
                                    'completed' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    default     => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                {{-- Tombol Detail - Pastikan nama route ini ADA di web.php --}}
                                <a href="{{ route('user.bookings_detail', $booking->id_bookings) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>

                                @if($status == 'pending')
                                    <form action="{{ route('user.bookings.cancel', $booking->id_bookings) }}" method="POST"> 
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-2" onclick="return confirm('Are you sure you want to cancel this booking?')">
                                            <i class="bi bi-trash me-1"></i> Cancel
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<style>
    .table thead th {
        font-weight: 600;
        font-size: 0.9rem;
        color: #6c757d;
        border-top: none;
    }
    .table tbody td {
        padding-top: 1.2rem;
        padding-bottom: 1.2rem;
    }
    .rounded-4 { border-radius: 1rem !important; }
    .shadow-sm { box-shadow: 0 .125rem .25rem rgba(0,0,0,.075) !important; }
</style>
@endsection