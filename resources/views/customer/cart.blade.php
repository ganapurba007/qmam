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
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4 rounded-lg cart-item" data-price="25000">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <!-- Image -->
                                <div class="col-md-2 col-4 text-center mb-3 mb-md-0">
                                    <img src="{{ asset('template/fe/images/f1.png') }}" alt="Special Fried Rice"
                                        class="img-fluid" style="max-height:80px;">
                                </div>
                                <!-- Product -->
                                <div class="col-md-4 col-8 mb-3 mb-md-0">
                                    <h5 class="font-weight-bold mb-1">
                                        Special Fried Rice
                                    </h5>
                                    <small class="text-muted item-price">
                                        Rp 25.000
                                    </small>
                                </div>
                                <!-- Qty -->
                                <div class="col-md-3 col-6 mb-3 mb-md-0">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <button type="button" class="btn btn-warning btn-sm rounded-circle shadow-sm"
                                            style="width:38px;height:38px;" onclick="decreaseQty(this)">
                                            <strong>-</strong>
                                        </button>
                                        <span class="mx-3 font-weight-bold qty-display"
                                            style="font-size:1.1rem;min-width:25px;text-align:center;">
                                            2
                                        </span>
                                        <button type="button" class="btn btn-warning btn-sm rounded-circle shadow-sm"
                                            style="width:38px;height:38px;" onclick="increaseQty(this)">
                                            <strong>+</strong>
                                        </button>
                                    </div>
                                </div>

                                <!-- Total -->
                                <div class="col-md-2 col-4 text-center text-md-right">
                                    <strong class="item-total">
                                        Rp 50.000
                                    </strong>
                                </div>

                                <!-- Remove -->
                                <div class="col-md-1 col-2 text-right">
                                    <button type="button" class="btn btn-outline-danger rounded-circle"
                                        onclick="removeItem(this)" title="Remove Item" style="width:40px;height:40px;">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow rounded-lg">
                        <div class="card-body p-4">
                            <h4 class="font-weight-bold mb-4">
                                Order Summary
                            </h4>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">
                                    Subtotal
                                </span>
                                <strong>
                                    Rp 80.000
                                </strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">
                                    Tax (10%)
                                </span>
                                <strong>
                                    Rp 8.000
                                </strong>
                            </div>
                            <hr>

                            <div class="d-flex justify-content-between mb-4">
                                <span class="font-weight-bold">
                                    Total
                                </span>
                                <span class="h5 text-warning font-weight-bold mb-0">
                                    Rp 88.000
                                </span>
                            </div>

                            <button class="btn btn-warning btn-lg btn-block font-weight-bold">
                                Proceed to Payment
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function formatRupiah(number) {
            return 'Rp ' + number.toLocaleString('id-ID');
        }

        function updateItemTotal(cartItem) {

            let price = parseInt(cartItem.dataset.price);

            let qty = parseInt(
                cartItem.querySelector('.qty-display').innerText
            );

            let total = price * qty;

            cartItem.querySelector('.item-total').innerText =
                formatRupiah(total);
        }

        function increaseQty(button) {

            let qtyDisplay =
                button.parentElement.querySelector('.qty-display');

            let qty = parseInt(qtyDisplay.innerText);

            qtyDisplay.innerText = qty + 1;

            let cartItem = button.closest('.cart-item');

            updateItemTotal(cartItem);
        }

        function decreaseQty(button) {

            let qtyDisplay =
                button.parentElement.querySelector('.qty-display');

            let qty = parseInt(qtyDisplay.innerText);

            let cartItem = button.closest('.cart-item');

            if (qty <= 1) {

                if (confirm('Are you sure you want to remove this item from the cart?')) {

                    cartItem.remove();
                }

                return;
            }

            qtyDisplay.innerText = qty - 1;

            updateItemTotal(cartItem);
        }

        function removeItem(button) {

            if (confirm('Are you sure you want to remove this item from the cart?')) {

                let cartItem = button.closest('.cart-item');

                cartItem.remove();
            }
        }
    </script>



@endsection
