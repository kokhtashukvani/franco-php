<?php include 'header.php'; ?>
    <div class="page-header">
        <h2>افزودن خبر جدید</h2>
    </div>
    <p>لطفا این فرم را پر کرده و برای افزودن خبر جدید به پایگاه داده ارسال کنید.</p>
    <form action="../src/news/add_news.php" method="post">
        <div class="form-group">
            <label>عنوان</label>
            <input type="text" name="title" class="form-control">
        </div>
        <div class="form-group">
            <label>محتوا</label>
            <textarea name="content" class="form-control"></textarea>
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
        <a href="news.html" class="btn btn-default">انصراف</a>
    </form>
<?php include 'footer.php'; ?>