<?php
include 'db.php';

$sql = "SELECT * FROM medicamentos";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    echo "<table border='1'>";
    echo "<tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Preço</th>
            <th>Validade</th>
            <th>Quantidade</th>
            <th>Ações</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nome'] . "</td>";
        echo "<td>" . $row['tipo'] . "</td>";
        echo "<td>" . $row['preco'] . "</td>";
        echo "<td>" . $row['validade'] . "</td>";
        echo "<td>" . $row['quantidade'] . "</td>";
        echo "<td>
                <a href='update.php?id=" . $row['id'] . "'>Editar</a> |
                <a href='delete.php?id=" . $row['id'] . "'>Excluir</a>
              </td>";
        echo "</tr>";
    }

    echo "</table>";

} else {
    echo "Nenhum medicamento cadastrado.";
}

$conn->close();
?>
