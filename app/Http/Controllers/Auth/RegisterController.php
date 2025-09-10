<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ReferralUsedNotification;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'referral_code' => ['nullable', 'string', 'exists:users,referral_code'],
        ]);
    }

    protected function create(array $data)
    {
        $referrer = null;
        if (!empty($data['referral_code'])) {
            $referrer = User::where('referral_code', $data['referral_code'])->first();
            if (!$referrer) {
                Log::warning("Invalid referral code provided during registration: " . $data['referral_code']);
            } else {
                Log::info("Referrer found for code {$data['referral_code']}: User ID {$referrer->id}, Email {$referrer->email}");
            }
        }

        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'referrer_id' => $referrer ? $referrer->id : null,
            'status' => 'pending',
            'referral_code' => null, // Will be set by the User model's boot method
        ]);
    }

    protected function registered(Request $request, $user)
    {
        if ($request->input('referral_code')) {
            $referrer = User::where('referral_code', $request->input('referral_code'))->first();
            if ($referrer) {
                Log::info("Sending referral notification to referrer ID {$referrer->id}, Email {$referrer->email} for new user ID {$user->id}");
                $referrer->notify(new ReferralUsedNotification($user));
            } else {
                Log::warning("No referrer found for referral code: " . $request->input('referral_code'));
            }
        } else {
            Log::info("No referral code provided during registration for user ID {$user->id}");
        }

        $message = 'Registration successful! Welcome aboard!';
        if ($request->input('referral_code')) {
            $message .= ' You were referred by code: ' . $request->input('referral_code');
        }
        return redirect($this->redirectTo)->with('success', $message);
    }
}