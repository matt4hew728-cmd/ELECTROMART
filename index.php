<?php
include("config.php");
?>

    <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ELECTROMART</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="style.css">
  <style>
     .product-img { height:auto; height: 300px;object-fit: cover;  border-radius:.4rem; width:100%; }

    .card.product-card { cursor:default; }
    /* Prevent sideways scrolling */
    html, body {
      overflow-x: hidden;
    }

    /* Limit payment icons size */
    .footer-payment img {
      max-width: 60px;
      width: 100%;
      height: auto;
      object-fit: contain;
    }

    /* Newsletter text alignment */
    .bg-danger form input {
      min-width: 200px;
    }
    .bg-danger h3 {
      white-space: nowrap;
    }
    main .btn{
      background-color: rgb(207, 31, 31);
      color: aliceblue;
    }
  </style>
</head>
<body class="bg-light">

  <!-- Topbar -->
  <div class="d-flex bg-secondary bg-opacity-10 text-dark px-5 py-1 align-items-center">
    <p>WELCOME TO ELECTROMART ONLINE SHOPPING STORE</p>
    <div class="d-flex ms-auto">
      <div class="text-dark">
        <a class="text-dark text-decoration-none me-2" href="getcertificate.php">GET CERTIFICATE</a>
        <span class="vr fs-1 me-3"></span>
        <a class="text-dark text-decoration-none me-2" href="login.php">LOGIN</a>
        <span class="vr fs-1 me-3"></span>
        <a class="text-dark text-decoration-none" href="register.php">REGISTER</a>
      </div>
    </div>
  </div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand me-5 px-2" href="#"><img src="log2_REC.png" height="100" width="200" alt=""></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-auto gap-5">
          <li class="nav-item"><a class="nav-link active" href="index.php">HOME</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">ABOUT US</a></li>
          <li class="nav-item"><a class="nav-link" href="blog.php">BLOG</a></li>
          <li class="nav-item"><a class="nav-link" href="products.php">PRODUCTS</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-danger" href="#" role="button" data-bs-toggle="dropdown">
              <strong>MORE</strong>
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="rss.php">RSS SYNDICATION</a></li>
              <li><a class="dropdown-item" href="contact.php">CONTACT US</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="shipping.php">SHIPPING AND RETURNS</a></li>
              <div class="py-5 row px-5 bg-white border border-danger">
                <div class="col">
                  <h5>INFO</h5>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="contact.php">Contact us</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="about.php">About us</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="cart.php">My cart</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="checkout.php">Checkout</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="account.php">My account</a></p>
                </div>
                <div class="col">
                  <h5>POLICY</h5>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="return.php">Return policy</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="security.php">Security</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="career.php">Careers</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="sitemap.php">Sitemap</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="FAQs.php">FAQs</a></p>
                </div>
                <div class="col">
                  <h5>HELP</h5>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="termsandpolicy.php">Terms & policy</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="press.php">Press</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="careers.php">Careers</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="delivery.php">Delivery</a></p>
                  <p><span class="bi bi-arrow-right me-2"></span><a href="service.php">Service</a></p>
                </div>
              </div>
            </ul>
          </li>
          <li class="nav-item">
            <div>
              <a class="nav-link" href="#"><span class="vr fs-1 me-3"></span>FREE CALL US : <span class="bi bi-telephone-inbound-fill fs-4 text-danger">0735821970</span></a>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Header -->
  <div class="bg-danger d-flex align-items-center justify-content-between px-4 py-2 flex-wrap">
    <button class="btn btn-outline-light btn-sm ms-2 mt-2" id="darkModeToggle">Dark Mode</button>

    <!-- Search Bar -->
    <div class="flex-grow-1 mx-4" style="max-width: 600px;">
      <div class="input-group">
        <input type="search" id="search-input" class="form-control border-dark border-end-0 rounded-start-pill" placeholder="Search for electronics..." autocomplete="off">
        <button class="btn btn-dark rounded-end-pill border-start-0" type="button">
          <i class="bi bi-search"></i>
        </button>
      </div>
      <ul id="search-suggestions" class="dropdown-menu w-100" style="display: none;"></ul>
    </div>

    <div class="d-flex align-items-center gap-3">
      <!-- CART BUTTON -->
      <button class="btn btn-light rounded-pill p-1">
        <div class="position-relative">
          <a href="cart.php"><i class="bi bi-cart4 fs-4 px-3 text-dark"></i></a>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark cartCount">0</span>
        </div>
      </button>
      <ul class="dropdown-menu dropdown-menu-end p-2 mini-cart">
        <li class="text-center text-muted">Cart is empty</li>
      </ul>
    </div>
  </div>

<!-- end of navbar -->


