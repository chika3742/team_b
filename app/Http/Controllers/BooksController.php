<?php

namespace App\Http\Controllers;

use App\Enums\MaterialType;
use App\Http\Resources\BookCollection;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class BooksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'material_type' => ['nullable', Rule::enum(MaterialType::class)],
            'category_id' => ['nullable', 'integer'],
        ]);

        $books = new BookCollection(Book::query()
            ->when($validated['q'] ?? null, fn (Builder $query, string $keyword) => $query->where(fn (Builder $query) => $query
                ->whereLike('title', "%{$keyword}%")
                ->orWhereLike('author', "%{$keyword}%")
                ->orWhereLike('publisher', "%{$keyword}%")
                ->orWhereLike('isbn', "%{$keyword}%")))
            ->when($validated['material_type'] ?? null, fn (Builder $query, string $materialType) => $query->where('material_type', $materialType))
            ->when($validated['category_id'] ?? null, fn (Builder $query, string $categoryId) => $query->where('category_id', $categoryId))
            ->withCount([
                'waitingReservations',
                'availableItems as available_count',
            ])
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString());

        return Inertia::render('books/index', $books->response($request)->getData(true));
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Book $book): Response
    {
        $resource = new BookResource($book
            ->load(['category', 'items.currentFacility', 'items.activeLoan', 'items.activeReservation'])
            ->loadCount(['waitingReservations']));

        return Inertia::render('books/show', $resource->response($request)->getData(true));
    }
}
