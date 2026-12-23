<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Borrowing extends Model
{
    protected $fillable = [
        'book_id', 'member_id', 'issued_by', 'borrowed_at', 'due_at', 'returned_at', 'status',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'due_at' => 'date',
            'returned_at' => 'date',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    // Days past the due date: up to the return date, or up to today if the book is still out.
    public function daysLate(): int
    {
        $end = $this->returned_at ?? today();

        return max(0, (int) $this->due_at->diffInDays($end, false));
    }

    public function fineAmount(): float
    {
        return $this->daysLate() * Fine::PER_DAY;
    }

    // Keep the fine in step with the return details: a late return gets an unpaid fine,
    // an on-time return (or an undone return) has none. A paid fine is never changed.
    public function syncFine(): void
    {
        if ($this->fines()->whereNotNull('paid_at')->exists()) {
            return;
        }

        $amount = $this->status === 'returned' ? $this->fineAmount() : 0;

        if ($amount > 0) {
            $this->fines()->updateOrCreate(['paid_at' => null], ['amount' => $amount]);
        } else {
            $this->fines()->whereNull('paid_at')->delete();
        }
    }
}
