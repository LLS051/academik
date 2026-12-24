<?php

namespace App\Enums;

enum PublicationStatus: string
{
    case Published = 'published';
    case Draft = 'draft';
    case Archived = 'archived';
}
