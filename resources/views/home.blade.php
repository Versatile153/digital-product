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
<main class="main-content" id="mainContent" style="margin-top:2rem;">
    <div class="container">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="welcome-section">
                <h1>Welcome, {{ auth()->user()->name }}!</h1>
                <p class="welcome-subtitle">Let’s grow your earnings today!</p>
            </div>
            <div class="balance-wrapper">
                <span class="balance">₦{{ number_format(App\Models\Investment::where('user_id', auth()->id())->where('status', 'active')->sum('total'), 2) }}</span>
                <span class="balance-label">Withdrawable Balance</span>
                <div class="quick-actions">
                    <button class="quick-actions-btn"><i class="fas fa-ellipsis-h"></i> Quick Actions</button>
                    <div class="quick-actions-dropdown">
                        <a href="/withdraw"><i class="fas fa-money-check-alt"></i> Withdraw Funds</a>
                        <a href="/deposit"><i class="fas fa-donate"></i> Add Funds</a>
                        <a href="/advertise"><i class="fas fa-box"></i> Advertise Now</a>
                    </div>
                </div>
            </div>
        </div>
   <div class="announcement-container" role="marquee" aria-live="polite">
    <div class="announcement">
        @if($firstAnnouncement)
            <div class="announcement-details">
                <div class="announcement-field">
                    <span class="label">Title:</span>
                    <span class="value">{{ $firstAnnouncement->announcement_title }}</span>
                </div>
                <div class="announcement-field">
                    <span class="label">Type:</span>
                    <span class="value">{{ $firstAnnouncement->announcement_type }}</span>
                </div>
                <div class="announcement-field">
                    <span class="label">Details:</span>
                    <span class="value">{{ $firstAnnouncement->details }}</span>
                    <br>
                </div>
                <div class="announcement-field">
                    <span class="label">Contact:</span>
                    <span class="value">{{ $firstAnnouncement->contact_info }}</span>
                </div>
                <button class="pause-btn" aria-label="Pause announcement scroll">⏸️</button>
            </div>
        @else
            <div class="announcement-details">
                <p class="no-announcement">No announcement available at the moment.</p>
            </div>
        @endif
    </div>
</div>
<style>
    :root {
    --primary: #F98D1D;
    --secondary: #F38347;
    --accent: #F26A00;
    --light-bg: #F9FAFB;
    --text: #333;
    --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    --border: #EDE9FE;
    --hover-bg: rgba(85, 26, 138, 0.1); /* Subtle hover effect */
}

.announcement-container {
    overflow: hidden;
    width: 100%;
    margin-bottom: 25px;
    background: var(--light-bg);
    border-radius: 10px;
    box-shadow: var(--shadow);
    padding: 10px 0;
    position: relative;
    isolation: isolate; /* Improves layering for overlays */
}

.announcement {
    display: inline-flex;
    align-items: center;
    padding: 15px 25px;
    background: white;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 16px;
    color: var(--text);
    white-space: nowrap;
    animation: scroll-announcement 20s linear infinite;
    transition: background-color 0.3s ease;
}

.announcement-container:hover .announcement {
    animation-play-state: paused;
    background-color: var(--hover-bg); /* Subtle hover feedback */
}

.announcement-details {
    display: flex;
    align-items: center;
    gap: 30px;
    flex-wrap: nowrap;
}

.announcement-field {
    display: flex;
    flex-direction: column;
    min-width: 200px;
}

