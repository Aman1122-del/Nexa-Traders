
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Home - Nexa Traders</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="" name="keywords" />
    <meta content="" name="description" />

    <!-- Favicon -->
    <link href="img/logo.png" rel="icon" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Lora:wght@600;700&display=swap"
        rel="stylesheet" />

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet" />
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet" />
</head>

<body>
   @include('hadder')

    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/slider1.png" alt="Image" />
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-start">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/banner-3.png" alt="Image" />
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-start">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/slider.jpg" alt="Image" />
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-start">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="about-img position-relative overflow-hidden p-5 pe-0">
                        <img class="img-fluid w-100" src="img/img-2.png" />
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <h1 class="display-5 mb-4">Fair & Transparent Pricing</h1>
                    <p class="mb-4">
                        Know exactly what you're paying for! We believe in complete
                        honesty about how we price our premium organic produce.
                    </p>
                    <p>
                        <i class="fa fa-check text-primary me-3"></i>
                        <span class="fw-bold">No hidden markups –</span>
                        See every cost component
                    </p>
                    <p>
                        <i class="fa fa-check text-primary me-3"></i>
                        <span class="fw-bold">Farm-to-table traceability –</span>
                        Know which farm grew your food
                    </p>
                    <p>
                        <i class="fa fa-check text-primary me-3"></i>
                        <span class="fw-bold">Price-match guarantee –</span>
                        Find it cheaper? We'll match it!
                    </p>
                    <p>
                        <i class="fa fa-check text-primary me-3"></i>
                        <span class="fw-bold">Seasonal discounts</span>
                        Prices drop when harvests are abundant
                    </p>

                    <a class="btn btn-primary rounded-pill py-3 px-5 mt-3" href="about.html#transparancy-details">Read
                        More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Feature Start -->
    <div class="container-fluid bg-light bg-icon my-5 py-6">
        <div class="container">
            <div class="section-header text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s"
                style="max-width: 500px">
                <h1 class="display-5 mb-3">Our Features</h1>
                <p>
                    Fair prices, loyal rewards, and doorstep delivery — Nexa Traders
                    brings you fresh produce with full honesty and zero hassle.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="bg-white text-center h-100 p-4 p-xl-5">
                        <img class="img-fluid1 mb-4" src="img/transparancy logo.png" alt="" />
                        <h4 class="mb-3">Price Transparancy</h4>
                        <p class="mb-4">
                            We believe in honest pricing with no hidden costs. Our customers can always trust that the
                            prices they see are the prices they pay.
                        </p>
                        <a class="btn btn-outline-primary border-2 py-2 px-4 rounded-pill"
                            href="/about#transparancy">Read More</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="bg-white text-center h-100 p-4 p-xl-5">
                        <img class="img-fluid1 mb-4" src="img/membership logo.png" alt="" />
                        <h4 class="mb-3">Membership Program</h4>
                        <p class="mb-4">
                           Sign Up and Join our exclusive membership program to enjoy special benefits and priority customer support.
                        </p>
                        <a class="btn btn-outline-primary border-2 py-2 px-4 rounded-pill"
                            href="/about#membership">Read More</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="bg-white text-center h-100 p-4 p-xl-5">
                        <img class="img-fluid1 mb-4" src="img/home icon.png" alt="" />
                        <h4 class="mb-3">Home Delivery</h4>
                        <p class="mb-4">
                            Experience the convenience of fast and reliable home delivery. Whether you’re at work or
                            relaxing at home
                        </p>
                        <a class="btn btn-outline-primary border-2 py-2 px-4 rounded-pill"
                            href="/about#delivery">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Feature End -->

    <!-- Product Start -->
   <div class="container-xxl py-5">
  <div class="container">
    <div class="section-header text-center mx-auto mb-5" style="max-width: 500px">
      <h1 class="display-5 mb-3">Top Sellings</h1>
    </div>
    <div class="tab-content">
      <div id="tab-1" class="tab-pane fade show p-0 active">
        <div class="row g-4">
          @foreach($topProducts as $product)
          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="product-item">
              <div class="position-relative bg-light overflow-hidden">
                <img class="img-fluid w-100" src="{{ asset($product->main_image_path) }}" alt="{{ $product->name }}">
              </div>
              <div class="text-center p-4">
                <a class="d-block h5 mb-2" href="">{{ $product->name }}</a>
                <span class="text-primary me-1">RS {{ number_format($product->price, 2) }}</span>
              </div>
              <div class="d-flex border-top">
                <small class="w-100 text-center py-2">
                  <a class="text-body" href="{{ route('product.show', $product->id)}}">
                    <i class="fa fa-eye text-primary me-2"></i>View detail
                  </a>
                </small>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>


    <!-- Firm Visit Start -->
    <div class="container-fluid bg-primary bg-icon mt-5 py-6">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-md-7 wow fadeIn" data-wow-delay="0.1s">
                    <h1 class="display-5 text-white mb-3">
                        Visit Our Offline Locations
                    </h1>
                    <p class="text-white mb-0">
                        Discover the same great service and quality in person at our offline locations. Whether you're
                        looking to browse our full range of products or speak with our friendly staff, our stores offer
                        a personalized shopping experience you can trust. Come in today and enjoy hands-on assistance,
                        exclusive in-store deals, and a welcoming atmosphere.
                    </p>
                    <ul>
                        <h3 style="color:white">Our Locations:</h3>
                        <li style="color:white">Khanna Pul Garden Town Street # 13</li>
                        <li style="color:white">Satra Meel Near  Kripa Road</li>
                        <li style="color:white">Sultana Foundation , Farash Town Street#15</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Firm Visit End -->
     <!-- Customer Support Start -->
      <section>
        <section class="faq-section" id="support">
    <div class="faq-container">
      <h2 class="faq-title">Customer Support – FAQs</h2>

      <div class="faq-item">
        <div class="faq-question">
          How can I track my kitchen essentials order?
          <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
          You will receive a tracking link via SMS and email once your order is confirmed. You can also track it from your order history on our site.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          What if I receive a damaged or incorrect item?
          <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
          If any item is damaged or incorrect, please contact our support From Contact Us page of You can Also contact in our Whatsapp : 03425498284 within 24 hours. Share photos if possible—we’ll replace it quickly.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          Do you offer same-day delivery for groceries?
          <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
          Same-day delivery is available in select cities. Just place your order before 1 PM, and we’ll ensure it reaches your kitchen on time.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          Can I cancel or change my order after placing it?
          <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
          Orders can be modified or canceled within the first 30 minutes of placing them. After that, they may already be in dispatch.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          Are the items like sugar, flour, and pulses fresh?
          <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
          Yes, all products are packed fresh before shipping. We source high-quality grains, pulses, and essentials to ensure your satisfaction.
        </div>
      </div>
    </div>
  </section>

      </section>
     <!-- Customer Support End -->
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
    <script>
        var myCarousel = document.querySelector('#header-carousel');
        var carousel = new bootstrap.Carousel(myCarousel, {
            interval: 3000,
            ride: 'carousel'
        });
    </script>
    </script>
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
         const faqItems = document.querySelectorAll(".faq-item");

    faqItems.forEach(item => {
      item.addEventListener("click", () => {
        item.classList.toggle("active");
      });
    });
    </script>
</body>

</html>
