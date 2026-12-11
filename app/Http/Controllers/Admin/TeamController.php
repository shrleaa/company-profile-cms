<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Services\ImageService;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $teams = Team::when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('position', 'like', "%{$s}%"))
            ->orderBy('sort_order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.teams.index', compact('teams'));
    }

    public function create() { return view('admin.teams.form'); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bio' => 'nullable|string',
            'linkedin_url' => 'nullable|url|max:255',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = ImageService::uploadAndConvert($request->file('photo'), 'teams', 600);
        }
        $validated['is_active'] = $request->boolean('is_active');

        Team::create($validated);
        return redirect()->route('admin.teams.index')->with('success', 'Anggota tim berhasil ditambahkan.');
    }

    public function edit(Team $team) { return view('admin.teams.form', compact('team')); }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bio' => 'nullable|string',
            'linkedin_url' => 'nullable|url|max:255',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            ImageService::delete($team->photo);
            $validated['photo'] = ImageService::uploadAndConvert($request->file('photo'), 'teams', 600);
        }
        $validated['is_active'] = $request->boolean('is_active');

        $team->update($validated);
        return redirect()->route('admin.teams.index')->with('success', 'Data tim berhasil diperbarui.');
    }

    public function destroy(Team $team)
    {
        ImageService::delete($team->photo);
        $team->delete();
        return back()->with('success', 'Anggota tim berhasil dihapus.');
    }
}