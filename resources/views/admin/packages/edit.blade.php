@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10"> {{-- Diperlebar sedikit agar tabel itinerary lebih lega --}}
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold mb-0 text-primary">Edit Tour Package: {{ $package->title }}</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.packages.update', $package->id_packages) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Section 1: Basic Information --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Package Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $package->title) }}" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Price (IDR)</label>
                                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $package->price) }}" required>
                                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Duration</label>
                                <input type="text" name="duration" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', $package->duration) }}" required>
                                @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Destinations</label>
                            <input type="text" name="destinations" class="form-control @error('destinations') is-invalid @enderror" value="{{ old('destinations', $package->destinations) }}" required>
                            @error('destinations') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" required>{{ old('description', $package->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block">Current Image</label>
                            <div class="mb-2">
                                <img src="{{ asset('assets/landing/img/'.$package->img) }}" alt="Current Image" width="150" class="rounded shadow-sm border">
                            </div>
                            <label class="form-label fw-semibold">Change Image (Optional)</label>
                            <input type="file" name="img" class="form-control @error('img') is-invalid @enderror">
                            <small class="text-muted">Leave empty if you don't want to change the image.</small>
                            @error('img') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Section 2: Manage Itinerary --}}
                        <hr class="my-5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-bold mb-0">Tour Itinerary Activities</h6>
                                <small class="text-muted">You can edit existing schedules or add new ones.</small>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" id="add-itinerary">
                                <i class="bi bi-plus-circle me-1"></i> Add Activity
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle" id="itinerary-table">
                                <thead class="table-light small fw-bold">
                                    <tr>
                                        <th style="width: 15%">Day</th>
                                        <th style="width: 15%">Time</th>
                                        <th style="width: 30%">Activity</th>
                                        <th>Description</th>
                                        <th style="width: 5%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Menampilkan Itinerary yang sudah ada di DB --}}
                                    @foreach($package->itineraries as $index => $itinerary)
                                    <tr>
                                        <td>
                                            <input type="text" name="itineraries[{{ $index }}][day_number]" class="form-control form-control-sm" value="{{ $itinerary->day_number }}" placeholder="e.g., Day 1" required>
                                        </td>
                                        <td>
                                            <input type="text" name="itineraries[{{ $index }}][time]" class="form-control form-control-sm" value="{{ $itinerary->time }}" placeholder="08:00 AM" required>
                                        </td>
                                        <td>
                                            <input type="text" name="itineraries[{{ $index }}][activity]" class="form-control form-control-sm" value="{{ $itinerary->activity }}" required>
                                        </td>
                                        <td>
                                            <textarea name="itineraries[{{ $index }}][description]" class="form-control form-control-sm" rows="1">{{ $itinerary->description }}</textarea>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-link text-danger p-0" onclick="this.parentElement.parentElement.remove()">
                                                <i class="bi bi-trash fs-5"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-4 border-top mt-4">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light px-4 fw-semibold text-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary px-5 shadow-sm fw-bold">
                                Update Complete Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script untuk menambah baris Itinerary secara dinamis --}}
<script>
    let i = {{ $package->itineraries->count() }};
    document.getElementById('add-itinerary').onclick = function() {
        let table = document.getElementById('itinerary-table').getElementsByTagName('tbody')[0];
        let row = table.insertRow();
        row.innerHTML = `
            <td>
                <input type="text" name="itineraries[${i}][day_number]" class="form-control form-control-sm" placeholder="Day 1" required>
            </td>
            <td>
                <input type="text" name="itineraries[${i}][time]" class="form-control form-control-sm" placeholder="08:00 AM" required>
            </td>
            <td>
                <input type="text" name="itineraries[${i}][activity]" class="form-control form-control-sm" placeholder="Activity name" required>
            </td>
            <td>
                <textarea name="itineraries[${i}][description]" class="form-control form-control-sm" rows="1"></textarea>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-link text-danger p-0" onclick="this.parentElement.parentElement.remove()">
                    <i class="bi bi-trash fs-5"></i>
                </button>
            </td>
        `;
        i++;
    };
</script>
@endsection