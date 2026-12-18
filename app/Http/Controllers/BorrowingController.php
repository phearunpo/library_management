<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Borrowing::with(['book', 'member']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $term = mb_strtolower(trim($request->string('search')->toString()));
            $query->where(function ($q) use ($term) {
                $q->whereHas('book', function ($bookQuery) use ($term) {
                    $bookQuery->whereRaw('LOWER(title) LIKE ?', ["%{$term}%"])
                        ->orWhereRaw('LOWER(isbn) LIKE ?', ["%{$term}%"]);
                })->orWhereHas('member', function ($memberQuery) use ($term) {
                    $memberQuery->whereRaw('LOWER(full_name) LIKE ?', ["%{$term}%"])
                        ->orWhereRaw('LOWER(member_code) LIKE ?', ["%{$term}%"]);
                });
            });
        }

        $borrowings = $query->orderByDesc('borrow_date')
            ->orderByDesc('borrowing_id')
            ->paginate(10)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }
}
