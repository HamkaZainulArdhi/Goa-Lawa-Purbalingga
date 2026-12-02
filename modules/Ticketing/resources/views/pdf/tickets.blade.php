<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tiket {{ $booking->booking_number }}</title>
    <style>
        @page { margin: 24px; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: DejaVu Sans, sans-serif; color: #1c1917; font-size: 12px; }
        .ticket { border: 2px solid #064e3b; border-radius: 14px; padding: 20px; margin-bottom: 18px; page-break-after: always; }
        .ticket:last-child { page-break-after: auto; }
        .header { display: flex; justify-content: space-between; border-bottom: 1px solid #d6d3d1; padding-bottom: 12px; }
        .brand { font-size: 20px; font-weight: 800; letter-spacing: 1px; color: #064e3b; }
        .muted { color: #78716c; font-size: 11px; }
        .title { font-size: 16px; font-weight: 800; margin-top: 14px; }
        .grid { width: 100%; margin-top: 14px; border-collapse: collapse; }
        .grid td { padding: 4px 0; vertical-align: top; }
        .qr { text-align: center; }
        .qr img { width: 160px; height: 160px; }
        .code { margin-top: 8px; font-size: 13px; font-weight: 800; letter-spacing: 0.5px; }
        .terms { margin-top: 16px; border-top: 1px dashed #d6d3d1; padding-top: 10px; color: #57534e; font-size: 10px; line-height: 1.5; }
    </style>
</head>
<body>
    @foreach ($tickets as $row)
        @php($ticket = $row['ticket'])
        <div class="ticket">
            <div class="header">
                <div>
                    <div class="brand">GOLAGA</div>
                    <div class="muted">Ticketing Goa Lawa Purbalingga</div>
                </div>
                <div style="text-align: right;">
                    <div class="muted">Nomor Pesanan</div>
                    <div style="font-weight: 700;">{{ $booking->booking_number }}</div>
                </div>
            </div>

            <div class="title">Tiket Digital</div>

            <table class="grid">
                <tr>
                    <td style="width: 62%;">
                        <table style="width: 100%;">
                            <tr><td class="muted" style="width: 32%;">Nomor Tiket</td><td style="font-weight: 700;">{{ $ticket->ticket_number }}</td></tr>
                            <tr><td class="muted">Nama Pemesan</td><td>{{ $booking->customer_name }}</td></tr>
                            <tr><td class="muted">Produk</td><td>{{ $ticket->bookingItem?->product_name }}</td></tr>
                            <tr><td class="muted">Tanggal Kunjungan</td><td>{{ $ticket->visit_date->translatedFormat('d F Y') }}</td></tr>
                            <tr><td class="muted">Status</td><td>{{ $ticket->status->label() }}</td></tr>
                            <tr><td class="muted">Urutan</td><td>{{ $ticket->sequence }} dari {{ $ticket->bookingItem?->quantity }}</td></tr>
                        </table>
                    </td>
                    <td class="qr">
                        @if ($row['qr'])
                            <img src="{{ $row['qr'] }}" alt="QR Tiket">
                        @endif
                        <div class="code">{{ $ticket->ticket_number }}</div>
                    </td>
                </tr>
            </table>

            <div class="terms">
                Tunjukkan QR ini kepada petugas di pintu masuk. Tiket hanya berlaku pada tanggal kunjungan yang tertera.
                Satu tiket hanya dapat dipakai satu kali. Jangan bagikan gambar QR ini kepada orang lain.
            </div>
        </div>
    @endforeach
</body>
</html>
