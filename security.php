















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
    
/* Minimal CSS for elements Bootstrap cannot handle directly */
#backToTop { position: fixed; bottom: 30px; right: 30px; z-index: 1050; display: none; }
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



<div class="container-fluid py-4">
  <div class="row">

    <!-- Sidebar -->
    <nav class="col-lg-3 col-md-4 mb-4">
      <div class="list-group sticky-top" style="top:80px" id="toc">
        <a href="#overview" class="list-group-item list-group-item-action">Overview</a>
        <a href="#data-protection" class="list-group-item list-group-item-action">Data Protection</a>
        <a href="#encryption" class="list-group-item list-group-item-action">Encryption & Security</a>
        <a href="#user-responsibility" class="list-group-item list-group-item-action">User Responsibility</a>
        <a href="#account-protection" class="list-group-item list-group-item-action">Account Protection</a>
        <a href="#breach-response" class="list-group-item list-group-item-action">Breach Response</a>
        <a href="#best-practices" class="list-group-item list-group-item-action">Best Practices</a>
        <a href="#legal" class="list-group-item list-group-item-action">Legal & Compliance</a>
        <a href="#security-faqs" class="list-group-item list-group-item-action">FAQs</a>
        <a href="#contact-form" class="list-group-item list-group-item-action">Contact / Dispute</a>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="col-lg-9 col-md-8" id="contentArea">

      <!-- Security Badges -->
      <div class="text-center mb-5">
        <i class="bi bi-shield-lock-fill fs-1 me-3" data-bs-toggle="tooltip" title="SSL Secured"></i>
        <i class="bi bi-file-lock-fill fs-1 me-3" data-bs-toggle="tooltip" title="PCI DSS Compliant"></i>
        <i class="bi bi-shield-check fs-1 me-3" data-bs-toggle="tooltip" title="ISO Certified"></i>
        <i class="bi bi-fire fs-1" data-bs-toggle="tooltip" title="Advanced Firewalls"></i>
      </div>

      <!-- Overview -->
      <section id="overview" class="mb-5">
        <h2 class="h3 mb-3">Overview</h2>
        <div class="row row-cols-1 row-cols-md-2 g-4">
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title">24/7 Monitoring</h5>
                <p class="card-text">Continuous monitoring detects and prevents threats before they affect users.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title">HTTPS Encryption</h5>
                <p class="card-text">All traffic is encrypted with TLS to secure your information.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Data Protection -->
      <section id="data-protection" class="mb-5">
        <h2 class="h3 mb-3">Data Protection</h2>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Minimal personal data collection</li>
          <li class="list-group-item">Data shared only for fulfillment or legal obligations</li>
          <li class="list-group-item">Regular data audits and compliance reviews</li>
          <li class="list-group-item">Advanced database security</li>
        </ul>
      </section>

      <!-- Encryption -->
      <section id="encryption" class="mb-5">
        <h2 class="h3 mb-3">Encryption & Security Protocols</h2>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">SSL/TLS for web traffic</li>
          <li class="list-group-item">Password hashing with bcrypt</li>
          <li class="list-group-item">PCI DSS-compliant payment processing</li>
          <li class="list-group-item">Firewalls and intrusion detection</li>
        </ul>
      </section>

      <!-- User Responsibility -->
      <section id="user-responsibility" class="mb-5">
        <h2 class="h3 mb-3">User Responsibility</h2>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Strong, unique passwords</li>
          <li class="list-group-item">Enable 2FA</li>
          <li class="list-group-item">Never share login credentials</li>
          <li class="list-group-item">Log out from shared devices</li>
        </ul>
      </section>

      <!-- Account Protection -->
      <section id="account-protection" class="mb-5">
        <h2 class="h3 mb-3">Account Protection</h2>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Login attempt monitoring</li>
          <li class="list-group-item">Account lockout after failed attempts</li>
          <li class="list-group-item">Email alerts for suspicious activity</li>
        </ul>
      </section>

      <!-- Breach Response -->
      <section id="breach-response" class="mb-5">
        <h2 class="h3 mb-3">Breach Response</h2>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Immediate notification of affected users</li>
          <li class="list-group-item">Password resets and security measures</li>
          <li class="list-group-item">Collaboration with law enforcement</li>
        </ul>
      </section>

      <!-- Best Practices -->
      <section id="best-practices" class="mb-5">
        <h2 class="h3 mb-3">Security Best Practices</h2>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Keep software and browsers updated</li>
          <li class="list-group-item">Use password managers</li>
          <li class="list-group-item">Avoid phishing attacks</li>
          <li class="list-group-item">Regularly check account activity</li>
        </ul>
      </section>

      <!-- Legal & Compliance -->
      <section id="legal" class="mb-5">
        <h2 class="h3 mb-3">Legal & Compliance</h2>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">PCI DSS compliant for payments</li>
          <li class="list-group-item">GDPR-like principles followed</li>
          <li class="list-group-item">Adherence to Ugandan e-commerce laws</li>
        </ul>
      </section>

      <!-- FAQs -->
      <section id="security-faqs" class="mb-5">
        <h2 class="h3 mb-3">FAQs</h2>
        <div class="accordion" id="faqAccordion">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                How is my payment information secured?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
              <div class="accordion-body">Encrypted with SSL and processed via PCI DSS-compliant gateways. Card details are never stored.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                What should I do if my account is compromised?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">Contact support immediately, reset your password, and review account activity.</div>
            </div>
          </div>
        </div>
      </section>

      <!-- Contact / Dispute Form -->
      <section id="contact-form" class="mb-5">
        <h2 class="h3 mb-3">Contact / Dispute</h2>
        <form id="contactForm" class="row g-2">
          <div class="col-12"><input required class="form-control form-control-sm" placeholder="Order number (if any)" name="order"></div>
          <div class="col-12"><input required class="form-control form-control-sm" placeholder="Your email" name="email" type="email"></div>
          <div class="col-12"><textarea required class="form-control form-control-sm" placeholder="Describe your issue" name="message" rows="3"></textarea></div>
          <div class="col-12 text-end"><button class="btn btn-primary btn-sm" type="submit">Send</button></div>
        </form>
        <div id="formStatus" class="small mt-2 text-success d-none">Message sent — we will contact you within 2 business days.</div>
      </section>

    </main>
  </div>
