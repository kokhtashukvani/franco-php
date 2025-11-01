<?php
// Include config file
require_once "../core/db.php";

// Define variables and initialize with empty values
$first_name = $last_name = $company_name = $user_code = $password = $profile_picture = $phone = $mobile = $email = $address = $status = "";
$first_name_err = $last_name_err = $company_name_err = $user_code_err = $password_err = $profile_picture_err = $phone_err = $mobile_err = $email_err = $address_err = $status_err = "";

// Processing form data when form is submitted
if(isset($_POST["id"]) && !empty($_POST["id"])){
    // Get hidden input value
    $id = $_POST["id"];

    // Validate first name
    $input_first_name = trim($_POST["first_name"]);
    if(empty($input_first_name)){
        $first_name_err = "Please enter a first name.";
    } else{
        $first_name = $input_first_name;
    }

    // Validate last name
    $input_last_name = trim($_POST["last_name"]);
    if(empty($input_last_name)){
        $last_name_err = "Please enter a last name.";
    } else{
        $last_name = $input_last_name;
    }

    // Validate company name
    $input_company_name = trim($_POST["company_name"]);
    if(empty($input_company_name)){
        $company_name_err = "Please enter a company name.";
    } else{
        $company_name = $input_company_name;
    }

    // Validate user code
    $input_user_code = trim($_POST["user_code"]);
    if(empty($input_user_code)){
        $user_code_err = "Please enter a user code.";
    } else{
        $user_code = $input_user_code;
    }

    // Validate password
    $input_password = trim($_POST["password"]);
    if(!empty($input_password)){
        $password = password_hash($input_password, PASSWORD_DEFAULT);
    }

    // Validate status
    $input_status = trim($_POST["status"]);
    if(empty($input_status)){
        $status_err = "Please select a status.";
    } else{
        $status = $input_status;
    }

    // Check input errors before inserting in database
    if(empty($first_name_err) && empty($last_name_err) && empty($company_name_err) && empty($user_code_err) && empty($status_err)){
        // Prepare an update statement
        $sql = "UPDATE dealers SET first_name=?, last_name=?, company_name=?, user_code=?, status=?";
        if(!empty($password)){
            $sql .= ", password=?";
        }
        $sql .= " WHERE id=?";

        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            if(!empty($password)){
                mysqli_stmt_bind_param($stmt, "ssssssi", $param_first_name, $param_last_name, $param_company_name, $param_user_code, $param_status, $param_password, $param_id);
            } else {
                mysqli_stmt_bind_param($stmt, "sssssi", $param_first_name, $param_last_name, $param_company_name, $param_user_code, $param_status, $param_id);
            }

            // Set parameters
            $param_first_name = $first_name;
            $param_last_name = $last_name;
            $param_company_name = $company_name;
            $param_user_code = $user_code;
            $param_status = $status;
            if(!empty($password)){
                $param_password = $password;
            }
            $param_id = $id;

            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Records updated successfully. Redirect to landing page
                header("location: ../../templates/dealers.html");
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
        $sql = "SELECT * FROM dealers WHERE id = ?";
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
                    $first_name = $row["first_name"];
                    $last_name = $row["last_name"];
                    $company_name = $row["company_name"];
                    $user_code = $row["user_code"];
                    $status = $row["status"];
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