<?php
include 'db.php';
session_start();
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<div class='alert alert-warning'> هذا الإيميل مسجل مسبقًا.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        if ($stmt->execute()) {
            echo "<div class='alert alert-success'> تم التسجيل بنجاح! <a href='login.php'>سجل الدخول الآن</a></div>";
        } else {
            echo "<div class='alert alert-danger'> فشل في التسجيل.</div>";
        }
    }
}
?>

<h3> تسجيل مستخدم جديد</h3>
<form method="POST">
    <div class="mb-3">
        <label>الاسم:</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>الإيميل:</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>كلمة المرور:</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <input type="submit" value="تسجيل" class="btn btn-success">
</form>

<?php include 'footer.php'; ?>
