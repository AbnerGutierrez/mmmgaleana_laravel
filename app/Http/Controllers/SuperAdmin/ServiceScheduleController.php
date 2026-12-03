<?php

namespace App\Http\Controllers\SuperAdmin;

class ServiceScheduleController extends ContentController
{
    public function kind(): string
    {
        return 'horarios';
    }
}
