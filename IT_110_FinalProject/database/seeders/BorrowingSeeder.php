<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $books   = Book::all();
        $members = Member::all();
        $userId  = User::first()?->id;

        if ($books->isEmpty() || $members->isEmpty()) {
            $this->command->warn('Seed books and members first, then run BorrowingSeeder.');
            return;
        }

        for ($i = 0; $i < 12; $i++) {
            $book       = $books[$i % $books->count()];
            $member     = $members[$i % $members->count()];
            $borrowedAt = now()->subDays(24 - ($i * 2));
            $dueAt      = $borrowedAt->copy()->addDays(7);

            // Some stay borrowed (a few of them will show as overdue), the rest are returned
            $stillBorrowed = ($i % 3 === 0) || $i === 11;

            if ($stillBorrowed && $book->available_copies < 1) {
                $stillBorrowed = false;
            }

            Borrowing::create([
                'book_id'     => $book->id,
                'member_id'   => $member->id,
                'issued_by'   => $userId,
                'borrowed_at' => $borrowedAt->toDateString(),
                'due_at'      => $dueAt->toDateString(),
                'returned_at' => $stillBorrowed ? null : $borrowedAt->copy()->addDays(3 + ($i % 4))->toDateString(),
                'status'      => $stillBorrowed ? 'borrowed' : 'returned',
            ]);

            if ($stillBorrowed) {
                $book->decrement('available_copies');
            }
        }
    }
}
