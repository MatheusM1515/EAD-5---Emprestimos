<?php
include(__DIR__ . "/../conexao.php");

$id = $_GET['id'];

$sql = "DELETE FROM usuarios WHERE id = $id";

if ($conexao->query($sql) === TRUE) {
    header("Location: index.php?msg=Usuário excluído com sucesso!");
    exit;
} else {
    header("Location: index.php?msg=Erro ao excluir o usuário!");
    exit;
}
?>