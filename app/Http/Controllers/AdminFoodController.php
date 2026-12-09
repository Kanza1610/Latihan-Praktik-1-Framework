<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminFoodController extends Controller
{
    public function index()
    {
        $foods = Food::latest()->get();
        return view('admin.food', compact('foods'));
    }

    public function create()
    {
        return view('admin.foodcreate');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'gambar'   => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'nama'     => 'required|min:2|max:100',
            'kategori' => 'required|in:popcorn,bakery,drink',
            'harga'    => 'required|numeric|min:0',
            'stok'     => 'required|integer|min:0',
        ]);

        $gambar = $request->file('gambar');
        $gambar->storeAs('foodgambar', $gambar->hashName());

        Food::create([
            'gambar'   => $gambar->hashName(),
            'nama'     => $request->nama,
            'kategori' => $request->kategori,
            'harga'    => $request->harga,
            'stok'     => $request->stok,
        ]);

        return redirect()->route('admin-foods.index')->with(['success' => 'Data Berhasil Dibuat']);
    }

    public function show(string $id)
    {
        $food = Food::findOrFail($id);
        return view('admin.foodshow', compact('food'));
    }

    public function edit(string $id)
    {
        $food = Food::findOrFail($id);
        return view('admin.foodupdate', compact('food'));
    }

    public function update(string $id, Request $request): RedirectResponse
    {
        $request->validate([
            'gambar'   => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'nama'     => 'required|min:2|max:100',
            'kategori' => 'required|in:popcorn,bakery,drink',
            'harga'    => 'required|numeric|min:0',
            'stok'     => 'required|integer|min:0',
        ]);

        $food = Food::findOrFail($id);

        if ($request->hasFile('gambar')) {
            Storage::delete('foodgambar/' . $food->gambar);

            $gambar = $request->file('gambar');
            $gambar->storeAs('foodgambar', $gambar->hashName());

            $food->update([
                'gambar'   => $gambar->hashName(),
                'nama'     => $request->nama,
                'kategori' => $request->kategori,
                'harga'    => $request->harga,
                'stok'     => $request->stok,
            ]);
        } else {
            $food->update([
                'nama'     => $request->nama,
                'kategori' => $request->kategori,
                'harga'    => $request->harga,
                'stok'     => $request->stok,
            ]);
        }

        return redirect()->route('admin-foods.index')->with(['success' => 'Data Berhasil Diubah']);
    }

    public function destroy(string $id): RedirectResponse
    {
        $food = Food::findOrFail($id);
        Storage::delete('foodgambar/' . $food->gambar);
        $food->delete();
        return redirect()->route('admin-foods.index')->with(['success' => 'Data Berhasil Dihapus']);
    }
}
