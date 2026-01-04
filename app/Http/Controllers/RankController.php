<?php

namespace App\Http\Controllers;

use App\Models\Rank;
use Illuminate\Http\Request;

class RankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ranks = Rank::withCount('members')->get();
        return view('ranks.index', compact('ranks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ranks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:ranks,name',
            'description' => 'nullable|string',
        ]);

        Rank::create($validated);

        return redirect()->route('ranks.index')
            ->with('success', 'Tingkatan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rank $rank)
    {
        $rank->load('members');
        return view('ranks.show', compact('rank'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rank $rank)
    {
        return view('ranks.edit', compact('rank'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rank $rank)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:ranks,name,' . $rank->id,
            'description' => 'nullable|string',
        ]);

        $rank->update($validated);

        return redirect()->route('ranks.index')
            ->with('success', 'Tingkatan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rank $rank)
    {
        $rank->delete();

        return redirect()->route('ranks.index')
            ->with('success', 'Tingkatan berhasil dihapus!');
    }
}