<!-- hero -->

  <main>
 <div class="row g-4 mt-4 align-items-stretch px-4">

  <!-- MAIN HERO CAROUSEL -->
  <div class="col-lg-9">
    <div id="heroCarousel" class="carousel slide h-100" data-bs-ride="carousel">
      <div class="carousel-inner h-100">

        <!-- Slide 1 -->
        <div class="carousel-item active h-100">
          <div class="card h-100 border-0 shadow-lg">
            <div class="row g-0 h-100 flex-row-reverse">
              <!-- Image on RIGHT -->
              <div class="col-md-6">
                <img src="05.11.2025_21.57.00_REC.png" class="img-fluid h-100 w-100 object-fit-cover rounded-end" alt="Hero Image">
              </div>
              <!-- Text on LEFT -->
              <div class="col-md-6 d-flex flex-column justify-content-center ps-5 p-4">
                <h1 class="fw-bold mb-3">DISCOVER THE LATEST TECH</h1>
                <p class="text-muted mb-4">Shop top-quality electronics — from laptops and smartphones to audio and gaming gear. Don’t miss out on our latest deals!</p>
                <a href="#" class="btn btn-outline-danger btn-sm w-25 rounded-pill">SHOP NOW</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item h-100">
          <div class="card h-100 border-0 shadow-lg">
            <div class="row g-0 h-100 flex-row-reverse">
              <div class="col-md-6">
                <img src="k1.jpg" class="img-fluid h-100 w-100 object-fit-cover rounded-end" alt="Hero Image 2">
              </div>
              <div class="col-md-6 d-flex flex-column justify-content-center ps-5 p-4">
                <h1 class="fw-bold mb-3">UPGRADE YOUR SETUP</h1>
                <p class="text-muted mb-4">Find accessories and gear to boost productivity and entertainment.</p>
                <a href="#" class="btn btn-outline-primary btn-sm w-25 rounded-pill">EXPLORE</a>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>

      <!-- Indicators -->
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
      </div>
    </div>
  </div>

  <!-- ASIDE CARDS -->
  <div class="col-lg-3 d-flex flex-column gap-4">
    <!-- Card 1 -->
    <div class="card border-0 shadow-sm p-4 text-center">
      <div class="card-body">
        <h3 class="card-title">EXCLUSIVE <br> OFFER</h3>
        <p class="card-text text-muted">Buy 1 Get 1 Free</p>
        <a href="products.html" class="btn btn-outline-danger rounded-pill btn-sm">SHOP NOW</a>
      </div>
    </div>
    <!-- Card 2 -->
    <div class="card border-0 text-center p-4 justify-content-center align-items-center shadow-sm">
      <img src="logo_REC.png" class="img-fluid mt-3 rounded" width="50" alt="">
      <div class="card-body">
        <h1 class="card-title">SALE</h1>
        <h5 class="card-text text-muted">FLAT <span class="text-danger">50%</span> OFF <br> ON ANY PRODUCTS</h5>
      </div>
    </div>
  </div>

</div>

<div class="py-5 px-5 row">
    <!-- Free World Delivery -->
    <div class="d-flex col align-items-center gap-3">
      <i class="bi bi-truck fs-2 text-danger"></i>
      <div>
        <h6 class="mb-0 fw-bold">Free World Delivery</h6>
        <small class="text-muted">Orders Over $100</small>
      </div>
              <span class="vr ms-5 fs-1"></span>

    </div>
    <!-- Best Online Support -->
    <div class="d-flex col align-items-center gap-3">
      <i class="bi bi-headset fs-2 text-danger"></i>
      <div>
        <h6 class="mb-0 fw-bold">Best Online Support</h6>
        <small class="text-muted">Hours: 8am - 11pm</small>
      </div>
                    <span class="vr ms-5 fs-1"></span>

    </div>

    <!-- Win $100 To Shop -->
    <div class="d-flex col align-items-center gap-3">
      <i class="bi bi-gift fs-2 text-danger"></i>
      <div>
        <h6 class="mb-0 fw-bold">Win $100 To Shop</h6>
        <small class="text-muted">Join & Win $100</small>
      </div>
                    <span class="vr ms-5 fs-1"></span>

    </div>

    <!-- Money Back Guarantee -->
    <div class="d-flex col align-items-center gap-3">
      <i class="bi bi-cash-coin fs-2 text-danger"></i>
      <div>
        <h6 class="mb-0 fw-bold">Money Back Guarantee</h6>
        <small class="text-muted">Within 30 Days</small>
      </div>
    </div>

  </div>
</div>
   </div>
 

  <div class="px-4 py-5">
    <div class="row g-4">

      <!-- Sidebar -->
      <div class="col-md-3">
        <div class="border  bg-secondary bg-opacity-10 d-flex align-items-center p-3 ">
          <i class="bi bi-wallet2 fs-2 text-danger me-3"></i>
          <div>
            <h6 class="fw-bold mb-1">USE WALLET</h6>
            <small class="text-muted">Pay For Payments</small>
          </div>
        </div>

        <div class="border  bg-light  d-flex align-items-center p-3 ">
          <i class="bi bi-receipt fs-2 text-danger me-3"></i>
          <div>
            <h6 class="fw-bold mb-1">OUR DETAILS</h6>
            <small class="text-muted">Our Bank Account</small>
          </div>
        </div>

        <div class="border  bg-secondary bg-opacity-10 d-flex align-items-center p-3 ">
          <i class="bi bi-bag fs-2 text-danger me-3"></i>
          <div>
            <h6 class="fw-bold mb-1">ONLINE SHOPPING</h6>
            <small class="text-muted">Free Hemming</small>
          </div>
        </div>

        <div class="border rounded bg-light d-flex align-items-center p-3 ">
          <i class="bi bi-truck fs-2 text-danger me-3"></i>
          <div>
            <h6 class="fw-bold mb-1">FREE DELIVERY</h6>
            <small class="text-muted">Order About $50</small>
          </div>
        </div>

        <div class="border  bg-secondary bg-opacity-10 d-flex align-items-center p-3">
          <i class="bi bi-lock fs-2 text-danger me-3"></i>
          <div>
            <h6 class="fw-bold mb-1">LOGIN CHECKOUT</h6>
            <small class="text-muted">Payment Service</small>
          </div>
        </div>        
      </div>


