<?php

require_once "conexao.php";

$sql = "SELECT * FROM mensagens ORDER BY id DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute();

$mensagens = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mensagens | Meu Mundo</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <header>

        <nav class="navbar">

            <a href="../index.html" class="logo">
                Meu Mundo
            </a>

            <ul class="menu">

                <li>
                    <a href="../index.html">
                        Início
                    </a>
                </li>

                <li>
                    <a href="../pages/sobre.html">
                        Sobre Mim
                    </a>
                </li>

                <li>
                    <a href="../pages/esportes.html">
                        Esportes
                    </a>
                </li>

                <li>
                    <a href="../pages/carros.html">
                        Carros
                    </a>
                </li>

                <li>
                    <a href="../pages/contato.html">
                        Contato
                    </a>
                </li>

            </ul>

        </nav>

    </header>


    <main>

        <section class="pagina">

            <div class="titulo">

                <p class="tag">
                    ADMINISTRAÇÃO
                </p>

                <h1>
                    Mensagens recebidas
                </h1>

            </div>


            <?php if (count($mensagens) == 0): ?>

                <div class="sobre-texto">

                    <h2>
                        Nenhuma mensagem
                    </h2>

                    <p>
                        Ainda não existem mensagens cadastradas.
                    </p>

                </div>

            <?php else: ?>


                <?php foreach ($mensagens as $mensagem): ?>

                    <div class="sobre-texto">

                        <h2>
                            <?= htmlspecialchars($mensagem["nome"]) ?>
                        </h2>

                        <p>
                            <strong>E-mail:</strong>
                            <?= htmlspecialchars($mensagem["email"]) ?>
                        </p>

                        <p>
                            <strong>Mensagem:</strong>
                            <?= htmlspecialchars($mensagem["mensagem"]) ?>
                        </p>

                        <p>
                            <strong>Data:</strong>
                            <?= htmlspecialchars($mensagem["data_envio"]) ?>
                        </p>


                        <div class="botoes">

                            <a
                                href="editar.php?id=<?= $mensagem["id"] ?>"
                                class="btn"
                            >
                                Editar
                            </a>

                            <a
                                href="excluir.php?id=<?= $mensagem["id"] ?>"
                                class="btn secundario"
                                onclick="return confirm('Deseja realmente excluir esta mensagem?')"
                            >
                                Excluir
                            </a>

                        </div>

                    </div>

                    <br>

                <?php endforeach; ?>


            <?php endif; ?>

        </section>

    </main>


    <footer>

        <p>
            2026 Meu Mundo - Site pessoal
        </p>

    </footer>

</body>

</html>