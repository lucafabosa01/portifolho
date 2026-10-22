<?php

require_once "conexao.php";

if (!isset($_GET["id"])) {

    die("ID não informado.");

}

$id = $_GET["id"];

$sql = "SELECT * FROM mensagens WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id" => $id
]);

$mensagem = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mensagem) {

    die("Mensagem não encontrada.");

}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar mensagem | Meu Mundo</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <header>

        <nav class="navbar">

            <a href="../index.html" class="logo">
                Meu Mundo
            </a>

        </nav>

    </header>


    <main>

        <section class="pagina">

            <div class="titulo">

                <p class="tag">
                    EDITAR
                </p>

                <h1>
                    Editar mensagem
                </h1>

            </div>


            <form action="atualizar.php" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?= htmlspecialchars($mensagem["id"]) ?>"
                >


                <label for="nome">
                    Nome
                </label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="<?= htmlspecialchars($mensagem["nome"]) ?>"
                    required
                >


                <label for="email">
                    E-mail
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($mensagem["email"]) ?>"
                    required
                >


                <label for="mensagem">
                    Mensagem
                </label>

                <textarea
                    id="mensagem"
                    name="mensagem"
                    required
                ><?= htmlspecialchars($mensagem["mensagem"]) ?></textarea>


                <button type="submit" class="btn">
                    Atualizar mensagem
                </button>

            </form>

        </section>

    </main>


    <footer>

        <p>
            2026 Meu Mundo - Site pessoal
        </p>

    </footer>

</body>

</html>