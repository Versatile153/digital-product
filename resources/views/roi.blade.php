@extends('layouts.app3')

@section('content')
<!-- Include Chart.js for graphical statistics -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* Base Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        background: linear-gradient(135deg, #F9FAFB 0%, #EDE9FE 100%);
        color: #1F2937;
        font-family: 'Poppins', sans-serif;
        line-height: 1.6;
        overflow-x: hidden;
    }
    .container {
        max-width: 1300px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* ROI Section */
    .roi-section {
        padding: 100px 0;
        background: #FFFFFF;
        min-height: 100vh;
    }
    .roi-section h1 {
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 700;
        color: #F26A00;
        text-align: center;
        margin-bottom: 60px;
        text-transform: uppercase;
        position: relative;
    }
    .roi-section h1::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 5px;
        background: #551A8A;
        border-radius: 3px;
    }

    /* Statistics Section */
    .stats-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }
    .stat-card {
        background: #F9FAFB;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        padding: 25px;
        text-align: center;
        transition: transform 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .stat-card h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #551A8A;
        margin-bottom: 15px;
    }
    .stat-card p {
        font-size: 1.75rem;
        font-weight: 700;
        color: #F26A00;
        margin-bottom: 10px;
    }
    .withdraw-link {
        display: inline-block;
        background: #F26A00;
        color: #FFFFFF;
        padding: 8px 20px;
        border-radius: 25px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-top: 10px;
    }
    .withdraw-link:hover {
        background: #E55A00;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(242, 106, 0, 0.3);
    }
    .withdraw-note {
        font-size: 0.9rem;
        color: #6B7280;
        margin-top: 10px;
    }

    /* Chart Section */
    .chart-section {
        background: #F9FAFB;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        padding: 30px;
        margin-bottom: 60px;
    }
    .chart-section canvas {
        max-width: 100%;
    }

    /* Investment Table */
    .investment-table {
        background: #F9FAFB;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        padding: 30px;
        overflow-x: auto;
    }
    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .table thead th {
        background: #551A8A;
        color: #FFFFFF;
        font-weight: 600;
        font-size: 1.1rem;
        padding: 15px;
        text-align: left;
        border-bottom: 2px solid #F26A00;
    }
    .table thead th:first-child {
        border-top-left-radius: 10px;
    }
    .table thead th:last-child {
        border-top-right-radius: 10px;
    }
    .table tbody tr {
        transition: all 0.3s ease;
    }
    .table tbody tr:hover {
        background: #EDE9FE;
        transform: translateY(-2px);
    }
    .table tbody td {
        padding: 15px;
        font-size: 1rem;
        color: #4B5563;
        border-bottom: 1px solid #E5E7EB;
    }
    .table tbody tr:last-child td {
        border-bottom: none;
    }
    .status-active {
        color: #F26A00;
        font-weight: 600;
    }
    .status-inactive {
        color: #6B7280;
        font-weight: 600;
    }

    /* No Investments Message */
    .no-investments {
        text-align: center;
        padding: 40px;
        background: #F9FAFB;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
    }
    .no-investments p {
        font-size: 1.25rem;
        color: #6B7280;
        margin-bottom: 20px;
    }
    .invest-btn {
        background: #F26A00;
        color: #FFFFFF;
        padding: 12px 30px;
        border-radius: 25px;
        font-size: 1.1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .invest-btn:hover {
        background: #E55A00;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(242, 106, 0, 0.4);
    }

    /* Animations */
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .fade-in {
        opacity: 0;
        animation: fadeIn 0.8s ease-out forwards;
    }
    .stats-section { animation-delay: 0.2s; }
    .chart-section { animation-delay: 0.4s; }
    .investment-table, .no-investments { animation-delay: 0.6s; }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .roi-section {
            padding: 60px 0;
        }
        .roi-section h1 {
            font-size: 2.5rem;
        }
        .stats-section {
            grid-template-columns: 1fr;
        }
        .stat-card {
            padding: 20px;
        }
        .stat-card h3 {
            font-size: 1.25rem;
        }
        .stat-card p {
            font-size: 1.5rem;
        }
        .investment-table, .chart-section {
            padding: 20px;
        }
        .table thead th, .table tbody td {
            font-size: 0.95rem;
            padding: 10px;
        }
    }
    @media (max-width: 576px) {
        .roi-section h1 {
            font-size: 2rem;
        }
        .roi-section h1::after {
            width: 80px;
        }
        .stat-card h3 {
            font-size: 1.1rem;
        }
        .stat-card p {
            font-size: 1.25rem;
        }
        .withdraw-link {
            padding: 6px 15px;
            font-size: 0.9rem;
        }
        .withdraw-note {
            font-size: 0.8rem;
        }
        .table thead th, .table tbody td {
            font-size: 0.9rem;
            padding: 8px;
        }
        .invest-btn {
            padding: 10px 20px;
            font-size: 1rem;
        }
    }
