@extends('layouts.app')
@section('title', 'Users & Roles')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1">Users & Role Access</h4>
        <p class="text-muted small mb-0">Role-based access control for Super Admins, Operations Managers, Supervisors, Auditors and Staff.</p>
    </div>
    <button class="btn btn-primary-custom btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#userModal">
        <i class="bi bi-person-plus-fill me-1"></i> Add User
    </button>
</div>

<div class="card card-custom">
    <!-- Desktop Table View -->
    <div class="d-none d-md-block">
        <div class="table-responsive">
            <table class="table table-custom table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email Address</th>
                        <th>Phone</th>
                        <th>System Role</th>
                        <th>Assigned Outlet</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark">{{ $user->name }}</div>
                            </td>
                            <td class="small">{{ $user->email }}</td>
                            <td class="small text-muted">{{ $user->phone ?: '-' }}</td>
                            <td>
                                <span class="badge badge-role badge-{{ $user->role }}">
                                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $user->outlet_name ?: 'All Outlets' }}</span></td>
                            <td>
                                <span class="badge {{ $user->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <form action="{{ route('users.toggle', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-light border text-muted" title="Toggle Active">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="d-md-none p-3">
        @forelse($users as $user)
            <div class="mobile-data-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="fw-bold text-dark">{{ $user->name }}</div>
                        <small class="text-muted">{{ $user->email }}</small>
                    </div>
                    <span class="badge badge-role badge-{{ $user->role }}">
                        {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                    </span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label">Outlet</span>
                    <span class="mobile-value">{{ $user->outlet_name ?: 'All Outlets' }}</span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label">Phone</span>
                    <span class="mobile-value">{{ $user->phone ?: '-' }}</span>
                </div>
                <div class="mobile-row">
                    <span class="mobile-label">Status</span>
                    <span class="mobile-value">
                        <span class="badge {{ $user->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($user->status) }}
                        </span>
                    </span>
                </div>
                <div class="d-flex justify-content-end pt-2 mt-2 border-top">
                    <form action="{{ route('users.toggle', $user->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-repeat me-1"></i> Toggle Status
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-muted">No users found.</div>
        @endforelse
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Create User Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Ramesh Kumar" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="user@azenta.com" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Role <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                <option value="staff">Staff / Operator</option>
                                <option value="supervisor">Supervisor</option>
                                <option value="auditor">Auditor</option>
                                <option value="admin">Operations Admin</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Assigned Outlet</label>
                            <select name="outlet_id" class="form-select">
                                <option value="">All Outlets</option>
                                @foreach($outlets as $out)
                                    <option value="{{ $out->id }}">{{ $out->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="+91 9876543210">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" value="password123" required>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom px-4">Create Account</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
