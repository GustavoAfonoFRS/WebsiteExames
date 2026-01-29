<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!=='aluno'){
    header("Location: login.php");
    exit;
}


$stmt = $pdo->prepare("SELECT * FROM exames WHERE data_hora_inicio <= NOW() ORDER BY data_hora_inicio DESC");
$stmt->execute();
$exames = $stmt->fetchAll();


if(isset($_POST['submit'])){
    $exame_id = $_POST['exame_id'];
    $aluno_id = $_SESSION['user']['id'];
    
    $stmt = $pdo->prepare("INSERT INTO submissoes_exame (exame_id,aluno_id,data_submissao,estado) VALUES (?,?,NOW(),'corrigido')");
    $stmt->execute([$exame_id,$aluno_id]);
    $submissao_id = $pdo->lastInsertId();

    $total = 0;


    $stmt = $pdo->prepare("
        SELECT eq.id as eq_id,q.id as q_id,q.tipo,q.resposta_correta,eq.pontuacao
        FROM exame_questoes eq
        JOIN questoes q ON eq.questao_id = q.id
        WHERE eq.exame_id=?
    ");
    $stmt->execute([$exame_id]);
    $questoes = $stmt->fetchAll();

    foreach($questoes as $q){
        $resp = $_POST['resp_'.$q['q_id']];
        $pont = 0;
        if($q['tipo'] !== 'dissertativa' && $resp === $q['resposta_correta']){
            $pont = $q['pontuacao'];
        }
        $total += $pont;
        $stmt2 = $pdo->prepare("INSERT INTO respostas (submissao_id,questao_id,resposta_dada,pontuacao_atribuida) VALUES (?,?,?,?)");
        $stmt2->execute([$submissao_id,$q['q_id'],$resp,$pont]);
    }

    $stmt = $pdo->prepare("UPDATE submissoes_exame SET pontuacao_total=? WHERE id=?");
    $stmt->execute([$total,$submissao_id]);
    echo "<p>Exame submetido! Sua pontuação: $total</p>";
}

?>

<h1>Fazer Exame</h1>
<?php foreach($exames as $e): ?>
    <h2><?= $e['titulo'] ?> (<?= $e['data_hora_inicio'] ?>)</h2>
    <form method="post">
        <input type="hidden" name="exame_id" value="<?= $e['id'] ?>">
        <?php
        $stmt = $pdo->prepare("
            SELECT eq.id as eq_id,q.id as q_id,q.texto,q.tipo,q.opcoes_json
            FROM exame_questoes eq
            JOIN questoes q ON eq.questao_id = q.id
            WHERE eq.exame_id=?
        ");
        $stmt->execute([$e['id']]);
        $questoes = $stmt->fetchAll();
        foreach($questoes as $q):
            echo "<p>{$q['texto']}</p>";
            if($q['tipo']==='multipla'){
                $opcoes = json_decode($q['opcoes_json']);
                foreach($opcoes as $op){
                    echo "<input type='radio' name='resp_{$q['q_id']}' value='$op' required> $op<br>";
                }
            } elseif($q['tipo']==='verdadeiro_falso'){
                echo "<input type='radio' name='resp_{$q['q_id']}' value='Verdadeiro' required> Verdadeiro<br>";
                echo "<input type='radio' name='resp_{$q['q_id']}' value='Falso' required> Falso<br>";
            } else {
                echo "<textarea name='resp_{$q['q_id']}'></textarea>";
            }
        endforeach;
        ?>
        <button type="submit" name="submit">Submeter Exame</button>
    </form>
<?php endforeach; ?>
