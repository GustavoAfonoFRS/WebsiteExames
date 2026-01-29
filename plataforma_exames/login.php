<?php
session_start();
require 'db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $_POST['email'];
    $senha = $_POST['senha'];


    $stmt = $pdo->prepare("SELECT * FROM alunos WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    $role = 'aluno';

    if(!$user){
  
        $stmt = $pdo->prepare("SELECT * FROM professores WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        $role = 'professor';
    }

    if($user && password_verify($senha,$user['senha'])){
        $_SESSION['user'] = ['id'=>$user['id'],'nome'=>$user['nome'],'role'=>$role];
        header("Location: dashboard.php");
    } else {
        echo "Login inválido";
    }
}
?>

<form method="post">
    Email: <input type="email" name="email" required><br>
    Senha: <input type="password" name="senha" required><br>
    <button type="submit">Login</button>
</form>
