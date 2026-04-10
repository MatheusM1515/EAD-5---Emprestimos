<?php
include(__DIR__ . "/../conexao.php");

$id = $_GET['id'];
$sql = "SELECT * FROM usuarios WHERE id = $id";
$resultado = $conexao->query($sql);
$usuario = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Usuário</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<h1>Editar Usuário</h1>

<form action="atualizar.php" method="POST">
<input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
<input type="text" name="codigo" value="<?php echo $usuario['codigo']; ?>" required>
<input type="text" name="nome" value="<?php echo $usuario['nome']; ?>" required>
<input type="text" name="email" value="<?php echo $usuario['email']; ?>" required>
<input type="text" name="telefone" value="<?php echo $usuario['telefone']; ?>" required>
<input type="text" name="tipo_de_usuario" value="<?php echo $usuario['tipo_de_usuario']; ?>" required>
<button type="submit">Atualizar</button>
</form>

</div>
</body>
</html>