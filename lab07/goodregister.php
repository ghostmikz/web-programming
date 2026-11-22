<?php
include "auth.php";
isLogin();
include "db.php";
include "cache.php";
$msg = "";

if (isset($_POST["name"])) {
    $name  = htmlspecialchars(trim($_POST["name"]), ENT_QUOTES, "UTF-8");
    $owner = htmlspecialchars(trim($_POST["owner"]), ENT_QUOTES, "UTF-8");
    $type  = htmlspecialchars(trim($_POST["type"]), ENT_QUOTES, "UTF-8");
    $gender = $_POST["gender"];
    $birth = $_POST["birth"];

    if ($name == "" || $owner == "" || $type == "" || $birth == "") {
        $msg = "Бүх талбарыг бөглөнө үү";
    } else if ($gender != "m" && $gender != "f") {
        $msg = "Хүйс буруу байна";
    } else if ($birth > date("Y-m-d")) {
        $msg = "Төрсөн өдөр ирээдүйд байж болохгүй";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO pet(name, owner, type, gender, birth) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $name, $owner, $type, $gender, $birth);
        mysqli_stmt_execute($stmt);
        flush_pet_cache($cache);
        $msg = "Data saved (cache flushed)";
    }
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Бүртгэл (good)</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="pet.css">
</head>
<body>
    <?php include "../header.php"; ?>
    <div class="content pet">
    <?php include "menu.php"; ?>
    <h3>PET Registration (хамгаалалттай)</h3>
    <form action="goodregister.php" method="post">
        <div class="grid">
            <label>Name:<input type="text" name="name" maxlength="20" required></label>
            <label>Owner:<input type="text" name="owner" maxlength="20" required></label>
            <label>Type:
                <select name="type">
                    <option>Dog</option>
                    <option>Cat</option>
                    <option>Hamster</option>
                    <option>Snake</option>
                    <option>Bird</option>
                </select>
            </label>
            <label>Gender:
                <select name="gender">
                    <option value="m">Male</option>
                    <option value="f">Female</option>
                </select>
            </label>
            <label>Birth:<input type="date" name="birth" max="<?= date("Y-m-d") ?>" required></label>
        </div>
        <input type="submit" value="Save"> <input type="reset" value="reset">
    </form>
    <p class="msg"><?php echo $msg; ?></p>
    </div>
</body>
</html>
