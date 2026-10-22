<?php

require_once "conexao.php";

if (!isset($_GET["id"])) {

    die("ID não informado.");

}

$id = $_GET["id"];


$sql = "DELETE FROM mensagens WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id" => $id
]);


header("Location: listar.php");

exit;

?>