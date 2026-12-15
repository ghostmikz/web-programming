<?php $lab = basename(dirname($_SERVER["PHP_SELF"])); ?>
<div class="header">
    <select onchange="location.href = this.value">
        <optgroup label="Лабораторийн ажил">
            <option value="../lab01/convert.php" <?= $lab == "lab01" ? "selected" : "" ?>>Lab 1</option>
            <option value="../lab02/login_form.php" <?= $lab == "lab02" ? "selected" : "" ?>>Lab 2</option>
            <option value="../lab03/convert_lab03.php" <?= $lab == "lab03" ? "selected" : "" ?>>Lab 3</option>
            <option value="../lab04/poll.php" <?= $lab == "lab04" ? "selected" : "" ?>>Lab 4</option>
            <option value="../lab05/list.php" <?= $lab == "lab05" ? "selected" : "" ?>>Lab 5</option>
            <option value="../lab06/badlogin.php" <?= $lab == "lab06" ? "selected" : "" ?>>Lab 6</option>
            <option value="../lab07/goodlogin.php" <?= $lab == "lab07" ? "selected" : "" ?>>Lab 7</option>
            <option value="http://localhost:8000/student">Lab 8</option>
        </optgroup>
        <optgroup label="Бие даалт">
            <option value="../project01/buyonline.html" <?= $lab == "project01" ? "selected" : "" ?>>Бие даалт 1: BuyOnline</option>
            <option value="../project02/" <?= $lab == "project02" ? "selected" : "" ?>>Бие даалт 2: Онлайн номын сан</option>
        </optgroup>
        <optgroup label="Нэмэлт оноо">
            <option value="../bonus/shop.php" <?= $lab == "bonus" ? "selected" : "" ?>>QPay төлбөр</option>
        </optgroup>
    </select>
</div>
