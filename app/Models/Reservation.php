<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Database\Factories\ReservationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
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
 * @property int $position
 * @property ReservationStatus $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['user_id', 'book_id', 'receive_facility_id', 'book_item_id', 'reserved_at', 'notified_at', 'received_at'])]
class Reservation extends Model
{
    protected $appends = ['position', 'status'];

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
     * Get the place in the waiting line, or 0 once a copy has been set aside for the user.
     *
     * @return Attribute<int, never>
     */
    protected function position(): Attribute
    {
        return Attribute::make(
            get: function (): int {
                if ($this->notified_at !== null) {
                    return 0;
                }

                $position = Reservation::query()
                    ->where('book_id', $this->book_id)
                    ->whereNull('notified_at')
                    ->where(function ($query): void {
                        $query
                            ->where('reserved_at', '<', $this->reserved_at)
                            ->orWhere(function ($tieBreakerQuery): void {
                                $tieBreakerQuery
                                    ->where('reserved_at', '=', $this->reserved_at)
                                    ->where('id', '<=', $this->id);
                            });
                    })
                    ->count();

                return max($position, 1);
            },
        );
    }

    /**
     * @return Attribute<ReservationStatus, never>
     */
    protected function status(): Attribute
    {
        return Attribute::make(
            get: function (): ReservationStatus {
                if ($this->received_at !== null) {
                    return ReservationStatus::Received;
                }

                if ($this->notified_at !== null) {
                    return ReservationStatus::Available;
                }

                return ReservationStatus::Waiting;
            },
        );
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
}
