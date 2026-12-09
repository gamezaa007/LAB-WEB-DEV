<?php
/* ลายเซ็นที่ 3 — save.php : ตั้งค่า Cookie
   เงื่อนไข: ต้องตั้ง setcookie() ก่อนมี output ใด ๆ */
if (isset($_POST['user']) && $_POST['user'] !== "") {
    setcookie("user", $_POST['user'], time() + 3600); // หมดอายุใน 1 ชั่วโมง
}
header("Location: welcome.php");
exit;
?>
