<?php

namespace App\Enums;

enum PostStatus: string
{
    case Draft = 'borrador';
    case Published = 'publicado';
}
