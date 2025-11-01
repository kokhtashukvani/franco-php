<?php include 'header.php'; ?>
    <div class="page-header">
        <h2>افزودن محصول</h2>
    </div>
    <p>لطفا این فرم را پر کرده و برای افزودن محصول جدید به پایگاه داده ارسال کنید.</p>
    <form action="../src/products/add_product.php" method="post">
        <input type="hidden" name="category_id" value="<?php echo $_GET['category_id']; ?>">
        <div class="form-group">
            <label>برند</label>
            <input type="text" name="brand" class="form-control">
        </div>
        <div class="form-group">
            <label>کد محصول</label>
            <input type="text" name="product_code" class="form-control">
        </div>
        <div class="form-group">
            <label>عنوان</label>
            <input type="text" name="title" class="form-control">
        </div>
        <div class="form-group">
            <label>تعداد در کارتن</label>
            <input type="text" name="items_per_carton" class="form-control">
        </div>
        <div class="form-group">
            <label>قیمت (تکی)</label>
            <input type="text" name="price_single" class="form-control">
        </div>
        <div class="form-group">
            <label>قیمت (بسته)</label>
            <input type="text" name="price_box" class="form-control">
        </div>
        <div class="form-group">
            <label>تعداد موجودی</label>
            <input type="text" name="inventory_count" class="form-control">
        </div>
        <div class="form-group">
            <label>وضعیت موجودی</label>
            <select name="inventory_status" class="form-control">
                <option value="available">موجود</option>
                <option value="unavailable">ناموجود</option>
            </select>
        </div>
        <div class="form-group">
            <label>ترتیب نمایش</label>
            <input type="text" name="display_order" class="form-control">
        </div>
        <div class="form-group">
            <label>وضعیت نمایش</label>
            <select name="display_status" class="form-control">
                <option value="show">نمایش</option>
                <option value="hide">عدم نمایش</option>
            </select>
        </div>
        <input type="submit" class="btn btn-primary" value="ارسال">
        <a href="products.html?category_id=<?php echo $_GET['category_id']; ?>" class="btn btn-default">انصراف</a>
    </form>
<?php include 'footer.php'; ?>