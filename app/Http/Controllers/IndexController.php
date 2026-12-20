<?php

namespace App\Http\Controllers;

use App\Http\Resources\ActiveLoanResource;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class IndexController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('home', [
            'on_loan' => ActiveLoanResource::collection($user->activeLoans()
                ->with('bookItem.book')
                ->oldest('due_date')
                ->get())
                ->resolve($request),
            'recommended' => [],
        ]);
    }
}
