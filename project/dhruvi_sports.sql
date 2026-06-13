-- ============================================================
-- Dhruvi Sports – Inventory & Order Management System
-- Database: dhruvi_sports  |  Group 33
-- ============================================================

CREATE DATABASE IF NOT EXISTS dhruvi_sports CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dhruvi_sports;

-- CITY TABLE
CREATE TABLE IF NOT EXISTS CITY_TABLE (
    city_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    city_name VARCHAR(100) NOT NULL
);
INSERT INTO CITY_TABLE (city_name) VALUES ('Ahmedabad'),('Surat'),('Vadodara'),('Rajkot'),('Gandhinagar');

-- ADMIN TABLE
CREATE TABLE IF NOT EXISTS ADMIN_TABLE (
    admin_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);
INSERT INTO ADMIN_TABLE (username,password,name,email) VALUES ('admin','123','Dhaval DK','admin@dhruviaports.com');

-- EMPLOYEE TABLE
CREATE TABLE IF NOT EXISTS EMPLOYEE_TABLE (
    emp_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(15),
    city_id INT(11),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (city_id) REFERENCES CITY_TABLE(city_id)
);
INSERT INTO EMPLOYEE_TABLE (username,password,name,email,mobile,city_id) VALUES
('emp1','123','Ravi Sharma','ravi@dhruviaports.com','9876500001',1),
('emp2','123','Priya Modi','priya@dhruviaports.com','9876500002',2);

-- CUSTOMER TABLE
CREATE TABLE IF NOT EXISTS CUSTOMER_TABLE (
    c_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    mobile_no VARCHAR(15) NOT NULL,
    city_id INT(11),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (city_id) REFERENCES CITY_TABLE(city_id)
);
INSERT INTO CUSTOMER_TABLE (name,email,password,mobile_no,city_id) VALUES
('Rahul Patel','rahul@gmail.com','123','9876543210',1),
('Amit Shah','amit@gmail.com','123','9123456780',2),
('Neha Joshi','neha@gmail.com','123','9988776655',3),
('Karan Mehta','karan@gmail.com','123','9012345678',1);

-- CATEGORY TABLE
CREATE TABLE IF NOT EXISTS CATEGORY_TABLE (
    category_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO CATEGORY_TABLE (category_name) VALUES ('Cricket'),('Football'),('Gym Equipment'),('Sports Shoes'),('T-Shirt Printing');

-- SUBCATEGORY TABLE
CREATE TABLE IF NOT EXISTS SUBCATEGORY_TABLE (
    subcategory_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    subcategory_name VARCHAR(100) NOT NULL,
    category_id INT(11),
    FOREIGN KEY (category_id) REFERENCES CATEGORY_TABLE(category_id)
);
INSERT INTO SUBCATEGORY_TABLE (subcategory_name,category_id) VALUES
('Bats',1),('Balls',1),('Pads',1),('Helmets',1),
('Footballs',2),('Football Boots',2),
('Dumbbells',3),('Treadmills',3),('Resistance Bands',3),
('Running Shoes',4),('Cricket Shoes',4),
('Custom Print',5),('Plain T-Shirts',5);

-- SUPPLIER TABLE
CREATE TABLE IF NOT EXISTS SUPPLIER_TABLE (
    supplier_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    supplier_name VARCHAR(100) NOT NULL,
    mobile_no VARCHAR(15) NOT NULL,
    city_id INT(11),
    FOREIGN KEY (city_id) REFERENCES CITY_TABLE(city_id)
);
INSERT INTO SUPPLIER_TABLE (supplier_name,mobile_no,city_id) VALUES
('Sports Hub','9988776655',2),
('Pro Sports','9876543210',1),
('Elite Sportswear','9012345678',3);

-- PRODUCT TABLE
CREATE TABLE IF NOT EXISTS PRODUCT_TABLE (
    product_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT(11) NOT NULL DEFAULT 0,
    image VARCHAR(255),
    subcategory_id INT(11),
    supplier_id INT(11),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subcategory_id) REFERENCES SUBCATEGORY_TABLE(subcategory_id),
    FOREIGN KEY (supplier_id) REFERENCES SUPPLIER_TABLE(supplier_id)
);
INSERT INTO PRODUCT_TABLE (product_name,description,price,stock,subcategory_id,supplier_id) VALUES
('Nike Cricket Bat','Professional grade English willow cricket bat',1499.00,50,1,1),
('Puma Running Shoes','Lightweight and comfortable running shoes',2999.00,30,10,2),
('SG Cricket Helmet','Premium safety cricket helmet with grille',1299.00,20,4,1),
('Nivia Football','Official size 5 football for tournaments',899.00,40,5,2),
('Iron Dumbbell Set','10kg iron dumbbell pair with rubber grip',1999.00,15,7,3),
('SS Cricket Pads','Lightweight batting pads for all levels',799.00,25,3,1),
('Adidas Football Boots','Firm ground football boots with studs',3499.00,18,6,2),
('Resistance Band Set','Set of 5 resistance bands with carrying bag',599.00,35,9,3);

