<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Dashboard</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <link rel="shortcut icon" type="image/ico" href="https://i.imgur.com/dLt9ZmI.jpeg" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Bootstrap 5 (replacing older dependencies where applicable) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap" rel="stylesheet">
<!-- Smartsupp Live Chat script -->
<script type="text/javascript">
var _smartsupp = _smartsupp || {};
_smartsupp.key = 'fe18322235a515cda913801a6f7f8d442e15c1ac';
window.smartsupp||(function(d) {
  var s,c,o=smartsupp=function(){ o._.push(arguments)};o._=[];
  s=d.getElementsByTagName('script')[0];c=d.createElement('script');
  c.type='text/javascript';c.charset='utf-8';c.async=true;
  c.src='https://www.smartsuppchat.com/loader.js?';s.parentNode.insertBefore(c,s);
})(document);
</script>
<noscript> Powered by <a href=“https://www.smartsupp.com” target=“_blank”>Smartsupp</a></noscript>
    <!-- Custom Styles -->
    <style>
        :root {
            --primary: #F26A00;
            --secondary: #FFD700;
            --dark: #1F2937;
            --light: #F9FAFB;
            --gray: #6B7280;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light);
            color: var(--dark);
        }

        /* Navbar */
        .navbar-custom {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
        }
        .navbar-brand img {
            width: 60px;
            height: 60px;
            transition: transform 0.3s ease;
        }
        .navbar-brand img:hover {
            transform: scale(1.05);
        }
        .navbar-nav .nav-link {
            color: var(--dark);
            font-weight: 500;
            padding: 0.75rem 1rem;
            transition: color 0.3s ease;
        }
        .navbar-nav .nav-link:hover {
            color: var(--primary);
        }
        .blnceBadge {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .blnceBadge span i {
            font-size: 1rem;
        }
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        .dropdown-item {
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: background 0.3s ease;
        }
        .dropdown-item:hover {
            background: var(--light);
            color: var(--primary);
        }

        /* Sidebar */
        .sidebar-wrapper {
            position: fixed;
            top: 0;
            left: -300px;
            width: 300px;
            height: 100%;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: left 0.3s ease;
            z-index: 1000;
        }
        .toggled .sidebar-wrapper {
            left: 0;
        }
        .sideBarLogo img {
            width: 100px;
            height: 100px;
            margin: 1rem auto;
            display: block;
        }
        .profileBox {
            text-align: center;
            padding: 1.5rem;
            border-bottom: 1px solid #E5E7EB;
        }
        .profilePic img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 2px solid var(--primary);
        }
        .username {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
            margin: 0.5rem 0;
        }
        .profileBox p {
            color: var(--gray);
            font-size: 0.9rem;
        }
        .sidebar-nav {
            list-style: none;
            padding: 0;
        }
        .sidebar-nav li a {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: var(--dark);
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .sidebar-nav li a:hover, .sidebar-nav li.active a {
            background: var(--light);
            color: var(--primary);
        }
        .sidebar-nav i {
            width: 24px;
            margin-right: 1rem;
        }
        .sideBarUtilities {
            display: flex;
            justify-content: space-around;
            padding: 1rem;
            border-bottom: 1px solid #E5E7EB;
        }
        .sideBarUtilities a {
            color: var(--dark);
            font-size: 1.25rem;
            transition: color 0.3s ease;
        }
        .sideBarUtilities a:hover {
            color: var(--primary);
        }

        /* Main Content */
        main {
            padding: 2rem 0;
            min-height: calc(100vh - 200px);
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: #fff;
            padding: 1.5rem 0;
            font-size: 0.9rem;
        }
        .ftr-bottom-nav {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: flex-end;
            gap: 1.5rem;
        }
        .ftr-bottom-nav a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .ftr-bottom-nav a:hover {
            color: var(--secondary);
        }

        /* Notification */
        #notification {
            position: fixed;
            bottom: 15%;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary);
            color: #fff;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            font-size: 1rem;
            width: 300px;
            text-align: center;
            display: none;
        }

        /* Back to Top Button */
        #backToTopBtn {
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 1000;
            background: var(--dark);
            color: var(--secondary);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 1.25rem;
            display: none;
            transition: all 0.3s ease;
        }
        #backToTopBtn:hover {
            background: var(--primary);
            transform: scale(1.1);
        }

        /* Contact Buttons */
        .contact_fixed {
            position: fixed;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
        }
        .contact_left { left: 20px; }
        .contact_right { right: 20px; }
        .contact_item {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            transition: transform 0.3s ease;
        }
        .contact_item.call { background: #007bff; }
        .contact_item.whatsapp { background: #25d366; }
        .contact_item:hover { transform: scale(1.1); }
        .contact_icon { width: 35px; height: 35px; }

        /* Dark Mode */
        [data-theme="dark"] {
            --light: #1F2937;
            --dark: #F9FAFB;
            --gray: #D1D5DB;
        }
        [data-theme="dark"] .navbar-custom,
        [data-theme="dark"] .sidebar-wrapper,
        [data-theme="dark"] .calculator-card,
        [data-theme="dark"] footer {
            background: var(--light);
            color: var(--dark);
        }
        [data-theme="dark"] .sidebar-nav li a:hover,
        [data-theme="dark"] .sidebar-nav li.active a {
            background: #374151;
        }

        /* Responsive Adjustments */
        @media (max-width: 991px) {
            .sidebar-wrapper { left: -300px; }
            .toggled .sidebar-wrapper { left: 0; }
            .navbar-brand img { width: 50px; height: 50px; }
            .navbar-nav .nav-link { padding: 0.5rem; }
        }
        @media (max-width: 576px) {
            .navbar-brand img { width: 40px; height: 40px; }
            .blnceBadge { font-size: 0.9rem; padding: 0.4rem 0.8rem; }
            .sidebar-wrapper { width: 250px; }
            .profilePic img { width: 60px; height: 60px; }
            .username { font-size: 1rem; }
            .ftr-bottom-nav { flex-direction: column; align-items: flex-end; gap: 0.5rem; }
            .contact_item { width: 50px; height: 50px; }
            .contact_icon { width: 25px; height: 25px; }
        }
    </style>
</head>

<body>
    <div id="wrapper" class="toggled">
        <!-- Navbar -->
        <nav class="navbar navbar-custom navbar-static-top">
            <div class="container-fluid">
                <div class="navbar-header">
                    <a class="navbar-brand nav-btn" href="/">
                        <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAQMAAADCCAMAAAB6zFdcAAAAaVBMVEVnJfT///9fDfRgE/ReCvS/rfqvmPnNwPu3ovnGtvpZAPNmIvRiGfStlfhgEvSUcPfi2v20nfmojPjRxPtvM/SjhviXdfebe/fVyfyQavaggvjq4/3k3f28p/rCsPp2QfXb0PyHXfZ+TfWklRZ5AAABfUlEQVR4nO3b63LTMBAGUDs2vUhKSkqb0kAp8P4PWTf87wzWzngWznmD/UZerXaSYQAAAAAAAAAAAAAAAAAAAACAf19tU6+2dQ2dysPjVa/TPG1dRo9yO0Z4KlsXsl75GhLBEkLak9CegyIYx3nrWtaar8MyuMvaGMvnsAz2WT+GOaodLA0h6zlo57AMat26mLXKt6AIjrutS1mttu8hEbwkng+GWp5/XPe6eU17M/7RdnOvQ9peAAAAH6jToVdLPiuX1/1Nr/OUdYl0UWI2io+J387lZ0gE43hOexLaXVAE45j2/Tx/CcvglHWnarceeg7y7tafwjLIOyOUmLXy8ikcti5ltdpiLsdj4vlgqOXXy22vq4fsu/VD9259StsLAADgA3Xa9Uo+K9fy+/ip133N+3JeIgj6leY+8ds5bKF4n/YktFNQBOOYtifYrdutv3MO9IML98IyH+zMB0Fz4pD33wsX9fC/vxcAAAAAAAAAAAAAAAAAAAAAAPgbb3ayIkFAuOlWAAAAAElFTkSuQmCC" alt="Digital Product">
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
                <div class="collapse navbar-collapse" id="navbar">
                    <ul class="navbar-nav ms-auto navbar-right-block">
                        <li class="nav-item">
                            <div class="toggle-btn dark-mode-toggler">
                                <input type="checkbox" name="dark_mode_toggler" id="darkModeToggle">
                                <label for="darkModeToggle" class="visually-hidden">Toggle Dark Mode</label>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a href="/deposit" class="nav-link"><span class="blnceBadge">N{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->sum('total'), 2) }}<span><i class="fas fa-plus"></i></span></span></a>
                        </li>
                        <li class="nav-item">
                            <a href="/announcement" class="nav-link" data-bs-toggle="popover" data-bs-content="News announcement" data-bs-placement="bottom"><i class="fas fa-bell"></i></a>
                        </li>
                        <li class="nav-item">
                            <a href="/tickets/instapadi" class="nav-link"><i class="fas fa-comments"></i><span class="ticket-count"></span></a>
                        </li>
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i class="fas fa-user"></i></a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/instapadi/profile">Account</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Sidebar -->
        <div id="sidebar-wrapper" class="sidebar-toggle">
            <div class="side-back">
                <ul class="sideBarUtilities">
                    <li><a id="menu-toggle2" href="#menu-toggle"><i class="fas fa-times"></i></a></li>
                    <li><a href="/instapadi/profile"><i class="fas fa-user"></i></a></li>
                    <li><a href="/tickets/instapadi"><i class="fas fa-comments"></i></a></li>
                    <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();"><i class="fas fa-sign-out-alt"></i></a>
                        <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </li>
                </ul>
                <div class="sideBarLogo">
                    <a href="/" class="ftr-logo"><img src="https://i.imgur.com/uG3azpc.png" alt="Digital Product"></a>
                </div>
                <div class="profileBox">
                    <div class="profilePic"><img src="https://i.postimg.cc/L6GCK21j/profile-Pic.png" alt="Profile Pic" data-bs-toggle="tooltip" data-bs-placement="right" title="Hi! {{ auth()->user()->name }}"></div>
                    <h5 class="username">Hi! {{ auth()->user()->name }}</h5>
                    <p><img src="//i.imgur.com/65AKxWJ.png" alt="online icon"> <span>Online</span></p>
                </div>
                <ul class="sidebar-nav">
                    <li class="active"><a href="/home"><i class="fas fa-tachometer-alt"></i><span class="menu-title">Dashboard</span></a></li>
                    <li><a href="/instapadi/profile"><i class="fas fa-cog"></i><span class="menu-title">Settings</span></a></li>
                       <li><a href="/deposit"><i class="fas fa-donate"></i><span class="menu-title">Add Funds</span></a></li>
                    <li><a href="/packages"><i class="fas fa-shopping-bag"></i><span class="menu-title">Product Sale</span></a></li>
                    <li><a href="/wallets"><i class="fas fa-wallet"></i><span class="menu-title">Wallets</span></a></li>
                    <li><a href="/withdraw"><i class="fas fa-money-check-alt"></i><span class="menu-title">Withdrawal</span></a></li>
                 
                    <li><a href="/instapadi/tasks"><i class="fas fa-tasks"></i><span class="menu-title">Daily Tasks</span></a></li>
                    <li><a href="/affiliates"><i class="fas fa-users"></i><span class="menu-title">Affiliates</span></a></li>
                    <li><a href="/advert/place"><i class="fas fa-ad"></i><span class="menu-title">Advertise</span></a></li>
                    <li><a href="/announcement"><i class="fas fa-bullhorn"></i><span class="menu-title">Latest News</span></a></li>
                    <li><a href="/agents"><i class="fas fa-user-shield"></i><span class="menu-title">Agents</span></a></li>
                    
                    <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();"><i class="fas fa-sign-out-alt"></i><span class="menu-title">Logout</span></a></li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <main class="py-4 container">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer>
            <div class="container-fluid">
                <div class="row ftr-bottom">
                    <div class="col-sm-6">
                        <p>Digital Online Product © Copyright 2023. All Rights Reserved.</p>
                    </div>
                    <div class="col-sm-6">
                        <ul class="ftr-bottom-nav">
                            <li><a href="/terms/instapadi">Terms Of Use</a></li>
                            <li><a href="/terms/instapadi">Privacy Policy</a></li>
                            <li><a href="/services/instapadi">Services</a></li>
                            <li><a href="/faqs/instapadi">Faqs</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Notification -->
    <div id="notification"></div>

    <!-- Back to Top Button -->
    <button onclick="scrollToTop()" id="backToTopBtn" title="Back to Top"><i class="fas fa-arrow-up"></i></button>

    <!-- Contact Buttons -->
    <div class="contact_fixed contact_left">
        <div class="contact_item call">
            <a href="tel:+1234567890"><img src="https://static-00.iconduck.com/assets.00/phone-icon-256x256-2b7suaar.png" alt="Call" class="contact_icon"></a>
        </div>
    </div>
    <div class="contact_fixed contact_right">
        <div class="contact_item whatsapp">
            <a href="https://wa.me/1234567890" target="_blank"><img src="https://static.vecteezy.com/system/resources/previews/048/116/449/non_2x/whatsapp-popular-social-media-button-icon-instant-messenger-logo-of-whatsapp-free-png.png" alt="WhatsApp" class="contact_icon"></a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    <script>
        // Sidebar Toggle
        $(document).ready(function () {
            $('.nav-btn, #menu-toggle2').click(function () {
                $('#wrapper').toggleClass('toggled');
            });
            if ($(window).width() >= 991) $('#wrapper').addClass('toggled');
            else $('#wrapper').removeClass('toggled');

            $('[data-bs-toggle="tooltip"]').tooltip();
            $('[data-bs-toggle="popover"]').popover();
        });

        // Dark Mode
        if (localStorage.getItem("darkMode") === "true") {
            document.documentElement.setAttribute('data-theme', 'dark');
            $("#darkModeToggle").prop('checked', true);
        }
        $("#darkModeToggle").change(function () {
            if ($(this).is(":checked")) {
                document.documentElement.setAttribute("data-theme", "dark");
                localStorage.setItem("darkMode", "true");
            } else {
                document.documentElement.removeAttribute("data-theme");
                localStorage.setItem("darkMode", "false");
            }
        });

        // Notification
        function fetchRandomAlert() {
            $.ajax({
                url: '/random-alert',
                method: 'GET',
                success: function(response) {
                    if (response) {
                        let message = `${response.name} from ${response.state} just earned ₦${response.amount}`;
                        $('#notification').fadeOut(500, function() {
                            $(this).text(message).fadeIn();
                            setTimeout(() => $(this).fadeOut(500, () => setTimeout(fetchRandomAlert, 1000)), 8000);
                        });
                    }
                },
                error: function() {
                    setTimeout(fetchRandomAlert, 5000);
                }
            });
        }
        setTimeout(fetchRandomAlert, 5000);

        // Back to Top
        window.onscroll = function() {
            document.getElementById("backToTopBtn").style.display = (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) ? "block" : "none";
        };
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>

</html>