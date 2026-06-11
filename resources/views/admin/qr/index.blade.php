@extends('layouts.dashboard')
@section('content')
@section('title', 'Table')
@section('link', route('qr.index'))
@section('previous-title', 'List Data')
<section class="section">
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title">
                List Data
            </h5>
            <div class="align-item-center">
                <a href="{{ route('qr.printAll') }}" target="_blank" class="btn btn-success">
                    <i class="bi bi-printer-fill"></i>&nbsp;
                    Print All QR
                </a>
                <a href="{{ route('qr.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle-fill"></i>&nbsp;
                    New Table
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert"><i
                                class="bi bi-check-circle"></i>
                            {{ session('success') }}.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @elseif (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert"><i
                                class="bi bi-x-circle"></i>
                            {{ session('error') }}.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                </div>
            </div>
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Table Number</th>
                        <th>Status</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tables as $table)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $table->table_number }}</td>
                            <td>
                                @if ($table->status == 1)
                                    <span class="badge bg-success">Available</span>
                                @else
                                    <span class="badge bg-danger">Not Available</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('qr.updateStatus', $table->id) }}" method="POST"
                                        class="mb-0">
                                        @csrf
                                        @method('PUT')

                                        <div class="form-check form-switch m-0">
                                            <input class="form-check-input" type="checkbox" name="status"
                                                id="table_status_{{ $table->id }}"
                                                {{ $table->status ? 'checked' : '' }} onchange="this.form.submit()">
                                        </div>
                                    </form>
                                    <a href="{{ route('qr.print', $table->id) }}" class="btn btn-info btn-sm"
                                        target="_blank" title="Print QR Code">
                                        <i class="bi bi-qr-code"></i>
                                    </a>
                                    <a href="{{ route('qr.edit', $table->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('qr.destroy', $table->id) }}" method="POST"
                                        class="delete-form m-0" data-title="Delete Table"
                                        data-text="Table {{ $table->table_number }} will be permanently deleted.">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection
