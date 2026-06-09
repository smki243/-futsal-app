<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $data = [
            'nextSchedule' => Schedule::where('date', '>=', now()->toDateString())
                ->where('status', 'scheduled')
                ->orderBy('date', 'asc')
                ->orderBy('time', 'asc')
                ->first(),
            'recentSchedules' => Schedule::orderBy('date', 'desc')->take(5)->get(),
            'totalPlayers' => User::where('role', 'player')->count(),
        ];

        if ($user->isAdmin()) {
            $data = array_merge($data, $this->getAdminStats());
        } else {
            $data = array_merge($data, $this->getPlayerStats($user));
        }

        return view('dashboard', $data);
    }

    private function getAdminStats()
    {
        $totalIncome = \App\Models\Payment::where('status', 'success')->sum('amount');
        $totalExpenses = \App\Models\Expense::sum('amount');
        $totalPlayers = User::where('role', 'player')->count();

        // Team Morale (Attendance rate of last 3 sessions)
        $lastThreeSessions = Schedule::where('status', 'completed')->orderBy('date', 'desc')->take(3)->get();
        $teamMorale = 0;
        if ($lastThreeSessions->isNotEmpty() && $totalPlayers > 0) {
            $totalPossible = $lastThreeSessions->count() * $totalPlayers;
            $totalPresent = Attendance::whereIn('schedule_id', $lastThreeSessions->pluck('id'))
                ->where('status', 'present')
                ->count();
            $teamMorale = ($totalPresent / $totalPossible) * 100;
        }

        // Financial Trends (Last 6 months)
        $financialTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $income = \App\Models\Payment::where('status', 'success')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');
            $expense = \App\Models\Expense::whereMonth('date', $month->month)
                ->whereYear('date', $month->year)
                ->sum('amount');
            
            $financialTrends[] = [
                'month' => $month->format('M'),
                'income' => $income,
                'expense' => $expense,
            ];
        }

        return [
            'totalSessions' => Schedule::where('status', 'completed')->count(),
            'totalCash' => $totalIncome - $totalExpenses,
            'teamMorale' => $teamMorale,
            'topPlayers' => User::where('role', 'player')
                ->withAvg('attendances', 'rating')
                ->orderByDesc('attendances_avg_rating')
                ->take(3)
                ->get(),
            'financialPulse' => \App\Models\Payment::where('status', 'success')->latest()->take(3)->get()
                ->concat(\App\Models\Expense::latest()->take(3)->get())
                ->sortByDesc('created_at')
                ->take(5),
            'financialTrends' => $financialTrends,
        ];
    }

    private function getPlayerStats($user)
    {
        $lastAttendances = Attendance::where('user_id', $user->id)
            ->where('status', 'present')
            ->latest()
            ->take(5)
            ->get()
            ->reverse();

        return [
            'hasPaidThisMonth' => \App\Models\Payment::where('user_id', $user->id)
                ->where('status', 'success')
                ->where('type', 'monthly')
                ->whereMonth('created_at', now()->month)
                ->exists(),
            'myTotalAttendance' => Attendance::where('user_id', $user->id)->where('status', 'present')->count(),
            'myAvgRating' => Attendance::where('user_id', $user->id)->avg('rating') ?? 0,
            'myRatingHistory' => $lastAttendances->pluck('rating')->toArray(),
            'topPlayers' => User::where('role', 'player')
                ->withAvg('attendances', 'rating')
                ->orderByDesc('attendances_avg_rating')
                ->take(3)
                ->get(),
        ];
    }
}
