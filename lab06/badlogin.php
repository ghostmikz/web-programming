<?php
include "db.php";
ini_set("session.cookie_httponly", "0");
session_start();
$msg = "";

if (isset($_POST["email"])) {
    $email = $_POST["email"];
    $pass  = $_POST["pass"];

    $sql = "SELECT * FROM employee WHERE email = '$email' AND pass = MD5('$pass')";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $u = mysqli_fetch_assoc($result);
        $_SESSION["employeeid"] = $u["employeeid"];
        $_SESSION["name"] = $u["name"];
        header("Location: list.php");
        exit;
    } else {
        $msg = "Нэвтрэх эрхгүй хэрэглэгч";
    }
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Нэвтрэх (bad)</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="pet.css">
</head>
<body>
    <?php include "../header.php"; ?>
    <div class="content pet">
    <h3>Нэвтрэх (эмзэг хувилбар)</h3>
    <form action="badlogin.php" method="post">
        <div class="grid">
            <label>Email:<input type="text" name="email"></label>
            <label>Нууц үг:<input type="password" name="pass"></label>
        </div>
        <input type="submit" value="Нэвтрэх">
    </form>
    <p class="msg"><?php echo $msg; ?></p>
    <p><a href="goodlogin.php">Хамгаалалттай хувилбар (goodlogin.php)</a></p>
    </div>
</body>
</html>
