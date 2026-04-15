<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Alunos tumar A</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include("menu.php"); ?>

<div class="content">

<div class="card">

<h2>Cadastrar Aluno</h2>

<p>
Adicione um aluno.
</p>

<br>

<?php
// Mensagem de retorno (opcional)
if (isset($_GET['msg'])) {
    echo "<p style='color: green;'>".$_GET['msg']."</p>";
}
?>

<form action="salvar_aluno.php" method="POST" enctype="multipart/form-data">

<label for="titulo">Número de inscrição:</label>
<input type="text" id="titulo" name="titulo" required>

<label for="autor">Nota 1:</label>
<input type="text" id="autor" name="autor" required>

<label for="autor">Nota 2:</label>
<input type="text" id="autor" name="autor" required>

<label for="ano">Número de faltas:</label>
<input type="number" id="ano" name="ano" min="0" max="<?php echo date('Y'); ?>" required>


<br><br>

<br>

<button class="btn" type="submit">Cadastrar informações</button>

</form>

</div>
</div>

</body>
</html>