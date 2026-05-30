@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="bg-primary py-5 text-center">
                    <div class="position-relative d-inline-block">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($guide->name) }}&background=fff&color=0d6efd&size=128" 
                             class="rounded-circle border border-4 border-white shadow" width="120" alt="Profile">
                    </div>
                    <h3 class="text-white fw-bold mt-3 mb-0">{{ $guide->name }}</h3>
                    <p class="text-white-50 small mb-0">Professional Guide Nyoman Tour</p>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-12 border-bottom pb-3">
                            <label class="text-muted small fw-bold text-uppercase">Nama Lengkap</label>
                            <p class="mb-0 fw-semibold fs-5 text-dark">{{ $guide->name }}</p>
                        </div>
                        
                        <div class="col-12 border-bottom pb-3">
                            <label class="text-muted small fw-bold text-uppercase">Email Address</label>
                            <p class="mb-0 fw-semibold text-dark">{{ $guide->email }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted small fw-bold text-uppercase">Role Akun</label>
                            <div>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3">{{ ucfirst($guide->role) }}</span>
                            </div>
                        </div>

                        <div class="col-md-6 text-md-end">
                            <label class="text-muted small fw-bold text-uppercase d-block">Tanggal Bergabung</label>
                            <p class="mb-0 fw-semibold text-dark">{{ $guide->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light p-3 text-center border-0">
                    <p class="small text-muted mb-0 italic">
                        <i class="bi bi-info-circle me-1"></i> Hubungi Admin jika ingin mengubah informasi profil Anda.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection