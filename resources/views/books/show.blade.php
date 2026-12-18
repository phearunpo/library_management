@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <div class="mb-3">
        <a href="{{ route('books.index') }}" class="text-decoration-none text-muted small">
            &larr; Back to Books
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge-category">{{ $book->category }}</span>
                        @if ($book->available_copies > 0)
                            <span class="badge-copies-ok">{{ $book->available_copies }} {{ \Illuminate\Support\Str::plural('copy', $book->available_copies) }}</span>
                        @else
                            <span class="badge-copies-zero">No copies</span>
                        @endif
                    </div>
                    <h1 class="h3 fw-bold mb-1">{{ $book->title }}</h1>
                    <div class="text-muted">by {{ $book->author }}</div>
                </div>
                <div class="d-flex gap-2">
                    @can('update', $book)
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                    @endcan
                    @can('delete', $book)
                        <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete {{ addslashes($book->title) }}? Its borrowings are deleted too.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash me-1"></i>Delete
                            </button>
                        </form>
                    @endcan
                </div>
            </div>

            <hr>

            <div class="row g-3 small">
                <div class="col-sm-4">
                    <div class="text-muted">ISBN</div>
                    <div class="fw-medium font-monospace">{{ $book->isbn }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="text-muted">Published Year</div>
                    <div class="fw-medium">{{ $book->published_year ?? '-' }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="text-muted">Shelf</div>
                    <div class="fw-medium">{{ $book->shelf ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0">Borrowing History ({{ $book->borrowings->count() }})</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Member</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th class="pe-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($book->borrowings as $borrowing)
                        <tr>
                            <td class="ps-3 fw-medium">
                                @if ($borrowing->member)
                                    <a href="{{ route('members.show', $borrowing->member) }}" class="text-decoration-none text-dark">
                                        {{ $borrowing->member->full_name }}
                                    </a>
                                    <span class="text-muted ms-1">({{ $borrowing->member->member_code }})</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $borrowing->borrow_date?->format('d M Y') }}</td>
                            <td>{{ $borrowing->due_date?->format('d M Y') }}</td>
                            <td>{{ $borrowing->return_date?->format('d M Y') ?? '-' }}</td>
                            <td class="pe-3">
                                @if ($borrowing->status === 'returned')
                                    <span class="badge bg-success-subtle text-success">Returned</span>
                                @elseif ($borrowing->status === 'overdue')
                                    <span class="badge bg-danger-subtle text-danger">Overdue</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis">Borrowed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No borrowing records for this book.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
