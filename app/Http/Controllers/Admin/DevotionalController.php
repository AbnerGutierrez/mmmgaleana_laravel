<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DevotionalRequest;
use App\Models\Devotional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class DevotionalController extends Controller
{
    public function index()
    {
        return view('admin.devotionals.index', [
            'devotionals' => Devotional::latest('id')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.devotionals.form', ['devotional' => new Devotional]);
    }

    public function store(DevotionalRequest $request)
    {
        $devotional = Devotional::create($this->data($request));

        return redirect()->route('admin.devotionals.edit', $devotional)->with('status', 'Devocional creado.');
    }

    public function edit(Devotional $devotional)
    {
        return view('admin.devotionals.form', compact('devotional'));
    }

    public function update(DevotionalRequest $request, Devotional $devotional)
    {
        $devotional->update($this->data($request));

        return back()->with('status', 'Devocional actualizado.');
    }

    public function status(Request $request, Devotional $devotional)
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $devotional->update($data);

        return back()->with('status', $devotional->is_active ? 'Devocional activado.' : 'Devocional desactivado.');
    }

    public function destroy(Devotional $devotional)
    {
        DB::transaction(function () use ($devotional) {
            $devotional->delete();

            if (! Storage::disk('public')->delete($devotional->image_path)) {
                throw ValidationException::withMessages([
                    'image' => 'No se pudo eliminar la foto. Revisa los permisos de almacenamiento e inténtalo de nuevo.',
                ]);
            }
        });

        return redirect()->route('admin.devotionals.index')->with('status', 'Devocional eliminado.');
    }

    private function data(DevotionalRequest $request): array
    {
        $data = $request->safe()->except('image');
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('devotionals', 'public');
            if (! $data['image_path']) {
                throw ValidationException::withMessages([
                    'image' => 'No se pudo guardar la foto. Revisa los permisos de almacenamiento e inténtalo de nuevo.',
                ]);
            }
        }

        return $data;
    }
}
