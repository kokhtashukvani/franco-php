<?php
// Include config file
require_once "../core/db.php";

// Attempt select query execution
$sql = "SELECT * FROM news";
if($result = mysqli_query($link, $sql)){
    if(mysqli_num_rows($result) > 0){
        echo "<table class='table table-bordered table-striped'>";
            echo "<thead>";
                echo "<tr>";
                    echo "<th>#</th>";
                    echo "<th>عنوان</th>";
                    echo "<th>محتوا</th>";
                    echo "<th>ترتیب نمایش</th>";
                    echo "<th>وضعیت</th>";
                    echo "<th>عملیات</th>";
                echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
            while($row = mysqli_fetch_array($result)){
                echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['title'] . "</td>";
                    echo "<td>" . $row['content'] . "</td>";
                    echo "<td>" . $row['display_order'] . "</td>";
                    echo "<td>" . $row['status'] . "</td>";
                    echo "<td>";
                        echo "<a href='../templates/edit_news.php?id=". $row['id'] ."' title='ویرایش رکورد' data-toggle='tooltip'><span>&#9998;</span></a>";
                        echo "<a href='../templates/delete_news.php?id=". $row['id'] ."' title='حذف رکورد' data-toggle='tooltip'><span>&#128465;</span></a>";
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