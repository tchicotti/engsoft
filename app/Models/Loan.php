<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'student_id',
        'due_date',
        'returned_at',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'returned_at' => 'datetime',
        ];
    }

    /**
     * Get the book of the loan.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Get the student of the loan.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Check if the loan is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->returned_at === null && $this->due_date->isPast();
    }

    /**
     * Check if the loan is active (not returned).
     */
    public function isActive(): bool
    {
        return $this->returned_at === null;
    }

    /**
     * Calculate the default due date (7 days from now, avoiding weekends).
     */
    public static function calculateDefaultDueDate(): CarbonInterface
    {
        $dueDate = now()->addDays(7);

        // If due date falls on Saturday, move to Monday
        if ($dueDate->isSaturday()) {
            $dueDate = $dueDate->addDays(2);
        }

        // If due date falls on Sunday, move to Monday
        if ($dueDate->isSunday()) {
            $dueDate = $dueDate->addDay();
        }

        return $dueDate;
    }

    /**
     * Validate if the due date is valid (at least 7 days and not on weekend).
     */
    public static function isValidDueDate(CarbonInterface $date): bool
    {
        $minDate = now()->addDays(7)->startOfDay();

        // Must be at least 7 days from now
        if ($date->startOfDay()->lt($minDate)) {
            return false;
        }

        // Must not be on weekend
        if ($date->isWeekend()) {
            return false;
        }

        return true;
    }
}
