/* ============================
   CONFIG & STATE
   ============================ */
const API = {
  USER:    'http://localhost:3001',
  PRODUCT: 'http://localhost:8000',
  ORDER:   'http://localhost:3002',
};

let state = {
  token: localStorage.getItem('token') || null,
  userName: localStorage.getItem('userName') || '',
  cart: JSON.parse(localStorage.getItem('cart') || '[]'),
  products: [],
  currentPage: 'auth',
};

/* ============================
   INITIALIZATION
   ============================ */
document.addEventListener('DOMContentLoaded', () => {
  if (state.token) {
    enterApp();
  }
  checkServiceHealth();
});

/* ============================
   TOAST NOTIFICATIONS
   ============================ */
function showToast(message, type = 'info') {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.textContent = message;
  container.appendChild(toast);
  setTimeout(() => toast.remove(), 3200);
}

/* ============================
   AUTH FUNCTIONS
   ============================ */
function switchAuthTab(tab) {
  document.getElementById('tab-login').classList.toggle('active', tab === 'login');
  document.getElementById('tab-register').classList.toggle('active', tab === 'register');
  document.getElementById('form-login').style.display = tab === 'login' ? 'flex' : 'none';
  document.getElementById('form-register').style.display = tab === 'register' ? 'flex' : 'none';
}

async function handleRegister(e) {
  e.preventDefault();
  const btn = document.getElementById('btn-register');
  setLoading(btn, true);

  const name = document.getElementById('reg-name').value.trim();
  const email = document.getElementById('reg-email').value.trim();
  const password = document.getElementById('reg-password').value;

  try {
    const res = await fetch(`${API.USER}/api/auth/register`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name, email, password }),
    });
    const data = await res.json();

    if (!res.ok) throw new Error(data.error || 'Register gagal');

    showToast('Registrasi berhasil! Silakan login.', 'success');
    switchAuthTab('login');
    document.getElementById('login-email').value = email;
    document.getElementById('form-register').reset();
  } catch (err) {
    showToast(err.message, 'error');
  } finally {
    setLoading(btn, false);
  }
}

async function handleLogin(e) {
  e.preventDefault();
  const btn = document.getElementById('btn-login');
  setLoading(btn, true);

  const email = document.getElementById('login-email').value.trim();
  const password = document.getElementById('login-password').value;

  try {
    const res = await fetch(`${API.USER}/api/auth/login`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password }),
    });
    const data = await res.json();

    if (!res.ok) throw new Error(data.error || 'Login gagal');

    state.token = data.token;
    // Decode nama dari email (sebelum @)
    state.userName = email.split('@')[0];
    localStorage.setItem('token', data.token);
    localStorage.setItem('userName', state.userName);

    showToast(`Selamat datang, ${state.userName}!`, 'success');
    enterApp();
  } catch (err) {
    showToast(err.message, 'error');
  } finally {
    setLoading(btn, false);
  }
}

function logout() {
  state.token = null;
  state.userName = '';
  state.cart = [];
  state.products = [];
  localStorage.removeItem('token');
  localStorage.removeItem('userName');
  localStorage.removeItem('cart');

  document.getElementById('page-auth').style.display = 'flex';
  document.getElementById('nav-links-auth').style.display = 'none';
  hideAllPages();
  document.getElementById('page-auth').style.display = 'flex';
  showToast('Berhasil logout', 'info');
}

function enterApp() {
  document.getElementById('page-auth').style.display = 'none';
  document.getElementById('nav-links-auth').style.display = 'flex';
  document.getElementById('user-name').textContent = state.userName;
  document.getElementById('user-avatar').textContent = state.userName.charAt(0).toUpperCase();
  showPage('products');
}

/* ============================
   NAVIGATION
   ============================ */
function hideAllPages() {
  document.querySelectorAll('.page').forEach(p => p.style.display = 'none');
  document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
}

function showPage(page) {
  hideAllPages();
  state.currentPage = page;

  const pageEl = document.getElementById(`page-${page}`);
  pageEl.style.display = 'block';
  // Re-trigger animation
  pageEl.style.animation = 'none';
  pageEl.offsetHeight; // force reflow
  pageEl.style.animation = '';

  const navBtn = document.getElementById(`nav-${page}-btn`);
  if (navBtn) navBtn.classList.add('active');

  if (page === 'products') loadProducts();
  if (page === 'cart') renderCart();
  if (page === 'orders') loadOrders();
}

/* ============================
   PRODUCTS
   ============================ */
const PRODUCT_EMOJIS = ['💻', '🖱️', '⌨️', '🖥️', '📱', '🎧', '🎮', '📷'];

function getProductEmoji(index) {
  return PRODUCT_EMOJIS[index % PRODUCT_EMOJIS.length];
}

