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




  
<div class="container py-4">

  <!-- PROFILE HEADER -->
  <div class="card mb-4">
    <div class="card-body d-flex align-items-center">
      <img id="profilePic" src="https://via.placeholder.com/100" class="rounded-circle me-3" width="100">
      <div>
        <h4 id="userName" class="fw-bold">Mathew Byarugaba</h4>
        <p id="userEmail" class="text-muted">example@gmail.com</p>
        <label class="btn btn-danger btn-sm">
          Change Photo
          <input type="file" id="photoUpload" hidden>
        </label>
      </div>
    </div>
  </div>

  <!-- TABS -->
  <ul class="nav nav-tabs mb-4" id="accountTabs">
    <li class="nav-item">
      <a class="nav-link active" data-bs-toggle="tab" href="#dashboard">DASHBOARD</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-dark" data-bs-toggle="tab" href="#orders">ORDERS</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-dark" data-bs-toggle="tab" href="#saved">SAVE ITEMS</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-dark" data-bs-toggle="tab" href="#addresses">ADDRESSES</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-dark" data-bs-toggle="tab" href="#settings">SETTINGS</a>
    </li>
    <li class="nav-item ms-auto">
      <a class="nav-link text-danger" data-bs-toggle="modal" data-bs-target="#logoutModal">LOG OUT</a>
    </li>
  </ul>

  <div class="tab-content">

    <!-- DASHBOARD -->
    <div class="tab-pane fade show active" id="dashboard">
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="card text-center p-3">
            <h6 class="fw-bold">Total Orders</h6>
            <h3 id="totalOrders" class="text-danger fw-bold">0</h3>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center p-3">
            <h6 class="fw-bold">Saved Items</h6>
            <h3 id="savedCount" class="text-danger fw-bold">0</h3>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center p-3">
            <h6 class="fw-bold">Pending Deliveries</h6>
            <h3 id="pendingOrders" class="text-danger fw-bold">0</h3>
          </div>
        </div>
      </div>

      <!-- Activity Log -->
      <div class="card">
        <div class="card-header fw-bold">Recent Activity</div>
        <div class="card-body">
          <ul id="activityLog" class="list-group"></ul>
        </div>
      </div>
    </div>

    <!-- ORDERS -->
    <div class="tab-pane fade" id="orders">
      <div id="ordersList"></div>
    </div>

    <!-- SAVED ITEMS -->
    <div class="tab-pane fade" id="saved">
      <div id="savedItems" class="row g-3"></div>
    </div>

    <!-- ADDRESSES -->
    <div class="tab-pane fade" id="addresses">
      <ul id="addressList" class="list-group mb-3"></ul>
      <input type="text" id="newAddress" class="form-control mb-2" placeholder="Add new address">
      <button id="addAddressBtn" class="btn btn-primary btn-sm">Add Address</button>
    </div>

    <!-- SETTINGS -->
    <div class="tab-pane fade" id="settings">
      <div class="card mb-3">
        <div class="card-header fw-bold">Profile Info</div>
        <div class="card-body">
          <form id="profileForm">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" id="fullName">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" id="email">
              </div>
              <button class="btn btn-primary">Save Profile</button>
            </div>
          </form>
        </div>
      </div>

      <div class="card mb-3">
        <div class="card-header fw-bold">Change Password</div>
        <div class="card-body">
          <form id="passwordForm">
            <input type="password" id="currentPassword" class="form-control mb-2" placeholder="Current Password">
            <input type="password" id="newPassword" class="form-control mb-2" placeholder="New Password">
            <input type="password" id="confirmPassword" class="form-control mb-2" placeholder="Confirm Password">
            <button class="btn btn-warning btn-sm">Update Password</button>
          </form>
        </div>
      </div>

      <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">Delete Account</button>

    </div>

  </div>
</div>

<!-- LOGOUT MODAL -->
<div class="modal fade" id="logoutModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="fw-bold">Logout</h5></div>
      <div class="modal-body">Are you sure you want to logout?</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button id="logoutBtn" class="btn btn-danger">Logout</button>
      </div>
    </div>
  </div>
</div>

<!-- DELETE ACCOUNT MODAL -->
<div class="modal fade" id="deleteModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="fw-bold">Delete Account</h5></div>
      <div class="modal-body text-danger">This action cannot be undone.</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button id="deleteAccountBtn" class="btn btn-danger">Delete Permanently</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ---------- LOCAL STORAGE SIMULATION ----------

// Default Data
if(!localStorage.getItem("user")){
  localStorage.setItem("user", JSON.stringify({
    name:"Mathew Byarugaba",
    email:"example@gmail.com",
    profilePic:"",
    addresses:["Kampala City Centre, Plot 11","Ntinda Business Park"],
    orders:[
      {id: "1001", items:["Samsung A34","Fast Delivery"], total:325, status:"Delivered"},
      {id: "1002", items:["HP Laptop 14"], total:500, status:"Pending"}
    ],
    savedItems:[
      {name:"Sony Headphones", price:40},
      {name:"Smart Watch Pro", price:55}
    ],
    activity:[]
  }));
}

// Load user data
let user = JSON.parse(localStorage.getItem("user"));

// Profile info
document.getElementById("userName").textContent = user.name;
document.getElementById("userEmail").textContent = user.email;
document.getElementById("fullName").value = user.name;
document.getElementById("email").value = user.email;
if(user.profilePic) document.getElementById("profilePic").src = user.profilePic;

