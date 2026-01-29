<?php
session_start();
require 'db.php';


if(!isset($_SESSION['user']) || $_SESSION['user']['role']!=='professor'){
    header("Location: login.php");
    exit;
}


if(isset($_POST['submit'])){
    $titulo = $_POST['titulo'];
    $data_hora_inicio = $_POST['data_hora_inicio'];
    $duracao = (int)$_POST['duracao'];
    $criado_por = $_SESSION['user']['id'];
    $num_questoes = (int)$_POST['num_questoes']; 
    $pontuacao = (float)$_POST['pontuacao'];


    $stmt = $pdo->prepare("INSERT INTO exames (titulo, data_hora_inicio, duracao_minutos, criado_por) VALUES (?,?,?,?)");
    $stmt->execute([$titulo, $data_hora_inicio, $duracao, $criado_por]);
    $exame_id = $pdo->lastInsertId();


    $stmt = $pdo->prepare("SELECT id FROM questoes WHERE criado_por=? ORDER BY RAND() LIMIT $num_questoes");
    $stmt->execute([$criado_por]);
    $questoes = $stmt->fetchAll();

    if(count($questoes) < $num_questoes){
        echo "<p>Não há questões suficientes para criar este exame.</p>";
        exit;
    }


    $ordem = 1;
    foreach($questoes as $q){
        $stmt2 = $pdo->prepare("INSERT INTO exame_questoes (exame_id, questao_id, pontuacao, ordem) VALUES (?,?,?,?)");
        $stmt2->execute([$exame_id, $q['id'], $pontuacao, $ordem]);
        $ordem++;
    }

    echo "<p>Exame criado com sucesso!</p>";
}


$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM questoes WHERE criado_por=?");
$stmt->execute([$_SESSION['user']['id']]);
$total_questoes = $stmt->fetch()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Criar Exame</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Criar Exame</h1>
    <a href="dashboard.php">Voltar ao Dashboard</a>

    <form method="post">
        <label>Título:</label>
        <input type="text" name="titulo" required><br>

        <label>Data e Hora Início:</label>
        <input type="datetime-local" name="data_hora_inicio" required><br>

        <label>Duração (minutos):</label>
        <input type="number" name="duracao" required><br>

        <label>Número de Questões (max <?= $total_questoes ?>):</label>
        <input type="number" name="num_questoes" max="<?= $total_questoes ?>" required><br>

        <label>Pontuação por questão:</label>
        <input type="number" name="pontuacao" value="1" required><br>

        <button type="submit" name="submit">Criar Exame</button>
    </form>
</body>
</html>
