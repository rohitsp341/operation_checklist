@extends('layouts.app')
@section('title', 'Operations Checklist Management')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Operations Checklist</h4>
        <p class="text-muted small mb-0">Configure checklist items, recurrence schedules, triggers and assignments.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary-custom d-flex align-items-center gap-2 px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#addPointModal">
            <i class="bi bi-plus-lg"></i>
            <span>Add Checklist Item</span>
        </button>
    </div>
</div>

<div class="card card-custom">
    <div class="card-header bg-white border-bottom p-0">
        <ul class="nav nav-tabs border-0 px-3 pt-2">
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'items' ? 'active fw-bold text-primary border-bottom border-primary border-2' : 'text-muted' }}" href="{{ route('checklists.index', ['tab' => 'items']) }}">
                    <i class="bi bi-list-check me-1"></i> Checklist Items ({{ count($points) }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'schedules' ? 'active fw-bold text-primary border-bottom border-primary border-2' : 'text-muted' }}" href="{{ route('checklists.index', ['tab' => 'schedules']) }}">
                    <i class="bi bi-clock-history me-1"></i> Schedules ({{ count($schedules) }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'notifications' ? 'active fw-bold text-primary border-bottom border-primary border-2' : 'text-muted' }}" href="{{ route('checklists.index', ['tab' => 'notifications']) }}">
                    <i class="bi bi-bell-gear me-1"></i> Notification Settings
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'assignment' ? 'active fw-bold text-primary border-bottom border-primary border-2' : 'text-muted' }}" href="{{ route('checklists.index', ['tab' => 'assignment']) }}">
                    <i class="bi bi-person-check me-1"></i> User Assignment
                </a>
            </li>
        </ul>
    </div>

    <div class="card-body p-0">
        @if($tab === 'items')
            <!-- Desktop Table View -->
            <div class="d-none d-md-block">
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Checklist Point</th>
                                <th>Type</th>
                                <th>Schedule</th>
                                <th>Notification</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 140px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($points as $idx => $point)
                                <tr>
                                    <td class="text-muted fw-semibold">{{ $idx + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $point->title }}</div>
                                        <small class="text-muted">{{ $point->instruction ?: 'No instruction added' }}</small>
                                    </td>
                                    <td>
                                        @if($point->response_type === 'yes_no')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                <i class="bi bi-check-circle me-1"></i> Yes / No
                                            </span>
                                        @elseif($point->response_type === 'camera')
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                                <i class="bi bi-camera me-1"></i> Camera
                                            </span>
                                        @elseif($point->response_type === 'text')
                                            <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">
                                                <i class="bi bi-card-text me-1"></i> Text ({{ $point->unit ?: 'Value' }})
                                            </span>
                                        @elseif($point->response_type === 'camera_text')
                                            <span class="badge bg-purple-subtle text-purple border px-2 py-1" style="background:#f3e8ff; color:#7e22ce; border-color:#e9d5ff;">
                                                <i class="bi bi-camera-reels me-1"></i> Camera + Text
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($idx === 0)
                                            <div class="small fw-semibold">Daily</div>
                                            <small class="text-muted">09:00 AM</small>
                                        @elseif($idx === 1)
                                            <div class="small fw-semibold">Daily</div>
                                            <small class="text-muted">10:00 AM</small>
                                        @elseif($idx === 2)
                                            <div class="small fw-semibold">Every 2 Hours</div>
                                            <small class="text-muted">At time</small>
                                        @elseif($idx === 3)
                                            <div class="small fw-semibold">Daily</div>
                                            <small class="text-muted">05:00 PM</small>
                                        @else
                                            <div class="small fw-semibold">Weekly</div>
                                            <small class="text-muted">Monday 09:00 AM</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($idx === 0 || $idx === 1)
                                            <span class="badge bg-light text-dark border">15 min before</span>
                                        @elseif($idx === 2)
                                            <span class="badge bg-light text-dark border">At time</span>
                                        @elseif($idx === 3)
                                            <span class="badge bg-light text-dark border">30 min before</span>
                                        @else
                                            <span class="badge bg-light text-dark border">1 hour before</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" id="status_{{ $point->id }}" {{ $point->status === 'active' ? 'checked' : '' }} onchange="togglePointStatus({{ $point->id }})">
                                            <label class="form-check-label small ms-1" id="status_label_{{ $point->id }}">
                                                <span class="badge {{ $point->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ ucfirst($point->status) }}
                                                </span>
                                            </label>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <button class="btn btn-sm btn-light border text-primary" title="Edit Point" onclick="editPoint({{ json_encode($point) }})">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="{{ route('checklists.points.duplicate', $point->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light border text-secondary" title="Duplicate">
                                                    <i class="bi bi-files"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('checklists.points.delete', $point->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this checklist point?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-card-checklist fs-2 d-block mb-2"></i>
                                        No checklist points found. Click "+ Add Checklist Item" to create one.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Mobile Card View (No Horizontal Scrolling) -->
            <div class="d-md-none p-3">
                @forelse($points as $idx => $point)
                    <div class="mobile-data-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="badge bg-light text-muted border me-1">#{{ $idx + 1 }}</span>
                                <span class="fw-bold text-dark">{{ $point->title }}</span>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="m_status_{{ $point->id }}" {{ $point->status === 'active' ? 'checked' : '' }} onchange="togglePointStatus({{ $point->id }})">
                            </div>
                        </div>
                        <p class="small text-muted mb-2">{{ $point->instruction ?: 'No instruction added' }}</p>

                        <div class="mobile-row">
                            <span class="mobile-label">Response Type</span>
                            <span class="mobile-value">
                                @if($point->response_type === 'yes_no')
                                    <span class="badge bg-success-subtle text-success">Yes / No</span>
                                @elseif($point->response_type === 'camera')
                                    <span class="badge bg-primary-subtle text-primary">Camera</span>
                                @elseif($point->response_type === 'text')
                                    <span class="badge bg-info-subtle text-info">Text ({{ $point->unit ?: 'Value' }})</span>
                                @else
                                    <span class="badge bg-purple-subtle text-purple">Camera + Text</span>
                                @endif
                            </span>
                        </div>
                        <div class="mobile-row">
                            <span class="mobile-label">Schedule & Alert</span>
                            <span class="mobile-value">Daily 09:00 AM • 15m before</span>
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-2 mt-2 border-top">
                            <button class="btn btn-sm btn-outline-primary" onclick="editPoint({{ json_encode($point) }})">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </button>
                            <form action="{{ route('checklists.points.duplicate', $point->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-files me-1"></i> Copy
                                </button>
                            </form>
                            <form action="{{ route('checklists.points.delete', $point->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete checklist point?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">No checklist points added yet.</div>
                @endforelse
            </div>

        @elseif($tab === 'schedules')
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <span class="small fw-semibold text-muted">Active schedules configured for operations.</span>
                <button class="btn btn-sm btn-primary-custom" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                    <i class="bi bi-clock me-1"></i> Set New Schedule
                </button>
            </div>

            <!-- Desktop View -->
            <div class="d-none d-md-block">
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Schedule Name</th>
                                <th>Recurrence</th>
                                <th>Execution Window</th>
                                <th>Assigned Staff</th>
                                <th>Reviewer</th>
                                <th>Location / Outlet</th>
                                <th>Triggers</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schedules as $sch)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $sch->title ?: 'Operational Window' }}</td>
                                    <td><span class="badge bg-light text-primary border text-uppercase">{{ $sch->recurrence_type }}</span></td>
                                    <td>
                                        <div class="small fw-bold">{{ date('h:i A', strtotime($sch->scheduled_time)) }}</div>
                                        <small class="text-muted">Due: +{{ $sch->due_offset_minutes }} mins</small>
                                    </td>
                                    <td>{{ $sch->assignee_name ?: 'All Staff' }}</td>
                                    <td>{{ $sch->reviewer_name ?: 'Vikram Sharma (Supervisor)' }}</td>
                                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $sch->outlet_name ?: 'All Outlets' }}</span></td>
                                    <td>
                                        <small class="d-block text-muted"><i class="bi bi-bell text-warning me-1"></i>Reminder: {{ $sch->reminder_before_minutes }}m before</small>
                                        <small class="d-block text-muted"><i class="bi bi-exclamation-circle text-danger me-1"></i>Overdue: {{ $sch->overdue_notify_minutes }}m after</small>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('schedules.delete', $sch->id) }}" method="POST" onsubmit="return confirm('Delete this schedule?');">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Mobile Card View -->
            <div class="d-md-none p-3">
                @foreach($schedules as $sch)
                    <div class="mobile-data-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="fw-bold text-dark">{{ $sch->title ?: 'Operational Window' }}</div>
                            <span class="badge bg-light text-primary border text-uppercase" style="font-size:0.72rem;">{{ $sch->recurrence_type }}</span>
                        </div>
                        <div class="mobile-row">
                            <span class="mobile-label">Execution Time</span>
                            <span class="mobile-value text-primary">{{ date('h:i A', strtotime($sch->scheduled_time)) }} (+{{ $sch->due_offset_minutes }}m)</span>
                        </div>
                        <div class="mobile-row">
                            <span class="mobile-label">Staff Assigned</span>
                            <span class="mobile-value">{{ $sch->assignee_name ?: 'All Staff' }}</span>
                        </div>
                        <div class="mobile-row">
                            <span class="mobile-label">Reviewer</span>
                            <span class="mobile-value">{{ $sch->reviewer_name ?: 'Vikram Sharma' }}</span>
                        </div>
                        <div class="d-flex justify-content-end pt-2 mt-2 border-top">
                            <form action="{{ route('schedules.delete', $sch->id) }}" method="POST" onsubmit="return confirm('Delete this schedule?');">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i> Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

        @elseif($tab === 'notifications')
            <div class="p-3 p-md-4">
                <h6 class="fw-bold mb-3">Notification Trigger Configuration</h6>
                <form action="{{ route('notifications.settings.update') }}" method="POST">
                    @csrf
                    <!-- Desktop Table -->
                    <div class="d-none d-md-block table-responsive mb-3">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Trigger Event</th>
                                    <th>Recipient</th>
                                    <th>Suggested Default / Channel</th>
                                    <th>Lead / Delay Time</th>
                                    <th>Enabled</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($notifications as $notif)
                                    <tr>
                                        <td class="fw-semibold">{{ ucwords(str_replace('_', ' ', $notif->event_trigger)) }}</td>
                                        <td><span class="badge bg-primary-subtle text-primary">{{ ucfirst($notif->recipient_role) }}</span></td>
                                        <td>
                                            <div class="small">{{ $notif->message_template ?: 'Push alert at scheduled start; task appears in Due list.' }}</div>
                                            <span class="badge bg-light text-muted border">In-App Alert</span>
                                        </td>
                                        <td style="max-width: 150px;">
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="settings[{{ $notif->id }}][offset]" class="form-control" value="{{ $notif->reminder_offset_minutes }}">
                                                <span class="input-group-text">mins</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="settings[{{ $notif->id }}][enabled]" value="1" {{ $notif->is_enabled ? 'checked' : '' }}>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile View -->
                    <div class="d-md-none mb-3">
                        @foreach($notifications as $notif)
                            <div class="mobile-data-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="fw-bold text-dark">{{ ucwords(str_replace('_', ' ', $notif->event_trigger)) }}</div>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" name="settings[{{ $notif->id }}][enabled]" value="1" {{ $notif->is_enabled ? 'checked' : '' }}>
                                    </div>
                                </div>
                                <div class="mobile-row">
                                    <span class="mobile-label">Recipient</span>
                                    <span class="mobile-value"><span class="badge bg-primary-subtle text-primary">{{ ucfirst($notif->recipient_role) }}</span></span>
                                </div>
                                <div class="mobile-row">
                                    <span class="mobile-label">Reminder Offset</span>
                                    <div style="width: 120px;">
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="settings[{{ $notif->id }}][offset]" class="form-control" value="{{ $notif->reminder_offset_minutes }}">
                                            <span class="input-group-text">m</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-primary-custom px-4 w-100 w-md-auto">Save Notification Settings</button>
                </form>
            </div>

        @elseif($tab === 'assignment')
            <div class="p-3 p-md-4">
                <h6 class="fw-bold mb-3">Operational Roles & Outlet Mapping</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card border p-3">
                            <h6 class="fw-bold mb-2 text-primary"><i class="bi bi-geo-alt me-1"></i> Active Outlets</h6>
                            <ul class="list-group list-group-flush small">
                                @foreach($outlets as $outlet)
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <span>{{ $outlet->name }} ({{ $outlet->city }})</span>
                                        <span class="badge bg-success">Active</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border p-3">
                            <h6 class="fw-bold mb-2 text-primary"><i class="bi bi-people me-1"></i> Staff & Reviewers</h6>
                            <ul class="list-group list-group-flush small">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>Vikram Sharma</span>
                                    <span class="badge bg-warning text-dark">Supervisor / Reviewer</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>Pooja Mehta</span>
                                    <span class="badge bg-purple text-dark" style="background:#ede9fe;">Auditor / Reviewer</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>Ramesh</span>
                                    <span class="badge bg-success text-white">Staff (MG Road)</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>Suresh</span>
                                    <span class="badge bg-success text-white">Staff (Indiranagar)</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Add Checklist Item Modal (Screen 4) -->