// Dashboard counts
document.getElementById("totalOrders").textContent = user.orders.length;
document.getElementById("pendingOrders").textContent = user.orders.filter(o=>o.status=="Pending").length;
document.getElementById("savedCount").textContent = user.savedItems.length;
document.getElementById("cartCount").textContent = 0;

// Activity Log
function updateActivity(){
  let list = document.getElementById("activityLog");
  list.innerHTML="";
  user.activity.slice(-5).reverse().forEach(act=>{
    let li = document.createElement("li");
    li.classList.add("list-group-item");
    li.textContent=act;
    list.appendChild(li);
  });
}

// Orders List
function renderOrders(){
  let container = document.getElementById("ordersList");
  container.innerHTML="";
  user.orders.forEach(o=>{
    let card = document.createElement("div");
    card.classList.add("card","mb-3");
    card.innerHTML = `
      <div class="card-body">
        <h5 class="fw-bold">Order #${o.id} - <span class="badge ${o.status=="Delivered"?"bg-success":"bg-warning"}">${o.status}</span></h5>
        <ul class="list-group mb-2">${o.items.map(i=>`<li class="list-group-item">${i}</li>`).join("")}</ul>
        <strong>Total:</strong> $${o.total}
      </div>
    `;
    container.appendChild(card);
  });
}

// Saved Items
function renderSaved(){
  let container = document.getElementById("savedItems");
  container.innerHTML="";
  user.savedItems.forEach((item,i)=>{
    let col = document.createElement("div");
    col.classList.add("col-md-4");
    col.innerHTML = `
      <div class="card h-100">
        <img src="https://via.placeholder.com/200" class="card-img-top">
        <div class="card-body">
          <h6 class="fw-bold">${item.name}</h6>
          <p class="text-muted">$${item.price}</p>
          <button class="btn btn-primary w-100 btn-sm" onclick="addToCart(${i})">Add to Cart</button>
        </div>
      </div>
    `;
    container.appendChild(col);
  });
}

// Addresses
function renderAddresses(){
  let list = document.getElementById("addressList");
  list.innerHTML="";
  user.addresses.forEach((a,i)=>{
    let li = document.createElement("li");
    li.classList.add("list-group-item","d-flex","justify-content-between","align-items-center");
    li.innerHTML = `${a} <button class="btn btn-sm btn-danger" onclick="removeAddress(${i})">Remove</button>`;
    list.appendChild(li);
  });
}

// Add Address
document.getElementById("addAddressBtn").addEventListener("click",()=>{
  let val = document.getElementById("newAddress").value.trim();
  if(val){
    user.addresses.push(val);
    user.activity.push(`🏠 Added new address: ${val}`);
    saveUser();
    renderAddresses();
    updateActivity();
    document.getElementById("newAddress").value="";
  }
});

function removeAddress(i){
  user.activity.push(`🗑 Removed address: ${user.addresses[i]}`);
  user.addresses.splice(i,1);
  saveUser();
  renderAddresses();
  updateActivity();
}

// Profile Save
document.getElementById("profileForm").addEventListener("submit",e=>{
  e.preventDefault();
  user.name = document.getElementById("fullName").value;
  user.email = document.getElementById("email").value;
  user.activity.push("✏️ Updated profile information");
  saveUser();
  document.getElementById("userName").textContent = user.name;
  document.getElementById("userEmail").textContent = user.email;
  updateActivity();
});

// Password Change
document.getElementById("passwordForm").addEventListener("submit",e=>{
  e.preventDefault();
  let np = document.getElementById("newPassword").value;
  let cp = document.getElementById("confirmPassword").value;
  if(np && np===cp){
    user.activity.push("🔑 Password changed");
    saveUser();
    alert("Password updated successfully (simulation)");
    document.getElementById("currentPassword").value="";
    document.getElementById("newPassword").value="";
    document.getElementById("confirmPassword").value="";
    updateActivity();
  } else alert("Passwords do not match!");
});

// Profile Picture
document.getElementById("photoUpload").addEventListener("change", e=>{
  const file = e.target.files[0];
  if(file){
    let url = URL.createObjectURL(file);
    document.getElementById("profilePic").src=url;
    user.profilePic=url;
    user.activity.push("🖼 Updated profile picture");
    saveUser();
    updateActivity();
  }
});

// Logout
document.getElementById("logoutBtn").addEventListener("click",()=>{
  alert("Logged out (simulation)");
  location.reload();
});

// Delete Account
document.getElementById("deleteAccountBtn").addEventListener("click",()=>{
  localStorage.removeItem("user");
  alert("Account deleted (simulation)");
  location.reload();
});

// Cart
let cartCount = 0;
function addToCart(i){
  cartCount++;
  document.getElementById("cartCount").textContent = cartCount;
  user.activity.push(`🛒 Added ${user.savedItems[i].name} to cart`);
  saveUser();
  updateActivity();
}

// Save User
function saveUser(){
  localStorage.setItem("user",JSON.stringify(user));
}

// Initial render
renderOrders();
renderSaved();
renderAddresses();
updateActivity();


// On account page
let cart = JSON.parse(localStorage.getItem("cart")) || [];
document.getElementById("cartCount").textContent = cart.length;

// Orders and Saved Items
user = JSON.parse(localStorage.getItem("user"));
renderOrders();    // function from previous code
renderSaved();     // function from previous code
updateActivity();  // function from previous code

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
















