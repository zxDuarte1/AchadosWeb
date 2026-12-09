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
            <article class="cartao">
                <div class="imagem"><img src="app/view/assets/images/mochila.jpg" alt="Mochila azul encontrada"></div>
                <div class="conteudo"><span class="status">Disponível</span>
                    <h2>Mochila azul</h2>
                    <p class="meta">Material escolar · Biblioteca</p><a class="botao botao-secundario"
                        href="index.php?action=detalhes">Ver detalhes</a>
                </div>
            </article>
            <article class="cartao">
                <div class="imagem"><img src="app/view/assets/images/fone.webp" alt="Fone de ouvido encontrado"></div>
                <div class="conteudo"><span class="status">Disponível</span>
                    <h2>Fone de ouvido</h2>
                    <p class="meta">Eletrônicos · Bloco B</p><a class="botao botao-secundario"
                        href="index.php?action=detalhes">Ver detalhes</a>
                </div>
            </article>
            <article class="cartao">
                <div class="imagem"><img src="app/view/assets/images/chaves.jpg" alt="Chaves encontradas"></div>
                <div class="conteudo"><span class="status">Disponível</span>
                    <h2>Chave com chaveiro</h2>
                    <p class="meta">Acessórios · Quadra</p><a class="botao botao-secundario"
                        href="index.php?action=detalhes">Ver detalhes</a>
                </div>
            </article>
        </section>
    </main>
    <footer class="rodape">AchadosWeb · Gestão de objetos perdidos e encontrados</footer>

    <script src="app/view/assets/js/loading.js"></script>
</body>

</html>