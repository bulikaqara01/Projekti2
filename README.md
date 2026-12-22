# OLD MONEY — Premium Fashion Store (PHP + MySQL)

A complete starter e-commerce project for **Laragon** using PHP 8+, MySQL/MariaDB, PDO, HTML, CSS and vanilla JavaScript.

## Features
- Premium responsive storefront inspired by the supplied reference, with a more editorial luxury look.
- Product catalogue for clothing, shoes, watches and perfumes.
- Category filtering, search, product details and session-based cart.
- Checkout saves the customer, order and order items in MySQL.
- Customers can find an order using their order number + email and cancel it while it is still `pending`. Orders are retained as `cancelled` for an audit trail rather than physically erased.
- Admin dashboard: create, read, update and delete products; view orders and update order status.
- Prepared SQL statements, password hashing, CSRF protection, output escaping and server-side validation.

## 1. Install with Laragon
1. Extract this folder into `C:\laragon\www\oldmoney`.
2. Start **Apache** and **MySQL** in Laragon.
3. Open `http://localhost/phpmyadmin`.
4. Create a database named `oldmoney_store` (collation `utf8mb4_unicode_ci`).
5. Import `database/oldmoney_store.sql`.
6. Open `app/config.php` and check the database settings. Laragon commonly uses user `root` and an empty password on a fresh installation.
7. Visit `http://localhost/oldmoney/`.

## 2. Create the first administrator
Visit `http://localhost/oldmoney/setup_admin.php` once.
- Email: `admin@oldmoney.local`
- Initial password: `ChangeMe123!`

The setup page creates the admin only if no admin exists. **Immediately log in and change the password** from the admin dashboard. Then delete `setup_admin.php` from the project.

Admin URL: `http://localhost/oldmoney/admin/login.php`

## 3. How order cancellation works
After checkout, the customer receives an order number on the confirmation page. On the **Track order** page, they enter that order number and the same email used at checkout. If the order is still `pending`, they can cancel it. The record remains in the database with status `cancelled`; this is preferable to deleting a real order and losing its history.

## 4. Main project structure
```text
oldmoney/
├── index.php
├── product.php
├── cart.php
├── checkout.php
├── place_order.php
├── order_success.php
├── track_order.php
├── cancel_order.php
├── setup_admin.php
├── app/
│   ├── config.php
│   ├── db.php
│   ├── functions.php
│   └── csrf.php
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── index.php
│   ├── products.php
│   ├── product_form.php
│   ├── product_delete.php
│   ├── orders.php
│   └── order_update.php
├── assets/
│   ├── css/style.css
│   └── js/main.js
├── database/oldmoney_store.sql
└── uploads/  (product images)
```

## Notes
- Product images can be entered as an image URL in the admin form. For local images, place them in `uploads/` and use a path such as `uploads/my-watch.jpg`.
- This is a strong local/student project foundation. Before using it for real payments, add a payment provider, HTTPS, email delivery, rate limiting, backups and production secrets.
