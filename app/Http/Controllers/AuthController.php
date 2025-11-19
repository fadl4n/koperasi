<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Anggota;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

   public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();

        // Simpan data user ke session
        $sessionData = [
            'name'  => $user->name,
            'email' => $user->email,
            'image' => $user->image ? asset('storage/' . $user->image) : asset('images/default.jpg'),
        ];

        if ($user->is_admin == 0 && $user->id_anggota) {
            $sessionData['id_anggota'] = $user->id_anggota;
        }

        Session::put('user', $sessionData);

      return redirect()->intended($user->is_admin ? '/admin/dashboard' : route('saran.index'));

    }

    // ⛔️ Jika login gagal, tampilkan pesan error di luar blok if
    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
}



    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function profile()
    {
        return view('profile', ['data' => Auth::user()]);
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first());
        }

        try {
            $user->name = $request->name;
            $user->email = $request->email;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            if ($request->hasFile('image')) {
                $file = $request->file('image');

                // Hapus gambar lama jika ada
                if ($user->image && Storage::disk('public')->exists($user->image)) {
                    Storage::disk('public')->delete($user->image);
                }

                $path = $file->store('images/users', 'public');
                $user->image = $path;
            }

            $user->save();

            // Update session user image
            Session::put('user', [
                'name'  => $user->name,
                'email' => $user->email,
                'image' => $user->image ? asset('storage/' . $user->image) : asset('images/default.jpg'),
            ]);

            return back()->with('success', 'Profil berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage());
        }
    }

}
