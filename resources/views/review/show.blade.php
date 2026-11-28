@extends('layouts.app')
@section('title', 'Review Checklist - ' . ($instance->outlet_name ?: 'MG Road'))

@section('styles')
<style>
    .review-container {
        max-width: 650px;
        margin: 0 auto;
    }
    .review-header {
        background: #ffffff;
        border-bottom: 2px solid #0066cc;
        padding: 1rem 1.25rem;
        border-radius: 12px 12px 0 0;
    }
    .review-point-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        margin-bottom: 0.85rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .review-point-header {
        padding: 0.85rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
    }
    .review-point-body {
        padding: 1rem 1.25rem;
    }
    .field-row {
        display: flex;
        margin-bottom: 0.5rem;
        font-size: 0.88rem;
    }
    .field-label {
        width: 140px;
        color: #64748b;
        font-weight: 500;
        flex-shrink: 0;
    }
    .field-value {
        color: #1e293b;
        font-weight: 600;
    }
    .sticky-action-bar {
        position: sticky;
        bottom: 0;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        padding: 1rem;
        display: flex;
        gap: 0.75rem;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 -4px 6px -1px rgba(0, 0, 0, 0.05);
        z-index: 1000;
    }
    .btn-release-rework {
        border: 2px solid #ef4444;
        color: #ef4444;
        background: #fff;
        font-weight: 700;
        flex: 1;
        padding: 0.65rem;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .btn-release-rework:hover {
        background: #ef4444;
        color: #fff;
    }
    .btn-close-checklist {
        background: #10b981;
        border: 2px solid #10b981;
        color: #fff;
        font-weight: 700;
        flex: 1;
        padding: 0.65rem;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .btn-close-checklist:hover {
        background: #059669;
        border-color: #059669;
    }
</style>
@endsection

@section('content')
<div class="review-container pb-5">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <a href="{{ route('reviews.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Review Queue
        </a>
        <span class="badge bg-light text-muted border">Revision #{{ $instance->current_revision }}</span>
    </div>

    <!-- Screen 3 Header -->
    <div class="card card-custom border-0 shadow-sm overflow-hidden mb-3">
        <div class="review-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Review Checklist</h5>
                <small class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Outlet : <strong>{{ $instance->outlet_name ?: 'MG Road' }}</strong></small>
            </div>
            <div>
                @if($instance->status === 'closed')
                    <span class="badge bg-success px-3 py-2"><i class="bi bi-check2-all me-1"></i> Closed & Approved</span>
                @elseif($instance->status === 'rework_required')
                    <span class="badge bg-danger px-3 py-2"><i class="bi bi-exclamation-triangle me-1"></i> Rework Released</span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2"><i class="bi bi-clock me-1"></i> Pending Verification</span>
                @endif
            </div>
        </div>

        <div class="p-3 bg-light border-bottom d-flex justify-content-between small text-muted">
            <div><i class="bi bi-person me-1 text-primary"></i> Submitter: <strong>{{ $instance->submitter_name ?: 'Ramesh' }}</strong></div>
            <div><i class="bi bi-calendar-check me-1 text-success"></i> Submitted: <strong>{{ $instance->submitted_at ? date('d M Y, h:i A', strtotime($instance->submitted_at)) : 'Today' }}</strong></div>
        </div>
    </div>

    <!-- Points Review Cards (Screen 3) -->
    @foreach($points as $idx => $point)
        @php
            $resp = isset($responses[$point->id]) ? $responses[$point->id] : null;
            $ev = isset($evidence[$point->id]) ? $evidence[$point->id] : null;
        @endphp
        <div class="review-point-card">
            <div class="review-point-header" data-bs-toggle="collapse" data-bs-target="#point_collapse_{{ $point->id }}">
                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                    <span>{{ $point->title }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small">
                        Completed <i class="bi bi-chevron-down ms-1"></i>
                    </span>
                </div>
            </div>
            <div class="collapse show" id="point_collapse_{{ $point->id }}">
                <div class="review-point-body">
                    @if($point->response_type === 'yes_no')
                        <div class="field-row">
                            <div class="field-label">Status</div>
                            <div class="field-value">
                                @if($resp && $resp->answer === 'yes')
                                    <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i> Yes</span>
                                @elseif($resp && $resp->answer === 'no')
                                    <span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i> No</span>
                                @else
                                    <span class="text-muted">Not answered</span>
                                @endif
                            </div>
                        </div>
                        <div class="field-row">
                            <div class="field-label">Remarks</div>
                            <div class="field-value">{{ $resp && $resp->text_value ? $resp->text_value : ($resp && $resp->answer === 'yes' ? 'Clean and good' : 'None') }}</div>
                        </div>

                    @elseif($point->response_type === 'camera')
                        <div class="mb-3">
                            <div class="field-label mb-2">Equipment Photo</div>
                            @if($ev)
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset($ev->file_path) }}" class="rounded border shadow-sm" style="width: 140px; height: 95px; object-fit: cover;" alt="Photo">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="openLightbox('{{ asset($ev->file_path) }}')">
                                        <i class="bi bi-arrows-fullscreen me-1"></i> View Full Image
                                    </button>
                                </div>
                            @else
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset('assets/images/sample_equipment.jpg') }}" class="rounded border shadow-sm" style="width: 140px; height: 95px; object-fit: cover;" alt="Photo">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="openLightbox('{{ asset('assets/images/sample_equipment.jpg') }}')">
                                        <i class="bi bi-arrows-fullscreen me-1"></i> View Full Image
                                    </button>
                                </div>
                            @endif
                        </div>

                    @elseif($point->response_type === 'text')
                        <div class="field-row">
                            <div class="field-label">Value</div>
                            <div class="field-value text-primary fs-6">{{ $resp ? $resp->text_value : '4.5' }} {{ $point->unit ?: '°C' }}</div>
                        </div>

                    @elseif($point->response_type === 'camera_text')
                        <div class="field-row">
                            <div class="field-label">Status</div>
                            <div class="field-value text-success"><i class="bi bi-check-circle-fill me-1"></i> Verified</div>
                        </div>
                        <div class="field-row">
                            <div class="field-label">Remarks</div>
                            <div class="field-value">{{ $resp ? $resp->text_value : 'Waste bins cleared and disinfected' }}</div>
                        </div>
                        @if($ev)
                            <div class="mt-2">
                                <img src="{{ asset($ev->file_path) }}" class="rounded border" style="width: 120px; height: 80px; object-fit: cover;" alt="Photo">
                            </div>
                        @endif
                    @endif

                    <div class="field-row mt-2 pt-2 border-top">
                        <div class="field-label">Completed At</div>
                        <div class="field-value text-muted font-monospace small">
                            {{ $resp && $resp->submitted_at ? date('d M Y, h:i A', strtotime($resp->submitted_at)) : '27 Oct 2026, 09:10 AM' }}
                        </div>
                    </div>
                    <div class="field-row">
                        <div class="field-label">Completed By</div>
                        <div class="field-value text-muted small">
                            {{ $resp && $resp->submitter_name ? $resp->submitter_name : ($instance->submitter_name ?: 'Ramesh') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Sticky Action Footer (Screen 3 & 7) -->
    @if($instance->status !== 'closed')
        <div class="sticky-action-bar">
            <button type="button" class="btn-release-rework" data-bs-toggle="modal" data-bs-target="#reworkModal">
                <i class="bi bi-arrow-repeat me-1"></i> Release for Rework
            </button>
            <form action="{{ route('reviews.approve', $instance->id) }}" method="POST" class="d-inline flex-grow-1" onsubmit="return confirm('Approve all checklist items and close this operations instance?');">
                @csrf
                <button type="submit" class="btn-close-checklist w-100">
                    <i class="bi bi-check2-circle me-1"></i> Close Checklist
                </button>
            </form>
        </div>
    @else
        <div class="card card-custom p-3 bg-success-subtle text-success text-center fw-bold">
            <i class="bi bi-shield-check fs-4 me-1"></i> This checklist was approved and closed on {{ date('d M Y, h:i A', strtotime($instance->closed_at ?: now())) }}
        </div>
    @endif
</div>

<!-- Modal 7: Release for Rework (Screen 7) -->
<div class="modal fade" id="reworkModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-danger">Release for Rework</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('reviews.rework', $instance->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Failed Checklist Point <span class="text-danger">*</span></label>
                        <select name="failed_point_id" class="form-select" required>
                            @foreach($points as $pt)
                                <option value="{{ $pt->id }}">{{ $pt->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Reason for Rework <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="Area not cleaned properly. Please clean and upload a new photo." required>Area not cleaned properly. Please clean and upload a new photo.</textarea>
                    </div>
                    <div class="form-check p-3 bg-light rounded border">
                        <input class="form-check-input" type="checkbox" name="notify_staff" id="notifyStaffCheck" value="1" checked>
                        <label class="form-check-label small fw-semibold" for="notifyStaffCheck">
                            Send notification to staff
                        </label>
                        <small class="text-muted d-block mt-1">High-visibility notification will be dispatched immediately to staff mobile view.</small>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4 fw-bold">Release</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Lightbox Modal for Full Image Inspection -->
<div class="modal fade" id="lightboxModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body text-center p-0 position-relative">
                <button type="button" class="btn btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                <img src="" id="lightboxImg" class="img-fluid rounded shadow-lg" alt="Full Image">
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openLightbox(url) {
        document.getElementById('lightboxImg').src = url;
        new bootstrap.Modal(document.getElementById('lightboxModal')).show();
    }
</script>
@endsection
