@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="auth-card">
                <div class="card-header text-center" style="background: linear-gradient(135deg, #6f42c1, #8a63d2); color: white;">
                    <h3 class="mb-0">
                        <i class="bi bi-key me-2"></i>Reset Password
                    </h3>
                    <p class="mb-0 mt-2 opacity-75">Atur ulang kata sandi akun Anda</p>
                </div>
                <div class="card-body p-4">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-left: 4px solid #20c997;">
                            <i class="bi bi-check-circle me-2"></i>
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <p class="text-muted mb-4">
                        Masukkan username atau email yang terdaftar. Kami akan mengirimkan link untuk reset password ke email Anda.
                    </p>

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label required-field">
                                <i class="bi bi-envelope me-1"></i>Username atau Email
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-at"></i>
                                </span>
                                <input type="text"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="username atau email@domain.com"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #6f42c1, #8a63d2); border: none;">
                                <i class="bi bi-send me-2"></i>Kirim Link Reset
                            </button>
                        </div>

                        <div class="text-center">
                            <a href="{{ route('login') }}" class="text-primary text-decoration-none">
                                <i class="bi bi-arrow-left me-1"></i>Kembali ke Login
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Panduan -->
            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-body p-3">
                    <h6 class="card-title mb-3 text-primary">
                        <i class="bi bi-question-circle me-2"></i>Panduan Reset Password
                    </h6>
                    <ol class="small mb-0 ps-3">
                        <li class="mb-2">Masukkan username atau email yang terdaftar</li>
                        <li class="mb-2">Cek inbox email Anda (termasuk folder spam)</li>
                        <li class="mb-2">Klik link reset password dalam email</li>
                        <li class="mb-2">Buat password baru yang mudah diingat</li>
                        <li>Login kembali dengan password baru</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
