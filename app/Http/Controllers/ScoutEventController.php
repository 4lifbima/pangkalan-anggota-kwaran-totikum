<?php

namespace App\Http\Controllers;

use App\Models\ScoutEvent;
use Illuminate\Http\Request;

class ScoutEventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = ScoutEvent::with('creator')
            ->withCount('attendances')
            ->orderBy('start_datetime', 'desc')
            ->paginate(15);
            
        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after:start_datetime',
        ]);

        $validated['created_by'] = auth()->id();

        ScoutEvent::create($validated);

        return redirect()->route('events.index')
            ->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(ScoutEvent $event)
    {
        $event->load(['creator', 'attendances.member']);
        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ScoutEvent $event)
    {
        return view('events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ScoutEvent $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after:start_datetime',
        ]);

        $event->update($validated);

        return redirect()->route('events.show', $event)
            ->with('success', 'Kegiatan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ScoutEvent $event)
    {
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Kegiatan berhasil dihapus!');
    }
}
