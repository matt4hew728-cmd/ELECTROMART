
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
    
/* Minimal CSS only */
.scroll-active { background:#0d6efd !important; color:#fff !important; }
mark { background: yellow; padding: 0 3px; }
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



<body data-bs-spy="scroll" data-bs-target="#toc" data-bs-smooth-scroll="true">


 
<div class="container-fluid">
    <div class="row">

        <!-- Sidebar TOC -->
        <div class="col-md-3 border-end" style="height: 100vh; position: sticky; top: 0;">
            <h5 class="fw-bold mt-4">Contents</h5>

            <!-- Search -->
            <input id="searchInput" class="form-control form-control-sm my-3" placeholder="Search terms…">

            <div id="toc" class="nav flex-column nav-pills">
                <a class="nav-link" href="#terms">Terms & Conditions</a>
                <a class="nav-link" href="#privacy">Privacy Policy</a>
                <a class="nav-link" href="#cookies">Cookies Policy</a>
                <a class="nav-link" href="#shipping">Shipping & Delivery</a>
                <a class="nav-link" href="#returns">Returns & Refunds</a>
                <a class="nav-link" href="#warranty">Warranty Policy</a>
                <a class="nav-link" href="#limitations">Limitations of Liability</a>
                <a class="nav-link" href="#disputes">Dispute Resolution</a>
                <a class="nav-link" href="#contact">Contact Us</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 p-5">

            <div class="accordion" id="policyAccordion">

                <!-- Terms -->
                <div class="accordion-item" id="terms">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-bold" data-bs-toggle="collapse" data-bs-target="#c1">
                            Terms & Conditions
                        </button>
                    </h2>
                    <div id="c1" class="accordion-collapse collapse show" data-bs-parent="#policyAccordion">
                        <div class="accordion-body content-block">
                            <p>Welcome to Electromart! By accessing our website and services, you agree to comply with these Terms & Conditions. These rules apply to all visitors, users, and others who access or use our website.</p>
                            <p><strong>Eligibility:</strong> You must be at least 18 years old to place orders. By using the site, you confirm that you meet this requirement.</p>
                            <p><strong>Use of Site:</strong> You agree not to misuse the website, including attempts to hack, copy content, or interfere with other users.</p>
                            <p><strong>Intellectual Property:</strong> All content, logos, images, and text on Electromart are owned by Electromart and protected by copyright and other laws.</p>
                        </div>
                    </div>
                </div>

                <!-- Privacy -->
                <div class="accordion-item" id="privacy">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" data-bs-toggle="collapse" data-bs-target="#c2">
                            Privacy Policy
                        </button>
                    </h2>
                    <div id="c2" class="accordion-collapse collapse" data-bs-parent="#policyAccordion">
                        <div class="accordion-body content-block">
                            <p>Electromart respects your privacy. This section explains what personal data we collect, why we collect it, and how we protect it.</p>
                            <ul>
                                <li><strong>Information Collected:</strong> Name, email, phone, shipping & billing addresses, payment info, browsing activity on our website.</li>
                                <li><strong>Use of Information:</strong> To process orders, provide support, improve services, send marketing messages (if opted-in).</li>
                                <li><strong>Sharing Information:</strong> Only shared with payment processors, couriers, or as required by law.</li>
                                <li><strong>Retention:</strong> Personal data is retained only as long as necessary for the purposes above.</li>
                                <li><strong>Your Rights:</strong> Request access, correction, or deletion of your data by contacting support@electromart.com.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Cookies -->
                <div class="accordion-item" id="cookies">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" data-bs-toggle="collapse" data-bs-target="#c3">
                            Cookies Policy
                        </button>
                    </h2>
                    <div id="c3" class="accordion-collapse collapse">
                        <div class="accordion-body content-block">
                            <p>We use cookies to provide a better user experience, analyze website traffic, and deliver personalized content. Categories include:</p>
                            <ul>
                                <li><strong>Essential Cookies:</strong> Required for basic site functions.</li>
                                <li><strong>Analytics Cookies:</strong> Track usage patterns for improvement.</li>
                                <li><strong>Marketing Cookies:</strong> Provide relevant offers and advertising.</li>
                            </ul>
                            <p>You can control cookies via your browser settings at any time.</p>
                        </div>
                    </div>
                </div>

                <!-- Shipping -->
                <div class="accordion-item" id="shipping">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" data-bs-toggle="collapse" data-bs-target="#c4">
                            Shipping & Delivery
                        </button>
                    </h2>
                    <div id="c4" class="accordion-collapse collapse">
                        <div class="accordion-body content-block">
                            <p>We offer shipping across Uganda and internationally. Delivery times vary based on location and shipping method.</p>
                            <ul>
                                <li>Local delivery: 1–3 business days.</li>
                                <li>International delivery: 5–14 business days.</li>
                                <li>Shipping charges displayed at checkout.</li>
                                <li>Electromart is not liable for courier delays.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Returns -->
                <div class="accordion-item" id="returns">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" data-bs-toggle="collapse" data-bs-target="#c5">
                            Returns & Refunds
                        </button>
                    </h2>
                    <div id="c5" class="accordion-collapse collapse">
                        <div class="accordion-body content-block">
                            <p>We accept returns for defective or incorrect products within 7 days of delivery. Guidelines:</p>
                            <ul>
                                <li>Items must be unused and in original packaging.</li>
                                <li>Some products (software, consumables) may be non-returnable.</li>
                                <li>Refunds are processed within 3–5 business days after inspection.</li>
                                <li>Start a return by contacting support@electromart.com with your order number.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Warranty -->
                <div class="accordion-item" id="warranty">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" data-bs-toggle="collapse" data-bs-target="#c6">
                            Warranty Policy
                        </button>
                    </h2>
                    <div id="c6" class="accordion-collapse collapse">
                        <div class="accordion-body content-block">
                            <p>Most electronics come with a 6–12 month manufacturer warranty:</p>
                            <ul>
                                <li>Covers defects in materials or workmanship.</li>
                                <li>Does not cover damage from misuse, accidents, or water.</li>
                                <li>Warranty claims require proof of purchase.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Limitations of Liability -->
                <div class="accordion-item" id="limitations">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" data-bs-toggle="collapse" data-bs-target="#c7">
                            Limitations of Liability
                        </button>
                    </h2>
                    <div id="c7" class="accordion-collapse collapse">
                        <div class="accordion-body content-block">
                            <p>Electromart is not liable for:</p>
                            <ul>
                                <li>Indirect, incidental, or consequential damages.</li>
                                <li>Delays caused by third-party delivery services.</li>
                                <li>Errors in pricing or product descriptions.</li>
                            </ul>
                            <p>Total liability is limited to the price of the product purchased.</p>
                        </div>
                    </div>
                </div>

                <!-- Dispute Resolution -->
                <div class="accordion-item" id="disputes">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" data-bs-toggle="collapse" data-bs-target="#c8">
                            Dispute Resolution
                        </button>
                    </h2>
                    <div id="c8" class="accordion-collapse collapse">
                        <div class="accordion-body content-block">
                            <p>Any disputes arising from using Electromart will first attempt informal resolution. If unresolved, disputes will be settled in the courts of Uganda, under Ugandan law.</p>
                        </div>
                    </div>
                </div>

                <!-- Contact -->
                <div class="accordion-item" id="contact">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" data-bs-toggle="collapse" data-bs-target="#c9">
                            Contact Us
                        </button>
                    </h2>
                    <div id="c9" class="accordion-collapse collapse">
                        <div class="accordion-body content-block">
                            <p>Email: support@electromart.com</p>
                            <p>Phone: +256 700 000000</p>
                            <p>Address: Kampala, Uganda</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>


<!-- Search + Highlight -->
<script>
const input = document.getElementById("searchInput");

input.addEventListener("input", () => {
    const q = input.value.trim();
    document.querySelectorAll("mark").forEach(m => m.replaceWith(document.createTextNode(m.textContent)));

    if (!q) return;

    const regex = new RegExp(q.replace(/[-/\\^$*+?.()|[\]{}]/g, "\\$&"), "gi");

    document.querySelectorAll(".content-block").forEach(block => {
        block.innerHTML = block.innerHTML.replace(regex, m => `<mark>${m}</mark>`);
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
