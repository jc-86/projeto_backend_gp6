<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css">
    <link rel="shortcut icon" href="imagens/telecall.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />


    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Signika:wght@400;700&display=swap">
    <link rel="stylesheet" href="https;//stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <title>Login</title>
</head>

<body>

    <header>
        <?php include '../menu_telecall/menu.php' ?>
    </header>

    <div class="container">

        <div class="box box1">
            <img src="imagens/login.png" alt="telecall" class="login">

            <p class="texto">Sua plataforma confiável para chamadas online. Estamos comprometidos em fornecer a você uma experiência de alta qualidade. Por favor, faça login para continuar e acessar nossos serviços. Se você é novo aqui, crie uma conta para se juntar à nossa comunidade.</p>
            <p class="texto">Obrigado por escolher a Telecall!</p>
            <a href="../Cadastro/cadastro.php"> <button type="submit" class="cadastro">Quero criar uma conta</button></a>
        </div>

        <div class="box box2">

            <img src="../Login/imagens/avatar.png" alt="avatar" id="avatar">
            <br>

            <form action="login.php" method="POST" onsubmit="return validacao();">

                <span id="msg-error"></span>
                
                <div class="label-float">
                    <label id="labelUsuario" for='login'>Login</label>
                    <input type="text" name="login" id="login" placeholder="Digite o Login do Usuário... " required>
                </div>

                <div class="label-float">
                    <label id="labelSenha" for='senha'>Senha</label>
                    <i class="fa fa-eye" aria-hidden="true"></i>
                    <input type="password" name="senha" id="senha" placeholder=" " required>
                    <br>
                    <a href="recuperar.php">Esqueceu a senha?</a>
                    <button type="reset" class="limpar">Limpar</button>
                </div>
                <br><br>

                <button type="submit" class="btn">Entrar</button>



            </form>
        </div>
    </div>

    <script src="js/login.js"></script>

</body>

</html>