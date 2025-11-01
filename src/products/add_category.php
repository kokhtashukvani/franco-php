<?php
// Include config file
require_once "../core/db.php";

// Define variables and initialize with empty values
$name = $inventory_status = $display_status = $display_order = "";
$name_err = $inventory_status_err = $display_status_err = $display_order_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Validate name
    $input_name = trim($_POST["name"]);
    if(empty($input_name)){
        $name_err = "Please enter a name.";
    } else{
        $name = $input_name;
    }

    // Validate inventory status
    $input_inventory_status = trim($_POST["inventory_status"]);
    if(empty($input_inventory_status)){
        $inventory_status_err = "Please select an inventory status.";
    } else{
        $inventory_status = $input_inventory_status;
    }

    // Validate display status
    $input_display_status = trim($_POST["display_status"]);
    if(empty($input_display_status)){
        $display_status_err = "Please select a display status.";
    } else{
        $display_status = $input_display_status;
    }

    // Validate display order
    $input_display_order = trim($_POST["display_order"]);
    if(empty($input_display_order)){
        $display_order_err = "Please enter the display order.";
    } elseif(!ctype_digit($input_display_order)){
        $display_order_err = "Please enter a positive integer value.";
    } else{
        $display_order = $input_display_order;
    }

    // Check input errors before inserting in database
    if(empty($name_err) && empty($inventory_status_err) && empty($display_status_err) && empty($display_order_err)){
        // Prepare an insert statement
        $sql = "INSERT INTO product_categories (name, inventory_status, display_status, display_order) VALUES (?, ?, ?, ?)";

        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "sssi", $param_name, $param_inventory_status, $param_display_status, $param_display_order);

            // Set parameters
            $param_name = $name;
            $param_inventory_status = $inventory_status;
            $param_display_status = $display_status;
            $param_display_order = $display_order;

            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Records created successfully. Redirect to landing page
                header("location: ../../templates/categories.html");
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
}
?>