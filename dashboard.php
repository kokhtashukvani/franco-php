<?php
// Initialize the session
session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<?php include 'templates/header.php'; ?>
    <div class="page-header">
        <h1>سلام، <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>. به سایت ما خوش آمدید.</h1>
    </div>
    <p>
        <a href="logout.php" class="btn btn-danger">خروج از حساب کاربری</a>
    </p>
<?php include 'templates/footer.php'; ?>