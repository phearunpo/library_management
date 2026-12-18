<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RUPP Library') — RUPP Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --rupp-green: #157c4b;
            --rupp-green-dark: #11643c;
        }
        body {
            background-color: #f6f8fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #1f2937;
        }
        .navbar-rupp {
            background-color: var(--rupp-green);
        }
        .navbar-rupp .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }
        .navbar-rupp .nav-link:hover,
        .navbar-rupp .nav-link.active {
            color: #ffffff;
        }
        .btn-rupp {
            background-color: var(--rupp-green);
            border-color: var(--rupp-green);
            color: #ffffff;
        }
        .btn-rupp:hover,
        .btn-rupp:focus {
            background-color: var(--rupp-green-dark);
            border-color: var(--rupp-green-dark);
            color: #ffffff;
        }
        .badge-category {
            background-color: #eef1f5;
            color: #374151;
            font-weight: 500;
            font-size: 0.78rem;
            padding: 0.35em 0.65em;
            border-radius: 0.375rem;
        }
        .badge-copies-ok {
            background-color: #198754;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 0.35em 0.7em;
            border-radius: 999px;
        }
        .badge-copies-zero {
            background-color: #dc3545;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 0.35em 0.7em;
            border-radius: 999px;
        }
        .table > :not(caption) > * > * {
            vertical-align: middle;
        }
        .action-btn {
            width: 30px;
            height: 30px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.375rem;
        }
        .pagination .page-link {
            color: #374151;
            border-color: #dee2e6;
        }
        .pagination .page-item.active .page-link {
            background-color: var(--rupp-green);
            border-color: var(--rupp-green);
            color: #ffffff;
        }
        .page-container {
            max-width: 1100px;
        }
        .required-star {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-rupp shadow-sm">
        <div class="container page-container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-book-half"></i>
                <span>RUPP Library</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                @auth
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">Books</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}">Members</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}" href="{{ route('borrowings.index') }}">Borrowings</a>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        @can('create', \App\Models\Book::class)
                            <a href="{{ route('books.create') }}" class="btn btn-light btn-sm fw-semibold text-success px-3">
                                + New book
                            </a>
                        @endcan

                        <span class="text-white-50 small ms-lg-2">
                            {{ auth()->user()->name }}
                            <span class="badge bg-light text-success text-capitalize ms-1">{{ auth()->user()->role }}</span>
                        </span>

                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </button>
                        </form>
                    </div>
                @else
                    <div class="ms-auto">
                        <a href="{{ route('login') }}" class="btn btn-light btn-sm fw-semibold text-success px-3">
                            Log in
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container page-container py-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="py-3 mt-auto border-top bg-white">
        <div class="container page-container text-center text-muted small">
            Created by IT Engineering Student &middot; Web &amp; Cloud Technology | Faculty of Engineering, RUPP
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
