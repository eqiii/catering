<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class CustomerRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register-customer');
    }

    public function register(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'tgl_lahir' => ['required', 'date'],
            'telepon' => ['required', 'string', 'max:15'],
            'alamat1' => ['required', 'string', 'max:255'],
            'alamat2' => ['nullable', 'string', 'max:255'],
            'alamat3' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // 1. Buat user di tabel users
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => 'cust', // Set level sebagai customer
        ]);

        // 2. Buat data di tabel pelanggans
        Pelanggan::create([
            'nama_pelanggan' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'tgl_lahir' => $request->tgl_lahir,
            'telepon' => $request->telepon,
            'alamat1' => $request->alamat1,
            'alamat2' => $request->alamat2,
            'alamat3' => $request->alamat3,
            'kartu_id' => null, // Bisa diisi nanti
            'foto' => null, // Bisa upload nanti
        ]);

        // 3. Auto login setelah register
        Auth::login($user);

        // 4. Redirect ke dashboard customer
        return redirect()->route('customer.dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang di CateringKu.');
    }
}
