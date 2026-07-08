<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include "config.php";

$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $subdomain = $_POST["subdomain"];
    $package = $_POST["package"];

    $url = "https://shop.x-anz.com/apiv1.php?action=create";

    $data = [
        "subdomain" => $subdomain,
        "package_id" => $package
    ];

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "X-API-Key: ".$API_KEY
    ]);

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $result = curl_exec($ch);

    curl_close($ch);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Create Website</title>

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

<div class="sidebar">

<h2>X-ANZ</h2>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="create.php">🌐 Create Website</a>
<a href="logout.php">🚪 Logout</a>

</div>

<div class="main">

<h1>สร้างเว็บไซต์</h1>

<form method="post">

<input
type="text"
name="subdomain"
placeholder="ชื่อเว็บไซต์"
required>

<select name="package">

<option value="10">7 วัน</option>
<option value="11">14 วัน</option>
<option value="12">20 วัน</option>
<option value="9">30 วัน</option>
<option value="13">60 วัน</option>
<option value="14">90 วัน</option>
<option value="15">ถาวร</option>

</select>

<button>สร้างเว็บไซต์</button>

</form>

<?php

if($result!=""){

echo "<pre>$result</pre>";

}

?>

</div>

</div>

</body>
</html>
