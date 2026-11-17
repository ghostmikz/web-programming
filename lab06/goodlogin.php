<?php
include "db.php";
ini_set("session.cookie_httponly", "0");
session_start();

$errEmail = $errPass = $errLogin = "";
$email = "";

if (isset($_POST["email"])) {
    $email = trim($_POST["email"]);
    $pass  = $_POST["pass"] ?? "";

    $pattern = "/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/";

    if ($email === "") {
        $errEmail = "Email хаяг оруулна уу!";
    } elseif (!preg_match($pattern, $email)) {
        $errEmail = "И-мэйл хаяг буруу байна!";
    }

    if ($pass === "") {
        $errPass = "Нууц үг оруулна уу!";
    }

    if ($errEmail === "" && $errPass === "") {
        $stmt = mysqli_prepare($conn, "SELECT employeeid, name FROM employee WHERE email = ? AND pass = MD5(?)");
        mysqli_stmt_bind_param($stmt, "ss", $email, $pass);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($u = mysqli_fetch_assoc($result)) {
            $_SESSION["employeeid"] = $u["employeeid"];
            $_SESSION["name"] = $u["name"];
            header("Location: list.php");
            exit;
        } else {
            $errLogin = "Нэвтрэх эрхгүй хэрэглэгч";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Нэвтрэх (good)</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="pet.css">
    <script>
        function validateLogin() {
            var email = document.forms["loginForm"]["email"].value.trim();
            var pass = document.forms["loginForm"]["pass"].value;
            var ok = true;
            var eErr = "", pErr = "";
            var re = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;

            if (email === "") {
                eErr = "Email хаяг оруулна уу!";
                ok = false;
            } else if (!re.test(email)) {
                eErr = "И-мэйл хаяг буруу байна!";
                ok = false;
            }
            if (pass === "") {
                pErr = "Нууц үг оруулна уу!";
                ok = false;
            }
            document.getElementById("errEmail").innerHTML = eErr;
            document.getElementById("errPass").innerHTML = pErr;
            return ok;
        }
    </script>
</head>
<body>
    <?php include "../header.php"; ?>
    <div class="content pet">
    <h3>Нэвтрэх (хамгаалалттай хувилбар)</h3>
    <form name="loginForm" action="goodlogin.php" method="post" onsubmit="return validateLogin()" novalidate>
        <div class="grid">
            <label>Email:
                <input type="text" name="email" value="<?= htmlspecialchars($email) ?>">
                <span class="err" id="errEmail"><?= $errEmail ?></span>
            </label>
            <label>Нууц үг:
                <input type="password" name="pass">
                <span class="err" id="errPass"><?= $errPass ?></span>
            </label>
        </div>
        <input type="submit" value="Нэвтрэх">
    </form>
    <p class="msg"><?php echo $errLogin; ?></p>
    <p><a href="badlogin.php">Эмзэг хувилбар (badlogin.php)</a></p>
    </div>
</body>
</html>
