<?php include(__DIR__ . "/../conexao.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>CRUD de Equipamentos</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<h1>Cadastro de Equipamentos</h1>

<?php 
if(isset($_GET['msg'])) {
    $msg = htmlspecialchars($_GET['msg']);
    $cor = (strpos(strtolower($msg), 'erro') !== false) ? 'red' : 'green';
    echo "<p style='color:$cor'>$msg</p>";
    header("Refresh: 2; url=index.php");
}
?>

<form action="salvar.php" method="POST">
<input type="text" name="codigo" placeholder="Código do equipamento" required>
<input type="text" name="nome" placeholder="Nome do equipamento" required>
<select name="categoria" required>
  <option value="">Selecione uma categoria</option>
  <option value="Apagador">Apagador</option>
  <option value="Projetor">Projetor</option>
  <option value="Notebook">Notebook</option>
  <option value="Mouse">Mouse</option>
  <option value="Caixa de Som">Caixa de Som</option>
  <option value="Câmera">Câmera</option>
</select>
<input type="number" name="numero_de_patrimonio" placeholder="Número de Patrimônio" required>
<select name="estado_de_conservacao" required>
  <option value="">Selecione o estado de conservação</option>
  <option value="novo">Novo</option>
  <option value="seminovo">Semi-novo</option>
  <option value="usado">Usado</option>
  <option value="danificado">Danificado</option>
</select>
<button type="submit">Cadastrar</button>
</form>

<h2>Lista de Equipamentos</h2>

<form method="GET">
    <input type="text" name="busca" placeholder="Buscar equipamentos...">
    <button type="submit">Buscar</button>
</form>

<table>
<tr>
<th>ID</th>
<th>Código</th>
<th>Nome do Equipamento</th>
<th>Categoria</th>
<th>Número de Patrimônio</th>
<th>Estado de Conservação</th>
<th>Status</th> <!-- NOVO -->
<th>Ações</th>
</tr>

<?php
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';

if ($busca != '') {
    $stmt = $conexao->prepare("
    SELECT e.*, 
    CASE 
        WHEN EXISTS (
            SELECT 1 FROM emprestimos em 
            WHERE em.id_equipamento = e.id 
            AND (em.status = 'emprestado' OR em.status = 'atrasado')
        ) 
        THEN 'Emprestado'
        ELSE 'Disponível'
    END as disponibilidade
    FROM equipamentos e
    WHERE e.nome LIKE ? OR e.codigo LIKE ?
    ");
    $param = "%$busca%";
    $stmt->bind_param("ss", $param, $param);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $sql = "
    SELECT e.*, 
    CASE 
        WHEN EXISTS (
            SELECT 1 FROM emprestimos em 
            WHERE em.id_equipamento = e.id 
            AND (em.status = 'emprestado' OR em.status = 'atrasado')
        ) 
        THEN 'Emprestado'
        ELSE 'Disponível'
    END as disponibilidade
    FROM equipamentos e
    ";
    $resultado = $conexao->query($sql);
}

if ($resultado->num_rows > 0) {
    while ($linha = $resultado->fetch_assoc()) {

        // NOVO (status)
        $statusEquip = ($linha['disponibilidade'] == 'Disponível') 
            ? "<span style='color:green;font-weight:bold;'>Disponível</span>" 
            : "<span style='color:red;font-weight:bold;'>Emprestado</span>";

        echo "<tr>
        <td>{$linha['id']}</td>
        <td>{$linha['codigo']}</td>
        <td>{$linha['nome']}</td>
        <td>{$linha['categoria']}</td>
        <td>{$linha['numero_de_patrimonio']}</td>
        <td>{$linha['estado_de_conservacao']}</td>
        <td>$statusEquip</td> <!-- NOVO -->
        <td style='display:flex; gap:6px; justify-content:center;'>
        <a class='editar' href='editar.php?id={$linha['id']}'>Editar</a>
        <a class='excluir' href='excluir.php?id={$linha['id']}'>Excluir</a>
        </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='8'>Nenhum equipamento cadastrado.</td></tr>";
}
?>
</table>
</div>
</body>
</html>