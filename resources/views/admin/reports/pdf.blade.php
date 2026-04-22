<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
    h2 { color: #1a3c3a; border-bottom: 2px solid #B2D0CC; padding-bottom: 6px; }
    .meta { color: #555; margin-bottom: 16px; font-size: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th { background: #B2D0CC; color: #1a3c3a; padding: 7px 8px; text-align: left; font-size: 10px; }
    td { padding: 6px 8px; border-bottom: 1px solid #e0edec; }
    tr:nth-child(even) td { background: #f4f8f7; }
    .footer { margin-top: 20px; font-size: 9px; color: #999; border-top: 1px solid #ddd; padding-top: 8px; }
</style>
</head>
<body>
    <h2>KlinikSehat – Laporan Kunjungan</h2>
    <div class="meta">
        Dokter: {{ $doctor ? $doctor->user->name . ' (' . $doctor->specialization->name . ')' : 'Semua Dokter' }}<br>
        Periode: {{ $request->date_from ?? '-' }} s/d {{ $request->date_to ?? '-' }}<br>
        Dicetak: {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Antrian</th>
                <th>Tanggal</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Spesialisasi</th>
                <th>Diagnosa</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $i => $apt)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><b>{{ $apt->queue_number }}</b></td>
                <td>{{ $apt->appointment_date->format('d/m/Y') }}</td>
                <td>{{ $apt->patient->user->name }}</td>
                <td>{{ $apt->doctor->user->name }}</td>
                <td>{{ $apt->doctor->specialization->name }}</td>
                <td>{{ $apt->medicalRecord?->diagnosis ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:#999">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Total: {{ $appointments->count() }} kunjungan | KlinikSehat &copy; {{ date('Y') }}</div>
</body>
</html>