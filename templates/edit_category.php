<?php include 'header.php'; ?>
    <div class="page-header">
        <h2>ویرایش دسته بندی</h2>
    </div>
    <p>لطفا مقادیر ورودی را ویرایش کرده و برای به روز رسانی اطلاعات ارسال کنید.</p>
    <form action="../src/products/edit_category.php" method="post">
        <div class="form-group">
            <label>نام</label>
            <input type="text" name="name" class="form-control" value="<?php echo $name; ?>">
        </div>
        <div class="form-group">
            <label>وضعیت موجودی</label>
            <select name="inventory_status" class="form-control">
                <option value="available" <?php if($inventory_status == 'available') echo 'selected'; ?>>موجود</option>
                <option value="unavailable" <?php if($inventory_status == 'unavailable') echo 'selected'; ?>>ناموجود</option>
            </select>
        </div>
        <div class="form-group">
            <label>وضعیت نمایش</label>
            <select name="display_status" class="form-control">
                <option value="show" <?php if($display_status == 'show') echo 'selected'; ?>>نمایش</option>
                <option value="hide" <?php if($display_status == 'hide') echo 'selected'; ?>>عدم نمایش</option>
            </select>
        </div>
        <div class="form-group">
            <label>ترتیب نمایش</label>
            <input type="text" name="display_order" class="form-control" value="<?php echo $display_order; ?>">
        </div>
        <input type="hidden" name="id" value="<?php echo $id; ?>"/>
        <input type="submit" class="btn btn-primary" value="ارسال">
        <a href="categories.html" class="btn btn-default">انصراف</a>
    </form>
<?php include 'footer.php'; ?>