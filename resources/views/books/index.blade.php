@extends('layouts.app')

@section('title', 'Books')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2">
            <h1 class="h3 fw-bold mb-0">Books</h1>
            <span class="badge bg-secondary rounded-2 px-2 py-1">{{ $books->total() }}</span>
        </div>
        @can('create', \App\Models\Book::class)
            <a href="{{ route('books.create') }}" class="btn btn-rupp btn-sm px-3 py-2 fw-medium">
                + New book
            </a>
        @endcan
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body border-bottom py-3">
            <form method="GET" action="{{ route('books.index') }}" class="row g-2 align-items-center">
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
                            placeholder="Search by title or author"
                        >
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select form-select-sm">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') === $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-rupp btn-sm fw-medium">Filter</button>
                </div>
                <div class="col-md-2 d-grid">
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light small">
                    <tr>
                        <th class="ps-3">ISBN</th>
                        <th>Title / Author</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Copies</th>
                        <th class="text-end pe-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td class="ps-3 text-muted small text-nowrap font-monospace">{{ $book->isbn }}</td>
                            <td>
                                <a href="{{ route('books.show', $book) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $book->title }}
                                </a>
                                <div class="small text-muted">{{ $book->author }}</div>
                            </td>
                            <td>
                                <span class="badge-category">{{ $book->category }}</span>
                            </td>
                            <td class="small">{{ $book->published_year ?? '-' }}</td>
                            <td>
                                @if ($book->available_copies > 0)
                                    <span class="badge-copies-ok">
                                        {{ $book->available_copies }} {{ \Illuminate\Support\Str::plural('copy', $book->available_copies) }}
                                    </span>
                                @else
                                    <span class="badge-copies-zero">No copies</span>
                                @endif
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('books.show', $book) }}" class="btn btn-outline-primary action-btn" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @can('update', $book)
                                        <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-secondary action-btn" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endcan
                                    @can('delete', $book)
                                        <button
                                            type="button"
                                            class="btn btn-outline-danger action-btn"
                                            title="Delete"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteBookModal"
                                            data-book-title="{{ $book->title }}"
                                            data-delete-url="{{ route('books.destroy', $book) }}"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                No books found.
                                @if (request()->hasAny(['search', 'category']))
                                    <a href="{{ route('books.index') }}" class="text-success ms-1">Clear filters</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($books->total() > 0)
            <div class="card-footer bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <div class="small text-muted">
                    Showing <strong>{{ $books->firstItem() }}</strong> to <strong>{{ $books->lastItem() }}</strong> of <strong>{{ $books->total() }}</strong> results
                </div>
                <div>
                    {{ $books->onEachSide(1)->links('partials.pagination') }}
                </div>
            </div>
        @endif
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteBookModal" tabindex="-1" aria-labelledby="deleteBookModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 pb-2">
                    <h5 class="modal-title fw-semibold d-flex align-items-center gap-2" id="deleteBookModalLabel">
                        <i class="bi bi-exclamation-triangle text-danger"></i>
                        <span>Delete book</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-1">
                    <p class="mb-0 text-secondary">
                        Delete <strong id="deleteBookTitle" class="text-dark"></strong>? Its borrowings are deleted too. This cannot be undone.
                    </p>
                </div>
                <div class="modal-footer border-top-0 pt-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteBookForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm px-3">
                            <i class="bi bi-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteModal = document.getElementById('deleteBookModal');
        if (!deleteModal) return;

        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const title = button.getAttribute('data-book-title');
            const url = button.getAttribute('data-delete-url');

            document.getElementById('deleteBookTitle').textContent = title;
            document.getElementById('deleteBookForm').setAttribute('action', url);
        });
    });
</script>
@endpush
