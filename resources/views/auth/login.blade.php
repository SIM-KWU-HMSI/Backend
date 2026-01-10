@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="auth-card">
                <div class="card-header text-center">
                    <h3 class="mb-0">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Akun
                    </h3>
                    <p class="mb-0 mt-2 opacity-75">Silakan login untuk mengakses sistem</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="username" class="form-label required-field">
                                <i class="bi bi-person me-1"></i>Username
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person-circle"></i>
                                </span>
                                <input type="text"
                                       class="form-control @error('username') is-invalid @enderror"
                                       id="username"
                                       name="username"
                                       value="{{ old('username') }}"
                                       placeholder="Masukkan username"
                                       required>
                            </div>
                            @error('username')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label required-field">
                                <i class="bi bi-lock me-1"></i>Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-key"></i>
                                </span>
                                <input type="password"
                                       class="form-control"
                                       id="password"
                                       name="password"
                                       placeholder="Masukkan password"
                                       required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label small" for="remember">Ingat saya</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="small text-primary text-decoration-none">
                                <i class="bi bi-question-circle me-1"></i>Lupa Password?
                            </a>
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="mb-2 small text-muted">Belum punya akun?</p>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary">
                                <i class="bi bi-person-plus me-2"></i>Buat Akun Baru
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Demo Accounts -->
            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-body p-3">
                    <h6 class="card-title mb-3 text-primary">
                        <i class="bi bi-info-circle me-2"></i>Akun Demo
                    </h6>
                    <div class="row">
                        <div class="col-6">
                            <div class="border rounded p-2 mb-2">
                                <small class="text-muted d-block">Admin</small>
                                <code class="small">admin</code>
                                <small class="text-muted d-block mt-1">Password:</small>
                                <code class="small">password123</code>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2">
                                <small class="text-muted d-block">User</small>
                                <code class="small">user</code>
                                <small class="text-muted d-block mt-1">Password:</small>
                                <code class="small">password123</code>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle show/hide password
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const icon = this.querySelector('i');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });
</script>
@endsection
