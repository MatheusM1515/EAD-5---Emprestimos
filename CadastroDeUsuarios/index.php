<?php include(__DIR__ . "/../conexao.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>CRUD de Empréstimos</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<h1>Cadastro de Usuários</h1>

<?php 
if(isset($_GET['msg'])) {
    $msg = htmlspecialchars($_GET['msg']);
    $cor = (strpos(strtolower($msg), 'erro') !== false) ? 'red' : 'green';
    echo "<p style='color:$cor'>$msg</p>";
    header("Refresh: 2; url=index.php");
}
?>

<form action="salvar.php" method="POST">
<input type="text" name="codigo" placeholder="Código do usuário" required>
<input type="text" name="nome" placeholder="Nome Completo" required>
<input type="text" name="email" placeholder="Email" required>
<input type="text" name="telefone" placeholder="Telefone" required>
<select name="tipo_de_usuario">
    <option value="">Selecione o tipo de usuário</option>
    <option value="Aluno">Aluno</option>
    <option value="Professor">Professor</option>
    </select>
<button type="submit">Cadastrar</button>

</form>

<h2>Lista de Usuários</h2>

<form method="GET">
    <input type="text" name="busca" placeholder="Buscar usuário...">
    <button type="submit">Buscar</button>
</form>

<table>
<tr>
<th>ID</th>
<th>Código</th>
<th>Nome Completo</th>
<th>Email</th>
<th>Telefone</th>
<th>Tipo de Usuário</th>
<th>Ações</th>
</tr>

<?php
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';

if ($busca != '') {
    $stmt = $conexao->prepare("SELECT * FROM usuarios WHERE nome LIKE ? OR codigo LIKE ?");
    $param = "%$busca%";
    $stmt->bind_param("ss", $param, $param);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $sql = "SELECT * FROM usuarios";
    $resultado = $conexao->query($sql);
}

if ($resultado->num_rows > 0) {
    while ($linha = $resultado->fetch_assoc()) {
        echo "<tr>
        <td>{$linha['id']}</td>
        <td>{$linha['codigo']}</td>
        <td>{$linha['nome']}</td>
        <td>{$linha['email']}</td>
        <td>{$linha['telefone']}</td>
        <td>{$linha['tipo_de_usuario']}</td>
        <td style='display:flex; gap:6px; justify-content:center;'>
        <a class='editar' href='editar.php?id={$linha['id']}'>Editar</a>
        <a class='excluir' href='excluir.php?id={$linha['id']}'>Excluir</a>
        <a class='historico' href='historico.php?id={$linha['id']}'>Histórico</a></a>
        </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='7'>Nenhum usuário cadastrado.</td></tr>";
}
?>
</table>
</div>
</body>
</html>