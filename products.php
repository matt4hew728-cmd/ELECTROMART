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
    a { text-decoration:none; color: #000; }
    .product-img { height: 300px; object-fit: cover; border-radius: .4rem; width:100%; }
    .card.product-card { cursor: default; }
    .mini-cart img { width:48px; height:48px; object-fit:cover; border-radius:.3rem; }
    .badge-cart { font-size:.75rem; padding:.35rem .5rem; }
    .carousel-item img { border-radius: .5rem; }
    html, body { overflow-x: hidden; }
    .footer-payment img { max-width: 60px; width: 100%; height: auto; object-fit: contain; }
    .bg-danger form input { min-width: 200px; }
    .bg-danger h3 { white-space: nowrap; }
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
          <span id="cartCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark">0</span>
        </div>
      </button>
      <ul id="mini-cart" class="dropdown-menu dropdown-menu-end p-2 mini-cart">
        <li class="text-center text-muted">Cart is empty</li>
      </ul>
    </div>
  </div>
<main>
  <!-- Category & Search -->
  <div class="container py-3 d-flex gap-3 flex-wrap">
    <select id="category-filter" class="form-select w-auto">
      <option value="All">All Products</option>
      <option value="Laptops">Computers</option>
      <option value="Phones">Phones</option>
      <option value="Headphones">Audio</option>
      <option value="Keyboards">Keyboard</option>
    </select>

    <input type="search" id="product-search" class="form-control flex-grow-1" placeholder="Search products...">
  </div>

  <!-- Product Grid -->
  <div class="container">
    <div id="product-list" class="row g-4"></div>
  </div>

  <!-- Product Modal -->
  <div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body p-0">
          <div class="row g-0">
            <div class="col-md-6 p-3">
              <div id="productCarousel" class="carousel slide" data-bs-ride="false">
                <div class="carousel-indicators" id="carousel-indicators"></div>
                <div class="carousel-inner" id="carousel-inner"></div>
                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                  <span class="carousel-control-next-icon"></span>
                </button>
              </div>
            </div>

            <div class="col-md-6 p-4">
              <h3 id="modalProductName" class="fw-bold"></h3>
              <div class="text-muted small mb-2" id="modalProductCategory"></div>
              <p id="modalProductDesc"></p>
              <div class="mb-3 fw-bold" id="modalPrice"></div>
              <dl class="row small" id="modalSpecs"></dl>

              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="input-group w-auto">
                  <button class="btn btn-outline-secondary" id="modalQtyMinus" type="button">-</button>
                  <input id="modalQty" type="number" min="1" value="1" class="form-control text-center" style="width:70px;">
                  <button class="btn btn-outline-secondary" id="modalQtyPlus" type="button">+</button>
                </div>

                <button id="modalAddToCart" class="btn btn-primary">Add to Cart</button>
                <button id="modalSave" class="btn btn-outline-warning">Save Item</button>
                <button id="modalBuyNow" class="btn btn-success">Buy Now</button>
              </div>
            </div>

          </div>
        </div>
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
  <div>
 <button id="backToTop" class="btn btn-danger position-fixed bottom-0 end-0 btn-lg rounded-circle m-3 text-light">
    <i class="bi bi-arrow-up"></i>
  </button>

  </div>
 </main>
  <!-- JS -->
   <script>
// Get the button
const backToTopBtn = document.getElementById("backToTop");

// When the user clicks the button, scroll to the top smoothly
backToTopBtn.addEventListener("click", () => {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
});

// Optional: Show button only when user scrolls down
window.addEventListener("scroll", () => {
    if (window.scrollY > 200) {
        backToTopBtn.style.display = "block";
    } else {
        backToTopBtn.style.display = "none";
    }
});
</script>
  <script>
    // Dark mode toggle
    document.getElementById('darkModeToggle').addEventListener('click', () => {
      document.body.classList.toggle('bg-dark');
      document.body.classList.toggle('text-light');
    });

    /*************** DATA ***************/
    
  
<?php
// Make sure $conn is connected before this script
if($conn->connect_error){
    echo "const products = [];";
} else {
    $result = $conn->query("SELECT * FROM electromart_products");
    $jsArray = [];
    while($row = $result->fetch_assoc()){
        $jsArray[] = [
            'id' => 'p-'.$row['id'],  // prefix to avoid numeric-only IDs in JS
            'name' => $row['name'],
            'priceUSD' => floatval($row['price']),
            'images' => [$row['image']],  // currently single image
            'category' => $row['category'],
            'short' => $row['description'],
            'sku' => 'SKU-'.$row['id'],
            'specs' => json_decode($row['specs'] ?? '{}', true)  // optional JSON specs from DB
        ];
    }
    echo "const products = " . json_encode($jsArray, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ";";
}
?>
console.log(products); // test: prints products fetched from DB


    /*************** CART ***************/
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    function saveCart() {
      localStorage.setItem('cart', JSON.stringify(cart));
      renderMiniCart();
      renderCartCount();
    }

    function renderCartCount(){
      const el = document.getElementById('cartCount');
      const total = cart.reduce((s,i)=> s + (i.quantity || 0), 0);
      el.textContent = total;
    }

    function renderMiniCart(){
      const mini = document.getElementById('mini-cart');
      mini.innerHTML = '';
      if(!cart || cart.length === 0){
        mini.innerHTML = '<li class="text-center text-muted">Cart is empty</li>';
        return;
      }
      cart.forEach((it, idx) => {
        const li = document.createElement('li');
        li.className = 'd-flex justify-content-between align-items-center mb-2';
        li.innerHTML = `
          <div class="d-flex gap-2 align-items-center">
            <img src="${it.img}" alt="${it.name}">
            <div>
              <div class="small fw-semibold">${it.name}</div>
              <div class="small text-muted">x${it.quantity} • $${(it.price * it.quantity).toFixed(2)}</div>
            </div>
          </div>
          <div>
            <button class="btn btn-sm btn-outline-danger mini-remove" data-idx="${idx}"><i class="bi bi-trash"></i></button>
          </div>
        `;
        mini.appendChild(li);
      });

      const total = cart.reduce((s,i)=> s + (i.price * i.quantity), 0);
      const footer = document.createElement('li');
      footer.className = 'mt-2';
      footer.innerHTML = `
        <div class="d-flex justify-content-between align-items-center">
          <div><strong>Total:</strong></div>
          <div><strong>$${total.toFixed(2)}</strong></div>
        </div>
        <div class="d-grid mt-2">
          <a href="cart.html" class="btn btn-dark btn-sm">View Cart</a>
        </div>
      `;
      mini.appendChild(document.createElement('hr'));
      mini.appendChild(footer);

      mini.querySelectorAll('.mini-remove').forEach(btn => {
        btn.addEventListener('click', () => {
          const i = parseInt(btn.dataset.idx);
          cart.splice(i,1);
          saveCart();
        });
      });
    }

    function addToCart(productId, qty = 1){
      const p = products.find(x => x.id === productId);
      if(!p) return;
      const existing = cart.find(i => i.id === p.id);
      if(existing) existing.quantity += qty;
      else cart.push({ id: p.id, name: p.name, price: p.priceUSD, quantity: qty, img: p.images[0] });
      saveCart();
    }

    /*************** RENDER PRODUCTS ***************/
    function renderProducts(){
      const list = document.getElementById('product-list');
      list.innerHTML = '';
      const cat = document.getElementById('category-filter').value.toLowerCase();
      const search = (document.getElementById('product-search').value || '').toLowerCase();

      const filtered = products.filter(p => {
        const matchesCat = (cat === 'all') || (p.category && p.category.toLowerCase() === cat);
        const matchesSearch = p.name.toLowerCase().includes(search) || p.short.toLowerCase().includes(search);
        return matchesCat && matchesSearch;
      });

      filtered.forEach(p => {
        const col = document.createElement('div'); col.className = 'col-sm-6 col-md-4 col-lg-3';
        const card = document.createElement('div'); card.className = 'card product-card h-100';
        const img = document.createElement('img'); img.src = p.images[0]; img.className = 'product-img'; img.alt = p.name;
        const body = document.createElement('div'); body.className = 'card-body d-flex flex-column';
        const title = document.createElement('h6'); title.className = 'card-title fw-semibold'; title.textContent = p.name;
        const descr = document.createElement('p'); descr.className = 'small text-muted mb-2'; descr.textContent = p.short;
        const priceRow = document.createElement('div'); priceRow.className = 'mt-auto d-flex justify-content-between align-items-center';
        const price = document.createElement('div'); price.className = 'fw-bold'; price.textContent = '$' + p.priceUSD;
        const btnGroup = document.createElement('div');
        const addBtn = document.createElement('button'); addBtn.className = 'btn btn-success btn-sm add-to-cart-btn'; addBtn.textContent = 'Add to Cart';
        addBtn.dataset.id = p.id;
        const viewBtn = document.createElement('button'); viewBtn.className = 'btn btn-outline-secondary btn-sm ms-2 view-details-btn'; viewBtn.textContent = 'View';
        viewBtn.dataset.id = p.id;

        img.addEventListener('click', ()=> openModalById(p.id));
        addBtn.addEventListener('click', ()=> {
          addToCart(p.id, 1);
          addBtn.textContent = 'Added';
          setTimeout(()=> addBtn.textContent = 'Add to Cart', 700);
        });
        viewBtn.addEventListener('click', ()=> openModalById(p.id));

        btnGroup.appendChild(addBtn);
        btnGroup.appendChild(viewBtn);
        priceRow.appendChild(price);
        priceRow.appendChild(btnGroup);

        body.appendChild(title); body.appendChild(descr); body.appendChild(priceRow);
        card.appendChild(img); card.appendChild(body);
        col.appendChild(card);
        list.appendChild(col);
      });
    }

    /*************** PRODUCT MODAL ***************/
    function openModalById(id){
      const p = products.find(x => x.id === id);
      if(!p) return;
      const modal = new bootstrap.Modal(document.getElementById('productModal'));
      document.getElementById('modalProductName').textContent = p.name;
      document.getElementById('modalProductCategory').textContent = p.category;
      document.getElementById('modalProductDesc').textContent = p.short;
      document.getElementById('modalPrice').textContent = '$' + p.priceUSD;
      const specsDl = document.getElementById('modalSpecs'); specsDl.innerHTML = '';
      for(const [k,v] of Object.entries(p.specs)){
        const dt = document.createElement('dt'); dt.className='col-4'; dt.textContent = k;
        const dd = document.createElement('dd'); dd.className='col-8'; dd.textContent = v;
        specsDl.appendChild(dt); specsDl.appendChild(dd);
      }

      const carouselIndicators = document.getElementById('carousel-indicators');
      const carouselInner = document.getElementById('carousel-inner');
      carouselIndicators.innerHTML = '';
      carouselInner.innerHTML = '';
      p.images.forEach((img, idx)=>{
        const btn = document.createElement('button'); btn.type='button'; btn.setAttribute('data-bs-target','#productCarousel'); btn.setAttribute('data-bs-slide-to',idx); if(idx===0) btn.className='active';
        carouselIndicators.appendChild(btn);
        const div = document.createElement('div'); div.className='carousel-item'+(idx===0?' active':'');
        const image = document.createElement('img'); image.src=img; image.className='d-block w-100'; div.appendChild(image);
        carouselInner.appendChild(div);
      });

      const qtyInput = document.getElementById('modalQty'); qtyInput.value=1;
      document.getElementById('modalQtyPlus').onclick = ()=> qtyInput.value = parseInt(qtyInput.value)+1;
      document.getElementById('modalQtyMinus').onclick = ()=> { let v=parseInt(qtyInput.value); if(v>1) qtyInput.value=v-1; };

      document.getElementById('modalAddToCart').onclick = ()=> {
        addToCart(p.id, parseInt(qtyInput.value));
        modal.hide();
      };

      modal.show();
    }

    document.getElementById('category-filter').addEventListener('change', renderProducts);
    document.getElementById('product-search').addEventListener('input', renderProducts);

    renderProducts();
    renderCartCount();
    renderMiniCart();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