.label {
    font-weight: 700;
    color: var(--primary);
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.value {
    font-size: 15px;
    color: #555;
    line-height: 1.4;
    word-wrap: break-word;
    max-width: 300px; /* Prevents overflow */
}

.no-announcement {
    font-size: 16px;
    color: #777;
    font-style: italic;
    padding: 0 20px;
}

/* Pause Button */
.pause-btn {
    background: var(--secondary);
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.pause-btn:hover {
    background: var(--accent);
}

/* Animation */
@keyframes scroll-announcement {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
}

/* Gradient Overlay */
.announcement-container::before,
.announcement-container::after {
    content: '';
    position: absolute;
    top: 0;
    width: 50px;
    height: 100%;
    z-index: 1;
    pointer-events: none;
}

.announcement-container::before {
    left: 0;
    background: linear-gradient(to right, var(--light-bg), transparent);
}

.announcement-container::after {
    right: 0;
    background: linear-gradient(to left, var(--light-bg), transparent);
}

/* Responsive Design */
@media (max-width: 768px) {
    .announcement {
        font-size: 14px;
        padding: 12px 20px;
    }
    .announcement-field {
        min-width: 150px;
    }
    .label { font-size: 12px; }
    .value { font-size: 13px; }
    .no-announcement { font-size: 14px; }
    .pause-btn { width: 25px; height: 25px; font-size: 14px; }
}

@media (max-width: 480px) {
    .announcement-details {
        gap: 15px;
    }
    .announcement-field {
        min-width: 120px;
    }
}

/* Accessibility */
.announcement:focus {
    outline: 2px solid var(--primary);
    outline-offset: 2px;
}
</style>
<script>
    document.querySelector('.pause-btn')?.addEventListener('click', (e) => {
    const announcement = e.target.closest('.announcement');
    const isPaused = announcement.style.animationPlayState === 'paused';
    announcement.style.animationPlayState = isPaused ? 'running' : 'paused';
    e.target.textContent = isPaused ? '⏸️' : '▶️';
});
</script>
 
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card" data-tooltip="Total funds deposited and approved">
                <div class="stat-icon"><i class="fas fa-wallet"></i></div>
                <div class="stat-content">
                    <h3>Total Funds</h3>
                    <p>₦{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->where('status', 'approved')->sum('amount'), 2) }}</p>
                </div>
            </div>
            <div class="stat-card" data-tooltip="Amount available for withdrawal">
                <div class="stat-icon"><i class="fas fa-money-check-alt"></i></div>
                <div class="stat-content">
                    <h3>Withdrawable</h3>
                    <p>₦{{ number_format(App\Models\Investment::where('user_id', auth()->id())->where('status', 'active')->sum('total'), 2) }}</p>
                </div>
            </div>
            <div class="stat-card" data-tooltip="Number of users you’ve referred">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-content">
                    <h3>Affiliates</h3>
                    <p>0</p>
                </div>
            </div>
            <div class="stat-card" data-tooltip="Your current account status">
                <div class="stat-icon"><i class="fas fa-user-check"></i></div>
                <div class="stat-content">
                    <h3>Status</h3>
                    <p class="status-badge">New</p>
                </div>
            </div>
        </div>

        <!-- Referral Section -->
        <div class="referral-section">
            <h2>Refer & Earn More</h2>
            <p class="referral-subtitle">Invite friends and earn a bonus for each signup!</p>
            <div class="referral-progress">
                <div class="progress-bar" style="width: 30%;"></div>
                <span class="progress-text">3/10 Referrals</span>
            </div>
            <div class="referral-link-wrapper">
                <input type="text" id="referralLink" value="{{ url('/register?ref=' . auth()->user()->referral_code) }}" readonly>
                <button class="qr-btn" onclick="showQRCode()"><i class="fas fa-qrcode"></i></button>
            </div>
            <div class="qr-code" id="qrCode" style="display: none;">
                <img id="qrImage" alt="Referral QR Code">
            </div>
            <div class="btn-group">
                <button class="btn" onclick="copyReferralLink()">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 1H4a2 2 0 0 0-2 2v14h2V3h12V1zm3 4H8a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm0 16H8V7h11v14z" fill="currentColor"/>
                    </svg>
                    Copy Link
                </button>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/register?ref=' . auth()->user()->referral_code)) }}" target="_blank" class="btn">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" fill="currentColor"/>
                    </svg>
                    Share on FB
                </a>
                <a href="https://twitter.com/intent/tweet?text=Join%20us:%20{{ urlencode(url('/register?ref=' . auth()->user()->referral_code)) }}" target="_blank" class="btn">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z" fill="currentColor"/>
                    </svg>
                    Tweet
                </a>
                <a href="https://api.whatsapp.com/send?text=Join%20us:%20{{ urlencode(url('/register?ref=' . auth()->user()->referral_code)) }}" target="_blank" class="btn">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.812-1.48-1.428-1.652-1.725-.172-.297-.028-.514.13-.792.14-.252.625-1.427.823-1.925.198-.497.049-.744-.247-.792-.297-.049-1.733-.198-2.03-.347-.297-.149-.668-.694-.94-.842-.272-.15-.471-.346-.67-.346h-.792c-.297 0-.792.397-.94.645-.148.248-1.133 1.133-1.133 2.764s1.183 3.213 1.332 3.411c.148.199 2.077 3.312 5.037 4.644 2.96 1.332 2.96.842 3.509.645.55-.198 1.777-.743 2.074-.892.297-.148.495-.099.743-.347.248-.248.272-.644.173-.892zM12 1.5C6.48 1.5 2 5.98 2 11.5c0 1.78.465 3.462 1.27 4.92L2 22l5.58-1.27A9.96 9.96 0 0 0 12 21.5c5.52 0 10-4.48 10-10S17.52 1.5 12 1.5z" fill="currentColor"/>
                    </svg>
                    WhatsApp
                </a>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="chart-section" id="chartSection">
            <div class="chart-header">
                <h2 onclick="toggleChartSection()">Your Earnings Overview <i class="fas fa-chevron-down"></i></h2>
                <div class="chart-filters">
                    <button class="filter-btn" data-period="week">Week</button>
                    <button class="filter-btn active" data-period="month">Month</button>
                    <button class="filter-btn" data-period="year">Year</button>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="earningsChart"></canvas>
            </div>
        </div>
    </div>
