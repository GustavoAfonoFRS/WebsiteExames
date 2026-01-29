<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Plataforma de Exames</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Bem-vindo à Plataforma de Exames</h1>
    <?php if(isset($_SESSION['user'])): ?>
        <p>Olá, <?= $_SESSION['user']['nome'] ?>!</p>
        <a href="dashboard.php">Ir para Dashboard</a>
        <a href="logout.php">Sair</a>
    <?php else: ?>
        <a href="login.php">Login</a> | 
        <a href="register.php">Registrar</a>
    <?php endif; ?>
</body>
</html>
