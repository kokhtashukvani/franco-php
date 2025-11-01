<?php include 'header.php'; ?>
    <div class="page-header">
        <h1>حذف رکورد</h1>
    </div>
    <form action="../src/products/delete_product.php" method="post">
        <div class="alert alert-danger fade in">
            <input type="hidden" name="id" value="<?php echo trim($_GET["id"]); ?>"/>
            <p>آیا از حذف این رکورد اطمینان دارید؟</p><br>
            <p>
                <input type="submit" value="بله" class="btn btn-danger">
                <a href="products.html?category_id=<?php echo $_GET['category_id']; ?>" class="btn btn-default">خیر</a>
            </p>
        </div>
    </form>
<?php include 'footer.php'; ?>