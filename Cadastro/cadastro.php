<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastre-se - Área do Cliente</title>
    <link rel="icon" type="image/x-icon" href="assets/telecall-icone-1.png">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h1 class="titulo">Cadastre-se</h1>
    <dialog id="fail">
        <h3>Falha de cadastro</h3>
        <p>
            <span id="demo"></span>
            <br>
            Por favor, tente novamente.
        <ul class="text">
            <li>Todos os campos devem ser preenchidos.</li>
            <li>O nome deve ser completo.</li>
            <!-- <li>O CEP deve ser válido.</li>
                <li>O CPF deve ser válido.</li> -->
            <li>O login deve conter 6 caracteres.</li>
            <li>A senha deve conter 8 caracteres.</li>
            <li>As senhas devem ser iguais.</li>
        </ul>
        </p>
        <button id="closeButtonFail">Fechar</button>
    </dialog>

    <dialog id="success">
        <h3><p>Cadastro Finalizado com Sucesso</p></h3>
        <br>
        <p class="text">
            <a href="../Login/loginView.php" style="margin-left: 1.1vw;">Clique aqui</a> para fazer seu login.
        </p>
      
    </dialog>

    <form id="form" class="form-container">

        <div class="logo">
            <a href="../index.php"><img src="../Cadastro/assets/telecall-logo-white-1.png" alt=""></a>
        </div>
        <label for="name">Nome:</label>
        <input type="text" placeholder="Digite seu nome" id="name">

        <label for="birthdate">Data de Nascimento:</label>
        <input type="date" id="birthdate">

        <label for="motherName">Nome da Mãe:</label>
        <input type="text" placeholder="Digite o nome da mãe" id="motherName">

        <label for="gender">Sexo:</label>
        <select name="gender" id="gender">
            <option value="">Selecione aqui</option>
            <option value="masc">Masculino</option>
            <option value="fem">Feminino</option>
        </select>
        
        <label for="cpf">CPF:</label>
        <input type="text" placeholder="Digite seu CPF" id="cpf">

        <label for="email">E-mail:</label>
        <input type="email" placeholder="Digite seu e-mail" id="email">

        <label for="telCel">Telefone Celular:</label>
        <input type="text" onkeypress="$(this).mask('(+55) 00 00000-0000')" placeholder="(xx) xxxxx-xxxx" id="telCel">

        <label for="telFix">Telefone Fixo:</label>
        <input type="text" onkeypress="$(this).mask('(+55) 00 0000-0000')" placeholder="(xx) xxxx-xxxx" id="telFix">

        <label for="cep">CEP:</label>
        <input type="text" onkeypress="$(this).mask('00000-000')" placeholder="Digite seu CEP" id="cep">
        
        <label for="address">Endereço:</label>
        <input type="text" placeholder="Digite o endereço" id="address">
        
        <label for="addressNumber">Número:</label>
        <input type="text" placeholder="Digite o número" id="addressNumber">
        
        <label for="complement">Complemento:</label>
        <input type="text" placeholder="Digite o complemento" id="complement">
        
        <label for="city">Cidade:</label>
        <input type="text" placeholder="Digite a cidade" id="city">
        
        <label for="neighborhood">Bairro:</label>
        <input type="text" placeholder="Digite o bairro" id="neighborhood">
        
        <label for="uf">Estado:</label>
        <input type="text" placeholder="Digite o estado" id="uf">

        <label for="login">Login:</label>
        <input type="text" placeholder="Digite seu login" id="login">

        <label for="password">Senha:</label>
        <input type="password" placeholder="Digite sua senha" id="password">
        
        <label for="confirmPassword">Confirmar Senha:</label>
        <input type="password" placeholder="Confirme sua senha" id="confirmPassword">
        
        <br>
        
        <button class="form-button" type="submit">Enviar</button>
        <button class="form-button" type="reset">Limpar</button>
    </form>
    
    <script src="js/script.js"></script>
    <script src="js/jquery-3.7.1.js"></script>
    <script src="js/jQuery-Mask-Plugin-master/dist/jquery.mask.min.js"></script>
</body>

</html>