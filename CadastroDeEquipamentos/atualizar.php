<?php
include(__DIR__ . "/../conexao.php");

$id = $_POST['id'];
$codigo = $_POST['codigo'];
$nome = $_POST['nome'];
$categoria = $_POST['categoria'];
$numero_de_patrimonio = $_POST['numero_de_patrimonio'];
$estado_de_conservacao = $_POST['estado_de_conservacao'];

$sql = "UPDATE equipamentos SET codigo='$codigo', nome='$nome', categoria='$categoria', numero_de_patrimonio='$numero_de_patrimonio', estado_de_conservacao='$estado_de_conservacao' WHERE id=$id";

if ($conexao->query($sql) === TRUE) {
    header("Location: index.php?msg=Equipamento atualizado com sucesso!");
    exit;
} else {
    header("Location: index.php?msg=Erro ao atualizar o equipamento!");
    exit;
}
?>