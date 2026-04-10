<?php
include(__DIR__ . "/../conexao.php");

$id = $_GET['id'];

$sql = "DELETE FROM emprestimos WHERE id=$id";

if ($conexao->query($sql)) {
    header("Location: index.php?msg=Empréstimo excluído com sucesso!");
} else {
    header("Location: index.php?msg=Erro ao excluir empréstimo!");
}