<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar devolução | AchadosWeb</title>
    <link rel="stylesheet" href="app/view/assets/css/catalogo.css">
</head>

<body>
    <header class="topo"><a class="marca" href="index.php"><span class="marca-icone">⌕</span>AchadosWeb</a>
        <nav><a href="index.php">Início</a><a class="ativo" href="index.php?action=catalogo">Objetos encontrados</a><a
                href="index.php?action=login">Área da equipe</a></nav><a class="botao"
            href="index.php?action=catalogo">Voltar à busca</a>
    </header>
    <?php
    // Na 1ª visita o ID vem pela URL (?action=solicitacao&id=12).
    // Se o controller reexibir o formulário com erro, vem do POST.
    $objetoId = (int) ($_POST['objeto_id'] ?? $_GET['id'] ?? 0);
    $vinculoAtual = $_POST['vinculo'] ?? 'Aluno';
    ?>
    <main class="pagina">
        <div class="cabecalho">
            <h1>Solicitar devolução</h1>
            <p>Objeto selecionado · <strong>Mochila azul</strong></p>
        </div>

        <form class="formulario" method="post" action="index.php?action=enviar_solicitacao">
            <input type="hidden" name="objeto_id" value="<?= $objetoId ?>">

            <?php if (!empty($erro)): ?>
                <div class="aviso"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <div class="aviso">A equipe responsável analisará a solicitação. Descreva características que ajudem a
                confirmar que o objeto é seu.</div>

            <div class="campo">
                <label for="nome">Nome completo</label>
                <input id="nome" name="nome" type="text" maxlength="100" required
                    placeholder="Digite seu nome"
                    value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
            </div>

            <div class="campo">
                <label for="contato">Contato</label>
                <input id="contato" name="contato" type="text" maxlength="150" required
                    placeholder="E-mail ou telefone"
                    value="<?= htmlspecialchars($_POST['contato'] ?? '') ?>">
            </div>

            <div class="campo">
                <label for="vinculo">Vínculo com a instituição</label>
                <select id="vinculo" name="vinculo">
                    <?php foreach (['Aluno', 'Servidor', 'Professor', 'Visitante'] as $opcao): ?>
                        <option value="<?= $opcao ?>" <?= $vinculoAtual === $opcao ? 'selected' : '' ?>><?= $opcao ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label for="justificativa">Como podemos confirmar que o objeto é seu?</label>
                <textarea id="justificativa" name="justificativa" maxlength="500" required
                    placeholder="Descreva detalhes, características ou conteúdo do objeto."><?= htmlspecialchars($_POST['justificativa'] ?? '') ?></textarea>
            </div>

            <button type="submit">Enviar solicitação</button>
        </form>
    </main>
    <footer class="rodape">AchadosWeb · Solicitação de devolução</footer>
</body>

</html>
