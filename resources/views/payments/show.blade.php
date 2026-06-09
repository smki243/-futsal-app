<x-app-layout>
    <x-slot name="header">Detail Pembayaran</x-slot>

    <div class="futsal-card" style="max-width: 500px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 40px;">
            <div style="width: 64px; height: 64px; background: rgba(191, 255, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto;">
                <i data-lucide="credit-card" style="color: var(--primary);"></i>
            </div>
            <h2 style="margin: 0; font-size: 24px;">Rp {{ number_format($payment->amount, 0, ',', '.') }}</h2>
            <p style="color: var(--text-muted); margin: 8px 0 0 0;">{{ $payment->reference_id }}</p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 40px;">
            <div style="display: flex; justify-content: space-between; padding-bottom: 16px; border-bottom: 1px solid var(--border);">
                <span style="color: var(--text-muted);">Status</span>
                <span class="badge badge-{{ $payment->status }}">{{ strtoupper($payment->status) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding-bottom: 16px; border-bottom: 1px solid var(--border);">
                <span style="color: var(--text-muted);">Jenis Pembayaran</span>
                <span style="font-weight: 600;">{{ ucfirst($payment->type) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding-bottom: 16px; border-bottom: 1px solid var(--border);">
                <span style="color: var(--text-muted);">Tanggal</span>
                <span style="font-weight: 600;">{{ $payment->created_at->format('d F Y, H:i') }}</span>
            </div>
        </div>

        @if($payment->status === 'pending')
            <div style="background: #1a1a1a; padding: 24px; border-radius: 16px; text-align: center; border: 1px dashed var(--border);">
                <p style="margin-bottom: 20px; font-size: 14px;">Klik tombol di bawah untuk membayar aman via Midtrans</p>
                <button id="pay-button" class="btn-primary" style="width: 100%; justify-content: center;">
                    Bayar Sekarang
                </button>
            </div>

            <form action="{{ route('payments.callback', $payment) }}" id="callback-form" method="POST" style="display: none;">
                @csrf
                <input type="hidden" name="status" id="callback-status">
            </form>

            <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
            <script type="text/javascript">
                var payButton = document.getElementById('pay-button');
                payButton.addEventListener('click', function () {
                    window.snap.pay('{{ $payment->snap_token }}', {
                        onSuccess: function(result){
                            console.log(result);
                            document.getElementById('callback-status').value = 'success';
                            document.getElementById('callback-form').submit();
                        },
                        onPending: function(result){
                            console.log(result);
                        },
                        onError: function(result){
                            console.log(result);
                        },
                        onClose: function(){
                            console.log('customer closed the popup without finishing the payment');
                        }
                    });
                });
            </script>
        @else
            <div style="background: rgba(16, 185, 129, 0.1); padding: 24px; border-radius: 16px; text-align: center; color: var(--success); border: 1px solid var(--success);">
                <i data-lucide="check-circle" style="margin-bottom: 12px;"></i>
                <p style="margin: 0; font-weight: 600;">Pembayaran Selesai</p>
            </div>
        @endif

        <div style="margin-top: 24px; text-align: center;">
            <a href="{{ route('payments.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 14px;">Kembali ke Riwayat</a>
        </div>
    </div>
</x-app-layout>
