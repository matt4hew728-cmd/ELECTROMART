/* ---------------------------------------------------
   DARK MODE
--------------------------------------------------- */
const darkToggle = document.getElementById("darkModeToggle");

function setDarkMode(isDark) {
    if (isDark) {
        document.body.classList.add("dark-mode", "bg-dark", "text-light");
        darkToggle.textContent = "Light Mode";
        localStorage.setItem("theme", "dark");
    } else {
        document.body.classList.remove("dark-mode", "bg-dark", "text-light");
        darkToggle.textContent = "Dark Mode";
        localStorage.setItem("theme", "light");
    }
}

darkToggle.addEventListener("click", () => {
    setDarkMode(!document.body.classList.contains("dark-mode"));
});

// Initialize theme from localStorage
setDarkMode(localStorage.getItem("theme") === "dark");

/* ---------------------------------------------------
   BACK TO TOP
--------------------------------------------------- */
const backToTop = document.getElementById("backToTop");

window.addEventListener("scroll", () => {
    backToTop.style.display = window.scrollY > 300 ? "block" : "none";
});

backToTop.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
});

/* ---------------------------------------------------
   SEARCH BAR SUGGESTIONS
--------------------------------------------------- */
const searchInput = document.getElementById("search-input");
const suggestionBox = document.getElementById("search-suggestions");

const searchItems = [
    "Laptop", "Smartphone", "Headphones", "Charger",
    "Camera", "Hard Drive", "Smart TV", "Flash Disk"
];

searchInput.addEventListener("keyup", () => {
    const q = searchInput.value.toLowerCase();
    suggestionBox.innerHTML = "";

    if (!q) {
        suggestionBox.style.display = "none";
        return;
    }

    const matched = searchItems.filter(p => p.toLowerCase().includes(q));

    matched.forEach(item => {
        const li = document.createElement("li");
        li.classList.add("dropdown-item");
        li.textContent = item;
        li.addEventListener("click", () => {
            searchInput.value = item;
            suggestionBox.style.display = "none";
        });
        suggestionBox.appendChild(li);
    });

    suggestionBox.style.display = matched.length ? "block" : "none";
});

/* ---------------------------------------------------
   CART SYSTEM (MINI + MAIN)
--------------------------------------------------- */
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Elements
const cartCounter = document.querySelector(".cartCount");
const miniCart = document.getElementById("mini-cart");
const cartContainer = document.getElementById("cart-items");
const cartTotalEl = document.getElementById("grand-total");
const emptyCartEl = document.getElementById("empty-cart");

// Save & Update
function saveCart() {
    localStorage.setItem("cart", JSON.stringify(cart));
    renderMiniCart();
    renderCart();
    updateCartCounter();
}

function updateCartCounter() {
    cartCounter.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);
}

// Mini Cart
function renderMiniCart() {
    if (!miniCart) return;

    miniCart.innerHTML = "";

    if (!cart.length) {
        miniCart.innerHTML = `<li class="text-center text-muted">Cart is empty</li>`;
        return;
    }

    cart.forEach((item, index) => {
        const li = document.createElement("li");
        li.className = "d-flex justify-content-between align-items-center p-2";
        li.innerHTML = `
            <div class="d-flex gap-2 align-items-center">
                <img src="${item.img}" width="48" class="rounded">
                <div>
                    <div class="fw-semibold small">${item.name}</div>
                    <div class="text-muted small">x${item.quantity} • $${(item.price * item.quantity).toFixed(2)}</div>
                </div>
            </div>
            <button class="btn btn-sm btn-outline-danger" data-remove="${index}">
                <i class="bi bi-trash"></i>
            </button>
        `;
        li.querySelector("[data-remove]").addEventListener("click", () => {
            cart.splice(index, 1);
            saveCart();
        });
        miniCart.appendChild(li);
    });
}

