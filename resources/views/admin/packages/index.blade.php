@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="bi bi-box-seam me-2 text-primary"></i>Tour Packages
            </h2>
            <p class="text-muted">Kelola penawaran perjalanan dan destinasi aktif Anda</p>
        </div>
        <a href="{{ route('admin.packages.create') }}" class="btn btn-primary rounded-3 px-4">
            <i class="bi bi-plus-lg me-2"></i>Create New Package
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="row">
        {{-- SEKARANG MENGGUNAKAN col-12 (FULL WIDTH) --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Active Packages</h5>
                        {{-- Badge untuk menghitung total paket --}}
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                            Total: {{ $packages->count() }} Packages
                        </span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted">
                                <tr>
                                    <th class="ps-4" style="width: 100px;">Image</th>
                                    <th>Package Name & Destinations</th>
                                    <th>Price / Pax</th>
                                    <th>Duration</th>
                                    <th class="text-center pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($packages as $package)
                                <tr>
                                    <td class="ps-4">
                                        <img src="{{ asset('assets/landing/img/'.$package->img) }}" 
                                             class="rounded-3 shadow-sm" 
                                             style="width: 70px; height: 50px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark fs-6">{{ $package->title }}</div>
                                        <div class="small text-muted">
                                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $package->destinations }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary">
                                            IDR {{ number_format($package->price, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border-0 shadow-none px-3 py-2">
                                            <i class="bi bi-clock me-1 text-muted"></i> {{ $package->duration }}
                                        </span>
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.packages.edit', $package->id_packages) }}" 
                                               class="btn btn-sm btn-outline-primary px-3 rounded-2">
                                                <i class="bi bi-pencil-square me-1"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.packages.destroy', $package->id_packages) }}" method="POST" class="d-inline"onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket ini?')">
                                                @csrf 
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-2">
                                                    <i class="bi bi-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="py-4">
                                            <i class="bi bi-folder2-open display-4 text-muted d-block mb-3"></i>
                                            <span class="text-muted">No packages available. Start by creating one!</span>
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
    </div>
</div>

<style>
    /* Styling tambahan agar UI lebih halus */
    .bg-light-primary { background-color: #f0f7ff; }
    .bg-light-danger { background-color: #fff5f5; }
    .table thead th { font-size: 0.8rem; letter-spacing: 0.5px; text-transform: uppercase; }
    .table tbody td { border-bottom: 1px solid #f8f9fa; }
</style>
@endsection