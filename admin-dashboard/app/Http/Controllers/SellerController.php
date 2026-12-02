<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SellerController extends Controller
{
    public function index()
    {
        $sellers = Seller::all();
        return view('seller.index', compact('sellers'));
    }

    public function create()
    {
        $users = User::all();
        return view('seller.createSeller', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id', 'unique:sellers,user_id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:sellers,email'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        Seller::create($validated);
        return redirect()->route('sellers.index');
    }

    public function show(string $id)
    {
        $seller = Seller::findOrFail($id);
        return view('seller.showSeller', compact('seller'));
    }

    public function edit(string $id)
    {
        $seller = Seller::findOrFail($id);
        $users = User::all();
        return view('seller.editSeller', compact('seller', 'users'));
    }

    public function update(Request $request, string $id)
    {
        $seller = Seller::findOrFail($id);
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id', Rule::unique('sellers', 'user_id')->ignore($seller->id)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('sellers', 'email')->ignore($seller->id)],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $seller->update($validated);
        return redirect()->route('sellers.index');
    }

    public function destroy(string $id)
    {
        $seller = Seller::findOrFail($id);
        $seller->delete();
        return redirect()->route('sellers.index');
    }
}