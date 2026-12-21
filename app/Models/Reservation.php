<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Database\Factories\ReservationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $book_id
 * @property int $receive_facility_id
 * @property int|null $book_item_id
 * @property Carbon $reserved_at
 * @property Carbon|null $notified_at
 * @property Carbon|null $received_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['user_id', 'book_id', 'receive_facility_id', 'book_item_id', 'reserved_at', 'notified_at', 'received_at'])]
class Reservation extends Model
{
    /** @use HasFactory<ReservationFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reserved_at' => 'datetime',
            'notified_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Book, $this>
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * @return BelongsTo<Facility, $this>
     */
    public function receiveFacility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'receive_facility_id');
    }

    /**
     * @return BelongsTo<BookItem, $this>
     */
    public function bookItem(): BelongsTo
    {
        return $this->belongsTo(BookItem::class);
    }

    /**
     * Get the status, which is derived from the notified and received dates.
     */
    public function status(): ReservationStatus
    {
        return match (true) {
            $this->received_at !== null => ReservationStatus::Received,
            $this->notified_at !== null => ReservationStatus::Available,
            default => ReservationStatus::Waiting,
        };
    }

    /**
     * Scope the query to reservations with the given status.
     *
     * @param  Builder<Reservation>  $query
     */
    #[Scope]
    protected function ofStatus(Builder $query, ReservationStatus $status): void
    {
        match ($status) {
            ReservationStatus::Waiting => $query->whereNull('notified_at')->whereNull('received_at'),
            ReservationStatus::Available => $query->whereNotNull('notified_at')->whereNull('received_at'),
            ReservationStatus::Received => $query->whereNotNull('received_at'),
        };
    }
}
