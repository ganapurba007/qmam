@extends('customer.layouts.master')
@section('title', 'Menu')
@section('content')

    {{-- MENU --}}
    <section class="food_section layout_padding-top mt-5 mb-5">
        <div class="container">
            <div class="heading_container heading_center">
                <h2>
                    Our Menu
                </h2>
            </div>

            <ul class="filters_menu">
                <li class="active" data-filter="*">All</li>
                @foreach ($categories as $cat)
                    <li data-filter=".{{ Str::slug($cat->cat_name) }}">{{ $cat->cat_name }}</li>
                @endforeach
            </ul>

            <div class="filters-content">
                <div class="row grid">

                    @if (!empty($items) || $items == null)
                        @foreach ($items as $item)
                            <div class="col-sm-6 col-lg-4 mb-4 all {{ Str::slug($item->category->cat_name) }}">

                                <div class="box w-100 d-flex flex-column">
                                    <div class="img-box">
                                        <img src="{{ asset('img/items/' . $item->img) }}" alt="{{ $item->name }}"
                                            onerror="this.onerror=null; this.src='{{ asset('template/fe/images/f1.png') }}';">
                                    </div>

                                    <div class="detail-box d-flex flex-column flex-grow-1">
                                        <h5 class="font-weight-bold">
                                            {{ $item->name }}
                                        </h5>
                                        <p class="text-muted flex-grow-1">
                                            {{ \Illuminate\Support\Str::limit($item->description, 35) }}
                                        </p>
                                        <div class="options mt-auto d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0 font-weight-bold">
                                                Rp {{ number_format($item->price, 0, ',', '.') }}
                                            </h6>
                                            <a href="#" onclick="addToCart({{ $item->id }})">
                                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 456.029 456.029" width="20" height="20">
                                                    <g>
                                                        <path
                                                            d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" />
                                                    </g>

                                                    <g>
                                                        <path
                                                            d="M439.296,84.91H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4C457.728,97.71,450.56,86.958,439.296,84.91z" />
                                                    </g>

                                                    <g>
                                                        <path
                                                            d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" />
                                                    </g>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                No menu available.
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            {{-- <div class="btn-box">
                <a href="">
                    View More
                </a>
            </div> --}}
        </div>
    </section>
    {{-- END MENU --}}
@endsection
<script>
    async function addToCart(menuId) {
        try {
            const response = await fetch(
                "{{ route('cart.add') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({
                        id: menuId
                    })
                }
            );

            const result = await response.json();
            if (!result.success) {
                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text: result.message
                });
                return;
            }

            // update badge cart
            const cartCount =
                document.getElementById('cart-count');
            if (cartCount) {
                cartCount.innerText =
                    result.cart_count;

            }

            // update qty jika item sedang tampil di halaman cart
            const cartItem =
                document.querySelector(
                    `.cart-item[data-id="${result.item_id}"]`
                );

            if (cartItem) {
                const qtyDisplay =
                    cartItem.querySelector('.qty-display');
                if (qtyDisplay) {
                    qtyDisplay.innerText =
                        result.qty;
                    updateItemTotal(cartItem);
                    calculateCartSummary();
                }
            }

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: result.message,
                showConfirmButton: false,
                timer: 1200
            });

        } catch (error) {
            console.error(error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Something went wrong'
            });
        }
    }
</script>
