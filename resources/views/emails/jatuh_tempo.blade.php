<p>Halo {{ $cicilan->order->pembeli->nama ?? 'Pelanggan' }},</p>
<p>Cicilan ke-{{ $cicilan->cicilan_ke }} untuk pembelian mobil
    <b>{{ $cicilan->order->mobil->merk }} {{ $cicilan->order->mobil->type }}</b>
    sudah jatuh tempo pada <b>{{ \Carbon\Carbon::parse($cicilan->jatuh_tempo)->format('d M Y') }}</b>.</p>
<p>Total tagihan: <b>Rp{{ number_format($cicilan->total_bayar, 0, ',', '.') }}</b></p>
<p>Mohon segera lakukan pembayaran agar tidak terkena denda.</p>
<p>Terima kasih.</p>
