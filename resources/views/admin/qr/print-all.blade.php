<!DOCTYPE html>
<html>

<head>
    <title>Print All QR Code</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .qr-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .qr-card {
            width: 250px;
            text-align: center;
            margin: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .table-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .description {
            margin-top: 10px;
            font-size: 12px;
        }

        @media print {

            .no-print {
                display: none;
            }

            .qr-card {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <div class="no-print" style="text-align:center; margin-bottom:20px;">
        <button onclick="window.print()">
            Print
        </button>
    </div>

    <div class="qr-container">

        @foreach ($tables as $table)
            <div class="qr-card">

                <div class="table-title">
                    TABLE {{ $table->table_number }}
                </div>

                {!! QrCode::size(180)->generate(
                    url('/menu?table=' . $table->table_number),
                ) !!}

                <div class="description">
                    Scan QR Code to view menu
                </div>

            </div>
        @endforeach

    </div>

</body>

</html>