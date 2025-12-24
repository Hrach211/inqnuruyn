<?php
session_start();
include_once 'classes/Database.php';
include_once 'classes/Product.php';

$db = (new Database())->getConnection();
$productObj = new Product($db);

if (isset($_POST['add_product']) && isset($_SESSION['user_id'])) {
    $productObj->add($_POST['name'], $_POST['price']);
}

$products = $productObj->getAll();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Կատալոգ</title>
</head>
<body>
    <nav class="navbar">
        <h1>EcoCatalog</h1>
        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
                <span>Բարև, <b><?php echo $_SESSION['username']; ?></b></span>
                <a href="logout.php" style="margin-left:15px; color:white;">Ելք</a>
            <?php else: ?>
                <a href="login.php" style="color:white; text-decoration:none;">Մուտք</a>
            <?php endif; ?>
        </div>
    </nav>

    <div style="padding: 20px; text-align: center;">
        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="card" style="margin: 0 auto; max-width: 500px;">
                <h3>Ավելացնել նոր ապրանք</h3>
                <form method="POST">
                    <input type="text" name="name" placeholder="Անուն" required>
                    <input type="number" name="price" placeholder="Գին" required>
                    <button type="submit" name="add_product" class="btn">Ավելացնել</button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <div class="product-grid">
        <?php foreach($products as $p): ?>
            <div class="product-item">
                <h3 style="margin-top:0;"><?php echo htmlspecialchars($p['name']); ?></h3>
                <p style="color: var(--dark-green); font-weight: bold;">Գինը: <?php echo $p['price']; ?> ֏</p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>