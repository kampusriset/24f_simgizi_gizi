<?php
session_start();
include 'koneksi.php';

$error = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if($username === "admin" && $password === "admin123"){
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login SIM GIZI</title>
<style>
body{font-family:Arial;background:#f1f5f9;}
.box{width:350px;margin:100px auto;background:#fff;padding:25px;border-radius:10px;}
input{width:100%;padding:10px;margin:8px 0;}
button{width:100%;padding:10px;}
.error{color:red;}
</style>
</head>
<body>
<div class="box">
<h2>Login SIM GIZI</h2>
<?php if($error!=""){ echo "<p class='error'>$error</p>"; } ?>
<form method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>
</div>
</body>
</html>