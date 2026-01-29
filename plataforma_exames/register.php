<?php
session_start();
require 'db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $tipo = $_POST['tipo']; 

    if($tipo === 'aluno'){
        $numero_aluno = $_POST['numero_aluno'];
        $turma = $_POST['turma'];
        $stmt = $pdo->prepare("INSERT INTO alunos (numero_aluno,nome,email,senha,turma) VALUES (?,?,?,?,?)");
        $stmt->execute([$numero_aluno,$nome,$email,$senha,$turma]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO professores (nome,email,senha) VALUES (?,?,?)");
        $stmt->execute([$nome,$email,$senha]);
    }

    header("Location: login.php");
}
?>

<form method="post">
    Nome: <input type="text" name="nome" required><br>
    Email: <input type="email" name="email" required><br>
    Senha: <input type="password" name="senha" required><br>
    Tipo: <select name="tipo">
        <option value="aluno">Aluno</option>
        <option value="professor">Professor</option>
    </select><br>
    <div id="aluno_fields">
        Número Aluno: <input type="text" name="numero_aluno"><br>
        Turma: <input type="text" name="turma"><br>
    </div>
    <button type="submit">Registrar</button>
</form>

<script>
document.querySelector('select[name="tipo"]').addEventListener('change', function(){
    document.getElementById('aluno_fields').style.display = this.value === 'aluno' ? 'block' : 'none';
});
</script>
