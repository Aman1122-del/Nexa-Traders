<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Single product - Nexa Traders</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="" name="keywords" />
    <meta content="" name="description" />

    <!-- Favicon -->
    <link href="{{ asset('img/favicon.ico') }}" rel="icon" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Lora:wght@600;700&display=swap"
        rel="stylesheet" />


    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/main2.css') }}" rel="stylesheet" />


<body>


    <!-- Navbar Start -->
    @include('hadder')
    <!-- Navbar End -->

    <!-- Page Header Start -->
    <div class="container-fluid page-header5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <h1 class="display-3 mb-3 animated slideInDown">Single Product</h1>
            <nav aria-label="breadcrumb animated slideInDown"></nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Body Start -->
    <div class="product_image_area">
        <div class="container">
            <div class="row s_product_inner">
                <div class="col-lg-6">
                    <div class="s_Product_carousel">
                        <div class="single-prd-item">
                            <img class="img-fluid" src="{{ asset($product->main_image_path) }}"
                                alt="{{ $product->name }}" />

                        </div>
                    </div>
                </div>

                <div class="col-lg-5 offset-lg-1" style="margin-left: 5% !important;">
                    <div class="s_product_text">
                        <h3>{{ $product->name }}</h3>
                        <h2>RS {{ $product->price }}</h2>
                        <ul class="list">
                            <li><a class="active" href="#"><span>Category</span> :
                                    {{ $product->category_name }}</a></li>
                            <li><a href="#"><span>Availability</span> : In Stock</a></li>
                        </ul>
                        <p>
                            {{ $product->description }}
                        </p>

                        <!-- Quantity Dropdown -->

                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="quantity_dropdown mb-3">
                                <label for="quantity">Quantity:</label>
                                <select id="quantity" name="quantity" style="margin-left: 10px; padding: 5px;">
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                </select>
                            </div>

                            <!-- Important Note -->
                            <div class="important_note mb-4" style="color: red; font-weight: bold;">
                                Important: Please check the quantity before adding to cart!
                            </div>

                            <!-- Transparency Heading -->
                            <h5 style="font-weight: bold; margin-bottom: 15px;">Transparency Details</h5>

                            <!-- Responsive Row for Transparency + Bill History -->
                            <div class="row">
                                <!-- Bill History Slider -->
                                <div class="col-md-6 mb-3">
                                    <div class="bill_history_slider">
                                        <h6>Bill History</h6>
                                        <!-- Bootstrap Carousel -->
                                        <div id="billHistoryCarousel" class="carousel slide" data-bs-ride="carousel">
                                            @php
                                                $billImages = [
                                                    $product->bill_image_1_path,
                                                    $product->bill_image_2_path,
                                                    $product->bill_image_3_path,
                                                ];
                                            @endphp

                                            <div style="height: 288px !important;" class="carousel-inner">
                                                @foreach ($billImages as $index => $billImage)
                                                    @if ($billImage)
                                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                            <img src="{{ asset($billImage) }}" class="d-block w-100"
                                                                alt="Bill {{ $index + 1 }}">
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>

                                            <button class="carousel-control-prev" type="button"
                                                data-bs-target="#billHistoryCarousel" data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">Previous</span>
                                            </button>
                                            <button class="carousel-control-next" type="button"
                                                data-bs-target="#billHistoryCarousel" data-bs-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">Next</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Transparency Details -->
                                <div class="col-md-6">

                                    <h5 style="font-weight: bold; margin-bottom: 10px; font-size: 16px;">Pricing Details
                                    </h5>
                                    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                                        <thead>
                                            <tr style="background-color: #f9f9f9;">
                                                <th style="border: 1px solid #ddd; padding: 4px 6px; text-align: left;">
                                                    Description</th>
                                                <th
                                                    style="border: 1px solid #ddd; padding: 4px 6px; text-align: right;">
                                                    Amount (RS)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="border: 1px solid #ddd; padding: 4px 6px;">Provider Price
                                                </td>
                                                <td
                                                    style="border: 1px solid #ddd; padding: 4px 6px; text-align: right;">
                                                    {{ $product->provider_price }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border: 1px solid #ddd; padding: 4px 6px;">Gov Tax</td>
                                                <td
                                                    style="border: 1px solid #ddd; padding: 4px 6px; text-align: right;">
                                                    {{ $product->gov_tax }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border: 1px solid #ddd; padding: 4px 6px;">Cost to Get</td>
                                                <td
                                                    style="border: 1px solid #ddd; padding: 4px 6px; text-align: right;">
                                                    {{ $product->cost_to_get }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border: 1px solid #ddd; padding: 4px 6px;">Our Profit</td>
                                                <td
                                                    style="border: 1px solid #ddd; padding: 4px 6px; text-align: right;">
                                                    {{ $product->our_profit }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border: 1px solid #ddd; padding: 4px 6px;">Other Charges
                                                </td>
                                                <td
                                                    style="border: 1px solid #ddd; padding: 4px 6px; text-align: right;">
                                                    {{ $product->other_charges }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>


                                </div>
                            </div>


                          <div class="cart-btn-singlepage"><button type="submit" class="btn btn-primary">Add to Cart</button></div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
    <h4>Customer Feedback</h4>

    {{-- Feedback List --}}
    @foreach($product->feedbacks()->latest()->get() as $fb)
        <div class="border p-2 mb-2">
            <strong>User ID::{{ $fb->user_id }}</strong> <small class="text-muted"> Commented on :: {{ $fb->created_at->format('d M Y') }}</small>
            <p class="mb-0">{{ $fb->feedback }}</p>
        </div>
    @endforeach

    {{-- Feedback Form --}}
    @auth
       <form action="{{ route('feedback.store', ['id' => $product->id]) }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="feedback_text" class="form-label">Your Feedback</label>
       <textarea name="feedback_text" class="form-control" rows="3" required></textarea>

    </div>
    <button type="submit" class="btn btn-primary">Submit Feedback</button>
</form>

    @else
        <p class="text-muted">You must be <a href="/login">logged in</a> to give feedback.</p>
    @endauth
</div>

    <!-- Body End -->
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

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    <script>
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
