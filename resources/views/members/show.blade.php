@extends('layouts.app')

@section('title', $member->full_name)

@section('content')
    <div class="mb-3">
        <a href="{{ route('members.index') }}" class="text-decoration-none text-muted small">
            &larr; Back to Members
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <span class="badge bg-secondary font-monospace mb-2">{{ $member->member_code }}</span>
                    <h1 class="h3 fw-bold mb-1">{{ $member->full_name }}</h1>
                    <div class="text-muted small">Joined {{ $member->joined_at?->format('d M Y') ?? '-' }}</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('members.edit', $member) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Delete {{ addslashes($member->full_name) }}? Their borrowings are deleted too.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>

            <hr>

            <div class="row g-3 small">
                <div class="col-sm-6 col-md-4">
                    <div class="text-muted">Email</div>
                    <div class="fw-medium">{{ $member->email ?? '-' }}</div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="text-muted">Phone</div>
                    <div class="fw-medium">{{ $member->phone ?? '-' }}</div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="text-muted">Address</div>
                    <div class="fw-medium">{{ $member->address ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0">Borrowing History ({{ $member->borrowings->count() }})</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Book</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th class="pe-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($member->borrowings as $borrowing)
                        <tr>
                            <td class="ps-3 fw-medium">
                                @if ($borrowing->book)
                                    <a href="{{ route('books.show', $borrowing->book) }}" class="text-decoration-none text-dark">
                                        {{ $borrowing->book->title }}
                                    </a>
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
                            <td colspan="5" class="text-center text-muted py-4">No borrowing records for this member.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
