<div class="menu">
    <a href="register.php">Register</a>
    <a href="list.php">List</a>
    <a href="search.php">Search</a>
    <a href="goodregister.php">goodRegister</a>
    <a href="goodsearch.php">goodSearch</a>
    <?php if (isset($_SESSION["name"])): ?>
        <span class="right"><?= htmlspecialchars($_SESSION["name"]) ?></span>
        <a href="logout.php" class="logout">Logout</a>
    <?php endif; ?>
</div>
