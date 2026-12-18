@extends('layouts.app')

@section('title', 'Borrowings')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2">
            <h1 class="h3 fw-bold mb-0">Borrowings</h1>
            <span class="badge bg-secondary rounded-2 px-2 py-1">{{ $borrowings->total() }}</span>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body border-bottom py-3">
            <form method="GET" action="{{ route('borrowings.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white text-muted border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control border-start-0"
                            placeholder="Search by book title, ISBN, or member"
                        >
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All statuses</option>
                        <option value="borrowed" @selected(request('status') === 'borrowed')>Borrowed</option>
                        <option value="overdue" @selected(request('status') === 'overdue')>Overdue</option>
                        <option value="returned" @selected(request('status') === 'returned')>Returned</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-rupp btn-sm fw-medium">Filter</button>
                </div>
                <div class="col-md-2 d-grid">
                    <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light small">
                    <tr>
                        <th class="ps-3">Book</th>
                        <th>Member</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th class="pe-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowings as $borrowing)
                        <tr>
                            <td class="ps-3">
                                @if ($borrowing->book)
                                    <a href="{{ route('books.show', $borrowing->book) }}" class="fw-semibold text-dark text-decoration-none">
                                        {{ $borrowing->book->title }}
                                    </a>
                                    <div class="small text-muted font-monospace">{{ $borrowing->book->isbn }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($borrowing->member)
                                    <a href="{{ route('members.show', $borrowing->member) }}" class="fw-medium text-dark text-decoration-none">
                                        {{ $borrowing->member->full_name }}
                                    </a>
                                    <div class="small text-muted font-monospace">{{ $borrowing->member->member_code }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="small">{{ $borrowing->borrow_date?->format('d M Y') ?? '-' }}</td>
                            <td class="small">{{ $borrowing->due_date?->format('d M Y') ?? '-' }}</td>
                            <td class="small">{{ $borrowing->return_date?->format('d M Y') ?? '-' }}</td>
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
                            <td colspan="6" class="text-center text-muted py-5">
                                No borrowing records found.
                                @if (request()->hasAny(['search', 'status']))
                                    <a href="{{ route('borrowings.index') }}" class="text-success ms-1">Clear filters</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($borrowings->total() > 0)
            <div class="card-footer bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <div class="small text-muted">
                    Showing <strong>{{ $borrowings->firstItem() }}</strong> to <strong>{{ $borrowings->lastItem() }}</strong> of <strong>{{ $borrowings->total() }}</strong> results
                </div>
                <div>
                    {{ $borrowings->onEachSide(1)->links('partials.pagination') }}
                </div>
            </div>
        @endif
    </div>
@endsection
