<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShopNow — Discover Products You'll Love</title>
  <?php include 'navbar.php'; ?>
</head>
<body>

<!-- Navbar is rendered by navbar.php above -->

<!-- Hero -->
<section class="hero">
  <div class="hero-inner">
    <h1>Shop smarter,<br>live better.</h1>
    <p>Explore our curated collection of top-rated products — delivered fast, priced right.</p>
    <div class="hero-cta">
      <a href="#products" class="btn btn-white">Browse Products</a>
      <?php if (!isset($_SESSION['username'])): ?>
        <a href="register.php" class="btn btn-outline">Join for free</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Products -->
<main>
  <div class="container">
    <div id="products" style="padding-top: 8px;">
      <div class="section-header">
        <div>
          <h2>Featured Products</h2>
          <p id="product-count" style="color:var(--ink-faint);font-size:13px;margin-top:3px;"></p>
        </div>
        <input type="search" id="search-box"
          placeholder="Search products…"
          style="padding:9px 14px;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-size:14px;font-family:inherit;width:220px;">
      </div>

      <div class="product-grid" id="product-list">
        <!-- Skeleton loaders -->
        <?php for($i=0;$i<8;$i++): ?>
        <div class="product-card" style="animation:pulse 1.5s infinite alternate;">
          <div class="product-img" style="background:#f1f5f9;"></div>
          <div class="product-body">
            <div style="height:14px;background:#e2e8f0;border-radius:4px;margin-bottom:8px;"></div>
            <div style="height:10px;background:#f1f5f9;border-radius:4px;width:70%;margin-bottom:20px;"></div>
            <div style="height:32px;background:#f1f5f9;border-radius:8px;"></div>
          </div>
        </div>
        <?php endfor; ?>
      </div>
    </div>
  </div>
</main>

<!-- Toast -->
<div class="toast" id="toast">✓ Added to cart</div>

<footer>
  <div class="footer-brand">🛍️ ShopNow</div>
  <p>© <?= date('Y') ?> ShopNow. All rights reserved.</p>
</footer>

<style>
@keyframes pulse { from { opacity:.6; } to { opacity:1; } }
</style>

<script>
const loggedIn = <?= isset($_SESSION['username']) ? 'true' : 'false' ?>;

async function loadProducts() {
  try {
    const res = await fetch('get_products.php');
    const products = await res.json();
    const list = document.getElementById('product-list');
    const counter = document.getElementById('product-count');

    // Emoji icons as placeholder images (no real images needed)
    const icons = ['📱','💻','🎧','⌚','📷','🎮','🖥️','🖨️','🔋','💡','🎒','👟'];

    list.innerHTML = '';
    counter.textContent = `${products.length} product${products.length !== 1 ? 's' : ''} available`;

    products.forEach((product, i) => {
      const card = document.createElement('div');
      card.className = 'product-card';
      card.dataset.name = product.name.toLowerCase();
      card.innerHTML = `
        <div class="product-img">${icons[i % icons.length]}</div>
        <div class="product-body">
          <div class="product-name">${escHtml(product.name)}</div>
          <div class="product-desc">Quality product · Free shipping over $50</div>
          <div class="product-footer">
            <div class="product-price">$${parseFloat(product.price).toFixed(2)}</div>
            ${loggedIn
              ? `<button class="add-btn" onclick="addToCart(${product.id},'${escHtml(product.name)}',${product.price},this)">Add to cart</button>`
              : `<a href="login.php" class="add-btn" style="display:inline-flex;align-items:center;text-decoration:none;">Sign in</a>`
            }
          </div>
        </div>`;
      list.appendChild(card);
    });

    // Search
    document.getElementById('search-box').addEventListener('input', function() {
      const q = this.value.toLowerCase();
      document.querySelectorAll('.product-card').forEach(c => {
        c.style.display = c.dataset.name?.includes(q) ? '' : 'none';
      });
    });

  } catch(e) {
    document.getElementById('product-list').innerHTML =
      '<p style="color:var(--danger);padding:20px;">Could not load products. Check your database connection.</p>';
  }
}

async function addToCart(id, name, price, btn) {
  btn.disabled = true;
  btn.textContent = '…';
  const fd = new FormData();
  fd.append('product_id', id);
  fd.append('product_name', name);
  fd.append('product_price', price);
  try {
    await fetch('add_to_cart.php', { method:'POST', body:fd });
    showToast(`✓ ${name} added to cart`);
    btn.textContent = '✓ Added';
    btn.style.background = 'var(--success)';
    setTimeout(() => { btn.textContent = 'Add to cart'; btn.style.background=''; btn.disabled=false; }, 2000);
  } catch {
    btn.textContent = 'Add to cart'; btn.disabled = false;
  }
}

function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2800);
}

function escHtml(s) {
  return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

loadProducts();
</script>
</body>
</html>
