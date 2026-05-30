@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-cart-check me-2 text-primary"></i>Customer Bookings</h2>
            <p class="text-muted small mb-0">Kelola pembayaran, status, dan penugasan di sini.</p>
        </div>
        <span class="badge bg-primary rounded-pill px-3 py-2 shadow-sm">{{ $bookings->count() }} Total Orders</span>
    </div>

    {{-- Alert Notifications --}}
    @if ($errors->has('id_guide'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                <div>
                    <strong>Action Required!</strong><br>
                    {{ $errors->first('id_guide') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        </div>
    @endif

    {{-- Main Table Card --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">Customer / Package</th>
                            <th>Contact</th>
                            <th>Tour Date</th>
                            <th>Pax</th>
                            <th>Total Price</th>
                            <th>Assigned Guide</th>
                            <th>Status</th>
                            <th class="text-center pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="fw-bold text-dark">{{ $booking->name }}</div>
                                <div class="small text-muted mb-1">{{ $booking->package->title ?? 'Unnamed Package' }}</div>
                                
                                @if($booking->services && $booking->services->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        @foreach($booking->services as $service)
                                            <span class="badge bg-info-subtle text-info border border-info-subtle shadow-sm" style="font-size: 10px;">
                                                <i class="bi bi-plus-circle me-1"></i>{{ $service->service_name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>

                            {{-- KOLOM KONTAK & FOLLOW UP --}}
                            <td>
                                @php
                                    $cleanPhone = preg_replace('/[^0-9]/', '', $booking->phone);
                                    $waMessage = "Hallo " . $booking->name . ",\n\n" .
                                               "Nyoman Tour here, we would like to confirm your booking:\n" .
                                               "- Package: " . ($booking->package->title ?? 'Tour Package') . "\n" .
                                               "- Tour Date: " . \Carbon\Carbon::parse($booking->tour_date)->format('d M Y') . "\n\n" .
                                               "Your payment status is currently pending. Please submit your proof of payment through our website or reply to this message. Thank you!";
                                    $encodedMsg = rawurlencode($waMessage);
                                @endphp
                                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $encodedMsg }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm mb-1">
                                    <i class="bi bi-whatsapp me-1"></i> Follow Up
                                </a>
                                <div class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $booking->phone }}</div>
                            </td>

                            <td>
                                <div class="fw-medium">
                                    <i class="bi bi-calendar-event me-1 text-primary"></i> 
                                    {{ \Carbon\Carbon::parse($booking->tour_date)->format('d M Y') }}
                                </div>
                            </td>

                            <td><span class="badge bg-light text-dark border">{{ $booking->peserta }} Pax</span></td>

                            <td class="fw-bold text-primary">IDR {{ number_format($booking->total_price, 0, ',', '.') }}</td>

                            <td>
                                @if($booking->guide)
                                    <span class="badge bg-info text-dark">
                                        <i class="bi bi-person-check me-1"></i> {{ $booking->guide->name }}
                                    </span>
                                @else
                                    {{-- Tombol Cepat Auto Assign --}}
                                    <form action="{{ route('admin.bookings.autoAssign', $booking->id_bookings) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-light text-primary border shadow-sm rounded-pill px-3">
                                            <i class="bi bi-magic me-1"></i> Auto Assign
                                        </button>
                                    </form>
                                @endif
                            </td>

                            <td>
                                @php
                                    $statusColor = [
                                        'pending' => 'warning',
                                        'confirmed' => 'primary',
                                        'completed' => 'success',
                                        'cancelled' => 'danger'
                                    ][$booking->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $statusColor }} text-capitalize px-3 rounded-pill">{{ $booking->status }}</span>
                            </td>

                            <td class="text-center pe-4">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary rounded-3 me-2" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $booking->id_bookings }}">
                                        <i class="bi bi-pencil-square"></i> Manage
                                    </button>
                                    <form action="{{ route('admin.bookings.destroy', $booking->id_bookings) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this booking?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger rounded-3 me-2"><i class="bi bi-trash me-1"></i>Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- Modal Manage Order --}}
                        <div class="modal fade" id="modalEdit{{ $booking->id_bookings }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-4">
                                    <div class="modal-header border-0 pb-0 px-4 pt-4">
                                        <h5 class="fw-bold">Manage Order #{{ $booking->id_bookings }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <form action="{{ route('admin.bookings.updateStatus', $booking->id_bookings) }}" method="POST">
                                            @csrf
                                            <div class="mb-4">
                                                <label class="form-label small fw-bold">Order Status</label>
                                                <select name="status" class="form-select rounded-3 bg-light border-0">
                                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                    <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                </select>
                                                <small class="text-muted">Changing to 'Confirmed' will require a Guide.</small>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label small fw-bold text-primary">Assign Tour Guide</label>
                                                <select name="id_guide" class="form-select rounded-3 border-primary bg-primary bg-opacity-10">
                                                    <option value="">-- Select Available Guide --</option>
                                                    @foreach($booking->availableGuides as $guide)
                                                        <option value="{{ $guide->id }}" {{ $booking->id_guide == $guide->id ? 'selected' : '' }}>
                                                            {{ $guide->name }} (Month Jobs: {{ $guide->bookings_count }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="p-3 bg-light rounded-4 mb-2 text-center border border-dashed">
                                                <p class="small fw-bold mb-2 text-muted uppercase">Payment Proof</p>
                                                @if($booking->payments && $booking->payments->isNotEmpty())
                                                    <a href="{{ asset('assets/bukti_bayar/' . $booking->payments->first()->bukti_bayar) }}" target="_blank">
                                                        <img src="{{ asset('assets/bukti_bayar/' . $booking->payments->first()->bukti_bayar) }}" 
                                                             class="img-fluid rounded shadow-sm" 
                                                             style="max-height: 180px; object-fit: cover;">
                                                    </a>
                                                    <p class="small mt-2 text-primary">Click image to enlarge</p>
                                                @else
                                                    <div class="py-4">
                                                        <i class="bi bi-images fs-2 text-muted"></i>
                                                        <p class="text-muted small mb-0">No payment proof uploaded yet.</p>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="modal-footer border-0 px-0 pb-0 pt-3">
                                                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary rounded-3 px-4 fw-bold">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="text-muted mt-2">No bookings found in the database.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection