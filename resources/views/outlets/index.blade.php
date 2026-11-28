@extends('layouts.app')
@section('title', 'Outlets & Locations')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1">Outlets & Locations</h4>
        <p class="text-muted small mb-0">Manage operational centers, stores and branch locations.</p>
    </div>
    <button class="btn btn-primary-custom btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#outletModal">
        <i class="bi bi-geo-alt-fill me-1"></i> Add Outlet
    </button>
</div>

<div class="card card-custom">
    <!-- Desktop Table View -->
    <div class="d-none d-md-block">
        <div class="table-responsive">
            <table class="table table-custom table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Outlet Name</th>
                        <th>Code</th>
                        <th>City</th>
                        <th>Staff Assigned</th>
                        <th>Checklists</th>
                        <th>Timezone</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($outlets as $outlet)
                        <tr>
                            <td class="fw-semibold text-dark">{{ $outlet->name }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $outlet->code ?: 'N/A' }}</span></td>
                            <td>{{ $outlet->city ?: 'Bengaluru' }}</td>
                            <td><span class="badge bg-primary-subtle text-primary">{{ $outlet->staff_count }} staff</span></td>
                            <td><span class="badge bg-secondary-subtle text-secondary">{{ $outlet->checklist_count }} tasks</span></td>
                            <td class="small text-muted">{{ $outlet->timezone }}</td>
                            <td>
                                <span class="badge {{ $outlet->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($outlet->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <form action="{{ route('outlets.delete', $outlet->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this outlet?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-light border text-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No outlets registered.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="d-md-none p-3">
        @forelse($outlets as $outlet)
            <div class="mobile-data-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="fw-bold text-dark">{{ $outlet->name }}</div>
                        <span class="badge bg-light text-muted border">{{ $outlet->code ?: 'N/A' }}</span>
                    </div>
                    <span class="badge {{ $outlet->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($outlet->status) }}
                    </span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label">City</span>
                    <span class="mobile-value">{{ $outlet->city ?: 'Bengaluru' }}</span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label">Staff Count</span>
                    <span class="mobile-value"><span class="badge bg-primary-subtle text-primary">{{ $outlet->staff_count }} staff</span></span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label">Tasks</span>
                    <span class="mobile-value">{{ $outlet->checklist_count }} tasks</span>
                </div>
                <div class="d-flex justify-content-end pt-2 mt-2 border-top">
                    <form action="{{ route('outlets.delete', $outlet->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this outlet?');">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash me-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-muted">No outlets registered.</div>
        @endforelse
    </div>
</div>

<!-- Add Outlet Modal -->
<div class="modal fade" id="outletModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Add Outlet Location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('outlets.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Outlet Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Koramangala Store" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Outlet Code</label>
                            <input type="text" name="code" class="form-control" placeholder="OUT-004">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">City</label>
                            <input type="text" name="city" class="form-control" placeholder="Bengaluru">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Full outlet street address"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom px-4">Create Outlet</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
