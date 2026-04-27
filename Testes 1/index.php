<?php
$conn = pg_connect("host=localhost dbname=cadastro user=postgres password=1234");

if (!$conn) {
    die("Erro na conexão");
}
?>

<?php
include "conexao.php";

$nome = $_POST["nome"];
$email = $_POST["email"];

$query = "INSERT INTO clientes (nome, email) VALUES ($1, $2)";
pg_query_params($conn, $query, [$nome, $email]);
?>

<?php
include "conexao.php";

$result = pg_query($conn, "SELECT * FROM clientes");

$clientes = [];

while ($row = pg_fetch_assoc($result)) {
$clientes[] = $row;
}

echo json_encode($clientes);
?>