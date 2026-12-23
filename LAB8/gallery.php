<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gallery</title>

<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css" integrity="sha384-5sAR7xN1Nv6T6+dT2mhtzEpVJvfS3NScPQTrOxhwjIuvcA67KV2R5Jz6kr4abQsz" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet" >
<link rel="stylesheet" href="css/style3.css">


</head>
<body>
  <div class="main-block">
    <div class="left-part">
      <i class="fas fa-regular fa-camera-retro"></i>
      <i class="fas fa-light fa-images"></i>
      <i class="fas fa-grin-wink"></i>
    </div>

    <!-- สร้างฟอร์มอัพโหลดที่นี่ -->
    <form action="upload.php" method="post" enctype="multipart/form-data">
      <h1>Upload file to Gallery</h1>
      <input type="file" name="fileToUpload" id="fileToUpload" required>
      <button type="submit" name="submit">UPLOAD NOW</button>
    </form>

  </div>
</body>
</html>

