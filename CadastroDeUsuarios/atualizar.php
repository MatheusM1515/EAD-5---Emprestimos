<?php
include(__DIR__ . "/../conexao.php");

$id = $_POST['id'];
$codigo = $_POST['codigo'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$tipo_de_usuario = $_POST['tipo_de_usuario'];

$sql = "UPDATE usuarios SET codigo='$codigo', nome='$nome', email='$email', telefone='$telefone', tipo_de_usuario='$tipo_de_usuario' WHERE id=$id";

if ($conexao->query($sql) === TRUE) {
    header("Location: index.php?msg=Usuário atualizado com sucesso!");
    exit;
} else {
    header("Location: index.php?msg=Erro ao atualizar o usuário!");
    exit;
}
?>