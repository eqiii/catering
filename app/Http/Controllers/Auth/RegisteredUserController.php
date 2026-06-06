<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi input (tambah field customer)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'tgl_lahir' => ['required', 'date'],
            'telepon' => ['required', 'string', 'max:15'],
            'alamat1' => ['required', 'string', 'max:255'],
            'alamat2' => ['nullable', 'string', 'max:255'],
            'alamat3' => ['nullable', 'string', 'max:255'],
        ]);

        // 1. Buat user di tabel users
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => 'cust', // 👈 Set level sebagai customer
        ]);

        // 2. Buat data di tabel pelanggans
        \App\Models\Pelanggan::create([
            'nama_pelanggan' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'tgl_lahir' => $request->tgl_lahir,
            'telepon' => $request->telepon,
            'alamat1' => $request->alamat1, // Wajib diisi
            'alamat2' => $request->alamat2 ?: null, // Opsional
            'alamat3' => $request->alamat3 ?: null, // Opsional
            'kartu_id' => null,
            'foto' => null,
        ]);

        // 3. Auto login
        Auth::login($user);

        // 4. Redirect ke dashboard customer
        return redirect(route('customer.dashboard', absolute: false));
    }
}
