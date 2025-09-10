@extends('layouts.app1')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container py-5">
    <h3 class="text-center mb-4">Your Investments</h3>

    <!-- Success/Error Alerts -->
    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: @json(session('error')),
                customClass: { popup: 'swal-popup' },
                timer: 6000,
                timerProgressBar: true,
                showConfirmButton: false
            });
        </script>
    @endif
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: @json(session('success')),
                customClass: { popup: 'swal-popup' },
                timer: 6000,
                timerProgressBar: true,
                showConfirmButton: false
            });
        </script>
    @endif

    <!-- Investments List -->
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card shadow-lg border-0 rounded">
                <div class="card-body p-4">
                    @php
                        $investments = App\Models\Investment::where('user_id', auth()->id())->get();
                    @endphp
                    @if($investments->isEmpty())
                        <p class="text-center text-muted">You have no investments yet.</p>
                    @else
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Package</th>
                                    <th>Amount</th>
                                    <th>Total</th>
                                    <th>Start Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($investments as $investment)
                                    <tr>
                                        <td>{{ ucfirst($investment->package) }}</td>
                                        <td>₦{{ number_format($investment->investment_amount, 2) }}</td>
                                        <td>₦{{ number_format($investment->total, 2) }}</td>
                                        <td>{{ $investment->start_date->format('M d, Y') }}</td>
                                        <td>{{ ucfirst($investment->status) }}</td>
                                        <td>
                                            @if($investment->status == 'completed' && $investment->start_date->diffInDays(now()) >= 5 && $investment->total > 0)
                                                <form action="{{ route('withdraw.submit', $investment->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="button" class="btn btn-sm text-white" style="background:#F26A00;" onclick="confirmWithdrawal(this, {{ $investment->id }}, {{ $investment->total }})">Withdraw</button>
                                                </form>
                                            @elseif($investment->start_date->diffInDays(now()) < 5)
                                                <span class="text-muted">Not yet mature</span>
                                            @else
                                                <span class="text-muted">Pending/Completed</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawal Guidelines -->
    <div class="row mt-5">
        <div class="col-lg-8 col-md-10 mx-auto">
            <div class="card shadow-lg border-0 rounded">
                <div class="card-body p-4">
                    <h5 class="mb-3">Withdrawal Guidelines</h5>
                    <ul class="list-group list-group-flush" style="font-size:15px;">
                        <li class="list-group-item">Only investments completed after 5 days can be withdrawn.</li>
                        <li class="list-group-item">Maintain at least ₦500 in total active investments after withdrawal.</li>
                        <li class="list-group-item">Withdrawals are processed during business hours (9 AM to 5 PM).</li>
                        <li class="list-group-item">Ensure bank details are correct before submission.</li>
                        <li class="list-group-item">Requests are reviewed and processed within 1-3 business days.</li>
                        <li class="list-group-item">Withdrawal requests cannot be canceled.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmWithdrawal(button, investmentId, total) {
        Swal.fire({
            title: 'Confirm Withdrawal',
            html: `<p><strong>Amount:</strong> ₦${total.toLocaleString('en-NG', { minimumFractionDigits: 2 })}</p>
                   <p>Please provide your bank details to proceed.</p>
                   <input type="text" id="account_number" class="swal2-input" placeholder="Account Number" required>
                   <input type="text" id="bank_name" class="swal2-input" placeholder="Bank Name" required>
                   <input type="text" id="account_name" class="swal2-input" placeholder="Account Name" required>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Submit',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#F26A00',
            preConfirm: () => {
                const accountNumber = Swal.getPopup().querySelector('#account_number').value;
                const bankName = Swal.getPopup().querySelector('#bank_name').value;
                const accountName = Swal.getPopup().querySelector('#account_name').value;

                if (!accountNumber || !bankName || !accountName) {
                    Swal.showValidationMessage('Please fill in all bank details.');
                    return false;
                }
                return { accountNumber, bankName, accountName };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = button.closest('form');
                form.innerHTML += `
                    <input type="hidden" name="account_number" value="${result.value.accountNumber}">
                    <input type="hidden" name="bank_name" value="${result.value.bankName}">
                    <input type="hidden" name="account_name" value="${result.value.accountName}">
                `;
                form.submit();
            }
        });
    }
</script>

<style>
    .swal-popup {
        font-size: 14px !important;
        border-radius: 10px;
        padding: 20px;
    }
    .swal2-input {
        margin-bottom: 10px;
        width: 100%;
    }
    .table th, .table td {
        vertical-align: middle;
    }
</style>

@endsection