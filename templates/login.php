<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ورود</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.rtlcss.com/bootstrap/v4.0.0/css/bootstrap.min.css" integrity="sha384-P4uhUIGk/q1gaD/N4n99JTIz3Db72AOeaRAKPS8E6VcpeYXFvaWCVncdJegwfJKb" crossorigin="anonymous">
    <style>
        body{
            font-family: "Tahoma";
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>ورود</h2>
        <p>لطفا اطلاعات خود را برای ورود وارد کنید.</p>
        <form action="login.php" method="post">
            <div class="form-group">
                <label>نام کاربری</label>
                <input type="text" name="username" class="form-control">
                <span class="help-block"></span>
            </div>
            <div class="form-group">
                <label>رمز عبور</label>
                <input type="password" name="password" class="form-control">
                <span class="help-block"></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="ورود">
            </div>
        </form>
    </div>
</body>
</html>