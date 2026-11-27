<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@200;500&family=Sarabun&display=swap" rel="stylesheet">
    <title>My Home Page</title>
    <!-- #### ส่วนของ CSS ตกแต่งเว็บไซต์ ### -->
    <link href="https://fonts.googleapis.com/css?family=Abel&display=swap" rel="stylesheet">
    <style>
    body, html {
    background-size: cover;
    font-family: 'Kanit', sans-serif;
    }
    a{
        text-decoration: none;
        color: black;
    }
    img,H2{

        display: inline;
    }
    .row {
    display: flex;
    }

    .column {
    flex: 50%;
    }

    .countdown {
        width: 360px;
        max-width: 90%;
        margin: 50px auto;
        padding: 10px;
        font-size: 16px;
    }

    .countdown p {
        margin: 5px 0;
    }
    </style> 

</head>
<!-- ตั้งรูปพื้นหลังที่นี่ -->
<body background="34.png">
    <div class="row">
        
        <div class="column" align="right" style="padding-right: 20px;padding-top: 40px;">
            <!-- ใส่ลิงก์ในหน้าเว็บที่นี่ -->
            <a href="home.php"><strong>HOME</strong></a><strong> |
            <a href="php1.php"><strong>PHP 1</strong></a><strong> |
            <a href="php2.php"><strong>PHP 2</strong></a><strong> |
            <a href="loop.php"><strong>LOOP</strong></a><strong>
            </strong>
        </div>
		
    </div>
	<hr/>

<?php
$birthDate = new DateTime("2000-01-01");
$daysInBirthMonth = (int)$birthDate->format("t");
$birthday = $birthDate->format("F j");
$message = "";
?>

<div class="countdown">
    <p>My Birthday is <?php echo htmlspecialchars($birthday, ENT_QUOTES, "UTF-8"); ?></p>

    <?php if ($daysInBirthMonth === 30): ?>
        <?php for ($count = 30; $count >= 0; $count -= 10): ?>
            <p>Countdown: <?php echo $count; ?></p>
        <?php endfor; ?>
        <?php $message = "Wish you all the happiness in the world!"; ?>
    <?php elseif ($daysInBirthMonth === 31): ?>
        <?php for ($count = 31; $count >= 1; $count -= 5): ?>
            <p>Countdown: <?php echo $count; ?></p>
        <?php endfor; ?>
        <?php $message = "May all your dreams come true!"; ?>
    <?php elseif ($daysInBirthMonth === 28 || $daysInBirthMonth === 29): ?>
        <?php $message = "May your life be colorful!"; ?>
    <?php endif; ?>

    <p><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
</div>
</body>
</html>