async function loadProducts() {
  const grid = document.getElementById('product-grid');
  grid.innerHTML = '<div class="loading-placeholder"><div class="spinner"></div><p>Memuat produk...</p></div>';

  try {
    const res = await fetch(`${API.PRODUCT}/api/products`, {
      headers: { 'Authorization': `Bearer ${state.token}` },
    });

    if (res.status === 401) {
      showToast('Sesi habis, silakan login ulang', 'warning');
      logout();
      return;
    }

    if (!res.ok) throw new Error('Gagal memuat produk');

    state.products = await res.json();
    renderProducts();
  } catch (err) {
    grid.innerHTML = `<div class="empty-state"><span class="empty-icon">⚠️</span><p>${err.message}</p><button class="btn-primary" onclick="loadProducts()">Coba Lagi</button></div>`;
    showToast('Gagal memuat produk dari Product Service', 'error');
  }
}

function renderProducts() {
  const grid = document.getElementById('product-grid');

  if (!state.products.length) {
    grid.innerHTML = '<div class="empty-state"><span class="empty-icon">📦</span><p>Belum ada produk</p></div>';
    return;
  }

  grid.innerHTML = state.products.map((p, i) => `
    <div class="product-card" id="product-card-${p.id}">
      <div class="product-emoji">${getProductEmoji(i)}</div>
      <div class="product-name">${escapeHtml(p.name)}</div>
      <div class="product-desc">${escapeHtml(p.description || '')}</div>
      <div class="product-meta">
        <div class="product-price">${formatCurrency(p.price)}</div>
        <div class="product-stock">Stok: ${p.stock}</div>
      </div>
      <div class="product-actions">
        <button class="btn-add-cart" onclick="addToCart(${p.id})" id="btn-add-${p.id}">
          🛒 Tambah ke Keranjang
        </button>
      </div>
    </div>
  `).join('');
}

/* ============================
   CART
   ============================ */
function addToCart(productId) {
  const product = state.products.find(p => p.id === productId);
  if (!product) return;

  const existing = state.cart.find(c => c.productId === productId);
  if (existing) {
    if (existing.quantity >= product.stock) {
      showToast('Stok tidak mencukupi!', 'warning');
      return;
    }
    existing.quantity++;
  } else {
    state.cart.push({
      productId: product.id,
      name: product.name,
      price: product.price,
      quantity: 1,
      stock: product.stock,
    });
  }

  saveCart();
  updateCartBadge();
  showToast(`${product.name} ditambahkan ke keranjang`, 'success');
}

function updateCartQty(productId, delta) {
  const item = state.cart.find(c => c.productId === productId);
  if (!item) return;

  item.quantity += delta;
  if (item.quantity <= 0) {
    state.cart = state.cart.filter(c => c.productId !== productId);
  } else if (item.quantity > item.stock) {
    item.quantity = item.stock;
    showToast('Stok tidak mencukupi!', 'warning');
  }

  saveCart();
  updateCartBadge();
  renderCart();
}

function removeFromCart(productId) {
  state.cart = state.cart.filter(c => c.productId !== productId);
  saveCart();
  updateCartBadge();
  renderCart();
  showToast('Item dihapus dari keranjang', 'info');
}

function saveCart() {
  localStorage.setItem('cart', JSON.stringify(state.cart));
}

function updateCartBadge() {
  const count = state.cart.reduce((sum, c) => sum + c.quantity, 0);
  const badge = document.getElementById('cart-badge');
  badge.textContent = count;
  badge.classList.toggle('show', count > 0);
}

function renderCart() {
  const container = document.getElementById('cart-content');
  updateCartBadge();

  if (!state.cart.length) {
    container.innerHTML = `
      <div class="empty-state">
        <span class="empty-icon">🛒</span>
        <p>Keranjang masih kosong</p>
        <button class="btn-primary" onclick="showPage('products')">Lihat Produk</button>
      </div>`;
    return;
  }

  const total = state.cart.reduce((sum, c) => sum + (c.price * c.quantity), 0);

  container.innerHTML = `
    ${state.cart.map((item, i) => `
      <div class="cart-item">
        <div class="cart-item-emoji">${getProductEmoji(state.products.findIndex(p => p.id === item.productId))}</div>
        <div class="cart-item-info">
          <div class="cart-item-name">${escapeHtml(item.name)}</div>
          <div class="cart-item-price">${formatCurrency(item.price)} × ${item.quantity}</div>
        </div>
        <div class="qty-control">
          <button class="qty-btn" onclick="updateCartQty(${item.productId}, -1)">−</button>
          <span class="qty-value">${item.quantity}</span>
          <button class="qty-btn" onclick="updateCartQty(${item.productId}, 1)">+</button>
        </div>
        <div class="cart-item-subtotal">${formatCurrency(item.price * item.quantity)}</div>
        <button class="btn-danger" onclick="removeFromCart(${item.productId})">✕</button>
      </div>
    `).join('')}

    <div class="cart-summary">
      <div class="cart-total">
        <span class="cart-total-label">Total Pembayaran</span>
        <span class="cart-total-value">${formatCurrency(total)}</span>
      </div>
      <button class="btn-checkout" id="btn-checkout" onclick="checkout()">
        <span class="btn-text">🛍️ Checkout Sekarang</span>
        <span class="btn-loader" style="display:none;"></span>
      </button>
    </div>
  `;
}

