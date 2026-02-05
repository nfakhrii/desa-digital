<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PUBLIC GALERI
    |--------------------------------------------------------------------------
    */
    public function publicIndex()
    {
        $galleries = Gallery::latest()->get();
        return view('gallery.index', compact('galleries'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN GALERI
    |--------------------------------------------------------------------------
    */
    public function adminIndex()
    {
        $galleries = Gallery::latest()->get();
        return view('gallery.admin', compact('galleries'));
    }

    public function create()
    {
        return view('gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|min:3',
            'foto'  => 'required|image|max:2048',
        ]);

        $path = $request->file('foto')->store('galeri', 'public');

        Gallery::create([
            'judul' => $request->judul,
            'foto'  => $path,
        ]);

        return redirect('/admin/galeri')->with('success', 'Foto berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|min:3',
        ]);

        $foto = Gallery::findOrFail($id);
        $foto->update([
            'judul' => $request->judul,
        ]);

        return back()->with('success', 'Judul foto diperbarui');
    }

    public function destroy($id)
    {
        $foto = Gallery::findOrFail($id);

        if (Storage::disk('public')->exists($foto->foto)) {
            Storage::disk('public')->delete($foto->foto);
        }

        $foto->delete();

        return back()->with('success', 'Foto berhasil dihapus');
    }
}
