<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    // Menampilkan daftar petugas
    public function index() 
    {
        $semuaPetugas = User::all();
        return view('petugas.index', compact('semuaPetugas'));
    }

    // Menyimpan petugas baru ke database
    public function store(Request $request) 
    {
        // Validasi input biar nggak error kalau email duplikat atau ada yang kosong
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,petugas'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), // Enkripsi password
            'role'     => $request->role,
        ]);

        return back()->with('success', 'Petugas ' . $request->name . ' berhasil bergabung di tim Barokah!');
    }

    // Menghapus petugas
    public function destroy($id) 
    {
        // Cari user dulu
        $user = User::find($id);

        // Jangan biarkan admin menghapus dirinya sendiri (biar gak kekunci)
        if (auth()->user()->id == $id) {
            return back()->with('error', 'Masa mau pecat diri sendiri? Gabut amat wkwk');
        }

        if ($user) {
            $user->delete();
        }

        return back()->with('success', 'Petugas resmi diistirahatkan.');
    }
}