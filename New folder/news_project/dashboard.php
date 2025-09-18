<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'header.php';
?>

<div class="text-center">
    <h2> مرحبًا، <?php echo $_SESSION['user_name']; ?></h2>
    <p class="lead">اختر ما ترغب في فعله من الخيارات أعلاه.</p>
</div>

<?php include 'footer.php'; ?>