/* ============================
   CHECKOUT / ORDER
   ============================ */
async function checkout() {
  if (!state.cart.length) return;

  const btn = document.getElementById('btn-checkout');
  setLoading(btn, true);

  const items = state.cart.map(c => ({
    productId: c.productId,
    quantity: c.quantity,
  }));

  try {
    const res = await fetch(`${API.ORDER}/api/orders`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${state.token}`,
      },
      body: JSON.stringify({ items }),
    });

    if (res.status === 401) {
      showToast('Sesi habis, silakan login ulang', 'warning');
      logout();
      return;
    }

    const data = await res.json();
    if (!res.ok) throw new Error(data.error || 'Checkout gagal');

    // Clear cart
    state.cart = [];
    saveCart();
    updateCartBadge();

    showToast(`Order #${data.orderId} berhasil dibuat! Total: ${formatCurrency(data.totalPrice)}`, 'success');
    showPage('orders');
  } catch (err) {
    showToast(err.message, 'error');
  } finally {
    setLoading(btn, false);
  }
}

/* ============================
   ORDERS
   ============================ */
async function loadOrders() {
  const list = document.getElementById('orders-list');
  list.innerHTML = '<div class="loading-placeholder"><div class="spinner"></div><p>Memuat pesanan...</p></div>';

  try {
    const res = await fetch(`${API.ORDER}/api/orders`, {
      headers: { 'Authorization': `Bearer ${state.token}` },
    });

    if (res.status === 401) {
      showToast('Sesi habis, silakan login ulang', 'warning');
      logout();
      return;
    }

    if (!res.ok) throw new Error('Gagal memuat pesanan');

    const orders = await res.json();
    renderOrders(orders);
  } catch (err) {
    list.innerHTML = `<div class="empty-state"><span class="empty-icon">⚠️</span><p>${err.message}</p><button class="btn-primary" onclick="loadOrders()">Coba Lagi</button></div>`;
    showToast('Gagal memuat pesanan dari Order Service', 'error');
  }
}

function renderOrders(orders) {
  const list = document.getElementById('orders-list');

  if (!orders.length) {
    list.innerHTML = `
      <div class="empty-state">
        <span class="empty-icon">📋</span>
        <p>Belum ada pesanan</p>
        <button class="btn-primary" onclick="showPage('products')">Mulai Belanja</button>
      </div>`;
    return;
  }

  list.innerHTML = orders.map(order => `
    <div class="order-card" id="order-card-${order.id}">
      <div class="order-header">
        <span class="order-id">Order #${order.id}</span>
        <span class="order-status ${order.status}">${order.status}</span>
      </div>
      <div class="order-items">
        ${(order.items || []).map(item => `
          <span>• Product #${item.product_id} × ${item.quantity} — ${formatCurrency(item.price_at_purchase)}</span>
        `).join('')}
      </div>
      <div class="order-footer">
        <span class="order-date">${formatDate(order.createdAt)}</span>
        <span class="order-total">${formatCurrency(order.total_price)}</span>
      </div>
    </div>
  `).join('');
}

/* ============================
   SERVICE HEALTH CHECK
   ============================ */
async function checkServiceHealth() {
  const checks = [
    { id: 'status-user', url: `${API.USER}/health` },
    { id: 'status-product', url: `${API.PRODUCT}/up` },
    { id: 'status-order', url: `${API.ORDER}/health` },
  ];

  for (const check of checks) {
    try {
      const res = await fetch(check.url, { signal: AbortSignal.timeout(3000) });
      document.getElementById(check.id).classList.add(res.ok ? 'online' : 'offline');
    } catch {
      document.getElementById(check.id).classList.add('offline');
    }
  }
}

/* ============================
   UTILITIES
   ============================ */
function setLoading(btn, isLoading) {
  if (!btn) return;
  const text = btn.querySelector('.btn-text');
  const loader = btn.querySelector('.btn-loader');
  if (text) text.style.display = isLoading ? 'none' : 'inline';
  if (loader) loader.style.display = isLoading ? 'inline-block' : 'none';
  btn.disabled = isLoading;
}

function formatCurrency(amount) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(amount);
}

function formatDate(dateStr) {
  if (!dateStr) return '-';
  return new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  }).format(new Date(dateStr));
}

function escapeHtml(str) {
  const div = document.createElement('div');
  div.textContent = str;
  return div.innerHTML;
}

// Init cart badge on load
updateCartBadge();
