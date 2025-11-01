<?php
// Include config file
require_once "src/core/db.php";

// Seed news
$sql = "INSERT INTO news (title, content, display_order, status) VALUES
('خبر اول', 'این اولین خبر است', 1, 'show'),
('خبر دوم', 'این دومین خبر است', 2, 'show')";
mysqli_query($link, $sql);

// Seed announcements
$sql = "INSERT INTO announcements (title, content, display_order, status) VALUES
('اطلاعیه اول', 'این اولین اطلاعیه است', 1, 'show'),
('اطلاعیه دوم', 'این دومین اطلاعیه است', 2, 'show')";
mysqli_query($link, $sql);

// Seed dealers
$sql = "INSERT INTO dealers (first_name, last_name, company_name, user_code, password, role) VALUES
('ادمین', 'سیستم', 'شرکت', 'admin', '" . password_hash('admin', PASSWORD_DEFAULT) . "', 'admin'),
('نماینده', 'اول', 'شرکت اول', 'dealer1', '" . password_hash('dealer1', PASSWORD_DEFAULT) . "', 'dealer')";
mysqli_query($link, $sql);

// Seed product categories
$sql = "INSERT INTO product_categories (name, inventory_status, display_status, display_order) VALUES
('دسته بندی اول', 'available', 'show', 1),
('دسته بندی دوم', 'available', 'show', 2)";
mysqli_query($link, $sql);
$category1_id = mysqli_insert_id($link);
$sql = "INSERT INTO product_categories (name, inventory_status, display_status, display_order) VALUES
('دسته بندی سوم', 'available', 'show', 3)";
mysqli_query($link, $sql);
$category2_id = mysqli_insert_id($link);


// Seed products
$sql = "INSERT INTO products (category_id, brand, product_code, title, items_per_carton, price_single, price_box, inventory_count, inventory_status, display_order, display_status) VALUES
($category1_id, 'برند اول', 'p1', 'محصول اول', 10, 100, 900, 100, 'available', 1, 'show'),
($category1_id, 'برند دوم', 'p2', 'محصول دوم', 12, 120, 1300, 50, 'available', 2, 'show'),
($category2_id, 'برند سوم', 'p3', 'محصول سوم', 24, 50, 1100, 200, 'available', 1, 'show')";
mysqli_query($link, $sql);

echo "Database seeded successfully.";

// Close connection
mysqli_close($link);
?>