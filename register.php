<?php
include_once 'classes/Database.php';
include_once 'classes/User.php';

$db = (new Database())->getConnection();
$userObj = new User($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($userObj->register($_POST['username'], $_POST['password'])) {
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Գրանցում</title>
</head>
<body>
    <div class="auth-wrapper">
        <div class="card">
            <h2 style="color: var(--dark-green);">Ստեղծել հաշիվ</h2>
            <form method="POST">
                <input type="text" name="username" placeholder="Մուտքանուն" required>
                <input type="password" name="password" placeholder="Գաղտնաբառ" required>
                <button type="submit" class="btn">Գրանցվել</button>
            </form>
            <p>Արդեն ունե՞ք հաշիվ: <a href="login.php" style="color: var(--dark-green);">Մուտք</a></p>
        </div>
    </div>
</body>
</html>