
@extends('layouts.app3')

@section('content')
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #F26A00, #FF8C00);
            --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 6px 20px rgba(0, 0, 0, 0.15);
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--text-dark);
            font-size: 13px;
        }
        .container-fluid {
            max-width: 1250px;
            margin: 0 auto;
            padding: 0 15px;
        }
        #page-wrapper { margin-top: 6rem; }
    </style>
</head>

<!-- SweetAlert2 Notifications -->
@if(session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({ icon: 'error', title: 'Error', text: '{{ session("error") }}', confirmButtonColor: '#F26A00', customClass: { popup: 'swal2-popup' } });
        });
    </script>
@endif
@if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({ icon: 'success', title: 'Success', text: '{{ session("success") }}', confirmButtonColor: '#F26A00', customClass: { popup: 'swal2-popup' } });
        });
    </script>
@endif

<div id="page-wrapper">
    <div class="inner-page-wrapper">
        <div class="container-fluid neworder addfunds">
            <div class="row" style="display: flex; flex-wrap: wrap; gap: 25px;">
                <!-- Left Column -->
                <div class="col-sm-6" style="flex: 1; min-width: 300px;">
                    <!-- Greeting Card -->
                    <div class="greeting-card">
                        <style>
                            .greeting-card {
                                background: #fff;
                                border-radius: 12px;
                                box-shadow: var(--shadow-light);
                                padding: 20px;
                                margin-bottom: 25px;
                                transition: all 0.3s ease;
                                border-top: 3px solid #F26A00;
                            }
                            .greeting-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-hover); }
                            .greeting-card p {
                                margin: 0;
                                font-size: 1rem;
                                color: var(--text-muted);
                                line-height: 1.5;
                            }
                            .greeting-card b { color: #F26A00; font-weight: 700; }
                            .greeting-card .modal-btn {
                                background: var(--primary-gradient);
                                color: #fff;
                                padding: 8px 16px;
                                border-radius: 20px;
                                font-size: 0.85rem;
                                font-weight: 600;
                                border: none;
                                transition: all 0.3s ease;
                                margin-left: 10px;
                            }
                            .greeting-card .modal-btn:hover {
                                background: linear-gradient(135deg, #e65c00, #FF8C00);
                                transform: scale(1.05);
                            }
                            @media (max-width: 768px) {
                                .greeting-card { padding: 15px; }
                                .greeting-card p { font-size: 0.9rem; }
                                .greeting-card .modal-btn { font-size: 0.8rem; padding: 6px 12px; }
                            }
                        </style>
                        <p>
                            Hey <b>{{ auth()->user()->name }}</b>, Balance: <b>N{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->where('status', 'approved')->sum('amount'), 2) }}</b>
                            <br>Pay to the account below and proceed with your deposit.
                            <button class="modal-btn" data-bs-toggle="modal" data-bs-target="#accountModal">View Account</button>
                        </p>
                    </div>

                    <!-- Company Account Modal -->
                    <div class="modal fade" id="accountModal" tabindex="-1" aria-labelledby="accountModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <style>
                                    .modal-content {
                                        border-radius: 12px;
                                        box-shadow: var(--shadow-hover);
                                        border: none;
                                    }
                                    .modal-header {
                                        background: var(--primary-gradient);
                                        color: #fff;
                                        border-radius: 12px 12px 0 0;
                                        padding: 15px 20px;
                                    }
                                    .modal-title { font-size: 1.3rem; font-weight: 600; }
                                    .btn-close { filter: brightness(0) invert(1); }
                                    .modal-body {
                                        padding: 20px;
                                        font-size: 0.9rem;
                                        color: var(--text-dark);
                                    }
                                    .modal-body .account-details {
                                        margin-bottom: 15px;
                                        padding-bottom: 15px;
                                        border-bottom: 1px solid #e5e7eb;
                                    }
                                    .modal-body .account-details:last-child {
                                        border-bottom: none;
                                        margin-bottom: 0;
                                        padding-bottom: 0;
                                    }
                                    .modal-body p { margin: 10px 0; }
                                    .modal-body strong { color: #F26A00; }
                                    .modal-body .btn-sm {
                                        margin-left: 10px;
                                        padding: 4px 10px;
                                        font-size: 0.8rem;
                                        border-radius: 8px;
                                        transition: all 0.3s ease;
                                    }
                                    .modal-body .btn-sm:hover { background: #F26A00; color: #fff; border-color: #F26A00; }
                                    .modal-footer { padding: 10px 20px; border-top: none; }
                                    .modal-footer .btn-danger {
                                        background: #ef4444;
                                        border: none;
                                        border-radius: 8px;
                                        padding: 8px 20px;
                                        font-weight: 600;
                                        transition: all 0.3s ease;
                                    }
                                    .modal-footer .btn-danger:hover { background: #dc2626; transform: scale(1.02); }
                                    @media (max-width: 576px) {
                                        .modal-title { font-size: 1.1rem; }
                                        .modal-body { font-size: 0.85rem; padding: 15px; }
                                        .modal-body .account-details { margin-bottom: 10px; padding-bottom: 10px; }
                                        .modal-footer .btn-danger { padding: 6px 15px; }
                                    }
                                </style>
                                <div class="modal-header">
                                    <h5 class="modal-title" id="accountModalLabel">Company Account Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <div class="account-details">
                                        <p><strong>Bank:</strong> Monie Point</p>
                                        <p><strong>Account Number:</strong> <span id="accountNumber2">5055806260</span>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="copyAccountNumber('accountNumber2')" aria-label="Copy account number">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </p>
                                        <p><strong>Account Name:</strong> Digitalonline Products Ventures</p>
                                    </div>
                                    <div class="account-details">
                                        <p><strong>Bank:</strong> Globus Bank</p>
                                        <p><strong>Account Number:</strong> <span id="accountNumber">1000404816</span>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="copyAccountNumber('accountNumber')" aria-label="Copy account number">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </p>
                                        <p><strong>Account Name:</strong> Digital Online Product Company Ltd.</p>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs Section -->
                    <div class="tabs-card">
                        <style>
                            .tabs-card {
                                background: #fff;
                                border-radius: 12px;
                                box-shadow: var(--shadow-light);
                                overflow: hidden;
                                transition: all 0.3s ease;
                            }
                            .tabs-card:hover { box-shadow: var(--shadow-hover); }
                            .nav-tabs {
                                background: #f8fafc;
                                padding: 10px;
                                display: flex;
                                justify-content: space-around;
                                border-bottom: none;
                            }
                            .nav-item { flex: 1; }
                            .nav-link {
                                color: var(--text-dark);
                                font-weight: 600;
                                padding: 10px;
                                border-radius: 8px;
                                transition: all 0.3s ease;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                gap: 6px;
                            }
                            .nav-link.active {
                                background: var(--primary-gradient);
                                color: #fff;
                            }
                            .nav-link:hover:not(.active) { color: #F26A00; }
                            .nav-link svg { width: 16px; height: 16px; fill: currentColor; }
                            .tab-content { padding: 20px; }
                            @media (max-width: 576px) {
                                .nav-link { padding: 8px; font-size: 0.85rem; }
                                .nav-link svg { width: 14px; height: 14px; }
                                .tab-content { padding: 15px; }
                            }
                        </style>
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item active">
                                <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2a10 10 0 110 20 10 10 0 010-20zm0 2a8 8 0 100 16 8 8 0 000-16zm2 5h-4a1 1 0 00-1 1v4a1 1 0 001 1h4a1 1 0 001-1v-4a1 1 0 00-1-1zm-1 4h-2v-2h2v2z"/></svg>
                                    Add Funds
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2a10 10 0 110 20 10 10 0 010-20zm0 2a8 8 0 100 16 8 8 0 000-16zm0 12a1 1 0 110-2 1 1 0 010 2zm0-4a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1z"/></svg>
                                    Funds History
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content" id="myTabContent">
                            <!-- Add Funds Tab -->
                            <div class="tab-pane fade active in" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <style>
                                    .alert { border-radius: 8px; padding: 12px; margin-bottom: 15px; font-size: 0.85rem; }
                                    .alert-success { background: #d1fae5; color: #065f46; }
                                    .alert-danger { background: #fee2e2; color: #991b1b; }
                                    .form-group { margin-bottom: 20px; }
                                    .form-group label {
                                        font-size: 0.95rem;
                                        font-weight: 600;
                                        color: var(--text-dark);
                                        margin-bottom: 6px;
                                    }
                                    .form-control {
                                        width: 100%;
                                        padding: 10px 12px;
                                        font-size: 0.9rem;
                                        border: 1px solid #d1d5db;
                                        border-radius: 6px;
                                        transition: all 0.3s ease;
                                    }
                                    .form-control:focus {
                                        border-color: #F26A00;
                                        box-shadow: 0 0 5px rgba(242, 106, 0, 0.2);
                                        outline: none;
                                    }
                                    .btn-primary {
                                        width: 100%;
                                        padding: 12px;
                                        background: var(--primary-gradient);
                                        color: #fff;
                                        font-size: 0.9rem;
                                        font-weight: 600;
                                        border: none;
                                        border-radius: 10px;
                                        transition: all 0.3s ease;
                                    }
                                    .btn-primary:hover:not(:disabled) {
                                        background: linear-gradient(135deg, #e65c00, #FF8C00);
                                        transform: translateY(-2px);
                                    }
                                    .btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }
                                    @media (max-width: 576px) {
                                        .form-group label { font-size: 0.9rem; }
                                        .form-control { font-size: 0.85rem; padding: 8px 10px; }
                                        .btn-primary { font-size: 0.85rem; padding: 10px; }
                                    }
                                </style>
                                @if(session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif
                                @if(session('error'))
                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                @endif
                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <form id="deposit-form" action="{{ route('deposits.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                                    <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                                    <div class="form-group">
                                        <label>Amount</label>
                                        <input type="number" name="amount" class="form-control" required min="2000" placeholder="Min 2000" step="0.01">
                                    </div>
                                    <div class="form-group">
                                        <label>Account Number</label>
                                        <input type="text" name="account_number" class="form-control" required placeholder="e.g., 1234567890" pattern="[0-9]{10}">
                                    </div>
                                    <div class="form-group">
                                        <label>Bank Name</label>
                                        <input type="text" name="bank_name" class="form-control" required placeholder="e.g., Access Bank">
                                    </div>
                                    <button type="submit" class="btn btn-primary" id="submit-btn">Submit</button>
                                </form>
                            </div>
                            <!-- Funds History Tab -->
                            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                <style>
                                    .table-wrapper { overflow-x: auto; }
                                    .table {
                                        width: 100%;
                                        border-collapse: collapse;
                                        background: #fff;
                                        border-radius: 8px;
                                        box-shadow: var(--shadow-light);
                                    }
                                    .table th, .table td {
                                        padding: 12px;
                                        font-size: 0.85rem;
                                        text-align: left;
                                    }
                                    .table th {
                                        background: var(--primary-gradient);
                                        color: #fff;
                                        font-weight: 600;
                                    }
                                    .table td { color: var(--text-muted); }
                                    .table tr:hover td { background: #f1f5f9; }
                                    .table .badge {
                                        padding: 5px 10px;
                                        border-radius: 12px;
                                        font-size: 0.75rem;
                                        font-weight: 600;
                                        color: #fff;
                                    }
                                    .badge-success { background: #22c55e; }
                                    .badge-warning { background: #facc15; color: var(--text-dark); }
                                    .badge-danger { background: #ef4444; }
                                    .table a { color: #F26A00; font-weight: 600; }
                                    .table a:hover { color: #e65c00; }
                                    .table-wrapper h3 {
                                        font-size: 1.3rem;
                                        font-weight: 700;
                                        color: #F26A00;
                                        margin-bottom: 15px;
                                        text-align: center;
                                    }
                                    @media (max-width: 768px) {
                                        .table th, .table td { font-size: 0.8rem; padding: 10px; }
                                        .table-wrapper h3 { font-size: 1.2rem; }
                                    }
                                </style>
                                <div class="table-wrapper">
                                    <h3>Deposit History</h3>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Receipt</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($deposits as $deposit)
                                                <tr>
                                                    <td>N{{ number_format($deposit->amount, 2) }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $deposit->status == 'approved' ? 'success' : ($deposit->status == 'pending' ? 'warning' : 'danger') }}">
                                                            {{ ucfirst($deposit->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($deposit->receipt)
                                                            <a href="{{ url('/receipt/' . basename($deposit->receipt)) }}" target="_blank">View</a>
                                                        @else
                                                            None
                                                        @endif
                                                    </td>
                                                    <td>{{ $deposit->created_at->format('d M, Y') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Guidelines -->
                <div class="col-sm-6" style="flex: 1; min-width: 300px;">
                    <div class="guidelines-card">
                        <style>
                            .guidelines-card {
                                background: #fff;
                                border-radius: 12px;
                                box-shadow: var(--shadow-light);
                                padding: 20px;
                                transition: all 0.3s ease;
                                border-top: 3px solid #F26A00;
                            }
                            .guidelines-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-hover); }
                            .guidelines-card h3 {
                                font-size: 1.3rem;
                                font-weight: 700;
                                color: #F26A00;
                                margin: 0 0 15px;
                            }
                            .guidelines-card ul, .guidelines-card ol {
                                list-style: none;
                                padding: 0;
                                font-size: 0.85rem;
                                color: var(--text-muted);
                            }
                            .guidelines-card li {
                                margin-bottom: 12px;
                                padding-left: 25px;
                                position: relative;
                            }
                            .guidelines-card li:before {
                                content: '\f058'; /* Font Awesome check-circle */
                                font-family: 'Font Awesome 5 Free';
                                font-weight: 900;
                                color: #F26A00;
                                position: absolute;
                                left: 0;
                                top: 2px;
                            }
                            .guidelines-card .support {
                                background: #fef3e8;
                                padding: 10px;
                                border-radius: 8px;
                                font-size: 0.8rem;
                                color: var(--text-dark);
                                text-align: center;
                                margin-top: 15px;
                            }
                            @media (max-width: 768px) {
                                .guidelines-card { padding: 15px; }
                                .guidelines-card h3 { font-size: 1.2rem; }
                                .guidelines-card ul, .guidelines-card ol { font-size: 0.8rem; }
                            }
                        </style>
                        <h3>How to Add Funds</h3>
                        <ol>
                            <li><strong>Access the Deposit Page:</strong> Navigate to the "Add Funds" section from the menu.</li>
                            <li><strong>View Account Details:</strong> Click "View Account" to see the company bank details.</li>
                            <li><strong>Make Payment:</strong> Transfer the desired amount (minimum N2000) to one of the provided accounts.</li>
                            <li><strong>Submit Deposit Form:</strong> Fill in the amount, account number, and bank name in the form, then submit.</li>
                        </ol>
                        <h3>Withdrawal Guidelines</h3>
                        <ul>
                            <li>Same method as deposit.</li>
                            <li>Processing: 1-5 days.</li>
                            <li>Min withdrawal: 2000.</li>
                            <li>Fees may apply.</li>
                            <li>Verify account to avoid delays.</li>
                            <li>N50000+ may need extra verification.</li>
                        </ul>
                        <div class="support">Contact support for issues.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://storage.perfectcdn.com/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://storage.perfectcdn.com/global/pco8i4n9s0y0addm.js"></script>
<script src="https://storage.perfectcdn.com/global/390i9ajd15jigwjb.js"></script>
<script src="https://storage.perfectcdn.com/global/qkirq6l56lrgfzy9.js"></script>
<script src="https://storage.perfectcdn.com/global/wao9zyzlls7zzfps.js"></script>
<script src="https://storage.perfectcdn.com/global/e58s7dl4mkuez0ms.js"></script>
<script src="https://storage.perfectcdn.com/a7f52f/782smoartsa7cjty.js"></script>
<script src="https://storage.perfectcdn.com/a7f52f/4iu5h77xc0qn955m.js"></script>
<script>
    window.modules.layouts = {"theme_id":1,"auth":1,"live":true,"csrftoken":"dOAnbVqgzicA5kVPAbgmsys1AFyrrr3MM39nPmpM_fhHkR4yC-G5Y0isGiJV53HQc1ItLOWc3v1QC1FPKBqZ1Q=="};
</script>
<script>
    // Dark Mode Toggle
    if (localStorage.getItem("darkMode") === "true") {
        $(".dark-mode-toggler input[name=dark_mode_toggler]").prop('checked', true);
        document.documentElement.setAttribute("data-theme", "dark");
    }
    $(document).on("change", '.dark-mode-toggler input[type="checkbox"]', function () {
        $(this).is(":checked")
            ? (document.documentElement.setAttribute("data-theme", "dark"), localStorage.setItem("darkMode", "true"))
            : (document.documentElement.removeAttribute("data-theme"), localStorage.setItem("darkMode", "false"));
    });

    // Form Submission
    document.getElementById('deposit-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const form = this;
        const amount = form.amount.value;
        const accountNumber = form.account_number.value;
        const bankName = form.bank_name.value;
        const submitBtn = document.getElementById('submit-btn');

        if (amount < 2000) {
            Swal.fire({ icon: 'warning', title: 'Invalid Amount', text: 'Minimum deposit is N2000.', confirmButtonColor: '#F26A00', customClass: { popup: 'swal2-popup' } });
            return;
        }
        if (!/^\d{10}$/.test(accountNumber)) {
            Swal.fire({ icon: 'warning', title: 'Invalid Account', text: 'Must be 10 digits.', confirmButtonColor: '#F26A00', customClass: { popup: 'swal2-popup' } });
            return;
        }

        Swal.fire({
            title: 'Confirm Deposit',
            html: `<p><strong>Amount:</strong> N${amount}</p><p><strong>Account:</strong> ${accountNumber}</p><p><strong>Bank:</strong> ${bankName}</p><p>Proceed?</p>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No',
            confirmButtonColor: '#F26A00',
            cancelButtonColor: '#d1d5db',
            customClass: { popup: 'swal2-popup' }
        }).then((result) => {
            if (result.isConfirmed) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';
                form.submit();
            }
        });
    });

    // Copy Account Number
    function copyAccountNumber(accountId) {
        const accountNumber = document.getElementById(accountId).textContent;
        navigator.clipboard.writeText(accountNumber).then(() => {
            Swal.fire({ icon: 'success', title: 'Copied!', text: 'Account number copied to clipboard.', confirmButtonColor: '#F26A00', customClass: { popup: 'swal2-popup' } });
        }).catch(() => {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to copy account number.', confirmButtonColor: '#F26A00', customClass: { popup: 'swal2-popup' } });
        });
    }
</script>

<style>
    .swal2-popup {
        font-size: 0.9rem !important;
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--shadow-light);
    }
    .swal2-title { font-size: 1.3rem !important; }
    .swal2-html-container { font-size: 0.9rem !important; }
</style>

@endsection