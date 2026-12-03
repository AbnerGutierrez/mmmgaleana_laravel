<?php

namespace App\Http\Controllers\SuperAdmin;

class ChurchProfileController extends ContentController
{
    public function kind(): string
    {
        return 'iglesia';
    }
}
