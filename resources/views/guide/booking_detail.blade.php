@extends('layouts.admin') {{-- Sesuaikan dengan nama layout utama kamu --}}

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail Penugasan Tour</h2>
        <a href="{{ route('guide.dashboard') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Informasi Paket: {{ $booking->package->title }}</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nama Pemesan:</strong> {{ $booking->name }}</p>
                    <p><strong>Tanggal Tour:</strong> {{ \Carbon\Carbon::parse($booking->tour_date)->format('d F Y') }}</p>
                    <p><strong>Jumlah Peserta:</strong> {{ $booking->peserta }} Orang</p>

                    <div class="mt-3">
                        <strong>Layanan Tambahan:</strong><br>
                        @foreach($booking->services as $service)
                            <span class="badge bg-info text-dark mt-1">{{ $service->service_name }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-6">
                    <p><strong>Status Pesanan:</strong> <span class="badge bg-success">{{ strtoupper($booking->status) }}</span></p>
                    <p><strong>Email Tamu:</strong> {{ $booking->email }}</p>
                    <p><strong>Nomor Telepon:</strong> {{ $booking->phone }}</p>
                </div>
            </div>

            <hr>

            <h4>Daftar Peserta</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peserta</th>
                        <th>Jenis Kelamin</th> {{-- Tambahkan ini --}}
                        <th>Usia</th>         {{-- Tambahkan ini --}}
                    </tr>
                </thead>
                <tbody>
                    @forelse($booking->pesertaTurs as $key => $peserta)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $peserta->nama_peserta }}</td>
                            <td>{{ $peserta->jenis_kelamin }}</td> {{-- Pastikan nama kolom di DB sesuai --}}
                            <td>{{ $peserta->usia }} Tahun</td>    {{-- Pastikan nama kolom di DB sesuai --}}
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Data peserta tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection