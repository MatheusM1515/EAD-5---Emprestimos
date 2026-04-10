<?php include(__DIR__ . "/../conexao.php");?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>CRUD de Empréstimos</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<h1>Cadastro de Empréstimos</h1>

<?php 
if(isset($_GET['msg'])) {
    $msg = htmlspecialchars($_GET['msg']);
    $cor = (strpos(strtolower($msg), 'erro') !== false) ? 'red' : 'green';
    echo "<p style='color:$cor'>$msg</p>";
    header("Refresh: 2; url=index.php");
}
?>

<form action="salvar.php" method="POST">

<select name="id_usuario" required>
<option value="">Selecione o usuário</option>
<?php
$usuarios = $conexao->query("SELECT * FROM usuarios");
while($u = $usuarios->fetch_assoc()){
    echo "<option value='{$u['id']}'>{$u['nome']}</option>";
}
?>
</select>

<select name="id_equipamento" required>
<option value="">Selecione o equipamento</option>
<?php
$equipamentos = $conexao->query("SELECT * FROM equipamentos");
while($e = $equipamentos->fetch_assoc()){
    echo "<option value='{$e['id']}'>{$e['nome']}</option>";
}
?>
</select>

<input type="date" name="data_emprestimo" required>
<input type="date" name="data_prevista" required>

<button type="submit">Emprestar</button>
</form>

<h2>Lista de Empréstimos</h2>

<table>
<tr>
<th>ID</th>
<th>Usuário</th>
<th>Equipamento</th>
<th>Data Empréstimo</th>
<th>Data Prevista</th>
<th>Data Devolução</th>
<th>Status</th>
<th>Ações</th>
</tr>

<?php
$sql = "
SELECT 
emprestimos.*,
usuarios.nome AS usuario_nome,
equipamentos.nome AS equipamento_nome
FROM emprestimos
JOIN usuarios ON usuarios.id = emprestimos.id_usuario
JOIN equipamentos ON equipamentos.id = emprestimos.id_equipamento
";

$resultado = $conexao->query($sql);

if ($resultado->num_rows > 0) {
    while ($linha = $resultado->fetch_assoc()) {

        $data_hoje = date('Y-m-d');

        if ($linha['status'] == 'emprestado' && $linha['data_prevista'] < $data_hoje) {

            $conexao->query("
                UPDATE emprestimos 
                SET status = 'atrasado' 
                WHERE id = {$linha['id']}
            ");

            $status = "<span class='status-atrasado'>ATRASADO</span>";

        } elseif($linha['status'] == 'atrasado'){
            $status = "<span class='status-atrasado'>ATRASADO</span>";

        } elseif($linha['status'] == 'emprestado'){
            $status = "<span class='status-emprestado'>EMPRESTADO</span>";

        } elseif($linha['status'] == 'devolvido'){
            $status = "<span class='status-devolvido'>DEVOLVIDO</span>";

        } else {
            $status = $linha['status'];
        }

        echo "<tr>
        <td>{$linha['id']}</td>
        <td>{$linha['usuario_nome']}</td>
        <td>{$linha['equipamento_nome']}</td>
        <td>{$linha['data_emprestimo']}</td>
        <td>{$linha['data_prevista']}</td>
        <td>{$linha['data_devolucao']}</td>
        <td>$status</td>
        <td style='display:flex; gap:6px; justify-content:center;'>
        <a class='editar' href='devolver.php?id={$linha['id']}'>Devolver</a>
        <a class='excluir' href='excluir.php?id={$linha['id']}'>Excluir</a>
        </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='8'>Nenhum empréstimo cadastrado.</td></tr>";
}
?>
</table>

</div>
</body>
</html>