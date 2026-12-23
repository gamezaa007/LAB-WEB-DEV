<?php
$target_dir = "images/"; //กำหนดที่อยู่ในการเก็บรูป
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

//เพิ่มโค้ดตรวจสอบไฟล์ที่อัพโหลดไปแล้ว
if (file_exists($target_file)) {
  echo "<b>ขออภัยคุณได้อัพโหลดไฟล์ซ้ำ.</b>";
  $uploadOk = 0;
}

//เพิ่มโค้ดตรวจสอบขนาดไฟล์
else if ($_FILES["fileToUpload"]["size"] > 51200 ) {
  echo "<b>ไฟล์ Upload ต้องมีขนาดไม่เกิน 50 KB.</b>";
  $uploadOk = 0;
}

//เพิ่มโค้ดตรวจสอบนามสกุลไฟล์
else if ($imageFileType != "jpg" && $imageFileType != "jpeg" && $imageFileType != "gif" && $imageFileType != "txt" && $imageFileType != "docx") {
  echo "<b>ไฟล์ Upload ต้องเป็นนามสกุล .jpeg .jpg .gif .txt หรือ .docx</b>";
  $uploadOk = 0;
}

if ($uploadOk == 0) {
  // มีการแจ้งเตือนในแต่ละเงื่อนไขด้านบนแล้ว
} else {
  if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {

  //เพิ่มโค้ดแสดงรายละเอียดของไฟล์ที่อัพโหลด
    echo "Your File Was Upload Successfully."."<br><br><br>";


    echo "File Name : " . basename($_FILES["fileToUpload"]["name"]) . "<br>";   //แสดงชื่อไฟล์
    echo "Type: " . $imageFileType . "<br>";                                    //แสดงนามสกุลไฟล์
    echo "Size: " . ($_FILES["fileToUpload"]["size"] / 1024 ) . " Kb<br>";       //แสดงขนาดไฟล์
    echo "Stored in: " . $target_file . "<br>";                                 //แสดงที่อยู่ของไฟล์
    if ($imageFileType == "jpeg" || $imageFileType == "jpg" || $imageFileType == "gif") {
      echo "<br><img src=\"" . $target_file . "\" width=\"400\">";              //แสดงรูปภาพ
    }

  } else {
    echo "Sorry, there was an error uploading your file."."<br />";
  }
}
?>
