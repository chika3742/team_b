<?php

namespace App\Http\Controllers;

use App\Http\Resources\ActiveLoanResource;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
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
