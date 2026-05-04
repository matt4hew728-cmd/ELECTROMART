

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


<!-- Page Title -->
    <h1 class="text-center fw-bold text-dark mb-4">ABOUT US</h1>

    <!-- Tabs -->
    <ul class="nav nav-tabs justify-content-center" id="aboutTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active text-danger " id="development-tab" data-bs-toggle="tab" data-bs-target="#development" type="button" role="tab">Development</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link text-dark" id="team-tab" data-bs-toggle="tab" data-bs-target="#team" type="button" role="tab">Qualified team</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link text-dark" id="strategy-tab" data-bs-toggle="tab" data-bs-target="#strategy" type="button" role="tab">Strategy</button>
      </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content bg-white border mt-3 p-4" id="aboutTabsContent">
      <div class="tab-pane fade show active" id="development" role="tabpanel">
        <p>
          Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, <em>consectetur</em>, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source.
        </p>
        <p>
          Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of “de Finibus Bonorum et Malorum” (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, “Lorem ipsum dolor sit amet..”, comes from a line in section 1.10.32.
        </p>
        <p>
          The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from “de Finibus Bonorum et Malorum” by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.
        </p>
      </div>
      <div class="tab-pane fade" id="team" role="tabpanel">
        <p>
          Our qualified team includes experts in software engineering, infrastructure, and client support. We prioritize collaboration, precision, and continuous learning to deliver exceptional results.
        </p>
      </div>
      <div class="tab-pane fade" id="strategy" role="tabpanel">
        <p>
          Our strategy is built on innovation, reliability, and long-term partnerships. We align technology with business goals to create scalable, secure, and future-ready solutions.
        </p>
      </div>
    </div>
  </div>


 <div class="container-fluid">
    <div class="row min-vh-100">
      
      <!-- Left Section -->
      <div class="col-md-6 d-flex flex-column justify-content-center p-5 bg-secondary bg-opacity-10">
        <h1 class="text-uppercase fw-bold text-dark">Inspiration, Innovation, and Opportunities.</h1>
        <p class="mt-3 text-dark">
          At ElectroNova, we redefine how electronics empower modern life. From smart devices to industrial-grade components, our mission is to deliver cutting-edge solutions that inspire innovation and unlock new opportunities.
        </p>

        <div class="accordion mt-4" id="accordionElectro">
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingVision">
              <button class="accordion-button text-danger" type="button" data-bs-toggle="collapse" data-bs-target="#collapseVision" aria-expanded="true" aria-controls="collapseVision">
                Business's vision
              </button>
            </h2>
            <div id="collapseVision" class="accordion-collapse collapse show" aria-labelledby="headingVision" data-bs-parent="#accordionElectro">
              <div class="accordion-body text-dark">
                Our vision is to become the global benchmark for electronic innovation. We aim to bridge the gap between emerging technologies and everyday applications, making electronics smarter, more sustainable, and accessible to all. Whether it's IoT, AI-integrated devices, or high-efficiency power systems, we lead with purpose and precision.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header" id="headingMission">
              <button class="accordion-button collapsed text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMission" aria-expanded="false" aria-controls="collapseMission">
                Our mission
              </button>
            </h2>
            <div id="collapseMission" class="accordion-collapse collapse" aria-labelledby="headingMission" data-bs-parent="#accordionElectro">
              <div class="accordion-body text-dark">
                We are committed to delivering reliable, high-performance electronics that meet the demands of modern consumers and industries. Our mission includes:
                <ul class="mt-2">
                  <li>Designing intuitive, energy-efficient devices</li>
                  <li>Providing scalable solutions for smart homes and factories</li>
                  <li>Ensuring quality through rigorous testing and compliance</li>
                  <li>Supporting innovation through R&D and customer feedback</li>
                </ul>
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header" id="headingSupport">
              <button class="accordion-button collapsed text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSupport" aria-expanded="false" aria-controls="collapseSupport">
                Our support
              </button>
            </h2>
            <div id="collapseSupport" class="accordion-collapse collapse" aria-labelledby="headingSupport" data-bs-parent="#accordionElectro">
              <div class="accordion-body text-dark">
                We offer 24/7 technical support, product documentation, and live chat assistance to ensure our customers get the most out of their electronics. Our support team is trained to handle everything from troubleshooting to integration guidance across platforms and devices.
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Section -->
      <div class="col-md-6 d-flex align-items-center justify-content-center bg-danger bg-opacity-25 p-5">
        <img src="07.11.2025_22.18.45_REC.png" alt="Electronics Business Illustration" class="img-fluid">
      </div>

    </div>
  </div>

  <div class="container py-5">
    <div class="row row-cols-1 row-cols-md-3 g-4 text-center">

      <!-- Submit a Task -->
      <div class="col">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body">
            <div class="text-danger fs-1 mb-3">
              <i class="fa-solid fa-square-check"></i>
            </div>
            <h5 class="card-title text-uppercase">Submit a Task</h5>
            <p class="card-text text-muted">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus.</p>
          </div>
        </div>
      </div>

      <!-- Send Message -->
      <div class="col">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body">
            <div class="text-danger fs-1 mb-3">
              <i class="fa-solid fa-comment-dots"></i>
            </div>
            <h5 class="card-title text-uppercase">Send Message</h5>
            <p class="card-text text-muted">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus.</p>
          </div>
        </div>
      </div>

      <!-- Trusted Experience -->
      <div class="col">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body">
            <div class="text-danger fs-1 mb-3">
              <i class="fa-solid fa-user-check"></i>
            </div>
            <h5 class="card-title text-uppercase">Trusted Experience</h5>
            <p class="card-text text-muted">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus.</p>
          </div>
        </div>
      </div>

    </div>
  </div>

    <section class="bg-secondary bg-opacity-10 text-danger py-5">
    <div class="container text-center">
      <div class="row justify-content-center">
        <div class="col-6 col-md-3 mb-4">
          <h2 class="display-5 fw-bold counter" data-target="18">0</h2>
          <p class="mb-0">years</p>
        </div>
        <div class="col-6 col-md-3 mb-4">
          <h2 class="display-5 fw-bold counter" data-target="200">0</h2>
          <p class="mb-0">Employee</p>
        </div>
        <div class="col-6 col-md-3 mb-4">
          <h2 class="display-5 fw-bold counter" data-target="85">0</h2>
          <p class="mb-0">Page views</p>
        </div>
        <div class="col-6 col-md-3 mb-4">
          <h2 class="display-5 fw-bold counter" data-target="27">0</h2>
          <p class="mb-0">Awards</p>
        </div>
      </div>
    </div>
  </section>


   <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8 text-center">
        <h2 class="mb-4">ABOUT US INFO</h2>
        <p class="lead">
          It is a long-established fact that a reader will be distracted by the readable content of a page when looking at its layout.
          The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using ‘Content here’.
        </p>
        <a href="/contact" class="btn btn-danger btn-lg mt-3">CLICK HERE TO CONTACT US</a>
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













   