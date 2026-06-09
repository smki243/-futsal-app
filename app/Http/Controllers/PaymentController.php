<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('user');

        if (!auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_id', 'LIKE', "%$search%")
                  ->orWhere('status', 'LIKE', "%$search%")
                  ->orWhere('type', 'LIKE', "%$search%")
                  ->orWhereHas('user', function($u) use ($search) {
                      $u->where('name', 'LIKE', "%$search%");
                  });
            });
        }

        $payments = $query->orderBy('created_at', 'desc')->get();
        return view('payments.index', compact('payments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'type' => 'required|in:monthly,training',
        ]);

        $referenceId = 'PAY-' . strtoupper(Str::random(10));
        
        // Midtrans SNAP API Integration
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        $apiUrl = $isProduction 
            ? 'https://app.midtrans.com/snap/v1/transactions' 
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $payload = [
            'transaction_details' => [
                'order_id' => $referenceId,
                'gross_amount' => (int) $request->amount,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ],
            'item_details' => [
                [
                    'id' => $request->type,
                    'price' => (int) $request->amount,
                    'quantity' => 1,
                    'name' => 'Pembayaran Futsal - ' . ucfirst($request->type),
                ]
            ]
        ];

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->withBasicAuth($serverKey, '')
          ->post($apiUrl, $payload);

        if ($response->failed()) {
            return back()->with('error', 'Gagal menghubungi server Midtrans. Coba lagi nanti.');
        }

        $snapToken = $response->json()['token'];

        $payment = Payment::create([
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'type' => $request->type,
            'status' => 'pending',
            'reference_id' => $referenceId,
            'snap_token' => $snapToken,
        ]);

        return redirect()->route('payments.show', $payment);
    }

    public function show(Payment $payment)
    {
        return view('payments.show', compact('payment'));
    }

    public function callback(Request $request, Payment $payment)
    {
        // Mock callback to succeed payment
        $payment->update(['status' => 'success']);
        return back()->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }
}
