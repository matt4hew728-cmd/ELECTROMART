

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

<!-- end of navbar -->


<body data-bs-spy="scroll" data-bs-target="#toc" data-bs-smooth-scroll="true"></body>
<!-- Hero -->
<div class="bg-light text-dark text-center py-5 mb-4">
  <h1 class="fw-bold">ELECTROMART PRESS & MEDIA</h1>
  <p class="lead">Stay updated with our latest press releases, media coverage, and company announcements.</p>
</div>

<!-- Search -->
<div class="container mb-4">
  <div class="input-group">
    <input type="text" id="pressSearch" class="form-control" placeholder="Search press releases...">
    <button class="btn btn-dark" type="button"><i class="bi bi-search"></i></button>
  </div>
</div>

<!-- Press Releases Section -->
<div class="container mb-5" id="pressContainer">
  <div class="row g-4" id="pressGrid">
    <!-- Press articles will be dynamically added here -->
  </div>

  <!-- Pagination -->
  <nav class="mt-4">
    <ul class="pagination justify-content-center" id="pagination">
      <!-- Pagination buttons generated via JS -->
    </ul>
  </nav>
</div>

<!-- Media Coverage Section -->
<div class="container mb-5">
  <h3 class="mb-4">Media Coverage</h3>
  <div class="row g-4" id="mediaCoverage">
    <!-- Media coverage cards will be added dynamically -->
  </div>
</div>

<!-- Modal for Read More -->
<div class="modal fade" id="pressModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-dark text-light">
        <h5 class="modal-title" id="modalTitle"></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modalContent"></div>
      <div class="modal-footer">
        <button class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<script>
// Sample data
const pressArticles = [
  {id:1, title:'ELECTROMART Launches New Smartphone Line', date:'15 Nov, 2025', comments:12, snippet:'ELECTROMART has officially launched its latest smartphone series featuring advanced AI-powered cameras...', content:'Full detailed press content for the smartphone launch. Including features, pricing, and interviews.'},
  {id:2, title:'New Electronics Store Opening in Kampala', date:'1 Nov, 2025', comments:8, snippet:'ELECTROMART expands its footprint in Uganda with the grand opening of its latest electronics store in Kampala city...', content:'Full details about the store opening, events, and offers for customers.'},
  {id:3, title:'ELECTROMART Partners with Global Tech Brands', date:'20 Oct, 2025', comments:5, snippet:'A strategic partnership has been formed with leading global electronics brands...', content:'Full details on partnership, product lines, and exclusive launches.'},
  {id:4, title:'ELECTROMART Wins Best Retailer Award', date:'5 Oct, 2025', comments:6, snippet:'ELECTROMART has been recognized as the best electronics retailer of the year...', content:'Award details, ceremony highlights, and CEO statements.'},
  {id:5, title:'Innovative Tech Workshop for Students', date:'25 Sep, 2025', comments:3, snippet:'ELECTROMART hosted a tech workshop for students to encourage innovation...', content:'Details about the workshop, attendees, and technology demonstrations.'}
];

const mediaArticles = [
  {title:'Tech Magazine Features ELECTROMART', date:'10 Oct, 2025', snippet:'ELECTROMART’s innovative product line was highlighted in Tech Magazine...', img:'https://picsum.photos/seed/media1/400/300', content:'Full media coverage article content.'},
  {title:'News Channel Covers Grand Opening', date:'5 Sep, 2025', snippet:'ELECTROMART’s new store opening attracted national media attention...', img:'https://picsum.photos/seed/media2/400/300', content:'Full news coverage content.'}
];

const articlesPerPage = 3;
let currentPage = 1;

function renderPressArticles() {
  const start = (currentPage-1)*articlesPerPage;
  const end = start+articlesPerPage;
  const grid = document.getElementById('pressGrid');
  grid.innerHTML = '';
  pressArticles.slice(start,end).forEach(article=>{
    const col = document.createElement('div');
    col.classList.add('col-md-4');
    col.innerHTML = `
      <div class="card h-100 shadow-sm">
        <img src="https://picsum.photos/seed/press${article.id}/900/400" class="card-img-top" alt="Press Image">
        <div class="card-body">
          <h5 class="card-title">${article.title}</h5>
          <p class="card-text text-muted">${article.date} • ${article.comments} Comments</p>
          <p class="card-text card-text-snippet">${article.snippet}</p>
          <button class="btn btn-outline-danger btn-sm" onclick="openModal(${article.id})">Read More</button>
        </div>
      </div>`;
    grid.appendChild(col);
  });
  renderPagination();
}

function renderPagination() {
  const totalPages = Math.ceil(pressArticles.length/articlesPerPage);
  const pagination = document.getElementById('pagination');
  pagination.innerHTML = '';

  for(let i=1;i<=totalPages;i++){
    const li = document.createElement('li');
    li.className='page-item'+(i===currentPage?' active':'');
    li.innerHTML=`<a class="page-link" href="#">${i}</a>`;
    li.addEventListener('click',e=>{
      e.preventDefault();
      currentPage=i;
      renderPressArticles();
    });
    pagination.appendChild(li);
  }
}

function openModal(id){
  const article = pressArticles.find(a=>a.id===id);
  document.getElementById('modalTitle').textContent = article.title;
  document.getElementById('modalContent').textContent = article.content;
  const modal = new bootstrap.Modal(document.getElementById('pressModal'));
  modal.show();
}

// Media coverage modal
function openMediaModal(index){
  const article = mediaArticles[index];
  document.getElementById('modalTitle').textContent = article.title;
  document.getElementById('modalContent').textContent = article.content;
  const modal = new bootstrap.Modal(document.getElementById('pressModal'));
  modal.show();
}

// Render media coverage
const mediaContainer = document.getElementById('mediaCoverage');
mediaArticles.forEach((article, index)=>{
  const col = document.createElement('div');
  col.className='col-md-6';
  col.innerHTML = `
    <div class="card shadow-sm d-flex flex-row">
      <img src="${article.img}" class="img-fluid rounded-start" alt="Media Image">
      <div class="card-body">
        <h5 class="card-title">${article.title}</h5>
        <p class="card-text text-muted">${article.date}</p>
        <p class="card-text">${article.snippet}</p>
        <button class="btn btn-outline-danger btn-sm" onclick="openMediaModal(${index})">Read More</button>
      </div>
    </div>`;
  mediaContainer.appendChild(col);
});



// Search functionality
document.getElementById('pressSearch').addEventListener('input',function(){
  const query = this.value.toLowerCase();
  const filtered = pressArticles.filter(a=>a.title.toLowerCase().includes(query)||a.snippet.toLowerCase().includes(query));
  currentPage=1;
  renderFilteredPress(filtered);
});

function renderFilteredPress(filtered){
  const grid = document.getElementById('pressGrid');
  grid.innerHTML = '';
  filtered.slice(0,articlesPerPage).forEach(article=>{
    const col = document.createElement('div');
    col.classList.add('col-md-4');
    col.innerHTML = `
      <div class="card h-100 shadow-sm">
        <img src="https://picsum.photos/seed/press${article.id}/900/400" class="card-img-top" alt="Press Image">
        <div class="card-body">
          <h5 class="card-title">${article.title}</h5>
          <p class="card-text text-muted">${article.date} • ${article.comments} Comments</p>
          <p class="card-text card-text-snippet">${article.snippet}</p>
          <button class="btn btn-outline-danger btn-sm" onclick="openModal(${article.id})">Read More</button>
        </div>
      </div>`;
    grid.appendChild(col);
  });
  document.getElementById('pagination').innerHTML='';
}

// Initial render
renderPressArticles();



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

