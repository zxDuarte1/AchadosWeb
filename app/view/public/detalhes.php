<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mochila azul | AchadosWeb</title>
    <link rel="stylesheet" href="app/view/assets/css/catalogo.css">
</head>

<body>
    <header class="topo"><a class="marca" href="index.php"><span class="marca-icone">⌕</span>AchadosWeb</a>
        <nav><a href="index.php">Início</a><a class="ativo" href="index.php?action=catalogo">Objetos encontrados</a><a
                href="index.php?action=login">Área da equipe</a></nav><a class="botao"
            href="index.php?action=catalogo">Voltar à busca</a>
    </header>
    <main class="pagina">
        <p><a href="index.php?action=catalogo">← Voltar para objetos encontrados</a></p>
        <section class="detalhe">
            <div class="imagem-detalhe"><img src="app/view/assets/images/mochila.jpg" alt="Mochila azul encontrada">
            </div>
            <div><span class="status">Disponível para solicitação</span>
                <h1>Mochila azul</h1>
                <p>Uma mochila azul-marinho foi entregue ao setor de achados e perdidos. Ela está disponível para
                    solicitação de devolução.</p>
                <div class="dados">
                    <div class="dado">Categoria<strong>Material escolar</strong></div>
                    <div class="dado">Local encontrado<strong>Biblioteca</strong></div>
                    <div class="dado">Data de registro<strong>20 de novembro de 2026</strong></div>
                    <div class="dado">Status<strong>Disponível</strong></div>
                </div><a class="botao" href="index.php?action=solicitacao">Solicitar devolução</a>
            </div>
        </section>
    </main>
    <footer class="rodape">AchadosWeb · Consulte e solicite seu objeto</footer>
</body>

</html>