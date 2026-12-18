@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="bg-white rounded-3 shadow-sm p-4 p-md-5 mb-4 border">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-success-subtle text-success mb-2">IT Engineering Student Project &middot; Faculty of Engineering, RUPP</span>
                <h1 class="h2 fw-bold mb-2">Welcome to RUPP IT Engineering Library</h1>
                <p class="text-muted mb-4">
                    Created by an Information Technology Engineering (ITE) student at RUPP to browse the IT Engineering catalog, manage book inventory, and track registered library members.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('books.index') }}" class="btn btn-rupp">
                        <i class="bi bi-journal-bookmark me-1"></i> Browse Books
                    </a>
                    <a href="{{ route('members.index') }}" class="btn btn-outline-success">
                        <i class="bi bi-people me-1"></i> View Members
                    </a>
                    <a href="{{ route('books.create') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-plus-lg me-1"></i> Add New Book
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Total Titles</div>
                    <div class="h3 fw-bold mb-0">{{ $stats['total_books'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Available Copies</div>
                    <div class="h3 fw-bold text-success mb-0">{{ $stats['available_copies'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Registered Members</div>
                    <div class="h3 fw-bold mb-0">{{ $stats['total_members'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Active Borrowings</div>
                    <div class="h3 fw-bold text-warning mb-0">{{ $stats['active_borrowings'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-semibold mb-0">Recently Added Books</h2>
            <a href="{{ route('books.index') }}" class="small text-success text-decoration-none fw-medium">View all &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light small text-muted">
                    <tr>
                        <th class="ps-3">ISBN</th>
                        <th>Title / Author</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th class="pe-3">Copies</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBooks as $book)
                        <tr>
                            <td class="ps-3 text-muted small font-monospace">{{ $book->isbn }}</td>
                            <td>
                                <a href="{{ route('books.show', $book) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $book->title }}
                                </a>
                                <div class="small text-muted">{{ $book->author }}</div>
                            </td>
                            <td><span class="badge-category">{{ $book->category }}</span></td>
                            <td>{{ $book->published_year ?? '-' }}</td>
                            <td class="pe-3">
                                @if ($book->available_copies > 0)
                                    <span class="badge-copies-ok">{{ $book->available_copies }} {{ \Illuminate\Support\Str::plural('copy', $book->available_copies) }}</span>
                                @else
                                    <span class="badge-copies-zero">No copies</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No books yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