</div>

<!-- Cookie consent banner -->
<div class="card p-3 shadow-sm bg-white position-fixed bottom-0 start-50 translate-middle-x mb-3 d-none" id="cookieBanner">
  <div class="d-flex align-items-start gap-3">
    <div class="flex-fill">
      <strong>We use cookies</strong>
      <p class="mb-1 small">ELECTROMART uses cookies to personalise content and analyse traffic.</p>
      <button class="btn btn-sm btn-primary me-2" id="acceptCookies">Accept</button>
      <button class="btn btn-sm btn-outline-secondary" id="manageCookies">Manage</button>
    </div>
    <button class="btn btn-light btn-sm" id="closeCookie">✕</button>
  </div>
</div>

<script>
// Dark mode
document.getElementById('darkModeToggle').addEventListener('click', ()=>{
  document.body.classList.toggle('bg-dark');
  document.body.classList.toggle('text-light');
});

// Back to top
const backToTop = document.getElementById('backToTop');
window.addEventListener('scroll', ()=> backToTop.style.display = window.scrollY > 200 ? 'block':'none');
backToTop.addEventListener('click', ()=> window.scrollTo({top:0, behavior:'smooth'}));

// Sidebar smooth scroll
document.querySelectorAll('.list-group-item').forEach(link=>{
  link.addEventListener('click', e=>{
    e.preventDefault();
    document.querySelector(link.getAttribute('href')).scrollIntoView({behavior:'smooth'});
  });
});

// Tooltip
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(t => new bootstrap.Tooltip(t));

// Cookie banner
(function(){
  const banner = document.getElementById('cookieBanner');
  if(!localStorage.getItem('electromart_cookies')) banner.classList.remove('d-none');
  document.getElementById('acceptCookies').addEventListener('click', ()=>{
    localStorage.setItem('electromart_cookies','accepted');
    banner.classList.add('d-none');
  });
  document.getElementById('closeCookie').addEventListener('click', ()=> banner.classList.add('d-none'));
  document.getElementById('manageCookies').addEventListener('click', ()=> alert('Manage cookies in your browser settings.'));
})();

// Contact form demo
document.getElementById('contactForm').addEventListener('submit', e=>{
  e.preventDefault();
  document.getElementById('formStatus').classList.remove('d-none');
  e.target.reset();
});



// Set copyright
document.getElementById('copyrightYear').textContent = new Date().getFullYear();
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
