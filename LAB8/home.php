<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <meta http-equiv="X-UA-Compatible" content="ie=edge"> -->
    <title>My Home Page</title>

    <!-- #### ส่วนของ CSS ที่เตรียมมาให้เพื่อใช้ตกแต่งเว็บไซต์ ### -->
    <link href="https://fonts.googleapis.com/css?family=Abel&display=swap" rel="stylesheet">
    <link href="css/style2.css" rel="stylesheet">
    <link href="css/place.css" rel="stylesheet">
    
</head>

<!-- ใส่รูปภาพพื้นหลังที่นี่ -->
<body style="background-image: url('images/bg11.png');">
    <div class="row">
        <div class="column">
            <div class="column-bottom">

                <!-- ใส่ชื่อเว็บที่นี่ -->
                <h1 style="color: white; text-shadow: 0 2px 10px black;">Thai Islands</h1>

            </div>
        </div>

		<div class="column">
            <div class="column-right">
                <?php include("include.php"); ?>
            </div>
		</div>

	</div>
        
</body>
</html>