<div class="container py-4 col">
    <!-- Section Header -->
    <h4 class="mb-3">TOP PRODUCTS</h4>
    <ul class="nav nav-tabs mb-4 bg-light  rounded-pill te px-2 py-1">
  <li class="nav-item">
    <a class="nav-link    btn  px-4" href="#">BEST SELLER</a>
  </li>
  <li class="nav-item">
    <a class="nav-link text-dark  px-4" href="#">NEW ARRIVALS</a>
  </li>
  <li class="nav-item">
    <a class="nav-link text-dark   px-4" href="#">FEATURED</a>
  </li>
</ul>
 <div class="progress my-3" role="progressbar" aria-label="Top rated" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" style="height: 2px;">
        <div class="progress-bar bg-danger" style="width: 25%"></div>
      </div>


     <!-- Main Product Grid -->
    <div class="col-md-12">
      <div class="d-flex justify-content-between align-items-center pb-2 mb-3">
      </div>

     

      <div class="row g-4">
        <!-- Product Card Example -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0">
            <img src="lp1.jpg" class="card-img-top product-img" alt="MacBook Air">
            <div class="card-footer d-flex justify-content-between">
              <button class="btn btn-primary btn-sm add-to-cart" 
              data-id="101"
                      data-name="Apple MacBook Air MGNA3HN/A"
                      data-price="1199"
                      data-img="lp1.jpg">
                Add to cart
              </button>
              <button class="btn btn-outline-secondary btn-sm view-details-btn"
                      data-name="Apple MacBook Air MGNA3HN/A"
                      data-price="1199"
                      data-img="lp1.jpg"
                      data-rating="★★★★★"
                      data-short-desc="The Apple MacBook Air with M1 chip."
                      data-features="Lightweight, Retina Display, Long Battery Life">
                View details
              </button>
            </div>
            <div class="card-body">
              <h5 class="card-title">Apple MacBook Air MGNA3HN/A 13.3 Inch</h5>
              <p class="card-text mb-1 text-warning">Rating: ★★★★★</p>
              <p class="card-text"><strong>Price:</strong> $1,199</p>
            </div>
          </div>
        </div>

        <!-- Additional Product Cards -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0">
            <img src="sm1.jpg" class="card-img-top product-img" alt="Iphone 13">
            <div class="card-footer d-flex justify-content-between">
              <button class="btn btn-primary btn-sm add-to-cart"
              data-id="102"
                      data-name="Iphone 13"
                      data-price="61199"
                      data-img="sm1.jpg">
                Add to cart
              </button>
              <button class="btn btn-outline-secondary btn-sm view-details-btn"
                      data-name="Iphone 13"
                      data-price="61199"
                      data-img="sm1.jpg"
                      data-rating="★★★★★"
                      data-short-desc="Apple iPhone 13 with advanced camera."
                      data-features="A15 Bionic Chip, Dual Camera, OLED Display">
                View details
              </button>
            </div>
            <div class="card-body">
              <h5 class="card-title">iPhone 13</h5>
              <p class="card-text mb-1 text-warning">Rating: ★★★★★</p>
              <p class="card-text"><strong>Price:</strong> $61,199</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0">
            <img src="sm2.jpg" class="card-img-top product-img" alt="Super Smartphone X">
            <div class="card-footer d-flex justify-content-between">
              <button class="btn btn-primary btn-sm add-to-cart"
              data-id="103"
                      data-name="Super Smartphone X"
                      data-price="799"
                      data-img="sm2.jpg">
                Add to cart
              </button>
              <button class="btn btn-outline-secondary btn-sm view-details-btn"
                      data-name="Super Smartphone X"
                      data-price="799"
                      data-img="sm2.jpg"
                      data-rating="★★★★☆"
                      data-short-desc="A premium smartphone with high performance."
                      data-features="6.5 inch Display, Fast Charging, 128GB Storage">
                View details
              </button>
            </div>
            <div class="card-body">
              <h5 class="card-title">Super Smartphone X</h5>
              <p class="card-text mb-1 text-warning">Rating: ★★★★☆</p>
              <p class="card-text"><strong>Price:</strong> $799</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- PRODUCT DETAIL MODAL -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 id="modal-title" class="modal-title fw-bold"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-4">
          <!-- Left Column: Image -->
          <div class="col-lg-6 text-center">
            <img id="modal-main-img" src="" class="img-fluid rounded mb-3" alt="Product Image">
          </div>
          <!-- Right Column: Info -->
          <div class="col-lg-6">
            <div class="mb-2">
              <span id="modal-rating" class="text-warning"></span>
            </div>
            <h4 id="modal-price" class="text-success fw-bold mb-2"></h4>
            <p id="modal-short-desc" class="mb-3"></p>
            <ul id="modal-features" class="list-unstyled small text-muted mb-3"></ul>
            <div class="input-group mb-3" style="max-width:120px;">
              <button class="btn btn-outline-secondary" id="qty-minus">-</button>
              <input type="number" id="modal-quantity" class="form-control text-center" value="1" min="1">
              <button class="btn btn-outline-secondary" id="qty-plus">+</button>
            </div>
            <button id="modal-add-cart" class="btn btn-success w-100 mb-2">Add to Cart</button>
            <div class="d-flex justify-content-between">
              <button class="btn btn-outline-primary btn-sm"><i class="bi bi-heart"></i> Wishlist</button>
              <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-share"></i> Share</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- View Details Script -->
     
    </div>
  </div>
  
  </div>

      


      <div class="px-4 py-5">
    <div class="row g-4">
     
    <!-- ASIDE SECTION -->
    <aside class="col-12 col-md-3">
      <h5 class="fw-bold">TOP RATED PRODUCTS</h5>
      <div class="progress my-3" role="progressbar" aria-label="Top rated" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" style="height: 2px;">
        <div class="progress-bar bg-danger" style="width: 25%"></div>
      </div>

      <div class="d-flex flex-column gap-3">

        <!-- Small Product Card -->
        <div class="card bg-light border-0 shadow-sm">
          <div class="row g-0 align-items-center">
            <div class="col-4 d-flex justify-content-center align-items-center p-2">
              <img src="h1.jpg" class="img-fluid" alt="Headphones">
            </div>
            <div class="col-8">
              <div class="card-body py-2">
                <h6 class="card-title mb-1 fw-semibold">Headphones</h6>
                <ul class="d-flex list-unstyled gap-1 mb-1">
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                </ul>
                <p class="card-text mb-0"><small class="text-body-secondary">$4700</small></p>
              </div>
            </div>
          </div>
        </div>
        <!-- Small Product Card -->
        <div class="card bg-light border-0 shadow-sm">
          <div class="row g-0 align-items-center">
            <div class="col-4 d-flex justify-content-center align-items-center p-2">
              <img src="h2.jpg" class="img-fluid" alt="Headphones">
            </div>
            <div class="col-8">
              <div class="card-body py-2">
                <h6 class="card-title mb-1 fw-semibold">Headphones</h6>
                <ul class="d-flex list-unstyled gap-1 mb-1">
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                </ul>
                <p class="card-text mb-0"><small class="text-body-secondary">$7400</small></p>
              </div>
            </div>
          </div>
        </div>
        <!-- Small Product Card -->
        <div class="card bg-light border-0 shadow-sm">
          <div class="row g-0 align-items-center">
            <div class="col-4 d-flex justify-content-center align-items-center p-2">
              <img src="h3.jpg" class="img-fluid" alt="Headphones">
            </div>
            <div class="col-8">
              <div class="card-body py-2">
                <h6 class="card-title mb-1 fw-semibold">Headphones</h6>
                <ul class="d-flex list-unstyled gap-1 mb-1">
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                  <li><i class="bi bi-star-fill text-warning"></i></li>
                </ul>
                <p class="card-text mb-0"><small class="text-body-secondary">$9800</small></p>
              </div>
            </div>
          </div>
        </div>

        <!-- Repeat more aside cards if needed -->
      </div>
    </aside>

    <!-- MAIN SECTION -->
    <main class="col-12 col-md-9">
      <div class="row row-cols-1 row-cols-md-2 g-4 mb-4">

        <!-- MAIN CARD 1 -->
        <div class="col">
          <div class="card border-0 shadow-lg h-100">
            <div class="row g-0 flex-md-row-reverse h-100 align-items-stretch">
              
              <!-- Image Column (fills full height) -->
              <div class="col-md-6 h-100">
                <img src="05.11.2025_21.57.00_REC.png"
                     class="img-fluid w-100 h-100 object-fit-cover rounded-end"
                     alt="Product Image">
              </div>

              <!-- Text Column -->
              <div class="col-md-6 d-flex flex-column justify-content-center p-4">
                <h5 class="fw-bold mb-3">DISCOVER THE LATEST TECH</h5>
                <p class="text-muted mb-4">SHOP TOP-QUALITY ELECTRONICS</p>
                <a href="#" class="bg-danger text-light px-3 py-1 rounded-pill w-auto align-self-start text-decoration-none">22% OFF</a>
              </div>

            </div>
          </div>
        </div>

        <!-- MAIN CARD 2 -->
        <div class="col">
          <div class="card border-0 shadow-lg h-100">
            <div class="row g-0 flex-md-row-reverse h-100 align-items-stretch">

              <!-- Image Column (fills full height) -->
              <div class="col-md-6 h-100">
                <img src="05.11.2025_21.25.38_REC.png"
                     class="img-fluid w-100 h-100 object-fit-cover rounded-end"
                     alt="Product Image">

              </div>

              <!-- Text Column -->
              <div class="col-md-6 d-flex flex-column justify-content-center p-4">
                <h5 class="fw-bold mb-3">UPGRADE YOUR WORLD</h5>
                <p class="text-muted mb-4">From headphones to consoles, experience premium tech.</p>
                <a href="#" class="bg-danger text-light px-3 py-1 rounded-pill w-auto align-self-start text-decoration-none">22% OFF</a>
              </div>

            </div>
          </div>
        </div>

      </div>

      <!-- FOOTER BELOW MAIN -->
      <footer class="card bg-secondary  border-dark border-3 rounded-3 text-center py-4 mt-4 bg-light shadow-sm"style="border-style: dotted !important; border-color: rgba(128,128,128,0.3) !important;">
        <h5 class="fw-semibold mb-1">SHOP YOUR FAVOURITE ITEM ON <span class="text-danger">ELECTROMART</span></h5>
        <p class="mb-0 text-muted">ENDS FRIDAY — EXTRA 30% OFF ON SALE</p>
      </footer>
    </main>

  </div>
