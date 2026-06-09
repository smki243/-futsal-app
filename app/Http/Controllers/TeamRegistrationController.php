<?php

namespace App\Http\Controllers;

use App\Models\TeamRegistration;
use Illuminate\Http\Request;

class TeamRegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = TeamRegistration::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('team_name', 'LIKE', "%$search%")
                  ->orWhere('manager_name', 'LIKE', "%$search%")
                  ->orWhere('phone', 'LIKE', "%$search%");
        }

        $registrations = $query->orderBy('created_at', 'desc')->get();
        return view('registrations.index', compact('registrations'));
    }

    public function create()
    {
        return view('registrations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_name' => 'required',
            'manager_name' => 'required',
            'phone' => 'required',
            'player_count' => 'required|integer|min:1',
            'sparing_date' => 'required|date',
            'notes' => 'nullable',
        ]);

        TeamRegistration::create($validated);

        if (auth()->check()) {
            return redirect()->route('registrations.index')->with('success', 'Pendaftaran tim berhasil dikirim!');
        }
        
        return back()->with('success', 'Pendaftaran tim berhasil dikirim! Kami akan menghubungi Anda segera.');
    }

    public function updateStatus(Request $request, TeamRegistration $registration)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        if ($request->status === 'approved') {
            \App\Models\Schedule::create([
                'title' => 'Sparing vs ' . $registration->team_name,
                'date' => $registration->sparing_date,
                'time' => '20:00', // Default time, admin can edit later
                'location' => 'Home Court', // Default location
                'coach_id' => auth()->id(),
                'status' => 'scheduled',
                'type' => 'sparing',
            ]);
        }

        $registration->update(['status' => $request->status]);

        return back()->with('success', 'Status pendaftaran berhasil diperbarui dan jadwal sparing telah dibuat!');
    }
}
