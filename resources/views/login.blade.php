@extends('layouts.app')

@section('title', 'Login')

@section('content')
<section class="d-flex align-items-center justify-content-center" style="min-height: 100vh; background-color: #f4f6f8;">
    <div class="p-5 rounded-5 shadow-lg w-100" style="max-width: 480px; background-color: #ffffff; animation: fadeIn 0.8s ease-in-out; border: 1px solid #ddd;">
        

        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 70px;">
            <h2 class="mt-3 text-success fw-bold">Selamat Datang</h2>
            <p class="text-muted">Masuk ke akun koperasi Anda</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="form-group mb-4">
                <label for="email" class="form-label fw-semibold text-success">Email</label>
                <input type="email" name="email" id="email"
                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                    placeholder="Masukkan email Anda" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group mb-4">
                <label for="password" class="form-label fw-semibold text-success">Password</label>
                <input type="password" name="password" id="password"
                    class="form-control form-control-lg @error('password') is-invalid @enderror"
                    placeholder="Masukkan password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Button -->
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-lg btn-success shadow-sm" style="background-color: #2e5f3e; border-color: #2e5f3e;">
                    Masuk
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Optional animation -->
<style>
    @keyframes fadeIn {
        from {
            transform: translateY(20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    button.btn-success:hover {
        background-color: #276138 !important;
        border-color: #276138 !important;
    }
</style>
@endsection
