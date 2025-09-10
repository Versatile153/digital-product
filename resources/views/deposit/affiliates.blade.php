
@extends('layouts.app3')

@section('content')
<head>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Font Awesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<style>
    :root {
        --primary: #F26A00; /* Brand Orange */
        --secondary: #551A8A; /* Brand Purple */
        --primary-gradient: linear-gradient(135deg, #F26A00, #E55A00);
        --secondary-gradient: linear-gradient(135deg, #551A8A, #3E1366);
        --shadow-light: 0 8px 20px rgba(0, 0, 0, 0.1);
        --text-dark: #1F2937;
        --text-light: #E5E7EB;
    }

    /* Preloader */
    .preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(145deg, #F9FAFB, #E5E7EB);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        opacity: 1;
        transition: opacity 0.5s ease;
    }
    body.night-mode .preloader {
        background: linear-gradient(145deg, #2D1B4E, #4B1C7A);
    }
    .preloader.hidden {
        opacity: 0;
        pointer-events: none;
    }
    .loader {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }
    .loader-icon {
        animation: spin 1.2s linear infinite;
        width: 40px;
        height: 40px;
        color: var(--primary);
    }
    .loader-text {
        font-family: 'Poppins', sans-serif;
        font-size: 1.25rem;
        font-weight: 500;
        color: var(--primary);
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Main Content */
    .deposit-container {
        max-width: 1200px;
        margin: 100px auto 40px;
        padding: 0 20px;
        font-family: 'Poppins', sans-serif;
    }
    .card {
        background: #FFFFFF;
        border-radius: 20px;
        box-shadow: var(--shadow-light);
        overflow: hidden;
        margin-bottom: 30px;
        transition: transform 0.3s ease, background 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    body.night-mode .card {
        background: #3E1366;
    }
    .card-header {
        background: var(--primary-gradient);
        color: #FFFFFF;
        padding: 15px;
        text-align: center;
        font-size: clamp(1.25rem, 2.5vw, 1.75rem);
        font-weight: 600;
    }
    .card-body {
        padding: 25px;
        color: var(--text-dark);
    }
    body.night-mode .card-body {
        color: var(--text-light);
    }

    /* Balance Card */
    .balance-info {
        font-size: 1.1rem;
        text-align: center;
        margin-bottom: 20px;
    }
    .balance-info b {
        color: var(--primary);
        font-weight: 600;
    }
    .withdraw-link {
        display: inline-block;
        background: var(--secondary);
        color: #FFFFFF;
        padding: 10px 25px;
        border-radius: 25px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .withdraw-link:hover {
        background: #7C3AED;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(85, 26, 138, 0.3);
    }

    /* Referral Card */
    .referral-box {
        text-align: center;
    }
    .referral-box h5 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--text-dark);
    }
    body.night-mode .referral-box h5 {
        color: var(--text-light);
    }
    .input-group {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }
    .input-group input {
        padding: 12px;
        border: 2px solid #E5E7EB;
        border-radius: 10px 0 0 10px;
        width: 100%;
        text-align: center;
        background: #FFFFFF;
        font-size: 1rem;
    }
    body.night-mode .input-group input {
        background: #4B1C7A;
        border-color: #6B7280;
        color: var(--text-light);
    }
    .input-group button {
        background: var(--secondary);
        color: #FFFFFF;
        border: none;
        padding: 12px 20px;
        border-radius: 0 10px 10px 0;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .input-group button:hover {
        background: var(--primary);
        transform: scale(1.05);
    }
    .social-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
    }
    .social-buttons a {
        padding: 10px 20px;
        color: #FFFFFF;
        border-radius: 10px;
        text-decoration: none;
        font-size: 0.95rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .social-buttons a:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    .btn-facebook { background: #3B5998; }
    .btn-twitter { background: #1DA1F2; }
    .btn-whatsapp { background: #25D366; }

    /* Withdrawal & History Card */
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        font-weight: 500;
        margin-bottom: 8px;
        display: block;
        color: var(--text-dark);
    }
    body.night-mode .form-group label {
        color: var(--text-light);
    }
    .form-group input {
        width: 100%;
        padding: 12px;
        border: 2px solid #E5E7EB;
        border-radius: 10px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }
    body.night-mode .form-group input {
        background: #4B1C7A;
        border-color: #6B7280;
        color: var(--text-light);
    }
    .form-group input:focus {
        border-color: var(--primary);
        outline: none;
    }
    .btn-primary {
        background: var(--primary-gradient);
        border: none;
        padding: 12px 30px;
        border-radius: 10px;
        color: #FFFFFF;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(242, 106, 0, 0.3);
    }
    .table-responsive {
        overflow-x: auto;
        margin-top: 30px;
    }
    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .table th, .table td {
        padding: 12px;
        border-bottom: 1px solid #E5E7EB;
        text-align: center;
    }
    body.night-mode .table th, body.night-mode .table td {
        border-color: #6B7280;
    }
    .table th {
        background: var(--secondary-gradient);
        color: #FFFFFF;
        font-weight: 600;
    }
    .table td {
        color: var(--text-dark);
    }
    body.night-mode .table td {
        color: var(--text-light);
    }
    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.9rem;
    }
    .badge-success { background: #28A745; color: #FFFFFF; }
    .badge-warning { background: #FFC107; color: #212529; }
    .badge-danger { background: #DC3545; color: #FFFFFF; }

    /* Guidelines Card */
    .guidelines h4 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--text-dark);
    }
    body.night-mode .guidelines h4 {
        color: var(--text-light);
    }
    .guidelines ul {
        list-style: none;
        padding: 0;
    }
    .guidelines li {
        margin-bottom: 12px;
        font-size: 0.95rem;
        position: relative;
        padding-left: 25px;
        color: var(--text-dark);
    }
    body.night-mode .guidelines li {
        color: var(--text-light);
    }
    .guidelines li:before {
        content: "\f058"; /* FontAwesome check-circle */
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        color: var(--primary);
        position: absolute;
        left: 0;
        top: 2px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .deposit-container {
            margin-top: 80px;
            padding: 0 15px;
        }
        .card {
            padding: 0;
        }
        .card-body {
            padding: 20px;
        }
        .input-group {
            max-width: 400px;
        }
        .social-buttons {
            flex-wrap: wrap;
            gap: 10px;
        }
    }
    @media (max-width: 576px) {
        .deposit-container {
            margin-top: 60px;
        }
        .card-header {
            font-size: 1.25rem;
        }
        .balance-info {
            font-size: 1rem;
        }
        .withdraw-link {
            padding: 8px 20px;
            font-size: 0.9rem;
        }
        .input-group {
            flex-direction: column;
            gap: 10px;
        }
        .input-group input, .input-group button {
            border-radius: 10px;
            width: 100%;
        }
        .social-buttons {
            flex-direction: column;
            gap: 8px;
        }
        .form-group input, .btn-primary {
            font-size: 0.9rem;
        }
        .table th, .table td {
            font-size: 0.85rem;
            padding: 8px;
        }
    }
</style>

<div class="deposit-container">
    <!-- Balance Card -->
    <div class="card">
        <div class="card-header">Your Balance</div>
        <div class="card-body">
            <p class="balance-info">
                Hey <b>{{ auth()->user()->name }}</b>, your active investments total
                <b>₦{{ number_format(App\Models\Investment::where('user_id', auth()->id())->where('status', 'active')->sum('total'), 2) }}</b>
                <br>
                Your referral earnings: <b>₦{{ number_format($referralEarnings, 2) }}</b>
            </p>
            <a href="/withdraw" class="withdraw-link">Withdraw Funds</a>
        </div>
    </div>

    <!-- Referral Card -->
    <div class="card">
        <div class="card-header">Refer & Earn</div>
        <div class="card-body">
            <div class="referral-box">
                <h5>Your Referral Link</h5>
                <div class="input-group">
                    <input type="text" id="referralLink" value="{{ url('/register?ref=' . auth()->user()->referral_code) }}" readonly>
                    <button onclick="copyReferralLink()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
                <div class="social-buttons">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ url('/register?ref=' . auth()->user()->referral_code) }}" 
                       target="_blank" class="btn-facebook">
                        <i class="fab fa-facebook-f"></i> Share
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=Join%20DigitalOnlineProducts%20with%20my%20link:%20{{ url('/register?ref=' . auth()->user()->referral_code) }}" 
                       target="_blank" class="btn-twitter">
                        <i class="fab fa-twitter"></i> Share
                    </a>
                    <a href="https://api.whatsapp.com/send?text=Join%20DigitalOnlineProducts%20with%20my%20referral%20link:%20{{ url('/register?ref=' . auth()->user()->referral_code) }}" 
                       target="_blank" class="btn-whatsapp">
                        <i class="fab fa-whatsapp"></i> Share
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Referred Users & Deposits Card -->
    <div class="card">
        <div class="card-header">Referred Users & Deposits</div>
        <div class="card-body">
            @if($referredUsers->isEmpty())
                <p>You haven't referred any users yet. Share your referral link to start earning!</p>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Referred User</th>
                                <th>Email</th>
                               
                                <th>Deposit</th>
                                <th>Duration</th>
                                
                                <th>Status</th>
                                
                               
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($referredUsers as $user)
                                @if($user->deposits->isEmpty())
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                @else
                                    @foreach($user->deposits as $deposit)
                                        <tr>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            
                                            <td>₦{{ number_format($deposit->total ?? 0, 2) }}</td>
                                            
                                            <td>₦{{ number_format($deposit->investment_amount ?? 0, 2) }}</td>
                                            <td>
                                                <span class="badge badge-{{ $deposit->status == 'approved' ? 'success' : ($deposit->status == 'pending' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($deposit->status ?? '-') }}
                                                </span>
                                            </td>
                                          
                                           
                                        </tr>
                                    @endforeach
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Authenticated User's Deposit History Card -->
    <div class="card">
        <div class="card-header">Your Deposit History</div>
        <div class="card-body">
            @if($deposits->isEmpty())
                <p>No deposits found.</p>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Daily Earning</th>
                                <th>Total</th>
                                <th>Duration</th>
                                <th>Investment Amount</th>
                                <th>Status</th>
                                <th>Withdrawal Amount</th>
                                <th>Requested At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deposits as $deposit)
                                <tr>
                                    <td>₦{{ number_format($deposit->amount, 2) }}</td>
                                    <td>₦{{ number_format($deposit->daily_earning ?? 0, 2) }}</td>
                                    <td>₦{{ number_format($deposit->total ?? 0, 2) }}</td>
                                    <td>{{ $deposit->duration ?? '-' }} days</td>
                                    <td>₦{{ number_format($deposit->investment_amount ?? 0, 2) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $deposit->status == 'approved' ? 'success' : ($deposit->status == 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($deposit->status ?? '-') }}
                                        </span>
                                    </td>
                                    <td>₦{{ number_format($deposit->withdrawal_amount ?? 0, 2) }}</td>
                                    <td>{{ $deposit->withdrawal_requested_at ? $deposit->withdrawal_requested_at->format('d M, Y') : 'Not Requested' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Guidelines Card -->
    <div class="card">
        <div class="card-header">Guidelines</div>
        <div class="card-body guidelines">
            <h4>Referral Earnings</h4>
            <ul>
                <li>Earn commissions by inviting new users with your unique referral link.</li>
                <li>Commissions are credited after a referred user completes a qualifying transaction.</li>
                <li>Earnings percentage varies by transaction type and are subject to change.</li>
                <li>No limit on referrals—invite more to earn more!</li>
                <li>Fraudulent referrals may result in account suspension.</li>
            </ul>
            <h4 style="margin-top: 20px;">Withdrawal Guidelines</h4>
            <ul>
                <li>Funds are eligible for withdrawal after a 5-day holding period.</li>
                <li>Minimum withdrawal amount is ₦2000.</li>
                <li>Use the payment method linked to your account.</li>
                <li>A small withdrawal fee may apply; processing takes 1-5 business days.</li>
                <li>Withdrawals over ₦10000 may require additional verification.</li>
            </ul>
        </div>
    </div>
</div>

<script>
    // Preloader
    document.addEventListener('DOMContentLoaded', () => {
        const preloader = document.getElementById('preloader');
        if (preloader) {
            window.addEventListener('load', () => {
                setTimeout(() => {
                    preloader.classList.add('hidden');
                    setTimeout(() => preloader.style.display = 'none', 500);
                }, 1000);
            });
        }
    });

    // Copy Referral Link
    function copyReferralLink() {
        const copyText = document.getElementById("referralLink");
        copyText.select();
        navigator.clipboard.writeText(copyText.value)
            .then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: 'Referral link copied to clipboard.',
                    timer: 2000,
                    showConfirmButton: false,
                    confirmButtonColor: '#F26A00'
                });
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Failed to copy the link.',
                    confirmButtonColor: '#F26A00'
                });
            });
    }

    // SweetAlert for Session Messages
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session("success") }}',
            confirmButtonColor: '#F26A00'
        });
    @endif
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session("error") }}',
            confirmButtonColor: '#F26A00'
        });
    @endif
</script>
@endsection