</div>


   <div class="px-4 py-5">
    <div class="row g-4">

      <!-- Sidebar -->
      <div class="col-md-3 ps-4 ">
 <!-- Small Product Card -->
       
       
      </div>

<!-- PRODUCTS SECTION WITH VIEW DETAILS MODAL INTEGRATED -->
<div class="px-4 py-5">
  <div class="row g-4">
    <!-- Sidebar -->
    <div class="col-md-3 ps-4">
      <!-- Small Product Card -->
      <div class="card bg-light border-0 shadow-sm mb-3">
        <div class="row g-0 align-items-center">
          <div class="col-4 d-flex justify-content-center align-items-center p-2">
            <img src="k1.jpg" class="img-fluid" alt="Keyboards">
          </div>
          <div class="col-8">
            <div class="card-body py-2">
              <h6 class="card-title mb-1 fw-semibold">Keyboards</h6>
              <ul class="d-flex list-unstyled gap-1 mb-1">
                <li><i class="bi bi-star-fill text-warning"></i></li>
                <li><i class="bi bi-star-fill text-warning"></i></li>
                <li><i class="bi bi-star-fill text-warning"></i></li>
                <li><i class="bi bi-star-fill text-warning"></i></li>
                <li><i class="bi bi-star-fill text-warning"></i></li>
              </ul>
              <p class="card-text mb-0"><small class="text-body-secondary">$9800</small></p>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar Promo Card -->
      <div class="card border-0 bg-dark shadow-sm p-4 text-center">
        <div class="card-body">
          <h2 class="fst-italic text-light" style="transform: skewX(-10deg); text-decoration-style: wavy;">Trending</h2>
          <h1 class="card-title text-light">NEW IN</h1>
          <p class="text-light">-----DEALS UP TO-----</p>
          <p class="card-text text-danger">EXTRA 50% OFF</p>
          <a href="#" class="btn btn-outline-light rounded-pill btn-sm">Shop Now</a>
        </div>
      </div>
    </div>

    <!-- Main Product Grid -->
    <div class="col-md-9">
      <div class="d-flex justify-content-between align-items-center pb-2 mb-3">
        <h5 class="fw-bold mb-0"> RECOMMENDED PRODUCTS FOR YOU</h5>                   
      </div>

      <div class="progress my-3" role="progressbar" aria-label="Top rated" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" style="height: 2px;">
        <div class="progress-bar bg-danger" style="width: 25%"></div>
      </div>

      <div class="row g-4">
        <!-- Product Card Example -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0">
            <img src="lp1.jpg" class="card-img-top product-img" alt="MacBook Air">
            <div class="card-footer d-flex justify-content-between">
              <button class="btn btn-primary btn-sm add-to-cart" 
              data-id="101"
                      data-name="Apple MacBook Air MGNA3HN/A"
                      data-price="1199"
                      data-img="lp1.jpg">
                Add to cart
              </button>
              <button class="btn btn-outline-secondary btn-sm view-details-btn"
                      data-name="Apple MacBook Air MGNA3HN/A"
                      data-price="1199"
                      data-img="lp1.jpg"
                      data-rating="★★★★★"
                      data-short-desc="The Apple MacBook Air with M1 chip."
                      data-features="Lightweight, Retina Display, Long Battery Life">
                View details
              </button>
            </div>
            <div class="card-body">
              <h5 class="card-title">Apple MacBook Air MGNA3HN/A 13.3 Inch</h5>
              <p class="card-text mb-1 text-warning">Rating: ★★★★★</p>
              <p class="card-text"><strong>Price:</strong> $1,199</p>
            </div>
          </div>
        </div>

        <!-- Additional Product Cards -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0">
            <img src="sm1.jpg" class="card-img-top product-img" alt="Iphone 13">
            <div class="card-footer d-flex justify-content-between">
              <button class="btn btn-primary btn-sm add-to-cart"
              data-id="102"
                      data-name="Iphone 13"
                      data-price="61199"
                      data-img="sm1.jpg">
                Add to cart
              </button>
              <button class="btn btn-outline-secondary btn-sm view-details-btn"
                      data-name="Iphone 13"
                      data-price="61199"
                      data-img="sm1.jpg"
                      data-rating="★★★★★"
                      data-short-desc="Apple iPhone 13 with advanced camera."
                      data-features="A15 Bionic Chip, Dual Camera, OLED Display">
                View details
              </button>
            </div>
            <div class="card-body">
              <h5 class="card-title">iPhone 13</h5>
              <p class="card-text mb-1 text-warning">Rating: ★★★★★</p>
              <p class="card-text"><strong>Price:</strong> $61,199</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0">
            <img src="sm2.jpg" class="card-img-top product-img" alt="Super Smartphone X">
            <div class="card-footer d-flex justify-content-between">
              <button class="btn btn-primary btn-sm add-to-cart"
              data-id="103"
                      data-name="Super Smartphone X"
                      data-price="799"
                      data-img="sm2.jpg">
                Add to cart
              </button>
              <button class="btn btn-outline-secondary btn-sm view-details-btn"
                      data-name="Super Smartphone X"
                      data-price="799"
                      data-img="sm2.jpg"
                      data-rating="★★★★☆"
                      data-short-desc="A premium smartphone with high performance."
                      data-features="6.5 inch Display, Fast Charging, 128GB Storage">
                View details
              </button>
            </div>
            <div class="card-body">
              <h5 class="card-title">Super Smartphone X</h5>
              <p class="card-text mb-1 text-warning">Rating: ★★★★☆</p>
              <p class="card-text"><strong>Price:</strong> $799</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- PRODUCT DETAIL MODAL -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 id="modal-title" class="modal-title fw-bold"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-4">
          <!-- Left Column: Image -->
          <div class="col-lg-6 text-center">
            <img id="modal-main-img" src="" class="img-fluid rounded mb-3" alt="Product Image">
          </div>
          <!-- Right Column: Info -->
          <div class="col-lg-6">
            <div class="mb-2">
              <span id="modal-rating" class="text-warning"></span>
            </div>
            <h4 id="modal-price" class="text-success fw-bold mb-2"></h4>
            <p id="modal-short-desc" class="mb-3"></p>
            <ul id="modal-features" class="list-unstyled small text-muted mb-3"></ul>
            <div class="input-group mb-3" style="max-width:120px;">
              <button class="btn btn-outline-secondary" id="qty-minus">-</button>
              <input type="number" id="modal-quantity" class="form-control text-center" value="1" min="1">
              <button class="btn btn-outline-secondary" id="qty-plus">+</button>
            </div>
            <button id="modal-add-cart" class="btn btn-success w-100 mb-2">Add to Cart</button>
            <div class="d-flex justify-content-between">
              <button class="btn btn-outline-primary btn-sm"><i class="bi bi-heart"></i> Wishlist</button>
              <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-share"></i> Share</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- View Details Script -->

  

  <div class="ps-4">
      <div class="row g-4">

        <!-- Left Sidebar -->
        <div class="col-md-3 text-center">
          <div class="card border-0">
            <div class="card-body">
              <h4 class="fw-bold">BACKPACK<br>ISERE BPM</h4>
              <span class="badge bg-info text-uppercase">Sale</span>
            </div>
            <img src="k4.jpg" class="card-img-top mx-auto" alt="Backpack">
            
          </div>
        </div>

        <!-- Right Content -->
        <div class="col-md-9">
          <h5 class="fw-bold border-bottom border-danger border-2 pb-2 mb-4 d-inline-block">LATEST NEWS</h5>
          <div class="row row-cols-1 row-cols-md-3 g-4">

            <!-- Card 1 -->
            <div class="col">
              <div class="card h-100">
                <img src="sm5.jpg" style="height:auto; height: 300px;object-fit: cover;  border-radius:.4rem; width:100%;" class="card-img-top" alt="...">
                <div class="card-body">
                  <p class="text-danger small mb-1">February 9, 2024 • by Editor</p>
                  <h6 class="fw-bold mb-2">HOW TO WRITE A BLOG POST YOUR READERS WILL LOVE IN 5 STEPS</h6>
                  <p class="small text-muted">Why the world would end without travel coupons. The...</p>
                  <a href="#" class="text-danger small fw-semibold text-decoration-none">Read More</a>
                </div>
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col">
              <div class="card h-100">
                <img src="sm3.jpg" style="height:auto; height: 300px;object-fit: cover;  border-radius:.4rem; width:100%;" class="card-img-top" alt="...">
                <div class="card-body">
                  <p class="text-danger small mb-1">February 7, 2024 • by Editor</p>
                  <h6 class="fw-bold mb-2">9 CONTENT MARKETING TRENDS AND IDEAS TO INCREASE TRAFFIC</h6>
                  <p class="small text-muted">Why do people think wholesale accessories are a good...</p>
                  <a href="#" class="text-danger small fw-semibold text-decoration-none">Read More</a>
                </div>
              </div>
            </div>

            <!-- Card 3 -->
            <div class="col">
              <div class="card h-100">
                <img src="sm4.jpg" style="height:auto; height: 300px;object-fit: cover;  border-radius:.4rem; width:100%;" class="card-img-top" alt="...">
                <div class="card-body">
                  <p class="text-danger small mb-1">February 5, 2024 • by Editor</p>
                  <h6 class="fw-bold mb-2">THE ULTIMATE GUIDE TO MARKETING STRATEGIES TO IMPROVE SALES</h6>
                  <p class="small text-muted">Many things about electronic devices your kids don't want...</p>
                  <a href="#" class="text-danger small fw-semibold text-decoration-none">Read More</a>
                </div>
              </div>
            </div>


            
          </div>
        
