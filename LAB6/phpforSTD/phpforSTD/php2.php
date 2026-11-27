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

    .lesson {
        width: 94%;
        margin: 30px auto;
        border-collapse: collapse;
        table-layout: fixed;
        background-color: white;
    }

    .lesson th,
    .lesson td {
        border: 1px solid #888;
        padding: 10px;
        text-align: left;
        vertical-align: top;
    }

    .lesson th {
        background-color: #e8e8e8;
        font-size: 20px;
    }

    .lesson pre {
        margin: 0;
        white-space: pre-wrap;
        line-height: 1.4;
        font-family: Consolas, monospace;
    }

    .lesson p {
        margin: 8px 0;
    }

    .topic {
        color: red;
    }

    .result-screen {
        min-height: 260px;
        padding: 14px;
        border: 1px solid #aaa;
        border-radius: 6px;
        background-color: white;
        font-family: Georgia, serif;
        font-size: 24px;
    }

    @media (max-width: 700px) {
        .lesson,
        .lesson tbody,
        .lesson tr,
        .lesson th,
        .lesson td {
            display: block;
            width: auto;
        }
    }
    </style> 

</head>
<!-- ตั้งรูปพื้นหลังที่นี่ -->
<body background="32.PNG">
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
	
<?php
function add($x, $y)
{
    $total = $x + $y;
    return $total;
}

$answer = add(2, 20);
?>

<table class="lesson">
    <thead>
        <tr>
            <th>คำสั่ง</th>
            <th>ผลลัพธ์</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
                <h3>3.7.4 function4.php</h3>
                <p class="topic">ฟังก์ชัน Return ค่า</p>
                <pre><code>&lt;html&gt;
&lt;body&gt;
&lt;?php
function add($x,$y)
{
    $total=$x+$y;
    return $total;
}
echo "2 + 20 = " . add(2,20);
?&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>
            </td>
            <td>
                <div class="result-screen">
                    2 + 20 = <?php echo $answer; ?>
                </div>
            </td>
        </tr>
    </tbody>
</table>

</body>
</html>