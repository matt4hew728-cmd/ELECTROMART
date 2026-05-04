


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
    

        .checkout-img{
            width:70px;
            height:70px;
            object-fit:cover;
            border-radius:.4rem;
        }
        .form-check-label img {
            margin-right: 6px;
        }
    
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













<!-- CHECKOUT PAGE -->
<div class="container my-5">
    <h2 class="fw-bold mb-4">Checkout</h2>

    <div class="row">
        <!-- LEFT: ORDER SUMMARY -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header bg-dark text-white fw-bold">Order Summary</div>
                <div class="card-body" id="checkout-items">
                    <p class="text-muted">Loading cart...</p>
                </div>
            </div>
        </div>

        <!-- RIGHT: PAYMENT SUMMARY -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-dark text-white fw-bold">Payment Summary</div>
                <div class="card-body">

                    <div class="d-flex justify-content-between">
                        <span>Subtotal:</span>
                        <span id="subtotal">$0.00</span>
                    </div>

                    <div class="d-flex justify-content-between mt-2">
                        <span>Discount:</span>
                        <span id="discount">$0.00</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total:</span>
                        <span id="total">$0.00</span>
                    </div>

                    <!-- PAYMENT METHODS (BEST OPTION) -->
                    <hr>

                    <h6 class="fw-bold mt-3">Choose Payment Method</h6>

                    <div class="form-check mt-2">
                        <input class=" form-check-input" type="radio" name="payment" id="payCard">
                        <label class="form-check-label" for="payCard">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" height="25">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" height="25">
                            Credit / Debit Card
                        </label>
                    </div>

                    <div class="form-check mt-2">
                        <input class="form-check-input" type="radio" name="payment" id="payPaypal">
                        <label class="form-check-label" for="payPaypal">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" height="25">
                            PayPal
                        </label>
                    </div>

                    <div class="form-check mt-2">
                        <input class="form-check-input" type="radio" name="payment" id="payMomo">
                        <label class="form-check-label" for="payMomo">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/MTN_Mobile_Money_logo.png" height="25">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Airtel_Money.png" height="25">
                            Mobile Money (MTN / Airtel)
                        </label>
                    </div>

                    <!-- PLACE ORDER BUTTON -->
                    <button class="btn btn-danger w-100 mt-4" id="placeOrderBtn">Place Order</button>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- REST OF FOOTER (unchanged, keeping your original code) -->
<!-- newsletter + footer + scripts remain the same -->
 

<script>
/*** LOAD CART ***/
let cart = JSON.parse(localStorage.getItem('cart')) || [];

/*** RENDER CHECKOUT ***/
function renderCheckout(){
    const box = document.getElementById('checkout-items');
    box.innerHTML = "";

    if(cart.length === 0){
        box.innerHTML = `<p class="text-muted">Your cart is empty. <a href="products.html">Continue shopping</a></p>`;
        return;
    }

    cart.forEach((item)=>{
        box.innerHTML += `
        <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
            <div class="d-flex gap-3 align-items-center">
                <img src="${item.img}" class="checkout-img">
                <div>
                    <div class="fw-semibold">${item.name}</div>
                    <div class="text-muted small">Qty: ${item.quantity}</div>
                </div>
            </div>
            <div class="fw-bold">$${(item.price * item.quantity).toFixed(2)}</div>
        </div>`;
    });

    calculateTotals();
}

/*** CALCULATE TOTALS ***/
function calculateTotals(){
    let subtotalVal = cart.reduce((sum, item)=> sum + (item.price * item.quantity), 0);
    let totalVal = subtotalVal;

    document.getElementById("subtotal").textContent = `$${subtotalVal.toFixed(2)}`;
    document.getElementById("discount").textContent = `$0.00`;
    document.getElementById("total").textContent = `$${totalVal.toFixed(2)}`;
}

/*** PLACE ORDER ***/
document.getElementById("placeOrderBtn").addEventListener("click", ()=>{

    const selectedPayment = document.querySelector("input[name='payment']:checked");

    if(!selectedPayment){
        alert("Please select a payment method!");
        return;
    }

    if(cart.length === 0){
        alert("Your cart is empty.");
        return;
    }

    alert("Order placed successfully!");

    cart = [];
    localStorage.setItem("cart", JSON.stringify(cart));

    window.location.href = "index.html";
});

/*** INIT ***/
renderCheckout();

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
