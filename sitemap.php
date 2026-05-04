





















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
    
 body { scroll-behavior: smooth; }
#backToTop { position: fixed; bottom: 30px; right: 30px; z-index:1050; display: none; }
.sitemap-card:hover { transform: translateY(-5px); transition: 0.3s; }
.search-highlight { background-color: yellow; } 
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



<!-- Page Header -->
<div class="container text-center my-5">
  <h1 class="fw-bold">Electromart Sitemap</h1>
  <p class="text-muted">Quickly navigate all pages, sections, and subcategories of Electromart.</p>
  <div class="mt-3">
    <input type="text" id="sitemapSearch" class="form-control form-control-sm" placeholder="Search pages...">
  </div>
</div>

<!-- Sitemap Content -->
<div class="container mb-5">
  <div class="accordion" id="sitemapAccordion">

    <!-- Home -->
    <div class="accordion-item sitemap-card mb-3 shadow-sm">
      <h2 class="accordion-header" id="headingHome">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHome">
          Home
        </button>
      </h2>
      <div id="collapseHome" class="accordion-collapse collapse">
        <div class="accordion-body">
          <ul class="list-unstyled">
            <li><a href="index.html#hero">Hero Section</a></li>
            <li><a href="index.html#features">Key Features</a></li>
            <li><a href="index.html#testimonials">Testimonials</a></li>
            <li><a href="index.html#newsletter">Newsletter Signup</a></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Products -->
    <div class="accordion-item sitemap-card mb-3 shadow-sm">
      <h2 class="accordion-header" id="headingProducts">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseProducts">
          Products
        </button>
      </h2>
      <div id="collapseProducts" class="accordion-collapse collapse">
        <div class="accordion-body">
          <ul class="list-unstyled">
            <li><a href="products.html">All Products</a></li>
            <li><a href="products.html#electronics">Electronics</a>
              <ul>
                <li><a href="products.html#phones">Phones & Tablets</a></li>
                <li><a href="products.html#laptops">Laptops & PCs</a></li>
                <li><a href="products.html#accessories">Accessories</a></li>
              </ul>
            </li>
            <li><a href="products.html#home-appliances">Home Appliances</a>
              <ul>
                <li><a href="products.html#kitchen">Kitchen Appliances</a></li>
                <li><a href="products.html#cleaning">Cleaning Appliances</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Services -->
    <div class="accordion-item sitemap-card mb-3 shadow-sm">
      <h2 class="accordion-header" id="headingServices">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseServices">
          Services
        </button>
      </h2>
      <div id="collapseServices" class="accordion-collapse collapse">
        <div class="accordion-body">
          <ul class="list-unstyled">
            <li><a href="services.html#installation">Installation Services</a></li>
            <li><a href="services.html#repair">Repair Services</a></li>
            <li><a href="services.html#warranty">Warranty Assistance</a></li>
            <li><a href="services.html#consulting">Consulting & Guidance</a></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Terms & Policies -->
    <div class="accordion-item sitemap-card mb-3 shadow-sm">
      <h2 class="accordion-header" id="headingTerms">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTerms">
          Terms & Policies
        </button>
      </h2>
      <div id="collapseTerms" class="accordion-collapse collapse">
        <div class="accordion-body">
          <ul class="list-unstyled">
            <li><a href="terms.html#introduction">Introduction</a></li>
            <li><a href="terms.html#use-of-website">Use of Website</a></li>
            <li><a href="terms.html#product-info">Product Information</a></li>
            <li><a href="terms.html#orders-payments">Orders & Payments</a></li>
            <li><a href="terms.html#shipping">Shipping & Delivery</a></li>
            <li><a href="terms.html#returns">Returns & Refunds</a></li>
            <li><a href="terms.html#privacy">Privacy Policy</a></li>
            <li><a href="terms.html#data-security">Data Security</a></li>
            <li><a href="terms.html#cookies">Cookies</a></li>
            <li><a href="terms.html#liability">Limitation of Liability</a></li>
            <li><a href="terms.html#changes">Changes to Terms</a></li>
            <li><a href="terms.html#contact">Contact Us</a></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Security -->
    <div class="accordion-item sitemap-card mb-3 shadow-sm">
      <h2 class="accordion-header" id="headingSecurity">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSecurity">
          Security
        </button>
      </h2>
      <div id="collapseSecurity" class="accordion-collapse collapse">
        <div class="accordion-body">
          <ul class="list-unstyled">
            <li><a href="security.html#data-security">Data Security</a></li>
            <li><a href="security.html#payment-safety">Payment Safety</a></li>
            <li><a href="security.html#user-guidelines">User Guidelines</a></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Contact -->
    <div class="accordion-item sitemap-card mb-3 shadow-sm">
      <h2 class="accordion-header" id="headingContact">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseContact">
          Contact
        </button>
      </h2>
      <div id="collapseContact" class="accordion-collapse collapse">
        <div class="accordion-body">
          <ul class="list-unstyled">
            <li><a href="contact.html#support-form">Support Form</a></li>
            <li><a href="contact.html#faq">FAQ</a></li>
            <li><a href="contact.html#location">Office Location</a></li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</div>

   <script>
// Back to top button
const backToTop = document.getElementById('backToTop');
window.addEventListener('scroll', ()=> backToTop.style.display = window.scrollY > 200 ? 'block':'none');
backToTop.addEventListener('click', ()=> window.scrollTo({top:0, behavior:'smooth'}));

// Set copyright
document.getElementById('copyrightYear').textContent = new Date().getFullYear();

// Search functionality
document.getElementById('sitemapSearch').addEventListener('input', function() {
  const query = this.value.toLowerCase();
  const links = document.querySelectorAll('.accordion-body a');
  links.forEach(link => {
    const parentCard = link.closest('.accordion-item');
    if(link.textContent.toLowerCase().includes(query)) {
      link.classList.add('search-highlight');
      parentCard.querySelector('.accordion-button').classList.add('bg-warning', 'text-dark');
      parentCard.querySelector('.accordion-collapse').classList.add('show');
    } else {
      link.classList.remove('search-highlight');
      if(query === '') {
        parentCard.querySelector('.accordion-button').classList.remove('bg-warning', 'text-dark');
        parentCard.querySelector('.accordion-collapse').classList.remove('show');
      }
    }
  });
});
</script>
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
      <p><span class="bi bi-arrow-right me-2"></span><a href="terms-policy.php">Terms & policy</a></p>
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
  <button id="backToTop" class="btn btn-danger position-fixed bottom-0 end-0 btn-lg rounded-circle m-3 text-light">
    <i class="bi bi-arrow-up"></i>
  </button>

  <!-- JS -->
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
