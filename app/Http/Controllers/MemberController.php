<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Member;
use App\Models\Unit;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Member::with(['unit', 'group', 'ranks']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('member_number', 'like', "%{$search}%");
            });
        }

        // Filter by unit
        if ($request->filled('unit')) {
            $query->where('unit_id', $request->unit);
        }

        $members = $query->orderBy('full_name')->paginate(15);
        $units = Unit::all();

        return view('members.index', compact('members', 'units'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $units = Unit::all();
        $groups = Group::with('unit')->get();

        return view('members.create', compact('units', 'groups'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_number' => 'required|string|max:20|unique:members,member_number',
            'full_name' => 'required|string|max:255',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'gender' => 'required|in:L,P',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'joined_date' => 'required|date',
            'unit_id' => 'required|exists:units,id',
            'group_id' => 'nullable|exists:groups,id',
        ]);

        $validated['status'] = 'active';
        $validated['created_by'] = auth()->id();

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        $member->load(['unit', 'group', 'ranks', 'creator']);

        return view('members.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        $units = Unit::all();
        $groups = Group::with('unit')->get();

        return view('members.edit', compact('member', 'units', 'groups'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'member_number' => 'required|string|max:20|unique:members,member_number,' . $member->id,
            'full_name' => 'required|string|max:255',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'gender' => 'required|in:L,P',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'status' => 'required|in:active,inactive,graduate,resign',
            'unit_id' => 'required|exists:units,id',
            'group_id' => 'nullable|exists:groups,id',
        ]);

        $validated['updated_by'] = auth()->id();

        $member->update($validated);

        return redirect()->route('members.show', $member)
            ->with('success', 'Data anggota berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus!');
    }
}
