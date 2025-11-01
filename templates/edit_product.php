<?php include 'header.php'; ?>
    <div class="page-header">
        <h2>ویرایش محصول</h2>
    </div>
    <p>لطفا مقادیر ورودی را ویرایش کرده و برای به روز رسانی اطلاعات ارسال کنید.</p>
    <form action="../src/products/edit_product.php" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>"/>
        <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
        <div class="form-group">
            <label>برند</label>
            <input type="text" name="brand" class="form-control" value="<?php echo $brand; ?>">
        </div>
        <div class="form-group">
            <label>کد محصول</label>
            <input type="text" name="product_code" class="form-control" value="<?php echo $product_code; ?>">
        </div>
        <div class="form-group">
            <label>عنوان</label>
            <input type="text" name="title" class="form-control" value="<?php echo $title; ?>">
        </div>
        <div class="form-group">
            <label>تعداد در کارتن</label>
            <input type="text" name="items_per_carton" class="form-control" value="<?php echo $items_per_carton; ?>">
        </div>
        <div class="form-group">
            <label>قیمت (تکی)</label>
            <input type="text" name="price_single" class="form-control" value="<?php echo $price_single; ?>">
        </div>
        <div class="form-group">
            <label>قیمت (بسته)</label>
            <input type="text" name="price_box" class="form-control" value="<?php echo $price_box; ?>">
        </div>
        <div class="form-group">
            <label>تعداد موجودی</label>
            <input type="text" name="inventory_count" class="form-control" value="<?php echo $inventory_count; ?>">
        </div>
        <div class="form-group">
            <label>وضعیت موجودی</label>
            <select name="inventory_status" class="form-control">
                <option value="available" <?php if($inventory_status == 'available') echo 'selected'; ?>>موجود</option>
                <option value="unavailable" <?php if($inventory_status == 'unavailable') echo 'selected'; ?>>ناموجود</option>
            </select>
        </div>
        <div class="form-group">
            <label>ترتیب نمایش</label>
            <input type="text" name="display_order" class="form-control" value="<?php echo $display_order; ?>">
        </div>
        <div class="form-group">
            <label>وضعیت نمایش</label>
            <select name="display_status" class="form-control">
                <option value="show" <?php if($display_status == 'show') echo 'selected'; ?>>نمایش</option>
                <option value="hide" <?php if($display_status == 'hide') echo 'selected'; ?>>عدم نمایش</option>
            </select>
        </div>
        <input type="submit" class="btn btn-primary" value="ارسال">
        <a href="products.html?category_id=<?php echo $category_id; ?>" class="btn btn-default">انصراف</a>
    </form>
<?php include 'footer.php'; ?>