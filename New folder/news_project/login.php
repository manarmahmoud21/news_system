<?php
include 'db.php';
session_start();
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($user_id, $user_name, $hashed_password);
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $user_name;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'> كلمة المرور غير صحيحة.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'> الإيميل غير مسجل.</div>";
    }
}
?>

<h3> تسجيل الدخول</h3>
<form method="POST">
    <div class="mb-3">
        <label>الإيميل:</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>كلمة المرور:</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <input type="submit" value="تسجيل الدخول" class="btn btn-primary">
</form>

<?php include 'footer.php'; ?>
