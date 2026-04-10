<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Sistema de Controle</title>
<link rel="stylesheet" href="style.css">
<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg, #000000, #0e2fe6);
    margin: 0;
    padding: 0;
}

.container {
    text-align: center;
    margin-top: 100px;
}

h1 {
    color: white;
    margin-bottom: 40px;
}

.card {
    display: inline-block;
    background: white;
    padding: 30px;
    margin: 15px;
    border-radius: 12px;
    width: 220px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.05);
}

a {
    text-decoration: none;
    color: #333;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="container">
    <h2>Sistema de Controle</h2>

    <a href="CadastroDeEquipamentos/index.php">
        <div class="card">📦 Equipamentos</div>
    </a>

    <a href="CadastroDeUsuarios/index.php">
        <div class="card">👤 Usuários</div>
    </a>

    <a href="ControleDeEmprestimos/index.php">
        <div class="card">📋 Empréstimos</div>
    </a>

</div>

</body>
</html>