</style>

<!-- ROI Section -->
<section class="roi-section">
    <div class="container">
        <h1 class="fade-in">Your Investment Returns</h1>

        <!-- Statistics Section -->
        @if(!$investments->isEmpty())
            <div class="stats-section fade-in">
                <div class="stat-card">
                    <h3>Total Investment</h3>
                    <p>₦{{ number_format($investments->sum('investment_amount'), 2) }}</p>
                </div>
                <div class="stat-card">
                    <h3>Total Earnings</h3>
                    <p>₦{{ number_format($investments->sum('daily_earning'), 2) }}</p>
                </div>
                <div class="stat-card">
                    <h3>Total Withdrawable</h3>
                     <p>₦{{ number_format(App\Models\Investment::where('user_id', auth()->id())->where('status', 'active')->sum('total'), 2) }}</p>
                    <a href="/withdraw" class="withdraw-link">Withdraw Now</a>
                    <div class="withdraw-note">*Withdrawals available after 5 days of investment</div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="chart-section fade-in">
                <canvas id="investmentChart" height="300"></canvas>
            </div>
        @endif

        <!-- Investment Table or No Investments Message -->
        @if($investments->isEmpty())
            <div class="no-investments fade-in">
                <p>You haven't made any investments yet. Start investing now to see your returns!</p>
                <a href="/advertise" class="invest-btn">Start Investing</a>
            </div>
        @else
            <div class="investment-table fade-in">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Package</th>
                            <th>Amount (₦)</th>
                            <th>Daily Earning (₦)</th>
                            <th>Total (₦)</th>
                            <th>Duration (Days)</th>
                            <th>Product</th>
                            <th>Status</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($investments as $investment)
                            <tr>
                                <td>{{ $investment->package }}</td>
                                <td>{{ number_format($investment->investment_amount, 2) }}</td>
                                <td>{{ number_format($investment->daily_earning, 2) }}</td>
                                <td>{{ number_format($investment->investment_amount + $investment->daily_earning, 2) }}</td>
                                <td>{{ $investment->duration }}</td>
                                <td>{{ $investment->product_name }}</td>
                                <td class="{{ $investment->status === 'active' ? 'status-active' : 'status-inactive' }}">
                                    {{ ucfirst($investment->status) }}
                                </td>
                                <td>{{ \Carbon\Carbon::parse($investment->start_date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($investment->end_date)->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>

<!-- Chart.js Script -->
@if(!$investments->isEmpty())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('investmentChart').getContext('2d');
            const investments = @json($investments);

            const data = {
                labels: ['Total Investment', 'Total Earnings', 'Total Combined'],
                datasets: [{
                    label: 'Investment Statistics',
                    data: [
                        {{ $investments->sum('investment_amount') }},
                        {{ $investments->sum('daily_earning') }},
                        {{ $investments->sum(fn($inv) => $inv->investment_amount + $inv->daily_earning) }}
                    ],
                    backgroundColor: ['#F26A00', '#551A8A', '#7C3AED'],
                    borderColor: ['#E55A00', '#4B0082', '#6B21A8'],
                    borderWidth: 2
                }]
            };

            new Chart(ctx, {
                type: 'bar',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Amount (₦)',
                                color: '#1F2937',
                                font: { size: 14 }
                            },
                            ticks: { color: '#4B5563' }
                        },
                        x: {
                            ticks: { color: '#4B5563' }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `₦${context.raw.toLocaleString('en-NG', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endif
@endsection