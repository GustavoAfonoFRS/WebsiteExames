<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'professor'){
    header("Location: login.php");
    exit;
}


if(isset($_POST['submit'])){
    $texto = $_POST['texto'];
    $tipo = $_POST['tipo'];
    $opcoes = $tipo === 'multipla' ? json_encode($_POST['opcoes']) : null;
    $resposta_correta = $_POST['resposta_correta'];
    $dificuldade = $_POST['dificuldade'];
    $disciplina = $_POST['disciplina'];
    $criado_por = $_SESSION['user']['id'];

    $stmt = $pdo->prepare("INSERT INTO questoes (texto,tipo,opcoes_json,resposta_correta,dificuldade,disciplina,criado_por)
                           VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$texto,$tipo,$opcoes,$resposta_correta,$dificuldade,$disciplina,$criado_por]);
    echo "<p>Questão criada com sucesso!</p>";
}


$stmt = $pdo->prepare("SELECT * FROM questoes WHERE criado_por=?");
$stmt->execute([$_SESSION['user']['id']]);
$questoes = $stmt->fetchAll();
?>

<h1>CRUD de Questões</h1>

<h2>Criar Questão</h2>
<form method="post">
    Texto: <textarea name="texto" required></textarea><br>
    Tipo:
    <select name="tipo" id="tipo">
        <option value="multipla">Múltipla Escolha</option>
        <option value="dissertativa">Dissertativa</option>
        <option value="verdadeiro_falso">Verdadeiro/Falso</option>
    </select><br>
    
    <div id="opcoes_div">
        Opção 1: <input type="text" name="opcoes[]"><br>
        Opção 2: <input type="text" name="opcoes[]"><br>
        Opção 3: <input type="text" name="opcoes[]"><br>
        Opção 4: <input type="text" name="opcoes[]"><br>
    </div>
    
    Resposta Correta: <input type="text" name="resposta_correta" required><br>
    Dificuldade:
    <select name="dificuldade">
        <option value="facil">Fácil</option>
        <option value="medio">Médio</option>
        <option value="dificil">Difícil</option>
    </select><br>
    Disciplina: <input type="text" name="disciplina"><br>
    <button type="submit" name="submit">Criar</button>
</form>

<h2>Suas Questões</h2>
<ul>
<?php foreach($questoes as $q): ?>
    <li><?= $q['texto'] ?> (<?= $q['tipo'] ?>)</li>
<?php endforeach; ?>
</ul>

<script>
document.getElementById('tipo').addEventListener('change', function(){
    document.getEle
