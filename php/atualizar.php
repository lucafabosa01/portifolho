<?php

require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $mensagem = trim($_POST["mensagem"]);


    if ($nome == "" || $email == "" || $mensagem == "") {

        die("Preencha todos os campos.");

    }


    $sql = "UPDATE mensagens
            SET nome = :nome,
                email = :email,
                mensagem = :mensagem
            WHERE id = :id";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([

        ":nome" => $nome,

        ":email" => $email,

        ":mensagem" => $mensagem,

        ":id" => $id

    ]);


    header("Location: listar.php");

    exit;

}

?>