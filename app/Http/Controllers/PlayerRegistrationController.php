<?php

namespace App\Http\Controllers;

use App\Models\PlayerRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\PlayerRegisteredMail;
use App\Mail\PlayerApprovedMail;

class PlayerRegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = PlayerRegistration::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%$search%")
                  ->orWhere('email', 'LIKE', "%$search%")
                  ->orWhere('phone', 'LIKE', "%$search%")
                  ->orWhere('city', 'LIKE', "%$search%");
        }

        $registrations = $query->orderBy('created_at', 'desc')->get();
        return view('player_registrations.index', compact('registrations'));
    }

    public function create()
    {
        return view('player_registrations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required',
            'position' => 'required',
            'province' => 'required',
            'city' => 'required',
            'address' => 'required',
        ]);

        $validated['payment_plan'] = 'monthly';
        $validated['status'] = 'pending';

        $registration = PlayerRegistration::create($validated);

        try {
            Mail::to($registration->email)->send(new PlayerRegisteredMail($registration));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Email Error: ' . $e->getMessage());
        }

        return back()->with('success', 'Pendaftaran berhasil dikirim! Kami akan menghubungi Anda segera.');
    }

    public function updateStatus(Request $request, PlayerRegistration $registration)
    {
        $request->validate(['status' => 'required|in:approved,rejected']);

        if ($request->status === 'approved') {
            // Generate Random Password
            $rawPassword = \Illuminate\Support\Str::random(8);

            User::create([
                'name' => $registration->name,
                'email' => $registration->email,
                'phone' => $registration->phone,
                'position' => $registration->position,
                'province' => $registration->province,
                'city' => $registration->city,
                'address' => $registration->address,
                'payment_plan' => 'monthly',
                'role' => 'player',
                'status' => 'active',
                'password' => Hash::make($rawPassword),
            ]);

            try {
                Mail::to($registration->email)->send(new PlayerApprovedMail($registration, $rawPassword));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Email Error: ' . $e->getMessage());
            }
        }

        $registration->update(['status' => $request->status]);

        return back()->with('success', 'Pendaftaran telah ' . $request->status . '. Notifikasi email telah dikirim.');
    }
}
