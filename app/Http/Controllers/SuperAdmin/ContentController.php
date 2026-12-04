<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChurchContentRequest;
use App\Support\ChurchContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;

abstract class ContentController extends Controller
{
    abstract public function kind(): string;

    public function index()
    {
        [$model, $title, $fields] = ChurchContent::get($kind = $this->kind());
        Gate::authorize('viewAny', $model);

        return view('superadmin.content.index', compact('kind', 'title', 'fields') + ['items' => $this->contentQuery()->get()]);
    }

    public function create()
    {
        [$model, $title, $fields] = ChurchContent::get($kind = $this->kind());
        abort_unless(in_array($kind, ['pastores', 'horarios']), 404);
        Gate::authorize('create', $model);

        return view('superadmin.content.form', compact('kind', 'title', 'fields') + ['item' => new $model]);
    }

    public function edit(int $id)
    {
        [, $title, $fields] = ChurchContent::get($kind = $this->kind());
        $item = $this->contentQuery()->findOrFail($id);
        Gate::authorize('update', $item);

        return view('superadmin.content.form', compact('kind', 'title', 'fields', 'item'));
    }

    public function store(ChurchContentRequest $request)
    {
        [$model] = ChurchContent::get($kind = $this->kind());
        abort_unless(in_array($kind, ['pastores', 'horarios']), 404);
        Gate::authorize('create', $model);
        $model::create($this->data($request));

        return redirect()->route('superadmin.'.$kind.'.index')->with('status', 'Contenido creado.');
    }

    public function update(ChurchContentRequest $request, int $id)
    {
        $item = $this->contentQuery()->findOrFail($id);
        Gate::authorize('update', $item);
        $item->update($this->data($request));

        return back()->with('status', 'Contenido actualizado.');
    }

    public function destroy(int $id)
    {
        [$model] = ChurchContent::get($kind = $this->kind());
        abort_unless(in_array($kind, ['pastores', 'horarios']), 404);
        $item = $model::findOrFail($id);
        Gate::authorize('delete', $item);
        $item->delete();

        return back()->with('status', 'Contenido eliminado.');
    }

    private function contentQuery(): Builder
    {
        [$model] = ChurchContent::get($kind = $this->kind());

        return $model::query()->when($kind === 'secciones', fn ($query) => $query->where('key', '!=', 'lema'));
    }

    private function data(ChurchContentRequest $request): array
    {
        $data = $request->safe()->except('image');
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('church', 'public');
        }

        return $data;
    }
}
