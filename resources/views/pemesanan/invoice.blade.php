<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $pemesanan->kode_tiket }} - mlaku.io</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 12px; margin: 20px; }
        .header { border-bottom: 2px solid #13357B; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { font-size: 13px; font-weight: bold; color: #13357B; margin: 0 0 4px 0; }
        .title { font-size: 20px; font-weight: bold; color: #059669; margin: 0; }
        .subtitle { font-size: 11px; color: #6b7280; margin-top: 4px; }
        .badge { display: inline-block; padding: 4px 10px; background: #d1fae5; color: #065f46; font-weight: bold; border-radius: 4px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #e5e7eb; padding: 8px 10px; text-align: left; }
        th { background-color: #f9fafb; font-weight: bold; width: 35%; }
        .total { font-size: 15px; font-weight: bold; color: #059669; }
        .media-grid { width: 100%; margin-top: 18px; border: none; }
        .media-grid td { border: 1px solid #e5e7eb; background: #f9fafb; vertical-align: top; text-align: center; padding: 12px; width: 50%; }
        .media-title { font-size: 11px; font-weight: bold; color: #13357B; text-transform: uppercase; margin: 0 0 8px 0; }
        .qr-img { width: 150px; height: 150px; border: 1px solid #e5e7eb; background: #ffffff; padding: 6px; }
        .proof-img { max-width: 240px; max-height: 200px; border: 1px solid #e5e7eb; background: #ffffff; padding: 4px; }
        .footer { margin-top: 24px; font-size: 10px; color: #6b7280; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">mlaku.io &bull; Pemesanan Tiket Wisata</p>
        <p class="title">E-TIKET &amp; INVOICE PEMESANAN WISATA</p>
        <p class="subtitle">Kode Tiket: <strong>{{ $pemesanan->kode_tiket }}</strong> &nbsp;|&nbsp; Status: <span class="badge">{{ strtoupper(str_replace('_', ' ', $pemesanan->status)) }}</span></p>
    </div>

    <table>
        <tr>
            <th>Destinasi Wisata</th>
            <td>{{ $pemesanan->wisata->nama ?? '-' }} ({{ $pemesanan->wisata->lokasi ?? '-' }})</td>
        </tr>
        <tr>
            <th>Tanggal Kunjungan</th>
            <td>{{ $pemesanan->tanggal_kunjungan->format('d F Y') }}</td>
        </tr>
        <tr>
            <th>Nama Pemesan</th>
            <td>{{ $pemesanan->nama_pemesan ?? $pemesanan->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $pemesanan->email_pemesan ?? $pemesanan->user->email ?? '-' }}</td>
        </tr>
        <tr>
            <th>Nomor Telepon</th>
            <td>{{ $pemesanan->no_telepon ?? '-' }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $pemesanan->alamat ?? '-' }}</td>
        </tr>
        <tr>
            <th>Metode Pembayaran</th>
            <td>{{ strtoupper(str_replace('_', ' ', $pemesanan->metode_pembayaran ?? '-')) }}</td>
        </tr>
        <tr>
            <th>Jumlah Tiket</th>
            <td>{{ $pemesanan->jumlah_tiket }} Orang</td>
        </tr>
        <tr>
            <th>Total Harga</th>
            <td class="total">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Waktu Pembayaran</th>
            <td>{{ $pemesanan->paid_at ? $pemesanan->paid_at->format('d M Y H:i') : '-' }}</td>
        </tr>
    </table>

    @if (!empty($qrCodeDataUri) || !empty($buktiPembayaranDataUri))
        <table class="media-grid">
            <tr>
                @if (!empty($qrCodeDataUri))
                    <td>
                        <p class="media-title">QR Code E-Tiket</p>
                        <img src="{{ $qrCodeDataUri }}" alt="QR Code {{ $pemesanan->kode_tiket }}" class="qr-img">
                        <p style="font-size: 11px; font-weight: bold; margin: 6px 0 0 0;">{{ $pemesanan->kode_tiket }}</p>
                    </td>
                @endif
                @if (!empty($buktiPembayaranDataUri))
                    <td>
                        <p class="media-title">Bukti Pembayaran</p>
                        <img src="{{ $buktiPembayaranDataUri }}" alt="Bukti Pembayaran {{ $pemesanan->kode_tiket }}" class="proof-img">
                    </td>
                @endif
            </tr>
        </table>
    @endif

    <div class="footer">
        Tunjukkan kode tiket <strong>{{ $pemesanan->kode_tiket }}</strong> kepada petugas loket saat kunjungan.<br>
        Dicetak pada {{ now()->format('d M Y H:i') }}
    </div>
</body>
</html>