// Main Cart Page
function renderCart() {
    if (!cartContainer) return;

    cartContainer.innerHTML = "";
    if (!cart.length) {
        emptyCartEl.style.display = "block";
        cartTotalEl.textContent = "0.00";
        return;
    } else {
        emptyCartEl.style.display = "none";
    }

    let totalPrice = 0;

    cart.forEach((item, index) => {
        totalPrice += item.price * item.quantity;

        const itemEl = document.createElement("div");
        itemEl.className = "cart-item d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded";

        itemEl.innerHTML = `
            <div class="d-flex gap-3 align-items-center">
                <img src="${item.img}" alt="${item.name}" width="80" class="rounded">
                <div>
                    <h6 class="mb-1">${item.name}</h6>
                    <p class="mb-0 text-muted">Price: $${item.price.toFixed(2)}</p>
                    <div class="d-flex align-items-center gap-2 mt-2">
                        <button class="btn btn-sm btn-outline-secondary qty-minus" data-index="${index}">-</button>
                        <input type="number" min="1" value="${item.quantity}" class="form-control form-control-sm qty-input" data-index="${index}" style="width:60px;">
                        <button class="btn btn-sm btn-outline-secondary qty-plus" data-index="${index}">+</button>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-column align-items-end">
                <button class="btn btn-sm btn-outline-danger mb-2 remove-item" data-index="${index}">
                    <i class="bi bi-trash"></i>
                </button>
                <span class="fw-bold">$${(item.price * item.quantity).toFixed(2)}</span>
            </div>
        `;
        cartContainer.appendChild(itemEl);
    });

    cartTotalEl.textContent = totalPrice.toFixed(2);

    // Event listeners
    document.querySelectorAll(".remove-item").forEach(btn =>
        btn.addEventListener("click", () => {
            const index = btn.dataset.index;
            cart.splice(index, 1);
            saveCart();
        })
    );
    document.querySelectorAll(".qty-plus").forEach(btn =>
        btn.addEventListener("click", () => {
            const index = btn.dataset.index;
            cart[index].quantity++;
            saveCart();
        })
    );
    document.querySelectorAll(".qty-minus").forEach(btn =>
        btn.addEventListener("click", () => {
            const index = btn.dataset.index;
            if (cart[index].quantity > 1) cart[index].quantity--;
            saveCart();
        })
    );
    document.querySelectorAll(".qty-input").forEach(input =>
        input.addEventListener("change", () => {
            const index = input.dataset.index;
            let value = parseInt(input.value);
            if (isNaN(value) || value < 1) value = 1;
            cart[index].quantity = value;
            saveCart();
        })
    );
}

function clearCart() {
    cart = [];
    saveCart();
}

// Add to cart
function addToCart(name, price, img, qty = 1) {
    price = parseFloat(price);
    let existing = cart.find(item => item.name === name);
    if (existing) existing.quantity += qty;
    else cart.push({ name, price, img, quantity: qty });
    saveCart();
}

// Initialize
saveCart();

/* ---------------------------------------------------
   PRODUCT MODAL
--------------------------------------------------- */
const productModal = new bootstrap.Modal(document.getElementById("productModal"));

document.querySelectorAll(".view-details-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const card = btn.closest(".card");
        const title = card.querySelector(".card-title").textContent;
        const imgSrc = card.querySelector("img").src;
        const price = parseFloat(card.querySelector(".fw-bold").textContent.replace("$", ""));

        document.getElementById("modalProductName").textContent = title;
        document.getElementById("modal-main-img").src = imgSrc;
        document.getElementById("modalPrice").textContent = "$" + price;

        document.getElementById("modalAddToCart").onclick = () => {
            const qty = parseInt(document.getElementById("modalQty").value);
            addToCart(title, price, imgSrc, qty);
        };

        productModal.show();
    });
});

// Modal quantity buttons
document.getElementById("modalQtyPlus").addEventListener("click", () => {
    const qty = document.getElementById("modalQty");
    qty.value = parseInt(qty.value) + 1;
});
document.getElementById("modalQtyMinus").addEventListener("click", () => {
    const qty = document.getElementById("modalQty");
    if (qty.value > 1) qty.value = parseInt(qty.value) - 1;
});
