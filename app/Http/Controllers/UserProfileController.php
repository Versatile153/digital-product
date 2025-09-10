<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;
use App\Models\Deposit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class UserProfileController extends Controller
{
    


    public function show()
    {
         $user = auth()->user(); // Get the authenticated user
    $deposits = Deposit::where('user_id', $user->id)->orderBy('created_at', 'desc')->get(); // Fetch user's deposits history

        $profile = Auth::user()->profile;
        return view('pages.index', compact('profile','deposits'));
    }

    public function create()
    {
        $profile = Auth::user()->profile;
        return view('pages.create', compact('profile'));
        return view('pages.create');
    }

   public function store(Request $request)
{
    
    // Validate the incoming request data
    $request->validate([
        'phone_number' => 'nullable|string',
        'email' => 'nullable|string',
        'name' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'bank_name' => 'nullable|string',
        'account_number' => 'nullable|string',
        'account_name' => 'nullable|string',
        'address' => 'nullable|string',
    ]);

    // Prepare the data for saving
    $data = $request->only([
        'phone_number',
         'email',
          'name',
        'bank_name',
        'account_number',
        'account_name',
        'address'
    ]);

    // If an image is uploaded, store it and add its path to the data array
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('profiles', 'public');
    }

    // Add the authenticated user's ID to the data
    $data['user_id'] = Auth::id();

    // Create the user profile in the database
    UserProfile::create($data);

    // Redirect back with a success message
return redirect()->route('home')->with('success', 'Profile created successfully.');

}

    public function edit()
    {
        $profile = Auth::user()->profile;
       
        return view('pages.edit', compact('profile'));
    }
     public function delete()
    {
        
       
        return view('pages.delete');
    }

    public function update(Request $request)
    {
        $profile = Auth::user()->profile;

        $request->validate([
            'phone_number' => 'nullable|string',
            'email' => 'nullable|string',
            'name' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bank_name' => 'nullable|string',
            'account_number' => 'nullable|string',
            'account_name' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('profiles', 'public');
        }

        $profile->update($data);

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }
    
    
    
   public function destroy(Request $request)
    {
        $user = Auth::user();

        // Check if the provided password matches the logged-in user's password
        if (Hash::check($request->password, $user->password)) {
            // Proceed with deleting the user
            $user->delete();

            // Log out the user
            Auth::logout();

            // Redirect with success message
            return redirect('/')->with('success', 'Your account has been deleted successfully.');
        } else {
            // If the password doesn't match, return an error
            return redirect()->route('delete')
                ->withErrors(['password' => 'The provided password does not match our records.']);
        }
    }

}
