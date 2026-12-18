@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success mb-3" style="width: 52px; height: 52px;">
                            <i class="bi bi-book-half fs-4"></i>
                        </div>
                        <h1 class="h4 fw-bold mb-1">Sign in to RUPP Library</h1>
                        <p class="text-muted small mb-0">Enter your staff credentials to access the library system.</p>
                    </div>

                    <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-medium">
                                Email address <span class="required-star">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="admin@library.rupp.edu.kh"
                                required
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-medium">
                                Password <span class="required-star">*</span>
                            </label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="••••••••"
                                required
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember" @checked(old('remember'))>
                            <label class="form-check-label small text-muted" for="remember">
                                Remember me
                            </label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-rupp fw-medium py-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Log in
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="small text-muted">
                        <div class="fw-semibold text-dark mb-1">Demo Accounts (password: <code>password</code>)</div>
                        <div>Admin: <code>admin@library.rupp.edu.kh</code></div>
                        <div>Librarian: <code>librarian@library.rupp.edu.kh</code></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
