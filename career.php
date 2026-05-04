
   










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




  
  <!-- Hero Section -->
<div class="bg-light text-dark text-center py-5">
  <h1 class="fw-bold">Join Our Team at ELECTROMART</h1>
  <p class="lead">Shape the future of electronics retail. Explore our opportunities and grow your career.</p>
  <a href="#jobs" class="btn btn-warning btn-lg mt-3">View Open Positions</a>
</div>

<!-- Filters -->
<div class="container py-4">
  <div class="row g-2 justify-content-center mb-3">
    <div class="col-md-4">
      <input type="text" id="job-search" class="form-control" placeholder="Search jobs by title or keyword">
    </div>
    <div class="col-md-3">
      <select id="filter-location" class="form-select">
        <option value="All">All Locations</option>
        <option value="Kampala">Kampala, Uganda</option>
        <option value="Remote">Remote</option>
      </select>
    </div>
    <div class="col-md-3">
      <select id="filter-type" class="form-select">
        <option value="All">All Types</option>
        <option value="Full-time">Full-time</option>
        <option value="Part-time">Part-time</option>
        <option value="Internship">Internship</option>
      </select>
    </div>
  </div>

  <!-- Department Tabs -->
  <ul class="nav nav-tabs justify-content-center mb-4" id="deptTabs">
    <li class="nav-item"><a class="nav-link active tab-btn" data-dept="All">All</a></li>
    <li class="nav-item"><a class="nav-link tab-btn" data-dept="IT">IT</a></li>
    <li class="nav-item"><a class="nav-link tab-btn" data-dept="Operations">Operations</a></li>
    <li class="nav-item"><a class="nav-link tab-btn" data-dept="Marketing">Marketing</a></li>
    <li class="nav-item"><a class="nav-link tab-btn" data-dept="Customer Support">Customer Support</a></li>
  </ul>

  <!-- Job Listings -->
  <div class="row g-4" id="job-listings" style="min-height:200px;"></div>
</div>

<!-- Job Details Modal -->
<div class="modal fade" id="jobModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-dark text-light">
        <h5 class="modal-title" id="jobModalTitle"></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>Location:</strong> <span id="jobModalLocation"></span></p>
        <p><strong>Department:</strong> <span id="jobModalDepartment"></span></p>
        <p><strong>Job Type:</strong> <span id="jobModalType"></span></p>
        <p id="jobModalDesc"></p>
        <div class="d-grid">
          <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#applyModal" id="jobModalApplyBtn" data-bs-dismiss="modal">Apply Now</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Apply Modal -->
<div class="modal fade" id="applyModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-dark text-light">
        <h5 class="modal-title">Apply for Position</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="applyForm">
          <div class="mb-3">
            <label for="applicantName" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="applicantName" required>
          </div>
          <div class="mb-3">
            <label for="applicantEmail" class="form-label">Email</label>
            <input type="email" class="form-control" id="applicantEmail" required>
          </div>
          <div class="mb-3">
            <label for="applicantResume" class="form-label">Upload Resume</label>
            <input type="file" class="form-control" id="applicantResume" accept=".pdf,.doc,.docx" required>
          </div>
          <input type="hidden" id="jobTitle">
          <button type="submit" class="btn btn-danger">Submit Application</button>
        </form>
      </div>
    </div>
  </div>
</div>


   
<script>
const jobs=[
  {title:'Front-End Developer', location:'Kampala', department:'IT', type:'Full-time', desc:'Build and maintain website and product pages.'},
  {title:'Back-End Developer', location:'Kampala', department:'IT', type:'Full-time', desc:'Develop server-side APIs and database solutions.'},
  {title:'Warehouse Manager', location:'Kampala', department:'Operations', type:'Full-time', desc:'Oversee inventory and shipping operations.'},
  {title:'Logistics Coordinator', location:'Kampala', department:'Operations', type:'Full-time', desc:'Coordinate deliveries and stock movements.'},
  {title:'Customer Support Rep', location:'Remote', department:'Customer Support', type:'Part-time', desc:'Assist customers with inquiries and returns.'},
  {title:'Technical Support Specialist', location:'Remote', department:'Customer Support', type:'Full-time', desc:'Resolve technical issues for customers.'},
  {title:'Digital Marketing Specialist', location:'Kampala', department:'Marketing', type:'Full-time', desc:'Manage campaigns and social media.'},
  {title:'Marketing Intern', location:'Remote', department:'Marketing', type:'Internship', desc:'Support marketing team with campaigns.'},
  {title:'Intern - Web Development', location:'Remote', department:'IT', type:'Internship', desc:'Assist IT team with web tasks.'}
];

