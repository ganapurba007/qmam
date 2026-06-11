@extends('customer.layouts.master')
@section('title', 'QR Code Tables')

@section('content')
<section class="food_section layout_padding mt-5 mb-5">
    <div class="container">

        <div class="heading_container heading_center mb-5">
            <h2>QR Code Tables</h2>
            <p>
                Scan the QR Code to access the menu for each table
            </p>
        </div>

        <div class="row justify-content-center">

            @forelse ($tables as $table)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 shadow">

                        <div class="card-header text-center">
                            <h5 class="mb-0">
                                Table {{ $table->table_number }}
                            </h5>
                        </div>

                        <div class="card-body text-center">

                            <div class="mb-3">
                                @if($table->status)
                                    <span class="badge bg-success">
                                        Available
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Unavailable
                                    </span>
                                @endif
                            </div>

                            <div class="mb-3">
                                {!! QrCode::size(180)->generate(
                                    route('menu', ['table' => $table->table_number])
                                ) !!}
                            </div>

                            <p class="text-muted mb-0">
                                Scan to view menu
                            </p>

                        </div>

                        <div class="card-footer bg-white">
                            <div class="d-grid gap-2">

                                <a href="{{ url('/menu?table=' . $table->table_number) }}"
                                    target="_blank"
                                    class="btn btn-outline-primary btn-sm">
                                    <i class="fa fa-eye me-1"></i>
                                    Preview Menu
                                </a>

                                <button type="button"
                                    onclick="printQr('qr-{{ $table->id }}')"
                                    class="btn btn-outline-secondary btn-sm">
                                    <i class="fa fa-print me-1"></i>
                                    Print QR
                                </button>

                            </div>
                        </div>

                    </div>

                    <div id="qr-{{ $table->id }}" class="d-none">
                        <div class="text-center p-4">
                            <h3>TABLE {{ $table->table_number }}</h3>

                            {!! QrCode::size(250)->generate(
                                url('/menu?table=' . $table->table_number)
                            ) !!}

                            <p class="mt-3">
                                Scan QR Code to view menu
                            </p>
                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        No tables available.
                    </div>
                </div>
            @endforelse

        </div>
    </div>
</section>

<script>
function printQr(id) {
    let content = document.getElementById(id).innerHTML;
    let win = window.open('', '', 'width=800,height=600');

    win.document.write(`
        <html>
        <head>
            <title>Print QR Code</title>
        </head>
        <body style="text-align:center;">
            ${content}
        </body>
        </html>
    `);

    win.document.close();
    win.focus();
    win.print();
    win.close();
}
</script>
@endsection