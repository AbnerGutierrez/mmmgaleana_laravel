<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChurchContentRequest;
use App\Models\ChurchProfile;
use App\Models\LandingSection;
use App\Support\ChurchContent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class MottoController extends Controller
{
    public function kind(): string
    {
        return 'lema';
    }

    public function index()
    {
        Gate::authorize('viewAny', LandingSection::class);

        return redirect()->route('superadmin.lema.edit', LandingSection::where('key', 'lema')->firstOrFail()->id);
    }

    public function edit(int $id)
    {
        [, $title, $fields] = ChurchContent::get($kind = $this->kind());
        $item = LandingSection::where('key', 'lema')->findOrFail($id);
        Gate::authorize('update', $item);
        $item->setAttribute('motto', ChurchProfile::findOrFail(1)->motto);

        return view('superadmin.content.form', compact('kind', 'title', 'fields', 'item'));
    }

    public function update(ChurchContentRequest $request, int $id)
    {
        $item = LandingSection::where('key', 'lema')->findOrFail($id);
        $profile = ChurchProfile::findOrFail(1);
        Gate::authorize('update', $item);
        Gate::authorize('update', $profile);
        $data = $request->safe()->except(['image', 'motto']);
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('church', 'public');
        }

        DB::transaction(function () use ($item, $profile, $data, $request) {
            $item->update($data);
            $profile->update(['motto' => $request->validated('motto')]);
        });

        return back()->with('status', 'Lema actualizado.');
    }
}
