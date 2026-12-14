<?php

namespace App\Http\Controllers;

use App\Enums\MaterialType;
use App\Http\Resources\BookCollection;
use App\Http\Resources\BookResource;
use App\Models\Book;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BooksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): BookCollection
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'material_type' => ['nullable', Rule::enum(MaterialType::class)],
            'category_id' => ['nullable', 'integer'],
        ]);

        return new BookCollection(Book::query()
            ->when($validated['q'] ?? null, fn (Builder $query, string $keyword) => $query->where(fn (Builder $query) => $query
                ->whereLike('title', "%{$keyword}%")
                ->orWhereLike('author', "%{$keyword}%")
                ->orWhereLike('publisher', "%{$keyword}%")
                ->orWhereLike('isbn', "%{$keyword}%")))
            ->when($validated['material_type'] ?? null, fn (Builder $query, string $materialType) => $query->where('material_type', $materialType))
            ->when($validated['category_id'] ?? null, fn (Builder $query, string $categoryId) => $query->where('category_id', $categoryId))
            ->withCount([
                'waitingReservations',
                'items as available_count' => fn (Builder $query) => $query->available(),
            ])
            ->paginate(20)
            ->withQueryString());
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return new BookResource($book
            ->load(['category', 'items.currentFacility'])
            ->loadCount(['waitingReservations']));
    }
}
