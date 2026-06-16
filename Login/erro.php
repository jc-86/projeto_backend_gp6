<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro</title>
</head>

<style>

    body{
        margin-top: 50px;
        background-image: url(../Login/imagens/fundo.jpg);
        backdrop-filter: sepia(90%);
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center center;
        opacity: 0.9;
    }

    div {
        margin: auto;
        padding-top: 80px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background-color: white;
        box-shadow: gray 5px 5px 15px;
        width: 450px;
        
    }

    img {
        width: 200px;
        height: 200px;
    }

    h1 {
        color: red;
    }
    
    @media (max-width: 768px){
        div{

        max-width: 100%;
        padding-bottom: 80px;
        }
    }
</style>

<body>
    <div>
        <img src="../Login/imagens/erro.png" alt="erro">
        <h1>Ops! :(</h1>
        <h1>Algo deu errado.</h1>
        <h2>Verifique o Usuário e/ou a Senha,</br>
            <nbspc> e tente fazer o login novamente.
        </h2>

        <a href="loginView.php">Voltar para página de Login</a>
    </div>


</body>

</html>