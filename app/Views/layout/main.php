<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= (isset($title) ? $title : 'Homefiler') ?> | Personal Doc Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --bg-light: #f8f9fa;
            --card-bg: #ffffff;
            --text-main: #212529;
            --navbar-bg: #ffffff;
        }
        body.dark-mode {
            --bg-light: #151521;
            --card-bg: #1e1e2d;
            --text-main: #e1e1e1;
            --navbar-bg: #1e1e2d;
            background-color: var(--bg-light);
            color: var(--text-main);
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-main);
            overflow-x: hidden;
        }
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }
        #sidebar {
            min-width: var(--sidebar-width);
            max-width: var(--sidebar-width);
            background: #1e1e2d;
            color: #fff;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 1000;
            transition: all 0.3s;
        }
        #sidebar .sidebar-header {
            padding: 1.5rem;
            font-size: 1.5rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        #sidebar .nav-link {
            padding: 1rem 1.5rem;
            color: rgba(255,255,255,0.7);
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }
        #sidebar .nav-link i {
            margin-right: 1rem;
            font-size: 1.1rem;
        }
        #sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.05);
        }
        #sidebar .nav-link.active {
            color: #fff;
            background: var(--primary-color);
        }
        #content {
            width: 100%;
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }
        @media (max-width: 991.98px) {
            body {
                padding-bottom: 70px;
            }
            #sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #content {
                margin-left: 0;
            }
        }
        .main-content {
            padding: 2rem;
            flex-grow: 1;
        }
        .navbar {
            background: var(--navbar-bg);
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            padding: 1rem 1.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        body.dark-mode .navbar {
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border-radius: 0.75rem;
            background-color: var(--card-bg);
            color: var(--text-main);
        }
        body.dark-mode .table {
            color: var(--text-main);
        }
        body.dark-mode .table-hover tbody tr:hover {
            background-color: rgba(255,255,255,0.02);
            color: #fff;
        }
        body.dark-mode .bg-light {
            background-color: rgba(255,255,255,0.05) !important;
        }
        body.dark-mode .form-control, body.dark-mode .form-select {
            background-color: rgba(255,255,255,0.05);
            border-color: rgba(255,255,255,0.1);
            color: #fff;
        }
        body.dark-mode .modal-content {
            background-color: var(--card-bg);
            color: var(--text-main);
        }
        body.dark-mode .bottom-nav {
            background-color: var(--navbar-bg);
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        /* Mobile Bottom Nav */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            display: flex;
            justify-content: space-around;
            padding: 0.75rem 0;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
            z-index: 1030;
        }
        .bottom-nav-item {
            text-align: center;
            color: #a2a3b7;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 500;
            flex: 1;
        }
        .bottom-nav-item i {
            display: block;
            font-size: 1.4rem;
            margin-bottom: 2px;
        }
        .bottom-nav-item.active {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <!-- Mobile Sidebar (Offcanvas) -->
    <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="width: 280px;">
        <div class="offcanvas-header border-bottom border-secondary p-4">
            <h5 class="offcanvas-title fw-bold" id="mobileSidebarLabel">
                <i class="bi bi-folder2-open me-2 text-primary"></i>Homefiler
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0 mt-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white-50 p-3 px-4 <?= (uri_string() == 'dashboard' ? 'active bg-primary text-white' : '') ?>" href="/dashboard">
                        <i class="bi bi-grid-1x2 me-3"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white-50 p-3 px-4 <?= (url_is('documents*') ? 'active bg-primary text-white' : '') ?>" href="/documents">
                        <i class="bi bi-file-earmark-text me-3"></i> Documents
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white-50 p-3 px-4 <?= (url_is('categories*') ? 'active bg-primary text-white' : '') ?>" href="/categories">
                        <i class="bi bi-tags me-3"></i> Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white-50 p-3 px-4 <?= (url_is('users*') ? 'active bg-primary text-white' : '') ?>" href="/users">
                        <i class="bi bi-people me-3"></i> Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white-50 p-3 px-4 <?= (url_is('recycle-bin*') ? 'active bg-primary text-white' : '') ?>" href="/recycle-bin">
                        <i class="bi bi-trash me-3"></i> Recycle Bin
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white-50 p-3 px-4 <?= (url_is('audit-logs*') ? 'active bg-primary text-white' : '') ?>" href="/audit-logs">
                        <i class="bi bi-journal-text me-3"></i> Audit Log
                    </a>
                </li>
                <li class="nav-item border-top border-secondary mt-3">
                    <a class="nav-link text-danger p-3 px-4" href="/logout">
                        <i class="bi bi-box-arrow-right me-3"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div id="wrapper">
        <!-- Desktop Sidebar -->
        <nav id="sidebar" class="d-none d-lg-block">
            <div class="sidebar-header">
                <i class="bi bi-folder2-open me-2 text-primary"></i>Homefiler
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string() == 'dashboard' ? 'active' : '') ?>" href="/dashboard">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (url_is('documents*') ? 'active' : '') ?>" href="/documents">
                        <i class="bi bi-file-earmark-text"></i> Documents
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (url_is('categories*') ? 'active' : '') ?>" href="/categories">
                        <i class="bi bi-tags"></i> Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (url_is('users*') ? 'active' : '') ?>" href="/users">
                        <i class="bi bi-people"></i> Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (url_is('recycle-bin*') ? 'active' : '') ?>" href="/recycle-bin">
                        <i class="bi bi-trash"></i> Recycle Bin
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (url_is('audit-logs*') ? 'active' : '') ?>" href="/audit-logs">
                        <i class="bi bi-journal-text"></i> Audit Log
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Topbar -->
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid p-0">
                    <button type="button" class="btn btn-light border d-lg-none me-3" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="bi bi-list"></i>
                    </button>
                    <div class="navbar-brand d-lg-none fw-bold">Homefiler</div>
                    <div class="ms-auto d-flex align-items-center">
                        <div class="form-check form-switch me-3">
                            <input class="form-check-input" type="checkbox" id="darkModeToggle">
                            <label class="form-check-label d-none d-sm-inline small text-muted" for="darkModeToggle">
                                <i class="bi bi-moon-stars"></i>
                            </label>
                        </div>
                        <span class="me-3 d-none d-sm-inline text-muted">Hi, <strong><?= esc(session()->get('username')) ?></strong></span>
                        <a href="/logout" class="btn btn-outline-danger btn-sm rounded-pill px-3 d-none d-lg-inline-flex">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Main Content Area -->
            <div class="main-content">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <!-- Mobile Bottom Navigation -->
    <nav class="bottom-nav d-lg-none">
        <a href="/dashboard" class="bottom-nav-item <?= (uri_string() == 'dashboard' ? 'active' : '') ?>">
            <i class="bi bi-grid-1x2"></i>
            <span>Home</span>
        </a>
        <a href="/documents" class="bottom-nav-item <?= (url_is('documents*') ? 'active' : '') ?>">
            <i class="bi bi-file-earmark-text"></i>
            <span>Docs</span>
        </a>
        <a href="/categories" class="bottom-nav-item <?= (url_is('categories*') ? 'active' : '') ?>">
            <i class="bi bi-tags"></i>
            <span>Tags</span>
        </a>
        <a href="/users" class="bottom-nav-item <?= (url_is('users*') ? 'active' : '') ?>">
            <i class="bi bi-people"></i>
            <span>Users</span>
        </a>
        <a href="/recycle-bin" class="bottom-nav-item <?= (url_is('recycle-bin*') ? 'active' : '') ?>">
            <i class="bi bi-trash"></i>
            <span>Bin</span>
        </a>
        <a href="#" class="bottom-nav-item" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <i class="bi bi-three-dots"></i>
            <span>Menu</span>
        </a>
    </nav>

    <!-- Modals Section (to be used by child views) -->
    <?= $this->renderSection('modals') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Dark Mode Logic
        const darkModeToggle = document.getElementById('darkModeToggle');
        const body = document.body;

        // Check for saved preference
        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-mode');
            darkModeToggle.checked = true;
        }

        darkModeToggle.addEventListener('change', () => {
            if (darkModeToggle.checked) {
                body.classList.add('dark-mode');
                localStorage.setItem('theme', 'dark');
            } else {
                body.classList.remove('dark-mode');
                localStorage.setItem('theme', 'light');
            }
        });
    </script>
</body>
</html>