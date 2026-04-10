<?php
include(__DIR__ . "/../conexao.php");

$id = $_GET['id'];

$sql = "DELETE FROM equipamentos WHERE id = $id";

if ($conexao->query($sql) === TRUE) {
    header("Location: index.php?msg=Equipamento excluído com sucesso!");
    exit;
} else {
    header("Location: index.php?msg=Erro ao excluir o equipamento!");
    exit;
}
?>