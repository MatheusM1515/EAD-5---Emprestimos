<?php
include(__DIR__ . "/../conexao.php");

$codigo = $_POST['codigo'];
$nome = $_POST['nome'];
$categoria = $_POST['categoria'];
$numero_de_patrimonio = $_POST['numero_de_patrimonio'];
$estado_de_conservacao = $_POST['estado_de_conservacao'];

$sql = "INSERT INTO equipamentos (codigo, nome, categoria, numero_de_patrimonio, estado_de_conservacao) VALUES ('$codigo', '$nome', '$categoria', '$numero_de_patrimonio', '$estado_de_conservacao')";

if ($conexao->query($sql) === TRUE) {
    header("Location: index.php?msg=Equipamento cadastrado com sucesso!");
    exit;
} else {
    header("Location: index.php?msg=Erro ao cadastrar o equipamento!");
    exit;
}
?>