<?php

namespace App\Models;

use App\Enums\MaterialType;
use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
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
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['category_id', 'title', 'image_url', 'material_type',
    'author', 'publisher', 'isbn'])]
class Book extends Model
{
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
     * Scope the query to books whose title, author, publisher, or ISBN contains the keyword.
     *
     * @param  Builder<Book>  $query
     */
    #[Scope]
    protected function search(Builder $query, string $keyword): void
    {
        $query->where(fn (Builder $query) => $query
            ->whereLike('title', "%{$keyword}%")
            ->orWhereLike('author', "%{$keyword}%")
            ->orWhereLike('publisher', "%{$keyword}%")
            ->orWhereLike('isbn', "%{$keyword}%"));
    }
}
