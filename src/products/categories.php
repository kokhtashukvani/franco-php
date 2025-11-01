<?php
// Include config file
require_once "../core/db.php";

// Attempt select query execution
$sql = "SELECT * FROM product_categories";
if($result = mysqli_query($link, $sql)){
    if(mysqli_num_rows($result) > 0){
        echo "<table class='table table-bordered table-striped'>";
            echo "<thead>";
                echo "<tr>";
                    echo "<th>#</th>";
                    echo "<th>نام</th>";
                    echo "<th>وضعیت موجودی</th>";
                    echo "<th>وضعیت نمایش</th>";
                    echo "<th>ترتیب نمایش</th>";
                    echo "<th>عملیات</th>";
                echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
            while($row = mysqli_fetch_array($result)){
                echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['inventory_status'] . "</td>";
                    echo "<td>" . $row['display_status'] . "</td>";
                    echo "<td>" . $row['display_order'] . "</td>";
                    echo "<td>";
                        echo "<a href='products.php?category_id=". $row['id'] ."' title='View Products' data-toggle='tooltip'><span>&#128065;</span></a>";
                        echo "<a href='edit_category.php?id=". $row['id'] ."' title='Update Record' data-toggle='tooltip'><span>&#9998;</span></a>";
                        echo "<a href='delete_category.php?id=". $row['id'] ."' title='Delete Record' data-toggle='tooltip'><span>&#128465;</span></a>";
                    echo "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
        echo "</table>";
        // Free result set
        mysqli_free_result($result);
    } else{
        echo "<p class='lead'><em>No records were found.</em></p>";
    }
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
}

// Close connection
mysqli_close($link);
?>