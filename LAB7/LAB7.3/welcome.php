<?php /* ลายเซ็นที่ 3 — welcome.php : แสดงชื่อจาก $_COOKIE + ปุ่ม Logout
   เงื่อนไข: ปิด Browser เปิดใหม่ค่ายังอยู่ และมีปุ่ม Logout ให้ล้างค่า */
 ?>
<html>
<body>
<?php
if (isset($_COOKIE['user'])) {
    echo "<h3>Welcome " . htmlspecialchars($_COOKIE['user']) . " </h3>";
    echo "<p>ปิดเบราว์เซอร์แล้วเปิดใหม่ ค่านี้จะยังอยู่</p>";
    echo "<input type='button' value='Logout' onclick=\"window.location.href='logout.php'\" />";

} else {
    echo "ยังไม่มีคุกกี้ <a href='login.php'>กรุณา เข้าสู่ระบบ</a>";
}
?>
</body>
</html>
