@extends('layouts.app')
@section('title', 'Notifications & Alerts')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h4 class="fw-bold mb-0">Notifications & Alerts</h4>
                <p class="text-muted small mb-0">Task reminders, rework alerts and review confirmations.</p>
            </div>
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-check2-all me-1"></i> Mark All as Read
                </button>
            </form>
        </div>

        <div class="card card-custom">
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($notifications as $notif)
                        <div class="list-group-item p-3 d-flex align-items-start gap-3 {{ $notif->is_read ? 'bg-white' : 'bg-light bg-opacity-75' }}">
                            <div class="mt-1">
                                @if($notif->event_type === 'defect_released' || $notif->event_type === 'rework_released')
                                    <div class="p-2 rounded-circle bg-danger bg-opacity-10 text-danger">
                                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                                    </div>
                                @elseif($notif->event_type === 'task_closed')
                                    <div class="p-2 rounded-circle bg-success bg-opacity-10 text-success">
                                        <i class="bi bi-check-circle-fill fs-5"></i>
                                    </div>
                                @elseif($notif->event_type === 'submission_received' || $notif->event_type === 'rework_resubmitted')
                                    <div class="p-2 rounded-circle bg-warning bg-opacity-10 text-warning">
                                        <i class="bi bi-clipboard-check-fill fs-5"></i>
                                    </div>
                                @else
                                    <div class="p-2 rounded-circle bg-primary bg-opacity-10 text-primary">
                                        <i class="bi bi-bell-fill fs-5"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="fw-bold mb-0 text-dark">{{ $notif->title }}</h6>
                                    <small class="text-muted font-monospace">{{ date('d M, h:i A', strtotime($notif->sent_at)) }}</small>
                                </div>
                                <p class="text-muted small mb-2">{{ $notif->message }}</p>
                                <div class="d-flex align-items-center gap-2">
                                    @if($notif->instance_id)
                                        @if(session('role') === 'staff')
                                            <a href="{{ route('staff.execute', $notif->instance_id) }}" class="btn btn-sm btn-primary-custom py-0 px-2" style="font-size: 0.78rem;">
                                                Open Task &rarr;
                                            </a>
                                        @else
                                            <a href="{{ route('reviews.show', $notif->instance_id) }}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.78rem;">
                                                Inspect &rarr;
                                            </a>
                                        @endif
                                    @endif
                                    @if(!$notif->is_read)
                                        <form action="{{ route('notifications.read', $notif->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-link text-muted p-0 text-decoration-none" style="font-size: 0.78rem;">
                                                Mark read
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-5 text-center text-muted">
                            <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>
                            <h6>No notifications</h6>
                            <p class="small mb-0">You're all caught up!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
