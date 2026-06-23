@extends('layout.master')

@section('title', 'E-Commerce')


@section('content')

<!--main area-->
<main class="main">
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ route('home.index') }}" rel="nofollow">Home</a>
                <span></span> Shop
                <span></span> Your Cart
            </div>
        </div>
    </div>
    <section class="mt-20">

        <div class="container">

            <div class="row">
                <div class="row mb-50">
                    @if (isset($cart_info) && count($cart_info)> 0)
                    <div class="col-lg-8 col-md-12">
                        <div class="table-responsive">


                            <table class="table shopping-summery text-center clean pharma-cart-table">
                                <thead>
                                    <tr class="main-heading">
                                        <th scope="col">Image</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Unit Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Subtotal</th>
                                        <th scope="col">Remove</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    @foreach ($cart_info as $cartKey => $cart)
                                    @php
                                        $cartUnit  = $cart['unit'] ?? 'piece';
                                        $cartPrice = $cart['price'] ?? 0;
                                        $cartQty   = $cart['quantity'] ?? 1;
                                        $lineTotal = $cartPrice * $cartQty;
                                    @endphp
                                    <tr>
                                        <td class="image product-thumbnail">
                                            @php $hasImg = false; @endphp
                                            @foreach ($cart['product']['media'] as $media)
                                                @if ($media['position'] == 1)
                                                    @php $hasImg = true; @endphp
                                                    <img src="{{ asset($media['file_path'].$media['image_name']) }}"
                                                         alt="{{ $media['image_name'] }}">
                                                @endif
                                            @endforeach
                                            @if(!$hasImg)
                                                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Crect width='80' height='80' fill='%23E7F3EE'/%3E%3Crect x='32' y='18' width='16' height='44' rx='4' fill='%231F8A70' opacity='.3'/%3E%3Crect x='18' y='32' width='44' height='16' rx='4' fill='%231F8A70' opacity='.3'/%3E%3C/svg%3E"
                                                     alt="No image">
                                            @endif
                                        </td>
                                        <td class="product-des product-name" style="text-align:left;">
                                            <h5 class="product-name mb-0">{{ $cart['product']['name'] }}</h5>
                                            <small style="color:#888;">
                                                {{ $cartUnit === 'package' ? 'Package ('.$cart['pieces_per_unit'].' pcs)' : 'Per piece' }}
                                            </small>
                                        </td>
                                        <td class="price" data-title="Unit Price" style="font-weight:bold;">
                                            ৳{{ number_format($cartPrice, 2) }}
                                        </td>
                                        <td class="action" data-title="Qty">
                                            <div style="display:flex;align-items:center;justify-content:center;gap:4px;">
                                                <button type="button" class="cart-qty-down"
                                                    data-key="{{ $cartKey }}"
                                                    style="background:none;border:1px solid #ddd;border-radius:4px;width:26px;height:26px;cursor:pointer;font-size:16px;line-height:1;">−</button>
                                                <input type="number" class="cart-qty-val"
                                                    data-key="{{ $cartKey }}"
                                                    value="{{ $cartQty }}" min="1"
                                                    style="width:42px;text-align:center;border:1px solid #ddd;border-radius:4px;height:26px;font-weight:700;">
                                                <button type="button" class="cart-qty-up"
                                                    data-key="{{ $cartKey }}"
                                                    style="background:none;border:1px solid #ddd;border-radius:4px;width:26px;height:26px;cursor:pointer;font-size:16px;line-height:1;">+</button>
                                            </div>
                                        </td>
                                        <td class="text-right" data-title="Subtotal" style="font-weight:bold;">
                                            ৳{{ number_format($lineTotal, 2) }}
                                        </td>
                                        <td class="action" data-title="Remove">
                                            <a href="#" class="text-muted remove-cart-item"
                                                data-key="{{ $cartKey }}">
                                                <i class="fi-rs-trash" style="color:red;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach



                                </tbody>
                            </table>
                        </div>
                        <div class="cart-action text-end">
                            <a class="btn  mr-10 mb-sm-15" style=" border: 1px solid red !important;
                                background-color: red !important;" data-bs-toggle="modal" id="delete_pop_modal"
                                data-bs-target="#delete_modal"><i class="fi-rs-trash mr-10"></i>
                                Clear Cart
                            </a>
                            <a class="btn " href="{{ route('home.index') }}"><i
                                    class="fi-rs-shopping-bag mr-10"></i>Continue Shopping</a>
                        </div>


                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="pharma-cart-summary-box cart-totals">
                            <div class="heading_s1 mb-3">
                                <h4>Cart Totals</h4>
                            </div>
                            <div class="table-responsive">
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td class="cart_total_label">Cart Subtotal</td>
                                            <td class="cart_total_amount"><span class="font-lg fw-900 text-brand">
                                                    ৳{{ number_format($subTotal,2) }}




                                                </span></td>
                                        </tr>
                                        <tr>
                                            <td class="cart_total_label">Shipping</td>
                                            <td class="cart_total_amount"> <i class="ti-gift mr-5"></i> Free
                                                Shipping</td>
                                        </tr>
                                        <tr>
                                            <td class="cart_total_label">Total</td>
                                            <td class="cart_total_amount"><strong><span
                                                        class="font-xl fw-900 text-brand">৳{{ number_format($subTotal,2)
                                                        }}</span></strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            {{-- <div class="mb-30 mt-50">
                                <div class="heading_s1 mb-3">
                                    <h4>Apply Coupon</h4>
                                </div>
                                <div class="total-amount">
                                    <div class="left">
                                        <div class="coupon">
                                            <form action="#" target="_blank">
                                                <div class="form-row row justify-content-center">
                                                    <div class="form-group col-lg-6">
                                                        <input class="font-medium" name="Coupon"
                                                            placeholder="Enter Your Coupon">
                                                    </div>
                                                    <div class="form-group col-lg-6">
                                                        <button class="btn  btn-sm"><i
                                                                class="fi-rs-label mr-10"></i>Apply</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                            @if (isset($cart_info) && count($cart_info)> 0)
                            <a href="{{ route('Product_Checkout') }}" class="btn "> <i class="fi-rs-box-alt mr-10"></i>
                                Proceed To
                                CheckOut</a>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="mt-100" style="font-size: 30px;
                                        text-align: center;
                                        color: #f15412;
                                        font-weight: bold;">
                        Your cart is empty!
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </section>


    {{-- New Arrival Product --}}
    <section class="section-padding">
        <div class="container wow fadeIn animated">
            <h3 class="section-title style-1 mb-20"><span>New</span> Arrivals</h3>
            <div class="carausel-6-columns-cover position-relative">
                <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-2-arrows">
                </div>
                <div class="carausel-6-columns carausel-arrow-center" id="carausel-6-columns-2">

                    @foreach ( $newProducts as $prod)
                    <div class="product-cart-wrap small hover-up">
                        <div class="product-img-action-wrap">
                            <div class="product-img product-img-zoom">
                                <a href="{{ route('Product_Details', ['product_name' => $prod['name'],'category_name' => $prod['category']['name'],'auth_expired_key'=>'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                                        'category_id' => $prod['category']['id'],'product_id'=>$prod['id'] ]) }}">
                                    @foreach ($prod['media'] as $media)
                                    @if ($media['position'] == 1)
                                    <img class="default-img"
                                        src="{{ asset( $media['file_path']. $media['image_name'])}}" alt={{
                                        $media['image_name'] }}>
                                    @else

                                    <img class="hover-img" src="{{ asset( $media['file_path']. $media['image_name'])}}"
                                        alt={{ $media['image_name'] }}>
                                    @endif

                                    @endforeach
                                </a>
                            </div>

                            <div class="product-badges product-badges-position product-badges-mrg">
                                <span class="hot">New</span>
                            </div>
                        </div>
                        <div class="product-content-wrap">
                            <h2><a href="{{ route('Product_Details', ['product_name' => $prod['name'],'category_name' => $prod['category']['name'],'auth_expired_key'=>'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                                        'category_id' => $prod['category']['id'],'product_id'=>$prod['id'] ]) }}">{{ $prod['name'] }}</a></h2>
                            <div class="rating-result" title="90%">
                                <span>
                                </span>
                            </div>
                            <div class="product-price">
                                <span>৳{{ $prod['sale_price'] }} </span>
                                <span class="old-price">৳{{ $prod['regular_price'] }}</span>
                            </div>
                        </div>
                    </div>
                    <!--End product-cart-wrap-2-->
                    @endforeach


                </div>
            </div>
        </div>
    </section>

    {{--
    /**
    * Clear Cart Modal
    *
    * @param mixed $request
    * @return void
    */
    --}}


    <div id="delete_modal" class="modal fade delete-modal" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img src={{asset('assets/uploads/delete-circle.png')}} alt="" width="150">
                    <h3 style="padding:25px 0px">Are you sure want to delete?</h3>
                    <input type="hidden" class="form-control" name="idkl" id="idkl" value="">
                    <div class="m-t-20">
                        <a href="#" class="btn btn-white" data-bs-dismiss="modal" style="color: #f15412 !important;
    background: white !important;">Close

                        </a>
                        <button type="submit" class="btn btn-danger" id="delete_button">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<!--main area-->


@endsection


@section('custom_script')
<script>
    $(document).ready(function() {


        $(document).on("click", "#delete_button", function () {
            $.ajax({
                url: "/product-cart/remove/all",
                type: "get",
                // dataType: "json",
                success: function(res) {
                    if (res.status == 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: res.message,
                            showConfirmButton: true,
                        }).then(() => {
                            // This executes after the alert closes or the alert timer finishes
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: res.message,
                            showConfirmButton: true,
                            }).then(() => {
                            // This executes after the alert closes or the alert timer finishes
                            location.reload();
                        });
                    }
                }
            })
        });




        // Remove single item (uses cart key, e.g. "5-piece")
        $(document).on('click', '.remove-cart-item', function (e) {
            e.preventDefault();
            var key = $(this).data('key');
            $.ajax({
                url: "/product-cart/remove/single/" + key,
                type: "get",
                success: function (res) {
                    if (res.status === 'success') {
                        Swal.fire({ icon: 'success', title: res.message, showConfirmButton: true })
                            .then(() => location.reload());
                    } else {
                        Swal.fire({ icon: 'error', title: res.message, showConfirmButton: true })
                            .then(() => location.reload());
                    }
                }
            });
        });

        // Qty stepper — +/− buttons update the input and fire the AJAX update
        function cartUpdateQty(key, quantity) {
            $.ajax({
                url: "/product-cart/update/single/" + key + "/quantity/" + quantity,
                type: "get",
                success: function (res) {
                    if (res.status === 'success') {
                        location.reload();
                    } else {
                        Swal.fire({ icon: 'error', title: res.message, showConfirmButton: true })
                            .then(() => location.reload());
                    }
                }
            });
        }

        $(document).on('click', '.cart-qty-up', function () {
            var key   = $(this).data('key');
            var input = $('.cart-qty-val[data-key="' + key + '"]');
            var newQty = parseInt(input.val()) + 1;
            input.val(newQty);
            cartUpdateQty(key, newQty);
        });

        $(document).on('click', '.cart-qty-down', function () {
            var key   = $(this).data('key');
            var input = $('.cart-qty-val[data-key="' + key + '"]');
            var newQty = Math.max(1, parseInt(input.val()) - 1);
            input.val(newQty);
            cartUpdateQty(key, newQty);
        });

        $(document).on('change', '.cart-qty-val', function () {
            var key   = $(this).data('key');
            var newQty = Math.max(1, parseInt($(this).val()) || 1);
            $(this).val(newQty);
            cartUpdateQty(key, newQty);
        });


        // $('.btn-update').on('click', function() {
        //     let button = $(this);
        //     let id = button.closest('.cart-item-controls').data('id');
        //     let changeValue = button.data('change');

        //     $.ajax({
        //         url: `/cart/update-quantity/${id}`,
        //         method: "PATCH",
        //         data: {
        //             _token: '{{ csrf_token() }}',
        //             change: changeValue
        //         },
        //         success: function(response) {
        //             if(response.status === 'success') {
        //                 // Option 1: Refresh to update all totals
        //                 location.reload();

        //                 // Option 2: Manually update the DOM for a smoother feel
        //                 // button.siblings('.qty-display').text(response.newQty);
        //             }
        //         }
        //     });
        // });
    })
</script>
@endsection
