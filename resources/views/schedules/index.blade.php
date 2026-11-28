@extends('layouts.app')
@section('title', 'Schedules Management')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1">Checklist Schedules</h4>
        <p class="text-muted small mb-0">Manage recurrence windows, auto-generation and staff assignments.</p>
    </div>
    <button class="btn btn-primary-custom btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#newScheduleModal">
        <i class="bi bi-clock-history me-1"></i> Add Schedule
    </button>
</div>

<div class="card card-custom">
    <!-- Desktop Table View -->
    <div class="d-none d-md-block">
        <div class="table-responsive">
            <table class="table table-custom table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Schedule Title</th>
                        <th>Recurrence</th>
                        <th>Execution Time</th>
                        <th>Assigned Staff</th>
                        <th>Reviewer</th>
                        <th>Outlet / Location</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $sch)
                        <tr>
                            <td class="fw-semibold text-dark">{{ $sch->title ?: 'Operational Window' }}</td>
                            <td><span class="badge bg-light text-primary border text-uppercase">{{ $sch->recurrence_type }}</span></td>
                            <td>
                                <div class="fw-bold text-dark">{{ date('h:i A', strtotime($sch->scheduled_time)) }}</div>
                                <small class="text-muted">Due offset: +{{ $sch->due_offset_minutes }} mins</small>
                            </td>
                            <td>{{ $sch->assignee_name ?: 'All Staff' }}</td>
                            <td>{{ $sch->reviewer_name ?: 'Vikram Sharma' }}</td>
                            <td><span class="badge bg-secondary-subtle text-secondary">{{ $sch->outlet_name ?: 'All Outlets' }}</span></td>
                            <td>
                                <span class="badge {{ $sch->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($sch->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('schedules.delete', $sch->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this schedule?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-light border text-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">No schedules configured yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Card View (No Horizontal Scroll, Native Mobile Responsive) -->
    <div class="d-md-none p-3">
        @forelse($schedules as $sch)
            <div class="mobile-data-card">
                <div class="d-flex align-items-start justify-content-between mb-2">
                    <div>
                        <div class="fw-bold text-dark">{{ $sch->title ?: 'Operational Window' }}</div>
                        <span class="badge bg-light text-primary border text-uppercase" style="font-size: 0.72rem;">{{ $sch->recurrence_type }}</span>
                    </div>
                    <span class="badge {{ $sch->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($sch->status) }}
                    </span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label"><i class="bi bi-clock me-1 text-primary"></i> Execution Time</span>
                    <span class="mobile-value text-primary">{{ date('h:i A', strtotime($sch->scheduled_time)) }} (+{{ $sch->due_offset_minutes }}m)</span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label"><i class="bi bi-person me-1"></i> Assigned Staff</span>
                    <span class="mobile-value">{{ $sch->assignee_name ?: 'All Staff' }}</span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label"><i class="bi bi-person-check me-1"></i> Reviewer</span>
                    <span class="mobile-value">{{ $sch->reviewer_name ?: 'Vikram Sharma' }}</span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label"><i class="bi bi-geo-alt me-1 text-danger"></i> Outlet</span>
                    <span class="mobile-value"><span class="badge bg-secondary-subtle text-secondary">{{ $sch->outlet_name ?: 'All Outlets' }}</span></span>
                </div>
                <div class="d-flex justify-content-end pt-2 mt-2 border-top">
                    <form action="{{ route('schedules.delete', $sch->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this schedule?');">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash me-1"></i> Delete Schedule
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-muted">No schedules configured yet.</div>
        @endforelse
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="newScheduleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Set Schedule</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('schedules.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Schedule Title</label>
                        <input type="text" name="title" class="form-control" value="Daily Operations Schedule" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Recurrence</label>
                        <select name="recurrence_type" class="form-select">
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Execution Time</label>
                        <input type="time" name="scheduled_time" class="form-control" value="09:00" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Target Outlet</label>
                        <select name="outlet_id" class="form-select">
                            <option value="">All Outlets</option>
                            @foreach($outlets as $out)
                                <option value="{{ $out->id }}">{{ $out->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Assigned Staff</label>
                        <select name="assigned_user_id" class="form-select">
                            @foreach($staffUsers as $stf)
                                <option value="{{ $stf->id }}">{{ $stf->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Supervisor / Reviewer</label>
                        <select name="reviewer_id" class="form-select">
                            @foreach($reviewers as $rev)
                                <option value="{{ $rev->id }}">{{ $rev->name }} ({{ ucfirst($rev->role) }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom px-4">Save Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
