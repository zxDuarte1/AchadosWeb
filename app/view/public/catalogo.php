<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Objetos encontrados | AchadosWeb</title>
    <link rel="stylesheet" href="app/view/assets/css/catalogo.css">
    <link rel="stylesheet" href="app/view/assets/css/loading.css">
</head>

<body>

    <div id="loading-screen" class="active">
        <div class="spinner"></div>
        <p>Carregando...</p>
    </div>
    <header class="topo"><a class="marca" href="index.php"><span class="marca-icone">⌕</span>AchadosWeb</a>
        <nav><a href="index.php">Início</a><a class="ativo" href="index.php?action=catalogo">Objetos encontrados</a><a
                href="index.php?action=login">Área da equipe</a></nav><a class="botao"
            href="index.php?action=login">Entrar</a>
    </header>
    <main class="pagina">
        <div class="cabecalho">
            <h1>Objetos encontrados</h1>
            <p>Busque objetos disponíveis por nome, categoria ou local.</p>
        </div>
        <form class="filtros"><input type="search" placeholder="Busque por nome ou palavra-chave"><select>
                <option>Todas as categorias</option>
                <option>Material escolar</option>
                <option>Eletrônicos</option>
                <option>Acessórios</option>
            </select><select>
                <option>Todos os locais</option>
                <option>Biblioteca</option>
                <option>Bloco B</option>
                <option>Quadra</option>
            </select><button type="button">Buscar</button></form>
        <section class="grade">

<?php foreach ($objetos as $objeto): ?>

    <article class="cartao">

        <div class="imagem">
            <?php if (!empty($objeto['imagem'])): ?>
                <img src="<?= htmlspecialchars($objeto['imagem']) ?>"
                     alt="<?= htmlspecialchars($objeto['nome']) ?>">
            <?php else: ?>
                <img src="app/view/assets/images/sem-foto.png"
                     alt="Objeto sem foto">
            <?php endif; ?>
        </div>

        <div class="conteudo">

            <span class="status">
                <?= htmlspecialchars($objeto['status']) ?>
            </span>

            <h2>
                <?= htmlspecialchars($objeto['nome']) ?>
            </h2>

            <p class="meta">
                <?= htmlspecialchars($objeto['categoria']) ?>
                ·
                <?= htmlspecialchars($objeto['local_encontrado']) ?>
            </p>

            <a class="botao botao-secundario"
               href="index.php?action=detalhes&id=<?= $objeto['id'] ?>">
                Ver detalhes
            </a>

        </div>

    </article>

<?php endforeach; ?>

        </section>
    </main>
    <footer class="rodape">AchadosWeb · Gestão de objetos perdidos e encontrados</footer>

    <script src="app/view/assets/js/loading.js"></script>
</body>

</html>