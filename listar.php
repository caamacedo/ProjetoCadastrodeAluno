<?php
session_start();

define('TOTAL_AULAS', 60);

// Só inicializa se ainda não existir
if (!isset($_SESSION['alunos'])) {
    $_SESSION['alunos'] = array(
        array(
            'matricula' => '001',
            'nome' => 'Ana',
            'nota1' => 8.0,
            'nota2' => 7.5,
            'faltas' => 5
        ),
        array(
            'matricula' => '002',
            'nome' => 'Caio',
            'nota1' => 6.0,
            'nota2' => 5.5,
            'faltas' => 12
        )
    );
}

function validarNota($nota) {
    return is_numeric($nota) && $nota >= 0 && $nota <= 10;
}

function validarFaltas($faltas) {
    return is_numeric($faltas) && $faltas >= 0 && $faltas <= TOTAL_AULAS;
}

function buscarPorMatricula($alunos, $matricula) {
    foreach ($alunos as $aluno) {
        if ($aluno['matricula'] == $matricula) {
            return true;
        }
    }
    return false;
}

function calcularMedia($n1, $n2) {
    return ($n1 + $n2) / 2;
}

function verificarSituacao($media, $faltas) {
    if ($faltas > TOTAL_AULAS * 0.25) {
        return "Reprovado por falta";
    } elseif ($media >= 7) {
        return "Aprovado";
    } else {
        return "Reprovado por nota";
    }
}

$msg = '';
$msgTipo = '';

if (isset($_POST['cadastrar'])) {
    $matricula = trim($_POST['matricula']);
    $nome      = trim($_POST['nome']);
    $nota1     = isset($_POST['nota1']) ? $_POST['nota1'] : null;
    $nota2     = isset($_POST['nota2']) ? $_POST['nota2'] : null;
    $faltas    = isset($_POST['faltas']) ? $_POST['faltas'] : null;

    if ($matricula === '' || $nome === '') {
        $msg = 'Matrícula e nome são obrigatórios.';
        $msgTipo = 'erro';
    } elseif (!validarNota($nota1) || !validarNota($nota2)) {
        $msg = 'Notas devem estar entre 0 e 10.';
        $msgTipo = 'erro';
    } elseif (!validarFaltas($faltas)) {
        $msg = 'Número de faltas inválido.';
        $msgTipo = 'erro';
    } elseif (buscarPorMatricula($_SESSION['alunos'], $matricula)) {
        $msg = 'Matrícula já cadastrada!';
        $msgTipo = 'erro';
    } else {
        $_SESSION['alunos'][] = array(
            'matricula' => $matricula,
            'nome'      => $nome,
            'nota1'     => floatval($nota1),
            'nota2'     => floatval($nota2),
            'faltas'    => intval($faltas)
        );
        $msg = 'Aluno cadastrado com sucesso!';
        $msgTipo = 'sucesso';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Alunos</title>
<style>
    body { font-family: Arial; margin: 20px; }
    .erro { color: red; }
    .sucesso { color: green; }
    table { border-collapse: collapse; margin-top: 20px; }
    table, th, td { border: 1px solid #000; padding: 8px; }
</style>
</head>
<body>

<h2>Cadastro de Alunos</h2>

<?php if ($msg): ?>
<p class="<?php echo $msgTipo; ?>"><?php echo $msg; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Matrícula:</label><br>
    <input type="text" name="matricula"><br><br>

    <label>Nome:</label><br>
    <input type="text" name="nome"><br><br>

    <label>Nota 1:</label><br>
    <input type="number" step="0.1" name="nota1"><br><br>

    <label>Nota 2:</label><br>
    <input type="number" step="0.1" name="nota2"><br><br>

    <label>Faltas:</label><br>
    <input type="number" name="faltas"><br><br>

    <button type="submit" name="cadastrar">Cadastrar</button>
</form>

<h2>Lista de Alunos</h2>

<table>
<tr>
    <th>Matrícula</th>
    <th>Nome</th>
    <th>Média</th>
    <th>Faltas</th>
    <th>Situação</th>
</tr>

<?php foreach ($_SESSION['alunos'] as $aluno): 
    $media = calcularMedia($aluno['nota1'], $aluno['nota2']);
    $situacao = verificarSituacao($media, $aluno['faltas']);
?>
<tr>
    <td><?php echo $aluno['matricula']; ?></td>
    <td><?php echo $aluno['nome']; ?></td>
    <td><?php echo number_format($media, 1); ?></td>
    <td><?php echo $aluno['faltas']; ?></td>
    <td><?php echo $situacao; ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>