<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/sms.css">

    <link rel="shortcut icon" href="imagens/telecall.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Signika:wght@400;700&display=swap">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>

    <title>SMS Programável</title>

</head>

<body>
    <header>
        <?php include '../menu_telecall/menu.php' ?>
    </header>

    <div class="container-fluid" id="content">
        <h1 class="titulo tituloPrincipal">SMS Programável</h1>
        <br>

        <h1 id="definicao" class="titulo">Definição</h1>
        <div class="line" style="width: 170px;"></div>
        <div class="row">

            <div class="col">

                <br>
                <p>
                    O SMS Programável é uma tecnologia que permite o envio e recebimento de mensagens de texto automatizadas,
                    oferecendo inúmeras aplicações em comunicações empresariais e interações com usuários.
                    <br>
                    Com essa ferramenta, você envia mensagens de SMS com
                    as informações que o seu cliente precisa e com a
                    segurança, a velocidade e a confiabilidade que você
                    espera.
                </p>
                <br>
                <h2 class="subtitulo">
                    SMS é a forma mais rápida, eficiente e de baixo custo para se comunicar com seus clientes.
                </h2>
            </div>

            <div class="col">
                <img src="imagens/imagemDefinicao.png" class="imgc1">
            </div>
        </div>

        <div class="row">
            <div class="col">

                <br>
                <h2 class="subtitulo">
                    Com a ferramenta, você terá:
                </h2>
                <br>
                <p>
                    <strong class="destaque">98%</strong> de taxa de abertura
                </p>

                <p>
                    <strong class="destaque">90%</strong> dos SMS são lidos em até 3 minutos
                </p>

                <p>
                    <strong class="destaque">98%</strong> das pessoas interagem com SMS comerciais
                </p>

                <p>
                    <strong class="destaque">35x</strong> maior a probabilidade de um
                    cliente abrir um SMS do que
                    um e mail
                </p>
            </div>


        </div>

        <h1 class="titulo" id="quemUsa">Quem usa?</h1>
        <div class="line" style="width: 170px;"></div>
        <p>Veja alguns exemplos de uso desta ferramenta:</p>

        <div class="row2">

            <div class="col">
                <img class="imgc2" src="imagens/imagemQuemUsa1.png">

                <h2 class="legenda">Divulgação</h2>
            </div>

            <div class="col">
                <img class="imgc2" src="imagens/imagemQuemUsa2.png">

                <h2 class="legenda">Transações</h2>
            </div>

            <div class="col">
                <img class="imgc2" src="imagens/imagemQuemUsa3.png">

                <h2 class="legenda">Segurança</h2>
            </div>

            <div class="col">
                <img class="imgc2" src="imagens/imagemQuemUsa4.png">

                <h2 class="legenda">Suporte ao Cliente</h2>
            </div>

            <div class="col">
                <img class="imgc2" src="imagens/imagemQuemUsa5.png">

                <h2 class="legenda">Notificações</h2>
            </div>
        </div>
        <br><br>

        <h1 id="jornadaCliente" class="titulo">Jornada do Cliente</h1>
        <div class="line" style="width: 270px;"></div>

        <div class="row">
            <div class="col">
                <h2 class="subtitulo">
                    Ofereça uma melhor experiência ao cliente acompanhando a sua jornada de compra, veja abaixo um exemplo:
                </h2>

                <img src="imagens/teste2_resized.png" class="imgc3">
                <span class="quadrado"></span> <span class="legendaC4">Envio de SMS</span>
            </div>
        </div>

        <h1 id="beneficios" class="titulo" style="margin-top: 30px;">Benefícios</h1>
        <div class="line"></div>

        <div class="row">
            <h2 class="subtitulo">
                Os benefícios que o SMS Programável entrega são:
            </h2>
            <br>
            <div class="col">
                <ul class="listac4">
                    <li>Comunicação rápida, efetiva e escalável.</li>
                    <br>
                    <li>Baixo custo.</li>
                    <br>
                    <li>Alta taxa de entrega e leitura.</li>
                    <br>
                    <li>Personalização de data, hora e conteúdo.</li>
                    <br>
                    <li>Interação bidirecional recebimento de respostas.</li>
                    <br>
                    <li>Plataforma user friendly.</li>
                    <br>
                    <li>Acompanhamento de métricas e relatórios</li>
                </ul>
            </div>
            <div class="col">
                <img src="imagens/imagemBeneficios.svg" class="imgc4">
            </div>
        </div>
    </div>

    <div class="floating-container">
        <div class="floating-button">+</div>
        <div class="element-container">
            <button id="btnAumentar" class="float-element">
                <i class="bi bi-zoom-in"></i>
            </button>
            <button id="btnDiminuir" class="float-element">
                <i class="bi bi-zoom-out"></i>
            </button>
            <button id="darkModeButton" class="float-element">
                <i class="bi bi-moon-stars"></i>
            </button>
        </div>
    </div>

    <footer class="rodape">
        <?php include('../rodape_telecall/rodape.php'); ?>
    </footer>

    <script src="js/script.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

</body>

</html>