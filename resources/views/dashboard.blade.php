<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f4f4;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #7a1c1c, #ff3b3b);
            padding: 20px 10px;
            color: white;
            transition: 0.3s;
            overflow: hidden;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
            transition: 0.3s;
        }

        .sidebar.collapsed .brand {
            font-size: 14px;
        }

        /* MENU */
        .menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
            white-space: nowrap;
        }

        .menu a:hover {
            background: rgba(255,255,255,0.2);
        }

        .menu a.active {
            background: white;
            color: #7a1c1c;
            font-weight: bold;
        }

        /* TEXT HIDE SAAT COLLAPSE */
        .menu span {
            transition: 0.2s;
        }

        .sidebar.collapsed .menu span {
            display: none;
        }

        .sidebar.collapsed .brand span {
            display: none;
        }

        .sidebar.collapsed .menu a {
            justify-content: center;
        }

        /* CONTENT */
        .content {
            margin-left: 260px;
            padding: 20px;
            transition: 0.3s;
        }

        .content.expanded {
            margin-left: 80px;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
        }

        .toggle-btn {
            border: none;
            background: #7a1c1c;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

    <div class="brand">
        <i class="bi bi-shield-lock"></i>
        <span>Admin</span>
    </div>

   <div class="menu">
    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('teams.index') }}" class="{{ request()->routeIs('teams.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i>
        <span>Team</span>
    </a>

    <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">
        <i class="bi bi-card-checklist"></i>
        <span>Services</span>
    </a>

    <a href="{{ route('artikel.index') }}"
       class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}">
        <i class="bi bi-book"></i>
        <span>Article</span>
    </a>

    <a href="/" class="{{ request()->is('company*') ? 'active' : '' }}">
        <i class="bi bi-buildings"></i>
        <span>Website Company</span>
    </a>

    <a href="/logout">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
</div>
</div>

<!-- CONTENT -->
<div class="content" id="content">

    <!-- TOPBAR -->
    <div class="topbar">
        <button class="toggle-btn" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>

        <h5 class="ms-3 mb-0">Dashboard</h5>
    </div>

    <!-- WELCOME CARD -->
    <div class="card border-0 shadow-sm mb-4"
         style="background: linear-gradient(135deg,#79010d,#fc0d0d); color:white;">
        <div class="card-body p-4">
            <h3 class="fw-bold">Welcome, {{ session('name') }} 👋</h3>
            <p class="mb-0">
              Welcome to the Company Profile admin page.
            </p>
        </div>
    </div>

<!-- STATISTIC -->
<div class="row">

    <!-- SERVICE -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Services</small>
                        <h2 class="fw-bold text-danger">
                            {{ $totalService }}
                        </h2>
                    </div>

                    <div class="bg-danger text-white rounded-circle p-3">
                        <i class="bi bi-briefcase-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ARTICLE -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Articles</small>
                        <h2 class="fw-bold text-primary">
                            {{ $totalArtikel }}
                        </h2>
                    </div>

                    <div class="bg-primary text-white rounded-circle p-3">
                        <i class="bi bi-file-earmark-text-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TEAM -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Teams</small>
                        <h2 class="fw-bold text-success">
                            {{ $totalTeam }}
                        </h2>
                    </div>

                    <div class="bg-success text-white rounded-circle p-3">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- QUICK MENU -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="fw-bold mb-0">
            Quick Access
        </h5>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-lg-3 col-md-6">
                <a href="{{ route('services.index') }}"
                   class="btn btn-outline-danger w-100 py-3">
                    <i class="bi bi-briefcase-fill d-block fs-3 mb-2"></i>
                    Services
                </a>
            </div>

            <div class="col-lg-3 col-md-6">
                <a href="{{ route('artikel.index') }}"
                   class="btn btn-outline-primary w-100 py-3">
                    <i class="bi bi-file-earmark-text-fill d-block fs-3 mb-2"></i>
                    Articles
                </a>
            </div>

            <div class="col-lg-3 col-md-6">
                <a href="{{ route('teams.index') }}"
                   class="btn btn-outline-success w-100 py-3">
                    <i class="bi bi-people-fill d-block fs-3 mb-2"></i>
                    Teams
                </a>
            </div>

            <div class="col-lg-3 col-md-6">
                <a href="{{ route('service.export.pdf') }}"
                   class="btn btn-outline-dark w-100 py-3">
                    <i class="bi bi-file-earmark-pdf-fill d-block fs-3 mb-2"></i>
                    Export PDF
                </a>
            </div>

        </div>
    </div>
</div>

</div>

<script>
    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("collapsed");
        document.getElementById("content").classList.toggle("expanded");
    }
</script>

</body>
</html>