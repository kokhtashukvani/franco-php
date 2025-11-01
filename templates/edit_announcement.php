<?php include 'header.php'; ?>
    <div class="page-header">
        <h2>ویرایش اطلاعیه</h2>
    </div>
    <p>لطفا مقادیر ورودی را ویرایش کرده و برای به روز رسانی اطلاعات ارسال کنید.</p>
    <form action="../src/announcements/edit_announcement.php" method="post">
        <div class="form-group">
            <label>عنوان</label>
            <input type="text" name="title" class="form-control" value="<?php echo $title; ?>">
        </div>
        <div class="form-group">
            <label>محتوا</label>
            <textarea name="content" id="editor" class="form-control"><?php echo $content; ?></textarea>
            <script>
                CKEDITOR.replace( 'editor' );
            </script>
        </div>
        <div class="form-group">
            <label>ترتیب نمایش</label>
            <input type="text" name="display_order" class="form-control" value="<?php echo $display_order; ?>">
        </div>
        <div class="form-group">
            <label>وضعیت</label>
            <select name="status" class="form-control">
                <option value="show" <?php if($status == 'show') echo 'selected'; ?>>نمایش</option>
                <option value="hide" <?php if($status == 'hide') echo 'selected'; ?>>عدم نمایش</option>
            </select>
        </div>
        <input type="hidden" name="id" value="<?php echo $id; ?>"/>
        <input type="submit" class="btn btn-primary" value="ارسال">
        <a href="announcements.html" class="btn btn-default">انصراف</a>
    </form>
<?php include 'footer.php'; ?>