<form action="../templates/reports.html" method="get">
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <label>از تاریخ</label>
                <input type="date" name="from_date" class="form-control" value="<?php echo isset($_GET['from_date']) ? $_GET['from_date'] : ''; ?>">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>تا تاریخ</label>
                <input type="date" name="to_date" class="form-control" value="<?php echo isset($_GET['to_date']) ? $_GET['to_date'] : ''; ?>">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>برند</label>
                <input type="text" name="brand" class="form-control" value="<?php echo isset($_GET['brand']) ? $_GET['brand'] : ''; ?>">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>کد محصول</label>
                <input type="text" name="product_code" class="form-control" value="<?php echo isset($_GET['product_code']) ? $_GET['product_code'] : ''; ?>">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <label>عنوان</label>
                <input type="text" name="title" class="form-control" value="<?php echo isset($_GET['title']) ? $_GET['title'] : ''; ?>">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>&nbsp;</label><br>
                <input type="submit" class="btn btn-primary" value="فیلتر">
                <a href="../templates/reports.html" class="btn btn-default">بازنشانی</a>
            </div>
        </div>
    </div>
</form>
<hr>