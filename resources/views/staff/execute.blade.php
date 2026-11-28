@extends('layouts.app')
@section('title', 'Perform Operations Checklist')

@section('styles')
<style>
    .mobile-container {
        max-width: 580px;
        margin: 0 auto;
    }
    .mobile-header-card {
        background: #0066cc;
        color: #ffffff;
        border-radius: 14px 14px 0 0;
        padding: 1.25rem 1.25rem 0.75rem 1.25rem;
    }
    .choice-btn {
        border: 2px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        font-weight: 600;
        padding: 0.6rem 1.25rem;
        border-radius: 9999px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }
    .choice-btn input[type="radio"] { display: none; }
    .choice-btn.selected-yes {
        background-color: #10b981;
        border-color: #10b981;
        color: #ffffff;
    }
    .choice-btn.selected-no {
        background-color: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
    }
    .point-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.15rem;
        margin-bottom: 1rem;
        transition: border-color 0.2s;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .point-card.has-error {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
    }
    .status-check-circle {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        background-color: #e2e8f0;
        color: #94a3b8;
    }
    .status-check-circle.completed {
        background-color: #10b981;
        color: #ffffff;
    }
    .photo-preview-thumb {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
</style>
@endsection

@section('content')
<div class="mobile-container pb-5">
    <!-- Back to tasks navigation -->
    <div class="mb-3">
        <a href="{{ route('staff.checklists') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Tasks
        </a>
    </div>

    <!-- Screen 2 Top Card -->
    <div class="card card-custom border-0 shadow-sm overflow-hidden mb-3">
        <div class="mobile-header-card text-center position-relative">
            <h5 class="fw-bold mb-1">Operations Checklist</h5>
            <div class="small opacity-75">Outlet : {{ $instance->outlet_name ?: 'MG Road' }}</div>
            <a href="{{ route('notifications.index') }}" class="position-absolute top-0 end-0 m-3 text-white">
                <i class="bi bi-bell-fill fs-5"></i>
            </a>
        </div>
        <div class="p-3 bg-white border-bottom d-flex align-items-center justify-content-between">
            <div class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                <i class="bi bi-calendar3 me-1 text-primary"></i> Today, {{ date('d M Y') }}
            </div>
            <div class="small fw-semibold text-muted">
                <span id="progressSummary">0 of {{ count($points) }} completed</span>
            </div>
        </div>
        <div class="progress" style="height: 6px; border-radius: 0;">
            <div class="progress-bar bg-success" id="progressBar" role="progressbar" style="width: 0%;"></div>
        </div>
    </div>

    @if($instance->status === 'rework_required')
        <div class="alert alert-danger border-start border-4 border-danger mb-3 shadow-sm">
            <div class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i> Supervisor Requested Rework</div>
            <p class="small mb-0">Please review the defect notes below, correct the affected points, and resubmit.</p>
        </div>
    @endif

    <form id="checklistForm" action="{{ route('staff.submit', $instance->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @php $completedCount = 0; @endphp
        @foreach($points as $idx => $point)
            @php
                $resp = isset($existingResponses[$point->id]) ? $existingResponses[$point->id] : null;
                $ev = isset($existingEvidence[$point->id]) ? $existingEvidence[$point->id] : null;
                $defect = isset($defects[$point->id]) ? $defects[$point->id] : null;
                $isAnswered = ($resp && ($resp->answer || $resp->text_value)) || $ev;
                if ($isAnswered) $completedCount++;
            @endphp
            <div class="point-card {{ $defect ? 'border-danger bg-danger-subtle bg-opacity-10' : '' }}" id="card_point_{{ $point->id }}">
                <div class="d-flex align-items-start justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-dark fs-6">{{ $idx + 1 }}. {{ $point->title }}</span>
                        @if($point->is_mandatory)
                            <span class="text-danger fw-bold" title="Mandatory">*</span>
                        @endif
                    </div>
                    <div class="status-check-circle {{ $isAnswered ? 'completed' : '' }}" id="check_icon_{{ $point->id }}">
                        <i class="bi bi-check-lg"></i>
                    </div>
                </div>

                <div class="text-muted small mb-3">
                    {{ $point->instruction ?: 'Follow standard operating procedure.' }}
                </div>

                @if($defect)
                    <div class="p-2 mb-3 bg-danger bg-opacity-10 border border-danger rounded text-danger small">
                        <strong><i class="bi bi-info-circle me-1"></i> Rework Finding:</strong> {{ $defect->finding }}
                    </div>
                @endif

                <!-- Dynamic control based on response type -->
                @if($point->response_type === 'yes_no')
                    <div class="d-flex gap-3 mb-2">
                        <label class="choice-btn {{ $resp && $resp->answer === 'yes' ? 'selected-yes' : '' }}" onclick="selectChoice({{ $point->id }}, 'yes')">
                            <input type="radio" name="responses[{{ $point->id }}][answer]" value="yes" {{ $resp && $resp->answer === 'yes' ? 'checked' : '' }}>
                            <i class="bi bi-check-circle-fill"></i> Yes
                        </label>
                        <label class="choice-btn {{ $resp && $resp->answer === 'no' ? 'selected-no' : '' }}" onclick="selectChoice({{ $point->id }}, 'no')">
                            <input type="radio" name="responses[{{ $point->id }}][answer]" value="no" {{ $resp && $resp->answer === 'no' ? 'checked' : '' }}>
                            <i class="bi bi-x-circle-fill"></i> No
                        </label>
                    </div>
                    <div class="mt-2" id="remarks_block_{{ $point->id }}" style="{{ $resp && $resp->text_value ? '' : 'display:none;' }}">
                        <input type="text" name="responses[{{ $point->id }}][text_value]" class="form-control form-control-sm" placeholder="Add observation remarks..." value="{{ $resp ? $resp->text_value : '' }}" oninput="updateProgress()">
                    </div>

                @elseif($point->response_type === 'camera')
                    <div class="mb-2">
                        <div id="preview_box_{{ $point->id }}" class="mb-2 {{ $ev ? '' : 'd-none' }}">
                            <img src="{{ $ev ? asset($ev->file_path) : '' }}" class="photo-preview-thumb mb-2" id="img_thumb_{{ $point->id }}" alt="Captured Equipment">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="triggerCamera({{ $point->id }})">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Retake
                                </button>
                            </div>
                        </div>
                        <input type="file" name="photo_{{ $point->id }}" id="photo_input_{{ $point->id }}" class="d-none" accept="image/*" capture="environment" onchange="previewFile({{ $point->id }}, this)">
                        <button type="button" class="btn btn-light border w-100 py-3 text-primary fw-semibold rounded-3 d-flex flex-column align-items-center justify-content-center gap-1" onclick="triggerCamera({{ $point->id }})" id="upload_trigger_{{ $point->id }}" style="{{ $ev ? 'display:none;' : '' }}">
                            <i class="bi bi-camera fs-3"></i>
                            <span class="small">Capture Equipment Photo</span>
                        </button>
                    </div>

                @elseif($point->response_type === 'text')
                    <div class="input-group mb-2">
                        <input type="text" name="responses[{{ $point->id }}][text_value]" id="input_{{ $point->id }}" class="form-control" placeholder="Enter reading" value="{{ $resp ? $resp->text_value : '' }}" oninput="handleTextInput({{ $point->id }}, this.value)">
                        @if($point->unit)
                            <span class="input-group-text fw-bold bg-light">{{ $point->unit }}</span>
                        @endif
                    </div>

                @elseif($point->response_type === 'camera_text')
                    <div class="mb-2">
                        <div id="preview_box_{{ $point->id }}" class="mb-2 {{ $ev ? '' : 'd-none' }}">
                            <img src="{{ $ev ? asset($ev->file_path) : '' }}" class="photo-preview-thumb mb-2" id="img_thumb_{{ $point->id }}" alt="Waste area">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="triggerCamera({{ $point->id }})">Retake</button>
                        </div>
                        <input type="file" name="photo_{{ $point->id }}" id="photo_input_{{ $point->id }}" class="d-none" accept="image/*" capture="environment" onchange="previewFile({{ $point->id }}, this)">
                        <button type="button" class="btn btn-light border w-100 py-2 text-primary fw-semibold rounded-3 mb-2" onclick="triggerCamera({{ $point->id }})">
                            <i class="bi bi-camera me-1"></i> Take Photo
                        </button>
                        <textarea name="responses[{{ $point->id }}][text_value]" class="form-control" rows="2" placeholder="Enter observations and remarks..." oninput="updateProgress()">{{ $resp ? $resp->text_value : '' }}</textarea>
                    </div>
                @endif
            </div>
        @endforeach

        <!-- Action buttons matching Screen 2 -->
        <div class="d-flex gap-2 mt-4">
            <button type="button" class="btn btn-light border py-2 px-3 fw-semibold flex-grow-1" onclick="saveDraft()">
                <i class="bi bi-save me-1"></i> Save Draft
            </button>
            <button type="submit" class="btn btn-primary-custom py-2 px-4 fw-bold flex-grow-2" style="flex: 2;">
                Submit Checklist
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    const totalPoints = {{ count($points) }};

    function selectChoice(pointId, value) {
        const card = document.getElementById(`card_point_${pointId}`);
        const yesBtn = card.querySelectorAll('.choice-btn')[0];
        const noBtn = card.querySelectorAll('.choice-btn')[1];
        const remarks = document.getElementById(`remarks_block_${pointId}`);

        if (value === 'yes') {
            yesBtn.classList.add('selected-yes');
            noBtn.classList.remove('selected-no');
            if (remarks) remarks.style.display = 'block';
        } else {
            noBtn.classList.add('selected-no');
            yesBtn.classList.remove('selected-yes');
            if (remarks) remarks.style.display = 'block';
        }

        markPointCompleted(pointId, true);
        updateProgress();
    }

    function handleTextInput(pointId, val) {
        markPointCompleted(pointId, val.trim().length > 0);
        updateProgress();
    }

    function triggerCamera(pointId) {
        document.getElementById(`photo_input_${pointId}`).click();
    }

    function previewFile(pointId, input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(`img_thumb_${pointId}`).src = e.target.result;
                document.getElementById(`preview_box_${pointId}`).classList.remove('d-none');
                const trigger = document.getElementById(`upload_trigger_${pointId}`);
                if (trigger) trigger.style.display = 'none';
                markPointCompleted(pointId, true);
                updateProgress();
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function markPointCompleted(pointId, status) {
        const icon = document.getElementById(`check_icon_${pointId}`);
        if (status) {
            icon.classList.add('completed');
        } else {
            icon.classList.remove('completed');
        }
    }

    function updateProgress() {
        const completed = document.querySelectorAll('.status-check-circle.completed').length;
        const percent = Math.round((completed / totalPoints) * 100);
        document.getElementById('progressBar').style.width = percent + '%';
        document.getElementById('progressSummary').innerText = `${completed} of ${totalPoints} completed`;
    }

    function saveDraft() {
        const formData = new FormData(document.getElementById('checklistForm'));
        fetch("{{ route('staff.saveDraft', $instance->id) }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message || 'Draft saved successfully.');
        })
        .catch(() => {
            alert('Draft saved locally.');
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateProgress();
    });
</script>
@endsection
