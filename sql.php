<?php

// DATABASE SETTINGS
$host = "localhost";
$user = "root";
$pass = "";
$db   = "electromart_store";

/* =========================
   CONNECT TO MYSQL SERVER
========================= */

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* =========================
   CREATE DATABASE
========================= */

$sql = "CREATE DATABASE IF NOT EXISTS $db";

if ($conn->query($sql) === TRUE) {
    echo "Database ready.<br>";
} else {
    echo "Error creating database: " . $conn->error;
}

/* =========================
   SELECT DATABASE
========================= */

$conn->select_db($db);

/* =========================
   CREATE TABLES
========================= */

$tables = [

/* USERS TABLE */
"CREATE TABLE IF NOT EXISTS electromart_users(
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) UNIQUE,
email VARCHAR(100),
password VARCHAR(255)
)",

/* PRODUCTS TABLE */
"CREATE TABLE IF NOT EXISTS electromart_products(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
description TEXT,
price DECIMAL(10,2),
category VARCHAR(50),
image VARCHAR(255),
stock INT
)",

/* ORDERS TABLE */
"CREATE TABLE IF NOT EXISTS electromart_orders(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
total DECIMAL(10,2),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (user_id) REFERENCES electromart_users(id)
)"

];

/* =========================
   EXECUTE TABLE CREATION
========================= */

foreach ($tables as $sql) {

    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully.<br>";
    } else {
        echo "Error creating table: " . $conn->error . "<br>";
    }

}

/* ================================================
ONLY INSERTING PRODUCTS INTO THE TABLE IF ITS EMPTY
===================================================*/
$check = $conn->query("SELECT * FROM electromart_products");
if($check->num_rows == 0){
    $conn->query("
    INSERT INTO electromart_products (name, description, price, category, image, stock) VALUES
    ('ProBook X15 Laptop','Powerful 15.1\" laptop.',11990,'Laptops','lp1.jpg',10),
    ('Dell Inspiron 15','Reliable 15.2\" laptop.',18199,'Laptops','lp2.jpg',10),
    ('ThinkPad Z14','Business-class performance.',15999,'Laptops','lp3.jpg',8),
    ('MacBook Air M2','Lightweight with Apple Silicon.',22999,'Laptops','lp4.jpg',5),
    ('Gaming Beast G17','High-end gaming laptop.',24999,'Laptops','lp5.jpg',5),

    ('AeroPhone S1','Sleek smartphone with 5G.',2699,'Phones','sm1.jpg',15),
    ('NovaPhone X','Flagship phone with AI camera.',3199,'Phones','sm2.jpg',12),
    ('Galaxy Z Fold','Foldable smartphone innovation.',4999,'Phones','sm3.jpg',8),
    ('iPhone 15 Pro','Apple flagship with titanium build.',5999,'Phones','sm4.jpg',10),
    ('Pixel 9','Google AI-powered smartphone.',3999,'Phones','sm5.jpg',10),

    ('MechaBoard Pro','RGB mechanical keyboard.',399,'Keyboards','k1.jpg',20),
    ('SlimBoard Wireless','Ultra-slim wireless keyboard.',299,'Keyboards','k2h.jpg',25),
    ('GameBoard RGB','Gaming keyboard with macro keys.',499,'Keyboards','k3.jpg',15),
    ('OfficeBoard Quiet','Silent typing keyboard.',199,'Keyboards','k4.jpg',30),
    ('TravelBoard Mini','Compact portable keyboard.',149,'Keyboards','k5.jpg',20),

    ('BassBlaster X','Deep bass over-ear headphones.',899,'Headphones','h1.jpg',15),
    ('AirTune Lite','Lightweight wireless earbuds.',599,'Headphones','h2.jpg',25),
    ('StudioWave Pro','Studio-grade sound quality.',1299,'Headphones','h3.jpg',10),
    ('SportBeat Wireless','Sweat-resistant sports earbuds.',499,'Headphones','h4.jpg',20),
    ('CrystalSound Max','Premium clarity headphones.',1099,'Headphones','h5.jpg',10)
    ");
}

?>