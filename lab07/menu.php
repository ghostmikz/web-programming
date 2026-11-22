<div class="menu">
    <div class="links">
        <a href="goodregister.php">Register</a>
        <a href="goodlist.php">List</a>
        <a href="goodsearch.php">Search</a>
    </div>
    <?php if (isset($_SESSION["name"])): ?>
        <div class="user">
            <span><?= htmlspecialchars($_SESSION["name"]) ?></span>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    <?php endif; ?>
</div>
