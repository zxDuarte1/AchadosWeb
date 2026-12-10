<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel da equipe | AchadosWeb</title>
    <link rel="stylesheet" href="app/view/assets/css/catalogo.css">
    <link rel="stylesheet" href="app/view/assets/css/dashboard.css">
    <script src="app/view/assets/js/dashboard.js" defer></script>
</head>

<body>
    <header class="topo">
        <a class="marca" href="index.php"><span class="marca-icone">⌕</span>AchadosWeb</a>
        <nav><a href="index.php?action=catalogo">Área pública</a><a class="ativo"
                href="index.php?action=dashboard">Painel da equipe</a></nav>
        <div class="topo-acoes">
            <a class="botao" href="index.php?action=logout">Sair</a>
            <a class="botao" href="index.php?action=register">Cadastrar Usuario</a>
        </div>
    </header>

    <main class="pagina">
        <div class="cabecalho">
            <?php if (!empty($erro)): ?>
                <div class="aviso"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

        </div>
        <div class="cabecalho">
            <h1>Olá, <?= htmlspecialchars($_SESSION['nome'], ENT_QUOTES, 'UTF-8') ?></h1>
        </div>

        <section class="painel-grade" aria-label="Indicadores">
            <article class="indicador"><small>Objetos disponíveis</small><strong id="total-disponiveis">12</strong>
            </article>
            <article class="indicador"><small>Solicitações pendentes</small><strong id="total-pendentes">3</strong>
            </article>
            <article class="indicador"><small>Objetos reservados</small><strong id="total-reservados">2</strong>
            </article>
            <article class="indicador"><small>Devoluções no mês</small><strong>8</strong></article>
        </section>

        <section id="objetos" class="painel-secao">
            <h2>Cadastrar objeto encontrado</h2>
            <form id="cadastro-objeto" method="POST" action="index.php?action=cadastrarObjeto"
                enctype="multipart/form-data">
                <div class="painel-campos">
                    <div class="campo">
                        <label for="objeto-nome">Nome do objeto</label>
                        <input id="objeto-nome" name="nome" maxlength="100" required
                            value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">

                    </div>
                    <div class="campo">
                        <label for="objeto-categoria">Categoria</label>
                        <select id="objeto-categoria" name="categoria" required>
                            <option value="">Selecione</option>
                            <?php foreach (['Material', 'Eletrônicos', 'Acessórios', 'Outro'] as $opcao): ?>
                                <option value="<?= $opcao ?>">
                                    <?= $opcao ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="objeto-local">Local encontrado</label>
                        <input id="objeto-local" name="local" placeholder="Ex.: Biblioteca" maxlength="100" required
                            value="<?= htmlspecialchars($_POST['local'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="campo">
                        <label for="objeto-data">Data em que foi encontrado</label>
                        <input id="objeto-data" name="dataEncontrado" type="date" required
                            value="<?= htmlspecialchars($_POST['dataEncontrado'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
                <div class="campo">
                    <label for="objeto-descricao">Descrição</label>
                    <textarea id="objeto-descricao" name="descricao" maxlength="500" required
                        value="<?= htmlspecialchars($_POST['descricao'] ?? '') ?>"></textarea>
                </div>
                <div class="campo">
                    <label for="objeto-foto">Foto opcional (JPG, PNG ou WebP, até 1 MB)</label>
                    <input id="objeto-foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp"
                        value="<?= htmlspecialchars($_POST['foto'] ?? '') ?>">
                </div>
                <button type="submit">Cadastrar objeto</button>
                <p id="mensagem-cadastro" class="painel-mensagem" role="status"></p>
            </form>
            <div id="objetos-cadastrados" hidden>
                <h3>Objetos cadastrados nesta demonstração</h3>
                <ul id="lista-objetos" class="lista-objetos"></ul>
            </div>
        </section>

        <section class="painel-conteudo">
            <div class="painel-secao">
                <h2>Solicitações de devolução</h2>
                <div id="lista-solicitacoes">
                    <?php if (empty($solicitacoes)): ?>
                        <p>Nenhuma solicitação recebida.</p>
                    <?php else: ?>
                        <?php foreach ($solicitacoes as $solicitacao): ?>
                            <article class="linha-solicitacao">
                                <h3><?= htmlspecialchars($solicitacao['nome_solicitante']) ?></h3>

                                <p><strong>Solicitante:</strong>
                                    <?= htmlspecialchars($solicitacao['nome_solicitante']) ?>
                                </p>

                                <p><strong>Contato:</strong>
                                    <?= htmlspecialchars($solicitacao['contato']) ?>
                                </p>

                                <p><strong>Status:</strong>
                                    <?= htmlspecialchars($solicitacao['status']) ?>
                                </p>

                                <button type="button" class="botao btn-analisar" data-id="<?= (int) $solicitacao['id'] ?>"
                                    data-objeto="<?= htmlspecialchars($solicitacao['nome_objeto'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    data-solicitante="<?= htmlspecialchars($solicitacao['nome_solicitante'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-vinculo="<?= htmlspecialchars($solicitacao['vinculo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    data-contato="<?= htmlspecialchars($solicitacao['contato'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-status="<?= htmlspecialchars($solicitacao['status'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-justificativa="<?= htmlspecialchars($solicitacao['justificativa'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    Analisar solicitação
                                </button>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <p id="mensagem-analise" class="painel-mensagem" role="status"></p>
            </div>
            <aside class="painel-secao">
                <h2>Atividades recentes</h2>
                <div id="historico-demo"></div>
                <div class="linha-historico"><span class="historico-icone" aria-hidden="true">✓</span>
                    <div><strong>Devolução registrada</strong><br><small>Estojo preto · Hoje, 10:35</small></div>
                </div>
                <div class="linha-historico"><span class="historico-icone" aria-hidden="true">+</span>
                    <div><strong>Objeto cadastrado</strong><br><small>Garrafa térmica · Hoje, 09:20</small></div>
                </div>
            </aside>
        </section>

        <dialog id="analise-solicitacao" class="painel-dialogo" aria-labelledby="titulo-analise">
            <h2 id="titulo-analise">Analisar solicitação</h2>
            <h3 id="analise-objeto"></h3>
            <dl class="dados">
                <div class="dado">
                    <dt>Solicitante</dt>
                    <dd id="analise-solicitante"></dd>
                </div>
                <div class="dado">
                    <dt>Vínculo</dt>
                    <dd id="analise-vinculo"></dd>
                </div>
                <div class="dado">
                    <dt>Contato</dt>
                    <dd id="analise-contato"></dd>
                </div>
                <div class="dado">
                    <dt>Status</dt>
                    <dd id="analise-status"></dd>
                </div>
            </dl>
            <h3>Justificativa de propriedade</h3>
            <p id="analise-justificativa"></p>
            <p>Confira a justificativa antes de aprovar e reservar o objeto.</p>
            <form method="post" class="solicitacao-acoes">
                <input type="hidden" name="id" id="analise-id">
                <button type="submit" formmethod="dialog" class="botao-secundario" autofocus>Fechar</button>
                <button type="submit" formaction="index.php?action=rejeitar_solicitacao"
                    class="botao-vermelho">Recusar</button>
                <button type="submit" formaction="index.php?action=aprovar_solicitacao" class="botao-verde">Aprovar e
                    reservar</button>
            </form>
        </dialog>
    </main>
    <footer class="rodape">AchadosWeb · Painel administrativo</footer>
</body>

</html>