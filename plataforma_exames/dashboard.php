<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
$role = $_SESSION['user']['role'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Dashboard</h1>
    <p>Olá, <?= $_SESSION['user']['nome'] ?>!</p>
    <a href="logout.php">Sair</a>

    <?php if($role === 'professor'): ?>
        <h2>Menu Professor</h2>
        <ul>
            <li><a href="criar_questao.php">Criar/Editar Questões</a></li>
            <li><a href="criar_exame.php">Criar Exame</a></li>
        </ul>
    <?php else: ?>
        <h2>Menu Aluno</h2>
        <ul>
            <li><a href="fazer_exame.php">Fazer Exame</a></li>
            <li><a href="ver_resultados.php">Ver Resultados</a></li>
        </ul>
    <?php endif; ?>
</body>
</html>
