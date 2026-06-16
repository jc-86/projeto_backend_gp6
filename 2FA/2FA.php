<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/2fa.css">

    <link rel="shortcut icon" href="imagens/telecall.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Signika:wght@400;700&display=swap">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <title>2FA</title>

</head>

<body>
    <header>
        <?php include '../menu_telecall/menu.php' ?>
    </header>

    <div class="container-fluid" id="content">
        <h1 class="titulo tituloPrincipal">2FA</h1>

        <div class="row">
            <div class="col">
                <h1 id="definicao" class="titulo">Definição</h1>
                <div class="line" style="width: 170px;"></div>
                <br>
                <p>
                    O 2FA é um procedimento de segurança que garante que serão
                    necessários 2 fatores únicos para liberação de uma ação. O
                    primeiro fator é a senha que o usuário e o segundo pode ser
                    autenticado via token, via detecção de impressão digital,
                    reconhecimento facial, código enviado via sms, entre outros.
                </p>
                <br>
                <h2 class="subtitulo">
                    Este procedimento permite que você:
                </h2>
                <br>
                <p>
                    Envie uma senha via SMS, voz ou e mail para autenticação do usuário.
                </p>
                <br>
                <p>
                    Adicione uma camada extra de segurança além da senha pessoal.
                </p>
                <br>
                <p>
                    Ofereça maior segurança para usuários.
                </p>

            </div>
            <div class="col">
                <img src="./imagens/img-definicao.png" class="imgc1">
            </div>
        </div>

        <h1 class="titulo" id="comoFunciona">Como Funciona?</h1>
        <div class="line" style="width: 250px;"></div>

        <div class="row">
            <div class="col">
                <img class="imgc2" src="./imagens/imagem_cf1.png">
                <br>
                <p>
                    1. Usuário acessa seu site o
                    aplicativo e digita a senha
                    cadastrada para entrar em
                    seu perfil ou completar uma
                    transação.
                </p>
            </div>



            <div class="col">
                <img class="imgc2" src="./imagens/imagem_cf2.png">
                <br>
                <p>
                    2. A Telecall recebe a tentativa
                    de login e solicita que o
                    usuário insira seu número de
                    telefone para autorizar o
                    acesso.
                </p>
            </div>

            <div class="col">
                <img class="imgc2" src="./imagens/imagem_cf3.png">
                <br>
                <p>
                    3. Após inserir seu número, a
                    Telecall envia para o usuário
                    por SMS, chamada ou e mail
                    um código PIN de uso único.
                </p>
            </div>

            <div class="col">
                <img class="imgc2" src="./imagens/imagem_cf4.png">
                <br>
                <p>
                    4. O usuário insere o código no
                    site ou aplicativo para
                    concluir o processo de
                    verificação.
                </p>
            </div>
        </div>

        <h1 id="beneficios" class="titulo">Benefícios</h1>
        <div class="line" style="width: 190px;"></div>

        <div class="row">
            <h2 class="subtitulo">
                Os benefícios que 2FA entrega são:
            </h2>
            <br>
            <div class="col">
                <ul class="listac4">
                    <li id="item1">Segurança aprimorada para seus clientes.</li>
                    <br>
                    <li id="item2">Redução nos casos de fraude e invasões.</li>
                    <br>
                    <li id="item3">Envio de OTP por meio de vários canais incluindo SMS, voz ou e mail.</li>
                    <br>
                    <li id="item4">Flexibilidade de canais.</li>
                    <br>
                    <li id="item5">API simples e de rápida implementação.</li>
                    <br>
                    <li id="item6">Plataforma intuitiva que permite visualizar relatórios de uso.</li>
                </ul>
            </div>

            <div class="col">
                <img src="./imagens/imagem_beneficios-removebg-preview.png" class="imgc3">
            </div>
        </div>

        <h1 id="usos" class="titulo">Usos</h1>
        <div class="line" style="width: 100px;"></div>

        <div class="">
            <p style="padding-bottom: 1em;">
                O 2FA pode ser utilizado em uma ampla variedade de contextos para aumentar a segurança.
            </p>

            <h2 class="subtitulo">
                Aqui estão algumas maneiras comuns de implementação do 2FA:
            </h2>

            <div>
                <details>
                    <summary>Finanças</summary>
                    <ul>
                        <li>Acesso ao portal/app</li>
                        <li>Autenticação para transações bancárias</li>
                        <li>Pagamentos Online (PicPay , PayPal)</li>
                        <li>Digital Wallets (Google Pay , Apple Pay , Samsung Pay)</li>
                    </ul>
                    <h2>Quem usa?</h2>
                    <img src="./imagens/imagem_fin1.png" class="imagemAcordiao">
                    <img src="./imagens/imagem_fin2.png" class="imagemAcordiao">
                    <img src="./imagens/imagem_fin3.png" class="imagemAcordiao">
                </details>

                <details>
                    <summary>Saúde</summary>
                    <ul>
                        <li>Acesso ao portal/app</li>
                        <li>Agendamentos</li>
                        <li>Tokens de autorização</li>
                        <li>Telemedicina</li>
                    </ul>
                    <h2>Quem usa?</h2>
                    <img src="./imagens/imagem_saude.png" class="imagemAcordiao">
                </details>

                <details>
                    <summary>Turismo</summary>
                    <ul>
                        <li>Acesso ao portal/app</li>
                        <li>Gestão de Reservas</li>
                        <li>Acesso ao histórico</li>
                        <li>Salvar dados de pagamentos</li>
                        <li>Recuperação de Senha</li>
                    </ul>
                    <h2>Quem usa?</h2>
                    <img src="./imagens/imagem_turismo1.png" class="imagemAcordiao">
                    <img src="./imagens/imagem_turismo2.png" class="imagemAcordiao">
                </details>

                <details>
                    <summary>Varejo</summary>
                    <ul>
                        <li>Acesso ao portal/app</li>
                        <li>Salvar dados de pagamentos</li>
                        <li>Acesso ao histórico</li>
                        <li>Recuperação de Senha</li>
                        <li>Recibo Eletrônico</li>
                    </ul>
                    <h2>Quem usa?</h2>
                    <img src="./imagens/imagem_varejo1.png" class="imagemAcordiao">
                    <img src="./imagens/imagem_varejo2.png" class="imagemAcordiao">
                    <img src="./imagens/imagem_varejo3.png" class="imagemAcordiao">
                </details>

                <details>
                    <summary>Logística</summary>
                    <ul>
                        <li>Acesso ao portal/app</li>
                        <li>Salvar dados de pagamentos</li>
                        <li>Acesso ao histórico</li>
                        <li>Recuperação de Senha</li>
                        <li>Recibo Eletrônico</li>
                    </ul>
                    <h2>Quem usa?</h2>
                    <img src="./imagens/imagem_log1.png" class="imagemAcordiao">
                    <img src="./imagens/imagem_log2.png" class="imagemAcordiao">
                    <img src="./imagens/imagem_log3.png" class="imagemAcordiao">
                </details>

                <details>
                    <summary>Governo</summary>
                    <ul>
                        <li>Acesso ao portal/app</li>
                        <li>Gestão de informações</li>
                        <li>Agendamentos</li>
                        <li>Recuperação de Senha</li>
                    </ul>
                    <h2>Quem usa?</h2>
                    <img src="./imagens/imagem_governo1.png" class="imagemAcordiao">
                    <img src="./imagens/imagem_governo2.png" class="imagemAcordiao">
                    <img src="./imagens/imagem_governo3.jpg" class="imagemAcordiao">
                </details>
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

    <footer>
        <?php include('../rodape_telecall/rodape.php'); ?>
    </footer>

    <script src="js/script.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>

</html>