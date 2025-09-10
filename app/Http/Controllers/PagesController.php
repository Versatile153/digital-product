<?php

namespace App\Http\Controllers;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use App\Mail\ContactFormMail;
use Mail;

class PagesController extends Controller
{
    // Method to return the Social Media Management page
    public function socialMedia()
    {
        return view('media'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
     public function review()
    {
        return view('pages.review'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
        public function ai()
    {
        return view('pages.ai'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
         public function agency()
    {
        return view('pages.agency'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
           public function brand()
    {
        return view('pages.brand'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
            public function multi()
    {
        return view('pages.multi'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
    public function submitContactForm(Request $request)
{
    // Validate the form
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'message' => 'required|string',
    ]);

    // Save to database
    ContactMessage::create($request->all());

    // Return success response
    return back()->with('success', 'Your message has been received!');
}
}
