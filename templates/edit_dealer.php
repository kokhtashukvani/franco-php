<?php include 'header.php'; ?>
    <div class="page-header">
        <h2>ویرایش نمایندگی</h2>
    </div>
    <p>لطفا مقادیر ورودی را ویرایش کرده و برای به روز رسانی اطلاعات ارسال کنید.</p>
    <form action="../src/dealers/edit_dealer.php" method="post">
        <div class="form-group">
            <label>نام</label>
            <input type="text" name="first_name" class="form-control" value="<?php echo $first_name; ?>">
        </div>
        <div class="form-group">
            <label>نام خانوادگی</label>
            <input type="text" name="last_name" class="form-control" value="<?php echo $last_name; ?>">
        </div>
        <div class="form-group">
            <label>نام شرکت</label>
            <input type="text" name="company_name" class="form-control" value="<?php echo $company_name; ?>">
        </div>
        <div class="form-group">
            <label>کد کاربری</label>
            <input type="text" name="user_code" class="form-control" value="<?php echo $user_code; ?>">
        </div>
        <div class="form-group">
            <label>رمز عبور</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="form-group">
            <label>وضعیت</label>
            <select name="status" class="form-control">
                <option value="active" <?php if($status == 'active') echo 'selected'; ?>>فعال</option>
                <option value="inactive" <?php if($status == 'inactive') echo 'selected'; ?>>غیرفعال</option>
            </select>
        </div>
        <input type="hidden" name="id" value="<?php echo $id; ?>"/>
        <input type="submit" class="btn btn-primary" value="ارسال">
        <a href="dealers.html" class="btn btn-default">انصراف</a>
    </form>
<?php include 'footer.php'; ?>