
   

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
.faq-toggle:hover { cursor: pointer; text-decoration: underline; }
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
  <h1 class="fw-bold">Returns & Refunds</h1>
  <p class="text-muted">We strive to make returns and refunds simple, transparent, and hassle-free.</p>
</div>

<!-- Return Policy Sections -->
<div class="container mb-5">

  <!-- General Overview -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h4 class="fw-bold">Overview</h4>
      <p>Electromart accepts returns for defective, damaged, or incorrect products within <strong>7 days of delivery</strong> unless stated otherwise. Please review the details below before initiating a return.</p>
    </div>
  </div>

  <!-- Return Steps -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h4 class="fw-bold">Return Process</h4>
      <ol>
        <li>Check the product and confirm it qualifies for return.</li>
        <li>Contact our support team via <a href="mailto:support@electromart.com">support@electromart.com</a> or phone: +256 700 000000.</li>
        <li>Provide your <strong>order number</strong> and reason for return.</li>
        <li>Receive the return authorization and instructions for shipping.</li>
        <li>Ship the product in its original packaging. Some products (software, consumables) may be non-returnable.</li>
        <li>Once received, we inspect the product and process your refund within <strong>5–10 business days</strong>.</li>
      </ol>
    </div>
  </div>

  <!-- Refund Options -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h4 class="fw-bold">Refund Options</h4>
      <ul>
        <li>Refund to the original payment method.</li>
        <li>Exchange for the same or equivalent product.</li>
        <li>Store credit or voucher (subject to agreement).</li>
      </ul>
    </div>
  </div>

  <!-- Return Tracking -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h4 class="fw-bold">Track Your Return</h4>
      <p>Enter your order number to check the status of your return.</p>
      <div class="row g-2 align-items-center">
        <div class="col-md-8 col-sm-12">
          <input type="text" id="trackOrderInput" class="form-control form-control-sm" placeholder="Enter your order number">
        </div>
        <div class="col-md-4 col-sm-12 text-end">
          <button id="trackOrderBtn" class="btn btn-outline-primary btn-sm w-100">Check Status</button>
        </div>
      </div>
      <div id="trackOrderResult" class="mt-3"></div>
    </div>
  </div>

  <!-- FAQ -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h4 class="fw-bold">Frequently Asked Questions</h4>
      <div class="accordion" id="faqAccordion">

        <div class="accordion-item">
          <h2 class="accordion-header" id="faq1">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq1">
              How do I initiate a return?
            </button>
          </h2>
          <div id="collapseFaq1" class="accordion-collapse collapse">
            <div class="accordion-body">
              Contact our support team via email or phone, providing your order number and reason for return. We will guide you through the return process.
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header" id="faq2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq2">
              Are all products eligible for return?
            </button>
          </h2>
          <div id="collapseFaq2" class="accordion-collapse collapse">
            <div class="accordion-body">
              Most products are eligible, but some (e.g., software, opened consumables) are non-returnable. Exceptions are listed on the product page.
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header" id="faq3">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq3">
              How long will it take to receive my refund?
            </button>
          </h2>
          <div id="collapseFaq3" class="accordion-collapse collapse">
            <div class="accordion-body">
              Refunds are processed within 5–10 business days after we receive and inspect the returned item.
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header" id="faq4">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq4">
              Can I exchange an item instead of a refund?
            </button>
          </h2>
          <div id="collapseFaq4" class="accordion-collapse collapse">
            <div class="accordion-body">
              Yes, exchanges for the same or equivalent product are available. Contact support to initiate an exchange.
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Contact Form -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h4 class="fw-bold">Need Assistance?</h4>
      <p>If you have issues with your return, contact us directly:</p>
      <form id="returnForm" class="row g-2">
        <div class="col-12"><input type="text" class="form-control form-control-sm" placeholder="Order number" name="order" required></div>
        <div class="col-12"><input type="email" class="form-control form-control-sm" placeholder="Your email" name="email" required></div>
        <div class="col-12"><textarea class="form-control form-control-sm" placeholder="Describe your issue" rows="3" name="message" required></textarea></div>
        <div class="col-12 text-end">
          <button class="btn btn-primary btn-sm" type="submit">Submit</button>
        </div>
      </form>
      <div id="formStatus" class="small mt-2 text-success d-none">Message sent — we will contact you within 2 business days.</div>
    </div>
  </div>

</div>

<script>
// Set copyright
document.getElementById('copyrightYear').textContent = new Date().getFullYear();

// Contact form (front-end demo only)
document.getElementById('returnForm').addEventListener('submit', function(e){
    e.preventDefault();
    const form = e.target;
    document.getElementById('formStatus').classList.remove('d-none');
    form.reset();
});

// Mock return tracking logic
const mockStatuses = [
  "Return requested",
  "Item received at warehouse",
  "Quality inspection in progress",
  "Refund approved",
  "Refund processed"
];

document.getElementById('trackOrderBtn').addEventListener('click', () => {
  const orderNum = document.getElementById('trackOrderInput').value.trim();
  const result = document.getElementById('trackOrderResult');
  if(!orderNum) {
    result.innerHTML = '<p class="text-danger">Please enter a valid order number.</p>';
    return;
  }

  const randomStatus = mockStatuses[Math.floor(Math.random() * mockStatuses.length)];
  const timestamp = new Date().toLocaleString();

  result.innerHTML = `
    <div class="alert alert-info py-2">
      <strong>Order #${orderNum}</strong> Status: <em>${randomStatus}</em> <br>
      Updated: ${timestamp}
    </div>
  `;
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
