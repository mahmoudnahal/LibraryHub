<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@libraryhub.test'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        $member = User::firstOrCreate(
            ['email' => 'member@libraryhub.test'],
            ['name' => 'Sara Member', 'password' => Hash::make('password'), 'role' => 'member']
        );

        $tech = Category::firstOrCreate(['name' => 'Technology']);
        $fiction = Category::firstOrCreate(['name' => 'Fiction']);

        $books = [
            ['Clean Code', 'Robert C. Martin', $tech, 3],
            ['The Pragmatic Programmer', 'Andrew Hunt', $tech, 2],
            ['1984', 'George Orwell', $fiction, 4],
            ['The Alchemist', 'Paulo Coelho', $fiction, 2],
        ];

        foreach ($books as [$title, $author, $category, $copies]) {
            Book::firstOrCreate(
                ['title' => $title],
                ['author' => $author, 'category_id' => $category->id, 'copies' => $copies, 'available' => $copies]
            );
        }

        if (Loan::count() === 0) {
            $clean = Book::where('title', 'Clean Code')->first();
            $orwell = Book::where('title', '1984')->first();

            Loan::create([
                'user_id' => $member->id,
                'book_id' => $clean->id,
                'borrowed_at' => today()->subDays(20),
                'due_at' => today()->subDays(6),
            ]);
            $clean->decrement('available');

            Loan::create([
                'user_id' => $member->id,
                'book_id' => $orwell->id,
                'borrowed_at' => today()->subDays(3),
                'due_at' => today()->addDays(11),
            ]);
            $orwell->decrement('available');
        }
    }
}
