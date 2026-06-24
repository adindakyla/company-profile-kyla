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
            margin: 0;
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
            transition: 0.3s ease;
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
        }

        .sidebar.collapsed .brand span {
            display: none;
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

        .sidebar.collapsed .menu span {
            display: none;
        }

        .sidebar.collapsed .menu a {
            justify-content: center;
        }

        /* CONTENT */
        .content {
            margin-left: 260px;
            padding: 20px;
            transition: 0.3s ease;
        }

        .content.expanded {
            margin-left: 80px;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            
        }

        /* TOGGLE BUTTON */
        .toggle-btn {
            border: none;
            background: #7a1c1c;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-btn i {
            font-size: 18px;
        }

        /* CARD */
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


    </div>

    <!-- CONTENT DINAMIS -->
    <div class="container mt-3">
        @yield('content')
    </div>

</div>

<!-- SCRIPT -->
<script>
    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("collapsed");
        document.getElementById("content").classList.toggle("expanded");
    }
</script>

</body>
</html>