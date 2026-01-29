<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!=='aluno'){
    header("Location: login.php");
    exit;
}

$aluno_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare("
    SELECT s.*, e.titulo
    FROM submissoes_exame s
    JOIN exames e ON s.exame_id = e.id
    WHERE s.aluno_id=?
");
$stmt->execute([$aluno_id]);
$submissoes = $stmt->fetchAll();
?>

<h1>Seus Resultados</h1>
<?php foreach($submissoes as $s): ?>
    <h2><?= $s['titulo'] ?></h2>
    <p>Pontuação: <?= $s['pontuacao_total'] ?></p>
<?php endforeach; ?>
