<?php

use App\Models\Book;
use App\Models\BookItem;
use App\Models\Loan;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->travelTo('2026-12-21 10:00:00');
    $this->actingAs(User::factory()->staff()->create());
});

test('overdue loans are listed with the book, the user, and the days overdue', function () {
    $user = User::factory()->create(['name' => '山田 太郎', 'user_card_id' => '1000101']);
    $bookItem = BookItem::factory()->for(Book::factory()->create(['title' => '銀河鉄道の夜']))->create();
    $loan = Loan::factory()->for($user)->for($bookItem)->create(['due_date' => '2026-12-16 15:00:00']);

    $this->get(route('staff.dashboard'))->assertInertia(fn (Assert $page) => $page
        ->component('staff/dashboard')
        ->where('overdue_loans', [[
            'loan_id' => $loan->id,
            'book_title' => '銀河鉄道の夜',
            'days_overdue' => 5,
            'user_name' => '山田 太郎',
            'user_card_id' => '1000101',
        ]])
    );
});

test('a loan becomes overdue on the day after its due date', function (string $dueDate, array $expectedDaysOverdue) {
    Loan::factory()->create(['due_date' => $dueDate]);

    $response = $this->get(route('staff.dashboard'));

    expect(array_column($response->inertiaProps('overdue_loans'), 'days_overdue'))->toBe($expectedDaysOverdue);
})->with([
    'due tomorrow' => ['2026-12-22 00:00:00', []],
    'due earlier today' => ['2026-12-21 00:00:00', []],
    'due at the end of yesterday' => ['2026-12-20 23:59:59', [1]],
]);

test('returned loans are not listed', function () {
    Loan::factory()->create(['due_date' => '2026-12-10', 'returned_date' => '2026-12-15']);

    expect($this->get(route('staff.dashboard'))->inertiaProps('overdue_loans'))->toBe([]);
});

test('the loan that has been overdue the longest comes first', function () {
    $recent = Loan::factory()->create(['due_date' => '2026-12-20']);
    $oldest = Loan::factory()->create(['due_date' => '2026-12-01']);

    $response = $this->get(route('staff.dashboard'));

    expect(array_column($response->inertiaProps('overdue_loans'), 'loan_id'))->toBe([$oldest->id, $recent->id]);
});

test('the number of queries does not grow with the number of overdue loans', function () {
    Loan::factory()->count(5)->create(['due_date' => '2026-12-10']);

    // 貸し出し、利用者、所蔵、図書の 4 つ
    $this->expectsDatabaseQueryCount(4);

    $this->get(route('staff.dashboard'))->assertOk();
});
