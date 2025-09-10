<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // Display the form to add a new product
    public function create()
    {
         $profile = Auth::user()->profile;
        return view('product.add',compact('profile'));
      
        return view('product.add');
    }

    // Handle the form submission and store the product
    public function store(Request $request)
    {
        
        // Validate the input data
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle the image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        } else {
            $imagePath = null;
        }

        // Create the new product
        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'image' => $imagePath, // Store the image path
        ]);

        // Redirect back with a success message
        return redirect()->route('product.create')->with('success', 'Product added successfully!');
    }
}
