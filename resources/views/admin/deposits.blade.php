<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Digital Online Products</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" defer>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #F26A00, #FF8C00);
            --text-dark: #1E293B;
            --text-muted: #64748B;
            --bg-light: #F8FAFC;
            --danger: #EF4444;
            --success: #22C55E;
            --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        *, *:before, *:after { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(145deg, #F1F5F9, #E2E8F0);
            color: var(--text-dark);
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.5;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        body.night-mode {
            background: linear-gradient(145deg, #1F2937, #374151);
            color: #E5E7EB;
        }
        
        .container { max-width: 1400px; margin: 0 auto; padding: 0 1rem; }

        /* Top Navbar */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(90deg, #1F2937, #374151);
            padding: 0.75rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .top-navbar .logo svg { 
            width: 36px; 
            height: 36px; 
            fill: #FFD700; 
            transition: transform 0.2s ease; 
        }
        
        .top-navbar .logo:hover svg { transform: scale(1.05); }
        
        .top-navbar .hamburger {
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 40px;
            height: 40px;
            cursor: pointer;
            padding: 8px;
            transition: all 0.3s ease;
        }
        
        .top-navbar .hamburger span {
            width: 25px;
            height: 2px;
            background: #FFD700;
            border-radius: 3px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .top-navbar .hamburger.active span:nth-child(1) {
            transform: translateY(8px) rotate(45deg);
        }
        
        .top-navbar .hamburger.active span:nth-child(2) {
            opacity: 0;
            transform: translateX(-20px);
        }
        
        .top-navbar .hamburger.active span:nth-child(3) {
            transform: translateY(-8px) rotate(-45deg);
        }
        
        .top-navbar .user-info { 
            display: flex; 
            align-items: center; 
            gap: 0.75rem; 
        }
        
        .top-navbar .user-info i { font-size: 1.5rem; color: #FFD700; }
        
        .top-navbar .user-info span { 
            color: #FFD700; 
            font-weight: 500; 
            font-size: 0.95rem; 
        }
        
        .night-toggle {
            background: var(--primary-gradient);
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.9rem;
            box-shadow: 0 2px 8px rgba(242, 106, 0, 0.2);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .night-toggle:hover { 
            transform: scale(1.03); 
            box-shadow: 0 4px 12px rgba(242, 106, 0, 0.3); 
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 3.5rem;
            left: 0;
            width: 260px;
            height: calc(100% - 3.5rem);
            background: #fff;
            padding: 1rem;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
            transform: translateX(0);
            transition: transform 0.3s ease;
            z-index: 900;
            overflow-y: auto;
        }
        
        body.night-mode .sidebar { background: #374151; }
        
        .sidebar.collapsed { 
            width: 70px; 
            padding: 1rem 0.5rem; 
        }
        
        .sidebar.collapsed .profile, 
        .sidebar.collapsed ul li a span { display: none; }
        
        .sidebar.collapsed ul li a { 
            padding: 0.75rem; 
            justify-content: center; 
        }
        
        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 899;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .sidebar-backdrop.active { 
            display: block; 
            opacity: 1; 
        }
        
        .sidebar .profile {
            text-align: center;
            margin-bottom: 1.25rem;
            padding: 0.75rem;
            background: var(--primary-gradient);
            border-radius: 12px;
            color: #fff;
            box-shadow: 0 3px 10px rgba(242, 106, 0, 0.2);
        }
        
        .sidebar .profile i { 
            font-size: 2rem; 
            margin-bottom: 0.5rem; 
        }
        
        .sidebar .profile h5 { 
            font-size: 1rem; 
            font-weight: 600; 
            margin: 0.25rem 0; 
        }
        
        .sidebar ul { list-style: none; }
        
        .sidebar ul li { margin-bottom: 0.5rem; }
        
        .sidebar ul li a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            border-radius: 8px;
            transition: background 0.2s ease, transform 0.2s ease, color 0.2s ease;
        }
        
        body.night-mode .sidebar ul li a { color: #E5E7EB; }
        
        .sidebar ul li a:hover, 
        .sidebar ul li.active a {
            background: #F26A00;
            color: #fff;
            transform: translateX(3px);
            box-shadow: 0 2px 6px rgba(242, 106, 0, 0.2);
        }
        
        .sidebar ul li a i { font-size: 1.1rem; }
        
        .sidebar-toggle {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 32px;
            height: 32px;
            background: #F26A00;
            color: #fff;
            border-radius: 50%;
            cursor: pointer;
            margin: 0 auto 1rem;
            transition: transform 0.2s ease;
        }
        
        .sidebar-toggle:hover { transform: scale(1.05); }
        
        .sidebar-toggle i { 
            font-size: 1.2rem; 
            transition: transform 0.3s ease; 
        }
        
        .sidebar.collapsed .sidebar-toggle i { transform: rotate(180deg); }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 4rem 1rem 2rem;
            min-height: calc(100vh - 3.5rem);
            transition: margin-left 0.3s ease, padding 0.3s ease;
        }
        
        .main-content.full { margin-left: 0; }
        
        .main-content.expanded { margin-left: 70px; }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            animation: fadeIn 0.5s ease-out;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        
        .dashboard-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            background: linear-gradient(90deg, #1F2937, #F26A00);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        body.night-mode .dashboard-header h1 { 
            background: linear-gradient(90deg, #FFD700, #F26A00); 
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1rem;
            box-shadow: var(--shadow-light);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            overflow: hidden;
        }
        
        body.night-mode .stat-card { background: #374151; }
        
        .stat-card:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15); 
        }
        
        .stat-card i { 
            position: absolute; 
            top: 8px; 
            right: 8px; 
            font-size: 1.5rem; 
            color: #F26A00; 
        }
        
        .stat-card h3 { 
            font-size: 0.95rem; 
            font-weight: 600; 
            color: var(--text-dark); 
            margin-bottom: 0.5rem; 
        }
        
        body.night-mode .stat-card h3 { color: #E5E7EB; }
        
        .stat-card p {
            font-size: 1.25rem;
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Users Table */
        .users-table-section {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: var(--shadow-light);
            margin-bottom: 1.5rem;
        }
        
        body.night-mode .users-table-section { background: #374151; }
        
        .users-table-section h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }
        
        body.night-mode .users-table-section h2 { color: #E5E7EB; }
        
        .users-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .users-table th, 
        .users-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #E5E7EB;
        }
        
        body.night-mode .users-table th, 
        body.night-mode .users-table td { 
            border-bottom: 1px solid #4B5563; 
        }
        
        .users-table th {
            background: var(--bg-light);
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.85rem;
        }
        
        body.night-mode .users-table th { 
            background: #2D3748; 
            color: #E5E7EB; 
        }
        
        .users-table td { 
            font-size: 0.85rem; 
            color: var(--text-muted); 
        }
        
        body.night-mode .users-table td { color: #D1D5DB; }
        
        .action-btn {
            padding: 0.4rem 0.75rem;
            font-size: 0.75rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.2s ease, background 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            margin: 0.2rem;
        }
        
        .action-btn:hover { transform: scale(1.05); }
        
        .suspend-btn { background: var(--danger); color: #fff; }
        .email-btn { background: #3B82F6; color: #fff; }
        .view-btn { background: #10B981; color: #fff; }
        .approve-btn { background: var(--success); color: #fff; }
        .unapprove-btn { background: #F97316; color: #fff; }
        .toggle-btn { background: #F26A00; color: #fff; }
        .toggle-btn:hover { background: #e65c00; }
        .action-btn i { font-size: 0.75rem; }

        /* Transaction Table */
        .transaction-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }
        
        .transaction-table th, 
        .transaction-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #E5E7EB;
        }
        
        body.night-mode .transaction-table th, 
        body.night-mode .transaction-table td { 
            border-bottom: 1px solid #4B5563; 
        }
        
        .transaction-table th {
            background: var(--bg-light);
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.85rem;
        }
        
        body.night-mode .transaction-table th { 
            background: #2D3748; 
            color: #E5E7EB; 
        }
        
        .transaction-table td { 
            font-size: 0.85rem; 
            color: var(--text-muted); 
        }
        
        body.night-mode .transaction-table td { color: #D1D5DB; }

        /* Modals */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
            padding: 1rem;
        }
        
        .modal.active { display: flex; }
        
        .modal-content {
            background: #fff;
            padding: 1.25rem;
            border-radius: 10px;
            max-width: 600px;
            width: 100%;
            max-height: 85vh;
            overflow-y: auto;
            animation: slideIn 0.5s ease-out;
        }
        
        body.night-mode .modal-content { background: #374151; }
        
        .modal-header {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-muted);
            transition: color 0.2s ease;
        }
        
        .modal-close:hover { color: #F26A00; }
        
        .modal-body p { 
            margin: 0.5rem 0; 
            font-size: 0.85rem; 
            color: var(--text-dark); 
        }
        
        body.night-mode .modal-body p { color: #D1D5DB; }
        
        .modal-body img { 
            max-width: 100%; 
            border-radius: 6px; 
            margin-top: 0.5rem; 
            box-shadow: var(--shadow-light); 
        }
        
        .modal-body form textarea, 
        .modal-body form input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #D1D5DB;
            border-radius: 6px;
            margin-top: 0.5rem;
            font-size: 0.85rem;
        }
        
        .modal-body form textarea { 
            resize: vertical; 
            min-height: 80px; 
        }

        /* Alerts */
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        /* Pagination */
        .pagination {
            margin-top: 1rem;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .pagination a, 
        .pagination span {
            padding: 0.5rem 1rem;
            margin: 0 0.2rem;
            border: 1px solid #E5E7EB;
            border-radius: 5px;
            color: var(--text-muted);
            text-decoration: none;
        }
        
        body.night-mode .pagination a, 
        body.night-mode .pagination span { 
            border-color: #4B5563; 
            color: #D1D5DB; 
        }
        
        .pagination a:hover { background: var(--bg-light); }
        
        body.night-mode .pagination a:hover { background: #2D3748; }
        
        .pagination .current {
            background: #F26A00;
            color: #fff;
            border-color: #F26A00;
        }

        /* Footer */
        .footer {
            background: linear-gradient(90deg, #1F2937, #374151);
            color: #FFD700;
            padding: 1.25rem;
            text-align: center;
            box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.15);
        }
        
        body.night-mode .footer { 
            background: linear-gradient(90deg, #374151, #4B5563); 
        }
        
        .footer p { 
            font-size: 0.85rem; 
            margin-bottom: 0.25rem; 
        }
        
        .footer a { 
            color: #F26A00; 
            text-decoration: none; 
            margin: 0 0.5rem; 
            font-weight: 500; 
            transition: color 0.2s ease; 
        }
        
        .footer a:hover { color: #FFD700; }

        /* Animations */
        @keyframes fadeIn { 
            0% { opacity: 0; transform: translateY(10px); } 
            100% { opacity: 1; transform: translateY(0); } 
        }
        
        @keyframes slideIn { 
            0% { opacity: 0; transform: translateY(20px); } 
            100% { opacity: 1; transform: translateY(0); } 
        }

        /* Responsive Adjustments */
        @media (max-width: 1200px) {
            .main-content { padding: 4rem 1rem; }
            .stats-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
            .sidebar { width: 240px; }
            .main-content { margin-left: 240px; }
            .main-content.expanded { margin-left: 70px; }
        }

        @media (max-width: 992px) {
            .top-navbar .hamburger { display: flex; }
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
                top: 0;
                height: 100%;
                padding-top: 4rem;
            }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 3.5rem 0.75rem; }
            .sidebar-toggle { display: none; }
        }

        @media (max-width: 768px) {
            .top-navbar { padding: 0.5rem 0.75rem; }
            .top-navbar .logo svg { width: 30px; height: 30px; }
            .top-navbar .user-info { gap: 0.5rem; }
            .top-navbar .user-info span { display: none; }
            .night-toggle { padding: 0.4rem 0.8rem; font-size: 0.8rem; }
            .stats-grid { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.75rem; }
            .users-table { 
                display: block; 
                overflow-x: auto; 
                -webkit-overflow-scrolling: touch; 
            }
            .users-table th, .users-table td { min-width: 120px; }
            .modal-content { max-width: 90%; padding: 1rem; }
        }

        @media (max-width: 576px) {
            .stats-grid { grid-template-columns: 1fr; }
            .stat-card { padding: 0.75rem; }
            .dashboard-header h1 { font-size: 1.2rem; }
            .users-table-section { padding: 0.75rem; }
            .action-btn { padding: 0.3rem 0.6rem; font-size: 0.7rem; margin: 0.1rem; }
            .modal-content { margin: 0 10px; padding: 0.75rem; }
            .sidebar .profile { padding: 0.5rem; }
            .sidebar .profile i { font-size: 1.5rem; }
        }

        @media (max-width: 400px) {
            .top-navbar { padding: 0.5rem; }
            .top-navbar .hamburger { width: 35px; height: 35px; }
            .night-toggle { padding: 0.3rem 0.6rem; font-size: 0.75rem; }
            .sidebar { width: 100%; }
        }

        /* Smooth scroll behavior */
        html { scroll-behavior: smooth; }
    </style>
</head>
<body>
    <!-- Top Navbar -->
    <nav class="top-navbar">
        <div class="logo">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5v-2L12 20 2 15v2z" fill="currentColor"/>
            </svg>
        </div>
        <div class="hamburger" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="user-info">
            <i class="fas fa-user-shield"></i>
            <span>{{ Auth::guard('admin')->user()->name }} (Admin)</span>
            <button class="night-toggle" id="nightToggle">Night Mode</button>
        </div>
    </nav>

    <!-- Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-angle-double-left"></i>
        </div>
        <div class="profile">
            <i class="fas fa-user-shield"></i>
            <h5>{{ Auth::guard('admin')->user()->name }}</h5>
        </div>
        <ul>
            <li class="active"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
            <li><a href="/admin/users"><i class="fas fa-users"></i> <span>Users</span></a></li>
            <li><a href="/admin/deposits"><i class="fas fa-envelope"></i> <span>Transactions</span></a></li>
            <li><a href="/admin/withdrawals"><i class="fas fa-wallet"></i> <span>Withdrawals</span></a></li>
            <li><a href="/admin/profiles"><i class="fas fa-user"></i> <span>Profiles</span></a></li>
            <li><a href="#" onclick="showModal('emailAllModal')"><i class="fas fa-envelope"></i> <span>Email All</span></a></li>
            <li><a href="/updates"><i class="fas fa-bell"></i><span>Announcements</span></a></li>
            <li><a href="/admin/messages"><i class="fas fa-chart-bar"></i> <span>Messages</span></a></li>
            <li><a href="/admin/dailytasks"><i class="fas fa-chart-bar"></i> <span>Daily Tasks</span></a></li>
            <li>
                <a href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <main class="main-content mt-4">
        <div class="container" style="margin-top:2rem;">
            <div class="dashboard-header">
                <h1>Deposits & Withdrawals Management</h1>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card" title="Total number of users with transactions">
                    <i class="fas fa-users"></i>
                    <h3>Total Users</h3>
                    <p>{{ number_format($totalUsers) }}</p>
                </div>
                <div class="stat-card" title="Total amount of all deposits">
                    <i class="fas fa-money-check-alt"></i>
                    <h3>Total Deposits</h3>
                    <p>₦{{ number_format($totalDeposits, 2) }}</p>
                </div>
                <div class="stat-card" title="Total amount of all investments">
                    <i class="fas fa-chart-line"></i>
                    <h3>Total Investments</h3>
                    <p>₦{{ number_format($totalInvestments, 2) }}</p>
                </div>
                <div class="stat-card" title="Total amount of all withdrawals">
                    <i class="fas fa-wallet"></i>
                    <h3>Total Withdrawals</h3>
                    <p>₦{{ number_format($totalWithdrawals, 2) }}</p>
                </div>
            </div>

            <!-- Users Table -->
            <div class="users-table-section">
                <h2>Users with Transactions</h2>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-error">
                        {{ session('error') }}
                    </div>
                @endif
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Deposits</th>
                            <th>Investments</th>
                            <th>Withdrawals</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>₦{{ number_format($user->deposits->sum('amount'), 2) }}</td>
                                <td>₦{{ number_format($user->investments->sum('investment_amount'), 2) }}</td>
                                <td>₦{{ number_format($user->withdrawals->sum('amount'), 2) }}</td>
                                <td>
                                    <span class="status-{{ $user->status }}">{{ ucfirst($user->status) }}</span>
                                </td>
                                <td>
                                    <form action="{{ route('admin.suspend', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to {{ $user->status === 'active' ? 'suspend' : 'reactivate' }} this user?');">
                                        @csrf
                                        <button type="submit" class="action-btn {{ $user->status === 'active' ? 'suspend-btn' : 'reactivate-btn' }}" title="{{ $user->status === 'active' ? 'Suspend this user' : 'Reactivate this user' }}">
                                            <i class="fas fa-ban"></i> {{ $user->status === 'active' ? 'Suspend' : 'Reactivate' }}
                                        </button>
                                    </form>
                                    <button class="action-btn view-btn" onclick="showUserTransactions({{ $user->id }})" title="View user transactions">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No users with transactions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="pagination">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </main>

    <!-- Transactions Modal -->
    <div class="modal" id="transactionsModal" data-user-id="">
        <div class="modal-content">
            <div class="modal-header">
                <span>User Transactions</span>
                <button class="modal-close" onclick="hideModal('transactionsModal')">×</button>
            </div>
            <div class="modal-body">
                <div class="profile-details">
                    <h3 id="transactionUserName"></h3>
                    <p><strong>Email:</strong> <span id="transactionUserEmail"></span></p>
                    <p><strong>Status:</strong> <span id="transactionUserStatus"></span></p>

                    <h4>Deposits</h4>
                    <table class="transaction-table">
                        <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody id="userDeposits"></tbody>
                    </table>

                    <h4>Investments</h4>
                    <table class="transaction-table">
                        <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Daily Earning</th>
                                <th>Duration</th>
                            </tr>
                        </thead>
                        <tbody id="userInvestments"></tbody>
                    </table>

                    <h4>Withdrawals</h4>
                    <table class="transaction-table">
                        <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody id="userWithdrawals"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Deposit Details Modal -->
    <div class="modal" id="depositDetailsModal">
        <div class="modal-content">
            <div class="modal-header">
                <span>Deposit Details</span>
                <button class="modal-close" onclick="hideModal('depositDetailsModal')">×</button>
            </div>
            <div class="modal-body">
                <p><strong>User:</strong> <span id="detailUserName"></span></p>
                <p><strong>Email:</strong> <span id="detailUserEmail"></span></p>
                <p><strong>Amount:</strong> ₦<span id="detailAmount"></span></p>
                <p><strong>Investment Amount:</strong> ₦<span id="detailInvestmentAmount"></span></p>
                <p><strong>Daily Earning:</strong> ₦<span id="detailDailyEarning"></span></p>
                <p><strong>Withdrawal Amount:</strong> ₦<span id="detailWithdrawalAmount"></span></p>
                <p><strong>Status:</strong> <span id="detailStatus"></span></p>
                <p><strong>Duration:</strong> <span id="detailDuration"></span></p>
                <p><strong>Account Number:</strong> <span id="detailAccountNumber"></span></p>
                <p><strong>Bank Name:</strong> <span id="detailBankName"></span></p>
                <p><strong>Request:</strong> <span id="detailRequest"></span></p>
                <p><strong>Packages:</strong> <span id="detailPackages"></span></p>
                <p><strong>Withdrawal Requested At:</strong> <span id="detailWithdrawalRequestedAt"></span></p>
            </div>
        </div>
    </div>

    <!-- Withdrawal Details Modal -->
    <div class="modal" id="withdrawalDetailsModal">
        <div class="modal-content">
            <div class="modal-header">
                <span>Withdrawal Details</span>
                <button class="modal-close" onclick="hideModal('withdrawalDetailsModal')">×</button>
            </div>
            <div class="modal-body">
                <p><strong>User:</strong> <span id="withdrawalUserName"></span></p>
                <p><strong>Email:</strong> <span id="withdrawalUserEmail"></span></p>
                <p><strong>Amount:</strong> ₦<span id="withdrawalAmount"></span></p>
                <p><strong>Account Number:</strong> <span id="withdrawalAccountNumber"></span></p>
                <p><strong>Bank Name:</strong> <span id="withdrawalBankName"></span></p>
                <p><strong>Account Name:</strong> <span id="withdrawalAccountName"></span></p>
                <p><strong>Status:</strong> <span id="withdrawalStatus"></span></p>
                <p><strong>Created At:</strong> <span id="withdrawalCreatedAt"></span></p>
                <p><strong>Updated At:</strong> <span id="withdrawalUpdatedAt"></span></p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>© {{ date('Y') }} Digital Online Products.</p>
            <p>
                <a href="/privacy">Privacy</a> |
                <a href="/terms">Terms</a> |
                <a href="/contact">Contact</a>
            </p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuToggle = document.getElementById('menuToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarBackdrop = document.getElementById('sidebarBackdrop');
            const mainContent = document.querySelector('.main-content');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const nightToggle = document.getElementById('nightToggle');

            menuToggle.addEventListener('click', () => {
                menuToggle.classList.toggle('active');
                sidebar.classList.toggle('active');
                sidebarBackdrop.classList.toggle('active');
                document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : 'auto';
            });

            sidebarBackdrop.addEventListener('click', () => {
                closeSidebar();
            });

            document.addEventListener('click', (e) => {
                if (sidebar.classList.contains('active') && 
                    !sidebar.contains(e.target) && 
                    !menuToggle.contains(e.target)) {
                    closeSidebar();
                }
            });

            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
            });

            nightToggle.addEventListener('click', () => {
                document.body.classList.toggle('night-mode');
                nightToggle.textContent = document.body.classList.contains('night-mode') ? 'Day Mode' : 'Night Mode';
            });

            function closeSidebar() {
                menuToggle.classList.remove('active');
                sidebar.classList.remove('active');
                sidebarBackdrop.classList.remove('active');
                document.body.style.overflow = 'auto';
            }

            let resizeTimer;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    if (window.innerWidth > 992 && sidebar.classList.contains('active')) {
                        closeSidebar();
                    }
                }, 250);
            });

            @if(session('success'))
                Swal.fire({ 
                    icon: 'success', 
                    title: 'Success!', 
                    text: "{{ session('success') }}", 
                    confirmButtonColor: '#F26A00', 
                    timer: 2000 
                });
            @endif
            @if(session('error'))
                Swal.fire({ 
                    icon: 'error', 
                    title: 'Error!', 
                    text: "{{ session('error') }}", 
                    confirmButtonColor: '#F26A00', 
                    timer: 2000 
                });
            @endif
        });

        function showModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function hideModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function showUserTransactions(userId) {
            fetch(`/admin/users/${userId}/profile`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('transactionUserName').textContent = data.name;
                    document.getElementById('transactionUserEmail').textContent = data.email;
                    document.getElementById('transactionUserStatus').textContent = data.status;
                    document.getElementById('transactionsModal').dataset.userId = userId;

                    const depositsTable = document.getElementById('userDeposits');
                    depositsTable.innerHTML = '';
                    if (data.deposits.length > 0) {
                        data.deposits.forEach(deposit => {
                            const row = `<tr>
                                <td>₦${deposit.amount}</td>
                                <td>${deposit.status}</td>
                                <td>
                                    <button class="action-btn toggle-btn" onclick="toggleDepositStatus(${deposit.id}, '${deposit.status}')">
                                        ${deposit.status === 'approved' ? 'Set to Pending' : 'Approve'}
                                    </button>
                                </td>
                                <td>
                                    <button class="action-btn view-btn" onclick="showDepositDetails(${deposit.id})">
                                        <i class="fas fa-info-circle"></i> Details
                                    </button>
                                </td>
                            </tr>`;
                            depositsTable.innerHTML += row;
                        });
                    } else {
                        depositsTable.innerHTML = '<tr><td colspan="4">No deposits found.</td></tr>';
                    }

                    const investmentsTable = document.getElementById('userInvestments');
                    investmentsTable.innerHTML = '';
                    if (data.investments.length > 0) {
                        data.investments.forEach(investment => {
                            const row = `<tr>
                                <td>₦${investment.investment_amount}</td>
                                <td>₦${investment.daily_earning}</td>
                                <td>${investment.duration}</td>
                            </tr>`;
                            investmentsTable.innerHTML += row;
                        });
                    } else {
                        investmentsTable.innerHTML = '<tr><td colspan="3">No investments found.</td></tr>';
                    }

                    const withdrawalsTable = document.getElementById('userWithdrawals');
                    withdrawalsTable.innerHTML = '';
                    if (data.withdrawals.length > 0) {
                        data.withdrawals.forEach(withdrawal => {
                            const row = `<tr>
                                <td>₦${withdrawal.amount}</td>
                                <td>${withdrawal.status}</td>
                                <td>
                                    <button class="action-btn toggle-btn" onclick="toggleWithdrawalStatus(${withdrawal.id}, '${withdrawal.status}')">
                                        ${withdrawal.status === 'approved' ? 'Set to Pending' : 'Approve'}
                                    </button>
                                </td>
                                <td>
                                    <button class="action-btn view-btn" onclick="showWithdrawalDetails(${withdrawal.id})">
                                        <i class="fas fa-info-circle"></i> Details
                                    </button>
                                </td>
                            </tr>`;
                            withdrawalsTable.innerHTML += row;
                        });
                    } else {
                        withdrawalsTable.innerHTML = '<tr><td colspan="4">No withdrawals found.</td></tr>';
                    }

                    showModal('transactionsModal');
                })
                .catch(error => {
                    console.error('Error fetching user transactions:', error);
                    alert('Failed to load user transactions.');
                });
        }

        function toggleDepositStatus(depositId, currentStatus) {
            const newStatus = currentStatus === 'approved' ? 'pending' : 'approved';
            if (confirm(`Are you sure you want to set this deposit to ${newStatus}?`)) {
                fetch(`/admin/deposits/${depositId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Deposit status updated to ${data.status} successfully.`);
                        showUserTransactions(document.querySelector('#transactionsModal').dataset.userId);
                    } else {
                        alert('Failed to update deposit status.');
                    }
                })
                .catch(error => {
                    console.error('Error toggling deposit status:', error);
                    alert('Failed to update deposit status.');
                });
            }
        }

        function toggleWithdrawalStatus(withdrawalId, currentStatus) {
            const newStatus = currentStatus === 'approved' ? 'pending' : 'approved';
            if (confirm(`Are you sure you want to set this withdrawal to ${newStatus}?`)) {
                fetch(`/admin/withdrawals/${withdrawalId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Withdrawal status updated to ${data.status} successfully.`);
                        showUserTransactions(document.querySelector('#transactionsModal').dataset.userId);
                    } else {
                        alert('Failed to update withdrawal status.');
                    }
                })
                .catch(error => {
                    console.error('Error toggling withdrawal status:', error);
                    alert('Failed to update withdrawal status.');
                });
            }
        }

        function showDepositDetails(depositId) {
            fetch(`/admin/deposits/${depositId}/details`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('detailUserName').textContent = data.user_name;
                    document.getElementById('detailUserEmail').textContent = data.user_email;
                    document.getElementById('detailAmount').textContent = data.amount;
                    document.getElementById('detailInvestmentAmount').textContent = data.investment_amount;
                    document.getElementById('detailDailyEarning').textContent = data.daily_earning;
                    document.getElementById('detailWithdrawalAmount').textContent = data.withdrawal_amount;
                    document.getElementById('detailStatus').textContent = data.status;
                    document.getElementById('detailDuration').textContent = data.duration || 'N/A';
                    document.getElementById('detailAccountNumber').textContent = data.account_number || 'N/A';
                    document.getElementById('detailBankName').textContent = data.bank_name || 'N/A';
                    document.getElementById('detailRequest').textContent = data.request || 'N/A';
                    document.getElementById('detailPackages').textContent = data.packages || 'N/A';
                    document.getElementById('detailWithdrawalRequestedAt').textContent = data.withdrawal_requested_at;
                    showModal('depositDetailsModal');
                })
                .catch(error => {
                    console.error('Error fetching deposit details:', error);
                    alert('Failed to load deposit details.');
                });
        }

        function showWithdrawalDetails(withdrawalId) {
            fetch(`/admin/withdrawals/${withdrawalId}/details`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('withdrawalUserName').textContent = data.user_name;
                    document.getElementById('withdrawalUserEmail').textContent = data.user_email;
                    document.getElementById('withdrawalAmount').textContent = data.amount;
                    document.getElementById('withdrawalAccountNumber').textContent = data.account_number;
                    document.getElementById('withdrawalBankName').textContent = data.bank_name;
                    document.getElementById('withdrawalAccountName').textContent = data.account_name;
                    document.getElementById('withdrawalStatus').textContent = data.status;
                    document.getElementById('withdrawalCreatedAt').textContent = data.created_at;
                    document.getElementById('withdrawalUpdatedAt').textContent = data.updated_at;
                    showModal('withdrawalDetailsModal');
                })
                .catch(error => {
                    console.error('Error fetching withdrawal details:', error);
                    alert('Failed to load withdrawal details.');
                });
        }
    </script>
</body>
</html>