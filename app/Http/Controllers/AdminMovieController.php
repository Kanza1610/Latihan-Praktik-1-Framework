<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMovieController extends Controller
{
    public function index()
    {
        $movies = Movie::latest()->get();
        return view('admin.movie', compact('movies'));
    }

    public function create()
    {
        return view('admin.moviecreate');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'poster'    => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'judul'     => 'required|min:5',
            'sutradara' => 'required|min:5',
            'durasi'    => 'required|date_format:H:i',
            'sinopsis'  => 'required|min:10',
        ]);

        $poster = $request->file('poster');
        $poster->storeAs('movieposter', $poster->hashName());

        Movie::create([
            'poster'    => $poster->hashName(),
            'judul'     => $request->judul,
            'sutradara' => $request->sutradara,
            'durasi'    => $request->durasi,
            'sinopsis'  => $request->sinopsis,
        ]);

        return redirect()->route('admin-movies.index')->with(['success' => 'Data Berhasil Dibuat']);
    }

    public function show(string $id)
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movieshow', compact('movie'));
    }

    public function edit(string $id)
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movieupdate', compact('movie'));
    }

    public function update(string $id, Request $request): RedirectResponse
    {
        $request->validate([
            'poster'    => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'judul'     => 'required|min:2',
            'sutradara' => 'required|min:5',
            'durasi'    => 'required|date_format:H:i',
            'sinopsis'  => 'required|min:10',
        ]);

        $movie = Movie::findOrFail($id);

        if ($request->hasFile('poster')) {
            Storage::delete('movieposter/' . $movie->poster);

            $poster = $request->file('poster');
            $poster->storeAs('movieposter', $poster->hashName());

            $movie->update([
                'poster'    => $poster->hashName(),
                'judul'     => $request->judul,
                'sutradara' => $request->sutradara,
                'durasi'    => $request->durasi,
                'sinopsis'  => $request->sinopsis,
            ]);
        } else {
            $movie->update([
                'judul'     => $request->judul,
                'sutradara' => $request->sutradara,
                'durasi'    => $request->durasi,
                'sinopsis'  => $request->sinopsis,
            ]);
        }

        return redirect()->route('admin-movies.index')->with(['success' => 'Data Berhasil Diubah']);
    }

    public function destroy(string $id): RedirectResponse
    {
        $movie = Movie::findOrFail($id);
        Storage::delete('movieposter/' . $movie->poster);
        $movie->delete();
        return redirect()->route('admin-movies.index')->with(['success' => 'Data Berhasil Dihapus']);
    }
}
