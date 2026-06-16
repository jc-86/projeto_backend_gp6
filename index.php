
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, minimum-scale=1, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="shortcut icon" type="favicon-ico" href="assets/images/CPaaS/telecall.ico">
    <title>Telecall </title>
    <link rel="stylesheet" href="../projeto/assets/css/style.css" />
    <link rel="stylesheet" href="../projeto/assets/css/menu.css" />
    <link rel="stylesheet" href="../projeto/assets/css/rodape.css" />
    

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>

</head>


<body>

    <header>
        <nav class="nav-bar">

            <div class="logo">
                <img src="../projeto/assets/images/CPaaS/logo-rodape.png" alt="Logo" id="logo">
              
            </div>

            <div class="nav-list">
                <ul>
                    <li class="nav-item"><a href="/projeto/index.php" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="/projeto/2FA/2FA.php" class="nav-link">2FA</a></li>
                    <li class="nav-item"><a href="/projeto/Número Máscara/Mascara.php" class="nav-link">Número Máscara</a></li>
                    <li class="nav-item"><a href="/projeto/Google Verified Calls/googleVerifiedCalls.php" class="nav-link">Google Verified Calls</a></li>
                    <li class="nav-item"><a href="/projeto/SMS Programável/sms.php" class="nav-link">SMS Programável</a></li>
                </ul>
            </div>


            <div class="login-button">
                <button><a href="/projeto/Login/loginView.php">Área do Cliente</a></button>
            </div>

            <div class="mobile-menu-icon">
                <button onclick="menuShow()"><img src="../projeto/assets/images/CPaaS/menu_white_36dp.svg" class="icon"></button>
            </div>
        </nav>

        <div class="mobile-menu">
            <ul>
                <li class="nav-item"><a href="/projeto/index.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="/projeto/2FA/2FA.php" class="nav-link">2FA</a></li>
                <li class="nav-item"><a href="/projeto/Número Máscara/Mascara.php" class="nav-link">Número Máscara</a></li>
                <li class="nav-item"><a href="/projeto/Google Verified Calls/googleVerifiedCalls.php" class="nav-link">Google Verified Calls</a></li>
                <li class="nav-item"><a href="/projeto/SMS Programável/sms.php" class="nav-link">SMS Programável</a></li>
            </ul>
            <div class="login-button">
                <button><a href="/projeto/Login/loginView.php">Área do Cliente</a></button>
            </div>
        </div>

    </header>

    
    <div class="container-fluid" id="content">
        <main>
            <div id="carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#carousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#carousel" data-bs-slide-to="2"></button>
                    <button type="button" data-bs-target="#carousel" data-bs-slide-to="3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="overlayImage" style="background-image: url(assets/images/CPaaS/imagemSlider2fa2.jpg);"></div>
                        <div class="container">
                            <h1>2FA</h1>
                            <p>
                                Duas camadas de segurança, uma experiência tranquila!
                            </p>
                            <a href="#" class="btn btn-lg" style="background-color: #003b71; color: #fff;">
                                Saiba mais
                            </a>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="overlayImage" style="background-image: url(assets/images/CPaaS//imagemSliderGoogleVeriCall2.jpg);"></div>
                        <div class="container">
                            <h1>Google Verified Calls</h1>
                            <p>
                                Proteja-se contra golpes e ligações de spam com o Google Verified Calls!
                            </p>
                            <a href="#" class="btn btn-lg" style="background-color: #003b71; color: #fff;">
                                Saiba mais
                            </a>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="overlayImage" style="background-image: url(assets/images/CPaaS//imagemSliderNumMasc2.png);"></div>
                        <div class="container">
                            <h1>Número Máscara</h1>
                            <p>
                                Mantenha suas ligações confidenciais com o Número Máscara.
                            </p>
                            <a href="#" class="btn btn-lg" style="background-color: #003b71; color: #fff;">
                                Saiba mais
                            </a>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="overlayImage" style="background-image: url(assets/images/CPaaS//imagemSliderSmsProg2.jpg);"></div>
                        <div class="container">
                            <h1>SMS Programável</h1>
                            <p>
                                Mude a forma como você se conecta com seus clientes com SMS Programável!
                            </p>
                            <a href="#" class="btn btn-lg" style="background-color: #003b71; color: #fff;">
                                Saiba mais
                            </a>
                        </div>
                    </div>
                </div>
                <a href="#carousel" class="carousel-control-prev" role="button" data-bs-slide="prev">
                    <span class="visually-hidden">Anterior</span>
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </a>
                <a href="#carousel" class="carousel-control-next" role="button" data-bs-slide="next">
                    <span class="visually-hidden">Próximo</span>
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </a>
            </div>

            <section class="default" id="content">
                <div class="section-title">Quem Somos</div>
                <div class="section-body">
                    <div class="section-left">
                        <p>A Telecall é uma operadora de telecomunicações brasileira que oferece a seus clientes o mais alto padrão de qualidade, velocidade e acessibilidade em soluções de comunicação. Serviços que incluem uma ampla gama de valores agregados, oferecendo aos clientes operações mais produtivas, inovadoras e eficazes. Com mais de 20 anos de experiência na indústria global, a Telecall hoje é sinônimo de qualidade e eficiência.</p>
                    </div>
                    <div class="section-right">
                        <div class="video-container">
                            <video class="video-mobile" width="500" height="300" controls>
                                <source src="assets/images/CPaaS/telecal-video.mp4" type="video/mp4">
                                Seu navegador não suporta o elemento de vídeo.
                            </video>
                        </div>
                    </div>
            </section>
            <section class="default-map">
                <div class="section-title-map">Presença em todo Rio de Janeiro...</div>
            </section>
            <section class="default-cpaas">
                <div class="section-title-cpaas">
                    <h3>O CPaaS, com sua escalabilidade,
                        flexibilidade, autenticação e segurança
                        aprimoradas, está revolucionando o modo como
                        as empresas habilitadas em nuvem implementam
                        comunicações de voz, SMS e vídeo</h3>.
                </div>
                <div class="section-desc-cpass">
                    <h3>CPaaS e a Transformação Digital</h3>
                </div>
                <div class="section-body-cpaas">
                    <div class="section-left-cpaas">
                        <p>Expectativa de crescimento estimado de
                            <span>$ 8,2 bilhões em 2021</span>
                        </p></br>
                        <p><span>85%</span> dos profissionais se conectam de
                            maneira diferente com colegas e clientes do que
                            faziam há apenas 5 anos.</p></br>
                        <p>As receitas de CPaaS estão crescendo mais de
                            <span>40%</span> ao ano.
                        </p></br>
                        <p><span>CPaaS</span> já ultrapassou o mercado de <span>UCaaS</span>
                            (Unified Communication as a Service).</p> </br>
                        <p>Marcas que estão em <span>múltiplos canais</span>
                            melhoram a experiência do usuário e aumentam
                            seus resultados</p></br>
                    </div>

                    <div class="section-right-cpaas">
                        <img style="width: 100%; height:100%;" src="assets/images/CPaaS/cpaas.png">
                    </div>
                    
                </div>
            </section>

            <div class="section-title-cpaas-uso">
                <h1>Usos</h1>
            </div>
            <section class="default-cpaas-uso">
                <div class="section-body-cpaas-uso">
                    <div class="section-menus">
                        <div class="section-menu">
                            <img src="assets/images/CPaaS/logistica.png" />
                            <h4>Logística</h4>
                            <p>Acesso seguro com 2FA.</br></br>
                                Uso de números mascarados
                                para proteção de funcionário
                                e cliente.</br></br>
                                Mantenha o cliente
                                informado sobre entrega e
                                serviços.</br></br>
                                Verified calling para
                                confirmação de entregas.
                            </p>
                        </div>
                        <div class="section-menu">
                            <img src="assets/images/CPaaS/varejo.png" />
                            <h4>Varejo</h4>
                            <p>Compra segura com 2FA.</br></br>
                                Avisos sobre compras e
                                entregas.</br></br>
                                Upsell com novas ofertas e
                                vantagens via SMS ou
                                Verified Calling</p>
                        </div>
                        <div class="section-menu">
                            <img src="assets/images/CPaaS/callcenter.png" />
                            <h4>Call Center</h4>
                            <p>Melhore taxas de abertura
                                utilizando alertas SMS para
                                confirmações.</br></br>
                                Economia de números com o
                                uso de um único número
                                máscara por todos os agentes.</br></br>
                                Verified Calling para
                                confirmação de
                                agendamentos.
                            </p>
                        </div>
                        <div class="section-menu">
                            <img src="assets/images/CPaaS/saude.png" />
                            <h4>Saúde</h4>
                            <p>Acesso seguro com 2FA.</br></br>
                                Melhore o agendamento e
                                reduza faltas com lembretes por
                                SMS.</br></br>
                                Tokens de autorização para
                                procedimentos com 2FA.</br></br>
                                Verified Calling para avisos de
                                resultados e agendamentos.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
            <div class="contact-form">
                <h3>Entre em Contato</h3>
            </div>
            <section class="container-form">
                <div class="formulario">
                    <form>
                        <div class="form-group">
                            <label for="formGroupExampleInput">Nome</label>
                            <input type="text" class="form-control" id="formGroupExampleInput" placeholder="Nome Completo">
                        </div>
                        <div class="form-group">
                            <label for="exampleFormControlInput1">Endereço de email</label>
                            <input type="email" class="form-control" id="inputEmail4" placeholder="nome@exemplo.com">
                        </div>
                        <div class="form-group">
                            <label for="formGroupExampleInput">Empresa</label>
                            <input type="text" class="form-control" id="formGroupExampleInput" placeholder="Razão Social">
                        </div>
                        <div class="form-group">
                            <label for="exampleFormControlInput1">Telefone</label>
                            <input type="tel" class="form-control" id="exampleFormControlInput1" placeholder="Digite seu telefone">
                        </div>
                        <div class="form-group">
                            <label for="exampleFormControlTextarea1">Mensagem</label>
                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="10"></textarea>
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary">Enviar</button>
                        <br> <br>
                    </form>
                </div>
                <div class="enderecos">
                    <div class="titulo-escritorio">
                        <h4>Escritório</h4></br>
                    </div>
                    <p>Brasil</br>
                        Centro empresarial Mario Henrique Simonsen</br>
                        Av. das Américas, 3434 | Bloco 1, Sala 505</br>
                        Barra da Tijuca | Rio de Janeiro, RJ</br></br>
                        Estados Unidos</br>
                        848 Brickell Av – Suite 1235 | Miami, Florida, USA – 33131</br></br>
                        Portugal</br>
                        Avenida da Liberdade nº 245, 4º piso, sala 402 | Lisboa, Portugal 1250-143</br></br>
                        Inglaterra</br>
                        8 Devonshire Squae, Londom</br></br>
                        Contatos</br>
                        Email: suporte@telecall.com</br>
                        Tel: (21) 3030-1010</p></br>
                </div>
            </section>

        </main>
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
        
        <div class="footer-area">
            <div class="footer-item-area1">

                <div class="logo-rodape">
                    <img src="../projeto/assets/images/CPaaS/logo-rodape.png" id="logo-rodape">
                </div>
                
                <div class="footer-social">
                    <a href="https://www.facebook.com/TelecallBr"><img src="../projeto/assets/images/CPaaS/facebook.png" /></a>
                    <a href="https://www.instagram.com/telecallbr/"><img src="../projeto/assets/images/CPaaS/instagran.png" /></a>    
                </div>
            </div>    
        </div>
            <br/>
        <div class="line">
            
        </div>
        <div class="map-site">
            <p>Copyright © 2023 Telecall. Todos os direitos reservados.</p>
            
        </div>
       
       
    </footer>    

    <script src="../projeto/assets/js/script.js"></script>
    <script src="../projeto/assets/js/menu.js"></script>
   
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>


</body>

</html>