<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deposit;
use App\Models\Investment;
use App\Models\Withdrawal;
use Auth;
use Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\WithdrawalRequestedMail;
use SweetAlert;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WithdrawalController extends Controller
{
    // Show the withdrawal request form
    
     public function showPage()
    {
        $profile = Auth::user()->profile; // User's profile data
        $withdrawals = Withdrawal::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc') // Most recent first
            ->get(); // Fetch all withdrawals for the user

        return view('withdrawal.index', compact('profile', 'withdrawals'));
    }
  public function showForm()
    {
        $profile = Auth::user()->profile; // User's profile data
        $withdrawals = Withdrawal::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc') // Most recent first
            ->get(); // Fetch all withdrawals for the user

        return view('withdrawal.withdrawal', compact('profile', 'withdrawals'));
    }

   public function submitWithdrawalRequest(Request $request, $investmentId)
{
    $request->validate([
        'account_number' => 'required|string|max:20',
        'bank_name' => 'required|string|max:255',
        'account_name' => 'required|string|max:255',
    ]);

    $userId = Auth::id();
    $investment = Investment::where('id', $investmentId)
        ->where('user_id', $userId)
        ->where('status', 'completed')
        ->where('start_date', '<=', now()->subDays(5))
        ->firstOrFail();

    $requestedAmount = $investment->total;

    DB::transaction(function () use ($userId, $investment, $request) {
        $withdrawal = Withdrawal::create([
            'user_id' => $userId,
            'amount' => $investment->total,
            'account_number' => $request->account_number,
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'status' => 'pending',
        ]);

        $investment->total = 0;
        $investment->status = 'withdrawn';
        $investment->save();

        // Fix: Use WithdrawalRequestedMail and pass the $withdrawal object
        Mail::to(Auth::user()->email)->send(new WithdrawalRequestedMail($withdrawal));
    });

    return redirect()->route('deposits.withdraw')->with('success', 'Withdrawal request submitted successfully!');
}
}
