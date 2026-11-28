<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Operations Checklist System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            color: #1e293b;
        }
        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 460px;
            overflow: hidden;
        }
        .login-header {
            background: #0e1e2d;
            padding: 2rem;
            color: #ffffff;
            text-align: center;
            border-bottom: 3px solid #0066cc;
        }
        .login-header i { font-size: 2.2rem; color: #38bdf8; }
        .login-body { padding: 2rem; }
        .form-control:focus {
            border-color: #0066cc;
            box-shadow: 0 0 0 0.25rem rgba(0, 102, 204, 0.2);
        }
        .btn-login {
            background-color: #0066cc;
            color: #fff;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .btn-login:hover { background-color: #0052a3; color: #fff; }
        .quick-role-badge {
            cursor: pointer;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.5rem 0.75rem;
            font-size: 0.8rem;
            transition: all 0.2s;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #334155;
            background: #f8fafc;
        }
        .quick-role-badge:hover {
            border-color: #0066cc;
            background: #eff6ff;
            color: #0066cc;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-header">
        <div class="mb-2"><i class="bi bi-shield-check"></i></div>
        <h4 class="fw-bold mb-0">Azenta Technologies</h4>
        <small class="text-white-50">Operations Checklist & Review System</small>
    </div>
    <div class="login-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show small mb-3">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show small mb-3">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="name@azenta.com" value="{{ old('email', 'admin@azenta.com') }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" value="password123" required>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" checked>
                    <label class="form-check-label small text-muted" for="remember">Remember me</label>
                </div>
                <span class="badge bg-light text-primary border">Multi-Tenant Mode</span>
            </div>
            <button type="submit" class="btn btn-login w-100 shadow-sm mb-4">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Account
            </button>
        </form>
        <div class="border-top pt-3">
            <div class="small fw-bold text-muted mb-2 text-uppercase" style="letter-spacing: 0.5px; font-size: 0.72rem;">
                ⚡ 1-Click Quick Demo Login:
            </div>
            <div class="d-grid gap-2">
                <a href="{{ route('login.quick', 'admin') }}" class="quick-role-badge">
                    <span><i class="bi bi-person-gear text-primary me-2"></i><strong>Operations Admin</strong> (Full Web Panel)</span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </a>
                <a href="{{ route('login.quick', 'staff') }}" class="quick-role-badge">
                    <span><i class="bi bi-phone text-success me-2"></i><strong>Ramesh (Staff)</strong> (Mobile App Checklist)</span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </a>
                <a href="{{ route('login.quick', 'supervisor') }}" class="quick-role-badge">
                    <span><i class="bi bi-clipboard-check text-warning me-2"></i><strong>Vikram (Supervisor)</strong> (Review & Rework Queue)</span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </a>
                <a href="{{ route('login.quick', 'auditor') }}" class="quick-role-badge">
                    <span><i class="bi bi-search text-purple me-2" style="color: #6d28d9;"></i><strong>Pooja (Auditor)</strong> (Audit & Inspections)</span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
