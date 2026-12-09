<?php
/* ลายเซ็นที่ 1 — result.php : แสดงผล
   เงื่อนไข: ให้ใช้ 2 ใน 3 ตัวแปรในการรับค่า ($_POST, $_GET, $_REQUEST)
   ไฟล์นี้ใช้ $_POST และ $_REQUEST */

$login    = isset($_POST["login"])       ? $_POST["login"]       : "";
$password = isset($_POST["password"])    ? $_POST["password"]    : "";
$language = isset($_REQUEST["language"]) ? $_REQUEST["language"] : "";
$gender   = isset($_REQUEST["gender"])   ? $_REQUEST["gender"]   : "";
$comment  = isset($_REQUEST["comment"])  ? $_REQUEST["comment"]  : "";

// interest เป็น checkbox หลายค่า -> รับเป็น array
$interest = isset($_POST["interest"]) ? $_POST["interest"] : array();
?>
<html>
<head><meta charset="UTF-8"><title>Register Result</title></head>
<body>
<h1>Registration Result</h1>

<b>Login:</b> <?php echo htmlspecialchars($login); ?><br />
<b>Password:</b> <?php echo htmlspecialchars($password); ?><br />
<b>Language:</b> <?php echo htmlspecialchars($language); ?><br />
<b>Gender:</b> <?php echo htmlspecialchars($gender); ?><br />

<b>Interest:</b>
<?php
  if (count($interest) > 0) {
    echo implode(", ", array_map("htmlspecialchars", $interest));
  } else {
    echo "ไม่ได้เลือก";
  }
?>
<br />

<b>Comment:</b> <?php echo nl2br(htmlspecialchars($comment)); ?><br />

</body>
</html>
