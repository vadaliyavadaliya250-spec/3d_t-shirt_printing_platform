# 🏏 Dhruvi Sports – Inventory & Order Management System
**Group Number: 33**  
Team: Prem Makwana (93), Saurav Parmar (113), Riddhesh Sodhaparmar (173)

---

## 🛠️ Tech Stack
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons
- **Backend:** PHP 8.x
- **Database:** MySQL 8.x
- **Web Server:** XAMPP (Apache + MySQL)
- **Reporting:** Charts via Chart.js
- **Diagrams:** Draw.io

---

## 📁 Project Structure
```
dhruvi_sports/
├── index.php              ← Homepage
├── login.php              ← Customer Login
├── register.php           ← Customer Register
├── products.php           ← Products Listing
├── product_detail.php     ← Product Detail + Reviews
├── tshirt_printing.php    ← T-Shirt Custom Printing
├── contact.php            ← Contact / Enquiry
├── subscribe.php          ← Newsletter handler
│
├── includes/
│   ├── config.php         ← DB connection + helpers
│   ├── header.php         ← Public nav header
│   └── footer.php         ← Public footer
│
├── customer/
│   ├── dashboard.php      ← Customer dashboard
│   ├── orders.php         ← Order history
│   ├── order_detail.php   ← Single order + tracking
│   ├── cart.php           ← Shopping cart + checkout
│   ├── wishlist.php       ← Wishlist
│   ├── complaints.php     ← Submit complaint/feedback
│   ├── tshirt_orders.php  ← View T-shirt orders
│   ├── profile.php        ← Edit profile
│   ├── add_to_cart.php    ← Add item to cart
│   ├── add_to_wishlist.php← Add to wishlist
│   ├── dashboard_nav.php  ← Customer sidebar
│   └── logout.php
│
├── admin/
│   ├── login.php          ← Admin login
│   ├── dashboard.php      ← Admin overview + charts
│   ├── products.php       ← Product CRUD
│   ├── categories.php     ← Category + Subcategory CRUD
│   ├── orders.php         ← Order list + status update
│   ├── order_detail.php   ← Order details
│   ├── customers.php      ← Registered customers
│   ├── stock.php          ← Stock management
│   ├── billing.php        ← Payments & invoices
│   ├── invoice.php        ← Printable invoice
│   ├── tshirt.php         ← T-shirt order management
│   ├── complaints.php     ← Complaint handling
│   ├── enquiries.php      ← Contact enquiries
│   ├── subscribers.php    ← Newsletter subscribers
│   ├── reports.php        ← Charts & analytics
│   ├── admin_nav.php      ← Admin sidebar
│   └── logout.php
│
├── assets/
│   └── css/style.css      ← Main stylesheet
│
└── dhruvi_sports.sql      ← MySQL database file
```

---

## ⚙️ Setup Instructions (XAMPP)

### Step 1 – Place Files
Copy the `dhruvi_sports` folder to:
```
C:\xampp\htdocs\dhruvi_sports\
```

### Step 2 – Import Database
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **"New"** → Create database named `dhruvi_sports`
3. Click **Import** → Choose `dhruvi_sports.sql` → Click **Go**

### Step 3 – Configure DB (if needed)
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // Your MySQL password
define('DB_NAME', 'dhruvi_sports');
```

### Step 4 – Run
Open browser → `http://localhost/dhruvi_sports/`

---

## 🔐 Login Credentials

### Admin Panel
- URL: `http://localhost/dhruvi_sports/admin/login.php`
- Username: `admin`
- Password: `admin123`

### Customer (Demo)
- URL: `http://localhost/dhruvi_sports/login.php`
- Email: `rahul@gmail.com`
- Password: `rahul123`

---

## 📦 Modules Implemented

| Module | Status |
|--------|--------|
| Authentication (Login/Register) | ✅ |
| Product Management | ✅ |
| Customer Panel | ✅ |
| Order Management | ✅ |
| Stock Management | ✅ |
| Billing & Invoice | ✅ |
| T-Shirt Printing Management | ✅ |
| Complaint & Feedback | ✅ |
| Reports & Analytics | ✅ |
| Newsletter Subscribers | ✅ |
| Contact Enquiries | ✅ |

---

## 📊 Database Tables
`CITY_TABLE` · `CUSTOMER_TABLE` · `ADMIN_TABLE` · `CATEGORY_TABLE` · `SUBCATEGORY_TABLE` · `SUPPLIER_TABLE` · `PRODUCT_TABLE` · `CART_TABLE` · `CART_ITEM_TABLE` · `WISHLIST_TABLE` · `ORDER_TABLE` · `ORDER_ITEM_TABLE` · `PAYMENT_TABLE` · `DELIVERY_TABLE` · `REVIEW_TABLE` · `T_SHIRT_PRINTING_TABLE` · `COMPLAINT_TABLE` · `ENQUIRY_TABLE` · `SUBSCRIBER_TABLE`
