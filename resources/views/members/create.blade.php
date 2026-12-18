@extends('layouts.app')

@section('title', 'New member')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h1 class="h5 fw-semibold mb-0">
                        <i class="bi bi-person-plus text-success me-2"></i>New member
                    </h1>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('members.store') }}" novalidate>
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="member_code" class="form-label small fw-medium">
                                    Member Code <span class="required-star">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="member_code"
                                    name="member_code"
                                    value="{{ old('member_code', $nextCode) }}"
                                    class="form-control font-monospace @error('member_code') is-invalid @enderror"
                                >
                                @error('member_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-8">
                                <label for="full_name" class="form-label small fw-medium">
                                    Full Name <span class="required-star">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="full_name"
                                    name="full_name"
                                    value="{{ old('full_name') }}"
                                    class="form-control @error('full_name') is-invalid @enderror"
                                    placeholder="e.g. Sok Dara"
                                >
                                @error('full_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-medium">Email</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="name@student.rupp.edu.kh"
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label small fw-medium">Phone</label>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="e.g. +855 12 345 678"
                                >
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-8">
                                <label for="address" class="form-label small fw-medium">Address</label>
                                <input
                                    type="text"
                                    id="address"
                                    name="address"
                                    value="{{ old('address') }}"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Optional"
                                >
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="joined_at" class="form-label small fw-medium">Joined Date</label>
                                <input
                                    type="date"
                                    id="joined_at"
                                    name="joined_at"
                                    value="{{ old('joined_at', date('Y-m-d')) }}"
                                    class="form-control @error('joined_at') is-invalid @enderror"
                                >
                                @error('joined_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-rupp px-3">
                                <i class="bi bi-floppy me-1"></i> Save
                            </button>
                            <a href="{{ route('members.index') }}" class="btn btn-outline-secondary px-3">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