-- CART TABLE
CREATE TABLE IF NOT EXISTS CART_TABLE (
    cart_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    c_id INT(11) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (c_id) REFERENCES CUSTOMER_TABLE(c_id)
);

-- CART ITEM TABLE
CREATE TABLE IF NOT EXISTS CART_ITEM_TABLE (
    cart_item_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    cart_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL DEFAULT 1,
    FOREIGN KEY (cart_id) REFERENCES CART_TABLE(cart_id),
    FOREIGN KEY (product_id) REFERENCES PRODUCT_TABLE(product_id)
);

-- WISHLIST TABLE
CREATE TABLE IF NOT EXISTS WISHLIST_TABLE (
    wishlist_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    c_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (c_id) REFERENCES CUSTOMER_TABLE(c_id),
    FOREIGN KEY (product_id) REFERENCES PRODUCT_TABLE(product_id)
);

-- ORDER TABLE (emp_id = employee who handled COD order)
CREATE TABLE IF NOT EXISTS ORDER_TABLE (
    order_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    c_id INT(11) DEFAULT NULL,
    emp_id INT(11) DEFAULT NULL,
    order_date DATE NOT NULL,
    order_status VARCHAR(50) NOT NULL DEFAULT 'Pending',
    total_amount DECIMAL(10,2) DEFAULT 0.00,
    order_type VARCHAR(20) DEFAULT 'Online',
    customer_name VARCHAR(100),
    customer_mobile VARCHAR(15),
    customer_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (c_id) REFERENCES CUSTOMER_TABLE(c_id),
    FOREIGN KEY (emp_id) REFERENCES EMPLOYEE_TABLE(emp_id)
);
INSERT INTO ORDER_TABLE (c_id,emp_id,order_date,order_status,total_amount,order_type) VALUES
(1,NULL,'2026-01-05','Delivered',4997.00,'Online'),
(2,NULL,'2026-01-06','Pending',2999.00,'Online'),
(3,1,'2026-01-07','Delivered',1898.00,'COD'),
(4,2,'2026-01-08','Pending',3499.00,'COD');

-- ORDER ITEM TABLE
CREATE TABLE IF NOT EXISTS ORDER_ITEM_TABLE (
    order_item_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    order_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES ORDER_TABLE(order_id),
    FOREIGN KEY (product_id) REFERENCES PRODUCT_TABLE(product_id)
);
INSERT INTO ORDER_ITEM_TABLE (order_id,product_id,quantity,price) VALUES
(1,1,2,1499.00),(1,2,1,2999.00),
(2,2,1,2999.00),
(3,4,1,899.00),(3,6,1,799.00),(3,8,1,599.00),
(4,7,1,3499.00);

-- PAYMENT TABLE
CREATE TABLE IF NOT EXISTS PAYMENT_TABLE (
    payment_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    order_id INT(11) NOT NULL,
    payment_type VARCHAR(50) NOT NULL,
    payment_status VARCHAR(50) NOT NULL DEFAULT 'Pending',
    payment_date DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES ORDER_TABLE(order_id)
);
INSERT INTO PAYMENT_TABLE (order_id,payment_type,payment_status,payment_date,amount) VALUES
(1,'UPI','Paid','2026-01-05',4997.00),
(2,'COD','Pending','2026-01-06',2999.00),
(3,'COD','Paid','2026-01-07',1898.00),
(4,'COD','Pending','2026-01-08',3499.00);

