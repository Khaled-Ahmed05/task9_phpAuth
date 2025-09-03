<?php
session_start();
require_once "connect/db.php";

$_SESSION["user_id"] = 1;

if (!isset($_SESSION['user_id'])) {
    die("يجب تسجيل الدخول أولاً.");
}
 
$id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = $result -> fetch_assoc();
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $row['password'];
 
    $sql = "UPDATE users SET name='$name', password='$password' WHERE id='$id'";
    if (mysqli_query($conn, $sql)) {
        echo "تم تعديل البيانات.";
    } else {
        echo "خطأ: " . mysqli_error($conn);
    }
}
?>

<form method="post">
    اسم المستخدم: <input type="text" name="name" value="<?= $row['name'] ?>" required><br>
    كلمة المرور الجديدة (اتركها فارغة لو مش هتغيرها):
    <input type="password" name="password"><br>
    <button type="submit">تعديل</button>
</form>