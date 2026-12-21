<?php

namespace App\Models;

use App\Enums\MaterialType;
use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $category_id
 * @property string $title
 * @property string|null $image_url
 * @property MaterialType $material_type
 * @property string $author
 * @property string $publisher
 * @property string|null $isbn
 * @property int $waiting_count
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['category_id', 'title', 'image_url', 'material_type',
    'author', 'publisher', 'isbn'])]
class Book extends Model
{
    protected $appends = ['waiting_count'];

    /** @use HasFactory<BookFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'material_type' => MaterialType::class,
        ];
    }

    /**
     * @return Attribute<int, never>
     */
    protected function waitingCount(): Attribute
    {
        return Attribute::make(
            get: function (): int {
                $loadedCount = $this->getAttributes()['waiting_count'] ?? null;

                return $loadedCount !== null
                    ? (int) $loadedCount
                    : $this->reservations()->whereNull('received_at')->count();
            },
        );
    }

    /**
     * @param  Builder<Book>  $query
     * @return Builder<Book>
     */
    public function scopeWithWaitingCount(Builder $query): Builder
    {
        return $query->withCount([
            'reservations as waiting_count' => fn (Builder $reservationQuery) => $reservationQuery->whereNull('received_at'),
        ]);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<BookItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(BookItem::class);
    }

    /**
     * @return HasMany<BookItem, $this>
     */
    public function availableItems(): HasMany
    {
        return $this->items()->available();
    }

    /**
     * @return HasMany<Reservation, $this>
     */
    public function waitingReservations(): HasMany
    {
        return $this->hasMany(Reservation::class)->whereNull('notified_at');
    }

    /**
     * @return HasMany<Reservation, $this>
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
