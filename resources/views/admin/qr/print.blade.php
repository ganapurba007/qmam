<!DOCTYPE html>
<html>

<head>
    <title>QR Code Table {{ $table->table_number }}</title>

    <style>
        body {
            text-align: center;
            font-family: Arial, sans-serif;
            margin-top: 50px;
        }

        @media print {
            .btn-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <h2>TABLE {{ $table->table_number }}</h2>

    {!! QrCode::size(300)->generate(
        url('/menu?table=' . $table->table_number)
    ) !!}

    <p>Scan QR Code to view menu</p>

    <button class="btn-print" onclick="window.print()">
        Print
    </button>

</body>

</html>