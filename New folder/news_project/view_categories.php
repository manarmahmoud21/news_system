<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
include 'header.php';

$result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<h3> الفئات المسجلة</h3>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>رقم</th>
            <th>اسم الفئة</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
