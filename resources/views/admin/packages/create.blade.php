@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10"> {{-- Diperlebar agar muat tabel --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Add New Tour Package & Itinerary</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Bagian Utama Paket --}}
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-semibold">Package Title</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Bali Cultural Tour" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Price (IDR)</label>
                                <input type="number" name="price" class="form-control" placeholder="750000" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Duration</label>
                                <input type="text" name="duration" class="form-control" placeholder="e.g. 10 Hours" required>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-semibold">Destinations</label>
                                <input type="text" name="destinations" class="form-control" placeholder="e.g. Ubud, Tanah Lot" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Package Image</label>
                            <input type="file" name="img" class="form-control" required>
                        </div>

                        <hr class="my-4">

                        {{-- BAGIAN ITINERARY DINAMIS --}}
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="bi bi-list-ol me-2"></i>Tour Itinerary Activities</h6>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="add-itinerary">
                                + Add Activity Row
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered" id="itinerary-table">
                                <thead class="table-light">
                                    <tr class="small">
                                        <th style="width: 15%">Day/Time</th>
                                        <th style="width: 30%">Activity</th>
                                        <th>Description</th>
                                        <th style="width: 5%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <input type="text" name="itineraries[0][time]" class="form-control form-control-sm mb-1" placeholder="Time" required>
                                            <input type="text" name="itineraries[0][day_number]" class="form-control form-control-sm" placeholder="Day 1" required>
                                        </td>
                                        <td>
                                            <input type="text" name="itineraries[0][activity]" class="form-control form-control-sm" placeholder="Activity Name" required>
                                        </td>
                                        <td>
                                            <textarea name="itineraries[0][description]" class="form-control form-control-sm" rows="2" placeholder="Detail..."></textarea>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">Save Complete Package</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JavaScript untuk tambah baris otomatis --}}
<script>
    let i = 1;
    document.getElementById('add-itinerary').onclick = function() {
        let table = document.getElementById('itinerary-table').getElementsByTagName('tbody')[0];
        let row = table.insertRow();
        row.innerHTML = `
            <td>
                <input type="text" name="itineraries[${i}][time]" class="form-control form-control-sm mb-1" placeholder="Time" required>
                <input type="text" name="itineraries[${i}][day_number]" class="form-control form-control-sm" placeholder="Day 1" required>
            </td>
            <td>
                <input type="text" name="itineraries[${i}][activity]" class="form-control form-control-sm" placeholder="Activity Name" required>
            </td>
            <td>
                <textarea name="itineraries[${i}][description]" class="form-control form-control-sm" rows="2" placeholder="Detail..."></textarea>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.parentElement.remove()">×</button>
            </td>
        `;
        i++;
    };
</script>
@endsection