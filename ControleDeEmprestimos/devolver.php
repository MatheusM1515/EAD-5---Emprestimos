<?php
include(__DIR__ . "/../conexao.php");

$id = $_GET['id'];
$data_devolucao = date('Y-m-d');

$sql = "UPDATE emprestimos 
SET status='devolvido', data_devolucao='$data_devolucao' 
WHERE id=$id";

if ($conexao->query($sql) === TRUE) {
    header("Location: index.php?msg=Equipamento devolvido com sucesso!");
    exit;
} else {
    header("Location: index.php?msg=Erro ao devolver equipamento!");
    exit;
}
?>