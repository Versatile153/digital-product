@extends('layouts.app3')

@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #F26A00, #FF8C00);
        --shadow-light: 0 6px 20px rgba(0, 0, 0, 0.08);
        --shadow-hover: 0 10px 30px rgba(0, 0, 0, 0.12);
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --bg-light: #f1f5f9;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background: var(--bg-light);
        min-height: 100vh;
        overflow-x: hidden;
        color: var(--text-dark);
    }
    .withdraw-section {
        padding: 40px 15px;
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        justify-items: center;
    }
    .withdraw-title {
        font-size: clamp(1.8rem, 5vw, 2.5rem);
        font-weight: 700;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
        margin: 1.5rem 0 2rem;
        grid-column: 1 / -1;
        animation: fadeIn 1s ease;
    }

    /* Investment Card */
    .investment-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: var(--shadow-light);
        padding: clamp(20px, 4vw, 30px);
        width: 100%;
        max-width: 480px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .investment-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }
    .investment-header {
        font-size: clamp(1.4rem, 3vw, 1.6rem);
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 20px;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .investment-details {
        font-size: clamp(0.8rem, 2vw, 0.9rem);
        color: var(--text-muted);
    }
    .investment-details p {
        margin: 8px 0;
    }
    .investment-details strong {
        color: var(--text-dark);
    }
    .withdraw-btn {
        width: 100%;
        padding: 10px;
        background: var(--primary-gradient);
        color: #fff;
        font-size: clamp(0.9rem, 2.5vw, 1rem);
        font-weight: 600;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .withdraw-btn:hover {
        background: linear-gradient(135deg, #e65c00, #FF8C00);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(242, 106, 0, 0.3);
    }
    .withdraw-btn:disabled {
        background: #d1d5db;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    .not-mature {
        font-size: clamp(0.8rem, 2vw, 0.9rem);
        color: #f59e0b;
        text-align: center;
        margin-top: 15px;
    }

    /* Guidelines Card */
    .guidelines-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: var(--shadow-light);
        padding: clamp(20px, 4vw, 30px);
        width: 100%;
        max-width: 600px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .guidelines-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }
    .guidelines-header {
        font-size: clamp(1.4rem, 3vw, 1.6rem);
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 20px;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .guidelines-list {
        list-style: none;
        padding: 0;
        font-size: clamp(0.8rem, 2vw, 0.9rem);
        color: var(--text-muted);
    }
    .guidelines-list li {
        margin-bottom: 12px;
        padding-left: 28px;
        position: relative;
        transition: color 0.3s ease;
    }
    .guidelines-list li:hover {
        color: var(--text-dark);
    }
    .guidelines-list li:before {
        content: '\f00c';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        color: #F26A00;
        position: absolute;
        left: 0;
        top: 2px;
        font-size: 1rem;
    }

    /* History Card */
    .history-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: var(--shadow-light);
        padding: clamp(20px, 4vw, 30px);
        width: 100%;
        max-width: 600px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .history-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }
    .history-header {
        font-size: clamp(1.4rem, 3vw, 1.6rem);
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 20px;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .history-table-wrapper {
        overflow-x: auto;
    }
    .history-table {
        width: 100%;
        border-collapse: collapse;
        font-size: clamp(0.8rem, 2vw, 0.9rem);
        color: var(--text-muted);
    }
    .history-table th, .history-table td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        min-width: 80px;
    }
    .history-table th {
        font-weight: 600;
        color: var(--text-dark);
    }
    .history-table tr:hover {
        background: #f9fafb;
    }
    .status-pending { color: #f59e0b; font-weight: 500; }
    .status-approved { color: #10b981; font-weight: 500; }
    .status-rejected { color: #ef4444; font-weight: 500; }
    .history-items {
        display: none;
    }
    .history-item {
        background: #fff;
        border-radius: 8px;
        box-shadow: var(--shadow-light);
        padding: 15px;
        margin-bottom: 15px;
        font-size: clamp(0.8rem, 2vw, 0.9rem);
        color: var(--text-muted);
    }
    .history-item p {
        margin: 5px 0;
    }
    .history-item strong {
        color: var(--text-dark);
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .withdraw-section {
            grid-template-columns: 1fr;
            padding: 30px 10px;
        }
    }
    @media (max-width: 768px) {
        .withdraw-title { margin: 1rem 0 1.5rem; }
        .investment-card, .guidelines-card, .history-card { padding: 20px; }
        .history-table-wrapper { display: none; }
        .history-items { display: block; }
    }
    @media (max-width: 576px) {
        .withdraw-section { padding: 20px 10px; }
        .investment-card, .guidelines-card, .history-card { padding: 15px; }
        .withdraw-btn { padding: 8px; }
        .history-item { padding: 12px; }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
</style>

<div class="withdraw-section">
    <h3 class="withdraw-title">Your Investments</h3>

    <!-- Investments List -->
    @php
        $investments = App\Models\Investment::where('user_id', auth()->id())->get();
    @endphp
    @if($investments->isEmpty())
        <div class="investment-card">
            <p style="color: var(--text-muted); text-align: center;">You have no investments yet.</p>
        </div>
    @else
        @foreach($investments as $investment)
            <div class="investment-card">
                <h4 class="investment-header">{{ ucfirst($investment->package) }} Package</h4>
                <div class="investment-details">
                    <p><strong>Invested Amount:</strong> ₦{{ number_format($investment->investment_amount, 2) }}</p>
                    <p><strong>Total (with Earnings):</strong> ₦{{ number_format($investment->total, 2) }}</p>
                    <p><strong>Start Date:</strong> {{ $investment->start_date->format('M d, Y') }}</p>
                    <p><strong>End Date:</strong> {{ $investment->end_date->format('M d, Y') }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($investment->status) }}</p>
                </div>
                @if($investment->status == 'completed' && $investment->start_date->diffInDays(now()) >= 5 && $investment->total > 0)
                    <form action="{{ route('withdraw.submit', $investment->id) }}" method="POST" class="withdraw-form-{{ $investment->id }}">
                        @csrf
                        <button type="button" class="withdraw-btn" onclick="confirmWithdrawal({{ $investment->id }}, {{ $investment->total }})">Withdraw</button>
                    </form>
                @elseif($investment->start_date->diffInDays(now()) < 5)
                    <div class="not-mature">Investment not yet mature</div>
                @else
                    <button class="withdraw-btn" disabled>Pending/Completed</button>
                @endif
            </div>
        @endforeach
    @endif

    <!-- Guidelines Card -->
    <div class="guidelines-card">
        <h5 class="guidelines-header">Withdrawal Guidelines</h5>
        <ul class="guidelines-list">
            <li>Only investments completed after 5 days can be withdrawn.</li>
            <li>Maintain at least ₦500 in total completed investments after withdrawal.</li>
            <li>Withdrawals are processed during business hours (9 AM to 5 PM).</li>
            <li>Ensure all bank details are correct before submission.</li>
            <li>Requests are reviewed and processed within 1-3 business days.</li>
            <li>Withdrawal requests cannot be canceled.</li>
        </ul>
    </div>

    <!-- Withdrawal History Card -->
    <div class="history-card">
        <h5 class="history-header">Withdrawal History</h5>
        @if($withdrawals->isEmpty())
            <p style="color: var(--text-muted); text-align: center;">No withdrawal history available.</p>
        @else
            <div class="history-table-wrapper">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Account Number</th>
                            <th>Bank Name</th>
                            <th>Account Name</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($withdrawals as $withdrawal)
                            <tr>
                                <td>{{ $withdrawal->created_at->format('M d, Y') }}</td>
                                <td>₦{{ number_format($withdrawal->amount, 2) }}</td>
                                <td>{{ $withdrawal->account_number }}</td>
                                <td>{{ $withdrawal->bank_name }}</td>
                                <td>{{ $withdrawal->account_name }}</td>
                                <td class="status-{{ strtolower($withdrawal->status) }}">{{ ucfirst($withdrawal->status) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="history-items">
                @foreach($withdrawals as $withdrawal)
                    <div class="history-item">
                        <p><strong>Date:</strong> {{ $withdrawal->created_at->format('M d, Y') }}</p>
                        <p><strong>Amount:</strong> ₦{{ number_format($withdrawal->amount, 2) }}</p>
                        <p><strong>Account Number:</strong> {{ $withdrawal->account_number }}</p>
                        <p><strong>Bank Name:</strong> {{ $withdrawal->bank_name }}</p>
                        <p><strong>Account Name:</strong> {{ $withdrawal->account_name }}</p>
                        <p><strong>Status:</strong> <span class="status-{{ strtolower($withdrawal->status) }}">{{ ucfirst($withdrawal->status) }}</span></p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmWithdrawal(investmentId, total) {
        Swal.fire({
            title: 'Confirm Withdrawal',
            html: `
                <div style="text-align: left; font-size: clamp(0.9rem, 2vw, 1rem);">
                    <p><strong>Amount:</strong> ₦${total.toLocaleString('en-NG', { minimumFractionDigits: 2 })}</p>
                    <p>Please provide your bank details to proceed:</p>
                    <input type="text" id="account_number" class="swal2-input" placeholder="Account Number" required>
                    <input type="text" id="bank_name" class="swal2-input" placeholder="Bank Name" required>
                    <input type="text" id="account_name" class="swal2-input" placeholder="Account Name" required>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Submit',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#F26A00',
            cancelButtonColor: '#d1d5db',
            preConfirm: () => {
                const accountNumber = Swal.getPopup().querySelector('#account_number').value;
                const bankName = Swal.getPopup().querySelector('#bank_name').value;
                const accountName = Swal.getPopup().querySelector('#account_name').value;
                if (!accountNumber || !bankName || !accountName) {
                    Swal.showValidationMessage('All bank details are required.');
                    return false;
                }
                return { accountNumber, bankName, accountName };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.querySelector(`.withdraw-form-${investmentId}`);
                form.innerHTML += `
                    <input type="hidden" name="account_number" value="${result.value.accountNumber}">
                    <input type="hidden" name="bank_name" value="${result.value.bankName}">
                    <input type="hidden" name="account_name" value="${result.value.accountName}">
                `;
                form.submit();
            }
        });
    }

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: @json(session('error')),
            confirmButtonColor: '#F26A00'
        });
    @endif
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: @json(session('success')),
            confirmButtonColor: '#F26A00'
        });
    @endif
</script>

<style>
    .swal2-popup {
        border-radius: 12px;
        padding: 15px;
        box-shadow: var(--shadow-light);
    }
    .swal2-title {
        font-size: clamp(1.2rem, 3vw, 1.4rem) !important;
        color: var(--text-dark);
    }
    .swal2-html-container {
        font-size: clamp(0.9rem, 2vw, 1rem) !important;
    }
    .swal2-input {
        margin-bottom: 10px;
        width: 100%;
        padding: 8px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
    }
</style>

@endsection