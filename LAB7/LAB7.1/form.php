<?php /* ลายเซ็นที่ 1 — form.php : ฟอร์มรับข้อมูล (1 ลายเซ็น) */ ?>
<html>
<head><meta charset="UTF-8"><title>Register</title></head>
<body>
<h1>Register</h1>
<form action="result.php" method="post">
<table>
  <tr>
    <td><b>Login:</b></td>
    <td><input type="text" name="login" /></td>
  </tr>

  <tr>
    <td><b>Password:</b></td>
    <td><input type="password" name="password" /></td>
  </tr>

  <tr>
    <td><b>Language:</b></td>
    <td>
      <select name="language">
        <option value="Thai" selected>Thai</option>
        <option value="English">English</option>
        <option value="Chinese">Chinese</option>
      </select>
    </td>
  </tr>

  <tr>
    <td><b>Gender:</b></td>
    <td>
      <input type="radio" name="gender" value="Female" /> Female
      <input type="radio" name="gender" value="Male" /> Male
      <input type="radio" name="gender" value="LGBTQIA+" /> LGBTQIA+
      <input type="radio" name="gender" value="Unspecified" checked /> Unspecified
    </td>
  </tr>

  <tr>
    <td valign="top"><b>Interest:</b></td>
    <td>
      <input type="checkbox" name="interest[]" value="Streaming/Music" checked /> Streaming/Music<br />
      <input type="checkbox" name="interest[]" value="GYM/Fitness" /> GYM/Fitness
      <input type="checkbox" name="interest[]" value="Travel/Hiking" /> Travel/Hiking
    </td>
  </tr>

  <tr>
    <td valign="top"><b>Comment:</b></td>
    <td><textarea name="comment" rows="5" cols="30" placeholder="Hello"></textarea></td>
  </tr>

  <tr>
    <td></td>
    <td><input type="submit" value="Submit" /></td>
  </tr>
</table>
</form>

</body>
</html>
