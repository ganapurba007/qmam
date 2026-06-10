@extends('layouts.dashboard')
@section('content')
@section('title', 'Detail Order')
@section('link', route('orders.index'))
@section('previous-title', 'List Data')
<div class="page-title">
    <div class="row">
        <div class="col-md-12">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert"><i
                        class="bi bi-check-circle"></i>
                    {{ session('error') }}.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    </div>
</div>

<section class="section">
    <div class="card">
        <div class="card-header">
            <h4>Order Code #{{ $order->order_code }}</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $order->created_at->format('d M Y H:i:s') }}</td>
                            </tr>

                            <tr>
                                <th>Customer Name</th>
                                <td>{{ $order->user->fullname }}</td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>
                                    @switch($order->status)
                                        @case('pending')
                                            <span class="badge bg-danger">Pending</span>
                                        @break

                                        @case('settlement')
                                            <span class="badge bg-warning">Settlement</span>
                                        @break

                                        @case('cooked')
                                            <span class="badge bg-success">Cooked</span>
                                        @break

                                        @default
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                    @endswitch
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <th width="40%">Table Number</th>
                                <td>
                                    <span class="badge bg-light-primary">
                                        Table {{ $order->table_number }}
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <th>Payment Method</th>
                                <td>{{ ucfirst($order->payment_method) }}</td>
                            </tr>

                            <tr>
                                <th>Notes</th>
                                <td>{{ $order->text ?: '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

            <hr>

        </div>
    </div>
</section>

<section class="section">
    <div class="card">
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
                        <th>Images</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        {{-- <th>Options</th> --}}
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order_items as $menu)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="avatar avatar-lg">
                                    <img src="{{ asset('img/items/' . $menu->item->img) ?? asset('template/fe/images/f1.png') }}"
                                        alt="{{ $menu->item->name }}">
                                </div>
                            </td>
                            <td>{{ $menu->item->name ?? '-' }}</td>
                            <td>Rp{{ number_format($menu->item->price, 0, ',', '.') }}</td>
                            <td>{{ $menu->quantity }}</td>
                            <td>Rp{{ number_format($menu->item->price * $menu->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="5" class="text-end fw-bold">Sub Total</td>
                        <td class="fw-bold">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end fw-bold">Tax</td>
                        <td class="fw-bold">Rp{{ number_format($order->tax, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end fw-bold">Grand Total</td>
                        <td class="fw-bold">Rp{{ number_format($order->grand_total, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
            <div class="d-flex justify-content-end">
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Back to List
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