-- DELIVERY TABLE
CREATE TABLE IF NOT EXISTS DELIVERY_TABLE (
    delivery_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    order_id INT(11) NOT NULL,
    emp_id INT(11) DEFAULT NULL,
    delivery_status VARCHAR(50) NOT NULL DEFAULT 'Processing',
    delivery_date DATE,
    FOREIGN KEY (order_id) REFERENCES ORDER_TABLE(order_id),
    FOREIGN KEY (emp_id) REFERENCES EMPLOYEE_TABLE(emp_id)
);
INSERT INTO DELIVERY_TABLE (order_id,emp_id,delivery_status,delivery_date) VALUES
(1,NULL,'Delivered','2026-01-07'),
(2,NULL,'In Transit',NULL),
(3,1,'Delivered','2026-01-08'),
(4,2,'Out for Delivery',NULL);

-- REVIEW TABLE
CREATE TABLE IF NOT EXISTS REVIEW_TABLE (
    review_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    c_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    rating INT(1) NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (c_id) REFERENCES CUSTOMER_TABLE(c_id),
    FOREIGN KEY (product_id) REFERENCES PRODUCT_TABLE(product_id)
);
INSERT INTO REVIEW_TABLE (c_id,product_id,rating,comment) VALUES
(1,1,5,'Excellent quality bat, highly recommended!'),
(2,1,4,'Good bat, value for money.'),
(3,1,5,'Best cricket bat I have used.'),
(1,2,4,'Very comfortable shoes, good for running.'),
(2,2,5,'Top quality shoes, fast delivery.'),
(4,2,3,'Decent shoes but a bit tight.'),
(3,3,5,'Great helmet, very safe and lightweight.'),
(1,3,4,'Good helmet with sturdy grille.'),
(2,4,5,'Perfect football, great grip.'),
(4,4,4,'Good football, nice quality.'),
(3,4,5,'Excellent ball, used in tournament.'),
(1,5,4,'Good dumbbell set, solid build.'),
(2,5,5,'Heavy and durable, great for home gym.'),
(3,5,4,'Worth the price.'),
(4,6,5,'Light pads, very comfortable.'),
(1,6,4,'Good pads for practice.'),
(2,7,5,'Amazing boots, great grip on field.'),
(3,7,4,'Nice boots, comfortable fit.'),
(4,7,5,'Best football boots I have bought.'),
(1,8,4,'Good resistance bands, durable.'),
(2,8,5,'Great set, all 5 levels useful.'),
(3,8,4,'Useful for warm up exercises.');

-- T-SHIRT PRINTING TABLE
CREATE TABLE IF NOT EXISTS T_SHIRT_PRINTING_TABLE (
    tshirt_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    c_id INT(11) NOT NULL,
    order_id INT(11) DEFAULT NULL,
    color VARCHAR(50) NOT NULL,
    size VARCHAR(10) NOT NULL,
    print_text VARCHAR(100),
    quantity INT(11) NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (c_id) REFERENCES CUSTOMER_TABLE(c_id),
    FOREIGN KEY (order_id) REFERENCES ORDER_TABLE(order_id)
);
INSERT INTO T_SHIRT_PRINTING_TABLE (c_id,color,size,print_text,quantity,price,status) VALUES
(1,'Red','M','Team Dhruvi',2,799.00,'Completed'),
(2,'Blue','L','Sports Club',1,899.00,'Pending');

-- COMPLAINT TABLE
CREATE TABLE IF NOT EXISTS COMPLAINT_TABLE (
    complaint_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    c_id INT(11) DEFAULT NULL,
    name VARCHAR(100),
    email VARCHAR(100),
    mobile VARCHAR(15),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (c_id) REFERENCES CUSTOMER_TABLE(c_id)
);

-- ENQUIRY TABLE
CREATE TABLE IF NOT EXISTS ENQUIRY_TABLE (
    enquiry_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(15),
    message TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'New',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SUBSCRIBER TABLE
CREATE TABLE IF NOT EXISTS SUBSCRIBER_TABLE (
    subscriber_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) NOT NULL UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
