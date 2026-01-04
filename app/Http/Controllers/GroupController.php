<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Member;
use App\Models\Unit;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groups = Group::with(['unit', 'leader'])->withCount('members')->get();
        return view('groups.index', compact('groups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $units = Unit::all();
        $members = Member::where('status', 'active')->get();
        return view('groups.create', compact('units', 'members'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'unit_id' => 'required|exists:units,id',
            'leader_member_id' => 'nullable|exists:members,id',
        ]);

        Group::create($validated);

        return redirect()->route('groups.index')
            ->with('success', 'Regu berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Group $group)
    {
        $group->load(['unit', 'leader', 'members']);
        return view('groups.show', compact('group'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Group $group)
    {
        $units = Unit::all();
        $members = Member::where('status', 'active')->get();
        return view('groups.edit', compact('group', 'units', 'members'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Group $group)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'unit_id' => 'required|exists:units,id',
            'leader_member_id' => 'nullable|exists:members,id',
        ]);

        $group->update($validated);

        return redirect()->route('groups.index')
            ->with('success', 'Regu berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group)
    {
        $group->delete();

        return redirect()->route('groups.index')
            ->with('success', 'Regu berhasil dihapus!');
    }
}
