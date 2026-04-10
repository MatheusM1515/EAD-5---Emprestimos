<?php
include(__DIR__ . "/../conexao.php");

$id_usuario = $_POST['id_usuario'];
$id_equipamento = $_POST['id_equipamento'];
$data_emprestimo = $_POST['data_emprestimo'];
$data_prevista = $_POST['data_prevista'];


$check = $conexao->query("
SELECT * FROM emprestimos 
WHERE id_equipamento = $id_equipamento 
AND (status = 'emprestado' OR status = 'atrasado')
");

if ($check->num_rows > 0) {
    header("Location: index.php?msg=Erro: Equipamento já está emprestado!");
    exit;
}


$sql = "INSERT INTO emprestimos 
(id_usuario, id_equipamento, data_emprestimo, data_prevista, status)
VALUES 
('$id_usuario','$id_equipamento','$data_emprestimo','$data_prevista','emprestado')";

if ($conexao->query($sql) === TRUE) {
    header("Location: index.php?msg=Empréstimo realizado com sucesso!");
    exit;
} else {
    header("Location: index.php?msg=Erro ao realizar empréstimo!");
    exit;
}
?>