<section class="py-5 bg-light text-center">
  <div class="container ">
    <div class="row justify-content-center gap-4 g-3">

      <!-- Logo 1 -->
      <div class="col-6 col-md-2 border p-4">
        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a7/React-icon.svg" 
             alt="React" class="img-fluid mb-3 opacity-75" width="80">
        <h6 class="fw-semibold mb-1 text-secondary small">SYNERGY GIVAMNI</h6>
        <small class="text-muted">EST. 2015</small>
      </div>

      <!-- Logo 2 -->
      <div class="col-6 col-md-2 border p-4">
        <img src="https://upload.wikimedia.org/wikipedia/commons/d/d9/Node.js_logo.svg" 
             alt="Node.js" class="img-fluid mb-3 opacity-75" width="80">
        <h6 class="fw-semibold mb-1 text-secondary small">VEL LIREN TEM</h6>
        <small class="text-muted">EST. 2015</small>
      </div>

      <!-- Logo 3 -->
      <div class="col-6 col-md-2 border p-4">
        <img src="https://upload.wikimedia.org/wikipedia/commons/4/4c/Typescript_logo_2020.svg" 
             alt="TypeScript" class="img-fluid mb-3 opacity-75" width="80">
        <h6 class="fw-semibold mb-1 text-secondary small">PACIFICOM</h6>
        <small class="text-muted">SINCE 2015</small>
      </div>

      <!-- Logo 4 -->
      <div class="col-6 col-md-2 border p-4">
        <img src="https://upload.wikimedia.org/wikipedia/commons/9/96/Sass_Logo_Color.svg" 
             alt="Sass" class="img-fluid mb-3 opacity-75" width="80">
        <h6 class="fw-semibold mb-1 text-secondary small">SINCE1890.USA</h6>
        <small class="text-muted">GRAPHIC DESIGN</small>
      </div>

      <!-- Logo 5 -->
      <div class="col-6 col-md-2 border p-4">
        <img src="https://upload.wikimedia.org/wikipedia/commons/3/33/Figma-logo.svg" 
             alt="Figma" class="img-fluid mb-3 opacity-75" width="80">
        <h6 class="fw-semibold mb-1 text-secondary small">PACIFICOM</h6>
        <small class="text-muted">SINCE 2015</small>
      </div>

    </div>
  </div>
