<?php include 'header.php'; ?>
    <div class="page-header clearfix">
        <h2 class="pull-left">جزئیات اطلاعیه ها</h2>
        <a href="add_announcement.html" class="btn btn-success pull-right">افزودن اطلاعیه جدید</a>
    </div>
    <?php
    include '../src/announcements/announcements.php';
    ?>
<?php include 'footer.php'; ?>