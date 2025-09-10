<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Digital Online Products</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <style>
        /* Root Variables */
        :root {
            --primary: #F26A00; /* Brand Orange */
            --secondary: #551A8A; /* Brand Purple */
            --light: #F9FAFB; /* Light Background */
            --dark: #2D1B4E; /* Darker Purple for contrast */
            --gray: #6B7280; /* Neutral Gray */
            --shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Global Styles */
        *, *:before, *:after { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light);
            color: var(--dark);
            line-height: 1.6;
            font-size: 14px;
            transition: background 0.3s ease, color 0.3s ease;
        }
        body.night-mode {
            background: var(--dark);
            color: #E5E7EB;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Top Navbar */
        .top-navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: #fff;
            padding: 0.75rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            z-index: 1000;
        }
        body.night-mode .top-navbar { background: var(--secondary); }
        .top-navbar .logo svg { width: 40px; height: 40px; fill: var(--primary); transition: transform 0.3s ease; }
        .top-navbar .logo:hover svg { transform: scale(1.05); }
        .top-navbar .hamburger { display: none; flex-direction: column; gap: 4px; cursor: pointer; }
        .top-navbar .hamburger span { width: 28px; height: 3px; background: var(--dark); border-radius: 2px; transition: all 0.3s ease; }
        body.night-mode .top-navbar .hamburger span { background: #fff; }
        .top-navbar .hamburger.active span:nth-child(1) { transform: rotate(45deg) translate(6px, 6px); }
        .top-navbar .hamburger.active span:nth-child(2) { opacity: 0; }
        .top-navbar .hamburger.active span:nth-child(3) { transform: rotate(-45deg) translate(6px, -6px); }
        .top-navbar .user-info { display: flex; align-items: center; gap: 1rem; }
        .top-navbar .user-info svg { width: 24px; height: 24px; fill: var(--primary); }
        .top-navbar .user-info span { font-weight: 500; font-size: 0.95rem; }
        .night-toggle {
            background: var(--secondary);
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        .night-toggle:hover { background: #3E1366; transform: scale(1.03); }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100%;
            background: #fff;
            padding: 4.5rem 1rem 1rem;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, width 0.3s ease;
            z-index: 900;
            overflow-y: auto;
        }
        body.night-mode .sidebar { background: var(--secondary); }
        .sidebar.collapsed { width: 70px; padding: 4.5rem 0.5rem 1rem; }
        .sidebar.collapsed .logo svg { width: 40px; height: 40px; }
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
        .sidebar .logo { text-align: center; margin-bottom: 1.5rem; }
        .sidebar .logo svg { width: 60px; height: 60px; fill: var(--primary); }
        .sidebar .profile {
            text-align: center;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #fff;
            border-radius: 10px;
            box-shadow: var(--shadow);
        }
        body.night-mode .sidebar .profile { background: #3E1366; }
        .sidebar .profile svg { width: 40px; height: 40px; fill: var(--primary); margin-bottom: 0.5rem; }
        .sidebar .profile h5 { font-size: 1rem; font-weight: 600; margin: 0.25rem 0; }
        .sidebar .profile p { font-size: 0.85rem; color: var(--gray); display: flex; align-items: center; justify-content: center; gap: 0.3rem; }
        .sidebar .profile p svg { width: 10px; height: 10px; fill: var(--primary); }
        .sidebar ul { list-style: none; padding-bottom: 2rem; }
        .sidebar ul li { margin-bottom: 0.5rem; }
        .sidebar ul li a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: var(--dark);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        body.night-mode .sidebar ul li a { color: #E5E7EB; }
        .sidebar ul li a:hover, .sidebar ul li.active a {
            background: var(--primary);
            color: #fff;
        }
        .sidebar ul li a i { font-size: 1.1rem; width: 20px; }
        .sidebar-toggle {
            display: flex;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: var(--primary);
            color: #fff;
            border-radius: 50%;
            cursor: pointer;
            margin: 0 auto 1rem;
            transition: transform 0.3s ease;
        }
        .sidebar-toggle:hover { transform: scale(1.05); }
        .sidebar-toggle i { font-size: 1.2rem; transition: transform 0.3s ease; }
        .sidebar.collapsed .sidebar-toggle i { transform: rotate(180deg); }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 4rem 1rem 2rem;
            min-height: calc(100vh - 60px);
            transition: margin-left 0.3s ease;
        }
        .main-content.full { margin-left: 0; }
        .main-content.expanded { margin-left: 70px; }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .dashboard-header h1 {
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 700;
            color: var(--secondary);
        }
        body.night-mode .dashboard-header h1 { color: #fff; }
        .dashboard-header .balance {
            background: var(--primary);
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 1rem;
            transition: transform 0.3s ease;
        }
        .dashboard-header .balance:hover { transform: scale(1.03); }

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
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
        }
        body.night-mode .stat-card { background: #3E1366; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h3 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        body.night-mode .stat-card h3 { color: #E5E7EB; }
        .stat-card p {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
        }
        body.night-mode .stat-card p { color: #fff; }

        /* Referral Section */
        .referral-section {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            color: #fff;
            text-align: center;
            box-shadow: var(--shadow);
        }
        .referral-section h2 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }
        .referral-section input {
            width: 100%;
            max-width: 320px;
            margin: 0 auto 0.75rem;
            padding: 0.5rem;
            border: 1px solid #E5E7EB;
            border-radius: 6px;
            font-size: 0.85rem;
            text-align: center;
            transition: border-color 0.3s ease;
        }
        body.night-mode .referral-section input { border-color: #6B7280; background: #2D1B4E; color: #E5E7EB; }
        .referral-section input:focus { border-color: var(--primary); outline: none; }
        .referral-section .btn-group {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.5rem;
        }
        .referral-section .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.5rem 1rem;
            background: #fff;
            color: var(--dark);
            border-radius: 8px;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        body.night-mode .referral-section .btn { background: #3E1366; color: #E5E7EB; }
        .referral-section .btn:hover {
            background: var(--primary);
            color: #fff;
            transform: scale(1.03);
        }
        .referral-section .btn svg { width: 14px; height: 14px; fill: currentColor; }

        /* Chart Section */
        .chart-section {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 1.5rem;
        }
        body.night-mode .chart-section { background: #3E1366; }
        .chart-section h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }
        body.night-mode .chart-section h2 { color: #E5E7EB; }
        .chart-section h2 i { font-size: 0.9rem; transition: transform 0.3s ease; }
        .chart-section.collapsed h2 i { transform: rotate(180deg); }
        .chart-section.collapsed .chart-container { display: none; }
        .chart-container { height: 300px; }

        /* Footer */
        .footer {
            background: var(--secondary);
            color: #fff;
            padding: 1.5rem;
            text-align: center;
        }
        body.night-mode .footer { background: #2D1B4E; }
        .footer p { font-size: 0.9rem; margin-bottom: 0.5rem; }
        .footer a { color: var(--primary); text-decoration: none; margin: 0 0.75rem; font-weight: 500; transition: color 0.3s ease; }
        .footer a:hover { color: #fff; }

        /* Preloader */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--light);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.4s ease;
        }
        body.night-mode .preloader { background: var(--dark); }
        .preloader.hidden { opacity: 0; pointer-events: none; }
        .loader { display: flex; flex-direction: column; align-items: center; gap: 0.5rem; }
        .loader-icon { width: 36px; height: 36px; animation: spin 1s linear infinite; }
        .loader-text { font-size: 0.9rem; font-weight: 500; color: var(--primary); }
        body.night-mode .loader-text { color: #fff; }

        /* Animations */
        @keyframes spin { 100% { transform: rotate(360deg); } }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 3.5rem 0.75rem; }
            .top-navbar .hamburger { display: flex; }
            .sidebar-toggle { display: none; }
        }
        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: 1fr; }
            .dashboard-header h1 { font-size: 1.5rem; }
            .dashboard-header .balance { font-size: 0.9rem; }
            .referral-section .btn-group { flex-direction: column; }
            .chart-container { height: 240px; }
        }
        @media (max-width: 576px) {
            .top-navbar .logo svg { width: 32px; height: 32px; }
            .top-navbar .user-info span { font-size: 0.9rem; }
            .night-toggle { padding: 0.4rem 0.8rem; font-size: 0.85rem; }
            .sidebar .logo svg { width: 50px; height: 50px; }
            .stat-card p { font-size: 1.1rem; }
            .referral-section input { max-width: 100%; }
        }
        
        .responsive-logo {
    width: 100px;
    height: 50px;
}

@media (max-width: 768px) {
    .responsive-logo {
        height: 50px;
    }
}

    </style>
</head>
<body>
    <div class="preloader" id="preloader">
        <div class="loader">
            <svg class="loader-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <circle cx="12" cy="12" r="10" fill="none" stroke="var(--primary)" stroke-width="2" stroke-dasharray="31.4 31.4" transform="rotate(-90 12 12)" style="animation: spin 1.5s linear infinite;" />
            </svg>
            <span class="loader-text">Loading...</span>
        </div>
    </div>

    <!-- Top Navbar -->
    <nav class="top-navbar">
   <div class="logo">
    <a href="/">
        <img src="https://i.imgur.com/3tXglbc.png" alt="Logo" class="responsive-logo">
    </a>
</div>

</div>

        <div class="hamburger" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="user-info">
          
            <span>{{ auth()->user()->name }}</span>
            <button class="night-toggle" id="nightToggle">Night</button>
        </div>
    </nav>

    <!-- Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar" style="margin-top:2rem;;">
       
        <div class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-angle-double-left"></i>
        </div>
        
        <ul>
            <li class="active"><a href="/home"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
            <li><a href="/instapadi/profile"><i class="fas fa-user"></i> <span>Profile</span></a></li>
                        <li><a href="/deposit"><i class="fas fa-donate"></i> <span>Add Funds</span></a></li>
            <li><a href="/advertise"><i class="fas fa-box"></i> <span>Product Sale</span></a></li>
            <li><a href="/wallets"><i class="fas fa-wallet"></i> <span>Wallets</span></a></li>
            <li><a href="/withdraw"><i class="fas fa-money-check-alt"></i> <span>Withdrawal</span></a></li>
                    <li><a href="/user/roi"><i class="fas fa-box"></i> <span>User ROI</span></a></li>

            <li><a href="/instapadi/tasks"><i class="fas fa-tasks"></i> <span>Daily Tasks</span></a></li>
            <li><a href="/affiliates"><i class="fas fa-users"></i> <span>Affiliates</span></a></li>
            <li><a href="/advert/place"><i class="fas fa-ad"></i> <span>Advertise</span></a></li>
            <li><a href="/announcement"><i class="fas fa-bullhorn"></i> <span>Latest News</span></a></li>
            <li><a href="/agents"><i class="fas fa-user-tie"></i> <span>Agents</span></a></li>
            
            <li>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
            </li>
        </ul>
    </div>
    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>© {{ date('Y') }} Digital Online Products.</p>
            <p>
                <a href="/privacy/digital">Privacy</a> |
                <a href="/terms/digital">Terms</a> |
                <a href="/contact/digital">Contact</a>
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
            const mainContent = document.getElementById('mainContent');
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
                nightToggle.textContent = document.body.classList.contains('night-mode') ? 'Day' : 'Night';
            });

            @if(session('success'))
                Swal.fire({ icon: 'success', title: 'Success!', text: "{{ session('success') }}", confirmButtonColor: '#F26A00', timer: 2000 });
            @endif
            @if(session('error'))
                Swal.fire({ icon: 'error', title: 'Error!', text: "{{ session('error') }}", confirmButtonColor: '#F26A00', timer: 2000 });
            @endif
        });

        function copyReferralLink() {
            const referralLink = document.getElementById('referralLink');
            referralLink.select();
            navigator.clipboard.writeText(referralLink.value).then(() => {
                Swal.fire({ icon: 'success', title: 'Copied!', text: 'Referral link copied.', timer: 1500, showConfirmButton: false, confirmButtonColor: '#F26A00' });
            }).catch(() => {
                Swal.fire({ icon: 'error', title: 'Oops!', text: 'Failed to copy.', confirmButtonColor: '#F26A00' });
            });
        }

        function toggleChartSection() {
            document.getElementById('chartSection').classList.toggle('collapsed');
        }
    </script>
</body>
</html>