</section>
        </div>

      </div>
    </div>


  <!-- Newsletter -->
  <div class="bg-danger text-light my-5 px-4 py-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">
    <!-- Title -->
    <h3 class="mb-0 px-md-5"><span class="bi bi-envelope me-2"></span>SUBSCRIBE TO OUR NEWS LETTER</h3>
    <!-- Form -->
    <form class="d-flex flex-column flex-sm-row align-items-center bg-dark p-4 rounded gap-2 w-100 w-sm-auto me-md-4" style="max-width: 500px;">
      <input type="email" class="form-control rounded-pill mb-2 mb-sm-0" placeholder="Enter your email" required>
      <button type="submit" class="btn btn-danger rounded-pill" style="width: 120px;">SUBSCRIBE</button>
    </form>
  </div>

  <!-- Footer Payment & Info -->
  <div class="d-flex align-items-center justify-content-between px-5 flex-wrap">
    <div class="d-flex align-items-center me-5">
      <img src="log2_REC.png" width="200" height="100" class="nav-brand me-3" alt="Logo">
    </div>
    <span class="vr fs-1 me-5"></span>
    <p class="mb-0 flex-grow-1 text-dark" style="max-width: 500px;">
      There are many variations of passages that don’t look even slightly different. Various versions of the text have evolved over time through action and repetition.
    </p>
    <span class="vr fs-1 ms-5"></span>
    <div class="d-flex gap-3 ms-auto footer-payment">
      <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" alt="Visa">
      <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard">
      <img src="https://upload.wikimedia.org/wikipedia/commons/3/30/American_Express_logo.svg" alt="American Express">
      <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal">
    </div>
  </div>

  <div class="d-flex my-3 px-2" style="height:2px;">
    <div class="bg-danger flex-grow-0" style="width:20%;"></div>
    <div class="bg-secondary flex-grow-1"></div>
  </div>

  <!-- Footer Contact Info & Links -->
  <div class="py-5 row px-5 bg-light">
    <div class="col me-5">
      <p><span class="me-2"><a class="bi text-danger bi-map" href=""></a></span>99 New Theme St.WP,Uganda 12345,Beside the Ham tower</p>
      <p><span class="me-2"><a class="bi text-danger bi-telephone-inbound" href=""></a></span>+00 123-456-789</p>
      <p><span class="me-2"><a class="bi text-danger bi-phone" href=""></a></span>+00 987-654-321</p>
      <p><span class="me-2"><a class="bi text-danger bi-envelope" href=""></a></span>rhurmat@example.com</p>
    </div>
    <div class="col">
      <h5>INFO</h5>
      <p><span class="bi bi-arrow-right me-2"></span><a href="contact.php">Contact us</a></p>
      <p><span class="bi bi-arrow-right me-2"></span><a href="about.php">About us</a></p>
      <p><span class="bi bi-arrow-right me-2"></span><a href="cart.php">My cart</a></p>
      <p><span class="bi bi-arrow-right me-2"></span><a href="checkout.php">My account</a></p>
    </div>
    <div class="col">
      <h5>POLICY</h5>
      <p><span class="bi bi-arrow-right me-2"></span><a href="return.php">Return policy</a></p>
      <p><span class="bi bi-arrow-right me-2"></span><a href="security.php">Security</a></p>
      <p><span class="bi bi-arrow-right me-2"></span><a href="career.php">Careers</a></p>
      <p><span class="bi bi-arrow-right me-2"></span><a href="sitemap.php">Sitemap</a></p>
      <p><span class="bi bi-arrow-right me-2"></span><a href="FAQs.php">FAQs</a></p>
    </div>
    <div class="col">
      <h5>HELP</h5>
      <p><span class="bi bi-arrow-right me-2"></span><a href="termsandpolicy.php">Terms & policy</a></p>
      <p><span class="bi bi-arrow-right me-2"></span><a href="press.php">Press</a></p>
      <p><span class="bi bi-arrow-right me-2"></span><a href="careers.php">Careers</a></p>
      <p><span class="bi bi-arrow-right me-2"></span><a href="delivery.php">Delivery</a></p>
      <p><span class="bi bi-arrow-right me-2"></span><a href="service.php">Service</a></p>
    </div>
  </div>

  <!-- Footer Bottom -->
  <div class="bg-secondary text-light d-flex pt-3 pb-5">
    <p class="ms-5">&copy; 2025 ELECTROMART. All Rights Reserved. Designed By Eng: Matthew Byarugaba</p>
    <div class="d-flex ms-auto me-5 flex-wrap gap-3 footer-payment">
      <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" alt="Visa">
      <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard">
      <img src="https://upload.wikimedia.org/wikipedia/commons/3/30/American_Express_logo.svg" alt="American Express">
      <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal">
    </div>
  </div>

 <!-- Back to Top -->
  <div>
 <button id="backToTop" class="btn btn-danger position-fixed bottom-0 end-0 btn-lg rounded-circle m-3 text-light">
    <i class="bi bi-arrow-up"></i>
  </button>

  </div>
 </main>
   <script>
    // Select all view-details buttons
