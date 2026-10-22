<?php

require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $mensagem = trim($_POST["mensagem"]);

    if ($nome == "" || $email == "" || $mensagem == "") {

        die("Preencha todos os campos.");

    }

    $sql = "INSERT INTO mensagens (nome, email, mensagem)
            VALUES (:nome, :email, :mensagem)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":nome" => $nome,
        ":email" => $email,
        ":mensagem" => $mensagem
    ]);

    header("Location: listar.php");

    exit;

}

?>