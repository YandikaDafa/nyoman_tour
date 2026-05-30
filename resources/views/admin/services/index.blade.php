@extends('layouts.admin') 

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Tambah Layanan Baru</h5>
                    <form action="{{ route('admin.services.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small">Nama Layanan</label>
                            {{-- Pastikan name="service_name" --}}
                            <input type="text" name="service_name" class="form-control" placeholder="Contoh: Dokumentasi" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Harga (IDR)</label>
                            <input type="number" name="price" class="form-control" placeholder="0" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-3">Simpan Layanan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Daftar Layanan Tambahan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Layanan</th>
                                    <th>Harga</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $service)
                                <tr>
                                    <td><span class="fw-bold">{{ $service->service_name }}</span></td>
                                    <td class="text-primary">IDR {{ number_format($service->price, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.services.destroy', $service->id_services) }}" method="POST" class="d-inline">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-2" onclick="return confirm('Apakah Anda yakin ingin menghapus layanan ini?')">
                                                <i class="bi bi-trash me-1"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection