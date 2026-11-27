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

.header {
    width: 100%;
    text-align: center;
    margin: 18px auto;
}

.content {
    width: 65%;
    max-width: 900px;
    margin: 0 auto;
    padding: 4px 16px;
    text-align: left;
    background-color: white;
    box-sizing: border-box;
}

.description {
    width: 65%;
    max-width: 900px;
    margin: 0 auto;
    padding: 4px 16px;
    text-align: left;
    font-weight: 500;
    background-color: white;
    box-sizing: border-box;
}

.description p {
    margin: 6px 0;
}

.content pre {
    margin: 0;
    white-space: pre-wrap;
    line-height: 1.4;
    overflow-x: auto;
    font-family: Consolas, monospace;
}
    </style> 

</head>
<!-- ตั้งรูปพื้นหลังที่นี่ -->
<body background="./32.PNG">
    <div class="row">
        
        <div class="column" align="right" style="padding-right: 20px;padding-top: 40px;">
            <!-- ใส่ลิงก์ในหน้าเว็บที่นี่ -->
            <a href="home.php"><strong>HOME</strong></a><strong> |
            <a href="php1.php"><strong>PHP 1</strong></a> |
            <a href="php2.php"><strong>PHP 2</strong></a> |
            <a href="loop.php"><strong>LOOP</strong></a>
            </strong>
        </div>
		
    </div>
	<hr/>

    <div class="header">
        <div class="title">
            <h2>คำสั่งตรวจสอบเงื่อนไข IF - ELSE</h2>
        </div>
    </div>

    <p class="description">- คำสั่ง if ใช้กำหนดเงื่อนไขให้โปรแกรมทำงานเมื่อเงื่อนไขเป็นจริง (True) ส่วนคำสั่ง else ใช้เมื่อเงื่อนไขเป็นเท็จ (False)</p>

    <?php
    $day = date("D");
    if ($day == "Fri") {
        $greeting = "Have a nice weekend";
    } else {
        $greeting = "Have a nice day!";
    }
    ?>

    <div class="content">
        <pre><code>&lt;html&gt;&lt;body&gt;
&lt;?php
$d = date("D");

if ($d == "Fri") {
    echo "Have a nice weekend";
} else {
    echo "Have a nice day!";
}
?&gt;
&lt;/body&gt;&lt;/html&gt;</code></pre>
    </div>
    <p class="description">ผลลัพธ์: <?php echo htmlspecialchars($greeting, ENT_QUOTES, "UTF-8"); ?></p>

    <!-- Footer -->
    <div class="footer"></div>

</body>
</html>