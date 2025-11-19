@extends('admin.layout.app')

@section('title', 'Edit Simpanan')

@section('content')
    <div class="container">
        <h3 class="mb-4">Edit Simpanan</h3>

        <form action="{{ route('simpanan.update', $simpanan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $simpanan->tanggal) }}" required>
            </div>

            <div class="mb-3">
                <label for="id_anggota" class="form-label">Nama Anggota</label>
                <select name="id_anggota" class="form-control" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach ($anggotas as $anggota)
                        <option value="{{ $anggota->id }}"
                            {{ old('id_anggota', $simpanan->id_anggota) == $anggota->id ? 'selected' : '' }}>
                            {{ $anggota->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $simpanan->jumlah) }}" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="0" {{ old('status', $simpanan->status) == '0' ? 'selected' : '' }}>Wajib</option>
                    <option value="1" {{ old('status', $simpanan->status) == '1' ? 'selected' : '' }}>Pokok</option>
                    <option value="2" {{ old('status', $simpanan->status) == '2' ? 'selected' : '' }}>Sukarela</option>
                </select>
            </div>
              <div class="mb-3">
        <label for="bukti_pembayaran" class="form-label">Bukti Pembayaran</label>
        <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*">
    </div>

    @if ($simpanan->bukti_pembayaran)
        <div class="mb-3">
            <label class="form-label">Bukti yang sudah diunggah:</label><br>
            <a href="{{ asset('storage/' . $simpanan->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-info">
                Lihat Bukti
            </a>
        </div>
    @endif
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('simpanan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
