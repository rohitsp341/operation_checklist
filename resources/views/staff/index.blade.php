@extends('layouts.app')
@section('title', 'My Checklist Tasks')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h4 class="fw-bold mb-0">Operations Checklist</h4>
                <div class="text-muted small">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Outlet : <strong>{{ session('outlet_name', 'MG Road') }}</strong>
                </div>
            </div>
            <div class="badge bg-primary px-3 py-2 rounded-pill">
                <i class="bi bi-calendar-event me-1"></i> Today, {{ date('d M Y') }}
            </div>
        </div>

        <!-- Task Summary Cards -->
        <div class="row g-2 mb-4">
            <div class="col-6 col-sm-3">
                <a href="{{ route('staff.checklists', ['status' => 'due']) }}" class="card card-custom p-3 text-decoration-none border-start border-4 border-primary">
                    <div class="small text-muted fw-semibold">Due Today</div>
                    <div class="fs-4 fw-bold text-dark">{{ $counts['due_today'] }}</div>
                </a>
            </div>
            <div class="col-6 col-sm-3">
                <a href="{{ route('staff.checklists', ['status' => 'rework']) }}" class="card card-custom p-3 text-decoration-none border-start border-4 border-danger">
                    <div class="small text-muted fw-semibold">Needs Rework</div>
                    <div class="fs-4 fw-bold text-danger">{{ $counts['rework'] }}</div>
                </a>
            </div>
            <div class="col-6 col-sm-3">
                <a href="{{ route('staff.checklists', ['status' => 'submitted']) }}" class="card card-custom p-3 text-decoration-none border-start border-4 border-warning">
                    <div class="small text-muted fw-semibold">In Review</div>
                    <div class="fs-4 fw-bold text-warning">{{ $counts['submitted'] }}</div>
                </a>
            </div>
            <div class="col-6 col-sm-3">
                <a href="{{ route('staff.checklists', ['status' => 'closed']) }}" class="card card-custom p-3 text-decoration-none border-start border-4 border-success">
                    <div class="small text-muted fw-semibold">Closed</div>
                    <div class="fs-4 fw-bold text-success">{{ $counts['closed'] }}</div>
                </a>
            </div>
        </div>

        <!-- Instance Cards -->
        <div class="d-flex flex-column gap-3">
            @forelse($instances as $inst)
                <div class="card card-custom p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">{{ $inst->title }}</h6>
                            <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $inst->outlet_name ?: 'MG Road' }}</small>
                        </div>
                        <div>
                            @if($inst->status === 'due')
                                <span class="badge bg-primary px-2 py-1">Due Now</span>
                            @elseif($inst->status === 'in_progress')
                                <span class="badge bg-info text-dark px-2 py-1">In Progress</span>
                            @elseif($inst->status === 'rework_required')
                                <span class="badge bg-danger px-2 py-1">Rework Required</span>
                            @elseif($inst->status === 'pending_review' || $inst->status === 'resubmitted')
                                <span class="badge bg-warning text-dark px-2 py-1">Pending Review</span>
                            @elseif($inst->status === 'closed')
                                <span class="badge bg-success px-2 py-1">Closed & Approved</span>
                            @endif
                        </div>
                    </div>

                    <div class="row g-2 small text-muted my-2 p-2 bg-light rounded">
                        <div class="col-6">
                            <i class="bi bi-clock me-1 text-primary"></i> Scheduled: <strong>{{ date('d M, h:i A', strtotime($inst->scheduled_at)) }}</strong>
                        </div>
                        <div class="col-6">
                            <i class="bi bi-exclamation-circle me-1 text-danger"></i> Due: <strong>{{ date('h:i A', strtotime($inst->due_at)) }}</strong>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">
                            <i class="bi bi-person-check me-1"></i> Reviewer: {{ $inst->reviewer_name ?: 'Vikram Sharma' }}
                        </small>
                        @if(in_array($inst->status, ['due', 'in_progress', 'rework_required']))
                            <a href="{{ route('staff.execute', $inst->id) }}" class="btn btn-sm btn-primary-custom px-3">
                                <i class="bi bi-pencil-square me-1"></i> {{ $inst->status === 'rework_required' ? 'Perform Rework' : 'Perform Checklist' }}
                            </a>
                        @else
                            <a href="{{ route('reviews.show', $inst->id) }}" class="btn btn-sm btn-light border px-3">
                                <i class="bi bi-eye me-1"></i> View Submission
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="card card-custom p-5 text-center text-muted">
                    <i class="bi bi-check2-circle fs-1 text-success mb-2"></i>
                    <h5>No tasks found for this status</h5>
                    <p class="small mb-0">You're all caught up! New tasks will appear when scheduled.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
