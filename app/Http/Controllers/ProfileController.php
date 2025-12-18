<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string',
            'seller_expedition' => 'nullable|string|max:255',
            'seller_bank' => 'nullable|string|max:255',
            'seller_store_address' => 'nullable|string|max:255',
            'seller_ewallet' => 'nullable|string|max:255',
        ]);
        $user = Auth::user();
        $user->fill($data)->save();
        return back()->with('status', 'Profil diperbarui');
    }
}


