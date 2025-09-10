@extends('layouts.app3')

@section('content')
<head>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for copy icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<div id="page-wrapper" class="bg-light py-5">
    <div class="container-fluid addfunds" style="max-width: 1200px;">
        <style>
            :root {
                --primary-color: #F26A00;
                --secondary-color: #fffaf0;
                --text-color: #2f2f2f;
                --border-color: #e0e0e0;
                --shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Poppins', sans-serif;
                color: var(--text-color);
                background: linear-gradient(145deg, #fff5e6, #ffe8cc);
            }

            /* Card Styles */
            .card {
                border: none;
                border-radius: 15px;
                background: #fff;
                box-shadow: var(--shadow);
                transition: transform 0.3s ease;
            }

            .card:hover {
                transform: translateY(-5px);
            }

            .card-header {
                background: linear-gradient(135deg, var(--primary-color), #ff8c00);
                color: #fff;
                border-radius: 15px 15px 0 0;
                padding: clamp(15px, 3vw, 20px);
                font-weight: 600;
                font-size: clamp(1.2rem, 2.5vw, 1.4rem);
            }

            .card-body {
                padding: clamp(20px, 4vw, 30px);
            }

            /* Balance Display */
            .balance-display {
                text-align: center;
                font-size: clamp(1rem, 2.5vw, 1.2rem);
            }

            .balance-display b {
                font-weight: 700;
                color: var(--primary-color);
            }

            /* Account Details */
            .account-details-tabs .nav-link {
                color: var(--primary-color);
                font-weight: 500;
                padding: clamp(10px, 2vw, 12px) clamp(20px, 3vw, 30px);
                border: none;
                border-radius: 10px 10px 0 0;
            }

            .account-details-tabs .nav-link.active {
                background: var(--primary-color);
                color: #fff;
            }

            .account-details-grid {
                display: grid;
                gap: clamp(15px, 2vw, 20px);
            }

            .account-details-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: clamp(10px, 1.5vw, 12px);
                border-bottom: 1px solid var(--border-color);
                font-size: clamp(0.9rem, 2vw, 1rem);
            }

            .account-details-item label {
                font-weight: 600;
                color: var(--text-color);
            }

            .account-details-item span {
                color: #555;
            }

            .copy-btn {
                background: var(--primary-color);
                color: #fff;
                border: none;
                padding: clamp(8px, 1.5vw, 10px);
                border-radius: 8px;
                font-size: clamp(0.85rem, 1.8vw, 0.95rem);
                display: inline-flex;
                align-items: center;
                gap: 6px;
                transition: background 0.3s ease, transform 0.3s ease;
            }

            .copy-btn:hover {
                background: #e65c00;
                transform: scale(1.05);
            }

            /* Tabs for Upload/History */
            .action-tabs .nav-link {
                color: var(--primary-color);
                font-weight: 500;
                padding: clamp(10px, 2vw, 12px) clamp(20px, 3vw, 30px);
                border: none;
            }

            .action-tabs .nav-link.active {
                background: var(--secondary-color);
                color: var(--primary-color);
                border-bottom: 3px solid var(--primary-color);
            }

            /* Form */
            .form-group {
                margin-bottom: clamp(15px, 2.5vw, 20px);
            }

            .form-group label {
                font-weight: 600;
                font-size: clamp(0.95rem, 2vw, 1.1rem);
                margin-bottom: 8px;
                display: block;
            }

            .form-group input[type="file"] {
                width: 100%;
                padding: clamp(10px, 2vw, 12px);
                border: 2px dashed var(--primary-color);
                border-radius: 10px;
                background: var(--secondary-color);
                font-size: clamp(0.85rem, 1.8vw, 1rem);
            }

            .btn-primary {
                background: var(--primary-color);
                border: none;
                padding: clamp(12px, 2.5vw, 15px);
                border-radius: 25px;
                width: 100%;
                max-width: 300px;
                color: #fff;
                font-weight: 600;
                font-size: clamp(1rem, 2.2vw, 1.2rem);
                transition: background 0.3s ease;
            }

            .btn-primary:hover {
                background: #e65c00;
            }

            /* Table */
            .table {
                border-radius: 10px;
                overflow: hidden;
            }

            .table th {
                background: var(--primary-color);
                color: #fff;
                font-weight: 600;
                padding: clamp(10px, 2vw, 15px);
            }

            .table td {
                padding: clamp(10px, 2vw, 15px);
                font-size: clamp(0.85rem, 1.8vw, 1rem);
            }

            .badge {
                padding: clamp(5px, 1vw, 7px) clamp(8px, 1.5vw, 12px);
                border-radius: 12px;
                font-size: clamp(0.8rem, 1.6vw, 0.9rem);
            }

            .badge-success { background: #28a745; }
            .badge-warning { background: #ffc107; color: #2f2f2f; }
            .badge-danger { background: #dc3545; }

            /* Guidelines */
            .guidelines ul {
                list-style: none;
                padding: 0;
                margin-bottom: clamp(15px, 2.5vw, 20px);
            }

            .guidelines li {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: clamp(10px, 2vw, 15px);
                font-size: clamp(0.85rem, 1.8vw, 1rem);
                color: #444;
            }

            .guidelines p {
                background: var(--secondary-color);
                padding: clamp(10px, 2vw, 15px);
                border-radius: 10px;
                font-size: clamp(0.8rem, 1.6vw, 0.95rem);
                color: #555;
                border: 1px dashed var(--primary-color);
            }

            /* Responsive Design */
            @media (max-width: 992px) {
                .row {
                    flex-direction: column;
                    gap: 20px;
                }
            }

            @media (max-width: 768px) {
                #page-wrapper {
                    padding: 15px;
                }
                .action-tabs .nav-link {
                    padding: 8px 15px;
                    font-size: 0.9rem;
                }
                .table {
                    min-width: 600px;
                }
                .account-details-tabs .nav {
                    flex-direction: column;
                }
                .account-details-tabs .nav-link {
                    border-radius: 10px !important;
                    width: 100%;
                    text-align: center;
                }
            }

            @media (max-width: 480px) {
                #page-wrapper {
                    padding: 10px;
                }
                .card-header {
                    font-size: 1.1rem;
                }
                .account-details-item {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 8px;
                }
                .copy-btn {
                    width: 100%;
                    justify-content: center;
                }
                .btn-primary {
                    max-width: 100%;
                }
            }
        </style>

        <div class="row g-4">
            <!-- Left Column: Balance & Account Details -->
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-header">
                        Your Balance
                    </div>
                    <div class="card-body balance-display">
                        <p>
                            Hey <b>{{ auth()->user()->name }}</b>, Your Balance: 
                            <b>N{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->sum('total'), 2) }}</b>
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        Deposit Account Details
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-tabs account-details-tabs mb-3" id="accountTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="moniepoint-tab" data-bs-toggle="tab" href="#moniepoint" role="tab">Monie Point</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="globus-tab" data-bs-toggle="tab" href="#globus" role="tab">Globus Bank</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <!-- Monie Point Account -->
                            <div class="tab-pane fade show active" id="moniepoint" role="tabpanel">
                                <div class="account-details-grid">
                                    <div class="account-details-item">
                                        <label>Bank</label>
                                        <span>Monie Point</span>
                                    </div>
                                    <div class="account-details-item">
                                        <label>Account Name</label>
                                        <span>Digitalonline Products Ventures</span>
                                    </div>
                                    <div class="account-details-item">
                                        <label>Account Number</label>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <span id="accountNumberMonie">5055806260</span>
                                            <button class="copy-btn" onclick="copyText('accountNumberMonie')" aria-label="Copy account number">
                                                <i class="fas fa-copy"></i> Copy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Globus Bank Account -->
                            <div class="tab-pane fade" id="globus" role="tabpanel">
                                <div class="account-details-grid">
                                    <div class="account-details-item">
                                        <label>Bank</label>
                                        <span>Globus Bank</span>
                                    </div>
                                    <div class="account-details-item">
                                        <label>Account Name</label>
                                        <span>Digital Online Product Company Ltd.</span>
                                    </div>
                                    <div class="account-details-item">
                                        <label>Account Number</label>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <span id="accountNumberGlobus">1000404816</span>
                                            <button class="copy-btn" onclick="copyText('accountNumberGlobus')" aria-label="Copy account number">
                                                <i class="fas fa-copy"></i> Copy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Actions & Guidelines -->
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-header">
                        Manage Deposits
                    </div>
                    <div class="card-body">
                        <ul class="nav navigated nav-tabs action-tabs mb-3" id="actionTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="upload-tab" data-bs-toggle="tab" href="#upload" role="tab">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 2v20M2 12h20"></path>
                                    </svg> Upload Receipt
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="history-tab" data-bs-toggle="tab" href="#history" role="tab">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 5v4l3 3"></path>
                                    </svg> Funds History
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <!-- Upload Receipt Tab -->
                            <div class="tab-pane fade show active" id="upload" role="tabpanel">
                                @if(session('success'))
                                    <div class="alert alert-success rounded-3 mb-3">{{ session('success') }}</div>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger rounded-3 mb-3">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('deposit.uploadReceipt', $deposit->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group">
                                        <label>Upload Receipt</label>
                                        <input type="file" name="receipt" class="form-control" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Upload Receipt</button>
                                </form>
                            </div>
                            <!-- Funds History Tab -->
                            <div class="tab-pane fade" id="history" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-striped">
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
                                                           Narrated <a href="{{ asset('storage/' . $deposit->receipt) }}" target="_blank" style="color: var(--primary-color);">View</a>
                                                        @else
                                                            Not uploaded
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

                <div class="card guidelines">
                    <div class="card-header">
                        Receipt Upload Guidelines
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)" stroke-width="2">
                                    <path d="M5 13l4 4L19 7"></path>
                                </svg>
                                Upload proof of payment after deposit.
                            </li>
                            <li>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)" stroke-width="2">
                                    <path d="M5 13l4 4L19 7"></path>
                                </svg>
                                Ensure receipt shows transaction ID, amount, and date.
                            </li>
                            <li>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)" stroke-width="2">
                                    <path d="M5 13l4 4L19 7"></path>
                                </svg>
                                Accepted formats: JPG, PNG, PDF (Max 5MB).
                            </li>
                            <li>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)" stroke-width="2">
                                    <path d="M5 13l4 4L19 7"></path>
                                </svg>
                                Verification takes 1-3 hours after upload.
                            </li>
                        </ul>
                        <p>Contact support for any upload issues.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Copy to Clipboard Script -->
<script>
    function copyText(elementId) {
        const element = document.getElementById(elementId);
        const text = element.textContent || element.value;
        navigator.clipboard.writeText(text).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Copied!',
                text: 'Account number copied to clipboard',
                timer: 1500,
                showConfirmButton: false,
                background: 'var(--secondary-color)',
                iconColor: 'var(--primary-color)',
                customClass: {
                    title: 'swal-title',
                    content: 'swal-text'
                }
            });
        }).catch(err => {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to copy text',
                timer: 1500,
                showConfirmButton: false,
                background: 'var(--secondary-color)',
                iconColor: '#dc3545'
            });
        });
    }
</script>

<!-- Success/Error Alerts -->
@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false,
            background: 'var(--secondary-color)',
            iconColor: 'var(--primary-color)'
        });
    </script>
@endif

@if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: "{{ session('error') }}",
            timer: 3000,
            showConfirmButton: false,
            background: 'var(--secondary-color)',
            iconColor: '#dc3545'
        });
    </script>
@endif

<!-- Bootstrap 5 JS (for tabs) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .swal-title { font-family: 'Poppins', sans-serif; color: var(--text-color); }
    .swal-text { font-family: 'Poppins', sans-serif; color: #555; }
</style>

@endsection