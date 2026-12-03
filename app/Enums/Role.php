<?php

namespace App\Enums;

enum Role: string
{
    case User = 'usuario';
    case Admin = 'administrador';
    case SuperAdmin = 'superadministrador';
}
