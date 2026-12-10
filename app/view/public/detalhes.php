<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($objeto['nome']) ?> | AchadosWeb</title>
    <link rel="stylesheet" href="app/view/assets/css/catalogo.css">
</head>

<body>

    <header class="topo">
        <a class="marca" href="index.php">
            <span class="marca-icone">⌕</span>AchadosWeb
        </a>

        <nav>
            <a href="index.php">Início</a>
            <a class="ativo" href="index.php?action=catalogo">Objetos encontrados</a>
            <a href="index.php?action=login">Área da equipe</a>
        </nav>

        <a class="botao" href="index.php?action=catalogo">Voltar à busca</a>
    </header>

    <main class="pagina">

        <p>
            <a href="index.php?action=catalogo">
                ← Voltar para objetos encontrados
            </a>
        </p>

        <section class="detalhe">

            <div class="imagem-detalhe">

                <?php if (!empty($objeto['imagem'])): ?>

                    <img src="<?= htmlspecialchars($objeto['imagem']) ?>"
                         alt="<?= htmlspecialchars($objeto['nome']) ?>">

                <?php else: ?>

                    <img src="app/view/assets/images/sem-foto.png"
                         alt="Objeto sem foto">

                <?php endif; ?>

            </div>

            <div>

                <span class="status">
                    <?= htmlspecialchars($objeto['status']) ?>
                </span>

                <h1>
                    <?= htmlspecialchars($objeto['nome']) ?>
                </h1>

                <p>
                    <?= htmlspecialchars($objeto['descricao']) ?>
                </p>

                <div class="dados">

                    <div class="dado">
                        Categoria
                        <strong>
                            <?= htmlspecialchars($objeto['categoria']) ?>
                        </strong>
                    </div>

                    <div class="dado">
                        Local encontrado
                        <strong>
                            <?= htmlspecialchars($objeto['local_encontrado']) ?>
                        </strong>
                    </div>

                    <div class="dado">
                        Data de registro
                        <strong>
                            <?= date('d/m/Y', strtotime($objeto['data_achado'])) ?>
                        </strong>
                    </div>

                    <div class="dado">
                        Status
                        <strong>
                            <?= htmlspecialchars($objeto['status']) ?>
                        </strong>
                    </div>

                </div>

                <a class="botao"
                   href="index.php?action=solicitacao&id=<?= $objeto['id'] ?>">
                    Solicitar devolução
                </a>

            </div>

        </section>

    </main>

    <footer class="rodape">
        AchadosWeb · Consulte e solicite seu objeto
    </footer>

</body>
</html>