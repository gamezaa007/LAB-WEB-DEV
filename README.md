<div align="center">

<img src="assets/banner.svg" width="100%" alt="LAB-WEB-DEV" />

**งานปฏิบัติการพัฒนาเว็บไซต์ · จากหน้าเว็บ HTML ธรรมดา สู่หน้าเว็บ PHP ที่รับฟอร์มและจำผู้ใช้ได้**

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)

[![PHP Check](https://github.com/gamezaa007/LAB-WEB-DEV/actions/workflows/php-check.yml/badge.svg?branch=main)](https://github.com/gamezaa007/LAB-WEB-DEV/actions/workflows/php-check.yml)

</div>

---

## 🗺️ เส้นทางการเรียน

```
 ┌──────────────────┐      ┌──────────────────┐      ┌──────────────────┐      ┌──────────────────┐
 │  1. HTML + CSS   │ ───▶ │  2. PHP พื้นฐาน    │ ───▶ │  3. ฟอร์ม + State  │ ───▶ │  4. Upload       │
 │  เว็บไซต์ 4 หน้า    │      │  (LAB6)          │      │  (LAB7)          │      │  (LAB8)          │
 └──────────────────┘      └──────────────────┘      └──────────────────┘      └──────────────────┘
  โครงหน้า · ลิงก์ · รูป      ตัวแปร · เงื่อนไข · ลูป     $_POST · Session · Cookie    include · $_FILES · อัปโหลด
```

## 🌐 ส่วนที่ 1 — เว็บไซต์ส่วนตัวด้วย HTML + CSS

📂 โฟลเดอร์ [`webhtml for student/`](<webhtml for student/webhtml for student/>)

| หน้า | ไฟล์ | สิ่งที่ฝึก |
|---|---|---|
| 🏠 หน้าแรก | [`index.html`](<webhtml for student/webhtml for student/index.html>) | โครงหน้า, รูปพื้นหลัง, โลโก้, ข้อความต้อนรับ |
| 🙋 เกี่ยวกับฉัน | [`about.html`](<webhtml for student/webhtml for student/about.html>) | จัดเนื้อหาเป็นคอลัมน์ด้วย Flexbox |
| 🖼️ แกลเลอรี | [`gallery.html`](<webhtml for student/webhtml for student/gallery.html>) | แสดงรูปภาพหลายรูป |
| 🔗 ลิงก์ | [`links.html`](<webhtml for student/webhtml for student/links.html>) | ลิงก์ไปเว็บไซต์ภายนอก |

## ⚙️ ส่วนที่ 2 — หน้าเว็บแบบ Dynamic ด้วย PHP

📂 โฟลเดอร์ [`LAB6/phpforSTD/`](LAB6/phpforSTD/phpforSTD/)

| หน้า | ไฟล์ | สิ่งที่ฝึก |
|---|---|---|
| 🏠 ข้อมูลส่วนตัว | [`home.php`](LAB6/phpforSTD/phpforSTD/home.php) | ตัวแปร, แยกชื่อ-นามสกุลด้วย `explode()`, คำนวณอายุด้วย `date_diff()` |
| 🔀 เงื่อนไข | [`php1.php`](LAB6/phpforSTD/phpforSTD/php1.php) | `if` / `else` เลือกข้อความทักทายตามวันในสัปดาห์ |
| 🧮 ฟังก์ชัน | [`php2.php`](LAB6/phpforSTD/phpforSTD/php2.php) | สร้างและเรียกใช้ฟังก์ชัน เช่น `add(2, 20)` |
| 🔁 ลูป | [`loop.php`](LAB6/phpforSTD/phpforSTD/loop.php) | `for` นับถอยหลังตามจำนวนวันของเดือนเกิด |

## 📝 ส่วนที่ 3 — ฟอร์ม, Session และ Cookie

📂 โฟลเดอร์ [`LAB7/`](LAB7/)

### LAB7.1 — ฟอร์มสมัครสมาชิก

| ไฟล์ | สิ่งที่ฝึก |
|---|---|
| [`form.php`](LAB7/LAB7.1/form.php) | ฟอร์มที่มี text, password, select, radio, checkbox (`interest[]`) และ textarea |
| [`result.php`](LAB7/LAB7.1/result.php) | รับค่าด้วย `$_POST` และ `$_REQUEST`, แสดงค่าจาก checkbox ด้วย `implode()`, กัน XSS ด้วย `htmlspecialchars()` |

| ฟอร์ม | ผลลัพธ์หลังกด Submit |
|---|---|
| <img src="LAB7/LAB7.1/1-form.png" width="400" /> | <img src="LAB7/LAB7.1/2-result.png" width="400" /> |

### LAB7.2 — จำชื่อผู้ใช้ด้วย Session

| ไฟล์ | สิ่งที่ฝึก |
|---|---|
| [`login.php`](LAB7/LAB7.2/login.php) | ฟอร์มกรอกชื่อผู้ใช้ |
| [`welcome.php`](LAB7/LAB7.2/welcome.php) | `session_start()` เก็บชื่อไว้ใน `$_SESSION` ปิดเบราว์เซอร์แล้วค่าจะหาย |

| หน้า login | หลังเข้าสู่ระบบ | ปิดเบราว์เซอร์แล้วเปิดใหม่ |
|---|---|---|
| <img src="LAB7/LAB7.2/1-login.png" width="260" /> | <img src="LAB7/LAB7.2/2-welcome.png" width="260" /> | <img src="LAB7/LAB7.2/3-after-reopen.png" width="260" /> |

### LAB7.3 — จำชื่อผู้ใช้ด้วย Cookie

| ไฟล์ | สิ่งที่ฝึก |
|---|---|
| [`login.php`](LAB7/LAB7.3/login.php) | ฟอร์มกรอกชื่อผู้ใช้ |
| [`save.php`](LAB7/LAB7.3/save.php) | `setcookie()` อายุ 1 ชั่วโมง แล้ว redirect ด้วย `header("Location: ...")` |
| [`welcome.php`](LAB7/LAB7.3/welcome.php) | อ่านค่าจาก `$_COOKIE` ปิดเบราว์เซอร์แล้วค่ายังอยู่ มีปุ่ม Logout |
| [`logout.php`](LAB7/LAB7.3/logout.php) | ลบคุกกี้โดยตั้งเวลาหมดอายุเป็นอดีต |

| หน้า login | หลังเข้าสู่ระบบ | หลังกด Logout |
|---|---|---|
| <img src="LAB7/LAB7.3/1-login.png" width="260" /> | <img src="LAB7/LAB7.3/2-welcome.png" width="260" /> | <img src="LAB7/LAB7.3/3-after-logout.png" width="260" /> |

> 💡 **Session ต่างจาก Cookie อย่างไร:** Session เก็บค่าไว้ฝั่งเซิร์ฟเวอร์และหายเมื่อปิดเบราว์เซอร์ ส่วน Cookie เก็บไว้ในเบราว์เซอร์และอยู่จนกว่าจะหมดอายุ

## 📤 ส่วนที่ 4 — Include และ Upload File

📂 โฟลเดอร์ [`LAB8/`](LAB8/)

| ไฟล์ | สิ่งที่ฝึก |
|---|---|
| [`home.php`](LAB8/home.php) | หน้าแรกธีม 5 เกาะในไทย ดึงเมนูมาแสดงด้วย `include()` |
| [`include.php`](LAB8/include.php) | เมนูลิงก์ไปเว็บไซต์ของ 5 สถานที่, หน้า Gallery และ Social Media |
| [`gallery.php`](LAB8/gallery.php) | ฟอร์มอัปโหลดไฟล์ด้วย `enctype="multipart/form-data"` |
| [`upload.php`](LAB8/upload.php) | ตรวจไฟล์ซ้ำ, ขนาดไม่เกิน 50 KB, นามสกุล แล้วเก็บไฟล์ด้วย `move_uploaded_file()` |

| หน้าแรก | หน้า Gallery |
|---|---|
| <img src="LAB8/1-home.png" width="400" /> | <img src="LAB8/2-gallery.png" width="400" /> |

| อัปโหลดสำเร็จ | ไฟล์ซ้ำ |
|---|---|
| <img src="LAB8/3-upload-success.png" width="400" /> | <img src="LAB8/4-upload-duplicate.png" width="400" /> |

| นามสกุลไม่ถูกต้อง | ขนาดเกิน 50 KB |
|---|---|
| <img src="LAB8/5-upload-type.png" width="400" /> | <img src="LAB8/6-upload-size.png" width="400" /> |

## ▶️ วิธีเปิดดู

**HTML:** ดับเบิลคลิกไฟล์ `index.html` เปิดในเบราว์เซอร์ได้เลย

**PHP:** ต้องรันผ่านเซิร์ฟเวอร์ PHP เช่น เปิดเซิร์ฟเวอร์ที่โฟลเดอร์หลักของ repo

```bash
php -S localhost:8000
```

แล้วเปิด

- http://localhost:8000/LAB6/phpforSTD/phpforSTD/home.php
- http://localhost:8000/LAB7/LAB7.1/form.php
- http://localhost:8000/LAB7/LAB7.2/login.php
- http://localhost:8000/LAB7/LAB7.3/login.php
- http://localhost:8000/LAB8/home.php

หรือใช้ [Laragon](https://laragon.org/) / [XAMPP](https://www.apachefriends.org/) วางโฟลเดอร์ไว้ใน `www` / `htdocs`

> 🔒 ข้อมูลส่วนตัวบางอย่าง เช่น วันเกิด ถูกแทนด้วยค่าตัวอย่างก่อนเผยแพร่

---

<div align="center">

⭐ งานปฏิบัติการรายวิชาพัฒนาเว็บไซต์ · มหาวิทยาลัยเทคโนโลยีสุรนารี

</div>
