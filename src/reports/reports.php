<?php
// Include config file
require_once "../core/db.php";

// Initialize WHERE clause and parameters
$where_clause = "";
$params = [];
$param_types = "";

// Check for filter parameters and append to WHERE clause
if(isset($_GET['from_date']) && !empty($_GET['from_date'])){
    $where_clause .= " AND o.order_date >= ?";
    $params[] = $_GET['from_date'];
    $param_types .= "s";
}
if(isset($_GET['to_date']) && !empty($_GET['to_date'])){
    $where_clause .= " AND o.order_date <= ?";
    $params[] = $_GET['to_date'];
    $param_types .= "s";
}
if(isset($_GET['brand']) && !empty($_GET['brand'])){
    $where_clause .= " AND p.brand LIKE ?";
    $params[] = "%" . $_GET['brand'] . "%";
    $param_types .= "s";
}
if(isset($_GET['product_code']) && !empty($_GET['product_code'])){
    $where_clause .= " AND p.product_code LIKE ?";
    $params[] = "%" . $_GET['product_code'] . "%";
    $param_types .= "s";
}
if(isset($_GET['title']) && !empty($_GET['title'])){
    $where_clause .= " AND p.title LIKE ?";
    $params[] = "%" . $_GET['title'] . "%";
    $param_types .= "s";
}


// Attempt select query execution
$sql = "SELECT
            o.order_date,
            p.brand,
            p.product_code,
            p.title,
            oi.quantity_cartons,
            oi.quantity_pieces,
            (oi.quantity_cartons * p.items_per_carton) + oi.quantity_pieces AS total_pieces
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        WHERE 1=1"
        . $where_clause .
        " ORDER BY o.order_date DESC";

if($stmt = mysqli_prepare($link, $sql)){
    if(!empty($params)){
        mysqli_stmt_bind_param($stmt, $param_types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if(mysqli_num_rows($result) > 0){
        echo "<table class='table table-bordered table-striped'>";
            echo "<thead>";
                echo "<tr>";
                    echo "<th>تاریخ</th>";
                    echo "<th>برند</th>";
                    echo "<th>کد محصول</th>";
                    echo "<th>نام</th>";
                    echo "<th>کارتن های فروخته شده</th>";
                    echo "<th>قطعات فروخته شده</th>";
                    echo "<th>تعداد کل قطعات</th>";
                echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
            while($row = mysqli_fetch_array($result)){
                echo "<tr>";
                    echo "<td>" . date("Y-m-d", strtotime($row['order_date'])) . "</td>";
                    echo "<td>" . $row['brand'] . "</td>";
                    echo "<td>" . $row['product_code'] . "</td>";
                    echo "<td>" . $row['title'] . "</td>";
                    echo "<td>" . $row['quantity_cartons'] . "</td>";
                    echo "<td>" . $row['quantity_pieces'] . "</td>";
                    echo "<td>" . $row['total_pieces'] . "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
        echo "</table>";
        // Free result set
        mysqli_free_result($result);
    } else{
        echo "<p class='lead'><em>No sales records were found.</em></p>";
    }
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
}

// Close connection
mysqli_close($link);
?>