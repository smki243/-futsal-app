<?php

namespace App\Http\Controllers;

use App\Models\PlayerStatusRequest;
use App\Models\User;
use Illuminate\Http\Request;

class PlayerStatusRequestController extends Controller
{
    public function index()
    {
        $requests = PlayerStatusRequest::with('user')->orderBy('created_at', 'desc')->get();
        return view('status_requests.index', compact('requests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:exit,injury,rest',
            'reason' => 'required|string|min:10',
        ]);

        PlayerStatusRequest::create([
            'user_id' => auth()->id(),
            'type' => $request->type,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Permintaan perubahan status berhasil dikirim. Menunggu persetujuan admin.');
    }

    public function updateStatus(Request $request, PlayerStatusRequest $statusRequest)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        if ($request->status === 'approved') {
            $user = $statusRequest->user;
            // Map type to user status
            $newStatus = 'active';
            if ($statusRequest->type === 'exit') $newStatus = 'exited';
            if ($statusRequest->type === 'injury' || $statusRequest->type === 'rest') $newStatus = 'inactive';
            
            $user->update(['status' => $newStatus]);
        }

        $statusRequest->update(['status' => $request->status]);

        return back()->with('success', 'Permintaan status telah ' . ($request->status == 'approved' ? 'disetujui' : 'ditolak'));
    }
}
