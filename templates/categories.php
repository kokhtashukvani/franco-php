<?php include 'header.php'; ?>
    <div class="page-header clearfix">
        <h2 class="pull-left">دسته بندی محصولات</h2>
        <a href="add_category.html" class="btn btn-success pull-right">افزودن دسته بندی جدید</a>
    </div>
    <?php
    include '../src/products/categories.php';
    ?>
<?php include 'footer.php'; ?>