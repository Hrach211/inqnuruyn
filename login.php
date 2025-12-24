<?php
session_start();
include_once 'classes/Database.php';
include_once 'classes/User.php';

$db = (new Database())->getConnection();
$userObj = new User($db);
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userData = $userObj->login($_POST['username'], $_POST['password']);
    if ($userData) {
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['username'] = $userData['username'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Սխալ տվյալներ:";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Մուտք</title>
</head>
<body>
    <div class="auth-wrapper">
        <div class="card">
            <h2 style="color: var(--dark-green);">Մուտք գործել</h2>
            <?php if($error): ?> <p style="color:red;"><?php echo $error; ?></p> <?php endif; ?>
            <form method="POST">
                <input type="text" name="username" placeholder="Մուտքանուն" required>
                <input type="password" name="password" placeholder="Գաղտնաբառ" required>
                <button type="submit" class="btn">Մուտք</button>
            </form>
            <p>Չունե՞ք հաշիվ: <a href="register.php" style="color: var(--dark-green);">Գրանցվել</a></p>
        </div>
    </div>
</body>
</html>