</main>

<!-- Updated Styles for Main Section -->
<style>
    /* Dashboard Header */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
        background: linear-gradient(135deg, #1A3C34 0%, #FA8000 20%, transparent 100%);
        border-radius: 12px;
        padding: 1.5rem;
        color: #FFFFFF;
        margin-bottom: 2rem;
    }
    body.night-mode .dashboard-header {
        border-bottom-color: rgba(255, 255, 255, 0.1);
        background: linear-gradient(135deg, #1A3C34 0%, #FA8000 20%, #2D1B4E 100%);
    }
    .welcome-section h1 {
        font-size: clamp(1.5rem, 3vw, 2.2rem);
        font-weight: 700;
        color: #FFFFFF;
    }
    .welcome-subtitle {
        font-size: 0.95rem;
        opacity: 0.9;
        margin-top: 0.25rem;
    }
    .balance-wrapper {
        text-align: right;
        position: relative;
    }
    .balance {
        display: inline-block;
        background: #FFFFFF;
        color: #1A3C34; /* Brand color: Dark Green */
        padding: 0.6rem 1.2rem;
        border-radius: 20px;
        font-size: 1.1rem;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    .balance:hover {
        transform: scale(1.05);
    }
    .balance-label {
        display: block;
        font-size: 0.85rem;
        color: #FFFFFF;
        margin-top: 0.25rem;
        opacity: 0.8;
    }
    .quick-actions {
        margin-top: 0.5rem;
        position: relative;
    }
    .quick-actions-btn {
        background: #FA8000; /* Brand color: Orange */
        color: #FFFFFF;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: background 0.3s ease;
    }
    .quick-actions-btn:hover {
        background: #E55F00;
    }
    .quick-actions-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        background: #FFFFFF;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        display: none;
        flex-direction: column;
        width: 200px;
        z-index: 10;
    }
    body.night-mode .quick-actions-dropdown {
        background: #3E1366;
    }
    .quick-actions-dropdown.active {
        display: flex;
    }
    .quick-actions-dropdown a {
        padding: 0.75rem 1rem;
        color: #1A3C34; /* Brand color: Dark Green */
        text-decoration: none;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: background 0.3s ease;
    }
    body.night-mode .quick-actions-dropdown a {
        color: #E5E7EB;
    }
    .quick-actions-dropdown a:hover {
        background: #FA8000; /* Brand color: Orange */
        color: #FFFFFF;
    }

    /* Stats Grid */
    .stats-grid {
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    .stat-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.5rem;
        border-left: 4px solid #FA8000; /* Brand color: Orange */
        background: #FFFFFF;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    body.night-mode .stat-card {
        background: #3E1366;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
    .stat-card::before {
        content: attr(data-tooltip);
        position: absolute;
        top: -40px;
        left: 50%;
        transform: translateX(-50%);
        background: #1A3C34; /* Brand color: Dark Green */
        color: #FFFFFF;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.85rem;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease, top 0.3s ease;
        z-index: 5;
    }
    .stat-card:hover::before {
        opacity: 1;
        top: -30px;
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        background: rgba(250, 128, 0, 0.1); /* Brand color: Orange with opacity */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FA8000; /* Brand color: Orange */
        font-size: 1.4rem;
        transition: transform 0.3s ease;
    }
    .stat-card:hover .stat-icon {
        transform: scale(1.1);
    }
    .stat-content h3 {
        font-size: 0.95rem;
        font-weight: 600;
        color: #1A3C34; /* Brand color: Dark Green */
        margin-bottom: 0.25rem;
    }
    body.night-mode .stat-content h3 {
        color: #E5E7EB;
    }
    .stat-content p {
        font-size: 1.5rem;
        font-weight: 700;
        color: #FA8000; /* Brand color: Orange */
        line-height: 1.2;
    }
    body.night-mode .stat-content p {
        color: #FFFFFF;
    }
    .status-badge {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        background: #FA8000; /* Brand color: Orange */
        color: #FFFFFF;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    /* Referral Section */
    .referral-section {
        position: relative;
        background: #1A3C34; /* Brand color: Dark Green */
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: #FFFFFF;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    .referral-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23FA8000" fill-opacity="0.1" d="M0,160L48,144C96,128,192,96,288,106.7C384,117,480,171,576,186.7C672,203,768,181,864,154.7C960,128,1056,96,1152,112C1248,128,1344,192,1392,224L1440,256L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
        background-size: cover;
        z-index: 0;
        animation: wave 15s infinite ease-in-out;
    }
    .referral-section > * {
        position: relative;
        z-index: 1;
    }
    .referral-subtitle {
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
        opacity: 0.9;
    }
    .referral-progress {
        width: 100%;
        max-width: 400px;
        margin: 0 auto 1.5rem;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        height: 10px;
        position: relative;
        overflow: hidden;
    }
    .progress-bar {
        height: 100%;
        background: #FA8000; /* Brand color: Orange */
        border-radius: 20px;
        transition: width 0.5s ease;
        position: relative;
        animation: pulse-progress 2s infinite ease-in-out;
    }
    .progress-text {
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        font-size: 0.85rem;
        margin-top: 0.5rem;
        color: #FFFFFF;
        opacity: 0.9;
    }
    .referral-link-wrapper {
        position: relative;
        max-width: 400px;
        margin: 0 auto;
    }
    .referral-section input {
        width: 100%;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        padding: 0.75rem 2.5rem 0.75rem 1rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.9rem;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    body.night-mode .referral-section input {
        background: rgba(255, 255, 255, 0.15);
        color: #FFFFFF;
    }
    .qr-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: #FA8000; /* Brand color: Orange */
        color: #FFFFFF;
        border: none;
        padding: 0.5rem;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .qr-btn:hover {
        background: #E55F00;
    }
    .qr-code {
        margin: 1rem auto;
        max-width: 150px;
        background: #FFFFFF;
        padding: 0.5rem;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    .referral-section .btn-group {
        gap: 0.75rem;
    }
    .referral-section .btn {
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        padding: 0.6rem 1.2rem;
        font-weight: 500;
        transition: transform 0.3s ease, background 0.3s ease;
    }
    body.night-mode .referral-section .btn {
        background: rgba(255, 255, 255, 0.15);
    }
    .referral-section .btn:hover {
        background: #FA8000; /* Brand color: Orange */
        color: #FFFFFF;
        transform: scale(1.05);
    }

    /* Chart Section */
    .chart-section {
        padding: 2rem;
        background: #FFFFFF;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }
    body.night-mode .chart-section {
        background: #3E1366;
    }
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .chart-header h2 {
        font-size: 1.4rem;
        color: #1A3C34; /* Brand color: Dark Green */
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    body.night-mode .chart-header h2 {
        color: #E5E7EB;
    }
    .chart-filters {
        display: flex;
        gap: 0.75rem;
    }
    .filter-btn {
        padding: 0.5rem 1.2rem;
        background: #E5E7EB;
        color: #1A3C34; /* Brand color: Dark Green */
        border: none;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    body.night-mode .filter-btn {
        background: #4B2E7A;
        color: #E5E7EB;
    }
    .filter-btn.active, .filter-btn:hover {
        background: #FA8000; /* Brand color: Orange */
        color: #FFFFFF;
    }
    .chart-container {
        background: rgba(250, 128, 0, 0.05); /* Brand color: Orange with opacity */
        padding: 1.5rem;
        border-radius: 8px;
        height: 350px;
        position: relative;
    }
    body.night-mode .chart-container {
        background: rgba(255, 255, 255, 0.05);
    }

    /* Animations */
    @keyframes pulse-progress {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    @keyframes wave {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            text-align: center;
            padding: 1rem;
        }
        .welcome-section, .balance-wrapper {
            text-align: center;
        }
        .quick-actions-dropdown {
            width: 100%;
            left: 0;
            right: 0;
        }
        .stats-grid {
            gap: 1rem;
        }
        .stat-card {
            padding: 1.25rem;
        }
        .stat-content p {
            font-size: 1.3rem;
        }
        .referral-progress {
            max-width: 100%;
        }
        .chart-container {
            height: 300px;
        }
    }
    @media (max-width: 576px) {
        .stat-card {
            flex-direction: column;
            text-align: center;
        }
        .stat-icon {
            margin-bottom: 0.5rem;
        }
        .chart-header {
            flex-direction: column;
        }
        .chart-filters {
            width: 100%;
            justify-content: center;
        }
        .referral-section .btn-group {
            flex-direction: column;
        }
    }
</style>

<!-- Updated JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Existing code...

        // Quick Actions Dropdown
        const quickActionsBtn = document.querySelector('.quick-actions-btn');
        const quickActionsDropdown = document.querySelector('.quick-actions-dropdown');
        quickActionsBtn.addEventListener('click', () => {
            quickActionsDropdown.classList.toggle('active');
        });
        document.addEventListener('click', (e) => {
            if (!quickActionsBtn.contains(e.target) && !quickActionsDropdown.contains(e.target)) {
                quickActionsDropdown.classList.remove('active');
            }
        });

        // Chart Filter Functionality with Zoom/Pan
        const filterButtons = document.querySelectorAll('.filter-btn');
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const period = btn.getAttribute('data-period');
                updateChart(period);
            });
        });

        function updateChart(period) {
            const chart = Chart.getChart('earningsChart');
            let labels, data;

            switch (period) {
                case 'week':
                    labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                    data = [2000, 3000, 2500, 4000, 3500, 5000, 4500];
                    break;
                case 'month':
                    labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
                    data = [5000, 7000, 3000, 9000, 6000, 8000];
                    break;
                case 'year':
                    labels = ['2020', '2021', '2022', '2023', '2024'];
                    data = [20000, 35000, 40000, 50000, 60000];
                    break;
            }

            chart.data.labels = labels;
            chart.data.datasets[0].data = data;
            chart.update();
        }

        // Initialize Chart with Zoom/Pan
        const ctx = document.getElementById('earningsChart').getContext('2d');
        const earningsChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Earnings (₦)',
                    data: [5000, 7000, 3000, 9000, 6000, 8000],
                    borderColor: '#FA8000', /* Brand color: Orange */
                    backgroundColor: 'rgba(250, 128, 0, 0.2)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#1A3C34', /* Brand color: Dark Green */
                    pointBorderColor: '#FA8000',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0, 0, 0, 0.05)' },
                        ticks: { color: 'var(--dark)' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: 'var(--dark)' }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { color: 'var(--dark)', font: { size: 12, weight: '600' } }
                    },
                    tooltip: {
                        backgroundColor: '#1A3C34', /* Brand color: Dark Green */
                        titleColor: '#FFFFFF',
                        bodyColor: '#E5E7EB'
                    },
                    zoom: {
                        zoom: {
                            wheel: { enabled: true },
                            pinch: { enabled: true },
                            mode: 'xy'
                        },
                        pan: {
                            enabled: true,
                            mode: 'xy'
                        }
                    }
                }
            }
        });
    });

    function copyReferralLink() {
        const referralLink = document.getElementById('referralLink');
        referralLink.select();
        navigator.clipboard.writeText(referralLink.value).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Copied!',
                text: 'Referral link copied.',
                timer: 1500,
                showConfirmButton: false,
                confirmButtonColor: '#FA8000'
            });
        }).catch(() => {
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: 'Failed to copy.',
                confirmButtonColor: '#FA8000'
            });
        });
    }

    function showQRCode() {
        const qrCodeDiv = document.getElementById('qrCode');
        const qrImage = document.getElementById('qrImage');
        const referralLink = document.getElementById('referralLink').value;
        const isVisible = qrCodeDiv.style.display === 'block';

        if (isVisible) {
            qrCodeDiv.style.display = 'none';
        } else {
            qrImage.src = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(referralLink)}`;
            qrCodeDiv.style.display = 'block';
        }
    }

    function toggleChartSection() {
        document.getElementById('chartSection').classList.toggle('collapsed');
    }
</script>
<!-- Updated Styles for Main Section -->
<style>
    /* Dashboard Header */
    .dashboard-header {
        align-items: flex-start;
        gap: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    body.night-mode .dashboard-header { border-bottom-color: rgba(255, 255, 255, 0.1); }
    .balance-wrapper {
        text-align: right;
    }
    .balance {
        display: inline-block;
        background: linear-gradient(135deg, var(--primary), #FF8C00);
        padding: 0.6rem 1.2rem;
        border-radius: 20px;
        font-size: 1.1rem;
    }
    .balance-label {
        display: block;
        font-size: 0.85rem;
        color: var(--gray);
        margin-top: 0.25rem;
    }
    body.night-mode .balance-label { color: #A1A1AA; }

    /* Stats Grid */
    .stats-grid {
        gap: 1.5rem;
    }
    .stat-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem;
        border-left: 4px solid var(--primary);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }
    .stat-icon {
        width: 40px;
        height: 40px;
        background: rgba(242, 106, 0, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: 1.2rem;
    }
    .stat-content h3 {
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }
    .stat-content p {
        font-size: 1.4rem;
        line-height: 1.2;
    }
    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: var(--primary);
        color: #fff;
        border-radius: 12px;
        font-size: 0.9rem;
    }

    /* Referral Section */
    .referral-section {
        position: relative;
        overflow: hidden;
    }
    .referral-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.2), transparent);
        opacity: 0.5;
        z-index: 0;
    }
    .referral-section > * { position: relative; z-index: 1; }
    .referral-subtitle {
        font-size: 0.9rem;
        margin-bottom: 1rem;
        opacity: 0.9;
    }
    .referral-progress {
        width: 100%;
        max-width: 400px;
        margin: 0 auto 1rem;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        height: 8px;
        position: relative;
    }
    .progress-bar {
        height: 100%;
        background: #fff;
        border-radius: 20px;
        transition: width 0.5s ease;
    }
    .progress-text {
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        font-size: 0.8rem;
        margin-top: 0.5rem;
        color: #fff;
    }
    .referral-section input {
        background: rgba(255, 255, 255, 0.9);
        border: none;
        padding: 0.6rem;
        font-weight: 500;
        cursor: pointer;
    }
    body.night-mode .referral-section input { background: rgba(255, 255, 255, 0.1); color: #fff; }
    .referral-section .btn {
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
    body.night-mode .referral-section .btn { background: rgba(255, 255, 255, 0.15); }

    /* Chart Section */
    .chart-section {
        padding: 1.75rem;
    }
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .chart-header h2 {
        font-size: 1.3rem;
    }
    .chart-filters {
        display: flex;
        gap: 0.5rem;
    }
    .filter-btn {
        padding: 0.4rem 1rem;
        background: #E5E7EB;
        color: var(--dark);
        border: none;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    body.night-mode .filter-btn { background: #4B2E7A; color: #E5E7EB; }
    .filter-btn.active, .filter-btn:hover {
        background: var(--primary);
        color: #fff;
    }
    .chart-container {
        background: rgba(242, 106, 0, 0.05);
        padding: 1rem;
        border-radius: 8px;
    }
    body.night-mode .chart-container { background: rgba(255, 255, 255, 0.05); }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            text-align: center;
        }
        .balance-wrapper { text-align: center; }
        .stats-grid { gap: 1rem; }
        .stat-card { padding: 1rem; }
        .stat-content p { font-size: 1.2rem; }
        .referral-progress { max-width: 100%; }
    }
    @media (max-width: 576px) {
        .stat-card { flex-direction: column; text-align: center; }
        .stat-icon { margin-bottom: 0.5rem; }
        .chart-header { flex-direction: column; }
        .chart-filters { width: 100%; justify-content: center; }
    }
</style>

<!-- Updated JavaScript (Add to Existing Script) -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Existing code...

        // Chart Filter Functionality
        const filterButtons = document.querySelectorAll('.filter-btn');
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const period = btn.getAttribute('data-period');
                updateChart(period);
            });
        });

        function updateChart(period) {
            const chart = Chart.getChart('earningsChart');
            let labels, data;

            switch (period) {
                case 'week':
                    labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                    data = [2000, 3000, 2500, 4000, 3500, 5000, 4500];
                    break;
                case 'month':
                    labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
                    data = [5000, 7000, 3000, 9000, 6000, 8000];
                    break;
                case 'year':
                    labels = ['2020', '2021', '2022', '2023', '2024'];
                    data = [20000, 35000, 40000, 50000, 60000];
                    break;
            }

            chart.data.labels = labels;
            chart.data.datasets[0].data = data;
            chart.update();
        }
    });
</script>

    <!-- Footer -->
<footer class="footer">
        <div class="container">
            <p>© {{ date('Y') }} Digital Online Products.</p>
            <p>
                <a href="/privacy/digital" style="color:white;">Privacy</a> |
                <a href="/terms/digital" style="color:white;">Terms</a> |
                <a href="/contact/digital" style="color:white;">Contact</a>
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

            new Chart(document.getElementById('earningsChart'), {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Earnings (₦)',
                        data: [5000, 7000, 3000, 9000, 6000, 8000],
                        borderColor: 'var(--primary)',
                        backgroundColor: 'rgba(242, 106, 0, 0.2)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: 'var(--secondary)',
                        pointBorderColor: 'var(--primary)',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.05)' }, ticks: { color: 'var(--dark)' } },
                        x: { grid: { display: false }, ticks: { color: 'var(--dark)' } }
                    },
                    plugins: {
                        legend: { position: 'top', labels: { color: 'var(--dark)', font: { size: 12, weight: '600' } } },
                        tooltip: { backgroundColor: 'var(--secondary)', titleColor: '#fff', bodyColor: '#E5E7EB' }
                    }
                }
            });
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