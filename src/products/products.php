<?php
// Include config file
require_once "../core/db.php";

// Check existence of category_id parameter
if(isset($_GET["category_id"]) && !empty(trim($_GET["category_id"]))){
    $category_id = trim($_GET["category_id"]);

    // Attempt select query execution
    $sql = "SELECT * FROM products WHERE category_id = ?";

    if($stmt = mysqli_prepare($link, $sql)){
        // Bind variables to the prepared statement as parameters
        mysqli_stmt_bind_param($stmt, "i", $param_category_id);

        // Set parameters
        $param_category_id = $category_id;

        // Attempt to execute the prepared statement
        if(mysqli_stmt_execute($stmt)){
            $result = mysqli_stmt_get_result($stmt);

            if(mysqli_num_rows($result) > 0){
                echo "<table class='table table-bordered table-striped'>";
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>#</th>";
                            echo "<th>برند</th>";
                            echo "<th>کد محصول</th>";
                            echo "<th>عنوان</th>";
                            echo "<th>تعداد موجودی</th>";
                            echo "<th>عملیات</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result)){
                        echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['brand'] . "</td>";
                            echo "<td>" . $row['product_code'] . "</td>";
                            echo "<td>" . $row['title'] . "</td>";
                            echo "<td>" . $row['inventory_count'] . "</td>";
                            echo "<td>";
                                echo "<a href='edit_product.php?id=". $row['id'] ."' title='Update Record' data-toggle='tooltip'><span>&#9998;</span></a>";
                                echo "<a href='delete_product.php?id=". $row['id'] ."' title='Delete Record' data-toggle='tooltip'><span>&#128465;</span></a>";
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
            } else{
                echo "<p class='lead'><em>No records were found.</em></p>";
            }
        } else{
            echo "Oops! Something went wrong. Please try again later.";
        }
    }

    // Close statement
    mysqli_stmt_close($stmt);

    // Close connection
    mysqli_close($link);
} else{
    // URL doesn't contain category_id parameter. Redirect to error page
    header("location: error.php");
    exit();
}
?>