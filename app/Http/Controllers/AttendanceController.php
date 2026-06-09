<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Schedule $schedule)
    {
        $attendances = Attendance::where('schedule_id', $schedule->id)->with('user')->get();
        $users = User::where('role', 'player')->get();
        
        // For Player View: Get their own attendance if exists
        $myAttendance = Attendance::where('schedule_id', $schedule->id)
            ->where('user_id', auth()->id())
            ->first();

        return view('attendance.index', compact('schedule', 'attendances', 'users', 'myAttendance'));
    }

    public function store(Request $request, Schedule $schedule)
    {
        // Handle Admin Bulk Attendance
        if (auth()->user()->isAdmin()) {
            $request->validate([
                'attendances' => 'required|array',
            ]);

            foreach ($request->attendances as $userId => $data) {
                Attendance::updateOrCreate(
                    ['schedule_id' => $schedule->id, 'user_id' => $userId],
                    [
                        'status' => $data['status'],
                        'rating' => $data['rating'] ?? null,
                        'performance_note' => $data['performance_note'] ?? null,
                    ]
                );
            }
            return redirect()->route('schedules.show', $schedule)->with('success', 'Absensi berhasil disimpan');
        }

        // Handle Player Self-Check-in with Photo
        $request->validate([
            'photo' => 'required|image|max:2048',
        ]);

        $path = $request->file('photo')->store('attendances', 'public');

        Attendance::updateOrCreate(
            ['schedule_id' => $schedule->id, 'user_id' => auth()->id()],
            [
                'status' => 'present',
                'photo' => $path,
            ]
        );

        return back()->with('success', 'Berhasil Absen! Foto kamu sudah tersimpan sebagai bukti.');
    }
}
