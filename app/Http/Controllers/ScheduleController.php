<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with(['coach', 'attendances' => function($q) {
                $q->where('user_id', auth()->id());
            }]);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%$search%")
                  ->orWhere('location', 'LIKE', "%$search%")
                  ->orWhere('type', 'LIKE', "%$search%");
            });
        }

        $schedules = $query->orderBy('date', 'asc')->get();
        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        $coaches = User::where('role', 'admin')->get();
        return view('schedules.create', compact('coaches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'location' => 'required',
            'coach_id' => 'required|exists:users,id',
            'type' => 'nullable|in:training,sparing',
        ]);

        Schedule::create([
            'title' => $request->title,
            'date' => $request->date,
            'time' => $request->time,
            'location' => $request->location,
            'coach_id' => $request->coach_id,
            'status' => 'scheduled',
            'type' => $request->type ?? 'training',
        ]);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function show(Schedule $schedule)
    {
        $schedule->load(['coach', 'attendances.user']);
        return view('schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        $coaches = User::where('role', 'admin')->get();
        return view('schedules.edit', compact('schedule', 'coaches'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'title' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'location' => 'required',
            'coach_id' => 'required|exists:users,id',
        ]);

        $schedule->update($request->only(['title', 'date', 'time', 'location', 'coach_id', 'type']));

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diperbarui');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus');
    }

    public function complete(Schedule $schedule)
    {
        $schedule->update(['status' => 'completed']);
        return back()->with('success', 'Latihan selesai!');
    }

    public function storeNote(Request $request, Schedule $schedule)
    {
        $request->validate([
            'notes' => 'required',
            'attachments.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $attachmentPaths = $schedule->attachments ?? [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('training_docs', 'public');
                $attachmentPaths[] = $path;
            }
        }

        $schedule->update([
            'notes' => $request->notes,
            'attachments' => $attachmentPaths
        ]);

        return back()->with('success', 'Catatan latihan berhasil disimpan!');
    }
}
