<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class TeamController extends Controller
{
    /**
     * Display listing
     */
    public function index()
    {
        $teams = Team::latest()->paginate(10);
        return view('admin.teams.index', compact('teams'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.teams.create');
    }

    /**
     * Store data
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp',
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $imagePath = $request->file('image')->store('teams', 'public');

        Team::create([
            'image' => $imagePath,
            'name' => $request->name,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('teams.index')
            ->with('success', 'Team created successfully!');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $team = Team::findOrFail($id);
        return view('admin.teams.edit', compact('team'));
    }

    /**
     * Update data
     */
    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $data = [
            'name' => $request->name,
            'title' => $request->title,
            'description' => $request->description,
        ];

        // kalau ada image baru
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('teams', 'public');
            $data['image'] = $imagePath;
        }

        $team->update($data);

        return redirect()->route('teams.index')
            ->with('success', 'Team updated successfully!');
    }

    /**
     * Delete data
     */
    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        $team->delete();

        return redirect()->route('teams.index')
            ->with('success', 'Team deleted successfully!');
    }

     public function exportPdf()
    {
        $teams = Team::all();

        $pdf = Pdf::loadView('admin.teams.pdf', compact('teams'));

        return $pdf->stream('report-team.pdf');
    }
}
