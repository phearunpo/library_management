@extends('layouts.app')

@section('title', 'About')

@section('content')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <h1 class="h3 fw-bold mb-3">About RUPP Library Management</h1>
            <p class="text-muted">
                This application was developed for the <strong>Web &amp; Cloud Technology</strong> course at the
                <strong>Faculty of Engineering, Royal University of Phnom Penh (RUPP)</strong>.
            </p>
            <p class="text-muted mb-4">
                Built with Laravel, PostgreSQL, and Bootstrap 5, it implements the relational database design for
                <strong>Books</strong>, <strong>Members</strong>, and <strong>Borrowings</strong> with full CRUD
                management, search, category filtering, form validation, and pagination.
            </p>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 border rounded-3 h-100">
                        <div class="fw-semibold mb-1"><i class="bi bi-book text-success me-2"></i>Books Catalog</div>
                        <div class="small text-muted">Search by title or author, filter by category, track available copies, and manage shelf locations.</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded-3 h-100">
                        <div class="fw-semibold mb-1"><i class="bi bi-people text-success me-2"></i>Member Directory</div>
                        <div class="small text-muted">Register and search RUPP student members by name or member code with contact details and join dates.</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded-3 h-100">
                        <div class="fw-semibold mb-1"><i class="bi bi-arrow-left-right text-success me-2"></i>Borrowings Tracking</div>
                        <div class="small text-muted">Relational tracking between books and members with PostgreSQL foreign key constraints and cascade delete.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
