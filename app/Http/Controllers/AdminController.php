<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $data = User::all();
        return view('layouts.admin', compact('data'));
    }

    public function tambah(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,petugas,owner',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect('/admin')->with('success', 'User berhasil ditambahkan.');
    }

    public function hapus($id)
    {
        User::findOrFail($id)->delete();
        return redirect('/admin')->with('success', 'User berhasil dihapus.');
    }
}
