<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Operations Checklist') - {{ session('client_name', 'Azenta Technologies') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0066cc;
            --primary-hover: #0052a3;
            --sidebar-bg: #0e1e2d;
            --sidebar-hover: #162a3f;
            --sidebar-active: #0066cc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --card-border: #e2e8f0;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        .app-wrapper { display: flex; min-height: 100vh; }
        .sidebar {
            width: 250px;
            background-color: var(--sidebar-bg);
            color: #fff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            z-index: 1050;
        }
        .sidebar-brand {
            padding: 1.25rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: -0.2px;
            color: #ffffff;
            text-decoration: none;
        }
        .sidebar-brand i { font-size: 1.35rem; color: #38bdf8; }
        .sidebar-nav { list-style: none; padding: 1rem 0; margin: 0; flex-grow: 1; }
        .sidebar-nav li { margin-bottom: 2px; }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 0.65rem 1.25rem;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            gap: 0.75rem;
            transition: all 0.2s;
        }
        .sidebar-nav a:hover {
            color: #fff;
            background-color: var(--sidebar-hover);
        }
        .sidebar-nav a.active {
            color: #fff;
            background-color: var(--sidebar-active);
            border-left: 4px solid #38bdf8;
        }
        .sidebar-nav a i { font-size: 1.1rem; width: 20px; text-align: center; }
        .main-content { flex-grow: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            height: 64px;
            background: #ffffff;
            border-bottom: 1px solid var(--card-border);
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .content-body { padding: 1.5rem; flex-grow: 1; }
        .badge-role {
            font-size: 0.75rem;
            padding: 0.25rem 0.6rem;
            border-radius: 9999px;
            text-transform: capitalize;
            font-weight: 600;
        }
        .badge-super_admin, .badge-admin { background-color: #e0f2fe; color: #0369a1; }
        .badge-supervisor { background-color: #fef3c7; color: #b45309; }
        .badge-auditor { background-color: #ede9fe; color: #6d28d9; }
        .badge-staff { background-color: #dcfce7; color: #15803d; }
        .outlet-pill {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.35rem 0.85rem;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .card-custom {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            margin-bottom: 1.25rem;
        }
        .btn-primary-custom {
            background-color: var(--primary);
            border-color: var(--primary);
            color: #fff;
            font-weight: 500;
        }
        .btn-primary-custom:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: #fff;
        }
        .table-custom th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--card-border);
            padding: 0.75rem 1rem;
            font-weight: 600;
        }
        .table-custom td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }
        .form-switch .form-check-input {
            width: 2.25rem;
            height: 1.15rem;
            cursor: pointer;
        }
        .form-switch .form-check-input:checked {
            background-color: #10b981;
            border-color: #10b981;
        }
        .mobile-data-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 0.85rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        }
        .mobile-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.4rem 0;
            border-bottom: 1px solid #f8fafc;
            font-size: 0.86rem;
        }
        .mobile-row:last-child {
            border-bottom: none;
        }
        .mobile-label {
            color: var(--text-muted);
            font-weight: 500;
        }
        .mobile-value {
            color: var(--text-dark);
            font-weight: 600;
            text-align: right;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: -260px;
            }
            .sidebar.show { left: 0; }
            .sidebar-backdrop {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1040;
            }
            .sidebar-backdrop.show { display: block; }
            .content-body { padding: 1rem 0.75rem; }
            .topbar { padding: 0 1rem; }
        }
    </style>
    @yield('styles')
