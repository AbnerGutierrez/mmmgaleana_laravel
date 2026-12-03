<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use App\Models\ChurchProfile;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function __invoke(ContactRequest $request)
    {
        Mail::to(ChurchProfile::findOrFail(1)->email)->send(new ContactMessage($request->validated()));

        return back()->with('status', 'Gracias por escribirnos. Tu mensaje fue enviado.');
    }
}
