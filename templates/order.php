<?php include 'header.php'; ?>
    <div class="page-header clearfix">
        <h2 class="pull-left">سفارش محصولات</h2>
    </div>
    <form action="../src/orders/place_order.php" method="post">
        <div id="accordion">
            <?php
            // Include config file
            require_once "../src/core/db.php";

            // Attempt select query execution
            $sql = "SELECT * FROM product_categories WHERE display_status = 'show' ORDER BY display_order ASC";
            if($result = mysqli_query($link, $sql)){
                if(mysqli_num_rows($result) > 0){
                    while($category = mysqli_fetch_array($result)){
                        echo "<div class='card'>";
                            echo "<div class='card-header' id='heading" . $category['id'] . "'>";
                                echo "<h5 class='mb-0'>";
                                    echo "<button class='btn btn-link' data-toggle='collapse' data-target='#collapse" . $category['id'] . "' aria-expanded='true' aria-controls='collapse" . $category['id'] . "'>";
                                        echo $category['name'];
                                    echo "</button>";
                                echo "</h5>";
                            echo "</div>";

                            echo "<div id='collapse" . $category['id'] . "' class='collapse' aria-labelledby='heading" . $category['id'] . "' data-parent='#accordion'>";
                                echo "<div class='card-body'>";

                                    // Get products for this category
                                    $sql_products = "SELECT * FROM products WHERE category_id = " . $category['id'] . " AND display_status = 'show' ORDER BY display_order ASC";
                                    if($result_products = mysqli_query($link, $sql_products)){
                                        if(mysqli_num_rows($result_products) > 0){
                                            echo "<table class='table table-bordered table-striped'>";
                                                echo "<thead>";
                                                    echo "<tr>";
                                                        echo "<th>نام محصول</th>";
                                                        echo "<th>قیمت (تکی)</th>";
                                                        echo "<th>قیمت (بسته)</th>";
                                                        echo "<th>تعداد (بسته)</th>";
                                                        echo "<th>تعداد (تکی)</th>";
                                                    echo "</tr>";
                                                echo "</thead>";
                                                echo "<tbody>";
                                                while($product = mysqli_fetch_array($result_products)){
                                                    echo "<tr>";
                                                        echo "<td>" . $product['title'] . "</td>";
                                                        echo "<td>" . $product['price_single'] . "</td>";
                                                        echo "<td>" . $product['price_box'] . "</td>";
                                                        echo "<td><input type='number' name='products[" . $product['id'] . "][boxes]' class='form-control' min='0'></td>";
                                                        echo "<td><input type='number' name='products[" . $product['id'] . "][singles]' class='form-control' min='0'></td>";
                                                    echo "</tr>";
                                                }
                                                echo "</tbody>";
                                            echo "</table>";
                                        }
                                    }

                                echo "</div>";
                            echo "</div>";
                        echo "</div>";
                    }
                }
            }
            ?>
        </div>
        <input type="submit" class="btn btn-primary" value="ثبت سفارش">
    </form>
<?php include 'footer.php'; ?>
<script>
    $(document).ready(function(){
        $('.collapse').on('show.bs.collapse', function () {
            $('.collapse.in').collapse('hide');
        });
    });
</script>