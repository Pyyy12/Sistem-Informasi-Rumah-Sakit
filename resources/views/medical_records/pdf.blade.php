<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; }
        .header { text-align: center; border-bottom: 3px solid #4f46e5; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .footer { margin-top: 50px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>RESEP DOKTER</h1>
        <p>Rumah Sakit Politeknik STMI Jakarta</p>
    </div>
    
    <p><strong>Pasien:</strong> {{ $record->patient->name }}</p>
    <p><strong>Tanggal:</strong> {{ $record->check_up_date }}</p>
    <p><strong>Diagnosis:</strong> {{ $record->diagnosis }}</p>

    <table>
        <thead>
            <tr style="background-color: #f3f4f6;">
                <th>Obat</th>
                <th>Dosis</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($record->medicines as $medicine)
            <tr>
                <td>{{ $medicine->name }}</td>
                <td>{{ $medicine->pivot->dosage }}</td>
                <td>{{ $medicine->pivot->quantity }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Jakarta, {{ date('d M Y') }}</p>
        <br><br><br>
        <p><strong>({{ $record->doctor->name }})</strong></p>
    </div>
</body>
</html>