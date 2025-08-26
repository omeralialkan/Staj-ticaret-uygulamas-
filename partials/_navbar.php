<nav class="navbar navbar-expand-lg bg-danger navbar-dark">
    <div class="container">
        <a href="index.php" class="navbar-brand">ÖAA Ticaret</a>
       
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a href="index.php" class="nav-link active">Anasayfa</a>
            </li>

            <?php if(isAdmin()): ?>
                <li class="nav-item">
                    <a href="admin-categories.php" class="nav-link">Admin Categories</a>
                </li>
                <li class="nav-item">
                    <a href="admin-courses.php" class="nav-link">Admin Ürün</a>
                </li>
            <?php endif; ?> 

        </ul>

        <ul class="navbar-nav me-2">

            <?php if(isLoggedIn()): ?>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">Logout</a>
                </li>
                <li class="nav-item">
                    <a href="login.php" class="nav-link">Hoş geldiniz, <?php echo $_SESSION["username"] ?></a>
                </li>
            <?php else: ?>   
                <li class="nav-item">
                    <a href="login.php" class="nav-link">Login</a>
                </li>
                <li class="nav-item">
                    <a href="register.php" class="nav-link">Register</a>
                </li>
            <?php endif; ?>   
        </ul>
        <ul class="navbar-nav me-4">
             <ul><a href="sepet.php"  class="text-white"><i class="fa-solid fa-cart-shopping"></i></a></ul>

        </ul>

        <form action="courses.php" class="d-flex" method="get">
            <input type="text" name="q" class="form-control me-2" placeholder="Keyword">
            <button type="submit" class="btn btn-warning">Ara</button>
        </form>
    </div>
</nav>