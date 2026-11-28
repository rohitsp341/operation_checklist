@extends('layouts.app')
@section('title', 'Operations Dashboard')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Operations Overview</h4>
        <p class="text-muted small mb-0">Real-time status of operations checklists, review queues and site compliance.</p>
    </div>
    <div class="d-flex flex-wrap gap-2 w-100 w-sm-auto">
        <a href="{{ route('staff.checklists') }}" class="btn btn-outline-primary btn-sm rounded-3 px-3 py-2 text-nowrap flex-grow-1 flex-sm-grow-0">
            <i class="bi bi-phone me-1"></i> Staff Mobile View
        </a>
        <a href="{{ route('checklists.index') }}" class="btn btn-primary-custom btn-sm rounded-3 px-3 py-2 text-nowrap flex-grow-1 flex-sm-grow-0">
            <i class="bi bi-plus-lg me-1"></i> Manage Checklists
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-2 g-md-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card card-custom p-3 border-start border-4 border-primary">
            <div class="small text-muted fw-semibold">Scheduled</div>
            <div class="fs-4 fw-bold text-dark mt-1">{{ $totalScheduled }}</div>
            <small class="text-muted">Total instances</small>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card card-custom p-3 border-start border-4 border-info">
            <div class="small text-muted fw-semibold">Due & In Progress</div>
            <div class="fs-4 fw-bold text-info mt-1">{{ $dueCount }}</div>
            <small class="text-muted">Awaiting staff</small>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card card-custom p-3 border-start border-4 border-warning">
            <div class="small text-muted fw-semibold">Pending Review</div>
            <div class="fs-4 fw-bold text-warning mt-1">{{ $pendingCount }}</div>
            <small class="text-muted">Awaiting reviewer</small>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card card-custom p-3 border-start border-4 border-danger">
            <div class="small text-muted fw-semibold">Rework Released</div>
            <div class="fs-4 fw-bold text-danger mt-1">{{ $reworkCount }}</div>
            <small class="text-muted">Defects found</small>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card card-custom p-3 border-start border-4 border-success">
            <div class="small text-muted fw-semibold">Approved & Closed</div>
            <div class="fs-4 fw-bold text-success mt-1">{{ $closedCount }}</div>
            <small class="text-muted">Verified operations</small>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card card-custom p-3 border-start border-4 border-secondary">
            <div class="small text-muted fw-semibold">Completion Rate</div>
            <div class="fs-4 fw-bold text-primary mt-1">{{ $completionRate }}%</div>
            <small class="text-muted">Overall compliance</small>
        </div>
    </div>
</div>

<!-- Recent Submissions Table & Mobile Cards -->
<div class="card card-custom">
    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">Recent Operations Instances</h6>
        <a href="{{ route('reviews.index') }}" class="small fw-semibold text-primary text-decoration-none">View All Queue &rarr;</a>
    </div>

    <!-- Desktop View -->
    <div class="d-none d-md-block">
        <div class="table-responsive">
            <table class="table table-custom table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Checklist Instance</th>
                        <th>Outlet / Location</th>
                        <th>Staff Submitter</th>
                        <th>Scheduled Window</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentInstances as $inst)
                        <tr>
                            <td class="fw-semibold text-dark">{{ $inst->title }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $inst->outlet_name ?: 'MG Road' }}</span></td>
                            <td>{{ $inst->submitter_name ?: 'Ramesh' }}</td>
                            <td class="small text-muted">
                                {{ date('d M, h:i A', strtotime($inst->scheduled_at)) }}
                            </td>
                            <td>
                                @if($inst->status === 'due')
                                    <span class="badge bg-primary">Due</span>
                                @elseif($inst->status === 'in_progress')
                                    <span class="badge bg-info text-dark">In Progress</span>
                                @elseif($inst->status === 'pending_review' || $inst->status === 'resubmitted')
                                    <span class="badge bg-warning text-dark">Pending Review</span>
                                @elseif($inst->status === 'rework_required')
                                    <span class="badge bg-danger">Rework</span>
                                @elseif($inst->status === 'closed')
                                    <span class="badge bg-success">Closed</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('reviews.show', $inst->id) }}" class="btn btn-sm btn-light border text-primary">
                                    <i class="bi bi-eye me-1"></i> Review
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No checklist operations recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile View -->
    <div class="d-md-none p-3">
        @forelse($recentInstances as $inst)
            <div class="mobile-data-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="fw-bold text-dark">{{ $inst->title }}</div>
                    <div>
                        @if($inst->status === 'due')
                            <span class="badge bg-primary">Due</span>
                        @elseif($inst->status === 'in_progress')
                            <span class="badge bg-info text-dark">In Progress</span>
                        @elseif($inst->status === 'pending_review' || $inst->status === 'resubmitted')
                            <span class="badge bg-warning text-dark">In Review</span>
                        @elseif($inst->status === 'rework_required')
                            <span class="badge bg-danger">Rework</span>
                        @elseif($inst->status === 'closed')
                            <span class="badge bg-success">Closed</span>
                        @endif
                    </div>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label">Outlet</span>
                    <span class="mobile-value">{{ $inst->outlet_name ?: 'MG Road' }}</span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label">Submitter</span>
                    <span class="mobile-value">{{ $inst->submitter_name ?: 'Ramesh' }}</span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label">Scheduled</span>
                    <span class="mobile-value">{{ date('d M, h:i A', strtotime($inst->scheduled_at)) }}</span>
                </div>
                <div class="d-flex justify-content-end pt-2 mt-2 border-top">
                    <a href="{{ route('reviews.show', $inst->id) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye me-1"></i> Review Details
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-muted">No checklist operations recorded yet.</div>
        @endforelse
    </div>
</div>
@endsection
