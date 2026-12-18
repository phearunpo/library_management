<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $query = Book::query();

        if ($request->filled('search')) {
            $term = mb_strtolower(trim($request->string('search')->toString()));
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(title) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(author) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(isbn) LIKE ?', ["%{$term}%"]);
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        $books = $query->orderByDesc('book_id')->paginate(10)->withQueryString();

        $dbCategories = Book::query()->distinct()->pluck('category')->filter()->all();
        $categories = array_values(array_unique(array_merge(Book::CATEGORIES, $dbCategories)));

        return view('books.index', compact('books', 'categories'));
    }

    public function create(): View
    {
        Gate::authorize('create', Book::class);

        $categories = Book::CATEGORIES;

        return view('books.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Book::class);

        $currentYear = (int) date('Y');

        $validated = $request->validate([
            'isbn' => ['required', 'string', 'max:50', 'unique:books,isbn'],
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'published_year' => ['required', 'integer', "between:1900,{$currentYear}"],
            'copies' => ['required', 'integer', 'min:0', 'max:1000'],
            'shelf' => ['nullable', 'string', 'max:50'],
        ], [
            'published_year.between' => "Must be 1900 to {$currentYear}.",
        ]);

        $book = Book::create([
            'isbn' => $validated['isbn'],
            'category' => $validated['category'],
            'title' => $validated['title'],
            'author' => $validated['author'],
            'published_year' => $validated['published_year'],
            'total_copies' => $validated['copies'],
            'available_copies' => $validated['copies'],
            'shelf' => $validated['shelf'] ?? null,
        ]);

        return redirect()
            ->route('books.index')
            ->with('success', "Book \"{$book->title}\" added");
    }

    public function show(Book $book): View
    {
        $book->load(['borrowings' => function ($q) {
            $q->with('member')->orderByDesc('borrow_date');
        }]);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        Gate::authorize('update', $book);

        $categories = array_values(array_unique(array_merge(Book::CATEGORIES, [$book->category])));

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        Gate::authorize('update', $book);

        $currentYear = (int) date('Y');

        $validated = $request->validate([
            'isbn' => ['required', 'string', 'max:50', Rule::unique('books', 'isbn')->ignore($book->book_id, 'book_id')],
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'published_year' => ['required', 'integer', "between:1900,{$currentYear}"],
            'copies' => ['required', 'integer', 'min:0', 'max:1000'],
            'shelf' => ['nullable', 'string', 'max:50'],
        ], [
            'published_year.between' => "Must be 1900 to {$currentYear}.",
        ]);

        $book->update([
            'isbn' => $validated['isbn'],
            'category' => $validated['category'],
            'title' => $validated['title'],
            'author' => $validated['author'],
            'published_year' => $validated['published_year'],
            'total_copies' => $validated['copies'],
            'available_copies' => $validated['copies'],
            'shelf' => $validated['shelf'] ?? null,
        ]);

        return redirect()
            ->route('books.index')
            ->with('success', "Book \"{$book->title}\" updated");
    }

    public function destroy(Book $book): RedirectResponse
    {
        Gate::authorize('delete', $book);

        $title = $book->title;
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', "Book \"{$title}\" deleted");
    }
}
