<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Services\ImageService;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->orderBy('sort_order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.clients.index', compact('clients'));
    }

    public function create() { return view('admin.clients.form'); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'website_url' => 'nullable|url|max:255',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['logo'] = ImageService::uploadAndConvert($request->file('logo'), 'clients', 500);
        $validated['is_active'] = $request->boolean('is_active');

        Client::create($validated);
        return redirect()->route('admin.clients.index')->with('success', 'Klien berhasil ditambahkan.');
    }

    public function edit(Client $client) { return view('admin.clients.form', compact('client')); }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'website_url' => 'nullable|url|max:255',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('logo')) {
            ImageService::delete($client->logo);
            $validated['logo'] = ImageService::uploadAndConvert($request->file('logo'), 'clients', 500);
        }
        $validated['is_active'] = $request->boolean('is_active');

        $client->update($validated);
        return redirect()->route('admin.clients.index')->with('success', 'Data klien berhasil diperbarui.');
    }

    public function destroy(Client $client)
    {
        ImageService::delete($client->logo);
        $client->delete();
        return back()->with('success', 'Klien berhasil dihapus.');
    }
}