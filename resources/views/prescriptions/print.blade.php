<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Resep {{ $prescription->nomor_resep }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { background: #FFFFFF; padding: 24px; }
        .print-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
            justify-content: flex-end;
        }
        @media print {
            body { padding: 0; }
            .print-actions { display: none; }
        }
    </style>
</head>
<body>
    <div style="max-width: 800px; margin: 0 auto;">
        <div class="print-actions no-print">
            <button onclick="window.print()" class="btn-primary-clean">
                <i class="bi bi-printer"></i> Cetak Sekarang
            </button>
            <a href="{{ route('prescriptions.show', $prescription) }}" class="btn-secondary-clean">Tutup</a>
        </div>

        @include('prescriptions._resep_template')
    </div>

    <script>
        window.addEventListener('load', function () {
            setTimeout(() => window.print(), 400);
        });
    </script>
</body>
</html>
