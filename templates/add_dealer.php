<?php include 'header.php'; ?>
    <div class="page-header">
        <h2>افزودن نمایندگی</h2>
    </div>
    <p>لطفا این فرم را پر کرده و برای افزودن نمایندگی جدید به پایگاه داده ارسال کنید.</p>
    <form action="../src/dealers/add_dealer.php" method="post">
        <div class="form-group">
            <label>نام</label>
            <input type="text" name="first_name" class="form-control">
        </div>
        <div class="form-group">
            <label>نام خانوادگی</label>
            <input type="text" name="last_name" class="form-control">
        </div>
        <div class="form-group">
            <label>نام شرکت</label>
            <input type="text" name="company_name" class="form-control">
        </div>
        <div class="form-group">
            <label>کد کاربری</label>
            <input type="text" name="user_code" class="form-control">
        </div>
        <div class="form-group">
            <label>رمز عبور</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="form-group">
            <label>وضعیت</label>
            <select name="status" class="form-control">
                <option value="active">فعال</option>
                <option value="inactive">غیرفعال</option>
            </select>
        </div>
        <input type="submit" class="btn btn-primary" value="ارسال">
        <a href="dealers.html" class="btn btn-default">انصراف</a>
    </form>
<?php include 'footer.php'; ?>