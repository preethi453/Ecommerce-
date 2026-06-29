# ShopNow — PHP E-Commerce Site

A professional PHP + MySQL e-commerce site with login, registration, product grid, and shopping cart.

---

## How to Run (XAMPP — recommended for Windows)

### Step 1 — Install XAMPP
Download from https://www.apachefriends.org and install it.

### Step 2 — Copy project files
Copy the entire `ecommerce/` folder into:
```
C:\xampp\htdocs\ecommerce\
```

### Step 3 — Start XAMPP
Open **XAMPP Control Panel** and click **Start** next to:
- **Apache**
- **MySQL**

### Step 4 — Create the database
1. Open your browser and go to: http://localhost/phpmyadmin
2. Click the **SQL** tab at the top
3. Paste the entire contents of `setup.sql` and click **Go**

That creates the `ecommerce` database, `users` and `products` tables, and inserts 10 sample products.

### Step 5 — Open the site
Go to: **http://localhost/ecommerce/**

---

## File Structure

```
ecommerce/
├── index.php          ← Homepage with product grid
├── login.php          ← Sign-in page
├── register.php       ← Create account page
├── logout.php         ← Clears session and redirects
├── cart.php           ← Shopping cart with order summary
├── add_to_cart.php    ← Adds item to session cart
├── remove_from_cart.php  ← Removes item from cart
├── get_products.php   ← JSON API: returns products from DB
├── navbar.php         ← Shared navigation (included on every page)
├── styles.css         ← All styles (design tokens, components)
└── setup.sql          ← Database schema + sample data
```

---

## Changing the Database Password

If your MySQL root has a password, open these files and update the `$pass` variable:

| File | Line to change |
|---|---|
| `get_products.php` | `$pass = '';` |
| `login.php` | connection string |
| `register.php` | `$pass = '';` |

---

## VS Code + PHP tips

Install the **PHP Intelephense** extension for autocomplete.  
Install **PHP Debug** + Xdebug for step-through debugging.

---

## Stack

| Layer | Technology |
|---|---|
| Language | PHP 8+ |
| Database | MySQL via MySQLi |
| Frontend | Vanilla JS + CSS custom properties |
| Fonts | Inter (Google Fonts, loaded in styles.css) |
| Server | Apache (XAMPP) |

---

© 2026 ShopNow
