@extends('customer.layouts.master')
@section('title', 'Checkout')

@section('content')
    <section class="book_section layout_padding mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">

                            {{-- Header --}}
                            <div class="text-center mb-3">
                                <h2 class="font-weight-bold mb-1">
                                    Order Receipt
                                </h2>

                                <p class="text-muted mb-2">
                                    Thank you for your order
                                </p>

                                <span class="badge badge-warning px-3 py-2">
                                    {{ $order->order_code }}
                                </span>
                            </div>

                            <hr>

                            {{-- Information --}}
                            <div class="mb-2">

                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Customer</span>
                                    <strong>{{ $order->user->fullname ?? '-' }}</strong>
                                </div>

                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Phone</span>
                                    <strong>{{ $order->user->phone ?? '-' }}</strong>
                                </div>

                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Table</span>
                                    <strong>#{{ $order->table_number }}</strong>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Date</span>
                                    <strong>
                                        {{ $order->created_at->format('d M Y H:i') }}
                                    </strong>
                                </div>

                            </div>

                            <hr>

                            {{-- Status --}}
                            <div class="mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted">
                                        Order Status
                                    </span>

                                    @if ($order->status == 'pending')
                                        <span class="badge badge-warning">
                                            Pending
                                        </span>
                                    @elseif($order->status == 'cooked')
                                        <span class="badge badge-info">
                                            Cooked
                                        </span>
                                    @elseif($order->status == 'settlement')
                                        <span class="badge badge-success">
                                            Completed
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    @endif

                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted">
                                        Payment Method
                                    </span>

                                    <strong>
                                        {{ ucfirst($order->payment_method) }}
                                    </strong>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">
                                        Payment Status
                                    </span>

                                    @if ($order->payment_method == 'cash' && $order->status == 'pending')
                                        <span class="badge badge-danger">
                                            Waiting Payment
                                        </span>
                                    @elseif($order->payment_method == 'transfer' && $order->status == 'pending')
                                        <span class="badge badge-warning">
                                            Waiting Confirmation
                                        </span>
                                    @else
                                        <span class="badge badge-success">
                                            Paid
                                        </span>
                                    @endif

                                </div>

                            </div>

                            <hr>

                            {{-- Items --}}
                            <h6 class="font-weight-bold mb-1">
                                Ordered Items
                            </h6>

                            @foreach ($orderItems as $detail)
                                <div class="d-flex justify-content-between mb-1">
                                    <div>
                                        <div class="font-weight-bold">
                                            {{ $detail->item->name }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $detail->quantity }} ×
                                            Rp {{ number_format($detail->item->price, 0, ',', '.') }}
                                        </small>

                                    </div>
                                    <strong>
                                        Rp {{ number_format($detail->price, 0, ',', '.') }}
                                    </strong>
                                </div>
                            @endforeach

                            <hr>

                            {{-- Summary --}}
                            <div class="mb-2">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Subtotal</span>
                                    <span>
                                        Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between mb-1">
                                    <span>Tax (10%)</span>
                                    <span>
                                        Rp {{ number_format($order->tax, 0, ',', '.') }}
                                    </span>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 font-weight-bold">
                                        Total
                                    </h5>
                                    <h4 class="text-warning font-weight-bold mb-0">
                                        Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                                    </h4>
                                </div>

                            </div>

                            {{-- Notes --}}
                            @if ($order->text)
                                <div class="alert alert-light border">
                                    <strong class="d-block mb-1">
                                        Notes
                                    </strong>

                                    {{ $order->text }}
                                </div>
                            @endif

                            {{-- Footer --}}
                            <div class="text-center mt-2">
                                <small class="text-muted d-block mb-1">
                                    Please keep this receipt for order verification.
                                </small>

                                <a href="{{ route('menu') }}" class="btn btn-warning px-4">
                                    Back to Menu
                                </a>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
