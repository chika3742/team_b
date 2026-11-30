<?php

use App\Enums\BookItemStatus;
use App\Models\Book;
use App\Models\BookItem;
use App\Models\Facility;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $book = Book::factory()->create();

    $this->get(route('books.show', $book))->assertRedirect(route('login'));
});

test('book detail includes the category and the available count at each facility', function () {
    $book = Book::factory()->create();
    $central = Facility::factory()->create();
    $branch = Facility::factory()->create();

    BookItem::factory()->for($book)->create(['owner_facility_id' => $central->id]);
    BookItem::factory()->for($book)->create(['owner_facility_id' => $branch->id, 'current_facility_id' => $central->id]);
    BookItem::factory()->for($book)->create(['owner_facility_id' => $branch->id, 'status' => BookItemStatus::OnLoan]);
    BookItem::factory()->create(['owner_facility_id' => $branch->id]);

    $this->actingAs(User::factory()->create())
        ->get(route('books.show', $book))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('books/show', false)
            ->where('book', [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'publisher' => $book->publisher,
                'isbn' => $book->isbn,
                'image_url' => null,
                'material_type' => 'book',
                'category' => [
                    'category_id' => $book->category->id,
                    'category_name' => $book->category->name,
                ],
                'waiting_count' => 0,
                'availability' => [
                    ['facility_id' => $central->id, 'facility_name' => $central->name, 'available_count' => 2],
                    ['facility_id' => $branch->id, 'facility_name' => $branch->name, 'available_count' => 0],
                ],
            ])
        );
});

test('returns 404 for a book that does not exist', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('books.show', 999))
        ->assertNotFound();
});
