<div align="center">

<img src="assets/banner.svg" width="100%" alt="LAB-WEB-DEV" />

**งานปฏิบัติการพัฒนาเว็บไซต์ · จากหน้าเว็บ HTML ธรรมดา สู่หน้าเว็บที่คำนวณและแสดงผลด้วย PHP**

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)

</div>

---

## 🗺️ เส้นทางการเรียน

```
 ┌────────────────────────┐        ┌────────────────────────┐
 │  1. HTML + CSS         │  ───▶  │  2. PHP                │
 │  เว็บไซต์ส่วนตัว 4 หน้า   │        │  หน้าเว็บที่ประมวลผลได้     │
 └────────────────────────┘        └────────────────────────┘
   โครงสร้างหน้า · ลิงก์ · รูปภาพ        ตัวแปร · เงื่อนไข · ลูป · ฟังก์ชัน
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

## ▶️ วิธีเปิดดู

**HTML:** ดับเบิลคลิกไฟล์ `index.html` เปิดในเบราว์เซอร์ได้เลย

**PHP:** ต้องรันผ่านเซิร์ฟเวอร์ PHP

```bash
cd "LAB6/phpforSTD/phpforSTD"
php -S localhost:8000
```

แล้วเปิด http://localhost:8000/home.php (หรือใช้ [XAMPP](https://www.apachefriends.org/) วางโฟลเดอร์ไว้ใน `htdocs`)

> 🔒 ข้อมูลส่วนตัวบางอย่าง เช่น วันเกิด ถูกแทนด้วยค่าตัวอย่างก่อนเผยแพร่

---

<div align="center">

⭐ งานปฏิบัติการรายวิชาพัฒนาเว็บไซต์ · มหาวิทยาลัยเทคโนโลยีสุรนารี

</div>