function renderJobs(dept='All'){
  const container=document.getElementById('job-listings');
  container.innerHTML='';
  const search=document.getElementById('job-search').value.toLowerCase();
  const locFilter=document.getElementById('filter-location').value;
  const typeFilter=document.getElementById('filter-type').value;

  jobs.filter(job=>{
    return (dept==='All'||job.department===dept) &&
           (locFilter==='All'||job.location===locFilter) &&
           (typeFilter==='All'||job.type===typeFilter) &&
           job.title.toLowerCase().includes(search);
  }).forEach(job=>{
    const col=document.createElement('div');
    col.className='col-md-6 col-lg-4';
    col.innerHTML=`
      <div class="card h-100 shadow-sm">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title fw-bold">${job.title}</h5>
          <p class="card-text mb-1"><strong>Location:</strong> ${job.location}</p>
          <p class="card-text"><strong>Department:</strong> ${job.department}</p>
          <p class="card-text"><strong>Type:</strong> ${job.type}</p>
          <div class="mt-auto">
            <button class="btn btn-warning w-100 apply-btn" data-job="${job.title}" data-bs-toggle="modal" data-bs-target="#applyModal">Apply Now</button>
          </div>
        </div>
      </div>`;
    container.appendChild(col);

    col.querySelector('.card').addEventListener('click', e=>{
      if(!e.target.classList.contains('apply-btn')){
        document.getElementById('jobModalTitle').textContent=job.title;
        document.getElementById('jobModalLocation').textContent=job.location;
        document.getElementById('jobModalDepartment').textContent=job.department;
        document.getElementById('jobModalType').textContent=job.type;
        document.getElementById('jobModalDesc').textContent=job.desc;
        document.getElementById('jobModalApplyBtn').dataset.job=job.title;
        new bootstrap.Modal(document.getElementById('jobModal')).show();
      }
    });
  });

  document.querySelectorAll('.apply-btn').forEach(btn=>{
    btn.addEventListener('click', e=>{
      document.getElementById('jobTitle').value=e.target.dataset.job;
    });
  });
}

// Tabs
document.querySelectorAll('.tab-btn').forEach(tab=>{
  tab.addEventListener('click', ()=>{
    document.querySelectorAll('.tab-btn').forEach(t=>t.classList.remove('active'));
    tab.classList.add('active');
    renderJobs(tab.dataset.dept);
  });
});

// Filters
document.getElementById('job-search').addEventListener('input',()=>renderJobs(document.querySelector('.tab-btn.active').dataset.dept));
document.getElementById('filter-location').addEventListener('change',()=>renderJobs(document.querySelector('.tab-btn.active').dataset.dept));
document.getElementById('filter-type').addEventListener('change',()=>renderJobs(document.querySelector('.tab-btn.active').dataset.dept));

// Apply form
document.getElementById('applyForm').addEventListener('submit', e=>{
  e.preventDefault();
  const name=document.getElementById('applicantName').value;
  const email=document.getElementById('applicantEmail').value;
  const job=document.getElementById('jobTitle').value;
  const applications=JSON.parse(localStorage.getItem('applications')||'[]');
  applications.push({name,email,job,date:new Date().toISOString()});
  localStorage.setItem('applications',JSON.stringify(applications));
  alert(`Thank you ${name}! Your application for "${job}" has been submitted.`);
  document.getElementById('applyForm').reset();
  bootstrap.Modal.getInstance(document.getElementById('applyModal')).hide();
});

// Initial render
renderJobs();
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
