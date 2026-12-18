<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_books' => Book::count(),
            'available_copies' => (int) Book::sum('available_copies'),
            'total_members' => Member::count(),
            'active_borrowings' => Borrowing::whereIn('status', ['borrowed', 'overdue'])->count(),
        ];

        $recentBooks = Book::orderByDesc('book_id')->limit(5)->get();

        return view('home', compact('stats', 'recentBooks'));
    }

    public function about(): View
    {
        return view('about');
    }
}