const viewBtns = document.querySelectorAll(".view-details-btn");
const modal = new bootstrap.Modal(document.getElementById('productModal'));

// Function to populate modal
viewBtns.forEach(btn => {
  btn.addEventListener("click", () => {
    // Get product data from button
    const name = btn.dataset.name;
    const price = btn.dataset.price;
    const img = btn.dataset.img;
    const rating = btn.dataset.rating;
    const shortDesc = btn.dataset.shortDesc || '';
    const features = btn.dataset.features ? btn.dataset.features.split(',') : [];

    // Populate modal elements
    document.getElementById('modal-title').textContent = name;
    document.getElementById('modal-main-img').src = img;
    document.getElementById('modal-price').textContent = `$${price}`;
    document.getElementById('modal-rating').textContent = rating;
    document.getElementById('modal-short-desc').textContent = shortDesc;

    const featuresList = document.getElementById('modal-features');
    featuresList.innerHTML = ''; // Clear previous
    features.forEach(f => {
      const li = document.createElement('li');
      li.textContent = f.trim();
      featuresList.appendChild(li);
    });

    // Reset quantity
    document.getElementById('modal-quantity').value = 1;

    // Show the modal
    modal.show();
  });
});

// Optional: Add quantity increment/decrement in modal
document.getElementById('qty-plus').addEventListener('click', () => {
  const qty = document.getElementById('modal-quantity');
  qty.value = parseInt(qty.value) + 1;
});
document.getElementById('qty-minus').addEventListener('click', () => {
  const qty = document.getElementById('modal-quantity');
  if (parseInt(qty.value) > 1) qty.value = parseInt(qty.value) - 1;
});

   </script>
   <script>
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  const cartCounter = document.querySelector(".cartCount");

  function updateCartCounter() {
    const totalQty = cart.reduce((sum, item) => sum + item.quantity, 0);
    if (cartCounter) cartCounter.textContent = totalQty;
  }

  function saveCart() {
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartCounter();
  }

  function addToCart(product) {
    const existing = cart.find(item => item.id === product.id);
    if (existing) {
      existing.quantity++;
    } else {
      cart.push({ ...product, quantity: 1 });
    }
    saveCart();
  }

  document.querySelectorAll(".add-to-cart").forEach(btn => {
    btn.addEventListener("click", () => {
      addToCart({
        id: btn.dataset.id,
        name: btn.dataset.name,
        price: parseFloat(btn.dataset.price),
        img: btn.dataset.img
      });

      btn.textContent = "Added ✔";
      btn.disabled = true;
      setTimeout(() => {
        btn.textContent = "Add to cart";
        btn.disabled = false;
      }, 800);
    });
  });

  updateCartCounter();
</script>

   
  <script>
    // Dark mode toggle
    document.getElementById('darkModeToggle').addEventListener('click', () => {
      document.body.classList.toggle('bg-dark');
      document.body.classList.toggle('text-light');
    });
  </script>
  <script type="module" src="main.js"></script>
  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
