<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'player');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%$search%")
                  ->orWhere('email', 'LIKE', "%$search%")
                  ->orWhere('position', 'LIKE', "%$search%")
                  ->orWhere('city', 'LIKE', "%$search%");
            });
        }

        $players = $query->get();
        return view('players.index', compact('players'));
    }

    public function create()
    {
        return view('players.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'player',
            'position' => $request->position,
            'phone' => $request->phone,
        ]);

        return redirect()->route('players.index')->with('success', 'Pemain berhasil ditambahkan');
    }

    public function show(User $player)
    {
        $player->load(['attendances.schedule', 'teamMemberships.schedule']);
        return view('players.show', compact('player'));
    }

    public function edit(User $player)
    {
        return view('players.edit', compact('player'));
    }

    public function update(Request $request, User $player)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $player->id,
        ]);

        $player->update($request->only(['name', 'email', 'position', 'phone', 'payment_plan']));

        return redirect()->route('players.index')->with('success', 'Data pemain berhasil diperbarui');
    }

    public function destroy(User $player)
    {
        $player->delete();
        return redirect()->route('players.index')->with('success', 'Pemain berhasil dihapus');
    }

    public function stats(User $player)
    {
        $totalSessions = Attendance::where('user_id', $player->id)->count();
        $presentCount = Attendance::where('user_id', $player->id)->where('status', 'present')->count();
        $attendanceRate = $totalSessions > 0 ? ($presentCount / $totalSessions) * 100 : 0;

        return view('players.stats', compact('player', 'totalSessions', 'presentCount', 'attendanceRate'));
    }

    public function updateStatus(Request $request, User $player)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,exited',
        ]);

        $player->update(['status' => $request->status]);

        return back()->with('success', 'Status pemain berhasil diperbarui');
    }
    public function updatePlan(Request $request)
    {
        $request->validate([
            'payment_plan' => 'required|in:monthly,per_session,both',
        ]);

        auth()->user()->update(['payment_plan' => $request->payment_plan]);

        return back()->with('success', 'Preferensi pembayaran berhasil diperbarui');
    }
}
