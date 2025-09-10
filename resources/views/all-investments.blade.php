
@extends('layouts.app3')

@section('content')
    <style>
        /* Container */
        .investment-container {
            background-color: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }
        .header p {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }
        .back-button {
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1.25rem;
            background-color: #f97316;
            color: #ffffff;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background-color 0.2s ease;
        }
        .back-button:hover {
            background-color: #ea580c;
        }
        .back-button i {
            margin-right: 0.5rem;
        }

        /* Table */
        .investment-table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .investment-table {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }
        .investment-table th {
            background-color: #f9fafb;
            position: sticky;
            top: 0;
            z-index: 10;
            padding: 1rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 600;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .investment-table td {
            padding: 1rem;
            font-size: 0.875rem;
            color: #4b5563;
            border-bottom: 1px solid #e5e7eb;
        }
        .investment-table tr:hover {
            background-color: #f3f4f6;
            transition: background-color 0.15s ease;
        }
        .investment-table .no-data {
            font-style: italic;
            color: #6b7280;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 9999px;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }
        .pagination a,
        .pagination span {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            color: #4b5563;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .pagination a:hover {
            background-color: #f97316;
            color: #ffffff;
            border-color: #f97316;
        }
        .pagination .current {
            background-color: #f97316;
            color: #ffffff;
            border-color: #f97316;
            font-weight: 600;
        }
        .pagination .disabled {
            color: #9ca3af;
            border-color: #d1d5db;
            cursor: not-allowed;
        }

        /* Responsive */
        @media (max-width: 640px) {
            .investment-container {
                padding: 1rem;
            }
            .header h1 {
                font-size: 1.5rem;
            }
            .investment-table th,
            .investment-table td {
                padding: 0.75rem;
                font-size: 0.75rem;
            }
            .back-button {
                padding: 0.5rem 1rem;
                font-size: 0.75rem;
            }
        }
    </style>

    <div class="investment-container">
        <div class="header">
            <div>
                <h1>All User Investments</h1>
                <p>Comprehensive overview of user investments and bank details.</p>
            </div>
            <a href="" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <div class="investment-table-container">
            <table class="investment-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Bank Details</th>
                        <th>Package</th>
                        <th>Amount</th>
                        <th>Daily Earning</th>
                        <th>Total</th>
                        <th>Duration</th>
                        <th>Days to 5 Days</th>
                        <th>Days to Maturity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        @if($user->investments->isEmpty())
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    {{ $user->deposits->first()->bank_name ?? 'N/A' }} - 
                                    {{ $user->deposits->first()->account_number ?? 'N/A' }}
                                </td>
                                <td class="no-data" colspan="8">No investments</td>
                            </tr>
                        @else
                            @foreach($user->investments as $investment)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        {{ $user->deposits->first()->bank_name ?? 'N/A' }} - 
                                        {{ $user->deposits->first()->account_number ?? 'N/A' }}
                                    </td>
                                    <td>{{ $investment->package }}</td>
                                    <td>₦{{ number_format($investment->investment_amount, 2) }}</td>
                                    <td>₦{{ number_format($investment->daily_earning, 2) }}</td>
                                    <td>₦{{ number_format($investment->total, 2) }}</td>
                                    <td>{{ $investment->duration }} days</td>
                                    <td>
                                        @php
                                            $elapsedDays = now()->diffInDays($investment->start_date);
                                            $daysToFive = $investment->duration >= 5 ? 'N/A' : (5 - $elapsedDays < 0 || $investment->end_date->isPast() ? 'Matured' : 5 - $elapsedDays);
                                        @endphp
                                        {{ $daysToFive }}
                                    </td>
                                    <td>
                                        @php
                                            $daysToMaturity = $investment->end_date->isPast() ? 'Matured' : now()->diffInDays($investment->end_date, false);
                                        @endphp
                                        {{ $daysToMaturity }}
                                    </td>
                                    <td>
                                        <span @class([
                                            'status-badge',
                                            'bg-green-100 text-green-800' => $investment->status === 'active',
                                            'bg-yellow-100 text-yellow-800' => $investment->status === 'pending',
                                            'bg-red-100 text-red-800' => $investment->status !== 'active' && $investment->status !== 'pending',
                                        ])>
                                            {{ $investment->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    @empty
                        <tr>
                            <td class="no-data" colspan="11">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $users->links() }}
        </div>
    </div>
@endsection
