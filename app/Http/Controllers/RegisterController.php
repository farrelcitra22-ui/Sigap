<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function form()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:100|unique:users',
            'password' => 'required|confirmed',
            'role' => 'required|in:Donatur,Relawan', // Admin tidak bisa didaftarkan dari sini
            'phone' => ['required_if:role,Relawan', 'nullable', 'regex:/^08\d{8,11}$/'],
            'domicile' => 'required_if:role,Relawan|nullable|max:100',
            'aid_type' => 'required_if:role,Relawan|nullable|max:60',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role_id' => DB::table('roles')->where('name', $data['role'])->value('id'),
            ]);

            if ($data['role'] === 'Relawan') {
                DB::table('volunteers')->insert([
                    'user_id' => $user->id,
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'domicile' => $data['domicile'],
                    'aid_type' => $data['aid_type'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('ok', 'Akun '.$data['role'].' berhasil dibuat.');
    }
}