<?php include(__DIR__ . "/../conexao.php"); ?>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
}

.container {
    width: 1000px;
    max-width: 95%;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

h1, h2 {
    text-align: center;
    color: #ffffff;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: #fff;
}

th {
    background: #667eea;
    color: white;
    padding: 12px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f5f7ff;
}

</style>

<?php
$id = isset($_GET['id']) ? $_GET['id'] : 0;

$sql = "
SELECT 
emprestimos.*,
equipamentos.nome AS equipamento_nome
FROM emprestimos
JOIN equipamentos ON equipamentos.id = emprestimos.id_equipamento
WHERE emprestimos.id_usuario = $id
ORDER BY emprestimos.data_emprestimo DESC
";

$resultado = $conexao->query($sql);
?>

<h2>Histórico de Empréstimos do Usuário</h2>

<table border="1">
<tr>
<th>Equipamento</th>
<th>Data Empréstimo</th>
<th>Data Devolução</th>
<th>Status</th>
</tr>

<?php
if ($resultado && $resultado->num_rows > 0) {
    while($linha = $resultado->fetch_assoc()){
        echo "<tr>
        <td>{$linha['equipamento_nome']}</td>
        <td>{$linha['data_emprestimo']}</td>
        <td>{$linha['data_devolucao']}</td>
        <td>{$linha['status']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='4'>Nenhum empréstimo encontrado.</td></tr>";
}
?>

</table>