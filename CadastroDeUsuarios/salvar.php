<?php
include(__DIR__ . "/../conexao.php");

$codigo = $_POST['codigo'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$tipo_de_usuario = $_POST['tipo_de_usuario'];

$sql = "INSERT INTO usuarios (codigo, nome, email, telefone, tipo_de_usuario) VALUES ('$codigo', '$nome', '$email', '$telefone', '$tipo_de_usuario')";

if ($conexao->query($sql) === TRUE) {
    header("Location: index.php?msg=Usuário cadastrado com sucesso!");
    exit;
} else {
    header("Location: index.php?msg=Erro ao cadastrar o usuário!");
    exit;
}
?>