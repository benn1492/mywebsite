<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>X-ANZ Panel</title>
<link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="container">

<div class="sidebar">
<h2>X-ANZ</h2>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="create.php">🌐 Create Website</a>
<a href="#">📦 Packages</a>
<a href="#">⚙ Settings</a>
<a href="logout.php">🚪 Logout</a>

</div>

<div class="main">

<h1>Dashboard</h1>

<div class="cards">

<div class="card">
<h2>เว็บไซต์</h2>
<p>0</p>
</div>

<div class="card">
<h2>ออนไลน์</h2>
<p>0</p>
</div>

<div class="card">
<h2>แพ็กเกจ</h2>
<p>7 วัน</p>
</div>

</div>

<h2 style="margin-top:40px;">ยินดีต้อนรับเข้าสู่ X-ANZ PANEL</h2>

<p>เลือกเมนูด้านซ้ายเพื่อเริ่มสร้างเว็บไซต์</p>

</div>

</div>

</body>
</html>
