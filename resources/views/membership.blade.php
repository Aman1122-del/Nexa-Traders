<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Membership - Nexa Traders</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="" name="keywords" />
    <meta content="" name="description" />

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Lora:wght@600;700&display=swap"
      rel="stylesheet"
    />

    <!-- Icon Font Stylesheet -->
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css"
      rel="stylesheet"
    />

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet" />
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet" />
  </head>

  <body>
    <!-- Spinner Start -->
    <div
      id="spinner"
      class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center"
    >
      <div class="spinner-border text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
     @include('hadder')
    <!-- Navbar End -->

    <!-- Page Header Start -->
    <div
      class="container-fluid page-header4 mb-5 wow fadeIn"
      data-wow-delay="0.1s"
    >
      <div class="container">
        <h1 class="display-3 mb-3 animated slideInDown">Membership</h1>
        <nav aria-label="breadcrumb animated slideInDown"></nav>
      </div>
    </div>
    <!-- Page Header End -->

    <!-- BODy Start -->
    <div class="container my-5">
      <div class="text-center mb-5">
        <h1 class="fw-bold">Nexa Membership Program</h1>
        <p class="text-muted">
          Choose the plan that fits your lifestyle and enjoy exclusive benefits
        </p>
      </div>

      <!-- Benefits Section -->
      <div class="row text-center mb-5">
        <div class="col-md-3">
          <div class="p-3 border rounded shadow-sm">
            <i class="bi bi-percent fs-2 text-success"></i>
            <h5 class="mt-2">Exclusive Discounts</h5>
            <p class="text-muted small">Save more on every order as a member</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="p-3 border rounded shadow-sm">
            <i class="bi bi-clock-history fs-2 text-primary"></i>
            <h5 class="mt-2">Early Access</h5>
            <p class="text-muted small">
              Be the first to shop new arrivals & deals
            </p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="p-3 border rounded shadow-sm">
            <i class="bi bi-gift fs-2 text-warning"></i>
            <h5 class="mt-2">Loyalty Rewards</h5>
            <p class="text-muted small">
              Get rewarded for your continued purchases
            </p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="p-3 border rounded shadow-sm">
            <i class="bi bi-shield-check fs-2 text-danger"></i>
            <h5 class="mt-2">Priority Support</h5>
            <p class="text-muted small">
              Faster help from our support team and staff
            </p>
          </div>
        </div>
      </div>

      <!-- Plans Section -->
      <div class="text-center mb-4">
        <h2 class="fw-bold">Membership Tiers</h2>
      </div>

      <div class="row">
        <!-- Basic Plan -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm hover-grow">
            <div class="card-body text-center">
              <h4 class="card-title">Basic</h4>
              <h5 class="text-success">2000/2 Month</h5>
              <ul class="list-unstyled mt-3 mb-4 text-muted">
                <li>✓ View cost price</li>
                <li>✓ Basic discounts</li>
                <li>✕ Early access</li>
              </ul>
              <a href="/joinmembership?plan=basic" class="btn btn-outline-primary"
                >Subscribe</a
              >
            </div>
          </div>
        </div>

        <!-- Medium Plan -->
        <div class="col-md-4">
          <div class="card h-100 border-primary shadow hover-grow">
            <div class="card-body text-center">
              <h4 class="card-title">Medium</h4>
              <h5 class="text-primary">3500/2 month</h5>
              <ul class="list-unstyled mt-3 mb-4 text-muted">
                <li>✓ All Basic Features</li>
                <li>✓ 5% Discount</li>
                <li>✓ Early Access</li>
              </ul>
              <a  href="/joinmembership?plan=medium" class="btn btn-primary"
                >Subscribe</a
              >
            </div>
          </div>
        </div>

        <!-- Pro Plan -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm hover-grow">
            <div class="card-body text-center">
              <h4 class="card-title">Pro</h4>
              <h5 class="text-danger">$5000/2 month</h5>
              <ul class="list-unstyled mt-3 mb-4 text-muted">
                <li>✓ All Medium Features</li>
                <li>✓ 9% Discount</li>
                <li>✓ Personalized Offers</li>
              </ul>
              <a href="/joinmembership?plan=pro" class="btn btn-outline-danger"
                >Subscribe</a
              >
            </div>
          </div>
        </div>

@if(session('success'))
    <div class="alert alert-success">
        {!! session('success') !!}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
      </div>
    </div>

    <!-- BODy End -->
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
    <a
      href="#"
      class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"
      ><i class="bi bi-arrow-up"></i
    ></a>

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
      $(window).scroll(function () {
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
      $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
          $(".back-to-top").fadeIn("slow");
        } else {
          $(".back-to-top").fadeOut("slow");
        }
      });
      $(".back-to-top").click(function () {
        $("html, body").animate({ scrollTop: 0 }, 1500, "easeInOutExpo");
        return false;
      });
    </script>
  </body>
</html>
