<?php

namespace App\Models;

use Database\Factories\BookItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $book_id
 * @property int $owner_facility_id
 * @property int $current_facility_id
 * @property string $item_no
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['book_id', 'owner_facility_id', 'current_facility_id', 'item_no'])]
class BookItem extends Model
{
    /** @use HasFactory<BookItemFactory> */
    use HasFactory;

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
    public function ownerFacility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * @return BelongsTo<Facility, $this>
     */
    public function currentFacility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * @return HasOne<Loan, $this>
     */
    public function activeLoan(): HasOne
    {
        return $this->hasOne(Loan::class)->whereNull('returned_date');
    }

    /**
     * @return HasOne<Reservation, $this>
     */
    public function activeReservation(): HasOne
    {
        return $this->hasOne(Reservation::class)->whereNull('received_at');
    }

    /**
     * Determine whether the item is neither on loan nor held for a reservation.
     */
    public function isAvailable(): bool
    {
        return $this->activeLoan === null && $this->activeReservation === null;
    }

    /**
     * Scope the query to items that are neither on loan nor held for a reservation.
     *
     * @param  Builder<BookItem>  $query
     */
    #[Scope]
    protected function available(Builder $query): void
    {
        $query->whereDoesntHave('activeLoan')->whereDoesntHave('activeReservation');
    }
}
