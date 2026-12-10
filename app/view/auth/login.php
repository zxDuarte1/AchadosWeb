<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Achados Web - Login</title>
    <link rel="stylesheet" href="/app/view/assets/css/login.css">
    <link rel="stylesheet" href="/app/view/assets/css/loading.css">
    <link rel="stylesheet" href="/app/view/assets/css/catalogo.css">
</head>

<body>
    <div id="loading-screen" class="active">
        <div class="spinner"></div>
        <p>Carregando...</p>
    </div>
    <div class="cabecalho">
        <?php if (!empty($erro)): ?>
            <div class="aviso"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

    </div>
    <div id="btn-voltar"><button><a href="index.php?action=catalogo">←</a></button></div>
    <div class="painel_login">
        <h2>Login - Administrativo</h2>

        <form action="index.php?action=autenticar" method="POST">
            <label for="email_id">Email</label>
            <input type="email" name="email" id="email_id" required>

            <label for="senha_id">Senha</label>
            <input type="password" name="senha" id="senha_id" required>
            <button class="btn-confirmar" type="submit">CONFIRMAR</button>
        </form>
    </div>



    <script src="/app/view/assets/js/loading.js"></script>
</body>

</html>