<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_about_pages_render(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('RUPP Library')
            ->assertSee('30')
            ->assertSee('20');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('About RUPP Library Management');
    }

    public function test_books_index_lists_paginated_books_and_supports_search_and_category_filter(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('books.index'))
            ->assertOk()
            ->assertSee('Serious Cryptography')
            ->assertSee('3 copies')
            ->assertSee('No copies')
            ->assertSee('Showing');

        $this->get(route('books.index', ['search' => 'Stauffer']))
            ->assertOk()
            ->assertSee('Laravel: Up & Running')
            ->assertDontSee('Clean Code');

        $this->get(route('books.index', ['category' => 'Database Systems']))
            ->assertOk()
            ->assertSee('Database System Concepts')
            ->assertDontSee('Clean Code');
    }

    public function test_book_creation_validates_fields_and_stores_valid_book(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post(route('books.store'), [
            'isbn' => '978-0-13-468599-1',
            'category' => 'Software Engineering',
            'title' => '',
            'author' => 'Robert C. Martin',
            'published_year' => 2030,
            'copies' => 3,
        ])
            ->assertSessionHasErrors(['isbn', 'title', 'published_year']);

        $this->post(route('books.store'), [
            'isbn' => '978-0-13-110362-7',
            'category' => 'Software Engineering',
            'title' => 'The C Programming Language',
            'author' => 'Brian W. Kernighan',
            'published_year' => 1988,
            'copies' => 4,
            'shelf' => 'ITE-A99',
        ])
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('success', 'Book "The C Programming Language" added');

        $this->assertDatabaseHas('books', [
            'isbn' => '978-0-13-110362-7',
            'title' => 'The C Programming Language',
            'available_copies' => 4,
            'shelf' => 'ITE-A99',
        ]);
    }

    public function test_book_update_and_cascade_delete(): void
    {
        $this->seed(DatabaseSeeder::class);

        $book = Book::where('isbn', '978-0-262-03384-8')->firstOrFail();
        $this->assertGreaterThan(0, Borrowing::where('book_id', $book->book_id)->count());

        $this->put(route('books.update', $book), [
            'isbn' => $book->isbn,
            'category' => $book->category,
            'title' => 'Introduction to Algorithms',
            'author' => $book->author,
            'published_year' => 2009,
            'copies' => 2,
            'shelf' => 'A-03',
        ])
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('success', 'Book "Introduction to Algorithms" updated');

        $this->assertDatabaseHas('books', [
            'book_id' => $book->book_id,
            'available_copies' => 2,
        ]);

        $this->delete(route('books.destroy', $book))
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('success', 'Book "Introduction to Algorithms" deleted');

        $this->assertDatabaseMissing('books', ['book_id' => $book->book_id]);
        $this->assertDatabaseMissing('borrowings', ['book_id' => $book->book_id]);
    }

    public function test_members_index_search_and_crud(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('members.index'))
            ->assertOk()
            ->assertSee('MEM-0001')
            ->assertSee('Phearun Po')
            ->assertSee('Phanna Phal');

        $this->get(route('members.index', ['search' => 'MEM-0003']))
            ->assertOk()
            ->assertSee('Phanna Phal')
            ->assertDontSee('Phearun Po');

        $this->post(route('members.store'), [
            'member_code' => 'MEM-0021',
            'full_name' => 'Noun Sovannara',
            'email' => '',
            'phone' => '012 999 888',
            'joined_at' => '2026-12-01',
        ])
            ->assertRedirect(route('members.index'))
            ->assertSessionHas('success', 'Member "Noun Sovannara" added');

        $this->assertDatabaseHas('members', [
            'member_code' => 'MEM-0021',
            'full_name' => 'Noun Sovannara',
            'email' => null,
        ]);
    }
}
