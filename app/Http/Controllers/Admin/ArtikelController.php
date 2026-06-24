<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;


class ArtikelController extends Controller
{
    public function index()
    {
        $artikels = Artikel::latest()->paginate(10);

        return view('admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'title' => 'required',
            'description' => 'required',
            'categori' => 'required',
            'status' => 'required'
        ]);

        $image = $request->file('image')
            ->store('artikel', 'public');

        Artikel::create([
            'image' => $image,
            'title' => $request->title,
            'description' => $request->description,
            'categori' => $request->categori,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('artikel.index')
            ->with('success', 'Article successfully added');
    }

    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'categori' => 'required',
            'status' => 'required'
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'categori' => $request->categori,
            'status' => $request->status
        ];

        if ($request->hasFile('image')) {

            Storage::disk('public')->delete($artikel->image);

            $data['image'] = $request->file('image')
                ->store('artikel', 'public');
        }

        $artikel->update($data);

        return redirect()
            ->route('artikel.index')
            ->with('success', 'Artikel berhasil diupdate');
    }

    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);

        Storage::disk('public')->delete($artikel->image);

        $artikel->delete();

        return redirect()
            ->route('artikel.index')
            ->with('success', 'Article successfully deleted');
    }

     public function exportPdf()
    {
        $artikels = Artikel::all();

        $pdf = Pdf::loadView('admin.artikel.pdf', compact('artikels'));

        return $pdf->stream('report-artikel.pdf');
    }
}