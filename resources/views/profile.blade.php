@extends(auth()->user()->isAdmin == 1 ? 'admin.layout.app' : 'user.layouts.app')


@section('title page')
    Profil
@endsection

@section('content')
<style>
    .form-control-feedback {
        pointer-events: all;
        cursor: pointer;
    }

    .alert-success .bi {
        margin-right: 8px;
    }

    #imgPreview {
        max-width: 120px;
        display: block;
        margin-top: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }
</style>

<div class="mt-3">
    <div class="card">
        <div class="card-header">
            <h3 style="color: black !important;">Profil</h3>
        </div>
        <div class="card-body">

            {{-- Alert Error --}}
            @if(Session::has('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ Session::get('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Alert Success --}}
            @if(Session::has('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                    <div>{{ Session::get('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ url('/profile') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Upload Image --}}
                <div class="form-group mb-3">
                    <label for="image" class="mb-1">Image</label>
                    <div class="row">
                        <div class="col-sm-6">
                            <input type="file" name="image" id="image" accept="image/png, image/jpeg" class="form-control">
                        </div>
                        <div class="col-sm-6">
                            <span style="color: grey; font-size: 12px">
                                Preview otomatis, file asli tetap disimpan sesuai ukuran asli.
                            </span>
                            <img id="imgPreview"
                                 src="{{ $data->image ? asset('storage/' . $data->image) : asset('images/default.png') }}"
                                 alt="Preview">
                        </div>
                    </div>
                </div>

                {{-- Name --}}
                <div class="form-group mb-3">
                    <label for="name" class="mb-1">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $data->name }}" required>
                </div>

                {{-- Email --}}
                <div class="form-group mb-3">
                    <label for="email" class="mb-1">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ $data->email }}" required>
                </div>

                {{-- Password --}}
                <div class="form-group mb-3">
                    <label for="password" class="mb-1">New Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="New Password">
                        <div class="form-control-feedback reveal-password pl-2">
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti password.</small>
                </div>

                {{-- Confirm Password --}}
                <div class="form-group mb-3">
                    <label for="password_confirmation" class="mb-1">Confirm New Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password">
                        <div class="form-control-feedback reveal-passwordConfirmation pl-2">
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Update</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Ganti preview saat user pilih gambar
       document.getElementById('image').addEventListener('change', function (event) {
        const imagePreview = document.getElementById('imgPreview');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

        // Toggle password
        $('.reveal-password').on('click', function () {
            let input = $('#password');
            togglePassword(input, $(this));
        });

        $('.reveal-passwordConfirmation').on('click', function () {
            let input = $('#password_confirmation');
            togglePassword(input, $(this));
        });

        function togglePassword(input, iconWrapper) {
            if (input.prop('type') === 'password') {
                input.prop('type', 'text');
                iconWrapper.find('i').removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.prop('type', 'password');
                iconWrapper.find('i').removeClass('fa-eye-slash').addClass('fa-eye');
            }
        }
    });
</script>
@endsection
