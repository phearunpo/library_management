@extends('layouts.app')

@section('title', 'New book')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h1 class="h5 fw-semibold mb-0">+ New book</h1>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('books.store') }}" novalidate>
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="isbn" class="form-label small fw-medium">
                                    ISBN <span class="required-star">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="isbn"
                                    name="isbn"
                                    value="{{ old('isbn') }}"
                                    class="form-control @error('isbn') is-invalid @enderror"
                                    placeholder="e.g. 978-0-13-468599-1"
                                >
                                @error('isbn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="category" class="form-label small fw-medium">
                                    Category <span class="required-star">*</span>
                                </label>
                                <select
                                    id="category"
                                    name="category"
                                    class="form-select @error('category') is-invalid @enderror"
                                >
                                    <option value="">Select a category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category }}" @selected(old('category') === $category)>
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="title" class="form-label small fw-medium">
                                    Title <span class="required-star">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    value="{{ old('title') }}"
                                    class="form-control @error('title') is-invalid @enderror"
                                >
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="author" class="form-label small fw-medium">
                                    Author <span class="required-star">*</span>
                                </label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text bg-light text-muted">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input
                                        type="text"
                                        id="author"
                                        name="author"
                                        value="{{ old('author') }}"
                                        class="form-control @error('author') is-invalid @enderror"
                                    >
                                    @error('author')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="published_year" class="form-label small fw-medium">
                                    Year <span class="required-star">*</span>
                                </label>
                                <input
                                    type="number"
                                    id="published_year"
                                    name="published_year"
                                    value="{{ old('published_year') }}"
                                    class="form-control @error('published_year') is-invalid @enderror"
                                    placeholder="2024"
                                >
                                @error('published_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="copies" class="form-label small fw-medium">
                                    Copies <span class="required-star">*</span>
                                </label>
                                <input
                                    type="number"
                                    id="copies"
                                    name="copies"
                                    value="{{ old('copies', 1) }}"
                                    class="form-control @error('copies') is-invalid @enderror"
                                    min="0"
                                >
                                @error('copies')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="shelf" class="form-label small fw-medium">Shelf</label>
                                <input
                                    type="text"
                                    id="shelf"
                                    name="shelf"
                                    value="{{ old('shelf') }}"
                                    class="form-control @error('shelf') is-invalid @enderror"
                                    placeholder="e.g. ITE-A01"
                                >
                                @error('shelf')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-rupp px-3">
                                <i class="bi bi-floppy me-1"></i> Save
                            </button>
                            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary px-3">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
