<?php include 'header.php'; ?>
    <div class="page-header clearfix">
        <h2 class="pull-left">محصولات</h2>
        <a href="add_product.html?category_id=<?php echo $_GET['category_id']; ?>" class="btn btn-success pull-right">افزودن محصول جدید</a>
    </div>
    <?php
    include '../src/products/products.php';
    ?>
<?php include 'footer.php'; ?>