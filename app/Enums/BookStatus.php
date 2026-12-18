<?php

namespace App\Enums;

enum BookStatus: string
{
    case Available = 'available';
    case OnLoan = 'on_loan';
}
