<?php
// Include config file
require_once "../core/db.php";

// Define variables and initialize with empty values
$title = $content = $display_order = $status = "";
$title_err = $content_err = $display_order_err = $status_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Validate title
    $input_title = trim($_POST["title"]);
    if(empty($input_title)){
        $title_err = "Please enter a title.";
    } else{
        $title = $input_title;
    }

    // Validate content
    $input_content = trim($_POST["content"]);
    if(empty($input_content)){
        $content_err = "Please enter the content.";
    } else{
        $content = $input_content;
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

    // Validate status
    $input_status = trim($_POST["status"]);
    if(empty($input_status)){
        $status_err = "Please select a status.";
    } else{
        $status = $input_status;
    }

    // Check input errors before inserting in database
    if(empty($title_err) && empty($content_err) && empty($display_order_err) && empty($status_err)){
        // Prepare an insert statement
        $sql = "INSERT INTO announcements (title, content, display_order, status) VALUES (?, ?, ?, ?)";

        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "ssis", $param_title, $param_content, $param_display_order, $param_status);

            // Set parameters
            $param_title = $title;
            $param_content = $content;
            $param_display_order = $display_order;
            $param_status = $status;

            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Records created successfully. Redirect to landing page
                header("location: ../../templates/announcements.html");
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