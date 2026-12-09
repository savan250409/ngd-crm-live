<!DOCTYPE html>
<html lang="en" data-bs-theme="light" id="htmlRoot">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CRM') | CRM Lead Management</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1e2a3a;
            --sidebar-text: #b8c7d4;
            --sidebar-hover: #2d3f55;
            --sidebar-active: #0d6efd;
            --topbar-height: 60px;
        }

        [data-bs-theme="dark"] {
            --sidebar-bg: #0f1923;
            --sidebar-hover: #1a2635;
        }

        body { background: #f0f2f5; min-height: 100vh; }
        [data-bs-theme="dark"] body { background: #111827; }

        /* Sidebar */
        #sidebar {
            position: fixed; top: 0; left: 0; height: 100vh;
            width: var(--sidebar-width); background: var(--sidebar-bg);
            z-index: 1050; transition: transform 0.3s ease; overflow-y: auto;
        }
        #sidebar .sidebar-brand {
            padding: 1.2rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,.08);
            color: #fff; font-weight: 700; font-size: 1.1rem; text-decoration: none; display: block;
        }
        #sidebar .sidebar-brand span { color: var(--sidebar-active); }
        #sidebar .nav-label {
            padding: .4rem 1.5rem; font-size: .7rem; text-transform: uppercase;
            letter-spacing: .08em; color: #5a7a96; font-weight: 600;
        }
        #sidebar .nav-item .nav-link {
            color: var(--sidebar-text); padding: .55rem 1.5rem;
            border-radius: 0; display: flex; align-items: center; gap: .6rem;
            transition: all .2s; font-size: .88rem;
        }
        #sidebar .nav-item .nav-link:hover { background: var(--sidebar-hover); color: #fff; }
        #sidebar .nav-item .nav-link.active { background: var(--sidebar-active); color: #fff; }
        #sidebar .nav-item .nav-link i { font-size: 1rem; width: 18px; }
        #sidebar .collapse-link { cursor: pointer; }
        #sidebar .sub-menu { background: rgba(0,0,0,.15); }
        #sidebar .sub-menu .nav-link { padding-left: 3.2rem; font-size: .82rem; }

        /* Topbar */
        #topbar {
            position: fixed; top: 0; left: var(--sidebar-width); right: 0;
            height: var(--topbar-height); background: #fff; border-bottom: 1px solid #e5e7eb;
            z-index: 1040; display: flex; align-items: center; padding: 0 1.5rem;
            transition: left .3s ease;
        }
        [data-bs-theme="dark"] #topbar { background: #1f2937; border-color: #374151; }

        /* Main content */
        #main-content {
            margin-left: var(--sidebar-width); margin-top: var(--topbar-height);
            padding: 1.5rem; min-height: calc(100vh - var(--topbar-height));
            transition: margin-left .3s ease;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #topbar { left: 0; }
            #main-content { margin-left: 0; }
        }

        /* Cards */
        .card { border: none; border-radius: .75rem; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
        .card-header { background: transparent; border-bottom: 1px solid rgba(0,0,0,.06); font-weight: 600; }
        .kpi-card { border-left: 4px solid; }
        .kpi-card .kpi-icon { width: 48px; height: 48px; border-radius: .5rem; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }

        /* Status badges */
        .badge-status { font-size: .72rem; padding: .35em .65em; border-radius: 50rem; }

        /* Tables */
        .table th { font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; font-weight: 600; color: #6b7280; }
        .table td { vertical-align: middle; font-size: .875rem; }

        /* Sidebar overlay for mobile */
        #sidebar-overlay {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5);
            z-index: 1049;
        }

        /* Pagination */
        .pagination .page-link { font-size: .8rem; }

        /* Dark mode toggle */
        .dark-toggle { cursor: pointer; }

        /* Mobile improvements */
        @media (max-width: 767.98px) {
            #main-content { padding: 0.75rem; }
            .card { border-radius: .5rem; }
            .kpi-card .card-body { padding: .75rem; }
            .kpi-card .kpi-icon { width: 40px; height: 40px; font-size: 1.1rem; }
            .kpi-card .fs-3 { font-size: 1.4rem !important; }
            #topbar { padding: 0 0.75rem; }
            .table td, .table th { font-size: .8rem; }
        }
        @media (max-width: 575.98px) {
            #main-content { padding: 0.5rem; }
        }

        /* Mobile card list for tables */
        .mobile-lead-card { border-left: 3px solid #dee2e6; }
        .mobile-lead-card.overdue { border-left-color: #dc3545; }
    </style>
    @yield('styles')
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div id="sidebar-overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<nav id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <i class="bi bi-diagram-3-fill me-2"></i>CRM <span>Lead</span>
    </a>

    <div class="pt-2">
        <div class="nav-label">Main</div>
        <div class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </div>

        @can('view leads')
        <div class="nav-label">Leads</div>
        <div class="nav-item">
            <a href="{{ route('leads.index') }}" class="nav-link {{ request()->routeIs('leads.*') && !request('overdue') && !request('follow_up_date') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> All Leads
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('leads.index', ['follow_up_date' => now()->format('Y-m-d')]) }}" class="nav-link {{ request('follow_up_date') == now()->format('Y-m-d') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Today's Follow-Ups
                @if($todayNotificationCount > 0)
                <span class="badge bg-warning text-dark ms-auto" style="font-size:.65rem">{{ $todayNotificationCount }}</span>
                @endif
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('leads.index', ['overdue' => 1]) }}" class="nav-link {{ request('overdue') ? 'active' : '' }}">
                <i class="bi bi-exclamation-triangle-fill text-danger"></i> Overdue Follow-Ups
                @if($overdueNotificationCount > 0)
                <span class="badge bg-danger ms-auto" style="font-size:.65rem">{{ $overdueNotificationCount }}</span>
                @endif
            </a>
        </div>
        @can('add leads')
        <div class="nav-item">
            <a href="{{ route('leads.create') }}" class="nav-link">
                <i class="bi bi-person-plus-fill"></i> Add Lead
            </a>
        </div>
        @endcan
        @can('import leads')
        <div class="nav-item">
            <a href="{{ route('leads.import.view') }}" class="nav-link">
                <i class="bi bi-file-earmark-arrow-up"></i> Import Leads
            </a>
        </div>
        @endcan
        @endcan

        @can('view reports')
        <div class="nav-label">Reports</div>
        <div class="nav-item">
            <a class="nav-link collapse-link" data-bs-toggle="collapse" href="#reportMenu">
                <i class="bi bi-bar-chart-fill"></i> Reports
                <i class="bi bi-chevron-down ms-auto small"></i>
            </a>
            <div class="collapse sub-menu {{ request()->routeIs('reports.*') ? 'show' : '' }}" id="reportMenu">
                <a href="{{ route('reports.daily') }}" class="nav-link {{ request()->routeIs('reports.daily') ? 'active' : '' }}">Daily Report</a>
                <a href="{{ route('reports.monthly') }}" class="nav-link {{ request()->routeIs('reports.monthly') ? 'active' : '' }}">Monthly Report</a>
                <a href="{{ route('reports.country-wise') }}" class="nav-link {{ request()->routeIs('reports.country-wise') ? 'active' : '' }}">Country Wise</a>
                <a href="{{ route('reports.source-wise') }}" class="nav-link {{ request()->routeIs('reports.source-wise') ? 'active' : '' }}">Source Wise</a>
                <a href="{{ route('reports.status-wise') }}" class="nav-link {{ request()->routeIs('reports.status-wise') ? 'active' : '' }}">Status Wise</a>
                <a href="{{ route('reports.user-wise') }}" class="nav-link {{ request()->routeIs('reports.user-wise') ? 'active' : '' }}">User Wise</a>
            </div>
        </div>
        @endcan

        @can('manage users')
        <div class="nav-label">Administration</div>
        <div class="nav-item">
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> Users
            </a>
        </div>
        @endcan

        @can('manage roles')
        <div class="nav-item">
            <a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock-fill"></i> Roles & Permissions
            </a>
        </div>
        @endcan

        @role('Super Admin')
        <div class="nav-item">
            <a href="{{ route('admin.db-backup') }}" class="nav-link text-success">
                <i class="bi bi-database-down"></i> DB Backup
            </a>
        </div>
        @endrole

        @can('manage masters')
        <div class="nav-item">
            <a class="nav-link collapse-link" data-bs-toggle="collapse" href="#masterMenu">
                <i class="bi bi-gear-wide-connected"></i> Master Data
                <i class="bi bi-chevron-down ms-auto small"></i>
            </a>
            <div class="collapse sub-menu {{ request()->routeIs('masters.*') ? 'show' : '' }}" id="masterMenu">
                <a href="{{ route('masters.countries') }}" class="nav-link {{ request()->routeIs('masters.countries') ? 'active' : '' }}">Countries</a>
                <a href="{{ route('masters.lead-sources') }}" class="nav-link {{ request()->routeIs('masters.lead-sources*') ? 'active' : '' }}">Lead Sources</a>
                <a href="{{ route('masters.lead-statuses') }}" class="nav-link {{ request()->routeIs('masters.lead-statuses*') ? 'active' : '' }}">Lead Statuses</a>
                <a href="{{ route('masters.product-categories') }}" class="nav-link {{ request()->routeIs('masters.product-categories*') ? 'active' : '' }}">Product Categories</a>
                <a href="{{ route('masters.order-statuses') }}" class="nav-link {{ request()->routeIs('masters.order-statuses*') ? 'active' : '' }}">Order Statuses</a>
            </div>
        </div>
        @endcan
    </div>
</nav>

<!-- Topbar -->
<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-lg-none" onclick="toggleSidebar()">
        <i class="bi bi-list fs-5"></i>
    </button>
    <button class="btn btn-sm btn-light d-none d-lg-inline-flex me-3" onclick="toggleSidebarDesktop()">
        <i class="bi bi-layout-sidebar fs-6"></i>
    </button>

    <span class="fw-semibold text-muted d-none d-md-inline">@yield('page-title', 'Dashboard')</span>

    <div class="ms-auto d-flex align-items-center gap-3">
        <!-- Dark Mode Toggle -->
        <button class="btn btn-sm btn-light dark-toggle" onclick="toggleDark()" title="Toggle Dark Mode">
            <i class="bi bi-moon-stars-fill" id="darkIcon"></i>
        </button>

        <!-- Pending Follow-Up Notification Bell -->
        @if($pendingNotificationCount > 0)
        <a href="{{ route('leads.index', ['overdue' => 1]) }}"
           class="btn btn-sm btn-warning position-relative"
           title="{{ $pendingNotificationCount }} pending follow-up{{ $pendingNotificationCount > 1 ? 's' : '' }} require attention">
            <i class="bi bi-bell-fill"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem">
                {{ $pendingNotificationCount > 99 ? '99+' : $pendingNotificationCount }}
            </span>
        </a>
        @else
        <button class="btn btn-sm btn-light" title="No pending follow-ups" disabled>
            <i class="bi bi-bell"></i>
        </button>
        @endif

        <!-- User dropdown -->
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center gap-2 text-decoration-none" data-bs-toggle="dropdown">
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold" style="width:34px;height:34px;font-size:.85rem">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="d-none d-md-block lh-sm">
                    <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                    <div class="text-muted" style="font-size:.72rem">{{ auth()->user()->getRoleNames()->first() }}</div>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li><h6 class="dropdown-header">{{ auth()->user()->email }}</h6></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Main Content -->
<div id="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    // Dark mode
    function toggleDark() {
        const html = document.getElementById('htmlRoot');
        const isDark = html.getAttribute('data-bs-theme') === 'dark';
        html.setAttribute('data-bs-theme', isDark ? 'light' : 'dark');
        document.getElementById('darkIcon').className = isDark ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
        localStorage.setItem('crm-theme', isDark ? 'light' : 'dark');
    }

    // Restore dark mode
    (function() {
        const saved = localStorage.getItem('crm-theme');
        if (saved === 'dark') {
            document.getElementById('htmlRoot').setAttribute('data-bs-theme', 'dark');
            document.addEventListener('DOMContentLoaded', () => {
                const icon = document.getElementById('darkIcon');
                if (icon) icon.className = 'bi bi-sun-fill';
            });
        }
    })();

    // Sidebar mobile
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.toggle('show');
        overlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('show');
        document.getElementById('sidebar-overlay').style.display = 'none';
    }

    // Sidebar desktop collapse
    function toggleSidebarDesktop() {
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('main-content');
        const topbar = document.getElementById('topbar');
        if (sidebar.style.transform === 'translateX(-100%)') {
            sidebar.style.transform = '';
            content.style.marginLeft = 'var(--sidebar-width)';
            topbar.style.left = 'var(--sidebar-width)';
        } else {
            sidebar.style.transform = 'translateX(-100%)';
            content.style.marginLeft = '0';
            topbar.style.left = '0';
        }
    }

    // Init Select2
    $(document).ready(function () {
        $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });
        $('.select2-ajax-countries').select2({
            theme: 'bootstrap-5', width: '100%', allowClear: true,
            ajax: {
                url: '{{ route("ajax.countries") }}',
                dataType: 'json', delay: 250,
                data: params => ({ q: params.term }),
                processResults: data => ({ results: data.results })
            }, minimumInputLength: 0
        });

        // Auto-dismiss alerts
        setTimeout(() => {
            document.querySelectorAll('.alert-dismissible').forEach(a => {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(a);
                bsAlert.close();
            });
        }, 4000);
    });
</script>
@yield('scripts')
</body>
</html>
