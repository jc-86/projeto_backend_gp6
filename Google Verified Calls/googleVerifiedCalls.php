<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/googleVerifiedCalls.css">
    <link rel="shortcut icon" href="imagens/telecall.ico" type="image/x-icon">
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
   
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Signika:wght@400;700&display=swap">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <title>Google Verified Calls</title>
</head>

<body>
    <header>
    <?php include '../menu_telecall/menu.php'?>
    </header>

    <div class="container-fluid" id="content">
        <h1 class="titulo tituloPrincipal">Google Verified Calls</h1>
        
        <div class="row">
            <div class="col" id="definicao">
                <h1 class="titulo">Definição</h1>
                <div class="line" style="width: 170px;"></div>
                <br>
                <p>
                    De acordo com o portal de tecnologia <a href="https://www.techtudo.com.br/noticias/2020/12/brasil-e-o-pais-que-mais-sofre-com-ligacoes-de-spam.ghtml">TecTudo</a>, o Brasil é o país que mais sofre com ligações de spam no mundo.
                    Em média, o brasileiro recebe 49,9 ligações de spam por mês.
                </p>
                <br>
                <p>
                    Visando solucionar o problema, a Telecall utiliza uma tecnologia exclusiva para sistema operacional Android
                    através do aplicativo Telefone chamada Google Verified Calls.
                </p>
                <br>
                <p>
                    Este recurso permite com que as empresas exibam para o cliente na hora da chamada sua marca, logotipo e até mesmo o motivo da chamada.
                </p> 
                <br>
                <p>
                    Somos a primeira operadora de telecom no Brasil a oferecer esse recurso do Google.
                </p>

            </div>

            <div class="col">
                <img src="./imagens/verified-calls-1.png" class="imgc1">
            </div>
        </div>

        <h1 id="comoFunciona" class="titulo">Como Funciona?</h1>
        <div class="line" style="width: 250px;"></div>
        
        <div class="row">
            <div class="col">
                <img class="imgc2" src="./imagens/2.png">
                <p>
                    1. Uma chamada telefônica
                    de uma empresa assinante
                    é feita para um cliente
                    potencial ou existente.
                </p>
            </div>

            <div class="col">
                <img class="imgc2" src="./imagens/4.png">
                <p>
                    2. Em nanossegundos, a
                    solicitação é encaminhada
                    para a plataforma da Telecall
                    que processa a chamada e
                    adiciona as informações
                    verificadas antes de
                    encaminhá-la ao destinatário.
                </p>
            </div>

            <div class="col">
                <img class="imgc2" src="./imagens/3.png">
                <p>
                    3. As informações aparecem
                    na tela do celular do
                    recipiente que atenderá a
                    ligação com uma chamada
                    de voz normal.
                </p>
            </div>
        </div>

        <h1 id="beneficios" class="titulo">Benefícios</h1>
        <div class="line" style="width: 170px;"></div>

        <div class="row">
                <div class="col">
                    <h1 class="destaque">Estabeleça Confiança</h1>
                    <p>
                        <img src="imagens/businessmen-handshake.jpg" class="imgc3">
                        Clientes são mais propensos a atender chamadas de organizações com os quais estão
                        familiarizadas e com as quais já tem relação.
                    </p>
                </div>
            
            <div class="col">
                <h1 class="destaque">Agilize a Conexão</h1>
                <p>
                    <img src="imagens/medium-shot-smiley-woman-work.jpg" class="imgc3">
                    Quando o motivo da chamada é claro, a chance de o cliente atender é muito maior e a conexão
                    com ele mais rápida e eficiente.
                </p>
            </div>

            <div class="col">
                <h1 class="destaque">Melhor Experiência</h1>
                <img src="imagens/customer-experience-creative-collage.jpg" class="imgc3">
                <p>
                    O nome da marca, logotipo e a visualização do motivo da chamada oferecem uma experiencia
                    melhor e muito mais amigável para o cliente. 
                </p>
            </div>
        </div>

        <h1 id="usos" class="titulo">Usos</h1>
        <div class="line" style="width: 100px;"></div>
        <div class="row">
            <h2 class="subtitulo">
                Os melhores usos para o Google Verified Calls são:
            </h2>
           
            <div class="col">
                <ul class="listac4 c4">
                    <li><i class="bi bi-credit-card icone"></i>Aviso de problemas de fraude de cartão de crédito.</li>
                    <li><i class="bi bi-airplane-fill icone"></i>Aviso de atrasos e cancelamentos de voos.</li>
                    <li><i class="bi bi-tools icone"></i>Agendamentos de serviços, entregas, reparos e instalações.</li>
                    <li><i class="bi bi-hospital-fill icone"></i>Avisos sobre agendamentos, exames e resultados.</li>
                    <li><i class="bi bi-cart-dash icone"></i>Oferecer uma melhor experiência de vendas e promoções.</li>
                </ul>
            </div>

            <div class="col">
                <img src="imagens/verified-calls-2.png" class="imgc4">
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
    <?php include ('../rodape_telecall/rodape.php');?>
    </footer>
    
    <script src="js/script.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>  
</body>

</html>