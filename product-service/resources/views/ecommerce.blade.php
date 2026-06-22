<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Faisal Shop — E-Commerce Microservices Platform" />
  <title>Faisal Shop — E-Commerce</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
/* ============================
   CSS VARIABLES & RESET
   ============================ */
:root {
  --bg-primary: #fafafa;
  --bg-secondary: #ffffff;
  --bg-card: rgba(255, 255, 255, 0.75);
  --bg-glass: rgba(255, 255, 255, 0.65);
  --bg-input: #ffffff;
  --text-primary: #1e1b4b;
  --text-secondary: #4338ca;
  --text-muted: #6b7280;
  --accent: #6366f1;
  --accent-hover: #4f46e5;
  --accent-gradient: linear-gradient(135deg, #6366f1, #d946ef);
  --accent-light: rgba(99, 102, 241, 0.1);
  --accent-glow: transparent;
  --success: #10b981;
  --success-bg: rgba(16, 185, 129, 0.1);
  --warning: #f59e0b;
  --warning-bg: rgba(245, 158, 11, 0.1);
  --danger: #ef4444;
  --danger-bg: rgba(239, 68, 68, 0.1);
  --info: #3b82f6;
  --border: rgba(99, 102, 241, 0.15);
  --border-hover: rgba(99, 102, 241, 0.35);
  --shadow: 0 10px 40px -10px rgba(99, 102, 241, 0.15);
  --shadow-card: 0 20px 40px -15px rgba(0, 0, 0, 0.05);
  --shadow-glow: none;
  --radius: 16px;
  --radius-lg: 24px;
  --radius-sm: 10px;
  --font: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
  --transition: 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

*,
*::before,
*::after {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html {
  scroll-behavior: smooth;
}

body {
  font-family: var(--font);
  background: var(--bg-primary);
  color: var(--text-primary);
  min-height: 100vh;
  line-height: 1.6;
  -webkit-font-smoothing: antialiased;
  overflow-x: hidden;
}

/* Subtle background */
body::before {
  content: '';
  position: fixed;
  inset: 0;
  background: 
    radial-gradient(circle at 0% 0%, rgba(99, 102, 241, 0.08), transparent 40%),
    radial-gradient(circle at 100% 0%, rgba(217, 70, 239, 0.08), transparent 40%),
    radial-gradient(circle at 50% 100%, rgba(14, 165, 233, 0.08), transparent 40%);
  pointer-events: none;
  z-index: 0;
}

/* ============================
   TOAST NOTIFICATIONS
   ============================ */
#toast-container {
  position: fixed;
  top: 80px;
  right: 20px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.toast {
  padding: 14px 20px;
  border-radius: var(--radius-sm);
  color: #fff;
  font-size: 0.88rem;
  font-weight: 500;
  min-width: 280px;
  max-width: 400px;
  box-shadow: var(--shadow);
  animation: slideInRight 0.35s ease, fadeOut 0.4s ease 2.8s forwards;
  backdrop-filter: blur(16px);
  border: 1px solid rgba(255,255,255,0.08);
}

.toast.success { background: rgba(16, 185, 129, 0.92); }
.toast.error { background: rgba(239, 68, 68, 0.92); }
.toast.info { background: rgba(59, 130, 246, 0.92); }
.toast.warning { background: rgba(245, 158, 11, 0.92); }

@keyframes slideInRight {
  from { transform: translateX(100%); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}

@keyframes fadeOut {
  to { opacity: 0; transform: translateX(40px); }
}

/* ============================
   NAVBAR
   ============================ */
.navbar {
  position: sticky;
  top: 0;
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 28px;
  height: 64px;
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(24px) saturate(1.2);
  border-bottom: 1px solid var(--border);
}

.nav-brand {
  display: flex;
  align-items: center;
  gap: 10px;
}

.brand-icon {
  font-size: 1.4rem;
}

.brand-text {
  font-size: 1.2rem;
  font-weight: 700;
  letter-spacing: -0.5px;
}

.brand-accent {
  background: var(--accent-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  font-weight: 800;
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 4px;
}

.nav-btn {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 8px 16px;
  background: transparent;
  border: 1px solid transparent;
  border-radius: var(--radius-sm);
  color: var(--text-secondary);
  font-family: var(--font);
  font-size: 0.85rem;
  font-weight: 500;
  cursor: pointer;
  transition: var(--transition);
  position: relative;
}

.nav-btn:hover {
  background: var(--accent-light);
  color: var(--text-primary);
  border-color: var(--border-hover);
}

.nav-btn.active {
  background: var(--accent-light);
  color: var(--accent);
  border-color: var(--accent);
}

.nav-icon {
  font-size: 1rem;
}

.cart-badge {
  position: absolute;
  top: -4px;
  right: -4px;
  background: var(--accent);
  color: #fff;
  font-size: 0.65rem;
  font-weight: 700;
  padding: 2px 6px;
  border-radius: 99px;
  min-width: 18px;
  text-align: center;
  display: none;
}

.cart-badge.show { display: inline-block; }

.nav-user {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-left: 16px;
  padding-left: 16px;
  border-left: 1px solid var(--border);
}

.user-avatar {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: var(--accent-gradient);
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 0.85rem;
  color: #fff;
  border: none;
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}

.user-name {
  font-size: 0.85rem;
  font-weight: 500;
  color: var(--text-secondary);
}

.btn-logout {
  background: transparent;
  border: none;
  font-size: 1.1rem;
  cursor: pointer;
  padding: 4px;
  border-radius: 6px;
  transition: var(--transition);
  filter: grayscale(0.5);
}

.btn-logout:hover {
  background: var(--danger-bg);
  filter: grayscale(0);
}

/* ============================
   PAGES COMMON
   ============================ */
.page {
  position: relative;
  z-index: 1;
  min-height: calc(100vh - 64px);
  animation: fadeInUp 0.45s ease;
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.page-container {
  max-width: 1100px;
  margin: 0 auto;
  padding: 36px 24px;
}

.page-header {
  margin-bottom: 32px;
}

.page-header h2 {
  font-size: 1.6rem;
  font-weight: 700;
  margin-bottom: 6px;
}

.page-desc {
  font-size: 0.85rem;
  color: var(--text-muted);
}

.page-desc strong {
  color: var(--accent);
  font-weight: 600;
}

/* ============================
   AUTH PAGE
   ============================ */
.page-auth {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  padding: 20px;
}

.auth-container {
  width: 100%;
  max-width: 440px;
  background: var(--bg-card);
  backdrop-filter: blur(24px);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 44px 36px;
  box-shadow: var(--shadow-card);
}

.auth-header {
  text-align: center;
  margin-bottom: 32px;
}

.auth-logo {
  font-size: 2.5rem;
  display: block;
  margin-bottom: 14px;
}

.auth-header h1 {
  font-size: 1.8rem;
  font-weight: 800;
  letter-spacing: -0.5px;
}

.auth-subtitle {
  font-size: 0.85rem;
  color: var(--text-muted);
  margin-top: 6px;
}

.auth-tabs {
  display: flex;
  background: var(--bg-primary);
  border-radius: var(--radius-sm);
  padding: 4px;
  margin-bottom: 28px;
}

.auth-tab {
  flex: 1;
  padding: 10px;
  background: transparent;
  border: none;
  border-radius: 8px;
  font-family: var(--font);
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--text-muted);
  cursor: pointer;
  transition: var(--transition);
}

.auth-tab.active {
  background: var(--accent-gradient);
  color: #fff;
  box-shadow: var(--shadow);
}

.auth-form {
  display: flex;
  flex-direction: column;
  gap: 18px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 7px;
}

.form-group label {
  font-size: 0.78rem;
  font-weight: 600;
  color: var(--text-secondary);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.form-group input {
  padding: 13px 16px;
  background: var(--bg-input);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  color: var(--text-primary);
  font-family: var(--font);
  font-size: 0.95rem;
  outline: none;
  transition: var(--transition);
}

.form-group input::placeholder {
  color: var(--text-muted);
}

.form-group input:focus {
  border-color: var(--accent);
  box-shadow: 0 0 0 3px var(--accent-light), 0 0 16px rgba(124, 58, 237, 0.1);
}

/* Buttons */
.btn-primary {
  padding: 13px 24px;
  background: var(--accent-gradient);
  color: #fff;
  border: none;
  border-radius: var(--radius-sm);
  font-family: var(--font);
  font-size: 0.95rem;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  position: relative;
  overflow: hidden;
}

.btn-primary::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent);
  opacity: 0;
  transition: var(--transition);
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 24px -10px rgba(217, 70, 239, 0.4);
}

.btn-primary:hover::before {
  opacity: 1;
}

.btn-primary:active {
  transform: translateY(0);
}

.btn-primary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  transform: none;
}

.btn-full { width: 100%; }

.btn-loader {
  width: 18px;
  height: 18px;
  border: 2px solid rgba(255,255,255,0.3);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.6s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.btn-danger {
  padding: 8px 14px;
  background: var(--danger-bg);
  color: var(--danger);
  border: 1px solid rgba(239, 68, 68, 0.15);
  border-radius: 8px;
  font-family: var(--font);
  font-size: 0.8rem;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
}

.btn-danger:hover {
  background: rgba(239, 68, 68, 0.18);
}

/* Service status dots */
.auth-footer {
  margin-top: 28px;
  padding-top: 22px;
  border-top: 1px solid var(--border);
}

.service-status {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  font-size: 0.73rem;
  color: var(--text-muted);
  flex-wrap: wrap;
}

.status-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: var(--text-muted);
  margin-left: 8px;
  transition: background 0.3s;
}

.status-dot:first-child {
  margin-left: 0;
}

.status-dot.online {
  background: var(--success);
}

.status-dot.offline {
  background: var(--danger);
  box-shadow: 0 0 6px rgba(239, 68, 68, 0.5);
}

/* ============================
   PRODUCT GRID
   ============================ */
.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
  gap: 22px;
}

.product-card {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 26px;
  transition: var(--transition);
  display: flex;
  flex-direction: column;
}

.product-card:hover {
  border-color: var(--border-hover);
  transform: translateY(-4px);
  box-shadow: var(--shadow-card);
}

.product-emoji {
  font-size: 2.8rem;
  margin-bottom: 16px;
}

.product-name {
  font-size: 1.02rem;
  font-weight: 600;
  margin-bottom: 6px;
  line-height: 1.3;
}

.product-desc {
  font-size: 0.82rem;
  color: var(--text-secondary);
  margin-bottom: 16px;
  line-height: 1.5;
  flex: 1;
}

.product-meta {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  gap: 10px;
}

.product-price {
  font-size: 1.2rem;
  font-weight: 700;
  color: var(--success);
}

.product-stock {
  font-size: 0.73rem;
  color: var(--text-muted);
  padding: 4px 12px;
  background: var(--bg-primary);
  border-radius: 99px;
  border: 1px solid var(--border);
}

.product-actions {
  margin-top: 18px;
  display: flex;
  gap: 8px;
}

.btn-add-cart {
  flex: 1;
  padding: 11px;
  background: var(--accent-light);
  color: var(--accent);
  border: 1px solid transparent;
  border-radius: var(--radius-sm);
  font-family: var(--font);
  font-size: 0.84rem;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
}

.btn-add-cart:hover {
  background: var(--accent);
  color: #fff;
  box-shadow: var(--shadow);
  transform: translateY(-2px);
}

.btn-add-cart:active {
  transform: translateY(0);
}

.qty-control {
  display: flex;
  align-items: center;
  gap: 0;
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  overflow: hidden;
}

.qty-btn {
  width: 34px;
  height: 38px;
  background: var(--bg-primary);
  border: none;
  color: var(--text-primary);
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
}

.qty-btn:hover { background: var(--accent-light); }

.qty-value {
  width: 38px;
  text-align: center;
  font-size: 0.85rem;
  font-weight: 600;
  background: var(--bg-card);
  color: var(--text-primary);
}

/* ============================
   CART PAGE
   ============================ */
.cart-content {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.cart-item {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 20px 22px;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  transition: var(--transition);
}

.cart-item:hover {
  border-color: var(--border-hover);
}

.cart-item-emoji {
  font-size: 2rem;
  flex-shrink: 0;
}

.cart-item-info {
  flex: 1;
}

.cart-item-name {
  font-weight: 600;
  font-size: 0.95rem;
  margin-bottom: 2px;
}

.cart-item-price {
  font-size: 0.82rem;
  color: var(--text-secondary);
}

.cart-item-subtotal {
  font-weight: 700;
  font-size: 1rem;
  color: var(--success);
  text-align: right;
  min-width: 120px;
}

.cart-summary {
  margin-top: 8px;
  padding: 28px;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
}

.cart-total {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 22px;
}

.cart-total-label {
  font-size: 1rem;
  font-weight: 600;
  color: var(--text-secondary);
}

.cart-total-value {
  font-size: 1.5rem;
  font-weight: 800;
  color: var(--success);
}

.btn-checkout {
  width: 100%;
  padding: 15px;
  background: var(--success);
  color: #fff;
  border: none;
  border-radius: var(--radius-sm);
  font-family: var(--font);
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.btn-checkout:hover {
  background: #047857;
  transform: translateY(-1px);
  box-shadow: var(--shadow);
}

.btn-checkout:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  transform: none;
}

/* ============================
   ORDERS PAGE
   ============================ */
.orders-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.order-card {
  padding: 22px 26px;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  transition: var(--transition);
}

.order-card:hover {
  border-color: var(--border-hover);
}

.order-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
  flex-wrap: wrap;
  gap: 8px;
}

.order-id {
  font-weight: 700;
  font-size: 0.95rem;
}

.order-status {
  padding: 4px 14px;
  border-radius: 99px;
  font-size: 0.73rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.order-status.pending {
  background: var(--warning-bg);
  color: var(--warning);
}

.order-status.confirmed {
  background: var(--success-bg);
  color: var(--success);
}

.order-status.shipped {
  background: rgba(59, 130, 246, 0.1);
  color: var(--info);
}

.order-status.delivered {
  background: var(--success-bg);
  color: var(--success);
}

.order-status.cancelled {
  background: var(--danger-bg);
  color: var(--danger);
}

.order-items {
  font-size: 0.82rem;
  color: var(--text-secondary);
  margin-bottom: 10px;
}

.order-items span {
  display: block;
  padding: 3px 0;
}

.order-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 12px;
  border-top: 1px solid var(--border);
}

.order-date {
  font-size: 0.78rem;
  color: var(--text-muted);
}

.order-total {
  font-weight: 700;
  font-size: 1.05rem;
  color: var(--success);
}

/* ============================
   EMPTY / LOADING STATES
   ============================ */
.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: var(--text-muted);
}

.empty-icon {
  font-size: 3.5rem;
  display: block;
  margin-bottom: 14px;
  opacity: 0.4;
}

.empty-state p {
  margin-bottom: 18px;
  font-size: 0.95rem;
}

.loading-placeholder {
  text-align: center;
  padding: 60px 20px;
  color: var(--text-muted);
  grid-column: 1 / -1;
}

.spinner {
  width: 36px;
  height: 36px;
  border: 3px solid var(--border);
  border-top-color: var(--accent);
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
  margin: 0 auto 16px;
}

/* ============================
   FOOTER
   ============================ */
.app-footer {
  position: relative;
  z-index: 1;
  text-align: center;
  padding: 24px;
  border-top: 1px solid var(--border);
  color: var(--text-muted);
  font-size: 0.75rem;
  margin-top: 40px;
}

.app-footer a {
  color: var(--accent);
  text-decoration: none;
}

/* ============================
   RESPONSIVE
   ============================ */
@media (max-width: 768px) {
  .navbar {
    padding: 0 16px;
  }

  .nav-links {
    gap: 2px;
  }

  .nav-btn {
    padding: 8px 10px;
    font-size: 0.8rem;
  }

  .nav-icon { display: none; }

  .nav-user {
    margin-left: 8px;
    padding-left: 8px;
  }

  .user-name { display: none; }

  .product-grid {
    grid-template-columns: 1fr;
  }

  .page-container {
    padding: 20px 16px;
  }

  .auth-container {
    padding: 32px 22px;
  }

  .cart-item {
    flex-wrap: wrap;
  }

  .cart-item-subtotal {
    min-width: auto;
    text-align: left;
  }
}
  </style>
</head>
<body>
  <!-- ========== TOAST NOTIFICATION ========== -->
  <div id="toast-container"></div>

  <!-- ========== NAVIGATION ========== -->
  <nav class="navbar" id="navbar">
    <div class="nav-brand">
      <span class="brand-icon">🛍️</span>
      <span class="brand-text">Faisal<span class="brand-accent">Shop</span></span>
    </div>
    <div class="nav-links" id="nav-links-auth" style="display:none;">
      <button class="nav-btn" id="nav-products-btn" onclick="showPage('products')">
        <span class="nav-icon">📦</span> Produk
      </button>
      <button class="nav-btn" id="nav-cart-btn" onclick="showPage('cart')">
        <span class="nav-icon">🛒</span> Keranjang
        <span class="cart-badge" id="cart-badge">0</span>
      </button>
      <button class="nav-btn" id="nav-orders-btn" onclick="showPage('orders')">
        <span class="nav-icon">📋</span> Pesanan
      </button>
      <div class="nav-user">
        <span class="user-avatar" id="user-avatar">M</span>
        <span class="user-name" id="user-name">User</span>
        <button class="btn-logout" onclick="logout()" title="Logout">⏏️</button>
      </div>
    </div>
  </nav>

  <!-- ========== AUTH PAGE ========== -->
  <section class="page page-auth" id="page-auth">
    <div class="auth-container">
      <div class="auth-header">
        <span class="auth-logo">🛍️</span>
        <h1>Faisal<span class="brand-accent">Shop</span></h1>
        <p class="auth-subtitle">E-Commerce Microservices Platform</p>
      </div>

      <!-- Tab Toggle -->
      <div class="auth-tabs">
        <button class="auth-tab active" id="tab-login" onclick="switchAuthTab('login')">Masuk</button>
        <button class="auth-tab" id="tab-register" onclick="switchAuthTab('register')">Daftar</button>
      </div>

      <!-- Login Form -->
      <form class="auth-form" id="form-login" onsubmit="handleLogin(event)">
        <div class="form-group">
          <label for="login-email">Email</label>
          <input type="email" id="login-email" placeholder="email@contoh.com" required />
        </div>
        <div class="form-group">
          <label for="login-password">Password</label>
          <input type="password" id="login-password" placeholder="••••••••" required />
        </div>
        <button type="submit" class="btn-primary btn-full" id="btn-login">
          <span class="btn-text">Masuk</span>
          <span class="btn-loader" style="display:none;"></span>
        </button>
      </form>

      <!-- Register Form -->
      <form class="auth-form" id="form-register" style="display:none;" onsubmit="handleRegister(event)">
        <div class="form-group">
          <label for="reg-name">Nama Lengkap</label>
          <input type="text" id="reg-name" placeholder="Nama kamu" required />
        </div>
        <div class="form-group">
          <label for="reg-email">Email</label>
          <input type="email" id="reg-email" placeholder="email@contoh.com" required />
        </div>
        <div class="form-group">
          <label for="reg-password">Password</label>
          <input type="password" id="reg-password" placeholder="Min. 6 karakter" required minlength="6" />
        </div>
        <button type="submit" class="btn-primary btn-full" id="btn-register">
          <span class="btn-text">Daftar Sekarang</span>
          <span class="btn-loader" style="display:none;"></span>
        </button>
      </form>

      <div class="auth-footer">
        <div class="service-status">
          <span class="status-dot" id="status-user"></span> User Service
          <span class="status-dot" id="status-product"></span> Product Service
          <span class="status-dot" id="status-order"></span> Order Service
        </div>
      </div>
    </div>
  </section>

  <!-- ========== PRODUCTS PAGE ========== -->
  <section class="page" id="page-products" style="display:none;">
    <div class="page-container">
      <div class="page-header">
        <h2>📦 Katalog Produk</h2>
        <p class="page-desc">Produk dari <strong>Product Service</strong> (Laravel :8000)</p>
      </div>
      <div class="product-grid" id="product-grid">
        <div class="loading-placeholder">
          <div class="spinner"></div>
          <p>Memuat produk...</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== CART PAGE ========== -->
  <section class="page" id="page-cart" style="display:none;">
    <div class="page-container">
      <div class="page-header">
        <h2>🛒 Keranjang Belanja</h2>
        <p class="page-desc">Review pesanan sebelum checkout</p>
      </div>
      <div class="cart-content" id="cart-content">
        <div class="empty-state">
          <span class="empty-icon">🛒</span>
          <p>Keranjang masih kosong</p>
          <button class="btn-primary" onclick="showPage('products')">Lihat Produk</button>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== ORDERS PAGE ========== -->
  <section class="page" id="page-orders" style="display:none;">
    <div class="page-container">
      <div class="page-header">
        <h2>📋 Riwayat Pesanan</h2>
        <p class="page-desc">Data dari <strong>Order Service</strong> (Express :3002)</p>
      </div>
      <div class="orders-list" id="orders-list">
        <div class="loading-placeholder">
          <div class="spinner"></div>
          <p>Memuat pesanan...</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== FOOTER ========== -->
  <footer class="app-footer" id="app-footer" style="display:none;">
    <p>Faisal Shop &copy; 2024 — Microservices Architecture Demo</p>
  </footer>

  <script>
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
  document.getElementById('app-footer').style.display = 'none';
  hideAllPages();
  document.getElementById('page-auth').style.display = 'flex';
  showToast('Berhasil logout', 'info');
}

function enterApp() {
  document.getElementById('page-auth').style.display = 'none';
  document.getElementById('nav-links-auth').style.display = 'flex';
  document.getElementById('app-footer').style.display = 'block';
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
  pageEl.style.animation = 'none';
  pageEl.offsetHeight;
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
  </script>
</body>
</html>
