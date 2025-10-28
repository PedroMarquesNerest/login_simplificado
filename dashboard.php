<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Petshop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Bem-vindo ao Petshop, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>Esta é uma área interna protegida.</p>
    <a href="logout.php">Sair</a>
</body>
</html>
