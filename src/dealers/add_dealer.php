<?php
// Include config file
require_once "../core/db.php";

// Define variables and initialize with empty values
$first_name = $last_name = $company_name = $user_code = $password = $profile_picture = $phone = $mobile = $email = $address = $status = "";
$first_name_err = $last_name_err = $company_name_err = $user_code_err = $password_err = $profile_picture_err = $phone_err = $mobile_err = $email_err = $address_err = $status_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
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
    if(empty($input_password)){
        $password_err = "Please enter a password.";
    } else{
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
    if(empty($first_name_err) && empty($last_name_err) && empty($company_name_err) && empty($user_code_err) && empty($password_err) && empty($status_err)){
        // Prepare an insert statement
        $sql = "INSERT INTO dealers (first_name, last_name, company_name, user_code, password, status) VALUES (?, ?, ?, ?, ?, ?)";

        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "ssssss", $param_first_name, $param_last_name, $param_company_name, $param_user_code, $param_password, $param_status);

            // Set parameters
            $param_first_name = $first_name;
            $param_last_name = $last_name;
            $param_company_name = $company_name;
            $param_user_code = $user_code;
            $param_password = $password;
            $param_status = $status;

            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Records created successfully. Redirect to landing page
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
}
?>