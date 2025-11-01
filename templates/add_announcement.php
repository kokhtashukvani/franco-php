<?php include 'header.php'; ?>
    <div class="page-header">
        <h2>افزودن اطلاعیه جدید</h2>
    </div>
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <p>لطفا این فرم را پر کرده و برای افزودن اطلاعیه جدید به پایگاه داده ارسال کنید.</p>
    <form action="../src/announcements/add_announcement.php" method="post">
        <div class="form-group">
            <label>عنوان</label>
            <input type="text" name="title" class="form-control">
        </div>
        <div class="form-group">
            <label>محتوا</label>
            <textarea name="content" id="editor" class="form-control"></textarea>
            <script>
                CKEDITOR.replace( 'editor' );
            </script>
        </div>
        <div class="form-group">
            <label>ترتیب نمایش</label>
            <input type="text" name="display_order" class="form-control">
        </div>
        <div class="form-group">
            <label>وضعیت</label>
            <select name="status" class="form-control">
                <option value="show">نمایش</option>
                <option value="hide">عدم نمایش</option>
            </select>
        </div>
        <input type="submit" class="btn btn-primary" value="ارسال">
        <a href="announcements.html" class="btn btn-default">انصراف</a>
    </form>
<?php include 'footer.php'; ?>