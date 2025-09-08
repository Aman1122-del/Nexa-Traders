     <!-- Spinner Start -->


 <!-- Navbar Start -->
 <div class="container-fluid fixed-top px-0 wow fadeIn" data-wow-delay="0.1s">
     <div class="top-bar row gx-0 align-items-center d-none d-lg-flex">
     </div>

     <nav class="navbar navbar-expand-lg navbar-light py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
         <a href="/" class="navbar-brand ms-4 ms-lg-0">
             <img class="logo-img" src="img/logo.png" alt="">
         </a>
         <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
             <span class="navbar-toggler-icon"></span>
         </button>
         <div class="collapse navbar-collapse" id="navbarCollapse">
             <div class="navbar-nav ms-auto p-4 p-lg-0">
                 <a href="/" class="nav-item nav-link active">Home</a>
                 <a href="/about" class="nav-item nav-link">About Us</a>
                 <a href="/product" class="nav-item nav-link">Products</a>

                 @auth
                     <!-- User is logged in -->
                     <a href="/membership" class="nav-item nav-link">Membership</a>
                 @endauth

                 @guest
                     <!-- User is NOT logged in -->
                     <!-- Membership link hidden or you can show something else here -->
                 @endguest

                 <a href="/contact" class="nav-item nav-link">Contact Us</a>
             </div>

             <div class="d-none d-lg-flex ms-2">

                 @if (Auth::check())
                     {{-- Logged-in: Show dropdown menu on clicking user icon (no arrow) --}}
                     <div class="dropdown ms-3">
                         <a class="btn-sm-square bg-white rounded-circle" href="#" id="userDropdown"
                             data-bs-toggle="dropdown" aria-expanded="false">
                             <small class="fa fa-user text-body"></small>
                         </a>
                         <ul class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="userDropdown"
                             style="min-width: 120px;">
                             <li>
                                 <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                     @csrf
                                     <button type="submit" class="btn btn-danger w-100">
                                         <i class="fa fa-sign-out-alt me-1"></i> Logout
                                     </button>
                                 </form>
                             </li>
                         </ul>
                     </div>
                 @else
                     {{-- Not logged in: Link to login page --}}
                     <a class="btn-sm-square bg-white rounded-circle ms-3" href="/login">
                         <small class="fa fa-user text-body"></small>
                     </a>
                 @endif


                 <a class="btn-sm-square bg-white rounded-circle ms-3" href="/cart">
                     <small class="fa fa-shopping-bag text-body"></small>
                 </a>
                 <div style="margin-left:10px" class="nav-item">
    <a href="{{ route('products.search') }}" class="btn btn-outline-primary" title="Search Products">
        <i class="fas fa-search"></i>
    </a>
</div>

             </div>
         </div>
     </nav>
 </div>
 <!-- Navbar End -->
