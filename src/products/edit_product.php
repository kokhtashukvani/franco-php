<?php
// Include config file
require_once "../core/db.php";

// Define variables and initialize with empty values
$category_id = $brand = $product_code = $title = $items_per_carton = $price_single = $price_box = $inventory_count = $inventory_status = $description = $display_order = $display_status = "";
$category_id_err = $brand_err = $product_code_err = $title_err = $items_per_carton_err = $price_single_err = $price_box_err = $inventory_count_err = $inventory_status_err = $description_err = $display_order_err = $display_status_err = "";

// Processing form data when form is submitted
if(isset($_POST["id"]) && !empty($_POST["id"])){
    // Get hidden input value
    $id = $_POST["id"];

    // Validate category_id
    $input_category_id = trim($_POST["category_id"]);
    if(empty($input_category_id)){
        $category_id_err = "Please enter a category_id.";
    } else{
        $category_id = $input_category_id;
    }

    // Validate brand
    $input_brand = trim($_POST["brand"]);
    if(empty($input_brand)){
        $brand_err = "Please enter a brand.";
    } else{
        $brand = $input_brand;
    }

    // Validate product_code
    $input_product_code = trim($_POST["product_code"]);
    if(empty($input_product_code)){
        $product_code_err = "Please enter a product_code.";
    } else{
        $product_code = $input_product_code;
    }

    // Validate title
    $input_title = trim($_POST["title"]);
    if(empty($input_title)){
        $title_err = "Please enter a title.";
    } else{
        $title = $input_title;
    }

    // Validate items_per_carton
    $input_items_per_carton = trim($_POST["items_per_carton"]);
    if(empty($input_items_per_carton)){
        $items_per_carton_err = "Please enter the items_per_carton.";
    } elseif(!ctype_digit($input_items_per_carton)){
        $items_per_carton_err = "Please enter a positive integer value.";
    } else{
        $items_per_carton = $input_items_per_carton;
    }

    // Validate price_single
    $input_price_single = trim($_POST["price_single"]);
    if(empty($input_price_single)){
        $price_single_err = "Please enter the price_single.";
    } elseif(!is_numeric($input_price_single)){
        $price_single_err = "Please enter a valid number.";
    } else{
        $price_single = $input_price_single;
    }

    // Validate price_box
    $input_price_box = trim($_POST["price_box"]);
    if(empty($input_price_box)){
        $price_box_err = "Please enter the price_box.";
    } elseif(!is_numeric($input_price_box)){
        $price_box_err = "Please enter a valid number.";
    } else{
        $price_box = $input_price_box;
    }

    // Validate inventory_count
    $input_inventory_count = trim($_POST["inventory_count"]);
    if(empty($input_inventory_count)){
        $inventory_count_err = "Please enter the inventory_count.";
    } elseif(!ctype_digit($input_inventory_count)){
        $inventory_count_err = "Please enter a positive integer value.";
    } else{
        $inventory_count = $input_inventory_count;
    }

    // Validate inventory_status
    $input_inventory_status = trim($_POST["inventory_status"]);
    if(empty($input_inventory_status)){
        $inventory_status_err = "Please select an inventory_status.";
    } else{
        $inventory_status = $input_inventory_status;
    }

    // Validate display_order
    $input_display_order = trim($_POST["display_order"]);
    if(empty($input_display_order)){
        $display_order_err = "Please enter the display_order.";
    } elseif(!ctype_digit($input_display_order)){
        $display_order_err = "Please enter a positive integer value.";
    } else{
        $display_order = $input_display_order;
    }

    // Validate display_status
    $input_display_status = trim($_POST["display_status"]);
    if(empty($input_display_status)){
        $display_status_err = "Please select a display_status.";
    } else{
        $display_status = $input_display_status;
    }

    // Check input errors before inserting in database
    if(empty($category_id_err) && empty($brand_err) && empty($product_code_err) && empty($title_err) && empty($items_per_carton_err) && empty($price_single_err) && empty($price_box_err) && empty($inventory_count_err) && empty($inventory_status_err) && empty($display_order_err) && empty($display_status_err)){
        // Prepare an update statement
        $sql = "UPDATE products SET category_id=?, brand=?, product_code=?, title=?, items_per_carton=?, price_single=?, price_box=?, inventory_count=?, inventory_status=?, display_order=?, display_status=? WHERE id=?";

        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "isssiddissii", $param_category_id, $param_brand, $param_product_code, $param_title, $param_items_per_carton, $param_price_single, $param_price_box, $param_inventory_count, $param_inventory_status, $param_display_order, $param_display_status, $param_id);

            // Set parameters
            $param_category_id = $category_id;
            $param_brand = $brand;
            $param_product_code = $product_code;
            $param_title = $title;
            $param_items_per_carton = $items_per_carton;
            $param_price_single = $price_single;
            $param_price_box = $price_box;
            $param_inventory_count = $inventory_count;
            $param_inventory_status = $inventory_status;
            $param_display_order = $display_order;
            $param_display_status = $display_status;
            $param_id = $id;

            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Records updated successfully. Redirect to landing page
                header("location: ../../templates/products.html?category_id=" . $category_id);
                exit();
            } else{
                echo "Something went wrong. Please try again later.";
            }
        }

        // Close statement
        mysqli_stmt_close($stmt);
    }

    // Close connection
    mysqli_close($link);
} else{
    // Check existence of id parameter before processing further
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        // Get URL parameter
        $id =  trim($_GET["id"]);

        // Prepare a select statement
        $sql = "SELECT * FROM products WHERE id = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "i", $param_id);

            // Set parameters
            $param_id = $id;

            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);

                if(mysqli_num_rows($result) == 1){
                    /* Fetch result row as an associative array. Since the result set contains only one row, we don't need to use while loop */
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);

                    // Retrieve individual field value
                    $category_id = $row["category_id"];
                    $brand = $row["brand"];
                    $product_code = $row["product_code"];
                    $title = $row["title"];
                    $items_per_carton = $row["items_per_carton"];
                    $price_single = $row["price_single"];
                    $price_box = $row["price_box"];
                    $inventory_count = $row["inventory_count"];
                    $inventory_status = $row["inventory_status"];
                    $display_order = $row["display_order"];
                    $display_status = $row["display_status"];
                } else{
                    // URL doesn't contain valid id. Redirect to error page
                    header("location: error.php");
                    exit();
                }

            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }
        }

        // Close statement
        mysqli_stmt_close($stmt);

        // Close connection
        mysqli_close($link);
    }  else{
        // URL doesn't contain id parameter. Redirect to error page
        header("location: error.php");
        exit();
    }
}
?>