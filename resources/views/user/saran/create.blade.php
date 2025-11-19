@extends('user.layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Tambah Saran</h4>

    <form action="{{ route('saran.store') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label>Saran</label>
            <textarea name="saran" class="form-control" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Kirim</button>
    </form>
</div>
@endsection
