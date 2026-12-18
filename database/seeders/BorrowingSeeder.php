<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Borrowing::count() > 0) {
            return;
        }

        $algoBook = Book::where('isbn', '978-0-262-03384-8')->first();
        $k8sBook = Book::where('isbn', '978-1-0981-0403-0')->first();
        $cleanCode = Book::where('isbn', '978-0-13-468599-1')->first();

        $sokDara = Member::where('member_code', 'MEM-0001')->first();
        $chanSophea = Member::where('member_code', 'MEM-0002')->first();
        $kimLida = Member::where('member_code', 'MEM-0003')->first();

        if ($algoBook && $sokDara && $chanSophea) {
            Borrowing::create([
                'book_id' => $algoBook->book_id,
                'member_id' => $sokDara->member_id,
                'borrow_date' => '2026-11-20',
                'due_date' => '2026-12-04',
                'status' => 'borrowed',
            ]);

            Borrowing::create([
                'book_id' => $algoBook->book_id,
                'member_id' => $chanSophea->member_id,
                'borrow_date' => '2026-11-22',
                'due_date' => '2026-12-06',
                'status' => 'borrowed',
            ]);
        }

        if ($k8sBook && $kimLida) {
            Borrowing::create([
                'book_id' => $k8sBook->book_id,
                'member_id' => $kimLida->member_id,
                'borrow_date' => '2026-11-10',
                'due_date' => '2026-11-24',
                'status' => 'overdue',
            ]);
        }

        if ($cleanCode && $sokDara) {
            Borrowing::create([
                'book_id' => $cleanCode->book_id,
                'member_id' => $sokDara->member_id,
                'borrow_date' => '2026-10-01',
                'due_date' => '2026-10-15',
                'return_date' => '2026-10-12',
                'status' => 'returned',
            ]);
        }
    }
}
