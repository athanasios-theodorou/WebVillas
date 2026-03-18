<nav class="navbar">
    <div class="nav-container">

        <a href="<?= BASE_URL ?>/index.php" class="logo">
            WebVillas
        </a>

        <div class="nav-links">
            <a href="<?= BASE_URL ?>/index.php">Home</a>
            <a href="<?= BASE_URL ?>/search_villas.php">Search</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= BASE_URL ?>/my_images.php">My Villas</a>
                <a href="<?= BASE_URL ?>/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login.php">Login</a>
                <a href="<?= BASE_URL ?>/register.php">Register</a>
            <?php endif; ?>
        </div>

    </div>
</nav>