<?php
namespace App\Http\Controllers;

use App\Models\Pengurus;
use Illuminate\Http\Request;

class PengurusController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');

    $pengurus = Pengurus::orderBy('status', 'desc')
        ->orderBy('nama', 'asc')
        ->when($search, function ($query) use ($search) {
            $query->where('nama', 'like', "%{$search}%");
        })
        ->get();

    return view('admin.pengurus.index', compact('pengurus'));
}

    public function create()
    {
        return view('admin.pengurus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'umur' => 'required|integer',
            'jenis_kelamin' => 'required',
            'pekerjaan' => 'required',
            'tempat_tinggal' => 'required',
            'jabatan' => 'required',
            'tanggal_dipilih' => 'required|date',
            'tanggal_berhenti' => 'nullable|date',
            'sebab' => 'nullable|string',
        ]);

        Pengurus::create($request->all());

        return redirect()->route('pengurus.index')->with('success', 'Data pengurus berhasil ditambahkan.');
    }

    public function edit($id)
{
    $pengurus = Pengurus::findOrFail($id);
    return view('admin.pengurus.edit', compact('pengurus'));
}

    public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required',
        'umur' => 'required|integer',
        'jenis_kelamin' => 'required',
        'pekerjaan' => 'required',
        'tempat_tinggal' => 'required',
        'jabatan' => 'required',
        'tanggal_dipilih' => 'required|date',
        'tanggal_berhenti' => 'nullable|date',
        'sebab' => 'nullable|string',
    ]);

    // Ambil data pengurus berdasarkan ID
    $pengurus = Pengurus::findOrFail($id);

    // Update data
    $pengurus->update($request->all());

    return redirect()->route('pengurus.index')->with('success', 'Data pengurus berhasil diperbarui.');
}


   public function destroy($id)
{
    $pengurus = Pengurus::find($id);

    if (!$pengurus) {
        return redirect()->route('pengurus.index')
            ->with('error', 'Data pengurus tidak ditemukan.');
    }

    $pengurus->delete();

    return redirect()->route('pengurus.index')
        ->with('success', 'Data pengurus berhasil dihapus.');
}

     public function detail($id)
{
    $pengurus = Pengurus::findOrFail($id);

    if ($pengurus->status != 0) {
        return redirect()->route('pengurus.index')->with('error', 'Data pengurus masih aktif.');
    }

    return view('admin.pengurus.detail', compact('pengurus'));
}
}
