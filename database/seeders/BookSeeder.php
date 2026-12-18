<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            // Software Engineering
            ['isbn' => '978-0-13-468599-1', 'title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category' => 'Software Engineering', 'publisher' => 'Prentice Hall', 'published_year' => 2008, 'total_copies' => 3, 'available_copies' => 3, 'shelf' => 'ITE-A01'],
            ['isbn' => '978-0-13-449416-6', 'title' => 'Clean Architecture', 'author' => 'Robert C. Martin', 'category' => 'Software Engineering', 'publisher' => 'Prentice Hall', 'published_year' => 2017, 'total_copies' => 4, 'available_copies' => 4, 'shelf' => 'ITE-A02'],
            ['isbn' => '978-0-13-235088-4', 'title' => 'The Pragmatic Programmer', 'author' => 'David Thomas & Andrew Hunt', 'category' => 'Software Engineering', 'publisher' => 'Addison-Wesley', 'published_year' => 2019, 'total_copies' => 4, 'available_copies' => 3, 'shelf' => 'ITE-A03'],
            ['isbn' => '978-0-20-163361-0', 'title' => 'Design Patterns: Elements of Reusable Object-Oriented Software', 'author' => 'Erich Gamma', 'category' => 'Software Engineering', 'publisher' => 'Addison-Wesley', 'published_year' => 1994, 'total_copies' => 3, 'available_copies' => 2, 'shelf' => 'ITE-A04'],
            ['isbn' => '978-0-13-475759-9', 'title' => 'Refactoring: Improving the Design of Existing Code', 'author' => 'Martin Fowler', 'category' => 'Software Engineering', 'publisher' => 'Addison-Wesley', 'published_year' => 2018, 'total_copies' => 3, 'available_copies' => 3, 'shelf' => 'ITE-A05'],

            // Web & Cloud Technology
            ['isbn' => '978-1-4919-1889-0', 'title' => 'Learning PHP, MySQL & JavaScript', 'author' => 'Robin Nixon', 'category' => 'Web & Cloud Technology', 'publisher' => "O'Reilly Media", 'published_year' => 2021, 'total_copies' => 2, 'available_copies' => 2, 'shelf' => 'ITE-B01'],
            ['isbn' => '978-1-4920-4121-4', 'title' => 'Laravel: Up & Running', 'author' => 'Matt Stauffer', 'category' => 'Web & Cloud Technology', 'publisher' => "O'Reilly Media", 'published_year' => 2023, 'total_copies' => 5, 'available_copies' => 4, 'shelf' => 'ITE-B02'],
            ['isbn' => '978-1-0981-0403-0', 'title' => 'Kubernetes: Up and Running', 'author' => 'Brendan Burns & Joe Beda', 'category' => 'Web & Cloud Technology', 'publisher' => "O'Reilly Media", 'published_year' => 2022, 'total_copies' => 3, 'available_copies' => 0, 'shelf' => 'ITE-B03'],
            ['isbn' => '978-1-4920-7800-5', 'title' => 'Cloud Native DevOps with Kubernetes', 'author' => 'John Arundel & Justin Domingus', 'category' => 'Web & Cloud Technology', 'publisher' => "O'Reilly Media", 'published_year' => 2022, 'total_copies' => 3, 'available_copies' => 3, 'shelf' => 'ITE-B04'],
            ['isbn' => '978-1-4919-5029-6', 'title' => 'Building Microservices', 'author' => 'Sam Newman', 'category' => 'Web & Cloud Technology', 'publisher' => "O'Reilly Media", 'published_year' => 2021, 'total_copies' => 4, 'available_copies' => 4, 'shelf' => 'ITE-B05'],

            // Algorithms & Data Structures
            ['isbn' => '978-0-262-03384-8', 'title' => 'Introduction to Algorithms', 'author' => 'Thomas H. Cormen', 'category' => 'Algorithms & Data Structures', 'publisher' => 'MIT Press', 'published_year' => 2022, 'total_copies' => 2, 'available_copies' => 0, 'shelf' => 'ITE-C01'],
            ['isbn' => '978-0-321-57351-3', 'title' => 'Algorithms (4th Edition)', 'author' => 'Robert Sedgewick & Kevin Wayne', 'category' => 'Algorithms & Data Structures', 'publisher' => 'Addison-Wesley', 'published_year' => 2011, 'total_copies' => 5, 'available_copies' => 5, 'shelf' => 'ITE-C02'],
            ['isbn' => '978-1-6172-9223-1', 'title' => 'Grokking Algorithms', 'author' => 'Aditya Y. Bhargava', 'category' => 'Algorithms & Data Structures', 'publisher' => 'Manning', 'published_year' => 2016, 'total_copies' => 6, 'available_copies' => 6, 'shelf' => 'ITE-C03'],
            ['isbn' => '978-3-030-54255-9', 'title' => 'The Algorithm Design Manual', 'author' => 'Steven S. Skiena', 'category' => 'Algorithms & Data Structures', 'publisher' => 'Springer', 'published_year' => 2020, 'total_copies' => 3, 'available_copies' => 2, 'shelf' => 'ITE-C04'],

            // Database Systems
            ['isbn' => '978-0-07-352332-3', 'title' => 'Database System Concepts', 'author' => 'Abraham Silberschatz', 'category' => 'Database Systems', 'publisher' => 'McGraw-Hill', 'published_year' => 2019, 'total_copies' => 5, 'available_copies' => 4, 'shelf' => 'ITE-D01'],
            ['isbn' => '978-1-4493-7332-0', 'title' => 'Designing Data-Intensive Applications', 'author' => 'Martin Kleppmann', 'category' => 'Database Systems', 'publisher' => "O'Reilly Media", 'published_year' => 2017, 'total_copies' => 4, 'available_copies' => 4, 'shelf' => 'ITE-D02'],
            ['isbn' => '978-0-13-397077-7', 'title' => 'Fundamentals of Database Systems', 'author' => 'Ramez Elmasri & Shamkant B. Navathe', 'category' => 'Database Systems', 'publisher' => 'Pearson', 'published_year' => 2015, 'total_copies' => 4, 'available_copies' => 3, 'shelf' => 'ITE-D03'],
            ['isbn' => '978-1-4920-9040-3', 'title' => 'PostgreSQL: Up and Running', 'author' => 'Regina Obe & Leo Hsu', 'category' => 'Database Systems', 'publisher' => "O'Reilly Media", 'published_year' => 2017, 'total_copies' => 3, 'available_copies' => 3, 'shelf' => 'ITE-D04'],

            // Computer Networks
            ['isbn' => '978-0-13-359414-0', 'title' => 'Computer Networking: A Top-Down Approach', 'author' => 'James F. Kurose & Keith W. Ross', 'category' => 'Computer Networks', 'publisher' => 'Pearson', 'published_year' => 2020, 'total_copies' => 5, 'available_copies' => 5, 'shelf' => 'ITE-E01'],
            ['isbn' => '978-0-13-212695-3', 'title' => 'Computer Networks', 'author' => 'Andrew S. Tanenbaum', 'category' => 'Computer Networks', 'publisher' => 'Pearson', 'published_year' => 2021, 'total_copies' => 4, 'available_copies' => 3, 'shelf' => 'ITE-E02'],
            ['isbn' => '978-0-13-579273-5', 'title' => 'CCNA 200-301 Official Cert Guide', 'author' => 'Wendell Odom', 'category' => 'Computer Networks', 'publisher' => 'Cisco Press', 'published_year' => 2020, 'total_copies' => 3, 'available_copies' => 2, 'shelf' => 'ITE-E03'],

            // Operating Systems
            ['isbn' => '978-0-13-409266-9', 'title' => 'Modern Operating Systems', 'author' => 'Andrew S. Tanenbaum', 'category' => 'Operating Systems', 'publisher' => 'Pearson', 'published_year' => 2022, 'total_copies' => 4, 'available_copies' => 2, 'shelf' => 'ITE-F01'],
            ['isbn' => '978-1-119-80036-1', 'title' => 'Operating System Concepts', 'author' => 'Abraham Silberschatz', 'category' => 'Operating Systems', 'publisher' => 'Wiley', 'published_year' => 2018, 'total_copies' => 5, 'available_copies' => 5, 'shelf' => 'ITE-F02'],
            ['isbn' => '978-0-13-427755-4', 'title' => 'UNIX and Linux System Administration Handbook', 'author' => 'Evi Nemeth', 'category' => 'Operating Systems', 'publisher' => 'Addison-Wesley', 'published_year' => 2017, 'total_copies' => 3, 'available_copies' => 3, 'shelf' => 'ITE-F03'],

            // Artificial Intelligence
            ['isbn' => '978-0-13-461099-3', 'title' => 'Artificial Intelligence: A Modern Approach', 'author' => 'Stuart Russell & Peter Norvig', 'category' => 'Artificial Intelligence', 'publisher' => 'Pearson', 'published_year' => 2020, 'total_copies' => 4, 'available_copies' => 4, 'shelf' => 'ITE-G01'],
            ['isbn' => '978-1-0981-2597-4', 'title' => 'Hands-On Machine Learning with Scikit-Learn, Keras & TensorFlow', 'author' => 'Aurélien Géron', 'category' => 'Artificial Intelligence', 'publisher' => "O'Reilly Media", 'published_year' => 2022, 'total_copies' => 4, 'available_copies' => 3, 'shelf' => 'ITE-G02'],
            ['isbn' => '978-0-262-03561-3', 'title' => 'Deep Learning', 'author' => 'Ian Goodfellow & Yoshua Bengio', 'category' => 'Artificial Intelligence', 'publisher' => 'MIT Press', 'published_year' => 2016, 'total_copies' => 2, 'available_copies' => 0, 'shelf' => 'ITE-G03'],

            // Cybersecurity
            ['isbn' => '978-0-13-479410-5', 'title' => 'Computer Security: Principles and Practice', 'author' => 'William Stallings & Lawrie Brown', 'category' => 'Cybersecurity', 'publisher' => 'Pearson', 'published_year' => 2018, 'total_copies' => 4, 'available_copies' => 4, 'shelf' => 'ITE-H01'],
            ['isbn' => '978-1-118-02647-2', 'title' => 'The Web Application Hacker\'s Handbook', 'author' => 'Dafydd Stuttard & Marcus Pinto', 'category' => 'Cybersecurity', 'publisher' => 'Wiley', 'published_year' => 2011, 'total_copies' => 3, 'available_copies' => 2, 'shelf' => 'ITE-H02'],
            ['isbn' => '978-1-5932-7990-5', 'title' => 'Serious Cryptography: A Practical Introduction to Modern Encryption', 'author' => 'Jean-Philippe Aumasson', 'category' => 'Cybersecurity', 'publisher' => 'No Starch Press', 'published_year' => 2017, 'total_copies' => 3, 'available_copies' => 3, 'shelf' => 'ITE-H03'],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(['isbn' => $book['isbn']], $book);
        }
    }
}
