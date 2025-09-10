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
            transition: background 0.3s ease, color 0.3s ease;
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
        }
        .top-navbar .logo svg { width: 36px; height: 36px; fill: #FFD700; transition: transform 0.2s ease; }
        .top-navbar .logo:hover svg { transform: scale(1.05); }
        .top-navbar .hamburger { display: none; flex-direction: column; gap: 5px; width: 30px; height: 20px; cursor: pointer; z-index: 1001; }
        .top-navbar .hamburger span { width: 100%; height: 2px; background: #FFD700; border-radius: 3px; transition: all 0.3s ease; }
        .top-navbar .hamburger.active span:nth-child(1) { transform: rotate(45deg) translate(6px, 6px); }
        .top-navbar .hamburger.active span:nth-child(2) { opacity: 0; }
        .top-navbar .hamburger.active span:nth-child(3) { transform: rotate(-45deg) translate(6px, -6px); }
        .top-navbar .user-info { display: flex; align-items: center; gap: 0.75rem; }
        .top-navbar .user-info i { font-size: 1.5rem; color: #FFD700; }
        .top-navbar .user-info span { color: #FFD700; font-weight: 500; font-size: 0.95rem; }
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
        .night-toggle:hover { transform: scale(1.03); box-shadow: 0 4px 12px rgba(242, 106, 0, 0.3); }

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
            transition: transform 0.3s ease, width 0.3s ease;
            z-index: 900;
            overflow-y: auto;
        }
        body.night-mode .sidebar { background: #374151; }
        .sidebar.collapsed { width: 70px; padding: 1rem 0.5rem; }
        .sidebar.collapsed .profile, .sidebar.collapsed ul li a span { display: none; }
        .sidebar.collapsed ul li a { padding: 0.75rem; justify-content: center; }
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
        .sidebar-backdrop.active { display: block; opacity: 1; }
        .sidebar .profile {
            text-align: center;
            margin-bottom: 1.25rem;
            padding: 0.75rem;
            background: var(--primary-gradient);
            border-radius: 12px;
            color: #fff;
            box-shadow: 0 3px 10px rgba(242, 106, 0, 0.2);
        }
        .sidebar .profile i { font-size: 2rem; margin-bottom: 0.5rem; }
        .sidebar .profile h5 { font-size: 1rem; font-weight: 600; margin: 0.25rem 0; }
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
        .sidebar ul li a:hover, .sidebar ul li.active a {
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
        .sidebar-toggle i { font-size: 1.2rem; transition: transform 0.3s ease; }
        .sidebar.collapsed .sidebar-toggle i { transform: rotate(180deg); }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 4rem 1rem 2rem;
            min-height: calc(100vh - 3.5rem);
            transition: margin-left 0.3s ease;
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
        body.night-mode .dashboard-header h1 { background: linear-gradient(90deg, #FFD700, #F26A00); }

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
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15); }
        .stat-card i { position: absolute; top: 8px; right: 8px; font-size: 1.5rem; color: #F26A00; }
        .stat-card h3 { font-size: 0.95rem; font-weight: 600; color: var(--text-dark); margin-bottom: 0.5rem; }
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
        .users-table th, .users-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #E5E7EB;
        }
        body.night-mode .users-table th, body.night-mode .users-table td { border-bottom: 1px solid #4B5563; }
        .users-table th {
            background: var(--bg-light);
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.85rem;
        }
        body.night-mode .users-table th { background: #2D3748; color: #E5E7EB; }
        .users-table td { font-size: 0.85rem; color: var(--text-muted); }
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
        .action-btn i { font-size: 0.75rem; }

        /* Chart Section */
        .chart-section {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: var(--shadow-light);
            margin-bottom: 1.5rem;
            transition: height 0.3s ease;
        }
        body.night-mode .chart-section { background: #374151; }
        .chart-section.collapsed { height: 50px; overflow: hidden; }
        .chart-section h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        body.night-mode .chart-section h2 { color: #E5E7EB; }
        .chart-section h2 i { font-size: 0.9rem; transition: transform 0.2s ease; }
        .chart-section.collapsed h2 i { transform: rotate(180deg); }
        .chart-container {
            height: 300px;
            padding: 0.5rem;
            background: linear-gradient(145deg, #F9FAFB, #E5E7EB);
            border-radius: 10px;
            box-shadow: inset 0 1px 4px rgba(0, 0, 0, 0.05);
        }
        body.night-mode .chart-container { background: linear-gradient(145deg, #2D3748, #4B5563); }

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
        .modal-body p { margin: 0.5rem 0; font-size: 0.85rem; color: var(--text-dark); }
        body.night-mode .modal-body p { color: #D1D5DB; }
        .modal-body img { max-width: 100%; border-radius: 6px; margin-top: 0.5rem; box-shadow: var(--shadow-light); }
        .modal-body form textarea, .modal-body form input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #D1D5DB;
            border-radius: 6px;
            margin-top: 0.5rem;
            font-size: 0.85rem;
        }
        .modal-body form textarea { resize: vertical; min-height: 80px; }

        /* Footer */
        .footer {
            background: linear-gradient(90deg, #1F2937, #374151);
            color: #FFD700;
            padding: 1.25rem;
            text-align: center;
            box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.15);
        }
        body.night-mode .footer { background: linear-gradient(90deg, #374151, #4B5563); }
        .footer p { font-size: 0.85rem; margin-bottom: 0.25rem; }
        .footer a { color: #F26A00; text-decoration: none; margin: 0 0.5rem; font-weight: 500; transition: color 0.2s ease; }
        .footer a:hover { color: #FFD700; }

        /* Preloader */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(145deg, #F1F5F9, #E2E8F0);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 1;
            transition: opacity 0.4s ease;
        }
        .preloader.hidden { opacity: 0; pointer-events: none; }
        .loader { display: flex; flex-direction: column; align-items: center; gap: 0.5rem; }
        .loader-icon { animation: spin 1s linear infinite; width: 36px; height: 36px; }
        .spinner { stroke: #F26A00; stroke-width: 2; }
        .loader-text { font-size: 0.9rem; font-weight: 500; color: #F26A00; }
        body.night-mode .preloader { background: linear-gradient(145deg, #1F2937, #374151); }
        body.night-mode .loader-text { color: #FF8C00; }
        body.night-mode .spinner { stroke: #FF8C00; }

        /* Animations */
        @keyframes fadeIn { 0% { opacity: 0; transform: translateY(10px); } 100% { opacity: 1; transform: translateY(0); } }
        @keyframes slideIn { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        @keyframes spin { 100% { transform: rotate(360deg); } }

        /* Responsive Adjustments */
        @media (max-width: 1200px) {
            .main-content { padding: 4rem 1rem; }
            .stats-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
            .sidebar { width: 240px; }
            .main-content { margin-left: 240px; }
            .main-content.expanded { margin-left: 70px; }
            .chart-container { height: 280px; }
        }
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); width: 260px; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 3.5rem 0.75rem; }
            .top-navbar .hamburger { display: flex; }
            .sidebar-toggle { display: none; }
        }
        @media (max-width: 768px) {
            .top-navbar { padding: 0.6rem 0.75rem; }
            .top-navbar .user-info span { font-size: 0.9rem; }
            .night-toggle { padding: 0.4rem 0.9rem; font-size: 0.85rem; }
            .dashboard-header h1 { font-size: 1.5rem; }
            .stats-grid { grid-template-columns: 1fr; gap: 0.75rem; }
            .stat-card { padding: 0.75rem; }
            .stat-card h3 { font-size: 0.9rem; }
            .stat-card p { font-size: 1.1rem; }
            .stat-card i { font-size: 1.25rem; }
            .users-table-section { padding: 1rem; }
            .users-table-section h2 { font-size: 1.1rem; }
            .users-table { display: block; overflow-x: auto; white-space: nowrap; }
            .chart-section { padding: 1rem; }
            .chart-container { height: 240px; }
            .modal-content { max-width: 90%; padding: 1rem; }
        }
        @media (max-width: 576px) {
            .top-navbar .logo svg { width: 32px; height: 32px; }
            .top-navbar .user-info i { font-size: 1.25rem; }
            .sidebar { padding: 0.75rem; }
            .sidebar .profile { padding: 0.5rem; }
            .sidebar .profile i { font-size: 1.5rem; }
            .main-content { padding: 3rem 0.5rem; }
            .dashboard-header h1 { font-size: 1.25rem; }
            .action-btn { padding: 0.3rem 0.6rem; font-size: 0.7rem; }
            .footer { padding: 1rem; font-size: 0.8rem; }
            .loader-icon { width: 32px; height: 32px; }
            .loader-text { font-size: 0.85rem; }
        }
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
       <li><a href="/admin/deposits" onclick="showModal('emailAllModal')" class="tooltip" data-tooltip="Transactions"><i class="fas fa-envelope"></i> <span>Transactions</span></a></li>
            <li><a href="/admin/withdrawals"><i class="fas fa-wallet"></i> <span>Withdrawals</span></a></li>
            <li><a href="/admin/profiles"><i class="fas fa-user"></i> <span>Profiles</span></a></li>
            <li><a href="" onclick="showModal('emailAllModal')"><i class="fas fa-envelope"></i> <span>Email All</span></a></li>
            <li><a href="/updates"><i class="fas fa-bell"></i><span class="menu-title">Announcements</span></a></li>
            <li><a href="/admin/messages"><i class="fas fa-chart-bar"></i> <span>Reports</span></a></li>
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
    <div class="main-content" id="mainContent">
        <div class="dashboard-header" style="margin-top:3rem;">
            <h1>Daily Tasks</h1>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 fade-in rounded-r-lg" role="alert">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3>Total Users with Tasks</h3>
                <p>{{ $totalUsers }}</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-tasks"></i>
                <h3>Total Task Submissions</h3>
                <p>{{ $totalTasks }}</p>
            </div>
        </div>

        <!-- Tasks Table -->
        <div class="users-table-section">
            <h2>Users & Daily Task Submissions</h2>
            <div class="overflow-x-auto">
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Task Screenshot</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            @foreach ($user->dailyTaskSubmissions as $task)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if ($task->screenshot_path)
                                            <button onclick="showScreenshot('{{ asset('storage/' . $task->screenshot_path) }}')" class="action-btn view-btn">
                                                <i class="fas fa-image"></i> View
                                            </button>
                                        @else
                                            <span class="text-gray-400">N/A</span>
                                        @endif
                                    </td>
                                    <td class="capitalize">{{ $task->status }}</td>
                                    <td>
                                        <button onclick="updateTaskStatus('{{ $task->id }}', 'approved')" class="action-btn approve-btn">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                        <button onclick="updateTaskStatus('{{ $task->id }}', 'rejected')" class="action-btn unapprove-btn">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            @if ($user->dailyTaskSubmissions->isEmpty())
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-gray-500">No tasks submitted by {{ $user->name }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination" style="margin-top: 1.5rem; display: flex; justify-content: center; gap: 0.5rem;">
                {{ $users->links() }}
            </div>
        </div>

        <!-- Screenshot Modal -->
        <div id="screenshotModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Task Screenshot</span>
                    <button class="modal-close" onclick="hideModal('screenshotModal')">×</button>
                </div>
                <div class="modal-body">
                    <img id="screenshotImage" src="" alt="Task Screenshot" class="w-full h-auto">
                </div>
            </div>
        </div>
    </div>


<!-- JavaScript Section -->
@section('scripts')
    <script>
        function showScreenshot(url) {
            document.getElementById('screenshotImage').src = url;
            showModal('screenshotModal');
        }

        function updateTaskStatus(taskId, status) {
            Swal.fire({
                title: `Are you sure?`,
                text: `You are about to ${status} this task submission.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F26A00',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Yes, proceed!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/admin/tasks/${taskId}/status`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ status: status })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Success!', data.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error!', data.message, 'error');
                        }
                    })
                    .catch(() => Swal.fire('Error!', 'Something went wrong.', 'error'));
                }
            });
        }
    </script>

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
            const preloader = document.getElementById('preloader');
            window.addEventListener('load', () => {
                setTimeout(() => preloader.classList.add('hidden'), 800);
            });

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
                mainContent.classList.toggle('full');
            });

            sidebarBackdrop.addEventListener('click', () => {
                menuToggle.classList.remove('active');
                sidebar.classList.remove('active');
                sidebarBackdrop.classList.remove('active');
                mainContent.classList.remove('full');
            });

            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
                if (!sidebar.classList.contains('collapsed')) mainContent.classList.remove('full');
            });

            nightToggle.addEventListener('click', () => {
                document.body.classList.toggle('night-mode');
                nightToggle.textContent = document.body.classList.contains('night-mode') ? 'Day Mode' : 'Night Mode';
            });

            @if(session('success'))
                Swal.fire({ icon: 'success', title: 'Success!', text: "{{ session('success') }}", confirmButtonColor: '#F26A00', timer: 2000 });
            @endif
            @if(session('error'))
                Swal.fire({ icon: 'error', title: 'Error!', text: "{{ session('error') }}", confirmButtonColor: '#F26A00', timer: 2000 });
            @endif

         
        });

        function showModal(modalId) { document.getElementById(modalId).style.display = 'flex'; }
        function hideModal(modalId) { document.getElementById(modalId).style.display = 'none'; }
        function toggleChartSection() { document.getElementById('chartSection').classList.toggle('collapsed'); }

        function showEmailModal(userId, name, email) {
            document.getElementById('emailUserName').textContent = name;
            document.getElementById('emailUserEmail').textContent = email;
            document.getElementById('emailForm').action = '{{ route("admin.email") }}/' + userId;
            showModal('emailModal');
        }

     
    </script>
</body>