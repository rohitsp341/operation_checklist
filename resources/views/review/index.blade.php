@extends('layouts.app')
@section('title', 'Supervisor Review Queue')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-9">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h4 class="fw-bold mb-0">Supervisor & Auditor Review</h4>
                <p class="text-muted small mb-0">Inspect checklist submissions, approve closures or release defects for rework.</p>
            </div>
            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                <i class="bi bi-geo-alt-fill text-danger me-1"></i> Outlet : {{ session('outlet_name', 'MG Road') }}
            </span>
        </div>

        <!-- Navigation Tabs matching Screen 3 -->
        <div class="card card-custom">
            <div class="card-header bg-white border-bottom p-0">
                <ul class="nav nav-tabs border-0 px-3 pt-2">
                    <li class="nav-item">
                        <a class="nav-link {{ $tab === 'pending' ? 'active fw-bold text-primary border-bottom border-primary border-2' : 'text-muted' }}" href="{{ route('reviews.index', ['tab' => 'pending']) }}">
                            <i class="bi bi-hourglass-split me-1"></i> Pending ({{ $counts['pending'] }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $tab === 'completed' ? 'active fw-bold text-success border-bottom border-success border-2' : 'text-muted' }}" href="{{ route('reviews.index', ['tab' => 'completed']) }}">
                            <i class="bi bi-check2-circle me-1"></i> Completed ({{ $counts['completed'] }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $tab === 'rework' ? 'active fw-bold text-danger border-bottom border-danger border-2' : 'text-muted' }}" href="{{ route('reviews.index', ['tab' => 'rework']) }}">
                            <i class="bi bi-arrow-repeat me-1"></i> Rework ({{ $counts['rework'] }})
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body p-3">
                <div class="d-flex flex-column gap-3">
                    @forelse($instances as $inst)
                        <div class="border rounded-3 p-3 bg-white shadow-sm hover-shadow">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark">{{ $inst->title }}</h6>
                                    <div class="small text-muted">
                                        <i class="bi bi-geo-alt me-1 text-danger"></i> {{ $inst->outlet_name ?: 'MG Road' }}
                                        <span class="mx-1">•</span>
                                        <i class="bi bi-person me-1 text-primary"></i> Submitted by: <strong>{{ $inst->submitter_name ?: 'Ramesh' }}</strong>
                                    </div>
                                </div>
                                <div>
                                    @if($inst->status === 'pending_review' || $inst->status === 'resubmitted')
                                        <span class="badge bg-warning text-dark px-3 py-1">Pending Review</span>
                                    @elseif($inst->status === 'closed')
                                        <span class="badge bg-success px-3 py-1">Closed & Approved</span>
                                    @elseif($inst->status === 'rework_required')
                                        <span class="badge bg-danger px-3 py-1">Rework Released</span>
                                    @endif
                                </div>
                            </div>

                            <div class="row g-2 small p-2 bg-light rounded text-muted my-2">
                                <div class="col-6">
                                    <i class="bi bi-calendar-check me-1"></i> Submitted: {{ $inst->submitted_at ? date('d M Y, h:i A', strtotime($inst->submitted_at)) : 'Pending' }}
                                </div>
                                <div class="col-6">
                                    <i class="bi bi-clock me-1"></i> Scheduled Due: {{ date('d M, h:i A', strtotime($inst->due_at)) }}
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="badge bg-light text-muted border">Revision #{{ $inst->current_revision }}</span>
                                <a href="{{ route('reviews.show', $inst->id) }}" class="btn btn-sm btn-primary-custom px-4">
                                    <i class="bi bi-search me-1"></i> Inspect & Review
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-clipboard-x fs-1 d-block mb-2 text-secondary"></i>
                            <h6>No checklist submissions in this queue</h6>
                            <p class="small mb-0">Submissions from staff mobile apps will appear here automatically.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
