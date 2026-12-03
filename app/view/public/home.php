<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Achados Web - Home</title>
    <link rel="stylesheet" href="app/view/assets/css/home.css">
    <link rel="stylesheet" href="app/view/assets/css/loading.css">


</head>

<body>

    <div id="loading-screen" class="active">
        <div class="spinner"></div>
        <p>Carregando...</p>
    </div>

    <div id="Title">
        <h1>Achados Web</h1>
    </div>

    <div id="SubTitle">
        <h2>Perdeu alguma coisa?</h2>
        <p>Solicite devolução do seu objeto de forma simples e rápida! </p>
    </div>

    <div id="Button">
        <a href="index.php?action=catalogo">
            <button type="button">Vamos Achar</button>
        </a>
    </div>

    <section id="HowItWorks">

        <div class="step">
            <span class="step-number">01</span>
            <h3>Busque</h3>
            <p>Procure na lista de itens cadastrados por outros usuários.</p>
        </div>

        <div class="step">

            <span class="step-number">02</span>
            <h3>Solicite</h3>
            <p>Realize uma solicitação de devolução do objeto perdido.</p>
        </div>

        <div class="step">
            <span class="step-number">03</span>
            <h3>Encontre</h3>
            <p>Devolva um item achado para a institução colocar na lista.</p>
        </div>

    </section>


    <script src="app/view/assets/js/home.js"></script>
    <script src="app/view/assets/js/loading.js"></script>

</body>

</html>