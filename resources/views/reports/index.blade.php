@extends('layouts.app')
@section('title', 'Operations Reports & Compliance')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1">Operations Reports & Metrics</h4>
        <p class="text-muted small mb-0">Analysis of checklist compliance, defect ratios and outlet benchmarks.</p>
    </div>
</div>

<div class="row g-2 g-md-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-custom p-3 border-start border-4 border-success">
            <div class="small text-muted fw-semibold">Completion Rate</div>
            <div class="fs-4 fw-bold text-success">{{ $completionRate }}%</div>
            <small class="text-muted">{{ $closedCount }} of {{ $totalScheduled }} closed</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-custom p-3 border-start border-4 border-warning">
            <div class="small text-muted fw-semibold">Rework Rate</div>
            <div class="fs-4 fw-bold text-warning">{{ $reworkRate }}%</div>
            <small class="text-muted">Revisions returned</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-custom p-3 border-start border-4 border-danger">
            <div class="small text-muted fw-semibold">Defect Rate</div>
            <div class="fs-4 fw-bold text-danger">{{ $defectRate }}%</div>
            <small class="text-muted">Failed checklist points</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-custom p-3 border-start border-4 border-primary">
            <div class="small text-muted fw-semibold">Submissions</div>
            <div class="fs-4 fw-bold text-primary">{{ $submittedCount }}</div>
            <small class="text-muted">Completed executions</small>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Outlet Breakdown -->
    <div class="col-12 col-lg-6">
        <div class="card card-custom">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="fw-bold mb-0 text-dark">Outlet Performance Breakdown</h6>
            </div>
            <!-- Desktop -->
            <div class="d-none d-md-block table-responsive">
                <table class="table table-custom table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Outlet Location</th>
                            <th>Total Tasks</th>
                            <th>Completed</th>
                            <th>Reworks</th>
                            <th>Compliance %</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($outletPerformance as $perf)
                            @php
                                $rate = $perf->total > 0 ? round(($perf->closed / $perf->total) * 100) : 0;
                            @endphp
                            <tr>
                                <td class="fw-semibold text-dark">{{ $perf->name }}</td>
                                <td>{{ $perf->total }}</td>
                                <td><span class="text-success fw-bold">{{ $perf->closed }}</span></td>
                                <td><span class="text-danger fw-bold">{{ $perf->rework }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 6px;">
                                            <div class="progress-bar bg-success" style="width: {{ $rate }}%;"></div>
                                        </div>
                                        <span class="small fw-bold">{{ $rate }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-3 text-muted">No outlet data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile -->
            <div class="d-md-none p-3">
                @forelse($outletPerformance as $perf)
                    @php
                        $rate = $perf->total > 0 ? round(($perf->closed / $perf->total) * 100) : 0;
                    @endphp
                    <div class="mobile-data-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-dark">{{ $perf->name }}</span>
                            <span class="badge bg-success">{{ $rate }}% Compliance</span>
                        </div>
                        <div class="mobile-row">
                            <span class="mobile-label">Total Assigned</span>
                            <span class="mobile-value">{{ $perf->total }} tasks</span>
                        </div>
                        <div class="mobile-row">
                            <span class="mobile-label">Completed</span>
                            <span class="mobile-value text-success">{{ $perf->closed }}</span>
                        </div>
                        <div class="mobile-row">
                            <span class="mobile-label">Reworks</span>
                            <span class="mobile-value text-danger">{{ $perf->rework }}</span>
                        </div>
                        <div class="progress mt-2" style="height: 5px;">
                            <div class="progress-bar bg-success" style="width: {{ $rate }}%;"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted">No outlet data</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Defects -->
    <div class="col-12 col-lg-6">
        <div class="card card-custom">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="fw-bold mb-0 text-dark">Recent Defects & Corrective Actions</h6>
            </div>
            <!-- Desktop -->
            <div class="d-none d-md-block table-responsive">
                <table class="table table-custom table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Checklist Point</th>
                            <th>Defect Finding</th>
                            <th>Severity</th>
                            <th>Assigned</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDefects as $def)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $def->point_title ?: 'Point' }}</td>
                                <td class="small">{{ $def->finding }}</td>
                                <td>
                                    <span class="badge {{ $def->severity === 'critical' ? 'bg-danger' : ($def->severity === 'high' ? 'bg-danger-subtle text-danger' : 'bg-warning text-dark') }}">
                                        {{ ucfirst($def->severity) }}
                                    </span>
                                </td>
                                <td>{{ $def->assigned_name ?: 'Staff' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">No open defects recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile -->
            <div class="d-md-none p-3">
                @forelse($recentDefects as $def)
                    <div class="mobile-data-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="fw-bold text-dark">{{ $def->point_title ?: 'Point' }}</span>
                            <span class="badge {{ $def->severity === 'critical' ? 'bg-danger' : ($def->severity === 'high' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ ucfirst($def->severity) }}
                            </span>
                        </div>
                        <p class="small text-muted mb-2">{{ $def->finding }}</p>
                        <div class="mobile-row">
                            <span class="mobile-label">Assigned Staff</span>
                            <span class="mobile-value">{{ $def->assigned_name ?: 'Staff' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">No open defects recorded.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
