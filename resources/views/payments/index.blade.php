<x-app-layout>
    <x-slot name="header">Pembayaran Saya</x-slot>

    @if(!Auth::user()->isAdmin())
    <div style="display: flex; justify-content: center; margin-bottom: 40px;">
        <div class="futsal-card" style="border-top: 4px solid var(--primary); width: 100%; max-width: 500px;">
            <h3 style="margin-bottom: 8px;">Iuran Bulanan</h3>
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px;">Biaya keanggotaan rutin setiap bulan untuk seluruh pemain.</p>
            <div style="font-size: 24px; font-weight: 800; margin-bottom: 24px;">Rp 150.000 <span style="font-size: 14px; font-weight: 400; color: var(--text-muted);">/ bulan</span></div>
            <form action="{{ route('payments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="amount" value="150000">
                <input type="hidden" name="type" value="monthly">
                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Bayar Sekarang via Midtrans</button>
            </form>
        </div>
    </div>
    @endif

    <div style="margin-bottom: 24px;">
        <form action="{{ route('payments.index') }}" method="GET" style="display: flex; gap: 12px; max-width: 500px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ref ID, status, atau nama..." style="flex: 1; background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 12px; color: white;">
            <button type="submit" class="btn-primary" style="padding: 12px 24px;">
                <i data-lucide="search"></i>
            </button>
            @if(request('search'))
                <a href="{{ route('payments.index') }}" class="btn-outline" style="padding: 12px;">Reset</a>
            @endif
        </form>
    </div>

    <div class="futsal-card">
        <h3 style="margin-bottom: 24px;">Riwayat Transaksi</h3>
        <table class="futsal-table">
            <thead>
                <tr>
                    @if(Auth::user()->isAdmin()) <th>Pemain</th> @endif
                    <th>ID Referensi</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr>
                        @if(Auth::user()->isAdmin()) <td>{{ $payment->user->name }}</td> @endif
                        <td><code>{{ $payment->reference_id }}</code></td>
                        <td>{{ ucfirst($payment->type) }}</td>
                        <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td><span class="badge badge-{{ $payment->status }}">{{ $payment->status }}</span></td>
                        <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                        <td style="text-align: right;">
                            <a href="{{ route('payments.show', $payment) }}" class="btn-outline" style="padding: 6px 12px; font-size: 12px;">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
