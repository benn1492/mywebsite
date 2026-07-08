<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == "admin" && $password == "1234") {

        $_SESSION["login"] = true;
        header("Location: dashboard.php");
        exit;

    } else {

        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";

    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>X-ANZ PANEL</title>

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="login-box">

<h1>X-ANZ PANEL</h1>

<?php
if($error!=""){
echo "<div class='error'>$error</div>";
}
?>

<form method="post">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button>LOGIN</button>

</form>

</div>

</body>
</html>
