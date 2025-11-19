@extends('user.layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Edit Saran</h4>

    <form action="{{ route('saran.update', $saran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $saran->tanggal }}" required>
        </div>

        <div class="form-group mb-3">
            <label>Saran</label>
            <textarea name="saran" class="form-control" rows="4" required>{{ $saran->saran }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
