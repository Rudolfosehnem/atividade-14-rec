<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {

    $nome = $_POST['nome'];
    $tipo = $_POST['tipo'];
    $preco = $_POST['preco'];
    $validade = $_POST['validade'];
    $quantidade = $_POST['quantidade'];

    $sql = "INSERT INTO medicamentos (nome, tipo, preco, validade, quantidade) 
            VALUES ('$nome', '$tipo', '$preco', '$validade', '$quantidade')";

    if ($conn->query($sql) === true) {
        echo "Adicionado com sucesso.";
    } else {
        echo "Erro ao inserir registro: " . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Medicamento</title>
</head>
<body>

    <h2>Cadastrar Novo Medicamento</h2>

    <form method="POST" action="create.php">

        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required>
        <br><br>

        <label for="tipo">Tipo:</label>
        <select name="tipo" id="tipo" required>
            <option value="comprimido">Comprimido</option>
            <option value="xarope">Xarope</option>
            <option value="pomada">Pomada</option>
            <option value="injecao">Injeção</option>
        </select>
        <br><br>

        <label for="preco">Preço:</label>
        <input type="number" step="0.01" name="preco" id="preco" required>
        <br><br>

        <label for="validade">Validade:</label>
        <input type="date" name="validade" id="validade" required>
        <br><br>

        <label for="quantidade">Quantidade:</label>
        <input type="number" name="quantidade" id="quantidade" required>
        <br><br>

        <input type="submit" name="create" value="Adicionar">
    </form>

    <br>

    <div id="tabela-de-consulta">
        <?php include 'read.php'; ?>
    </div>

</body>
</html>
