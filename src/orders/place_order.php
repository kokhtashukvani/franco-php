<?php
// Initialize the session
session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../../login.php");
    exit;
}

// Include config file
require_once "../core/db.php";

// Check if products are selected
if(isset($_POST['products']) && !empty($_POST['products'])){
    $dealer_id = $_SESSION['id'];
    $total_invoice = 0;

    // Create a new order
    $sql_order = "INSERT INTO orders (dealer_id, total_invoice) VALUES (?, ?)";
    if($stmt_order = mysqli_prepare($link, $sql_order)){
        mysqli_stmt_bind_param($stmt_order, "id", $dealer_id, $total_invoice);
        if(mysqli_stmt_execute($stmt_order)){
            $order_id = mysqli_insert_id($link);

            // Add items to the order
            foreach($_POST['products'] as $product_id => $quantities){
                $boxes = !empty($quantities['boxes']) ? $quantities['boxes'] : 0;
                $singles = !empty($quantities['singles']) ? $quantities['singles'] : 0;

                if($boxes > 0 || $singles > 0){
                    // Get product details
                    $sql_product = "SELECT price_single, price_box, items_per_carton FROM products WHERE id = ?";
                    if($stmt_product = mysqli_prepare($link, $sql_product)){
                        mysqli_stmt_bind_param($stmt_product, "i", $product_id);
                        if(mysqli_stmt_execute($stmt_product)){
                            $result_product = mysqli_stmt_get_result($stmt_product);
                            if(mysqli_num_rows($result_product) == 1){
                                $product = mysqli_fetch_array($result_product, MYSQLI_ASSOC);
                                $price_single = $product['price_single'];
                                $price_box = $product['price_box'];

                                // Calculate total price for this item
                                $total_price = ($boxes * $price_box) + ($singles * $price_single);
                                $total_invoice += $total_price;

                                // Insert into order_items
                                $sql_item = "INSERT INTO order_items (order_id, product_id, quantity_cartons, quantity_pieces, total_price) VALUES (?, ?, ?, ?, ?)";
                                if($stmt_item = mysqli_prepare($link, $sql_item)){
                                    mysqli_stmt_bind_param($stmt_item, "iiidd", $order_id, $product_id, $boxes, $singles, $total_price);
                                    mysqli_stmt_execute($stmt_item);
                                }
                            }
                        }
                    }
                }
            }

            // Update total invoice in the orders table
            $sql_update_order = "UPDATE orders SET total_invoice = ? WHERE id = ?";
            if($stmt_update_order = mysqli_prepare($link, $sql_update_order)){
                mysqli_stmt_bind_param($stmt_update_order, "di", $total_invoice, $order_id);
                mysqli_stmt_execute($stmt_update_order);
            }

            // Redirect to a success page
            header("location: ../../templates/order_success.html");
            exit();
        }
    }
} else {
    // No products selected, redirect back to the order page
    header("location: ../../templates/order.html");
    exit();
}
?>