<?php include 'header.php'; ?>
    <div class="page-header clearfix">
        <h2 class="pull-left">جزئیات اخبار</h2>
        <a href="add_news.html" class="btn btn-success pull-right">افزودن خبر جدید</a>
    </div>
    <?php
    include '../src/news/news.php';
    ?>
<?php include 'footer.php'; ?>