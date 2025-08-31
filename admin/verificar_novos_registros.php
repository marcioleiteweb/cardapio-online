<?php
include_once("conexao/conexao.php");

// Consulta o último registro
$sql = "SELECT id FROM pedido ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo $row['id']; // Retorna o último ID
} else {
    echo 0; // Nenhum registro encontrado
}

$conn->close();
?>