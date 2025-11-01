<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>داشبورد</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.rtlcss.com/bootstrap/v4.0.0/css/bootstrap.min.css" integrity="sha384-P4uhUIGk/q1gaD/N4n99JTIz3Db72AOeaRAKPS8E6VcpeYXFvaWCVncdJegwfJKb" crossorigin="anonymous">
    <script src="../assets/js/jquery-3.3.1.min.js"></script>
    <script src="../assets/js/bootstrap.js"></script>
    <style type="text/css">
        body{
            font-family: "Tahoma";
        }
        .wrapper{
            width: 960px;
            margin: 0 auto;
        }
        .page-header h2{
            margin-top: 0;
        }
        .sidebar{
            width: 200px;
            float: right;
        }
        .content{
            width: 750px;
            float: right;
            margin-right: 10px;
        }
        table tr td:last-child a{
            margin-left: 15px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-header">
                        <h1>سیستم مدیریت محصولات و سفارشات</h1>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="sidebar">
                        <?php include 'sidebar.php'; ?>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="content">