<div class="modal fade" id="addPointModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="pointModalTitle">Add Checklist Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="pointForm" action="{{ route('checklists.points.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Checklist Point <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="point_title" class="form-control" placeholder="e.g. Kitchen Cleanliness" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Description / Detailed Instruction</label>
                        <textarea name="instruction" id="point_instruction" class="form-control" rows="2" placeholder="e.g. Check kitchen area is clean and dry"></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Response Type <span class="text-danger">*</span></label>
                            <select name="response_type" id="point_response_type" class="form-select" required onchange="handleTypeChange(this.value)">
                                <option value="yes_no">Yes / No</option>
                                <option value="camera">Camera</option>
                                <option value="text">Text / Numeric</option>
                                <option value="camera_text">Camera + Text</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Schedule <span class="text-danger">*</span></label>
                            <select name="schedule_type" class="form-select">
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly</option>
                                <option value="hourly">Every 2 Hours</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Time <span class="text-danger">*</span></label>
                            <input type="time" name="scheduled_time" class="form-control" value="09:00">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Notification <span class="text-danger">*</span></label>
                            <select name="notification_offset" class="form-select">
                                <option value="15">15 minutes before</option>
                                <option value="30">30 minutes before</option>
                                <option value="60">1 hour before</option>
                                <option value="0">At time</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3" id="unitField" style="display:none;">
                        <label class="form-label small fw-semibold">Measurement Unit</label>
                        <input type="text" name="unit" id="point_unit" class="form-control" placeholder="e.g. °C, kg, units">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Assign To</label>
                        <select name="outlet_id" class="form-select">
                            <option value="">All Outlets</option>
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}">{{ $outlet->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded">
                        <span class="small fw-semibold">Status</span>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="status" value="active" checked id="point_status_switch">
                            <label class="form-check-label small" for="point_status_switch">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom px-4">Save Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Schedule Management Modal (Screen 5) -->
<div class="modal fade" id="scheduleModal" tabindex="-1">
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
                        <label class="form-label small fw-semibold">Recurrence Type</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="recurrence_type" id="rec_daily" value="daily" checked>
                                <label class="form-check-label small" for="rec_daily">Daily</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="recurrence_type" id="rec_weekly" value="weekly">
                                <label class="form-check-label small" for="rec_weekly">Weekly</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="recurrence_type" id="rec_monthly" value="monthly">
                                <label class="form-check-label small" for="rec_monthly">Monthly</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Execution Time</label>
                        <input type="time" name="scheduled_time" class="form-control" value="09:00" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Target Location</label>
                        <select name="outlet_id" class="form-select">
                            <option value="">All Outlets</option>
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}">{{ $outlet->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Assigned Staff</label>
                        <select name="assigned_user_id" class="form-select">
                            @foreach($staffUsers as $stf)
                                <option value="{{ $stf->id }}">{{ $stf->name }} (Staff)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Reviewer / Supervisor</label>
                        <select name="reviewer_id" class="form-select">
                            @foreach($reviewers as $rev)
                                <option value="{{ $rev->id }}">{{ $rev->name }} ({{ ucfirst($rev->role) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="p-3 bg-light rounded border mb-2">
                        <div class="small fw-bold text-dark mb-2">Notification Triggers</div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="trig1" checked>
                            <label class="form-check-label small" for="trig1">Send reminder before task time (15 minutes before)</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="trig2" checked>
                            <label class="form-check-label small" for="trig2">Send overdue notification if not completed (1 hour after)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="trig3" checked>
                            <label class="form-check-label small" for="trig3">Send escalation to supervisor (2 hours after)</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom px-4">Create Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function handleTypeChange(val) {
        document.getElementById('unitField').style.display = (val === 'text') ? 'block' : 'none';
    }

    function togglePointStatus(pointId) {
        fetch(`/checklists/points/${pointId}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const label = document.getElementById(`status_label_${pointId}`);
                if (label) {
                    if (data.status === 'active') {
                        label.innerHTML = '<span class="badge bg-success">Active</span>';
                    } else {
                        label.innerHTML = '<span class="badge bg-secondary">Inactive</span>';
                    }
                }
            }
        });
    }

    function editPoint(point) {
        document.getElementById('pointModalTitle').innerText = 'Edit Checklist Item';
        document.getElementById('point_title').value = point.title;
        document.getElementById('point_instruction').value = point.instruction || '';
        document.getElementById('point_response_type').value = point.response_type;
        document.getElementById('point_unit').value = point.unit || '';
        handleTypeChange(point.response_type);
        document.getElementById('pointForm').action = `/checklists/points/${point.id}/update`;
        new bootstrap.Modal(document.getElementById('addPointModal')).show();
    }
</script>
@endsection
