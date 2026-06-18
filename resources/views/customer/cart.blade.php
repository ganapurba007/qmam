@extends('customer.layouts.master')
@section('title', 'Cart')
@section('content')
    <section class="food_section layout_padding-top mt-5 mb-5">
        <div class="container">

            <!-- Header -->
            <div class="text-center mb-5">
                <div class="heading_container heading_center">
                    <h2>
                        Shopping Cart
                    </h2>
                </div>
                <p class="text-muted">
                    Review your selected menu before checkout
                </p>
            </div>
            <div class="row">
                {{-- CART ITEMS --}}
                <div class="col-lg-8">
                    @if (session('error'))
                        <div class="alert alert-danger shadow-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (!empty($carts))
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="font-weight-bold mb-0">
                                Shopping Cart
                            </h4>
                            {{-- <span class="badge badge-warning px-3 py-2">
                                {{ count($carts) }} Item(s)
                            </span> --}}
                        </div>

                        @foreach ($carts as $cart)
                            <div class="card border-0 shadow-sm mb-3 cart-item" data-id="{{ $cart['id'] }}"
                                data-price="{{ $cart['price'] }}">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-2 col-4 text-center">
                                            <img src="{{ asset('img/items/' . $cart['image']) ?? asset('template/fe/images/f1.png') }}"
                                                alt="{{ $cart['name'] }}" class="img-fluid rounded" style="max-height:90px;"
                                                onerror="this.onerror=null;this.src='{{ asset('template/fe/images/f1.png') }}';">
                                        </div>
                                        <div class="col-md-4 col-8">
                                            <h5 class="font-weight-bold mb-1">
                                                {{ $cart['name'] }}
                                            </h5>
                                            <div class="text-warning font-weight-bold">
                                                Rp{{ number_format($cart['price'], 0, ',', '.') }}
                                            </div>
                                            <small class="text-muted">
                                                Price per item
                                            </small>
                                        </div>
                                        <div class="col-md-3 col-6 mt-3 mt-md-0">
                                            <div class="border rounded-pill d-inline-flex align-items-center px-2 py-1">
                                                <button type="button" class="btn btn-light btn-sm rounded-circle"
                                                    onclick="updateQty(this, '{{ $cart['id'] }}', -1)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                                <span class="mx-3 font-weight-bold qty-display">
                                                    {{ $cart['qty'] }}
                                                </span>
                                                <button type="button" class="btn btn-warning btn-sm rounded-circle"
                                                    onclick="updateQty(this, '{{ $cart['id'] }}', 1)">
                                                    <i class="fa fa-plus text-white"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-4 text-center text-md-right mt-3 mt-md-0">
                                            <small class="text-muted d-block">
                                                Total
                                            </small>
                                            <div class="item-total h6 text-success font-weight-bold mb-0">
                                                Rp{{ number_format($cart['price'] * $cart['qty'], 0, ',', '.') }}
                                            </div>
                                        </div>
                                        <div class="col-md-1 col-2 text-right mt-3 mt-md-0">
                                            <button type="button" class="btn btn-outline-danger rounded-circle"
                                                title="Remove Item" onclick="removeItem('{{ $cart['id'] }}')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center py-5">
                                <i class="fa fa-shopping-cart fa-4x text-muted mb-3"></i>
                                <h4 class="font-weight-bold">
                                    Cart is Empty
                                </h4>
                                <p class="text-muted mb-4">
                                    Add items to it now
                                </p>
                                <a href="{{ route('menu') }}" class="btn btn-warning px-4">
                                    Start Order
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- ORDER SUMMARY --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow sticky-top" style="top:20px;">
                        <div class="card-body p-4">
                            <h4 class="font-weight-bold mb-4">
                                Order Summary
                            </h4>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">
                                    Subtotal
                                </span>
                                <strong id="subtotal">

                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">
                                    Tax (10%)
                                </span>
                                <strong id="tax">

                                </strong>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="font-weight-bold">
                                    Total
                                </span>
                                <span class="h4 text-warning font-weight-bold mb-0" id="cart-total">

                                </span>
                            </div>

                            <a href="{{ route('checkout') }}" class="btn btn-warning btn-lg btn-block font-weight-bold">
                                <i class="fa fa-credit-card mr-2"></i>
                                Proceed to Payment
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function formatRupiah(number) {
            return 'Rp' + Math.floor(Number(number)).toLocaleString('id-ID');
        }

        async function updateQty(button, cartId, change) {
            const cartItem = button.closest('.cart-item');
            const qtyDisplay = cartItem.querySelector('.qty-display');
            let qty = parseInt(qtyDisplay.innerText);

            // qty = 1 lalu dikurangi
            if (qty === 1 && change < 0) {
                removeItem(cartId);
                return;
            }

            const newQty = qty + change;
            try {
                const response = await fetch("{{ route('cart.update') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({
                        id: cartId,
                        qty: newQty
                    })
                });

                const result = await response.json();
                if (result.success) {
                    qtyDisplay.innerText = newQty;
                    updateItemTotal(cartItem);
                    calculateCartSummary();
                    updateCartBadge(result.cart_count);

                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: result.message,
                        timer: 1200,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: result.message
                    });
                }
            } catch (error) {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong'
                });
            }
        }

        function updateItemTotal(cartItem) {
            const price = parseInt(cartItem.dataset.price);
            const qty = parseInt(
                cartItem.querySelector('.qty-display').innerText
            );
            const total = price * qty;
            cartItem.querySelector('.item-total').innerText =
                formatRupiah(total);
            calculateCartSummary();
        }



        async function removeItem(cartId) {
            const confirmDelete = await Swal.fire({
                title: 'Delete Item?',
                text: 'Item will be deleted from cart',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'Cancel'
            });

            if (!confirmDelete.isConfirmed) {
                return;
            }
            try {
                const response = await fetch("{{ route('cart.remove') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({
                        id: cartId
                    })
                });

                const result = await response.json();
                if (result.success) {
                    document
                        .querySelector(`.cart-item[data-id="${cartId}"]`)
                        ?.remove();
                    calculateCartSummary();
                    updateCartBadge(result.cart_count);
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: result.message,
                        timer: 1200,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: result.message
                    });
                }
            } catch (error) {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong'
                });
            }
        }

        function calculateCartSummary() {
            let subtotal = 0;
            document.querySelectorAll('.cart-item').forEach(item => {
                const price = parseInt(item.dataset.price);
                const qty = parseInt(
                    item.querySelector('.qty-display').innerText
                );
                subtotal += (price * qty);
            });

            const tax = subtotal * 0.10;
            const total = subtotal + tax;

            document.getElementById('subtotal').innerText =
                formatRupiah(subtotal);

            document.getElementById('tax').innerText =
                formatRupiah(tax);

            document.getElementById('cart-total').innerText =
                formatRupiah(total);
        }

        document.addEventListener('DOMContentLoaded', function() {
            calculateCartSummary();
        });
    </script>
@endsection
