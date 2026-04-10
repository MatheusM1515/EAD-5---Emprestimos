<?php
include(__DIR__ . "/../conexao.php");

$id = $_GET['id'];
$sql = "SELECT * FROM equipamentos WHERE id = $id";
$resultado = $conexao->query($sql);
$equipamento = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Equipamento</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<h1>Editar Equipamento</h1>

<form action="atualizar.php" method="POST">
<input type="hidden" name="id" value="<?php echo $equipamento['id']; ?>">
<input type="text" name="codigo" value="<?php echo $equipamento['codigo']; ?>" required>
<input type="text" name="nome" value="<?php echo $equipamento['nome']; ?>" required>
<input type="text" name="categoria" value="<?php echo $equipamento['categoria']; ?>" required>
<input type="number" name="numero_de_patrimonio" value="<?php echo $equipamento['numero_de_patrimonio']; ?>" required>
<input type="text" name="estado_de_conservacao" value="<?php echo $equipamento['estado_de_conservacao']; ?>" required>
<button type="submit">Atualizar</button>
</form>

</div>
</body>
</html>