@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    {{-- Top Ranking Section --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-trophy me-2 text-warning"></i>Most Active Guides ({{ now()->format('F Y') }})
                        </h5>
                        <span class="badge bg-white text-primary px-3 rounded-pill">Monthly Rankings</span>
                    </div>
                    <div class="row g-3">
                        @forelse($topGuides as $top)
                        <div class="col-md-4">
                            <div class="bg-white bg-opacity-10 rounded-3 p-3 d-flex align-items-center border border-white border-opacity-25">
                                <div class="flex-shrink-0 bg-white text-primary rounded-circle fw-bold d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    {{ $loop->iteration }}
                                </div>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-truncate">{{ $top->name }}</p>
                                    <small class="opacity-75">{{ $top->bookings_count }} Tours Completed</small>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <p class="small mb-0 opacity-75 italic text-center">No completed tours recorded for this month yet.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Form Register New Guide --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="bi bi-person-plus me-2 text-primary"></i>Register New Guide
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.users.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control bg-light border-0" placeholder="e.g. Nyoman Suartana" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control bg-light border-0" placeholder="nyoman@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Default Password</label>
                            <input type="password" name="password" class="form-control bg-light border-0" placeholder="Min. 8 characters" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3 shadow-sm">
                            Add Guide Member
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Guide Directory Table --}}
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Guide Directory</h5>
                    <span class="badge bg-light text-muted fw-normal">{{ $guides->count() }} registered guides</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive text-center">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 text-start">Guide Details</th>
                                    <th>Role</th>
                                    <th>Joined At</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($guides as $g)
                                <tr>
                                    <td class="ps-4 text-start">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold" style="width: 38px; height: 38px;">
                                                {{ substr($g->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $g->name }}</div>
                                                <div class="small text-muted">{{ $g->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info border border-info-subtle text-uppercase px-2" style="font-size: 0.7rem;">
                                            {{ $g->role }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">
                                        {{ $g->created_at->format('d M Y') }}
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- Button Edit (Biru) --}}
                                            <button type="button" class="btn btn-sm btn-outline-primary px-3 rounded-2" 
                                                    data-bs-toggle="modal" data-bs-target="#editModal{{ $g->id }}">
                                                <i class="bi bi-pencil-square me-1"></i> Edit
                                            </button>

                                            {{-- Button Delete (Merah) --}}
                                            <form action="{{ route('admin.users.destroy', $g->id) }}" method="POST" class="d-inline">
                                                @csrf 
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-2" 
                                                        onclick="return confirm('Are you sure you want to delete this guide account?')">
                                                    <i class="bi bi-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Modal Edit Guide --}}
                                <div class="modal fade" id="editModal{{ $g->id }}" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow rounded-4 text-start">
                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="fw-bold">Edit Guide Information</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('admin.guides.update', $g->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Full Name</label>
                                                        <input type="text" name="name" class="form-control bg-light border-0" value="{{ $g->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Email Address</label>
                                                        <input type="email" name="email" class="form-control bg-light border-0" value="{{ $g->email }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">New Password (Leave blank to keep current)</label>
                                                        <input type="password" name="password" class="form-control bg-light border-0" placeholder="Minimum 8 characters">
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary px-4 rounded-3 fw-bold">Update Data</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                @empty
                                <tr>
                                    <td colspan="4" class="py-5 text-muted">No guides found in the database.</td>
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
@endsection