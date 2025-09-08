<!DOCTYPE html>
<html lang="en">

<head>
    <title>Shopping Cart - Nexa Traders</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="stylesheet" href="css/animate.css" />
    <link rel="stylesheet" href="css/owl.carousel.min.css" />
    <link rel="stylesheet" href="css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="css/magnific-popup.css" />
    <link rel="stylesheet" href="css/aos.css" />
    <link rel="stylesheet" href="css/ionicons.min.css" />
    <link rel="stylesheet" href="css/bootstrap-datepicker.css" />
    <link rel="stylesheet" href="css/jquery.timepicker.css" />
    <link rel="stylesheet" href="css/flaticon.css" />
    <link rel="stylesheet" href="css/icomoon.css" />
    <link rel="stylesheet" href="css/style2.css" />
    <link rel="stylesheet" href="css/style.css" />

    <link href="img/favicon.ico" rel="icon" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Lora:wght@600;700&display=swap"
        rel="stylesheet" />

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet" />
</head>
{{-- <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status"></div>
    </div> --}}
<!-- Spinner End -->

<body @include('hadder') <div class="container-fluid page-header3 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="display-3 mb-3 animated slideInDown">Shopping Cart</h1>
        <nav aria-label="breadcrumb animated slideInDown"></nav>
    </div>
    </div>
    <!-- Page Header End -->
    <section class="ftco-section ftco-cart">
        <div class="container">
            <div class="row">
                <div class="col-md-12 ftco-animate">
                    <div class="cart-list">
                        <table class="table">
                            <thead class="thead-primary">
                                <tr class="text-center">
                                    <th>&nbsp;</th>
                                    <th>&nbsp;</th>
                                    <th>Product name</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $grandTotal = 0; @endphp
                                @foreach ($cart as $id => $item)
                                    @php
                                        $itemTotal = $item['price'] * $item['quantity'];
                                        $grandTotal += $itemTotal;
                                    @endphp
                                    <tr class="text-center">
                                        <td class="product-remove">
                                            <!-- Remove Button -->
                                            <form action="{{ route('cart.remove', $id) }}" method="POST"
                                                style="display: inline;">
                                                @csrf
                                                <button style="border: none !important;" type="submit" class="btn btn-link p-0 m-0" title="Remove"
                                                    style="color: red;">
                                                    <i style="font-size: 22px; padding: 11px !important;" class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>

                                        </td>

                                        <td class="image-prod">
                                            <div class="img"
                                                style="background-image: url('{{ asset($item['image']) }}')"></div>
                                        </td>

                                        <td class="product-name">
                                            <h3>{{ $item['name'] }}</h3>
                                        </td>

                                        <td class="price">RS {{ number_format($item['price'], 2) }}</td>

                                        <td class="quantity">
                                            <!-- Update Quantity Form -->
                                            <form action="{{ route('cart.update', $id) }}" method="POST"
                                                class="d-flex justify-content-center">
                                                @csrf
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                                    min="1"
                                                    class="form-control form-control-sm w-50 text-center">
                                                <button style="padding: 11px;border-radius: 4px;" type="submit" class="btn btn-primary btn-sm ms-2"
                                                    title="Update">
                                                    Update
                                                </button>
                                            </form>
                                        </td>

                                        <td class="total">RS {{ number_format($itemTotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>


                        </table>
                    </div>
                </div>
            </div>
            <div class="row justify-content-end">

                <div class="col-lg-6 mt-5 cart-wrap ftco-animate">
                    <div class="cart-total mb-3">
                        <h3>Cart Totals</h3>
                        <p class="d-flex">
                            <span>Subtotal</span>
                            <span>RS {{ number_format($grandTotal, 2) }}</span>
                        </p>
                        <p class="d-flex">
                            <span>Delivery</span>
                            <span>RS {{ number_format($deliveryCharge, 2) }}</span>
                        </p>
                        <p class="d-flex">
                            <span>Membership Discount ({{ $discountPercent }}%)</span>
                            <span>- RS {{ number_format($discountAmount, 2) }}</span>
                        </p>
                        <hr />
                        <p class="d-flex total-price">
                            <span>Total</span>
                            <span>RS {{ number_format($total, 2) }}</span>
                        </p>
                    </div>
                    <p style="
justify-self: end;">
                        <a href="/checkout" class="btn btn-primary py-3 px-4">Proceed to Checkout</a>
                    </p>


                </div>
            </div>
        </div>
    </section>
    <!-- Footer Start -->
    <div
      class="container-fluid bg-dark footer mt-5 pt-5 wow fadeIn"
      data-wow-delay="0.1s"
    >
      <div class="container py-5">
        <div class="row g-5">
          <div class="col-lg-4 col-md-6">
            <h1 class="fw-bold text-primary mb-4">
              NE<span class="text-secondary">XA</span>
            </h1>
            <p>
              We are committed to delivering quality products and exceptional
              service to our customers, both online and offline.
            </p>
            <div class="d-flex pt-2">
              <a
                class="btn btn-square btn-outline-light rounded-circle me-1"
                href=""
                ><i class="fab fa-twitter"></i
              ></a>
              <a
                class="btn btn-square btn-outline-light rounded-circle me-1"
                href=""
                ><i class="fab fa-facebook-f"></i
              ></a>
              <a
                class="btn btn-square btn-outline-light rounded-circle me-1"
                href=""
                ><i class="fab fa-youtube"></i
              ></a>
              <a
                class="btn btn-square btn-outline-light rounded-circle me-0"
                href=""
                ><i class="fab fa-linkedin-in"></i
              ></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <h4 class="text-light mb-4">Address</h4>
            <p>
              <i class="fa fa-map-marker-alt me-3"></i>Tramri chowk Tarlai, Islamabad,
              Pakistan
            </p>
            <p><i class="fa fa-phone-alt me-3"></i>+92 345 6789292</p>
            <p><i class="fa fa-envelope me-3"></i>mfarzanagul@gmail.com</p>
          </div>
          <div class="col-lg-4 col-md-6">
            <h4 class="text-light mb-4">Quick Links</h4>
            <a class="btn btn-link" href="/about">About Us</a>
            <a class="btn btn-link" href="/contact">Contact Us</a>
            <a class="btn btn-link" href="#support">Support</a>
          </div>
        </div>
      </div>
      <div class="container-fluid copyright">
        <div class="container">
          <div class="row text-center">
            <div
              class="col-md-6 text-center text-md-start mb-3 mb-md-0"
            >
              &copy; <a href="#">Nexa Traders</a>, All Right Reserved.
            </div>
            <div class="col-md-6 text-center text-md-end">
              <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Footer End -->
    <script></script>
    <!-- loader -->
    <script src="js2/jquery.min.js"></script>
    <script src="js2/jquery-migrate-3.0.1.min.js"></script>
    <script src="js2/jquery.waypoints.min.js"></script>
    <script src="js2/jquery.stellar.min.js"></script>
    <script src="js2/owl.carousel.min.js"></script>
    <script src="js2/aos.js"></script>
    <script src="js2/scrollax.min.js"></script>
    <script src="js2/google-map.js"></script>
    <script src="js2/main.js"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <script>
        $(document).ready(function() {
            var quantitiy = 0;
            $(".quantity-right-plus").click(function(e) {
                // Stop acting like a button
                e.preventDefault();
                // Get the field name
                var quantity = parseInt($("#quantity").val());
                // If is not undefined
                $("#quantity").val(quantity + 1);
                // Increment
            });
            $(".quantity-left-minus").click(function(e) {
                // Stop acting like a button
                e.preventDefault();
                // Get the field name
                var quantity = parseInt($("#quantity").val());

                // If is not undefined

                // Increment
                if (quantity > 0) {
                    $("#quantity").val(quantity - 1);
                }
            });
        });
        // Fixed Navbar
        $(window).scroll(function() {
            if ($(window).width() < 992) {
                if ($(this).scrollTop() > 45) {
                    $(".fixed-top").addClass("bg-white shadow");
                } else {
                    $(".fixed-top").removeClass("bg-white shadow");
                }
            } else {
                if ($(this).scrollTop() > 45) {
                    $(".fixed-top").addClass("bg-white shadow").css("top", -2);
                } else {
                    $(".fixed-top").removeClass("bg-white shadow").css("top", 0);
                }
            }
        });

        // Back to top button
        $(window).scroll(function() {
            if ($(this).scrollTop() > 300) {
                $(".back-to-top").fadeIn("slow");
            } else {
                $(".back-to-top").fadeOut("slow");
            }
        });
        $(".back-to-top").click(function() {
            $("html, body").animate({
                scrollTop: 0
            }, 1500, "easeInOutExpo");
            return false;
        });
    </script>
</body>

</html>
