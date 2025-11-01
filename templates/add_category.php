<?php include 'header.php'; ?>
    <div class="page-header">
        <h2>افزودن دسته بندی</h2>
    </div>
    <p>لطفا این فرم را پر کرده و برای افزودن دسته بندی جدید به پایگاه داده ارسال کنید.</p>
    <form action="../src/products/add_category.php" method="post">
        <div class="form-group">
            <label>نام</label>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="form-group">
            <label>وضعیت موجودی</label>
            <select name="inventory_status" class="form-control">
                <option value="available">موجود</option>
                <option value="unavailable">ناموجود</option>
            </select>
        </div>
        <div class="form-group">
            <label>وضعیت نمایش</label>
            <select name="display_status" class="form-control">
                <option value="show">نمایش</option>
                <option value="hide">عدم نمایش</option>
            </select>
        </div>
        <div class="form-group">
            <label>ترتیب نمایش</label>
            <input type="text" name="display_order" class="form-control">
        </div>
        <input type="submit" class="btn btn-primary" value="ارسال">
        <a href="categories.html" class="btn btn-default">انصراف</a>
    </form>
<?php include 'footer.php'; ?>