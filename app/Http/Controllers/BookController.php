<?php

namespace App\Http\Controllers;

use App\Enums\BookItemStatus;
use App\Models\Book;
use App\Models\Facility;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use Inertia\Response;

class BookController extends Controller
{
    /**
     * Show the book detail page with the number of available items at each facility.
     */
    public function show(Book $book): Response
    {
        $facilities = Facility::query()
            ->withCount(['currentItems' => fn (Builder $query) => $query
                ->whereBelongsTo($book)
                ->where('status', BookItemStatus::Available)])
            ->orderBy('id')
            ->get();

        return Inertia::render('books/show', [
            'book' => [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'publisher' => $book->publisher,
                'isbn' => $book->isbn,
                'image_url' => $book->image_url,
                'material_type' => $book->material_type,
                'category' => [
                    'category_id' => $book->category->id,
                    'category_name' => $book->category->name,
                ],
                // TODO: #54 の待ち人数の共通処理に差し替える
                'waiting_count' => 0,
                'availability' => $facilities->map(fn (Facility $facility) => [
                    'facility_id' => $facility->id,
                    'facility_name' => $facility->name,
                    'available_count' => $facility->current_items_count,
                ]),
            ],
        ]);
    }
}
