<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::latest()->get();

        return view('admin.films.index', compact('films'));
    }

    public function create()
    {
        return view('admin.films.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'director' => 'required|string|max:255',
            'release_year' => 'required|integer|min:1888|max:'.date('Y'),
        ]);

        $validated['image'] = $request->file('image')
            ->store('films', 'public');

        Film::create($validated);

        return redirect()->route('admin.films.index')
            ->with('success', 'Film berhasil ditambahkan!');
    }

    public function show(Film $film)
    {
        return view('films.show', compact('film'));
    }

    public function edit(Film $film)
    {
        return view('admin.films.edit', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'director' => 'required|string|max:255',
            'release_year' => 'required|integer|min:1888|max:'.date('Y'),
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($film->image);

            $validated['image'] = $request->file('image')
                ->store('films', 'public');
        }

        $film->update($validated);

        return redirect()->route('admin.films.index')
            ->with('success', 'Film berhasil diperbarui!');
    }

    public function destroy(Film $film)
    {
        Storage::disk('public')->delete($film->image);

        $film->delete();

        return redirect()->route('admin.films.index')
            ->with('success', 'Film berhasil dihapus!');
    }
}
