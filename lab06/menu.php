<div class="menu">
    <a href="register.php">Register</a>
    <a href="list.php">List</a>
    <a href="search.php">Search</a>
    <?php if (isset($_SESSION["name"])): ?>
        <span><?= htmlspecialchars($_SESSION["name"]) ?></span>
        <a href="logout.php">Logout</a>
    <?php endif; ?>
</div>
<div class="menu good">
    <a href="goodregister.php">goodRegister</a>
    <a href="goodsearch.php">goodSearch</a>
</div>
