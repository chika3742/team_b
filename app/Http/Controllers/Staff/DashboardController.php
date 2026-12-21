<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Resources\Staff\OverdueLoanResource;
use App\Models\Loan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show the overdue loans of every facility and the books to deliver.
     */
    public function __invoke(Request $request): Response
    {
        return Inertia::render('staff/dashboard', [
            'overdue_loans' => OverdueLoanResource::collection(Loan::query()
                ->overdue()
                ->with(['user', 'bookItem.book'])
                ->orderBy('due_date')
                ->orderBy('id')
                ->get())
                ->resolve($request),
            'deliveries' => $this->placeholderDeliveries(),
        ]);
    }

    /**
     * 配送予定書籍は API 設計書にない。設計ができるまで仮のデータを返す(#58)
     *
     * @return array{receive: list<array<string, mixed>>, send: list<array<string, mixed>>}
     */
    private function placeholderDeliveries(): array
    {
        return [
            'receive' => [
                ['reservation_id' => 1, 'book' => ['title' => '銀河鉄道の夜', 'author' => '宮沢賢治', 'image_url' => null], 'facility_name' => '駅前分館'],
                ['reservation_id' => 2, 'book' => ['title' => '容疑者Xの献身', 'author' => '東野圭吾', 'image_url' => null], 'facility_name' => '南分館'],
                ['reservation_id' => 3, 'book' => ['title' => '半沢直樹', 'author' => '池井戸潤', 'image_url' => null], 'facility_name' => '南分館'],
            ],
            'send' => [
                ['reservation_id' => 4, 'book' => ['title' => '羅生門', 'author' => '芥川龍之介', 'image_url' => null], 'facility_name' => '駅前分館'],
            ],
        ];
    }
}
