<?php
session_start();
/* ลายเซ็นที่ 2 — welcome.php : แสดงชื่อจาก $_SESSION
   เงื่อนไข: เก็บชื่อผู้ใช้ไว้ใน Session และแสดงในหน้านี้
            เมื่อปิด Browser แล้วเปิดใหม่ ค่าต้องหายไป */

if (isset($_POST['user']) && $_POST['user'] !== "") {
    $_SESSION['user'] = $_POST['user'];
}
?>
<html>
<head><meta charset="UTF-8"></head>
<body>
<?php
if (isset($_SESSION['user'])) {
    echo "Welcome " . htmlspecialchars($_SESSION['user']) . "<br/>";
    echo "<b>ปิดเบราว์เซอร์แล้วเปิดใหม่ ค่านี้จะหายไป</b>";
} else {
    echo "ยังไม่ได้เข้าสู่ระบบ <a href='login.php'>กลับไปเข้าสู่ระบบ</a>";
}
?>
</body>
</html>
