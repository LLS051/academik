<?php

namespace App\Enums;

enum MaterialAvailability: string
{
    case InStock = 'in-stock';
    case LowStock = 'low-stock';
    case OutOfStock = 'out-of-stock';
}
