@extends('layouts.app4')

@section('content')
    <!-- Main Content -->
    <main class="main-content mt-4">
        <div class="container" style="margin-top:2rem;">
            <div class="dashboard-header">
                <h1>Admin Dashboard</h1>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3>Total Users</h3>
                    <p>{{ number_format($totalUsers) }}</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-money-check-alt"></i>
                    <h3>Total Deposits</h3>
                    <p>N{{ number_format($totalDeposits, 2) }}</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-wallet"></i>
                    <h3>Total Withdrawals</h3>
                    <p>N{{ number_format($totalWithdrawals, 2) }}</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Pending Actions</h3>
                    <p>{{ number_format($pendingActions) }}</p>
                </div>
            </div>

            <!-- Users Table -->
            <div class="users-table-section">
                <h2>All Users</h2>
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Deposit</th>
                            <th>Withdrawal</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>N{{ number_format($user->deposits->sum('amount'), 2) }}</td>
                                <td>N{{ number_format($user->withdrawals->sum('amount'), 2) }}</td>
                                <td>{{ ucfirst($user->status) }}</td>
                                <td>
                                    <form action="{{ route('admin.suspend', $user->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="action-btn suspend-btn">
                                            <i class="fas fa-ban"></i> {{ $user->status === 'active' ? 'Suspend' : 'Reactivate' }}
                                        </button>
                                    </form>
                                    <button class="action-btn email-btn" onclick="showEmailModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}')">
                                        <i class="fas fa-envelope"></i> Email
                                    </button>
                                    <button class="action-btn view-btn" onclick="showProfileModal({{ $user->id }})">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Chart Section -->
            <div class="chart-section" id="chartSection">
                <h2 onclick="toggleChartSection()">Activity Overview <i class="fas fa-chevron-down"></i></h2>
                <div class="chart-container">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>
        </div>
    </main>

    <!-- Modals -->
    <!-- Email Modal (Individual) -->
    <div class="modal" id="emailModal">
        <div class="modal-content">
            <div class="modal-header">
                <span>Send Email</span>
                <button class="modal-close" onclick="hideModal('emailModal')">×</button>
            </div>
            <div class="modal-body">
                <form id="emailForm" method="POST" action="{{ route('admin.sendEmail') }}">
                    @csrf
                    <p><strong>To:</strong> <span id="emailUserName"></span> (<span id="emailUserEmail"></span>)</p>
                    <input type="hidden" name="email" id="emailInput" value="">
                    <input type="text" name="subject" placeholder="Subject" required>
                    <textarea name="message" placeholder="Type your message here..." required></textarea>
                    <button type="submit" class="action-btn email-btn"><i class="fas fa-paper-plane"></i> Send</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Email All Modal -->
    <div class="modal" id="emailAllModal">
        <div class="modal-content">
            <div class="modal-header">
                <span>Send Email to All Users</span>
                <button class="modal-close" onclick="hideModal('emailAllModal')">×</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.email') }}" method="POST">
                    @csrf
                    <input type="text" name="subject" placeholder="Subject" required>
                    <textarea name="message" placeholder="Type your message here..." required></textarea>
                    <button type="submit" class="action-btn email-btn"><i class="fas fa-paper-plane"></i> Send to All</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="modal" id="profileModal">
        <div class="modal-content">
            <div class="modal-header">
                <span>User Profile</span>
                <button class="modal-close" onclick="hideModal('profileModal')">×</button>
            </div>
            <div class="modal-body" id="profileModalBody">
                <!-- Dynamic content loaded via JS -->
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function showEmailModal(userId, name, email) {
            // Ensure modal elements exist
            const emailInput = document.getElementById('emailInput');
            const emailUserName = document.getElementById('emailUserName');
            const emailUserEmail = document.getElementById('emailUserEmail');
            const emailModal = document.getElementById('emailModal');

            if (!emailInput || !emailUserName || !emailUserEmail || !emailModal) {
                console.error('Modal elements not found');
                alert('Error: Modal elements not found');
                return;
            }

            // Populate modal fields
            emailUserName.textContent = name;
            emailUserEmail.textContent = email;
            emailInput.value = email;
            emailModal.style.display = 'block';

            // Debug: Log the email to ensure it's set
            console.log('Email set to:', emailInput.value);
        }

        function hideModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = 'none';
            }
            const emailForm = document.getElementById('emailForm');
            if (emailForm && modalId === 'emailModal') {
                emailForm.reset();
                document.getElementById('emailUserName').textContent = '';
                document.getElementById('emailUserEmail').textContent = '';
                document.getElementById('emailInput').value = '';
            }
        }

        document.getElementById('emailForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const formData = new FormData(form);

            // Debug: Log form data to ensure email is included
            console.log('Form data:');
            for (let pair of formData.entries()) {
                console.log(pair[0] + ': ' + pair[1]);
            }

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    hideModal('emailModal');
                } else {
                    alert(data.message || 'Failed to send email: ' + JSON.stringify(data.errors));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while sending the email: ' + error.message);
            });
        });
    </script>
@endsection