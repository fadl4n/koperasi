<?php
namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
 public function index(Request $request)
{
    $search = $request->search;

    $anggotas = Anggota::when($search, function ($query, $search) {
                        $query->where('nama', 'like', "%{$search}%")
                              ->orWhere('alamat', 'like', "%{$search}%");
                    })
                    ->orderBy('status', 'asc') // Status aktif dulu
                    ->orderBy('nama', 'asc')   // Lalu nama A-Z
                    ->get();

    return view('admin.anggota.index', compact('anggotas'));
}



    public function create()
    {
        return view('admin.anggota.create');
    }


public function store(Request $request)
{
    $request->validate([
        'nama'             => 'required|string|max:255',
        'email'            => 'required|email|unique:users,email',
        'alamat'           => 'required|string',
        'umur'             => 'required|integer',
        'jenis_kelamin'    => 'required',
        'tanggal_masuk'    => 'required|date',
        'mata_pencaharian' => 'required|string',
        'status'           => 'nullable|in:0,1',
        'tanggal_berhenti' => 'nullable|date',
        'sebab'            => 'nullable|string',
    ], [
        'email.unique' => 'Email sudah digunakan, silakan pakai email lain.',
    ]);

    // ✅ Simpan data anggota dulu
    $anggota = Anggota::create([
        'nama'             => $request->nama,
        'email'            => $request->email, // tambahkan kolom email di tabel anggota
        'alamat'           => $request->alamat,
        'umur'             => $request->umur,
        'jenis_kelamin'    => $request->jenis_kelamin,
        'tanggal_masuk'    => $request->tanggal_masuk,
        'mata_pencaharian' => $request->mata_pencaharian,
        'status'           => $request->status ?? 0, // default aktif
        'tanggal_berhenti' => $request->tanggal_berhenti,
        'sebab'            => $request->sebab,
    ]);

   if ($anggota->status == 0) {
        User::create([
            'name'       => $request->nama,
            'email'      => $request->email,
            'password'   => Hash::make('12345678'), // default password
            'is_admin'   => 0,
            'id_anggota' => $anggota->id,
        ]);
    }
    return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
}


    public function show(Anggota $anggota)
    {
        return view('admin.anggota.show', compact('anggota'));
    }

   public function edit($id)
{
    $anggota = Anggota::findOrFail($id);
    return view('admin.anggota.edit', compact('anggota'));
}


public function update(Request $request, $id)
{
    $anggota = Anggota::findOrFail($id);
  
    $request->validate([
        'nama'             => 'required|string|max:255',
        'email'            => [
            'required',
            'email',
            Rule::unique('users', 'email')->ignore($anggota->id, 'id_anggota'),
        ],
        'alamat'           => 'required|string',
        'umur'             => 'required|integer',
        'jenis_kelamin'    => 'required',
        'tanggal_masuk'    => 'required|date',
        'mata_pencaharian' => 'required|string',
        'status'           => 'nullable|in:0,1',
        'tanggal_berhenti' => 'nullable|date',
        'sebab'            => 'nullable|string',
    ], [
        'email.unique' => 'Email ini sudah terdaftar pada anggota lain.',
    ]);

    // ✅ Update data anggota
    $anggota->update([
        'nama'             => $request->nama,
        'email'            => $request->email,
        'alamat'           => $request->alamat,
        'umur'             => $request->umur,
        'jenis_kelamin'    => $request->jenis_kelamin,
        'tanggal_masuk'    => $request->tanggal_masuk,
        'mata_pencaharian' => $request->mata_pencaharian,
        'status'           => $request->status ?? 0,
        'tanggal_berhenti' => $request->tanggal_berhenti,
        'sebab'            => $request->sebab,
    ]);

    // ✅ Update atau hapus user terkait
    $user = User::where('id_anggota', $anggota->id)->first();

    if ($anggota->status == 1) {
        // Jika tidak aktif → hapus user
        if ($user) {
            $user->delete();
        }
    } else {
        // Jika aktif → update user, atau buat baru jika belum ada
        if ($user) {
            $user->update([
                'name'  => $request->nama,
                'email' => $request->email,
            ]);
        } else {
            User::create([
                'name'       => $request->nama,
                'email'      => $request->email,
                'password'   => Hash::make('12345678'),
                'is_admin'   => 0,
                'id_anggota' => $anggota->id,
            ]);
        }
    }

    return redirect()->route('anggota.index')->with('success', 'Data anggota dan user berhasil diperbarui.');
}




   public function destroy($id)
{
    $anggota = Anggota::findOrFail($id);
    $anggota->delete();

    return redirect()->route('anggota.index')->with('success', 'Data anggota (dan user terkait) berhasil dihapus.');
}

    public function detail($id)
{
    $anggota = Anggota::findOrFail($id);

    if ($anggota->status != 1) {
        return redirect()->route('anggota.index')->with('error', 'Data anggota masih aktif.');
    }

    return view('admin.anggota.detail', compact('anggota'));
}

}
