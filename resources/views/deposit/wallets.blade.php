@extends('layouts.app3')

@section('content')
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #F26A00, #FF8C00);
            --secondary-gradient: linear-gradient(135deg, #1e3a8a, #3b82f6);
            --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 6px 20px rgba(0, 0, 0, 0.15);
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f1f5f9;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(160deg, var(--bg-light), #e2e8f0);
            font-size: 13px;
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--text-dark);
        }
        .container-fluid {
            max-width: 1250px;
            margin: 0 auto;
            padding: 0 15px;
        }
    </style>
</head>

<!-- SweetAlert2 Notification -->
@if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session("success") }}',
                confirmButtonColor: '#F26A00',
                confirmButtonText: 'OK'
            });
        });
    </script>
@endif

<div id="page-wrapper" style="margin-top: 6rem;">
    <div class="inner-page-wrapper">
        <div class="container-fluid neworder">
            <!-- Stats Section -->
            <div class="stats-section">
                <style>
                    .stats-section {
                        padding: 40px 0;
                        background: #fff;
                        border-radius: 20px;
                        box-shadow: var(--shadow-light);
                        margin-bottom: 30px;
                    }
                    .telegram-alert {
                        background: var(--secondary-gradient);
                        color: #fff;
                        border-radius: 12px;
                        padding: 12px;
                        text-align: center;
                        margin-bottom: 20px;
                        transition: transform 0.3s ease;
                    }
                    .telegram-alert:hover {
                        transform: scale(1.01);
                    }
                    .telegram-alert a {
                        color: #fff;
                        font-weight: 600;
                        text-decoration: none;
                        border-bottom: 1px solid rgba(255, 255, 255, 0.7);
                    }
                    .telegram-alert a:hover {
                        color: #dbeafe;
                    }
                    .stats-title {
                        font-size: 1.8rem;
                        font-weight: 700;
                        color: var(--text-dark);
                        text-align: center;
                        margin-bottom: 30px;
                        background: var(--primary-gradient);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                    }
                    .stats-container {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                        gap: 20px;
                        max-width: 1150px;
                        margin: 0 auto;
                    }
                    .stat-card {
                        background: linear-gradient(145deg, #fff, #f8fafc);
                        border-radius: 15px;
                        padding: 20px;
                        box-shadow: var(--shadow-light);
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        position: relative;
                        overflow: hidden;
                        border-left: 4px solid transparent;
                    }
                    .stat-card:hover {
                        transform: translateY(-5px);
                        box-shadow: var(--shadow-hover);
                        border-left-color: #F26A00;
                    }
                    .stat-card .media {
                        display: flex;
                        align-items: center;
                        gap: 15px;
                    }
                    .stat-card svg {
                        width: 32px;
                        height: 32px;
                        fill: #F26A00;
                        background: rgba(242, 106, 0, 0.15);
                        padding: 8px;
                        border-radius: 12px;
                        transition: transform 0.3s ease;
                    }
                    .stat-card:hover svg {
                        transform: scale(1.1);
                    }
                    .stat-card h4 {
                        font-size: 1rem;
                        font-weight: 600;
                        color: var(--text-dark);
                        margin: 0;
                    }
                    .stat-card p {
                        font-size: 0.95rem;
                        font-weight: 500;
                        color: var(--text-muted);
                        margin: 5px 0 0;
                    }
                    @media (max-width: 768px) {
                        .stats-section { padding: 30px 0; }
                        .stats-title { font-size: 1.5rem; }
                        .stats-container { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
                        .stat-card { padding: 15px; }
                        .stat-card svg { width: 28px; height: 28px; }
                        .stat-card h4 { font-size: 0.9rem; }
                        .stat-card p { font-size: 0.85rem; }
                    }
                </style>

                <div class="telegram-alert">
                    <a href="" target="_blank"><b>Join Telegram</b></a> for updates!
                </div>
                <h2 class="stats-title">Financial Overview</h2>
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="media">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M3 3h18a2 2 0 012 2v14a2 2 0 01-2 2H3a2 2 0 01-2-2V5a2 2 0 012-2zm2 2v14h14V5H5zm2 2h10v2H7V7zm0 4h10v2H7v-2zm0 4h6v2H7v-2z"/>
                            </svg>
                            <div class="media-body">
                                <h4>Approved Deposit</h4>
                                <p>N{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->where('status', 'approved')->sum('amount'), 2) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="media">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 2a10 10 0 110 20 10 10 0 010-20zm0 2a8 8 0 100 16 8 8 0 000-16zm0 12a1 1 0 110-2 1 1 0 010 2zm0-4a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1z"/>
                            </svg>
                            <div class="media-body">
                                <h4>Pending</h4>
                                <p>N{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->where('status', 'pending')->sum('amount'), 2) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="media">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M20 2H4a2 2 0 00-2 2v16a2 2 0 002 2h16a2 2 0 002-2V4a2 2 0 00-2-2zm-2 16H6V6h12v12zm-5-8h3v2h-3v-2zm-4 0h3v2H9v-2zm4 4h3v2h-3v-2zm-4 0h3v2H9v-2z"/>
                            </svg>
                            <div class="media-body">
                                <h4>Withdrawable Amount</h4>
                                 <p>₦{{ number_format(App\Models\Investment::where('user_id', auth()->id())->where('status', 'active')->sum('total'), 2) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="media">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M3 3h18a2 2 0 012 2v14a2 2 0 01-2 2H3a2 2 0 01-2-2V5a2 2 0 012-2zm2 2v14h14V5H5zm8 2h2v6h4l-5 5-5-5h4V7z"/>
                            </svg>
                            <div class="media-body">
                                <h4>Total Investment</h4>
                                <p>N{{ number_format(App\Models\Investment::where('user_id', auth()->id())->sum('investment_amount'), 2) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="media">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 2a10 10 0 110 20 10 10 0 010-20zm0 2a8 8 0 100 16 8 8 0 000-16zm2 5h-4a1 1 0 00-1 1v4a1 1 0 001 1h4a1 1 0 001-1v-4a1 1 0 00-1-1zm-1 4h-2v-2h2v2z"/>
                            </svg>
                            <div class="media-body">
                                <h4>Daily Earnings</h4>
                                <p>N{{ number_format(App\Models\Investment::where('user_id', auth()->id())->sum('daily_earning'), 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deposits Section -->
            <div class="deposits-section">
                <style>
                    .deposits-section {
                        padding: 40px 0;
                        background: #fff;
                        border-radius: 20px;
                        box-shadow: var(--shadow-light);
                    }
                    .deposits-title {
                        font-size: 1.8rem;
                        font-weight: 700;
                        color: var(--text-dark);
                        text-align: center;
                        margin-bottom: 30px;
                        background: var(--primary-gradient);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                    }
                    .deposits-container {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
                        gap: 25px;
                        max-width: 1150px;
                        margin: 0 auto;
                    }
                    .deposit-card {
                        background: #fff;
                        border-radius: 15px;
                        padding: 25px;
                        box-shadow: var(--shadow-light);
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        position: relative;
                        overflow: hidden;
                        border-top: 4px solid #F26A00;
                    }
                    .deposit-card:hover {
                        transform: translateY(-5px);
                        box-shadow: var(--shadow-hover);
                    }
                    .card-header {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 15px;
                    }
                    .card-title {
                        font-size: 1.2rem;
                        font-weight: 700;
                        color: #F26A00;
                        margin: 0;
                        text-transform: capitalize;
                    }
                    .card-badge {
                        padding: 6px 14px;
                        border-radius: 20px;
                        font-size: 0.8rem;
                        font-weight: 600;
                        color: #fff;
                        box-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
                    }
                    .badge-success { background: #22c55e; }
                    .badge-warning { background: #facc15; color: var(--text-dark); }
                    .badge-danger { background: #ef4444; }
                    .card-details {
                        display: grid;
                        grid-template-columns: 1fr 1fr;
                        gap: 10px 20px;
                        font-size: 0.85rem;
                        color: var(--text-muted);
                        margin-bottom: 15px;
                    }
                    .card-details span {
                        display: flex;
                        justify-content: space-between;
                    }
                    .card-details strong {
                        color: var(--text-dark);
                        font-weight: 600;
                        flex: 0 0 50%;
                    }
                    .details-btn {
                        width: 100%;
                        padding: 12px;
                        background: var(--primary-gradient);
                        color: #fff;
                        font-size: 0.9rem;
                        font-weight: 600;
                        border: none;
                        border-radius: 30px;
                        cursor: pointer;
                        box-shadow: 0 3px 10px rgba(242, 106, 0, 0.3);
                        transition: all 0.3s ease;
                    }
                    .details-btn:hover {
                        background: linear-gradient(135deg, #e65c00, #FF8C00);
                        transform: scale(1.02);
                    }
                    .modal {
                        display: none;
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: rgba(0, 0, 0, 0.8);
                        z-index: 9999;
                        justify-content: center;
                        align-items: center;
                        opacity: 0;
                        transition: opacity 0.3s ease;
                    }
                    .modal.show {
                        display: flex;
                        opacity: 1;
                    }
                    .modal-content {
                        background: #fff;
                        padding: 25px;
                        border-radius: 20px;
                        width: 90%;
                        max-width: 500px;
                        box-shadow: var(--shadow-hover);
                        position: relative;
                        animation: slideIn 0.3s ease;
                    }
                    .modal-title {
                        font-size: 1.5rem;
                        font-weight: 700;
                        color: #F26A00;
                        text-align: center;
                        margin-bottom: 20px;
                    }
                    .modal-details {
                        font-size: 0.9rem;
                        color: var(--text-muted);
                        margin-bottom: 12px;
                        display: flex;
                        justify-content: space-between;
                    }
                    .modal-details strong {
                        color: var(--text-dark);
                        font-weight: 600;
                        flex: 0 0 40%;
                    }
                    .close-btn {
                        position: absolute;
                        top: 15px;
                        right: 20px;
                        font-size: 1.8rem;
                        color: var(--text-muted);
                        cursor: pointer;
                        transition: color 0.3s ease;
                    }
                    .close-btn:hover {
                        color: #F26A00;
                    }
                    @media (max-width: 768px) {
                        .deposits-section { padding: 30px 0; }
                        .deposits-title { font-size: 1.5rem; }
                        .deposits-container { grid-template-columns: 1fr; }
                        .deposit-card { padding: 20px; }
                        .card-title { font-size: 1.1rem; }
                        .card-details { grid-template-columns: 1fr; }
                        .details-btn { font-size: 0.85rem; padding: 10px; }
                        .modal-content { padding: 20px; max-width: 90%; }
                        .modal-title { font-size: 1.3rem; }
                    }
                    @keyframes slideIn {
                        from { transform: translateY(20px); opacity: 0; }
                        to { transform: translateY(0); opacity: 1; }
                    }
                </style>

                <h3 class="deposits-title">Deposit History</h3>
                <div class="deposits-container">
                    @foreach($deposits as $deposit)
                        <div class="deposit-card">
                            <div class="card-header">
                                <h3 class="card-title">{{ ucfirst($deposit->status) }}</h3>
                                <span class="card-badge badge-{{ $deposit->status == 'approved' ? 'success' : ($deposit->status == 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($deposit->status) }}
                                </span>
                            </div>
                            <div class="card-details">
                                <span><strong>Amount:</strong> N{{ number_format($deposit->amount, 2) }}</span>
                                <span><strong>Daily Earning:</strong> N{{ number_format($deposit->daily_earning, 2) }}</span>
                                <span><strong>Total:</strong> N{{ number_format($deposit->total, 2) }}</span>
                                <span><strong>Duration:</strong> {{ $deposit->duration }} days</span>
                                <span><strong>Bank:</strong> {{ $deposit->bank_name }}</span>
                                <span><strong>Request:</strong> {{ ucfirst($deposit->request) }}</span>
                                <span><strong>Package:</strong> {{ $deposit->packages }}</span>
                                <span><strong>Investment:</strong> N{{ number_format($deposit->investment_amount, 2) }}</span>
                                <span><strong>Withdrawal:</strong> N{{ number_format($deposit->withdrawal_amount, 2) }}</span>
                                <span><strong>Requested At:</strong> {{ $deposit->withdrawal_requested_at ? $deposit->withdrawal_requested_at->format('d M, Y') : 'N/A' }}</span>
                            </div>
                            <button class="details-btn" onclick="openModal('{{ $deposit->name ?? 'N/A' }}', '{{ $deposit->email ?? 'N/A' }}', '{{ $deposit->account_number ?? 'N/A' }}')">
                                View Details
                            </button>
                        </div>
                    @endforeach
                </div>

                <!-- Modal -->
                <div id="userModal" class="modal">
                    <div class="modal-content">
                        <span class="close-btn" onclick="closeModal()">×</span>
                        <h3 class="modal-title">User Details</h3>
                        <p class="modal-details"><strong>Name:</strong> <span id="modal-name"></span></p>
                        <p class="modal-details"><strong>Email:</strong> <span id="modal-email"></span></p>
                        <p class="modal-details"><strong>Account:</strong> <span id="modal-account"></span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Script -->
<script>
    function openModal(name, email, account) {
        document.getElementById('modal-name').textContent = name;
        document.getElementById('modal-email').textContent = email;
        document.getElementById('modal-account').textContent = account;
        document.getElementById('userModal').classList.add('show');
    }
    function closeModal() {
        document.getElementById('userModal').classList.remove('show');
    }
</script>

@endsection