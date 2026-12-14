<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class BookCollection extends ResourceCollection
{
    /**
     * The key the books are wrapped in, in place of "data".
     *
     * @var string
     */
    public static $wrap = 'books';
}
