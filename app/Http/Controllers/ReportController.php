<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        // Top players by average rating
        $topPlayers = User::where('role', 'player')
            ->withAvg('attendances', 'rating')
            ->orderByDesc('attendances_avg_rating')
            ->take(2)
            ->get();

        // Financial Trend (Last 6 Months)
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $months->push(now()->subMonths($i)->format('M'));
        }

        $incomeData = collect();
        $expenseData = collect();
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $income = Payment::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('status', 'success')
                ->sum('amount');
            
            $expense = \App\Models\Expense::whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->sum('amount');
                
            $incomeData->push($income);
            $expenseData->push($expense);
        }

        return view('reports.index', compact('topPlayers', 'months', 'incomeData', 'expenseData'));
    }

    public function exportPayments()
    {
        $payments = Payment::with('user')->orderBy('created_at', 'desc')->get();
        $filename = "laporan_pembayaran_" . date('Ymd') . ".csv";
        
        $handle = fopen('php://output', 'w');
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        fputcsv($handle, ['ID Referensi', 'Nama Pemain', 'Jenis', 'Jumlah', 'Status', 'Tanggal']);

        foreach ($payments as $payment) {
            fputcsv($handle, [
                $payment->reference_id,
                $payment->user->name,
                ucfirst($payment->type),
                $payment->amount,
                strtoupper($payment->status),
                $payment->created_at->format('d M Y H:i')
            ]);
        }

        fclose($handle);
        exit;
    }

    public function exportAttendance()
    {
        $attendances = Attendance::with(['user', 'schedule'])->orderBy('created_at', 'desc')->get();
        $filename = "laporan_absensi_" . date('Ymd') . ".csv";

        $handle = fopen('php://output', 'w');
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        fputcsv($handle, ['Tanggal Sesi', 'Judul Sesi', 'Nama Pemain', 'Status', 'Rating', 'Catatan']);

        foreach ($attendances as $att) {
            fputcsv($handle, [
                $att->schedule->date,
                $att->schedule->title,
                $att->user->name,
                strtoupper($att->status),
                $att->rating ?? '-',
                $att->performance_note ?? '-'
            ]);
        }

        fclose($handle);
        exit;
    }
}
