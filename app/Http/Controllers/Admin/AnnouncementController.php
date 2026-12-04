<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        return view('admin.announcements.index', [
            'announcements' => Announcement::latest('id')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.announcements.form', ['announcement' => new Announcement]);
    }

    public function store(AnnouncementRequest $request)
    {
        $announcement = Announcement::create($this->data($request));

        return redirect()->route('admin.announcements.edit', $announcement)->with('status', 'Anuncio creado.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.form', compact('announcement'));
    }

    public function update(AnnouncementRequest $request, Announcement $announcement)
    {
        $announcement->update($this->data($request));

        return back()->with('status', 'Anuncio actualizado.');
    }

    public function status(Request $request, Announcement $announcement)
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $announcement->update($data);

        return back()->with('status', $announcement->is_active ? 'Anuncio activado.' : 'Anuncio desactivado.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('status', 'Anuncio eliminado.');
    }

    private function data(AnnouncementRequest $request): array
    {
        $data = $request->safe()->except('image');
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('announcements', 'public');
        }

        return $data;
    }
}
