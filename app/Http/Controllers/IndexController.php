<?php

namespace App\Http\Controllers;

use App\Http\Resources\ActiveLoanResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @return array{username: string, on_loan: AnonymousResourceCollection, recommended: array{}}
     */
    public function __invoke(Request $request): array
    {
        $user = $request->user();

        return [
            'username' => $user->name,
            'on_loan' => ActiveLoanResource::collection($user->activeLoans()
                ->with('bookItem.book')
                ->oldest('due_date')
                ->get()),
            'recommended' => [],
        ];
    }
}
