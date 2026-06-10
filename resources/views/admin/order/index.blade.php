@extends('layouts.dashboard')
@section('content')
@section('title', 'Orders')
@section('link', route('orders.index'))
@section('previous-title', 'List Data')
<section class="section">
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title">
                List Data
            </h5>
            <div class="align-item-center">
                {{-- <a href="{{ route('orders.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle-fill"></i>&nbsp;
                    New Item
                </a> --}}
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
                        <th>Order Code</th>
                        <th>Customer Name</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Table Number</th>
                        <th>Payment Method</th>
                        <th>Notes</th>
                        <th>Created at</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $no = 1;
                    @endphp
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>
                                <a href="{{ route('orders.show', $order->id) }}">
                                    {{ $order->order_code }}
                                </a>
                            </td>
                            <td>{{ $order->user->fullname ?? '-' }}</td>
                            <td>Rp{{ number_format($order->grand_total, 0, ',', '.') }}</td>
                            <td>
                                @if ($order->status == 'pending')
                                    <span class="badge bg-danger">Pending</span>
                                @elseif($order->status == 'settlement')
                                    <span class="badge bg-warning">Settlement</span>
                                @else
                                    <span class="badge bg-success">Cooked</span>
                                @endif
                            </td>
                            <td>{{ $order->table_number }}</td>
                            <td>{{ ucfirst($order->payment_method) }}</td>
                            <td>{{ $order->text ?? '-' }}</td>
                            <td>{{ $order->created_at->format('d M Y H:i:s') }}</td>
                            <td>
                                @if (auth()->user()->role->role_name == 'admin' || auth()->user()->role->role_name == 'cashier')
                                    @if ($order->status == 'pending' && $order->payment_method == 'cash')
                                        <form method="POST" action="{{ route('orders.settlement', $order->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">Settlement</button>
                                        </form>
                                    @endif
                                @endif
                                @if (auth()->user()->role->role_name == 'chef')
                                    @if ($order->status == 'settlement')
                                        <form method="POST" action="{{ route('orders.cooked', $order->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">Cooked</button>
                                        </form>
                                    @endif
                                @endif
                                {{-- <div class="d-flex gap-1"> --}}
                                {{-- 
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye-fill"></i>
                                    </a> --}}

                                {{-- <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                        class="delete-form m-0" data-title="Delete Item"
                                        data-text="Item {{ $order->name }} will be permanently deleted.">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form> --}}
                                {{-- </div> --}}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection
