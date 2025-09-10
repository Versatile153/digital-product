<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\Profile;
use App\Models\UserProfile;
use App\Models\Investment;
use App\Models\ContactMessage;
use App\Models\DailyTaskSubmission;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendUserEmail;
class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }
public function profiles()
    {
        $profiles = UserProfile::with('user')->latest()->paginate(10); // Fetch user profiles with related user data
        return view('admin.profile', compact('profiles')); // Pass only 'profiles' to the view
    }
   public function messages()
    {
        $messages = ContactMessage::latest()->paginate(10); // Fetch messages, paginated
        return view('admin.messages', compact('messages'));
    }
public function allwithdrawal()
    {
        // Fetch users with at least one withdrawal
        $users = User::with(['withdrawals'])
            ->whereHas('withdrawals')
            ->latest()
            ->paginate(10);

        $totalUsers = User::whereHas('withdrawals')->count();
        $totalWithdrawals = Withdrawal::sum('amount');
        $pendingWithdrawals = Withdrawal::where('status', 'pending')->count();

        return view('admin.withdrawal', compact('users', 'totalUsers', 'totalWithdrawals', 'pendingWithdrawals'));
    }

  public function tasks()
    {
        // Fetch users with their daily task submissions
        $users = User::with(['dailyTaskSubmissions' => function ($query) {
            $query->latest(); // Order tasks by latest submission
        }])
        ->whereHas('dailyTaskSubmissions') // Only users with at least one task submission
        ->paginate(10); // Paginate results

        $totalUsers = User::whereHas('dailyTaskSubmissions')->count();
        $totalTasks = DailyTaskSubmission::count();

        return view('admin.tasks', compact('users', 'totalUsers', 'totalTasks'));
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::guard('admin')->attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

     public function dashboard()
    {
        $users = User::with(['deposits', 'withdrawals', 'profile'])->latest()->get();
        $totalUsers = User::count();
        $totalDeposits = Deposit::sum('amount');
        $totalWithdrawals = Withdrawal::sum('amount');
        $pendingActions = Deposit::where('status', 'pending')->count() + Withdrawal::where('status', 'pending')->count();

        $chartData = [
            'labels' => ['Users', 'Deposits', 'Withdrawals', 'Pending'],
            'data' => [$totalUsers, Deposit::count(), Withdrawal::count(), $pendingActions],
        ];

        return view('admin.dashboard', compact('users', 'totalUsers', 'totalDeposits', 'totalWithdrawals', 'pendingActions', 'chartData'));
    } 
    
    
public function index()
    {
        $users = User::with(['deposits', 'investments', 'withdrawals'])->latest()->paginate(10);
        $totalUsers = User::count();
        $totalDeposits = Deposit::sum('amount');
        $totalInvestments = Investment::sum('investment_amount'); // Add this
        $totalWithdrawals = Withdrawal::sum('amount'); // Add this

        return view('admin.users', compact('users', 'totalUsers', 'totalDeposits', 'totalInvestments', 'totalWithdrawals'));
    }

    public function deposits()
    {
        // Fetch users with at least one deposit, investment, or withdrawal
        $users = User::with(['deposits', 'investments', 'withdrawals'])
            ->where(function ($query) {
                $query->has('deposits')
                      ->orHas('investments')
                      ->orHas('withdrawals');
            })
            ->latest()
            ->paginate(10);

        $totalUsers = $users->count(); // Count only filtered users
        $totalDeposits = Deposit::sum('amount');
        $totalInvestments = Investment::sum('investment_amount');
        $totalWithdrawals = Withdrawal::sum('amount');

        return view('admin.deposits', compact('users', 'totalUsers', 'totalDeposits', 'totalInvestments', 'totalWithdrawals'));
    }

    public function updateDeposit(Request $request, $depositId)
    {
        $request->validate([
            'field' => 'required|in:investment_amount,daily_earning,withdrawal_amount',
            'value' => 'required|numeric|min:0',
        ]);

        $deposit = Deposit::findOrFail($depositId);
        $field = $request->field;
        $deposit->$field = $request->value;
        $deposit->save();

        return redirect()->back()->with('success', 'Deposit updated successfully!');
    }

    public function getDepositDetails($depositId)
    {
        $deposit = Deposit::with('user')->findOrFail($depositId);
        return response()->json([
            'user_name' => $deposit->user->name,
            'user_email' => $deposit->user->email,
            'amount' => number_format($deposit->amount, 2),
            'investment_amount' => number_format($deposit->investment_amount, 2),
            'daily_earning' => number_format($deposit->daily_earning, 2),
            'withdrawal_amount' => number_format($deposit->withdrawal_amount, 2),
            'status' => $deposit->status,
            'duration' => $deposit->duration ?? 'N/A',
            'account_number' => $deposit->account_number ?? 'N/A',
            'bank_name' => $deposit->bank_name ?? 'N/A',
            'request' => $deposit->request ?? 'N/A',
            'packages' => $deposit->packages ?? 'N/A',
            'withdrawal_requested_at' => $deposit->withdrawal_requested_at ? $deposit->withdrawal_requested_at->toDateTimeString() : 'N/A',
        ]);
    }

    public function updateDepositStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,approved,canceled']);
        $deposit = Deposit::findOrFail($id);
        $deposit->status = $request->status;
        $deposit->save();

        return redirect()->back()->with('success', "Deposit status updated to {$deposit->status}.");
    }

    public function toggleDepositStatus(Request $request, $id)
    {
        $deposit = Deposit::findOrFail($id);
        $deposit->status = $request->input('status', $deposit->status === 'approved' ? 'pending' : 'approved');
        $deposit->save();

        return response()->json(['success' => true, 'status' => $deposit->status]);
    }

    public function toggleWithdrawalStatus(Request $request, $id)
    {
        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->status = $request->input('status', $withdrawal->status === 'approved' ? 'pending' : 'approved');
        $withdrawal->save();

        return response()->json(['success' => true, 'status' => $withdrawal->status]);
    }

  public function getUserProfile($id)
{
    $user = User::with(['deposits', 'withdrawals', 'investments'])->findOrFail($id);

    // Get the latest withdrawal to fetch bank details (optional, if still needed at user level)
    $latestWithdrawal = $user->withdrawals->sortByDesc('created_at')->first();

    return response()->json([
        'name' => $user->name,
        'email' => $user->email,
        'status' => ucfirst($user->status),
        'account_number' => $latestWithdrawal ? $latestWithdrawal->account_number : 'N/A', // Still included at user level
        'bank_name' => $latestWithdrawal ? $latestWithdrawal->bank_name : 'N/A',
        'account_name' => $latestWithdrawal ? $latestWithdrawal->account_name : 'N/A',
        'deposits' => $user->deposits->map(function ($deposit) {
            return [
                'id' => $deposit->id,
                'amount' => number_format($deposit->amount, 2),
                'status' => ucfirst($deposit->status),
                'created_at' => $deposit->created_at->format('Y-m-d H:i:s'),
                'receipt' => $deposit->receipt
            ];
        }),
        'investments' => $user->investments->map(function ($investment) {
            return [
                'investment_amount' => number_format($investment->investment_amount, 2),
                'daily_earning' => number_format($investment->daily_earning, 2),
                'duration' => $investment->duration,
            ];
        }),
        'withdrawals' => $user->withdrawals->map(function ($withdrawal) {
            return [
                'id' => $withdrawal->id,
                'amount' => number_format($withdrawal->amount, 2),
                'status' => ucfirst($withdrawal->status),
                'created_at' => $withdrawal->created_at->format('Y-m-d H:i:s'),
                'account_number' => $withdrawal->account_number ?? 'N/A', // Include per withdrawal
                'bank_name' => $withdrawal->bank_name ?? 'N/A',
                'account_name' => $withdrawal->account_name ?? 'N/A',
            ];
        }),
    ]);
}
    public function suspendUser($id)
    {
        $user = User::findOrFail($id);
        $user->status = $user->status === 'active' ? 'suspended' : 'active';
        $user->save();

        $action = $user->status === 'suspended' ? 'suspended' : 'reactivated';
        return redirect()->back()->with('success', "User has been {$action} successfully.");
    }
    
    public function updateTaskStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,approved,rejected',
    ]);

    $task = DailyTaskSubmission::findOrFail($id);
    $task->status = $request->status;
    $task->save();

    return response()->json([
        'success' => true,
        'message' => "Task status updated to {$task->status} successfully!",
    ]);
}






public function sendEmail(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->toArray()
            ], 422);
        }

        try {
            // Send the email
            Mail::to($request->email)->send(new SendUserEmail(
                $request->subject,
                $request->message
            ));

            return response()->json([
                'success' => true,
                'message' => 'Email sent successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ], 500);
        }
    }


}