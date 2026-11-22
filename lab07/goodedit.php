<?php
include "auth.php";
isLogin();
include "db.php";
include "cache.php";
$petid = (int) ($_REQUEST["petid"] ?? 0);
$msg = "";

if (isset($_POST["petid"])) {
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
        $stmt = mysqli_prepare($conn, "UPDATE pet SET name=?, owner=?, type=?, gender=?, birth=? WHERE petid=?");
        mysqli_stmt_bind_param($stmt, "sssssi", $name, $owner, $type, $gender, $birth, $petid);
        mysqli_stmt_execute($stmt);
        flush_pet_cache($cache);
        $msg = "Data updated (cache flushed)";
    }
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Засварлах (good)</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="pet.css">
</head>
<body>
    <?php include "../header.php"; ?>
    <div class="content pet">
    <?php include "menu.php"; ?>
    <h3>PET Edit (хамгаалалттай)</h3>
    <form action="goodedit.php" method="post">
        <input type="hidden" name="petid" value="<?= $petid ?>">
        <div class="grid">
            <label>Name:<input type="text" name="name" maxlength="20" required value="<?= htmlspecialchars($_REQUEST["name"] ?? "") ?>"></label>
            <label>Owner:<input type="text" name="owner" maxlength="20" required value="<?= htmlspecialchars($_REQUEST["owner"] ?? "") ?>"></label>
            <label>Type:<input type="text" name="type" maxlength="20" required value="<?= htmlspecialchars($_REQUEST["type"] ?? "") ?>"></label>
            <label>Gender:
                <select name="gender">
                    <option value="m">Male</option>
                    <option value="f" <?php if (($_REQUEST["gender"] ?? "") == "f") echo "selected"; ?>>Female</option>
                </select>
            </label>
            <label>Birth:<input type="date" name="birth" max="<?= date("Y-m-d") ?>" required value="<?= htmlspecialchars($_REQUEST["birth"] ?? "") ?>"></label>
        </div>
        <input type="submit" value="Save"> <input type="reset" value="reset">
    </form>
    <p class="msg"><?php echo $msg; ?></p>
    </div>
</body>
</html>
