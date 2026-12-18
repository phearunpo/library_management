@extends('layouts.app')

@section('title', 'Members')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2">
            <h1 class="h3 fw-bold mb-0">Members</h1>
            <span class="badge bg-secondary rounded-2 px-2 py-1">{{ $members->total() }}</span>
        </div>
        <a href="{{ route('members.create') }}" class="btn btn-rupp btn-sm px-3 py-2 fw-medium">
            <i class="bi bi-person-plus me-1"></i> New member
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body border-bottom py-3">
            <form method="GET" action="{{ route('members.index') }}" class="row g-2 align-items-center">
                <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white text-muted border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control border-start-0"
                            placeholder="Search by name or member code"
                        >
                    </div>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-rupp btn-sm fw-medium">Search</button>
                </div>
                <div class="col-md-2 d-grid">
                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light small">
                    <tr>
                        <th class="ps-3">Code</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th class="pe-3">Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $member)
                        <tr>
                            <td class="ps-3 text-muted small font-monospace text-nowrap">{{ $member->member_code }}</td>
                            <td>
                                <a href="{{ route('members.show', $member) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $member->full_name }}
                                </a>
                            </td>
                            <td class="small">{{ $member->email ?? '-' }}</td>
                            <td class="small text-nowrap">{{ $member->phone ?? '-' }}</td>
                            <td class="small pe-3 text-nowrap">{{ $member->joined_at?->format('d M Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                No members found.
                                @if (request()->filled('search'))
                                    <a href="{{ route('members.index') }}" class="text-success ms-1">Clear search</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($members->total() > 0)
            <div class="card-footer bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <div class="small text-muted">
                    Showing <strong>{{ $members->firstItem() }}</strong> to <strong>{{ $members->lastItem() }}</strong> of <strong>{{ $members->total() }}</strong> results
                </div>
                <div>
                    {{ $members->onEachSide(1)->links('partials.pagination') }}
                </div>
            </div>
        @endif
    </div>
@endsection