</head>
<body>
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>
<div class="app-wrapper">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <i class="bi bi-shield-check"></i>
            <span>{{ session('client_name', 'Azenta Technologies') }}</span>
        </a>
        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('checklists.index') }}" class="{{ request()->routeIs('checklists.*') ? 'active' : '' }}">
                    <i class="bi bi-card-checklist"></i>
                    <span>Operations Checklist</span>
                </a>
            </li>
            <li>
                <a href="{{ route('schedules.index') }}" class="{{ request()->routeIs('schedules.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i>
                    <span>Schedules</span>
                </a>
            </li>
            <li>
                <a href="{{ route('reviews.index') }}" class="{{ request()->routeIs('reviews.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Supervisor Review</span>
                </a>
            </li>
            <li>
                <a href="{{ route('staff.checklists') }}" class="{{ request()->routeIs('staff.*') ? 'active' : '' }}">
                    <i class="bi bi-phone"></i>
                    <span>Staff Mobile View</span>
                </a>
            </li>
            <li>
                <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                    <i class="bi bi-bell"></i>
                    <span>Notifications</span>
                </a>
            </li>
            <li>
                <a href="{{ route('outlets.index') }}" class="{{ request()->routeIs('outlets.*') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt"></i>
                    <span>Outlets / Locations</span>
                </a>
            </li>
            <li>
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Users</span>
                </a>
            </li>
            <li>
                <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i>
                    <span>Reports</span>
                </a>
            </li>
        </ul>
        <div class="p-3 border-top border-secondary border-opacity-25" style="background: rgba(0,0,0,0.2);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-white small fw-bold">{{ session('user_name', 'User') }}</div>
                    <span class="badge badge-role badge-{{ session('role', 'staff') }}">
                        {{ ucfirst(str_replace('_', ' ', session('role', 'staff'))) }}
                    </span>
                </div>
                <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-danger" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </aside>
    <div class="main-content">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="outlet-pill d-none d-sm-inline-flex">
                    <i class="bi bi-geo-alt-fill text-danger"></i>
                    <span>Outlet : {{ session('outlet_name', 'MG Road') }}</span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="btn-group">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle rounded-3 px-2 px-sm-3" data-bs-toggle="dropdown">
                        <i class="bi bi-person-badge me-1"></i> <span class="d-none d-sm-inline">Switch Demo </span>Role
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><h6 class="dropdown-header">Login as Test User</h6></li>
                        <li><a class="dropdown-item" href="{{ route('login.quick', 'super_admin') }}">Super Admin</a></li>
                        <li><a class="dropdown-item" href="{{ route('login.quick', 'admin') }}">Admin (Operations)</a></li>
                        <li><a class="dropdown-item" href="{{ route('login.quick', 'supervisor') }}">Supervisor (Vikram)</a></li>
                        <li><a class="dropdown-item" href="{{ route('login.quick', 'auditor') }}">Auditor (Pooja)</a></li>
                        <li><a class="dropdown-item" href="{{ route('login.quick', 'staff') }}">Staff (Ramesh)</a></li>
                    </ul>
                </div>
                <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-light border position-relative rounded-3 p-2" title="Notifications">
                    <i class="bi bi-bell fs-6"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                </a>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border d-flex align-items-center gap-2 rounded-3 px-2 py-1" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5 text-primary"></i>
                        <span class="small fw-semibold d-none d-md-inline">{{ session('user_name', 'Admin') }}</span>
                        <i class="bi bi-chevron-down small"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="dropdown-header">
                            <div>{{ session('user_name') }}</div>
                            <small class="text-muted">{{ session('email') }}</small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('staff.checklists') }}"><i class="bi bi-phone me-2"></i>Staff Mobile View</a></li>
                        <li><a class="dropdown-item" href="{{ route('reviews.index') }}"><i class="bi bi-clipboard-check me-2"></i>Review Queue</a></li>
                        <li><a class="dropdown-item" href="{{ route('checklists.index') }}"><i class="bi bi-gear me-2"></i>Checklist Setup</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </header>
        <div class="content-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('validation_errors'))
                <div class="alert alert-warning alert-dismissible fade show mb-3 shadow-sm" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle me-1"></i> Please resolve the following before submitting:</div>
                    <ul class="mb-0 ps-3">
                        @foreach(session('validation_errors') as $vErr)
                            <li>{{ $vErr }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        sidebar.classList.toggle('show');
        backdrop.classList.toggle('show');
    }
</script>
@yield('scripts')
</body>
</html>
