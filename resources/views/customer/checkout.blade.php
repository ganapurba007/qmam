@extends('customer.layouts.master')
@section('title', 'Checkout')
@section('content')

    <section class="book_section layout_padding mt-5">
        <div class="container">

            <div class="heading_container mb-4">
                <h2>
                    Checkout
                </h2>
            </div>

            <div class="row">
                <div class="col-lg-7 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h4 class="font-weight-bold mb-3">
                                Order Details
                            </h4>
                            <div class="alert alert-warning mb-4">
                                <strong>Table Number :</strong>
                                {{ $tableNumber ?? 'No Table Number' }}
                            </div>

                            @php
                                $subtotal = 0;
                            @endphp

                            @foreach ($cart as $item)
                                @php
                                    $itemTotal = $item['price'] * $item['qty'];
                                    $subtotal += $itemTotal;
                                @endphp

                                <div class="row align-items-center mb-3">
                                    <div class="col-2">
                                        <img src="{{ $item['image'] ?? asset('template/fe/images/f1.png') }}"
                                            class="img-fluid rounded" alt="{{ $item['name'] }}"
                                            onerror="this.onerror=null; this.src='{{ asset('template/fe/images/f1.png') }}';">
                                    </div>

                                    <div class="col-5">
                                        <h6 class="font-weight-bold mb-1">
                                            {{ $item['name'] }}
                                        </h6>

                                        <small class="text-muted">
                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        </small>
                                    </div>

                                    <div class="col-2 text-center">
                                        x{{ $item['qty'] }}
                                    </div>

                                    <div class="col-3 text-right">
                                        <strong>
                                            Rp {{ number_format($itemTotal, 0, ',', '.') }}
                                        </strong>
                                    </div>
                                </div>

                                @if (!$loop->last)
                                    <hr>
                                @endif
                            @endforeach

                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    @php
                        $tax = $subtotal * 0.1;
                        $grandTotal = $subtotal + $tax;
                    @endphp

                    <div class="card border-0 shadow">
                        <div class="card-body">
                            <h4 class="font-weight-bold mb-4">
                                Customer Information
                            </h4>
                            <form action="{{ route('checkout.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label>
                                        Customer Name
                                    </label>
                                    <input type="text" name="fullname" class="form-control" placeholder="Enter your name"
                                        required>
                                </div>

                                <div class="form-group">
                                    <label>
                                        Phone Number
                                    </label>
                                    <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx"
                                        required>
                                </div>

                                <div class="form-group">
                                    <label>
                                        Notes / Special Request
                                    </label>
                                    <textarea name="text" class="form-control" rows="4"
                                        placeholder="Example: Less spicy, no onions, extra sauce, etc."></textarea>
                                    <small class="text-muted">
                                        Add special instructions for your order (optional).
                                    </small>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">
                                        Subtotal
                                    </span>
                                    <strong>
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </strong>
                                </div>

                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">
                                        Tax (10%)
                                    </span>
                                    <strong>
                                        Rp {{ number_format($tax, 0, ',', '.') }}
                                    </strong>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h5 class="mb-0">
                                        Total
                                    </h5>
                                    <h4 class="text-warning font-weight-bold mb-0">
                                        Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                    </h4>
                                </div>

                                <hr>

                                <div class="custom-control custom-radio border rounded p-3 mb-2">
                                    <input type="radio" id="payment_cash" name="payment_method" value="cash"
                                        class="custom-control-input" checked required>

                                    <label class="custom-control-label w-100" for="payment_cash">
                                        <strong>Cash</strong>
                                        <br>
                                        <small class="text-muted">
                                            Pay directly at the cashier.
                                        </small>
                                    </label>
                                </div>

                                <div class="custom-control custom-radio border rounded p-3">
                                    <input type="radio" id="payment_transfer" name="payment_method" value="transfer"
                                        class="custom-control-input" required>

                                    <label class="custom-control-label w-100" for="payment_transfer">
                                        <strong>Bank Transfer</strong>
                                        <br>
                                        <small class="text-muted">
                                            Transfer payment to the restaurant account.
                                        </small>
                                    </label>
                                </div>
                                <hr>

                                <button type="submit" class="btn btn-warning btn-block font-weight-bold">
                                    Confirm Order
                                </button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection
