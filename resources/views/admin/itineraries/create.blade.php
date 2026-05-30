@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            {{-- Breadcrumb untuk navigasi --}}
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add Itinerary</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="bi bi-calendar-event text-primary fs-4"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Add Tour Itinerary</h5>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('admin.itineraries.store') }}" method="POST">
                        @csrf
                        
                        {{-- Dropdown Pilih Paket --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Select Tour Package</label>
                            <select name="id_packages" class="form-select rounded-3 @error('id_packages') is-invalid @enderror">
                                <option value="" selected disabled>-- Choose a Package --</option>
                                @foreach($packages as $p)
                                    <option value="{{ $p->id_packages }}" {{ old('id_packages') == $p->id_packages ? 'selected' : '' }}>
                                        {{ $p->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_packages')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Choose which package this activity belongs to.</div>
                        </div>

                        <div class="row">
                            {{-- Hari Ke- (Day Number) --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Day Number</label>
                                <input type="text" name="day_number" class="form-control rounded-3 @error('day_number') is-invalid @enderror" 
                                       placeholder="e.g., Day 1" value="{{ old('day_number') }}" required>
                                @error('day_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Waktu (Time) --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Time</label>
                                <input type="text" name="time" class="form-control rounded-3 @error('time') is-invalid @enderror" 
                                       placeholder="e.g., 08:30 - 09:30 AM" value="{{ old('time') }}" required>
                                @error('time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Aktivitas --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Activity Name</label>
                            <input type="text" name="activity" class="form-control rounded-3 @error('activity') is-invalid @enderror" 
                                   placeholder="e.g., Hotel Pick-up" value="{{ old('activity') }}" required>
                            @error('activity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Description (Optional)</label>
                            <textarea name="description" class="form-control rounded-3" rows="4" 
                                      placeholder="Provide more details about this specific activity...">{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-2">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light rounded-pill px-4 text-muted">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm fw-bold">
                                Save Itinerary
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            {{-- Tips Card --}}
            <div class="alert alert-info border-0 rounded-4 mt-4 shadow-sm py-3 px-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-lightbulb-fill fs-4 me-3"></i>
                    <small><strong>Pro Tip:</strong> Add itineraries sequentially. These will appear on the package detail page for your customers to see.</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection